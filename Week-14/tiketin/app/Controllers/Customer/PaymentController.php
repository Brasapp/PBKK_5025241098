<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Services\PaymentService;
use App\Services\ServiceException;
use CodeIgniter\Exceptions\PageNotFoundException;

class PaymentController extends BaseController
{
    public function store()
    {
        $booking = model('BookingModel')->where([
            'booking_code' => (string) $this->request->getPost('booking_code'),
            'user_id'      => $this->user['id'],
        ])->first() ?? throw PageNotFoundException::forPageNotFound();

        try {
            $payment = (new PaymentService())->create($booking, (string) $this->request->getPost('payment_method'));
        } catch (ServiceException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->to('/sandbox/pay/' . $payment['payment_reference']);
    }
}
