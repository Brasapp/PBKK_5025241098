<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use CodeIgniter\Database\BaseConnection;
use Config\Tiketin;

/**
 * Booking + stock reservation. Stock rule (PRD 8.4): available = quota - reserved_qty - sold_qty.
 * Every stock change is a single conditional UPDATE, so two buyers can never both take the last seat.
 */
class BookingService
{
    private BaseConnection $db;
    private Tiketin $config;

    public function __construct(?BaseConnection $db = null, ?Tiketin $config = null)
    {
        $this->db     = $db ?? db_connect();
        $this->config = $config ?? config('Tiketin');
    }

    /** PRD 11.1: Total = (price x qty) + admin fee - discount. */
    public static function total(float $subtotal, float $adminFee, float $discount = 0): float
    {
        return max(0, $subtotal + $adminFee - $discount);
    }

    /**
     * @param array<int,int|string> $quantities ticket_category_id => qty
     * @param array{name:string,email:string,phone?:string} $contact
     */
    public function create(int $userId, int $eventId, array $quantities, array $contact): array
    {
        $this->expireStale();

        $event = $this->db->table('events')->where(['id' => $eventId, 'status' => 'published', 'deleted_at' => null])->get()->getRowArray();
        if (! $event || $event['event_date'] < date('Y-m-d')) {
            throw new ServiceException('Acara tidak tersedia untuk dipesan.');
        }

        $quantities = array_filter(array_map('intval', $quantities), static fn ($q) => $q > 0);
        if ($quantities === []) {
            throw new ServiceException('Pilih minimal satu tiket.');
        }

        $now   = date('Y-m-d H:i:s');
        $items = [];
        foreach ($quantities as $catId => $qty) {
            $cat = $this->db->table('ticket_categories')
                ->where(['id' => (int) $catId, 'event_id' => $eventId, 'status' => 'active', 'deleted_at' => null])
                ->get()->getRowArray();
            if (! $cat) {
                throw new ServiceException('Kategori tiket tidak valid.');
            }
            if (($cat['sale_start'] && $now < $cat['sale_start']) || ($cat['sale_end'] && $now > $cat['sale_end'])) {
                throw new ServiceException("Penjualan tiket {$cat['ticket_name']} belum dibuka atau sudah ditutup.");
            }
            if ($qty > (int) $cat['max_per_order']) {
                throw new ServiceException("Maksimal {$cat['max_per_order']} tiket {$cat['ticket_name']} per pesanan.");
            }
            $items[] = ['cat' => $cat, 'qty' => $qty];
        }

        $this->db->transBegin();

        try {
            $subtotal = 0;
            foreach ($items as $it) {
                $qty = $it['qty'];
                $this->db->table('ticket_categories')
                    ->set('reserved_qty', "reserved_qty + {$qty}", false)
                    ->where('id', $it['cat']['id'])
                    ->where("reserved_qty + sold_qty + {$qty} <= quota", null, false)
                    ->update();
                if ($this->db->affectedRows() !== 1) {
                    throw new ServiceException("Stok tiket {$it['cat']['ticket_name']} tidak mencukupi.");
                }
                $subtotal += $it['cat']['price'] * $qty;
            }

            $fee  = $this->config->adminFee;
            $code = 'TKT' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));
            $this->db->table('bookings')->insert([
                'booking_code'   => $code,
                'user_id'        => $userId,
                'event_id'       => $eventId,
                'customer_name'  => $contact['name'],
                'customer_email' => $contact['email'],
                'customer_phone' => $contact['phone'] ?? null,
                'booking_date'   => $now,
                'subtotal'       => $subtotal,
                'admin_fee'      => $fee,
                'discount'       => 0,
                'total_amount'   => self::total($subtotal, $fee),
                'status'         => 'pending',
                'expired_at'     => date('Y-m-d H:i:s', time() + $this->config->paymentTimeout * 60),
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
            $bookingId = (int) $this->db->insertID();

            foreach ($items as $it) {
                $this->db->table('booking_items')->insert([
                    'booking_id'         => $bookingId,
                    'ticket_category_id' => $it['cat']['id'],
                    'quantity'           => $it['qty'],
                    'unit_price'         => $it['cat']['price'], // price snapshot
                    'subtotal'           => $it['cat']['price'] * $it['qty'],
                ]);
            }
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }

        ActivityLogModel::log($userId, 'booking.create', "Booking {$code} dibuat");

        return $this->db->table('bookings')->where('id', $bookingId)->get()->getRowArray();
    }

    /**
     * Move a pending booking to expired/cancelled and give its reserved stock back.
     * Returns false if the booking was no longer pending (already paid, expired, ...).
     */
    public function release(int $bookingId, string $status): bool
    {
        $this->db->transBegin();

        try {
            $this->db->table('bookings')->where(['id' => $bookingId, 'status' => 'pending'])
                ->update(['status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);
            if ($this->db->affectedRows() !== 1) {
                $this->db->transRollback();

                return false;
            }
            foreach ($this->db->table('booking_items')->where('booking_id', $bookingId)->get()->getResultArray() as $item) {
                $q = (int) $item['quantity'];
                $this->db->table('ticket_categories')
                    ->set('reserved_qty', "reserved_qty - {$q}", false)
                    ->where('id', $item['ticket_category_id'])
                    ->where("reserved_qty >= {$q}", null, false)
                    ->update();
            }
            $this->db->table('payments')->where(['booking_id' => $bookingId, 'payment_status' => 'pending'])
                ->update(['payment_status' => $status === 'expired' ? 'expired' : 'failed', 'updated_at' => date('Y-m-d H:i:s')]);
            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }

        return true;
    }

    /** Expire every pending booking past its payment deadline. Returns how many expired. */
    public function expireStale(): int
    {
        $ids = array_column(
            $this->db->table('bookings')->select('id')->where('status', 'pending')->where('expired_at <', date('Y-m-d H:i:s'))->get()->getResultArray(),
            'id'
        );
        $n = 0;
        foreach ($ids as $id) {
            $n += $this->release((int) $id, 'expired') ? 1 : 0;
        }

        return $n;
    }
}
