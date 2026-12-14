<?php

namespace App\Controllers\Admin;

use App\Models\PageModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Pages extends BaseAdmin
{
    public function index(): string
    {
        $model  = new PageModel();
        $search = trim((string) $this->request->getGet('q'));

        if ($search !== '') {
            $model->like('title', $search);
        }

        return $this->adminView('admin/pages/index', [
            'title'  => 'Halaman & CMS — Apex Admin',
            'pages'  => $model->orderBy('title', 'ASC')->findAll(),
            'search' => $search,
        ]);
    }

    public function create(): string
    {
        return $this->adminView('admin/pages/form', [
            'title'      => 'Halaman Baru — Apex Admin',
            'page'       => $this->emptyPage(),
            'isEdit'     => false,
            'formAction' => site_url('admin/pages'),
        ]);
    }

    public function store(): RedirectResponse
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali data halaman yang kamu isi.');
        }

        if (trim(strip_tags((string) $this->request->getPost('content'))) === '') {
            return redirect()->back()->withInput()->with('error', 'Isi halaman wajib diisi.');
        }

        $model = new PageModel();
        $image = $this->handleUpload('image', 'pages');

        if ($image['error']) {
            return redirect()->back()->withInput()->with('error', $image['error']);
        }

        $data          = $this->payload($model);
        $data['image'] = $image['path'] ?: null;

        if (! $model->insert($data)) {
            return redirect()->back()->withInput()->with('error', 'Halaman gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/pages'))->with('success', 'Halaman baru berhasil dibuat.');
    }

    public function edit(int $id): string
    {
        $page = (new PageModel())->find($id);

        if (! $page) {
            throw PageNotFoundException::forPageNotFound('Halaman tidak ditemukan.');
        }

        return $this->adminView('admin/pages/form', [
            'title'      => 'Edit Halaman — Apex Admin',
            'page'       => $page,
            'isEdit'     => true,
            'formAction' => site_url('admin/pages/' . $id . '/update'),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $model = new PageModel();
        $page  = $model->find($id);

        if (! $page) {
            throw PageNotFoundException::forPageNotFound('Halaman tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali data halaman yang kamu isi.');
        }

        if (trim(strip_tags((string) $this->request->getPost('content'))) === '') {
            return redirect()->back()->withInput()->with('error', 'Isi halaman wajib diisi.');
        }

        $image = $this->handleUpload('image', 'pages', $page['image']);

        if ($image['error']) {
            return redirect()->back()->withInput()->with('error', $image['error']);
        }

        $data          = $this->payload($model, $id);
        $data['image'] = $image['path'];

        if (! $model->update($id, $data)) {
            if ($image['path'] && $image['path'] !== $page['image']) {
                $this->deleteUpload($image['path']);
            }

            return redirect()->back()->withInput()->with('error', 'Perubahan halaman gagal disimpan.');
        }

        if ($page['image'] && $image['path'] !== $page['image']) {
            $this->deleteUpload($page['image']);
        }

        return redirect()->to(site_url('admin/pages'))->with('success', 'Halaman berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model = new PageModel();
        $page  = $model->find($id);

        if (! $page) {
            throw PageNotFoundException::forPageNotFound('Halaman tidak ditemukan.');
        }

        if (in_array($page['slug'], ['tentang-kami', 'syarat-dan-ketentuan', 'kebijakan-privasi'], true)) {
            return redirect()->to(site_url('admin/pages'))->with('error', 'Halaman inti website tidak dapat dihapus. Kamu masih bisa mengedit isinya.');
        }

        $model->delete($id);
        $this->deleteUpload($page['image']);

        return redirect()->to(site_url('admin/pages'))->with('success', 'Halaman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'title'   => ['label' => 'Judul', 'rules' => 'required|min_length[3]|max_length[200]'],
            'slug'    => ['label' => 'Slug', 'rules' => 'permit_empty|max_length[220]'],
            'excerpt' => ['label' => 'Ringkasan', 'rules' => 'permit_empty|max_length[500]'],
            'status'  => ['label' => 'Status', 'rules' => 'required|in_list[published,draft]'],
            'meta_title' => ['label' => 'Meta title', 'rules' => 'permit_empty|max_length[200]'],
            'meta_description' => ['label' => 'Meta description', 'rules' => 'permit_empty|max_length[300]'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(PageModel $model, ?int $id = null): array
    {
        $slugInput = trim((string) $this->request->getPost('slug'));
        $slug      = $model->uniqueSlug($slugInput !== '' ? $slugInput : (string) $this->request->getPost('title'), $id);

        // Core pages are referenced by fixed routes/slugs, so keep their slug stable.
        if ($id !== null) {
            $existing = $model->find($id);

            if ($existing && in_array($existing['slug'], ['tentang-kami', 'syarat-dan-ketentuan', 'kebijakan-privasi'], true)) {
                $slug = $existing['slug'];
            }
        }

        return [
            'title'          => trim((string) $this->request->getPost('title')),
            'slug'           => $slug,
            'excerpt'        => trim((string) $this->request->getPost('excerpt')),
            'content'        => (string) $this->request->getPost('content'),
            'status'         => (string) $this->request->getPost('status'),
            'show_in_footer' => $this->request->getPost('show_in_footer') ? 1 : 0,
            'meta_title'     => trim((string) $this->request->getPost('meta_title')),
            'meta_description' => trim((string) $this->request->getPost('meta_description')),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyPage(): array
    {
        return [
            'id'             => null,
            'title'          => '',
            'slug'           => '',
            'excerpt'        => '',
            'content'        => '',
            'image'          => null,
            'status'         => 'published',
            'show_in_footer' => 0,
            'meta_title'     => '',
            'meta_description' => '',
        ];
    }
}
