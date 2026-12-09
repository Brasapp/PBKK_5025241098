<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

/** Public event listing, search, filter and detail (FR-015, FR-016, FR-026). */
class EventController extends BaseController
{
    public function index()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $category = (int) $this->request->getGet('category');

        $m = model('EventModel')
            ->select('events.*, c.category_name')
            ->join('event_categories c', 'c.id = events.category_id', 'left')
            ->where('events.status', 'published')
            ->where('events.event_date >=', date('Y-m-d'));
        if ($q !== '') {
            $m->groupStart()->like('events.event_name', $q)->orLike('events.venue', $q)->orLike('events.address', $q)->groupEnd();
        }
        if ($category) {
            $m->where('events.category_id', $category);
        }

        return view('events/index', [
            'events'     => $m->orderBy('events.event_date')->paginate(9),
            'pager'      => $m->pager,
            'categories' => model('EventCategoryModel')->findAll(),
            'q'          => $q,
            'category'   => $category,
        ]);
    }

    public function show(string $slug)
    {
        $event = model('EventModel')
            ->select('events.*, c.category_name, u.name AS organizer_name')
            ->join('event_categories c', 'c.id = events.category_id', 'left')
            ->join('users u', 'u.id = events.organizer_id', 'left')
            ->where(['events.slug' => $slug, 'events.status' => 'published'])
            ->first();
        if (! $event) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('events/show', [
            'event'   => $event,
            'tickets' => model('TicketCategoryModel')->where(['event_id' => $event['id'], 'status' => 'active'])->orderBy('price')->findAll(),
            'fee'     => config('Tiketin')->adminFee,
        ]);
    }
}
