<?php

namespace App\Controllers\Admin;

use App\Models\SiteSettingModel;
use CodeIgniter\HTTP\RedirectResponse;

class Settings extends BaseAdmin
{
    public function index(): string
    {
        $tabs    = config('Apex')->settingTabs;
        $fields  = config('Apex')->settingFields;
        $uploads = config('Apex')->settingUploads;

        // Defaults make new fields usable before they are saved for the first time.
        $settings = array_merge(cms_defaults(), (new SiteSettingModel())->getAll());

        $fieldsByGroup = array_fill_keys(array_keys($tabs), []);
        foreach ($fields as $key => $meta) {
            $fieldsByGroup[$meta['group'] ?? 'general'][$key] = $meta;
        }

        $uploadsByGroup = array_fill_keys(array_keys($tabs), []);
        foreach ($uploads as $key => $meta) {
            $uploadsByGroup[$meta['group'] ?? 'general'][$key] = $meta;
        }

        return $this->adminView('admin/settings/index', [
            'title'          => 'Pengaturan Website — Apex Admin',
            'settings'       => $settings,
            'tabs'           => $tabs,
            'fieldsByGroup'  => $fieldsByGroup,
            'uploadsByGroup' => $uploadsByGroup,
        ]);
    }

    public function update(): RedirectResponse
    {
        $tabs      = config('Apex')->settingTabs;
        $activeTab = $this->activeTab();
        $tabHash   = $activeTab !== '' ? '#' . $activeTab : '';

        $rules = [
            'site_name'       => ['label' => 'Nama website', 'rules' => 'required|max_length[100]'],
            'email'           => ['label' => 'Email', 'rules' => 'permit_empty|valid_email|max_length[180]'],
            'whatsapp_number' => ['label' => 'Nomor WhatsApp', 'rules' => 'required|max_length[30]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('admin/settings') . $tabHash)
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali pengaturan yang kamu isi.');
        }

        $model   = new SiteSettingModel();
        $values  = [];
        $groups  = [];
        $uploads = config('Apex')->settingUploads;

        foreach (config('Apex')->settingFields as $key => $meta) {
            $posted = $this->request->getPost($key);

            if ($posted === null) {
                continue;
            }

            if (($meta['type'] ?? 'text') === 'toggle') {
                $values[$key] = (string) $posted === '0' ? '0' : '1';
            } else {
                $values[$key] = trim((string) $posted);
            }

            $groups[$key] = $meta['group'] ?? 'general';
        }

        $oldSettings = array_merge(cms_defaults(), $model->getAll());
        $newUploads  = [];
        $deleteAfter = [];

        foreach ($uploads as $key => $config) {
            $oldPath = (string) ($oldSettings[$key] ?? '');

            $groups[$key] = $config['group'] ?? 'general';

            if ($this->request->getPost($config['remove'])) {
                $values[$key] = '';

                if ($oldPath !== '') {
                    $deleteAfter[] = $oldPath;
                }

                continue;
            }

            if (($config['kind'] ?? 'image') === 'video') {
                $upload = $this->handleVideoUpload($config['field'], $config['folder'], $oldPath !== '' ? $oldPath : null);
            } else {
                $upload = $this->handleUpload(
                    $config['field'],
                    $config['folder'],
                    $oldPath !== '' ? $oldPath : null,
                    ! empty($config['allow_icon'])
                );
            }

            if ($upload['error']) {
                foreach ($newUploads as $newUpload) {
                    $this->deleteUpload($newUpload);
                }

                return redirect()->to(site_url('admin/settings') . $tabHash)
                    ->withInput()
                    ->with('error', $upload['error']);
            }

            if ($upload['path'] && $upload['path'] !== $oldPath) {
                $values[$key] = $upload['path'];
                $newUploads[] = $upload['path'];

                if ($oldPath !== '') {
                    $deleteAfter[] = $oldPath;
                }
            }
        }

        $model->saveSettings($values, $groups);

        foreach ($deleteAfter as $oldPath) {
            $this->deleteUpload($oldPath);
        }

        return redirect()->to(site_url('admin/settings') . $tabHash)
            ->with('success', 'Pengaturan website berhasil disimpan.');
    }

    private function activeTab(): string
    {
        $tab = (string) $this->request->getPost('active_tab');

        return array_key_exists($tab, config('Apex')->settingTabs) ? $tab : '';
    }
}
