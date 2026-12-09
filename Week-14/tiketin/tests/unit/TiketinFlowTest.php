<?php

use App\Services\BookingService;
use App\Services\PaymentService;
use App\Services\ReportService;
use App\Services\ServiceException;
use App\Services\TicketService;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * End-to-end business rules from PRD 8.4, 11 and 12 against the test database (SQLite in-memory).
 *
 * @internal
 */
final class TiketinFlowTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $migrate     = true;
    protected $refresh     = true;
    protected $namespace   = 'App';
    protected $seed        = \App\Database\Seeds\TiketinSeeder::class;

    private BookingService $bookings;
    private PaymentService $payments;
    private TicketService $tickets;
    private array $customer;

    protected function setUp(): void
    {
        parent::setUp();
        helper('tiketin');
        $this->bookings = new BookingService();
        $this->payments = new PaymentService();
        $this->tickets  = new TicketService();
        $this->customer = $this->db->table('users')->where('email', 'customer@tiketin.test')->get()->getRowArray();
    }

    private function ticketCat(string $name): array
    {
        return $this->db->table('ticket_categories')->where('ticket_name', $name)->get()->getRowArray();
    }

    private function book(string $catName, int $qty): array
    {
        $cat = $this->ticketCat($catName);

        return $this->bookings->create((int) $this->customer['id'], (int) $cat['event_id'], [$cat['id'] => $qty], ['name' => 'Budi', 'email' => 'budi@example.com']);
    }

    private function webhook(array $payload, bool $sign = true): array
    {
        $body = json_encode($payload);

        return $this->payments->handleWebhook($body, $sign ? $this->payments->sign($body) : 'bad');
    }

    public function testPriceFormula(): void
    {
        // PRD 11.1 example: VIP 250.000 x 2 + 5.000 - 0 = 505.000
        $this->assertSame(505000.0, BookingService::total(500000, 5000, 0));
    }

    public function testBookingReservesStockAndSnapshotsPrice(): void
    {
        $b   = $this->book('VIP', 2);
        $cat = $this->ticketCat('VIP');

        $this->assertSame('pending', $b['status']);
        $this->assertEquals(2, $cat['reserved_qty']);
        $this->assertEquals(28, available($cat));
        $this->assertEquals(250000 * 2 + 5000, $b['total_amount']);
        $this->seeInDatabase('booking_items', ['booking_id' => $b['id'], 'unit_price' => 250000]);
    }

    public function testCannotOversell(): void
    {
        $this->db->table('ticket_categories')->where('ticket_name', 'Umum')->update(['quota' => 3]);
        $this->book('Umum', 3);

        $this->expectException(ServiceException::class);
        $this->book('Umum', 1);
    }

    public function testMaxPerOrderEnforced(): void
    {
        $this->expectException(ServiceException::class);
        $this->book('Regular', 6);
    }

    public function testWebhookRejectsBadSignatureAndWrongAmount(): void
    {
        $b = $this->book('VIP', 1);
        $p = $this->payments->create($b, 'qris');

        $this->assertSame(401, $this->webhook(['event_id' => 'e1', 'reference' => $p['payment_reference'], 'status' => 'paid', 'amount' => $p['amount']], false)[0]);
        $this->assertSame(422, $this->webhook(['event_id' => 'e2', 'reference' => $p['payment_reference'], 'status' => 'paid', 'amount' => 1])[0]);
        $this->seeInDatabase('bookings', ['id' => $b['id'], 'status' => 'pending']);
        $this->seeNumRecords(2, 'payment_logs', []);
    }

    public function testPaidWebhookIssuesTicketsOnceAndMovesStock(): void
    {
        $b       = $this->book('VIP', 2);
        $p       = $this->payments->create($b, 'virtual_account');
        $payload = ['event_id' => 'evt-1', 'reference' => $p['payment_reference'], 'status' => 'paid', 'amount' => $p['amount']];

        $this->assertSame(200, $this->webhook($payload)[0]);
        $this->assertSame([200, 'Duplicate event ignored'], $this->webhook($payload)); // replay
        $this->assertSame(409, $this->webhook(['event_id' => 'evt-2'] + $payload)[0]); // new event, already paid

        $cat = $this->ticketCat('VIP');
        $this->assertEquals(0, $cat['reserved_qty']);
        $this->assertEquals(2, $cat['sold_qty']);
        $this->seeInDatabase('bookings', ['id' => $b['id'], 'status' => 'paid']);
        $this->seeNumRecords(2, 'e_tickets', []);
    }

    public function testCheckInOnceThenRejected(): void
    {
        $b = $this->book('Regular', 1);
        $this->payments->markPaid($this->payments->create($b, 'qris')['id']);
        $token   = $this->db->table('e_tickets')->get()->getRow()->qr_token;
        $officer = $this->db->table('users')->where('email', 'officer@tiketin.test')->get()->getRowArray() + ['role' => 'officer'];

        $this->assertTrue($this->tickets->checkIn($token, $officer)['ok']);
        $second = $this->tickets->checkIn($token, $officer);
        $this->assertFalse($second['ok']);
        $this->assertSame('Tiket sudah digunakan.', $second['message']);
        $this->assertFalse($this->tickets->checkIn('not-a-token', $officer)['ok']);
        $this->seeInDatabase('check_ins', ['status' => 'success']);
        $this->seeInDatabase('check_ins', ['status' => 'rejected']);
    }

    public function testUnassignedOfficerCannotCheckIn(): void
    {
        $b = $this->book('Regular', 1);
        $this->payments->markPaid($this->payments->create($b, 'qris')['id']);
        $this->db->table('event_officers')->truncate();
        $token   = $this->db->table('e_tickets')->get()->getRow()->qr_token;
        $officer = $this->db->table('users')->where('email', 'officer@tiketin.test')->get()->getRowArray() + ['role' => 'officer'];

        $this->assertFalse($this->tickets->checkIn($token, $officer)['ok']);
        $this->seeInDatabase('e_tickets', ['qr_token' => $token, 'status' => 'valid']);
    }

    public function testExpiredBookingReleasesStockAndCannotBePaid(): void
    {
        $b = $this->book('VIP', 3);
        $p = $this->payments->create($b, 'qris');
        $this->db->table('bookings')->where('id', $b['id'])->update(['expired_at' => date('Y-m-d H:i:s', time() - 60)]);

        $this->assertSame(1, $this->bookings->expireStale());
        $this->assertEquals(0, $this->ticketCat('VIP')['reserved_qty']);
        $this->seeInDatabase('payments', ['id' => $p['id'], 'payment_status' => 'expired']);
        $this->assertFalse($this->payments->markPaid($p['id']));
        $this->seeNumRecords(0, 'e_tickets', []);
    }

    public function testReportsBuild(): void
    {
        $b = $this->book('VIP', 2);
        $this->payments->markPaid($this->payments->create($b, 'qris')['id']);
        $admin = ['id' => 1, 'role' => 'admin'];
        $svc   = new ReportService();

        foreach (array_keys(ReportService::TYPES) as $type) {
            $this->assertNotEmpty($svc->build($type, $admin)['rows'], $type);
        }
        $revenue = $svc->build('revenue', $admin)['rows'][0];
        $this->assertEquals(505000, $revenue[4]);
        $this->assertStringStartsWith('%PDF', $svc->pdf($svc->build('attendance', $admin) + ['from' => null, 'to' => null]));
        $this->assertStringStartsWith('PK', $svc->xlsx($svc->build('sales', $admin)));

        // Organizer from another account sees nothing.
        $this->assertSame([], $svc->build('revenue', ['id' => 999, 'role' => 'organizer'])['rows']);
    }
}
