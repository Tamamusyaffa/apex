<?php

namespace App\Controllers\Admin;

use App\Models\EventModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Events extends BaseAdmin
{
    public function index(): string
    {
        $model  = new EventModel();
        $search = trim((string) $this->request->getGet('q'));
        $status = trim((string) $this->request->getGet('status'));

        if ($search !== '') {
            $model->groupStart()
                ->like('title', $search)
                ->orLike('location', $search)
                ->groupEnd();
        }

        if (in_array($status, ['published', 'draft'], true)) {
            $model->where('status', $status);
        } else {
            $status = '';
        }

        $events = $model->orderBy('start_date', 'DESC')->paginate(10, 'events');
        $pager  = $model->pager;

        return $this->adminView('admin/events/index', [
            'title'  => 'Kelola Event — Apex Admin',
            'events' => $events,
            'pager'  => $pager,
            'search' => $search,
            'status' => $status,
        ]);
    }

    public function create(): string
    {
        return $this->adminView('admin/events/form', [
            'title'        => 'Event Baru — Apex Admin',
            'event'        => $this->emptyEvent(),
            'categories'   => config('Apex')->eventCategories,
            'difficulties' => config('Apex')->difficulties,
            'isEdit'       => false,
            'formAction'   => site_url('admin/events'),
        ]);
    }

    public function store(): RedirectResponse
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali data event yang kamu isi.');
        }

        if ($error = $this->contentError()) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $model = new EventModel();
        $image = $this->handleUpload('image', 'events');

        if ($image['error']) {
            return redirect()->back()->withInput()->with('error', $image['error']);
        }

        $data = $this->payload($model);
        $data['image'] = $image['path'] ?: null;

        $id = $model->insert($data);

        if (! $id) {
            return redirect()->back()->withInput()->with('error', 'Event gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(site_url('admin/events'))->with('success', 'Event baru berhasil dibuat.');
    }

    public function edit(int $id): string
    {
        $event = (new EventModel())->find($id);

        if (! $event) {
            throw PageNotFoundException::forPageNotFound('Event tidak ditemukan.');
        }

        return $this->adminView('admin/events/form', [
            'title'        => 'Edit Event — Apex Admin',
            'event'        => $event,
            'categories'   => config('Apex')->eventCategories,
            'difficulties' => config('Apex')->difficulties,
            'isEdit'       => true,
            'formAction'   => site_url('admin/events/' . $id . '/update'),
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $model = new EventModel();
        $event = $model->find($id);

        if (! $event) {
            throw PageNotFoundException::forPageNotFound('Event tidak ditemukan.');
        }

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors())
                ->with('error', 'Periksa kembali data event yang kamu isi.');
        }

        if ($error = $this->contentError()) {
            return redirect()->back()->withInput()->with('error', $error);
        }

        $image = $this->handleUpload('image', 'events', $event['image']);

        if ($image['error']) {
            return redirect()->back()->withInput()->with('error', $image['error']);
        }

        $data = $this->payload($model, $id);
        $data['image'] = $image['path'];

        if (! $model->update($id, $data)) {
            if ($image['path'] && $image['path'] !== $event['image']) {
                $this->deleteUpload($image['path']);
            }

            return redirect()->back()->withInput()->with('error', 'Perubahan event gagal disimpan.');
        }

        if ($event['image'] && $image['path'] !== $event['image']) {
            $this->deleteUpload($event['image']);
        }

        return redirect()->to(site_url('admin/events'))->with('success', 'Event berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model = new EventModel();
        $event = $model->find($id);

        if (! $event) {
            throw PageNotFoundException::forPageNotFound('Event tidak ditemukan.');
        }

        $model->delete($id);
        $this->deleteUpload($event['image']);

        return redirect()->to(site_url('admin/events'))->with('success', 'Event berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(): array
    {
        $categories = implode(',', array_keys(config('Apex')->eventCategories));

        return [
            'title'       => ['label' => 'Judul', 'rules' => 'required|min_length[5]|max_length[200]'],
            'slug'        => ['label' => 'Slug', 'rules' => 'permit_empty|max_length[220]'],
            'category'    => ['label' => 'Kategori', 'rules' => 'required|in_list[' . $categories . ']'],
            'location'    => ['label' => 'Lokasi', 'rules' => 'required|max_length[200]'],
            'meeting_point' => ['label' => 'Titik kumpul', 'rules' => 'permit_empty|max_length[200]'],
            'start_date'  => ['label' => 'Tanggal mulai', 'rules' => 'required|valid_date[Y-m-d]'],
            'end_date'    => ['label' => 'Tanggal selesai', 'rules' => 'permit_empty|valid_date[Y-m-d]'],
            'duration'    => ['label' => 'Durasi', 'rules' => 'required|max_length[80]'],
            'difficulty'  => ['label' => 'Tingkat kesulitan', 'rules' => 'required|in_list[Mudah,Menengah,Menantang,Ekstrem]'],
            'price'       => ['label' => 'Harga', 'rules' => 'required|numeric|greater_than_equal_to[0]'],
            'quota'       => ['label' => 'Kuota', 'rules' => 'required|is_natural_no_zero'],
            'excerpt'     => ['label' => 'Ringkasan', 'rules' => 'permit_empty|max_length[500]'],
            'status'      => ['label' => 'Status', 'rules' => 'required|in_list[published,draft]'],
            'meta_title'  => ['label' => 'Meta title', 'rules' => 'permit_empty|max_length[200]'],
            'meta_description' => ['label' => 'Meta description', 'rules' => 'permit_empty|max_length[300]'],
        ];
    }

    private function contentError(): ?string
    {
        if (trim(strip_tags((string) $this->request->getPost('description'))) === '') {
            return 'Deskripsi event wajib diisi.';
        }

        $start = (string) $this->request->getPost('start_date');
        $end   = (string) $this->request->getPost('end_date');

        if ($start !== '' && $end !== '' && strtotime($end) < strtotime($start)) {
            return 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.';
        }

        return null;
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(EventModel $model, ?int $id = null): array
    {
        $slugInput = trim((string) $this->request->getPost('slug'));

        return [
            'title'         => trim((string) $this->request->getPost('title')),
            'slug'          => $model->uniqueSlug($slugInput !== '' ? $slugInput : (string) $this->request->getPost('title'), $id),
            'category'      => (string) $this->request->getPost('category'),
            'location'      => trim((string) $this->request->getPost('location')),
            'meeting_point' => trim((string) $this->request->getPost('meeting_point')),
            'start_date'    => (string) $this->request->getPost('start_date'),
            'end_date'      => $this->request->getPost('end_date') ?: $this->request->getPost('start_date'),
            'duration'      => trim((string) $this->request->getPost('duration')),
            'difficulty'    => (string) $this->request->getPost('difficulty'),
            'price'         => (float) $this->request->getPost('price'),
            'quota'         => (int) $this->request->getPost('quota'),
            'excerpt'       => trim((string) $this->request->getPost('excerpt')),
            'description'   => (string) $this->request->getPost('description'),
            'itinerary'     => (string) $this->request->getPost('itinerary'),
            'facilities'    => trim((string) $this->request->getPost('facilities')),
            'featured'      => $this->request->getPost('featured') ? 1 : 0,
            'status'        => (string) $this->request->getPost('status'),
            'meta_title'    => trim((string) $this->request->getPost('meta_title')),
            'meta_description' => trim((string) $this->request->getPost('meta_description')),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyEvent(): array
    {
        return [
            'id'            => null,
            'title'         => '',
            'slug'          => '',
            'category'      => 'hiking',
            'location'      => '',
            'meeting_point' => '',
            'start_date'    => date('Y-m-d', strtotime('+14 days')),
            'end_date'      => date('Y-m-d', strtotime('+15 days')),
            'duration'      => '',
            'difficulty'    => 'Menengah',
            'price'         => 0,
            'quota'         => 20,
            'excerpt'       => '',
            'description'   => '',
            'itinerary'     => '',
            'facilities'    => '',
            'image'         => null,
            'featured'      => 0,
            'status'        => 'draft',
            'meta_title'    => '',
            'meta_description' => '',
        ];
    }
}
