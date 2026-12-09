<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function registerForm(): string
    {
        return view('auth/register', ['title' => 'Daftar — ShopEase']);
    }

    public function register(): RedirectResponse
    {
        $rules = [
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'password'         => ['required' => 'Kata sandi wajib diisi.', 'min_length' => 'Kata sandi minimal 8 karakter.', 'max_length' => 'Kata sandi maksimal 72 karakter.'],
            'password_confirm' => ['required' => 'Konfirmasi kata sandi wajib diisi.', 'matches' => 'Konfirmasi kata sandi tidak cocok.'],
        ];

        $users = new UserModel();
        $data  = [
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'password' => (string) $this->request->getPost('password'),
            'role'     => 'customer', // peran tidak pernah diambil dari input pengguna
        ];

        // Validasi kata sandi (controller) + validasi nama/email/unik (model)
        $passwordOk = $this->validate($rules, $messages);
        $errors     = $passwordOk ? [] : $this->validator->getErrors();
        if (! $users->validate($data)) {
            $errors = $users->errors() + $errors;
        }
        if ($errors !== []) {
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $users->insert($data, false);

        return redirect()->route('login')->with('success', 'Registrasi berhasil. Silakan login dengan akun baru Anda.');
    }

    public function loginForm(): string
    {
        return view('auth/login', ['title' => 'Login — ShopEase']);
    }

    public function login(): RedirectResponse
    {
        $rules = ['email' => 'required|valid_email', 'password' => 'required'];
        $messages = [
            'email'    => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.'],
            'password' => ['required' => 'Kata sandi wajib diisi.'],
        ];
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->attempt((string) $this->request->getPost('email'), (string) $this->request->getPost('password'));
        if ($user === null) {
            // Pesan sengaja umum: tidak memberi tahu apakah email terdaftar
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi salah.');
        }

        $session = session();
        $session->regenerate(true); // cegah session fixation
        $session->set('user', ['id' => $user['id'], 'name' => $user['name'], 'email' => $user['email'], 'role' => $user['role']]);

        $target = $session->get('redirect_url');
        $session->remove('redirect_url');
        // Hanya izinkan redirect ke URL di situs ini
        if (! is_string($target) || ! str_starts_with($target, base_url())) {
            $target = url_to('account');
        }

        return redirect()->to($target)->with('success', "Selamat datang, {$user['name']}!");
    }

    public function logout(): RedirectResponse
    {
        $session = session();
        $session->remove(['user', 'redirect_url']);
        $session->regenerate(true); // ID sesi lama tidak bisa dipakai lagi

        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}
