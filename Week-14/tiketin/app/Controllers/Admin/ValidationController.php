<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\TicketService;

/** QR scan + check-in (FR-052..FR-060). */
class ValidationController extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $events = match ($this->user['role']) {
            'officer' => $db->table('event_officers eo')->select('e.id, e.event_name, e.event_date')->join('events e', 'e.id = eo.event_id')
                ->where('eo.officer_id', $this->user['id'])->orderBy('e.event_date')->get()->getResultArray(),
            default => model('EventModel')->select('id, event_name, event_date')->whereIn('id', $this->ownedEventIds())
                ->orderBy('event_date', 'DESC')->findAll(),
        };
        $eventIds = array_column($events, 'id') ?: [0];

        return view('admin/checkin', [
            'events'  => $events,
            'history' => $db->table('check_ins c')
                ->select('c.*, t.ticket_code, t.attendee_name, e.event_name, u.name AS officer_name')
                ->join('e_tickets t', 't.id = c.e_ticket_id')
                ->join('booking_items bi', 'bi.id = t.booking_item_id')
                ->join('bookings b', 'b.id = bi.booking_id')
                ->join('events e', 'e.id = b.event_id')
                ->join('users u', 'u.id = c.officer_id')
                ->whereIn('b.event_id', $eventIds)
                ->orderBy('c.id', 'DESC')->limit(50)->get()->getResultArray(),
        ]);
    }

    /** JSON for the scanner; plain redirect for the manual-entry form without JS. */
    public function validateTicket()
    {
        $result = (new TicketService())->checkIn(
            (string) $this->request->getPost('token'),
            $this->user,
            (int) $this->request->getPost('event_id') ?: null
        );
        $t = $result['ticket'];
        $payload = [
            'ok'      => $result['ok'],
            'message' => $result['message'],
            'ticket'  => $t ? array_intersect_key($t, array_flip(['ticket_code', 'attendee_name', 'event_name', 'ticket_name', 'booking_code', 'status'])) : null,
        ];

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($payload + ['csrf' => csrf_hash()]);
        }

        return redirect()->back()->with($result['ok'] ? 'success' : 'error', $result['message'] . ($t ? " ({$t['ticket_code']} - {$t['attendee_name']})" : ''));
    }
}
