<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login(): string|RedirectResponse
    {
        if (session()->get('admin_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('admin/auth/login', [
            'title' => 'Masuk Admin — Apex Event Organizer',
            'site'  => $this->site,
        ]);
    }

    public function attempt(): RedirectResponse
    {
        if (session()->get('admin_id')) {
            return redirect()->to(site_url('admin'));
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $rules = [
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email'],
            'password' => ['label' => 'Password', 'rules' => 'required|min_length[6]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('admin/login'))
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $throttleKey = 'admin_login_' . md5($email . '|' . $this->request->getIPAddress());

        if (service('throttler')->check($throttleKey, 10, 10 * MINUTE) === false) {
            return redirect()->to(site_url('admin/login'))
                ->withInput()
                ->with('error', 'Terlalu banyak percobaan masuk. Coba lagi dalam 10 menit.');
        }

        $user = (new UserModel())->findByEmail($email);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->to(site_url('admin/login'))
                ->withInput()
                ->with('error', 'Email atau password tidak sesuai.');
        }

        $session = session();
        $session->regenerate(true);
        $session->set([
            'admin_id'    => (int) $user['id'],
            'admin_name'  => $user['name'],
            'admin_email' => $user['email'],
        ]);

        (new UserModel())->markLogin((int) $user['id']);

        return redirect()->to(site_url('admin'))->with('success', 'Selamat datang kembali, ' . $user['name'] . '!');
    }

    public function logout(): RedirectResponse
    {
        $session = session();
        $session->remove(['admin_id', 'admin_name', 'admin_email']);
        $session->regenerate(true);
        $session->destroy();

        return redirect()->to(site_url('admin/login'))->with('success', 'Kamu telah keluar dari dashboard.');
    }
}
