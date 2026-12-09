<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Halaman pengelolaan hanya untuk pengguna dengan peran admin (dipasang setelah filter "auth"). */
class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if ((session('user')['role'] ?? null) !== 'admin') {
            return redirect()->route('home')->with('error', 'Halaman tersebut khusus admin.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
