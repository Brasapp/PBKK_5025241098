<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Ticket categories per event: price, quota, sale period, max per order, active flag (FR-018..FR-025). */
class TicketController extends BaseController
{
    public function index(int $eventId)
    {
        return view('admin/tickets', [
            'event'   => $this->ownedEvent($eventId),
            'tickets' => model('TicketCategoryModel')->where('event_id', $eventId)->orderBy('price')->findAll(),
        ]);
    }

    public function create(int $eventId)
    {
        $this->ownedEvent($eventId);
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        model('TicketCategoryModel')->insert($this->payload() + ['event_id' => $eventId]);
        ActivityLogModel::log($this->user['id'], 'ticket.create', "Kategori tiket untuk acara #{$eventId}");

        return redirect()->back()->with('success', 'Kategori tiket ditambahkan.');
    }

    public function update(int $id)
    {
        $ticket = $this->find($id);
        if (! $this->validate($this->rules())) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $data = $this->payload();
        if ($data['quota'] < $ticket['sold_qty'] + $ticket['reserved_qty']) {
            return redirect()->back()->with('error', 'Kuota tidak boleh lebih kecil dari tiket terjual + direservasi (' . ($ticket['sold_qty'] + $ticket['reserved_qty']) . ').');
        }
        model('TicketCategoryModel')->update($id, $data);
        ActivityLogModel::log($this->user['id'], 'ticket.update', "Kategori tiket #{$id} diubah");

        return redirect()->back()->with('success', 'Kategori tiket diperbarui.');
    }

    public function delete(int $id)
    {
        $ticket = $this->find($id);
        if ($ticket['sold_qty'] + $ticket['reserved_qty'] > 0) {
            model('TicketCategoryModel')->update($id, ['status' => 'inactive']);

            return redirect()->back()->with('success', 'Tiket sudah terjual, kategori dinonaktifkan.');
        }
        model('TicketCategoryModel')->delete($id);

        return redirect()->back()->with('success', 'Kategori tiket dihapus.');
    }

    private function find(int $id): array
    {
        $ticket = model('TicketCategoryModel')->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $this->ownedEvent((int) $ticket['event_id']);

        return $ticket;
    }

    private function rules(): array
    {
        return [
            'ticket_name'   => 'required|max_length[100]',
            'price'         => 'required|decimal|greater_than_equal_to[0]',
            'quota'         => 'required|is_natural',
            'max_per_order' => 'required|is_natural_no_zero',
            'sale_start'    => 'permit_empty',
            'sale_end'      => 'permit_empty',
            'status'        => 'required|in_list[active,inactive]',
        ];
    }

    private function payload(): array
    {
        $d = $this->request->getPost(['ticket_name', 'price', 'quota', 'max_per_order', 'sale_start', 'sale_end', 'status']);
        foreach (['sale_start', 'sale_end'] as $k) {
            $d[$k] = $d[$k] ? date('Y-m-d H:i:s', strtotime($d[$k])) : null;
        }
        $d['quota'] = (int) $d['quota'];

        return $d;
    }
}
