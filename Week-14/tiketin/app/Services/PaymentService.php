<?php

namespace App\Services;

use App\Models\ActivityLogModel;
use CodeIgniter\Database\BaseConnection;
use Config\Tiketin;

/**
 * Payments and the gateway webhook (PRD 11.5): signature check, reference + amount match,
 * legal status transition only, idempotent, and every callback logged in payment_logs.
 */
class PaymentService
{
    private BaseConnection $db;
    private Tiketin $config;

    public function __construct(?BaseConnection $db = null, ?Tiketin $config = null)
    {
        $this->db     = $db ?? db_connect();
        $this->config = $config ?? config('Tiketin');
    }

    public function sign(string $rawBody): string
    {
        return hash_hmac('sha256', $rawBody, $this->config->webhookSecret);
    }

    /** Start a payment attempt for a pending booking. */
    public function create(array $booking, string $method): array
    {
        if (! isset($this->config->paymentMethods[$method])) {
            throw new ServiceException('Metode pembayaran tidak dikenal.');
        }
        if ($booking['status'] !== 'pending' || $booking['expired_at'] < date('Y-m-d H:i:s')) {
            throw new ServiceException('Booking tidak dapat dibayar (sudah dibayar, dibatalkan, atau kedaluwarsa).');
        }
        $now = date('Y-m-d H:i:s');
        $row = [
            'booking_id'        => $booking['id'],
            'payment_reference' => 'PAY-' . strtoupper(bin2hex(random_bytes(6))),
            'payment_method'    => $method,
            'amount'            => $booking['total_amount'],
            'payment_status'    => 'pending',
            'created_at'        => $now,
            'updated_at'        => $now,
        ];
        $this->db->table('payments')->insert($row);

        return $row + ['id' => (int) $this->db->insertID()];
    }

    /**
     * Process a gateway callback. Body: {"event_id","reference","status":"paid|failed|expired","amount"}.
     *
     * @return array{0:int,1:string} [http status, message]
     */
    public function handleWebhook(string $rawBody, ?string $signature): array
    {
        $valid   = $signature !== null && hash_equals($this->sign($rawBody), $signature);
        $data    = json_decode($rawBody, true);
        $eventId = is_array($data) ? (string) ($data['event_id'] ?? '') : '';
        $payment = is_array($data) && isset($data['reference'])
            ? $this->db->table('payments')->where('payment_reference', (string) $data['reference'])->get()->getRowArray()
            : null;

        // Replay of an event we already handled: acknowledge, do nothing.
        $seen = $valid && $eventId !== '' && $this->db->table('payment_logs')
            ->where(['gateway_event_id' => $eventId, 'signature_valid' => 1])->countAllResults() > 0;

        $this->db->table('payment_logs')->insert([
            'payment_id'       => $payment['id'] ?? null,
            'gateway_event_id' => $eventId ?: null,
            'payload'          => mb_substr($rawBody, 0, 60000),
            'signature_valid'  => $valid ? 1 : 0,
            'processed_at'     => date('Y-m-d H:i:s'),
        ]);

        if (! $valid) {
            return [401, 'Invalid signature'];
        }
        if ($seen) {
            return [200, 'Duplicate event ignored'];
        }
        if (! $payment) {
            return [404, 'Unknown payment reference'];
        }
        if (round((float) ($data['amount'] ?? -1), 2) !== round((float) $payment['amount'], 2)) {
            return [422, 'Amount mismatch'];
        }

        return match ($data['status'] ?? '') {
            'paid'              => $this->markPaid((int) $payment['id']) ? [200, 'Paid'] : [409, 'Payment or booking not pending'],
            'failed', 'expired' => $this->markFailed((int) $payment['id'], $data['status']) ? [200, 'Updated'] : [409, 'Payment not pending'],
            default             => [422, 'Unknown status'],
        };
    }

    /**
     * pending -> paid, booking pending -> paid, stock reserved -> sold, e-tickets issued; all-or-nothing.
     * Returns false when the payment/booking was no longer pending (idempotent).
     */
    public function markPaid(int $paymentId, ?int $actorId = null): bool
    {
        $now = date('Y-m-d H:i:s');
        $this->db->transBegin();

        try {
            $this->db->table('payments')->where(['id' => $paymentId, 'payment_status' => 'pending'])
                ->update(['payment_status' => 'paid', 'paid_at' => $now, 'updated_at' => $now]);
            if ($this->db->affectedRows() !== 1) {
                $this->db->transRollback();

                return false;
            }
            $payment = $this->db->table('payments')->where('id', $paymentId)->get()->getRowArray();

            // Only one successful payment may complete a booking.
            $this->db->table('bookings')->where(['id' => $payment['booking_id'], 'status' => 'pending'])
                ->update(['status' => 'paid', 'updated_at' => $now]);
            if ($this->db->affectedRows() !== 1) {
                // shortcut: money for an expired/cancelled booking is rejected here and must be refunded manually; automate when refunds land.
                $this->db->transRollback();

                return false;
            }

            foreach ($this->db->table('booking_items')->where('booking_id', $payment['booking_id'])->get()->getResultArray() as $item) {
                $q = (int) $item['quantity'];
                $this->db->table('ticket_categories')
                    ->set('reserved_qty', "reserved_qty - {$q}", false)
                    ->set('sold_qty', "sold_qty + {$q}", false)
                    ->where('id', $item['ticket_category_id'])
                    ->where("reserved_qty >= {$q}", null, false)
                    ->update();
                if ($this->db->affectedRows() !== 1) {
                    throw new \RuntimeException("Stock inconsistency on ticket category {$item['ticket_category_id']}");
                }
            }

            (new TicketService($this->db))->issue((int) $payment['booking_id']);

            // Other attempts for this booking can no longer succeed.
            $this->db->table('payments')
                ->where(['booking_id' => $payment['booking_id'], 'payment_status' => 'pending'])
                ->update(['payment_status' => 'failed', 'updated_at' => $now]);

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();

            throw $e;
        }

        ActivityLogModel::log($actorId, 'payment.paid', "Pembayaran {$payment['payment_reference']} lunas");

        return true;
    }

    public function markFailed(int $paymentId, string $status = 'failed'): bool
    {
        $this->db->table('payments')->where(['id' => $paymentId, 'payment_status' => 'pending'])
            ->update(['payment_status' => $status, 'updated_at' => date('Y-m-d H:i:s')]);

        return $this->db->affectedRows() === 1;
    }
}
