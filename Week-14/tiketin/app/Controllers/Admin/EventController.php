<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

/** Event CRUD (FR-008..FR-014). Organizers only see and edit their own events. */
class EventController extends BaseController
{
    public function index()
    {
        $m = model('EventModel')->select('events.*, c.category_name, u.name AS organizer_name')
            ->join('event_categories c', 'c.id = events.category_id', 'left')
            ->join('users u', 'u.id = events.organizer_id', 'left');
        if (! $this->isAdmin()) {
            $m->where('events.organizer_id', $this->user['id']);
        }
        if ($status = $this->request->getGet('status')) {
            $m->where('events.status', $status);
        }

        return view('admin/events/index', ['events' => $m->orderBy('events.event_date', 'DESC')->findAll(), 'status' => $status]);
    }

    public function new()
    {
        return view('admin/events/form', $this->formData(null));
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data         = $this->payload();
        $data['slug'] = url_title($data['event_name'], '-', true) . '-' . bin2hex(random_bytes(2));
        if ($poster = $this->storePoster()) {
            $data['poster'] = $poster;
        }
        $id = model('EventModel')->insert($data);
        ActivityLogModel::log($this->user['id'], 'event.create', "Acara #{$id} {$data['event_name']}");

        return redirect()->to("/admin/events/{$id}/tickets")->with('success', 'Acara dibuat. Tambahkan kategori tiket.');
    }

    public function edit(int $id)
    {
        $event = $this->ownedEvent($id);
        $db    = db_connect();

        return view('admin/events/form', $this->formData($event) + [
            'officers' => $db->table('users u')->select('u.id, u.name, u.email')->join('roles r', 'r.id = u.role_id')
                ->where(['r.role_name' => 'officer', 'u.status' => 'active', 'u.deleted_at' => null])->get()->getResultArray(),
            'assigned' => $db->table('event_officers eo')->select('eo.*, u.name, u.email')->join('users u', 'u.id = eo.officer_id')
                ->where('eo.event_id', $id)->get()->getResultArray(),
        ]);
    }

    public function update(int $id)
    {
        $event = $this->ownedEvent($id);
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->payload();
        if ($poster = $this->storePoster()) {
            $data['poster'] = $poster;
            if ($event['poster']) {
                @unlink(FCPATH . 'uploads/posters/' . $event['poster']);
            }
        }
        model('EventModel')->update($id, $data);
        ActivityLogModel::log($this->user['id'], 'event.update', "Acara #{$id} diubah");

        return redirect()->to('/admin/events')->with('success', 'Acara diperbarui.');
    }

    /** Events with bookings are archived (kept for history); empty ones are soft-deleted. */
    public function delete(int $id)
    {
        $this->ownedEvent($id);
        if (model('BookingModel')->where('event_id', $id)->countAllResults() > 0) {
            model('EventModel')->update($id, ['status' => 'archived']);
            $msg = 'Acara memiliki transaksi sehingga diarsipkan.';
        } else {
            model('EventModel')->delete($id);
            $msg = 'Acara dihapus.';
        }
        ActivityLogModel::log($this->user['id'], 'event.delete', "Acara #{$id}: {$msg}");

        return redirect()->to('/admin/events')->with('success', $msg);
    }

    public function assignOfficer(int $id)
    {
        $this->ownedEvent($id);
        $officerId = (int) $this->request->getPost('officer_id');
        $isOfficer = db_connect()->table('users u')->join('roles r', 'r.id = u.role_id')
            ->where(['u.id' => $officerId, 'r.role_name' => 'officer'])->countAllResults() > 0;
        $exists    = model('EventOfficerModel')->where(['event_id' => $id, 'officer_id' => $officerId])->countAllResults() > 0;
        if ($isOfficer && ! $exists) {
            model('EventOfficerModel')->insert(['event_id' => $id, 'officer_id' => $officerId, 'assigned_at' => date('Y-m-d H:i:s')]);
        }

        return redirect()->back()->with('success', 'Petugas ditugaskan.');
    }

    public function removeOfficer(int $id, int $officerId)
    {
        $this->ownedEvent($id);
        model('EventOfficerModel')->where(['event_id' => $id, 'officer_id' => $officerId])->delete();

        return redirect()->back()->with('success', 'Petugas dilepas dari acara.');
    }

    private function formData(?array $event): array
    {
        return [
            'event'      => $event,
            'categories' => model('EventCategoryModel')->findAll(),
            'organizers' => $this->isAdmin()
                ? model('UserModel')->select('users.id, users.name')->join('roles r', 'r.id = users.role_id')
                    ->whereIn('r.role_name', ['organizer', 'admin'])->findAll()
                : [],
        ];
    }

    private function rules(): array
    {
        return [
            'event_name'  => 'required|max_length[150]',
            'category_id' => 'required|is_not_unique[event_categories.id]',
            'description' => 'permit_empty',
            'event_date'  => 'required|valid_date[Y-m-d]',
            'start_time'  => 'required',
            'end_time'    => 'permit_empty',
            'venue'       => 'required|max_length[150]',
            'address'     => 'permit_empty|max_length[255]',
            'status'      => 'required|in_list[draft,published,archived]',
            'organizer_id' => 'permit_empty|is_natural_no_zero',
            // MIME sniffed server-side, random filename, stored outside any executable path.
            'poster'      => 'permit_empty|is_image[poster]|mime_in[poster,image/jpeg,image/png,image/webp]|max_size[poster,2048]',
        ];
    }

    private function payload(): array
    {
        $data = $this->request->getPost(['event_name', 'category_id', 'description', 'event_date', 'start_time', 'end_time', 'venue', 'address', 'status']);
        $data['end_time']     = $data['end_time'] ?: null;
        $data['organizer_id'] = $this->isAdmin() && $this->request->getPost('organizer_id')
            ? (int) $this->request->getPost('organizer_id')
            : (int) $this->user['id'];

        return $data;
    }

    private function storePoster(): ?string
    {
        $file = $this->request->getFile('poster');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        $name = $file->getRandomName();
        $file->move(FCPATH . 'uploads/posters', $name);

        return $name;
    }
}
