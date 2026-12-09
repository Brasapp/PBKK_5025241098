<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Services\BookingService;

class DashboardController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireStale();
        $uid = $this->user['id'];

        return view('customer/dashboard', [
            'pending'  => model('BookingModel')->where(['user_id' => $uid, 'status' => 'pending'])->countAllResults(),
            'paid'     => model('BookingModel')->where(['user_id' => $uid, 'status' => 'paid'])->countAllResults(),
            'tickets'  => db_connect()->table('e_tickets t')->join('booking_items bi', 'bi.id = t.booking_item_id')
                ->join('bookings b', 'b.id = bi.booking_id')->where(['b.user_id' => $uid, 't.status' => 'valid'])->countAllResults(),
            'bookings' => model('BookingModel')->select('bookings.*, e.event_name, e.event_date')
                ->join('events e', 'e.id = bookings.event_id')->where('user_id', $uid)
                ->orderBy('bookings.id', 'DESC')->findAll(5),
        ]);
    }
}
