<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class ETicketController extends BaseController
{
    public function index()
    {
        return view('admin/etickets', [
            'tickets' => db_connect()->table('e_tickets t')
                ->select('t.*, b.booking_code, e.event_name, tc.ticket_name')
                ->join('booking_items bi', 'bi.id = t.booking_item_id')
                ->join('bookings b', 'b.id = bi.booking_id')
                ->join('events e', 'e.id = b.event_id')
                ->join('ticket_categories tc', 'tc.id = bi.ticket_category_id')
                ->whereIn('b.event_id', $this->ownedEventIds())
                ->orderBy('t.id', 'DESC')->get()->getResultArray(),
        ]);
    }
}
