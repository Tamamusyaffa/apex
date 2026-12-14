<?php

namespace App\Controllers\Admin;

use App\Models\ContactMessageModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Messages extends BaseAdmin
{
    public function index(): string
    {
        $model  = new ContactMessageModel();
        $filter = trim((string) $this->request->getGet('filter'));
        $search = trim((string) $this->request->getGet('q'));

        if ($filter === 'unread') {
            $model->where('is_read', 0);
        } elseif ($filter === 'read') {
            $model->where('is_read', 1);
        } else {
            $filter = '';
        }

        if ($search !== '') {
            $model->groupStart()
                ->like('name', $search)
                ->orLike('email', $search)
                ->orLike('subject', $search)
                ->groupEnd();
        }

        $messages = $model->orderBy('created_at', 'DESC')->paginate(12, 'messages');
        $pager    = $model->pager;

        return $this->adminView('admin/messages/index', [
            'title'    => 'Pesan Masuk — Apex Admin',
            'messages' => $messages,
            'pager'    => $pager,
            'filter'   => $filter,
            'search'   => $search,
        ]);
    }

    public function show(int $id): string
    {
        $model   = new ContactMessageModel();
        $message = $model->find($id);

        if (! $message) {
            throw PageNotFoundException::forPageNotFound('Pesan tidak ditemukan.');
        }

        if (! $message['is_read']) {
            $model->update($id, ['is_read' => 1]);
            $message['is_read'] = 1;
        }

        return $this->adminView('admin/messages/show', [
            'title'   => 'Pesan dari ' . $message['name'] . ' — Apex Admin',
            'message' => $message,
        ]);
    }

    public function delete(int $id): RedirectResponse
    {
        $model = new ContactMessageModel();

        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound('Pesan tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to(site_url('admin/messages'))->with('success', 'Pesan berhasil dihapus.');
    }
}
