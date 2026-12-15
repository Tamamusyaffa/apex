<?php

namespace App\Controllers\Admin;

use App\Models\PortfolioModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Portfolios extends BaseAdmin
{
    public function index(): string
    {
        $model  = new PortfolioModel();
        $search = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));

        if ($search !== '') {
            $model->groupStart()
                ->like('title', $search)
                ->orLike('client', $search)
                ->orLike('location', $search)
                ->groupEnd();
        }

        if (in_array($status, ['published', 'draft'], true)) {
            $model->where('status', $status);
        } else {
            $status = '';
        }

        $portfolios = $model->orderBy('event_date', 'DESC')->orderBy('id', 'DESC')->paginate(10, 'portfolios');
        $pager      = $model->pager;

        return $this->adminView('admin/portfolios/index', [
            'title'      => 'Kelola Portofolio — Apex Admin',
            'portfolios' => $portfolios,
            'pager'      => $pager,
            'search'     => $search,
            'status'     => $status,
        ]);
    }

    public function create(): string
    {
        return $this->adminView('admin/portfolios/form', [
            'title'      => 'Portofolio Baru — Apex Admin',
            'portfolio'  => $this->emptyPortfolio(),
            'categories' => config('Apex')->portfolioCategories,
            'isEdit'     => false,
            'formAction' => site_url('admin/portfolios'),
        ]);
    }

    public function store(): RedirectResponse
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali data portofolio yang kamu isi.');
        }

        if ($error = $this->contentError()) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $model = new PortfolioModel();
        $image = $this->handleUpload('image', 'portfolios');

        if ($image['error']) {
            return redirect()->back()->withInput()->with('error', $image['error']);
        }

        $data          = $this->payload($model, (string) $this->request->getPost('title'));
        $data['image'] = $image['path'] ?: null;

        if (! $model->insert($data)) {
            return redirect()->back()->withInput()->with('error', 'Portofolio gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/portfolios'))->with('success', 'Portofolio baru berhasil dibuat.');
    }

    public function edit(int $id): string
    {
        $portfolio = (new PortfolioModel())->find($id);

        if (! $portfolio) {
            throw PageNotFoundException::forPageNotFound('Portofolio tidak ditemukan.');
        }

        return $this->adminView('admin/portfolios/form', [
            'title'      => 'Edit Portofolio — Apex Admin',
            'portfolio'  => $portfolio,
            'categories' => config('Apex')->portfolioCategories,
            'isEdit'     => true,
            'formAction' => site_url('admin/portfolios/' . $id . '/update'),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $model     = new PortfolioModel();
        $portfolio = $model->find($id);

        if (! $portfolio) {
            throw PageNotFoundException::forPageNotFound('Portofolio tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali data portofolio yang kamu isi.');
        }

        if ($error = $this->contentError()) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $image = $this->handleUpload('image', 'portfolios', $portfolio['image']);

        if ($image['error']) {
            return redirect()->back()->withInput()->with('error', $image['error']);
        }

        $data          = $this->payload($model, (string) $this->request->getPost('title'), $id);
        $data['image'] = $image['path'];

        if (! $model->update($id, $data)) {
            if ($image['path'] && $image['path'] !== $portfolio['image']) {
                $this->deleteUpload($image['path']);
            }

            return redirect()->back()->withInput()->with('error', 'Perubahan portofolio gagal disimpan.');
        }

        if ($portfolio['image'] && $image['path'] !== $portfolio['image']) {
            $this->deleteUpload($portfolio['image']);
        }

        return redirect()->to(site_url('admin/portfolios'))->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model     = new PortfolioModel();
        $portfolio = $model->find($id);

        if (! $portfolio) {
            throw PageNotFoundException::forPageNotFound('Portofolio tidak ditemukan.');
        }

        $model->delete($id);
        $this->deleteUpload($portfolio['image']);

        return redirect()->to(site_url('admin/portfolios'))->with('success', 'Portofolio berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        $categories = implode(',', array_keys(config('Apex')->portfolioCategories));

        return [
            'title'       => ['label' => 'Judul', 'rules' => 'required|min_length[5]|max_length[220]'],
            'slug'        => ['label' => 'Slug', 'rules' => 'permit_empty|max_length[240]'],
            'category'    => ['label' => 'Kategori', 'rules' => 'required|in_list[' . $categories . ']'],
            'client'      => ['label' => 'Klien', 'rules' => 'permit_empty|max_length[160]'],
            'location'    => ['label' => 'Lokasi', 'rules' => 'permit_empty|max_length[200]'],
            'event_date'  => ['label' => 'Tanggal kegiatan', 'rules' => 'permit_empty|valid_date[Y-m-d]'],
            'excerpt'     => ['label' => 'Ringkasan', 'rules' => 'permit_empty|max_length[500]'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[published,draft]'],
            'meta_title'  => ['label' => 'Meta title', 'rules' => 'permit_empty|max_length[200]'],
            'meta_description' => ['label' => 'Meta description', 'rules' => 'permit_empty|max_length[300]'],
        ];
    }

    private function contentError(): ?string
    {
        if (trim(strip_tags((string) $this->request->getPost('description'))) === '') {
            return 'Deskripsi portofolio wajib diisi.';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(PortfolioModel $model, string $fallbackTitle, ?int $id = null): array
    {
        $slugInput = trim((string) $this->request->getPost('slug'));
        $eventDate = trim((string) $this->request->getPost('event_date'));

        return [
            'title'       => trim((string) $this->request->getPost('title')),
            'slug'        => $model->uniqueSlug($slugInput !== '' ? $slugInput : $fallbackTitle, $id),
            'category'    => (string) $this->request->getPost('category'),
            'client'      => trim((string) $this->request->getPost('client')),
            'location'    => trim((string) $this->request->getPost('location')),
            'event_date'  => $eventDate !== '' ? $eventDate : null,
            'excerpt'     => trim((string) $this->request->getPost('excerpt')),
            'description' => (string) $this->request->getPost('description'),
            'status'      => (string) $this->request->getPost('status'),
            'meta_title'  => trim((string) $this->request->getPost('meta_title')),
            'meta_description' => trim((string) $this->request->getPost('meta_description')),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyPortfolio(): array
    {
        return [
            'id'          => null,
            'title'       => '',
            'slug'        => '',
            'category'    => 'hiking',
            'client'      => '',
            'location'    => '',
            'event_date'  => date('Y-m-d'),
            'excerpt'     => '',
            'description' => '',
            'image'       => null,
            'status'      => 'draft',
            'meta_title'  => '',
            'meta_description' => '',
        ];
    }
}
