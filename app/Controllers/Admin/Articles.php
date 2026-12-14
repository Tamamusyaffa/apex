<?php

namespace App\Controllers\Admin;

use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Articles extends BaseAdmin
{
    public function index(): string
    {
        $model  = new ArticleModel();
        $search = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));

        if ($search !== '') {
            $model->groupStart()
                ->like('title', $search)
                ->orLike('author', $search)
                ->groupEnd();
        }

        if (in_array($status, ['published', 'draft'], true)) {
            $model->where('status', $status);
        } else {
            $status = '';
        }

        $articles = $model->orderBy('created_at', 'DESC')->paginate(10, 'articles');
        $pager    = $model->pager;

        return $this->adminView('admin/articles/index', [
            'title'    => 'Kelola Artikel — Apex Admin',
            'articles' => $articles,
            'pager'    => $pager,
            'search'   => $search,
            'status'   => $status,
        ]);
    }

    public function create(): string
    {
        return $this->adminView('admin/articles/form', [
            'title'      => 'Artikel Baru — Apex Admin',
            'article'    => $this->emptyArticle(),
            'categories' => config('Apex')->articleCategories,
            'isEdit'     => false,
            'formAction' => site_url('admin/articles'),
        ]);
    }

    public function store(): RedirectResponse
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali data artikel yang kamu isi.');
        }

        if ($error = $this->payloadError()) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $model = new ArticleModel();
        $image = $this->handleUpload('image', 'articles');

        if ($image['error']) {
            return redirect()->back()->withInput()->with('error', $image['error']);
        }

        $data         = $this->payload($model);
        $data['image'] = $image['path'] ?: null;

        if (! $model->insert($data)) {
            return redirect()->back()->withInput()->with('error', 'Artikel gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/articles'))->with('success', 'Artikel baru berhasil dibuat.');
    }

    public function edit(int $id): string
    {
        $article = (new ArticleModel())->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        return $this->adminView('admin/articles/form', [
            'title'      => 'Edit Artikel — Apex Admin',
            'article'    => $article,
            'categories' => config('Apex')->articleCategories,
            'isEdit'     => true,
            'formAction' => site_url('admin/articles/' . $id . '/update'),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $model   = new ArticleModel();
        $article = $model->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali data artikel yang kamu isi.');
        }

        if ($error = $this->payloadError()) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $image = $this->handleUpload('image', 'articles', $article['image']);

        if ($image['error']) {
            return redirect()->back()->withInput()->with('error', $image['error']);
        }

        $data          = $this->payload($model, $id);
        $data['image'] = $image['path'];

        if (! $model->update($id, $data)) {
            if ($image['path'] && $image['path'] !== $article['image']) {
                $this->deleteUpload($image['path']);
            }

            return redirect()->back()->withInput()->with('error', 'Perubahan artikel gagal disimpan.');
        }

        if ($article['image'] && $image['path'] !== $article['image']) {
            $this->deleteUpload($article['image']);
        }

        return redirect()->to(site_url('admin/articles'))->with('success', 'Artikel berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model   = new ArticleModel();
        $article = $model->find($id);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        $model->delete($id);
        $this->deleteUpload($article['image']);

        return redirect()->to(site_url('admin/articles'))->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        return [
            'title'       => ['label' => 'Judul', 'rules' => 'required|min_length[5]|max_length[220]'],
            'slug'        => ['label' => 'Slug', 'rules' => 'permit_empty|max_length[240]'],
            'category'    => ['label' => 'Kategori', 'rules' => 'required|in_list[' . implode(',', array_keys(config('Apex')->articleCategories)) . ']'],
            'excerpt'     => ['label' => 'Ringkasan', 'rules' => 'permit_empty|max_length[500]'],
            'author'      => ['label' => 'Penulis', 'rules' => 'required|max_length[120]'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[published,draft]'],
            'published_at' => ['label' => 'Tanggal terbit', 'rules' => 'permit_empty|max_length[30]'],
            'meta_title'  => ['label' => 'Meta title', 'rules' => 'permit_empty|max_length[200]'],
            'meta_description' => ['label' => 'Meta description', 'rules' => 'permit_empty|max_length[300]'],
        ];
    }

    private function payloadError(): ?string
    {
        if (trim(strip_tags((string) $this->request->getPost('content'))) === '') {
            return 'Isi artikel wajib diisi.';
        }

        $published = trim((string) $this->request->getPost('published_at'));

        if ($published !== '' && strtotime($published) === false) {
            return 'Format tanggal terbit tidak valid.';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(ArticleModel $model, ?int $id = null): array
    {
        $slugInput = trim((string) $this->request->getPost('slug'));
        $published = trim((string) $this->request->getPost('published_at'));
        $status    = (string) $this->request->getPost('status');

        if ($published === '') {
            $published = $status === 'published' ? date('Y-m-d H:i:s') : date('Y-m-d H:i:s');
        } else {
            $published = date('Y-m-d H:i:s', strtotime($published));
        }

        return [
            'title'        => trim((string) $this->request->getPost('title')),
            'slug'         => $model->uniqueSlug($slugInput !== '' ? $slugInput : (string) $this->request->getPost('title'), $id),
            'category'     => (string) $this->request->getPost('category'),
            'excerpt'      => trim((string) $this->request->getPost('excerpt')),
            'content'      => (string) $this->request->getPost('content'),
            'author'       => trim((string) $this->request->getPost('author')) ?: ($this->admin['name'] ?? 'Tim Apex'),
            'status'       => $status,
            'published_at' => $published,
            'meta_title'   => trim((string) $this->request->getPost('meta_title')),
            'meta_description' => trim((string) $this->request->getPost('meta_description')),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyArticle(): array
    {
        return [
            'id'           => null,
            'title'        => '',
            'slug'         => '',
            'category'     => 'tips',
            'excerpt'      => '',
            'content'      => '',
            'image'        => null,
            'author'       => $this->admin['name'] ?? 'Tim Apex',
            'status'       => 'draft',
            'published_at' => date('Y-m-d\TH:i'),
            'meta_title'   => '',
            'meta_description' => '',
        ];
    }
}
