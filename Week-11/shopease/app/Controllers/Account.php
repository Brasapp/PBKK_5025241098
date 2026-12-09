<?php

namespace App\Controllers;

use App\Models\UserModel;

/** Halaman akun — hanya bisa diakses setelah login (filter "auth"). */
class Account extends BaseController
{
    public function index()
    {
        $user = (new UserModel())->select('id, name, email, role, last_login_at, created_at')->find(session('user')['id']);
        if ($user === null) { // akun sudah dihapus: akhiri sesi
            session()->remove('user');

            return redirect()->route('login')->with('error', 'Akun tidak ditemukan. Silakan login kembali.');
        }

        return view('account/index', ['title' => 'Akun Saya — ShopEase', 'user' => $user]);
    }
}
