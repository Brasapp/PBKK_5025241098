<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\PaymentService;
use CodeIgniter\Exceptions\PageNotFoundException;

class PaymentController extends BaseController
{
    public function index()
    {
        $m = model('PaymentModel')->select('payments.*, b.booking_code, b.customer_name, e.event_name')
            ->join('bookings b', 'b.id = payments.booking_id')->join('events e', 'e.id = b.event_id')
            ->whereIn('b.event_id', $this->ownedEventIds());
        if ($status = $this->request->getGet('status')) {
            $m->where('payments.payment_status', $status);
        }

        return view('admin/payments', ['payments' => $m->orderBy('payments.id', 'DESC')->findAll(), 'status' => $status]);
    }

    /** Manual confirmation (e.g. bank transfer checked by hand). Same path as a paid webhook. */
    public function verify(int $id)
    {
        $payment = model('PaymentModel')->select('payments.*')->join('bookings b', 'b.id = payments.booking_id')
            ->where('payments.id', $id)->whereIn('b.event_id', $this->ownedEventIds())->first()
            ?? throw PageNotFoundException::forPageNotFound();

        return (new PaymentService())->markPaid((int) $payment['id'], (int) $this->user['id'])
            ? redirect()->back()->with('success', 'Pembayaran diverifikasi, e-ticket diterbitkan.')
            : redirect()->back()->with('error', 'Pembayaran atau booking sudah tidak berstatus pending.');
    }
}
