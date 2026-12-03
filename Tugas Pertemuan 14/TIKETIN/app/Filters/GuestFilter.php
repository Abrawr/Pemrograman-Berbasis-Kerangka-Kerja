<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session('auth_user');
        if (is_array($user) && ! empty($user['id'])) {
            $role = $user['role'] ?? 'customer';
            return redirect()->to(in_array($role, ['admin', 'organizer', 'officer'], true) ? '/panel' : '/my-orders');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
