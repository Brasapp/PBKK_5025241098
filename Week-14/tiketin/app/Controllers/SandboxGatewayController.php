<?php

namespace App\Controllers;

use App\Services\PaymentService;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Simulated payment gateway page. "Pay" builds the same signed callback a real gateway would send
 * and runs it through the webhook handler, so the production code path is exercised end to end.
 * shortcut: no real gateway; swap in Midtrans/Xendit Snap + their webhook format for production.
 */
class SandboxGatewayController extends BaseController
{
    public function show(string $reference)
    {
        return view('sandbox/pay', $this->load($reference));
    }

    public function process(string $reference)
    {
        $data   = $this->load($reference);
        $status = $this->request->getPost('result') === 'paid' ? 'paid' : 'failed';
        $body   = json_encode([
            'event_id'  => 'sbx-' . bin2hex(random_bytes(8)),
            'reference' => $reference,
            'status'    => $status,
            'amount'    => $data['payment']['amount'],
        ]);
        $svc       = new PaymentService();
        [$code, $msg] = $svc->handleWebhook($body, $svc->sign($body));

        return redirect()->to('/customer/bookings/' . $data['booking']['booking_code'])
            ->with($code === 200 && $status === 'paid' ? 'success' : 'error', $code === 200
                ? ($status === 'paid' ? 'Pembayaran berhasil. E-ticket telah diterbitkan.' : 'Pembayaran gagal. Silakan coba lagi.')
                : "Gateway: {$msg}");
    }

    private function load(string $reference): array
    {
        $payment = model('PaymentModel')->where('payment_reference', $reference)->first();
        $booking = $payment ? model('BookingModel')->find($payment['booking_id']) : null;
        if (! $booking || (int) $booking['user_id'] !== (int) $this->user['id']) {
            throw PageNotFoundException::forPageNotFound();
        }

        return ['payment' => $payment, 'booking' => $booking, 'methods' => config('Tiketin')->paymentMethods];
    }
}
