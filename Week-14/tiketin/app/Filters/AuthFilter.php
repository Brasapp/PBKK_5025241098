<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * `auth` = any logged-in user; `role:admin,organizer` = only those roles (RBAC, FR-006).
 * Re-reads the user so a deactivated account is logged out on its next request (FR-007).
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $sessionUser = session('user');
        $user        = $sessionUser ? (new UserModel())->find($sessionUser['id']) : null;

        if (! $user || $user['status'] !== 'active') {
            session()->remove('user');

            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }
        if ($arguments && ! in_array($sessionUser['role'], $arguments, true)) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
