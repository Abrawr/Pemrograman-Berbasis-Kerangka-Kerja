<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class AuthController extends BaseController
{
    public function login(): string
    {
        return view('auth/login', [
            'title' => 'Masuk Akun — TIKETIN',
        ]);
    }

    public function attemptLogin(): RedirectResponse
    {
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Email dan kata sandi wajib diisi.');
        }

        $user = (new UserModel())->findByEmail($email);
        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak sesuai.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan oleh administrator.');
        }

        $session = session();
        $session->regenerate(true);
        $session->set('auth_user', [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ]);

        $target = in_array($user['role'], ['admin', 'organizer', 'officer'], true) ? '/panel' : '/my-orders';
        return redirect()->to($target)->with('success', 'Selamat datang kembali, ' . $user['name'] . '.');
    }

    public function register(): string
    {
        return view('auth/register', [
            'title' => 'Daftar Akun Customer — TIKETIN',
        ]);
    }

    public function attemptRegister(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[120]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password'         => 'required|min_length[6]|max_length[100]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $name  = trim((string) $this->request->getPost('name'));
        $email = strtolower(trim((string) $this->request->getPost('email')));

        $userId = $model->insert([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'role'          => 'customer',
            'is_active'     => 1,
        ]);

        $session = session();
        $session->regenerate(true);
        $session->set('auth_user', [
            'id'    => (int) $userId,
            'name'  => $name,
            'email' => $email,
            'role'  => 'customer',
        ]);

        return redirect()->to('/events')->with('success', 'Pendaftaran berhasil. Silakan pilih event untuk memesan tiket.');
    }

    public function logout(): RedirectResponse
    {
        session()->remove('auth_user');
        session()->regenerate(true);
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sesi TIKETIN.');
    }
}
