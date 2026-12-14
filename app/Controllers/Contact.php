<?php

namespace App\Controllers;

use App\Models\ContactMessageModel;
use CodeIgniter\HTTP\RedirectResponse;

class Contact extends BaseController
{
    public function index(): string
    {
        return $this->render('contact/index', [
            'title'           => 'Hubungi Apex Event Organizer',
            'metaDescription' => 'Punya rencana trip, camping, rafting, atau team building? Hubungi tim Apex Event Organizer lewat WhatsApp, email, atau formulir kontak.',
            'canonical'       => site_url('kontak'),
        ]);
    }

    public function submit(): RedirectResponse
    {
        $honeypot = trim((string) $this->request->getPost('website'));

        if ($honeypot !== '') {
            return redirect()->to(site_url('kontak#form'))->with('success', 'Terima kasih! Pesanmu sudah kami terima.');
        }

        $rules = [
            'name'    => [
                'label' => 'Nama',
                'rules' => 'required|min_length[2]|max_length[120]',
            ],
            'email'   => [
                'label' => 'Email',
                'rules' => 'required|valid_email|max_length[180]',
            ],
            'phone'   => [
                'label' => 'Nomor telepon',
                'rules' => 'permit_empty|max_length[40]',
            ],
            'subject' => [
                'label' => 'Subjek',
                'rules' => 'required|min_length[3]|max_length[200]',
            ],
            'message' => [
                'label' => 'Pesan',
                'rules' => 'required|min_length[10]|max_length[5000]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('kontak#form'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $throttleKey = 'contact_' . md5((string) $this->request->getIPAddress());

        if (service('throttler')->check($throttleKey, 3, MINUTE) === false) {
            return redirect()->to(site_url('kontak#form'))
                ->withInput()
                ->with('error', 'Terlalu banyak pesan dikirim. Silakan coba lagi beberapa menit lagi.');
        }

        model(ContactMessageModel::class)->insert([
            'name'       => trim((string) $this->request->getPost('name')),
            'email'      => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'      => trim((string) $this->request->getPost('phone')),
            'subject'    => trim((string) $this->request->getPost('subject')),
            'message'    => trim((string) $this->request->getPost('message')),
            'is_read'    => 0,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('kontak#form'))->with(
            'success',
            'Pesanmu sudah masuk! Tim Apex akan menghubungimu dalam 1×24 jam kerja. Untuk respons lebih cepat, silakan hubungi kami via WhatsApp.'
        );
    }
}
