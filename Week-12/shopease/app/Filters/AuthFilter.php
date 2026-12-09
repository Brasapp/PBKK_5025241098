<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Halaman yang membutuhkan login: tamu diarahkan ke halaman login. */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->has('user')) {
            session()->set('redirect_url', current_url());

            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // CI4 sudah mengirim "Cache-Control: no-store" secara default, jadi setelah logout
        // tombol Back tidak menampilkan halaman privat dari cache browser.
        return null;
    }
}
