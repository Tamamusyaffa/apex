<?php

namespace App\Controllers;

use App\Models\PageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends BaseController
{
    public function about(): string
    {
        return $this->show('tentang-kami', true);
    }

    public function show(string $slug, bool $isAbout = false): string
    {
        $model = new PageModel();
        $page  = $model->findPublishedBySlug($slug);

        if (! $page) {
            throw PageNotFoundException::forPageNotFound('Halaman tidak ditemukan.');
        }

        return $this->render($isAbout || $page['slug'] === 'tentang-kami' ? 'pages/about' : 'pages/show', [
            'page'            => $page,
            'title'           => $page['meta_title'] ?: $page['title'] . ' — Apex Event Organizer',
            'metaDescription' => $page['meta_description'] ?: excerpt($page['excerpt'] ?: $page['content'], 155),
            'ogImage'         => $page['image'] ?: site_setting('hero_image'),
            'canonical'       => site_url($isAbout ? 'tentang' : 'halaman/' . $page['slug']),
        ]);
    }
}
