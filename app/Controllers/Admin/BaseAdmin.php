<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContactMessageModel;
use App\Models\UserModel;

abstract class BaseAdmin extends BaseController
{
    /**
     * @var array<string, mixed>|null
     */
    protected ?array $admin = null;

    protected int $unreadMessages = 0;

    public function initController(
        \CodeIgniter\HTTP\RequestInterface $request,
        \CodeIgniter\HTTP\ResponseInterface $response,
        \Psr\Log\LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);

        $adminId = (int) session()->get('admin_id');

        if ($adminId > 0) {
            $this->admin = (new UserModel())->find($adminId);
        }

        $this->unreadMessages = (new ContactMessageModel())->unreadCount();
    }

    /**
     * @param array<string, mixed> $data
     */
    protected function adminView(string $view, array $data = []): string
    {
        $defaults = [
            'title'          => 'Dashboard Apex',
            'admin'          => $this->admin,
            'unreadMessages' => $this->unreadMessages,
            'site'           => $this->site,
            'robots'         => 'noindex, nofollow',
        ];

        return view($view, array_merge($defaults, $data));
    }

    /**
     * Handle a single optional image upload.
     *
     * @return array{path: string|null, error: string|null}
     */
    protected function handleUpload(string $field, string $folder, ?string $current = null, bool $allowIcon = false): array
    {
        $file = $this->request->getFile($field);

        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['path' => $current, 'error' => null];
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return ['path' => $current, 'error' => 'Gambar gagal diunggah. Silakan coba lagi.'];
        }

        $mime = strtolower((string) $file->getMimeType());
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];

        if ($allowIcon) {
            $extensions['image/x-icon']       = 'ico';
            $extensions['image/vnd.microsoft.icon'] = 'ico';
        }

        if (! isset($extensions[$mime])) {
            return ['path' => $current, 'error' => $allowIcon ? 'Format favicon harus PNG, JPG, WEBP, atau ICO.' : 'Format gambar harus JPG, PNG, WEBP, atau GIF.'];
        }

        if ($file->getSize() > 4 * 1024 * 1024) {
            return ['path' => $current, 'error' => 'Ukuran gambar maksimal 4 MB.'];
        }

        if (! in_array($mime, ['image/x-icon', 'image/vnd.microsoft.icon'], true) && @getimagesize($file->getTempName()) === false) {
            return ['path' => $current, 'error' => 'File yang diunggah bukan gambar yang valid.'];
        }

        $newName = pathinfo($file->getRandomName(), PATHINFO_FILENAME) . '.' . $extensions[$mime];

        if (! $file->move(FCPATH . 'uploads/' . trim($folder, '/'), $newName)) {
            return ['path' => $current, 'error' => 'Gambar gagal disimpan. Periksa izin folder uploads.'];
        }

        return ['path' => 'uploads/' . trim($folder, '/') . '/' . $newName, 'error' => null];
    }

    /**
     * Handle an optional background video upload (MP4/WebM, max 40 MB).
     *
     * @return array{path: string|null, error: string|null}
     */
    protected function handleVideoUpload(string $field, string $folder, ?string $current = null): array
    {
        $file = $this->request->getFile($field);

        if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return ['path' => $current, 'error' => null];
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return ['path' => $current, 'error' => 'Video gagal diunggah. Pastikan ukuran file tidak melebihi batas upload server.'];
        }

        $mime = strtolower((string) $file->getMimeType());
        $extensions = [
            'video/mp4'  => 'mp4',
            'video/webm' => 'webm',
        ];

        if (! isset($extensions[$mime])) {
            return ['path' => $current, 'error' => 'Format video harus MP4 atau WebM.'];
        }

        if ($file->getSize() > 40 * 1024 * 1024) {
            return ['path' => $current, 'error' => 'Ukuran video maksimal 40 MB.'];
        }

        $folder = trim($folder, '/');
        $target = FCPATH . 'uploads/' . $folder;

        if (! is_dir($target) && ! @mkdir($target, 0755, true) && ! is_dir($target)) {
            return ['path' => $current, 'error' => 'Folder video tidak dapat dibuat. Periksa izin folder uploads.'];
        }

        $newName = pathinfo($file->getRandomName(), PATHINFO_FILENAME) . '.' . $extensions[$mime];

        if (! $file->move($target, $newName)) {
            return ['path' => $current, 'error' => 'Video gagal disimpan. Periksa izin folder uploads.'];
        }

        return ['path' => 'uploads/' . $folder . '/' . $newName, 'error' => null];
    }

    protected function deleteUpload(?string $path): void
    {
        $path = (string) $path;

        if ($path !== '' && str_starts_with($path, 'uploads/')) {
            $fullPath = FCPATH . $path;

            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
    }
}
