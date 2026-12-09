<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class BookingController extends BaseController
{
    public function index()
    {
        $m = model('BookingModel')->select('bookings.*, e.event_name')->join('events e', 'e.id = bookings.event_id')
            ->whereIn('bookings.event_id', $this->ownedEventIds());
        if ($status = $this->request->getGet('status')) {
            $m->where('bookings.status', $status);
        }

        return view('admin/bookings/index', ['bookings' => $m->orderBy('bookings.id', 'DESC')->findAll(), 'status' => $status]);
    }

    public function show(string $code)
    {
        $booking = model('BookingModel')->select('bookings.*, e.event_name, e.event_date')->join('events e', 'e.id = bookings.event_id')
            ->where('booking_code', $code)->whereIn('bookings.event_id', $this->ownedEventIds())->first()
            ?? throw PageNotFoundException::forPageNotFound();
        $db = db_connect();

        return view('admin/bookings/show', [
            'booking'  => $booking,
            'items'    => $db->table('booking_items bi')->select('bi.*, t.ticket_name')->join('ticket_categories t', 't.id = bi.ticket_category_id')
                ->where('bi.booking_id', $booking['id'])->get()->getResultArray(),
            'payments' => model('PaymentModel')->where('booking_id', $booking['id'])->orderBy('id', 'DESC')->findAll(),
            'tickets'  => $db->table('e_tickets t')->select('t.*')->join('booking_items bi', 'bi.id = t.booking_item_id')
                ->where('bi.booking_id', $booking['id'])->get()->getResultArray(),
        ]);
    }
}
