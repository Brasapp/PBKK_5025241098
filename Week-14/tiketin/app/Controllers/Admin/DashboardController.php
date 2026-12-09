<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Services\BookingService;

/** Admin/organizer statistics (PRD 9.4). Officers get a short list of their assigned events. */
class DashboardController extends BaseController
{
    public function index()
    {
        (new BookingService())->expireStale();
        $db = db_connect();

        if ($this->user['role'] === 'officer') {
            return view('admin/dashboard_officer', [
                'events' => $db->table('event_officers eo')->select('e.*')->join('events e', 'e.id = eo.event_id')
                    ->where('eo.officer_id', $this->user['id'])->orderBy('e.event_date')->get()->getResultArray(),
                'recent' => $db->table('check_ins c')->select('c.*, t.ticket_code, t.attendee_name')
                    ->join('e_tickets t', 't.id = c.e_ticket_id')->where('c.officer_id', $this->user['id'])
                    ->orderBy('c.id', 'DESC')->limit(10)->get()->getResultArray(),
            ]);
        }

        $ids     = $this->ownedEventIds();
        $tickets = $db->table('ticket_categories')->selectSum('quota')->selectSum('sold_qty')->selectSum('reserved_qty')
            ->whereIn('event_id', $ids)->where('deleted_at', null)->get()->getRowArray();
        $paid    = $db->table('bookings')->whereIn('event_id', $ids)->where('status', 'paid');

        $since = date('Y-m-d', strtotime('-13 days'));
        $daily = $db->table('bookings')->select('DATE(booking_date) AS d, SUM(total_amount) AS revenue')
            ->whereIn('event_id', $ids)->where('status', 'paid')->where('booking_date >=', $since)
            ->groupBy('DATE(booking_date)')->get()->getResultArray();
        $chart = [];
        for ($i = 13; $i >= 0; $i--) {
            $chart[date('Y-m-d', strtotime("-{$i} days"))] = 0;
        }
        foreach ($daily as $r) {
            $chart[$r['d']] = (float) $r['revenue'];
        }

        $checkins = $db->table('e_tickets t')->select('COUNT(*) AS issued, SUM(CASE WHEN t.status = \'used\' THEN 1 ELSE 0 END) AS used', false)
            ->join('booking_items bi', 'bi.id = t.booking_item_id')->join('bookings b', 'b.id = bi.booking_id')
            ->whereIn('b.event_id', $ids)->get()->getRowArray();

        return view('admin/dashboard', [
            'stats' => [
                'events'       => model('EventModel')->whereIn('id', $ids)->countAllResults(),
                'sold'         => (int) $tickets['sold_qty'],
                'available'    => (int) $tickets['quota'] - (int) $tickets['sold_qty'] - (int) $tickets['reserved_qty'],
                'transactions' => (clone $paid)->countAllResults(false),
                'revenue'      => (float) ($paid->selectSum('total_amount')->get()->getRow()->total_amount ?? 0),
                'issued'       => (int) $checkins['issued'],
                'checked_in'   => (int) $checkins['used'],
            ],
            'chart'   => $chart,
            'recent'  => $db->table('bookings b')->select('b.*, e.event_name')->join('events e', 'e.id = b.event_id')
                ->whereIn('b.event_id', $ids)->orderBy('b.id', 'DESC')->limit(8)->get()->getResultArray(),
            'popular' => $db->table('events e')->select('e.event_name, e.event_date, SUM(t.sold_qty) AS sold, SUM(t.quota) AS quota')
                ->join('ticket_categories t', 't.event_id = e.id')->whereIn('e.id', $ids)
                ->groupBy('e.id, e.event_name, e.event_date')->orderBy('sold', 'DESC')->limit(5)->get()->getResultArray(),
        ]);
    }
}
