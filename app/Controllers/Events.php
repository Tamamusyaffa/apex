<?php

namespace App\Controllers;

use App\Models\EventModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Exceptions\PageNotFoundException;

class Events extends BaseController
{
    public function index(): string
    {
        $model    = new EventModel();
        $category = trim((string) $this->request->getGet('kategori'));
        $search   = trim((string) $this->request->getGet('q'));
        $config   = config('Apex');

        $model->where('status', 'published')
            ->where('start_date >=', date('Y-m-d'));

        if ($category !== '' && array_key_exists($category, $config->eventCategories)) {
            $model->where('category', $category);
        } else {
            $category = '';
        }

        if ($search !== '') {
            $model->groupStart()
                ->like('title', $search)
                ->orLike('location', $search)
                ->orLike('excerpt', $search)
                ->groupEnd();
        }

        $events = $model->orderBy('start_date', 'ASC')->paginate(9, 'events');
        $pager  = $model->pager;

        return $this->render('events/index', [
            'events'      => $events,
            'pager'       => $pager,
            'category'    => $category,
            'search'      => $search,
            'categories'  => $config->eventCategories,
            'title'       => 'Open Trip & Event Outdoor — Apex Event Organizer',
            'metaDescription' => 'Jelajahi open trip hiking, camping, rafting, dan ekspedisi bersama Apex Event Organizer. Pilih petualanganmu berikutnya.',
        ]);
    }

    public function show(string $slug): string|ResponseInterface
    {
        $model = new EventModel();
        $event = $model->findPublishedBySlug($slug);

        if (! $event) {
            throw PageNotFoundException::forPageNotFound('Event tidak ditemukan.');
        }

        $config    = config('Apex');
        $category  = $config->eventCategories[$event['category']] ?? 'Adventure';
        $facilities = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $event['facilities']) ?: [])));
        $related   = $model->related((int) $event['id'], $event['category'], 3);

        return $this->render('events/show', [
            'event'          => $event,
            'categoryLabel'  => $category,
            'facilities'     => $facilities,
            'related'        => $related,
            'title'          => ($event['meta_title'] ?: $event['title'] . ' — Apex Event Organizer'),
            'metaDescription' => ($event['meta_description'] ?: excerpt($event['excerpt'] ?: $event['description'], 155)),
            'ogImage'        => $event['image'] ?: site_setting('hero_image'),
            'canonical'      => site_url('event/' . $event['slug']),
        ]);
    }
}
