<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;

/** E-ticket issuing and QR check-in (PRD 4.6, 4.7, 11.4). */
class TicketService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? db_connect();
    }

    /** One e-ticket per seat. Caller owns the transaction. */
    public function issue(int $bookingId): int
    {
        $booking = $this->db->table('bookings')->where('id', $bookingId)->get()->getRowArray();
        $n       = 0;
        foreach ($this->db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray() as $item) {
            for ($i = 0; $i < (int) $item['quantity']; $i++) {
                $this->db->table('e_tickets')->insert([
                    'booking_item_id' => $item['id'],
                    'ticket_code'     => 'ET-' . strtoupper(bin2hex(random_bytes(5))),
                    'attendee_name'   => $booking['customer_name'],
                    'attendee_email'  => $booking['customer_email'],
                    'qr_token'        => bin2hex(random_bytes(20)), // unguessable, not the ticket number
                    'status'          => 'valid',
                    'issued_at'       => date('Y-m-d H:i:s'),
                ]);
                $n++;
            }
        }

        return $n;
    }

    /** Ticket + booking + event + category for a QR token, or null. */
    public function findByToken(string $token): ?array
    {
        return $this->db->table('e_tickets t')
            ->select('t.*, b.booking_code, b.status AS booking_status, e.id AS event_id, e.event_name, e.organizer_id, tc.ticket_name')
            ->join('booking_items bi', 'bi.id = t.booking_item_id')
            ->join('bookings b', 'b.id = bi.booking_id')
            ->join('events e', 'e.id = b.event_id')
            ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
            ->where('t.qr_token', $token)
            ->get()->getRowArray();
    }

    /**
     * Validate and consume a ticket. $officer = session user (id, role).
     *
     * @return array{ok:bool,message:string,ticket:?array}
     */
    public function checkIn(string $token, array $officer, ?int $eventId = null): array
    {
        $ticket = $this->findByToken(trim($token));
        if (! $ticket) {
            return ['ok' => false, 'message' => 'Tiket tidak dikenal / QR tidak valid.', 'ticket' => null];
        }
        if (! $this->canValidate($officer, (int) $ticket['event_id'], (int) $ticket['organizer_id'])) {
            return ['ok' => false, 'message' => 'Anda tidak ditugaskan pada acara ini.', 'ticket' => null];
        }

        $reject = null;
        if ($eventId && (int) $ticket['event_id'] !== $eventId) {
            $reject = "Tiket untuk acara lain ({$ticket['event_name']}).";
        } elseif ($ticket['booking_status'] !== 'paid') {
            $reject = 'Booking belum dibayar.';
        } else {
            // Atomic: of two officers scanning at once, exactly one gets affectedRows = 1.
            $this->db->table('e_tickets')->where(['id' => $ticket['id'], 'status' => 'valid'])->update(['status' => 'used']);
            if ($this->db->affectedRows() !== 1) {
                $reject = $ticket['status'] === 'cancelled' ? 'Tiket dibatalkan.' : 'Tiket sudah digunakan.';
            }
        }

        $this->db->table('check_ins')->insert([
            'e_ticket_id'  => $ticket['id'],
            'officer_id'   => $officer['id'],
            'checkin_time' => date('Y-m-d H:i:s'),
            'status'       => $reject ? 'rejected' : 'success',
        ]);

        return $reject
            ? ['ok' => false, 'message' => $reject, 'ticket' => $ticket]
            : ['ok' => true, 'message' => 'Check-in berhasil.', 'ticket' => array_merge($ticket, ['status' => 'used'])];
    }

    public function canValidate(array $user, int $eventId, int $organizerId): bool
    {
        return match ($user['role']) {
            'admin'     => true,
            'organizer' => $organizerId === (int) $user['id'],
            'officer'   => $this->db->table('event_officers')->where(['event_id' => $eventId, 'officer_id' => $user['id']])->countAllResults() > 0,
            default     => false,
        };
    }
}
