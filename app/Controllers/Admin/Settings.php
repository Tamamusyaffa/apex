<?php

namespace App\Controllers\Admin;

use App\Models\SiteSettingModel;
use CodeIgniter\HTTP\RedirectResponse;

class Settings extends BaseAdmin
{
    /**
     * @return array<string, array<string, string>>
     */
    private function fields(): array
    {
        return [
            'site_name'           => ['label' => 'Nama website', 'group' => 'general'],
            'site_short_name'     => ['label' => 'Nama pendek', 'group' => 'general'],
            'site_tagline'        => ['label' => 'Tagline', 'group' => 'general'],
            'site_description'    => ['label' => 'Deskripsi singkat', 'group' => 'general'],
            'footer_description'  => ['label' => 'Deskripsi footer', 'group' => 'general'],

            'hero_eyebrow'        => ['label' => 'Hero eyebrow', 'group' => 'home'],
            'hero_title'          => ['label' => 'Hero judul', 'group' => 'home'],
            'hero_title_accent'   => ['label' => 'Hero judul aksen', 'group' => 'home'],
            'hero_subtitle'       => ['label' => 'Hero subjudul', 'group' => 'home'],
            'hero_badge_location' => ['label' => 'Lokasi badge hero', 'group' => 'home'],
            'hero_stat_number'    => ['label' => 'Angka statistik hero', 'group' => 'home'],
            'hero_stat_label'     => ['label' => 'Label statistik hero', 'group' => 'home'],
            'about_eyebrow'       => ['label' => 'About eyebrow', 'group' => 'home'],
            'about_title'         => ['label' => 'About judul', 'group' => 'home'],
            'about_text_1'        => ['label' => 'About paragraf 1', 'group' => 'home'],
            'about_text_2'        => ['label' => 'About paragraf 2', 'group' => 'home'],
            'stat_events'         => ['label' => 'Statistik event', 'group' => 'home'],
            'stat_members'        => ['label' => 'Statistik peserta', 'group' => 'home'],
            'stat_rating'         => ['label' => 'Statistik rating', 'group' => 'home'],
            'stat_destinations'   => ['label' => 'Statistik destinasi', 'group' => 'home'],
            'announcement_text'   => ['label' => 'Teks pengumuman', 'group' => 'home'],
            'cta_title'           => ['label' => 'Judul CTA', 'group' => 'home'],
            'cta_text'            => ['label' => 'Teks CTA', 'group' => 'home'],

            'whatsapp_number'     => ['label' => 'Nomor WhatsApp', 'group' => 'contact'],
            'whatsapp_display'    => ['label' => 'Tampilan nomor WhatsApp', 'group' => 'contact'],
            'whatsapp_message'    => ['label' => 'Pesan default WhatsApp', 'group' => 'contact'],
            'phone'               => ['label' => 'Nomor telepon', 'group' => 'contact'],
            'email'               => ['label' => 'Email', 'group' => 'contact'],
            'address'             => ['label' => 'Alamat', 'group' => 'contact'],
            'operational_hours'   => ['label' => 'Jam operasional', 'group' => 'contact'],
            'maps_url'            => ['label' => 'URL Google Maps', 'group' => 'contact'],

            'instagram'           => ['label' => 'Instagram URL', 'group' => 'social'],
            'facebook'            => ['label' => 'Facebook URL', 'group' => 'social'],
            'youtube'             => ['label' => 'YouTube URL', 'group' => 'social'],
            'tiktok'              => ['label' => 'TikTok URL', 'group' => 'social'],

            'meta_title'          => ['label' => 'Meta title', 'group' => 'seo'],
            'meta_description'    => ['label' => 'Meta description', 'group' => 'seo'],
            'meta_keywords'       => ['label' => 'Meta keywords', 'group' => 'seo'],
        ];
    }

    public function index(): string
    {
        return $this->adminView('admin/settings/index', [
            'title'    => 'Pengaturan Website — Apex Admin',
            'settings' => (new SiteSettingModel())->getAll(),
            'fields'   => $this->fields(),
        ]);
    }

    public function update(): RedirectResponse
    {
        $rules = [
            'site_name' => ['label' => 'Nama website', 'rules' => 'required|max_length[100]'],
            'email'     => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[180]'],
            'whatsapp_number' => ['label' => 'Nomor WhatsApp', 'rules' => 'required|max_length[30]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali pengaturan yang kamu isi.');
        }

        $model  = new SiteSettingModel();
        $values = [];

        foreach ($this->fields() as $key => $meta) {
            $posted = $this->request->getPost($key);

            if ($posted !== null) {
                $values[$key] = trim((string) $posted);
            }
        }

        $uploads = [
            'logo'               => ['field' => 'logo_image', 'folder' => 'settings', 'remove' => 'remove_logo'],
            'hero_image'         => ['field' => 'hero_image', 'folder' => 'settings', 'remove' => 'remove_hero_image'],
            'hero_secondary_image' => ['field' => 'hero_secondary_image', 'folder' => 'settings', 'remove' => 'remove_hero_secondary'],
            'about_image_1'      => ['field' => 'about_image_1', 'folder' => 'settings', 'remove' => 'remove_about_1'],
            'about_image_2'      => ['field' => 'about_image_2', 'folder' => 'settings', 'remove' => 'remove_about_2'],
        ];

        $oldSettings = $model->getAll();
        $newUploads  = [];
        $deleteAfter = [];

        foreach ($uploads as $key => $config) {
            $oldPath = $oldSettings[$key] ?? '';

            if ($this->request->getPost($config['remove'])) {
                $values[$key] = '';

                if ($oldPath) {
                    $deleteAfter[] = $oldPath;
                }

                continue;
            }

            $upload = $this->handleUpload($config['field'], $config['folder'], $oldPath ?: null);

            if ($upload['error']) {
                foreach ($newUploads as $newUpload) {
                    $this->deleteUpload($newUpload);
                }

                return redirect()->back()->withInput()->with('error', $upload['error']);
            }

            if ($upload['path'] && $upload['path'] !== $oldPath) {
                $values[$key]   = $upload['path'];
                $newUploads[]   = $upload['path'];

                if ($oldPath) {
                    $deleteAfter[] = $oldPath;
                }
            }
        }

        $model->saveSettings($values);

        foreach ($deleteAfter as $oldPath) {
            $this->deleteUpload($oldPath);
        }

        $tab = (string) $this->request->getPost('active_tab');
        $tab = in_array($tab, ['general', 'home', 'contact', 'social', 'seo'], true) ? '#' . $tab : '';

        return redirect()->to(site_url('admin/settings') . $tab)->with('success', 'Pengaturan website berhasil disimpan.');
    }
}
