<?php

namespace App\Controllers;

class Errors extends BaseController
{
    public function notFound(): string
    {
        $this->response->setStatusCode(404);

        return $this->render('errors/not_found', [
            'title'           => 'Halaman tidak ditemukan — Apex Event Organizer',
            'metaDescription' => 'Halaman yang kamu cari tidak ditemukan. Kembali ke beranda atau jelajahi event Apex Event Organizer.',
            'robots'          => 'noindex, follow',
            'canonical'       => site_url('/'),
        ]);
    }
}
