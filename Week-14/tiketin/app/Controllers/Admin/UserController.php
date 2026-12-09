<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/** Admin-only user management (FR-005, FR-007). */
class UserController extends BaseController
{
    public function index()
    {
        return view('admin/users/index', [
            'users' => model('UserModel')->select('users.*, r.role_name')->join('roles r', 'r.id = users.role_id')->orderBy('users.id', 'DESC')->findAll(),
        ]);
    }

    public function new()
    {
        return view('admin/users/form', ['account' => null, 'roles' => model('RoleModel')->findAll()]);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $id = model('UserModel')->insert($this->payload() + ['password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)]);
        ActivityLogModel::log($this->user['id'], 'user.create', "User #{$id} dibuat");

        return redirect()->to('/admin/users')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(int $id)
    {
        return view('admin/users/form', ['account' => $this->find($id), 'roles' => model('RoleModel')->findAll()]);
    }

    public function update(int $id)
    {
        $this->find($id);
        if (! $this->validate($this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->payload();
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        model('UserModel')->update($id, $data);
        ActivityLogModel::log($this->user['id'], 'user.update', "User #{$id} diubah");

        return redirect()->to('/admin/users')->with('success', 'Pengguna diperbarui.');
    }

    public function toggle(int $id)
    {
        $account = $this->find($id);
        if ($id === (int) $this->user['id']) {
            return redirect()->back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }
        $status = $account['status'] === 'active' ? 'inactive' : 'active';
        model('UserModel')->update($id, ['status' => $status]);
        ActivityLogModel::log($this->user['id'], 'user.status', "User #{$id} -> {$status}");

        return redirect()->back()->with('success', "Akun {$account['email']} sekarang {$status}.");
    }

    public function delete(int $id)
    {
        $this->find($id);
        if ($id === (int) $this->user['id']) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        model('UserModel')->delete($id); // soft delete keeps booking history intact
        ActivityLogModel::log($this->user['id'], 'user.delete', "User #{$id} dihapus");

        return redirect()->back()->with('success', 'Pengguna dihapus.');
    }

    private function find(int $id): array
    {
        return model('UserModel')->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function rules(?int $id = null): array
    {
        return [
            'name'     => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[150]|is_unique[users.email,id,' . ($id ?? 0) . ']',
            'role_id'  => 'required|is_not_unique[roles.id]',
            'status'   => 'required|in_list[active,inactive]',
            'phone'    => 'permit_empty|max_length[30]',
            'password' => $id ? 'permit_empty|min_length[8]' : 'required|min_length[8]',
        ];
    }

    private function payload(): array
    {
        return [
            'name'    => $this->request->getPost('name'),
            'email'   => strtolower(trim($this->request->getPost('email'))),
            'role_id' => (int) $this->request->getPost('role_id'),
            'status'  => $this->request->getPost('status'),
            'phone'   => $this->request->getPost('phone'),
        ];
    }
}
