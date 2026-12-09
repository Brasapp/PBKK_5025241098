<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function index()
    {
        $base = static fn () => model('EventModel')
            ->select('events.*, c.category_name')
            ->join('event_categories c', 'c.id = events.category_id', 'left')
            ->where('events.status', 'published')
            ->where('events.event_date >=', date('Y-m-d'));

        $db = db_connect();
        $tc = $db->prefixTable('ticket_categories');
        $ev = $db->prefixTable('events');

        return view('home', [
            'categories' => model('EventCategoryModel')->findAll(),
            'latest'     => $base()->orderBy('events.created_at', 'DESC')->findAll(6),
            'popular'    => $base()
                ->select("(SELECT COALESCE(SUM(sold_qty),0) FROM {$tc} t WHERE t.event_id = {$ev}.id) AS sold", false)
                ->orderBy('sold', 'DESC')->findAll(3),
        ]);
    }
}
