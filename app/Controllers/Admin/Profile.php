<?php

namespace App\Controllers\Admin;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Profile extends BaseAdmin
{
    public function index(): string
    {
        return $this->adminView('admin/profile/index', [
            'title' => 'Profil Admin — Apex Admin',
        ]);
    }

    public function update(): RedirectResponse
    {
        if (! $this->admin) {
            return redirect()->to(site_url('admin/login'))->with('error', 'Sesi kamu berakhir. Silakan masuk kembali.');
        }

        $userId = (int) $this->admin['id'];
        $name   = trim((string) $this->request->getPost('name'));
        $email  = strtolower(trim((string) $this->request->getPost('email')));

        $rules = [
            'name'  => ['label' => 'Nama', 'rules' => 'required|min_length[2]|max_length[120]'],
            'email' => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[180]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $duplicate = $userModel->where('email', $email)->where('id !=', $userId)->first();

        if ($duplicate) {
            return redirect()->back()->withInput()->with('error', 'Email tersebut sudah digunakan oleh akun lain.');
        }

        $data = [
            'name'  => $name,
            'email' => $email,
        ];

        $avatar = $this->handleUpload('avatar', 'admins', $this->admin['avatar'] ?? null);

        if ($avatar['error']) {
            return redirect()->back()->withInput()->with('error', $avatar['error']);
        }

        if ($avatar['path'] !== ($this->admin['avatar'] ?? null)) {
            $data['avatar'] = $avatar['path'];
        }

        $newPassword = (string) $this->request->getPost('new_password');

        if ($newPassword !== '') {
            $currentPassword = (string) $this->request->getPost('current_password');

            if ($newPassword !== (string) $this->request->getPost('confirm_password')) {
                return redirect()->back()->withInput()->with('error', 'Konfirmasi password baru tidak cocok.');
            }

            if (strlen($newPassword) < 8) {
                return redirect()->back()->withInput()->with('error', 'Password baru minimal 8 karakter.');
            }

            if ($currentPassword === '' || ! password_verify($currentPassword, $this->admin['password'])) {
                return redirect()->back()->withInput()->with('error', 'Password saat ini tidak sesuai.');
            }

            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $data);

        if (isset($data['avatar']) && $this->admin['avatar'] && $data['avatar'] !== $this->admin['avatar']) {
            $this->deleteUpload($this->admin['avatar']);
        }

        session()->set([
            'admin_name'  => $name,
            'admin_email' => $email,
        ]);

        return redirect()->to(site_url('admin/profile'))->with('success', 'Profil berhasil diperbarui.');
    }
}
