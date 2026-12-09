<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;

class AuthController extends BaseController
{
    public function login()
    {
        return $this->user ? redirect()->to($this->home($this->user['role'])) : view('auth/login');
    }

    public function processLogin()
    {
        if (! $this->validate(['email' => 'required|valid_email', 'password' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $user = model('UserModel')
            ->select('users.*, r.role_name')
            ->join('roles r', 'r.id = users.role_id')
            ->where('email', strtolower(trim($this->request->getPost('email'))))
            ->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            ActivityLogModel::log($user['id'] ?? null, 'auth.login_failed', 'Login gagal: ' . $this->request->getPost('email'));

            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }
        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan. Hubungi admin.');
        }

        session()->regenerate(true); // prevent session fixation
        session()->set('user', ['id' => (int) $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role_name']]);
        ActivityLogModel::log((int) $user['id'], 'auth.login', 'Login berhasil');

        return redirect()->to($this->home($user['role_name']));
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processRegister()
    {
        $rules = [
            'name'             => 'required|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'            => 'permit_empty|max_length[30]',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $role = model('RoleModel')->where('role_name', 'customer')->first();
        $id   = model('UserModel')->insert([
            'role_id'  => $role['id'],
            'name'     => $this->request->getPost('name'),
            'email'    => strtolower(trim($this->request->getPost('email'))),
            'phone'    => $this->request->getPost('phone'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'   => 'active',
        ]);
        ActivityLogModel::log((int) $id, 'auth.register', 'Registrasi akun');

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        ActivityLogModel::log($this->user['id'] ?? null, 'auth.logout', 'Logout');
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }

    private function home(string $role): string
    {
        return match ($role) {
            'customer' => '/customer/dashboard',
            'officer'  => '/admin/checkin',
            default    => '/admin/dashboard',
        };
    }
}
