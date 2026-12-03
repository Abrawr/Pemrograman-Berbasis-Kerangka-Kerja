<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session('auth_user');
        if (! is_array($user) || empty($user['id'])) {
            session()->setFlashdata('error', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
            return redirect()->to('/login');
        }

        if (! empty($arguments) && ! in_array($user['role'] ?? '', $arguments, true)) {
            session()->setFlashdata('error', 'Akun Anda tidak memiliki hak akses ke halaman tersebut.');
            return redirect()->to('/');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
