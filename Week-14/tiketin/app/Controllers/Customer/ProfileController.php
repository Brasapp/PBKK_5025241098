<?php

namespace App\Controllers\Customer;

use App\Controllers\BaseController;
use App\Models\ActivityLogModel;

class ProfileController extends BaseController
{
    public function index()
    {
        return view('customer/profile', [
            'account'    => model('UserModel')->find($this->user['id']),
            'activities' => model('ActivityLogModel')->where('user_id', $this->user['id'])->orderBy('id', 'DESC')->findAll(20),
        ]);
    }

    public function update()
    {
        if (! $this->validate(['name' => 'required|max_length[100]', 'phone' => 'permit_empty|max_length[30]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        model('UserModel')->update($this->user['id'], [
            'name'  => $this->request->getPost('name'),
            'phone' => $this->request->getPost('phone'),
        ]);
        session()->set('user', ['name' => $this->request->getPost('name')] + $this->user);
        ActivityLogModel::log($this->user['id'], 'profile.update', 'Profil diperbarui');

        return redirect()->back()->with('success', 'Profil diperbarui.');
    }

    public function password()
    {
        if (! $this->validate(['current' => 'required', 'password' => 'required|min_length[8]', 'password_confirm' => 'matches[password]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $account = model('UserModel')->find($this->user['id']);
        if (! password_verify((string) $this->request->getPost('current'), $account['password'])) {
            return redirect()->back()->with('error', 'Password lama salah.');
        }
        model('UserModel')->update($account['id'], ['password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)]);
        ActivityLogModel::log($account['id'], 'profile.password', 'Password diubah');

        return redirect()->back()->with('success', 'Password berhasil diubah.');
    }
}
