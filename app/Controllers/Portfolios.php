<?php

namespace App\Controllers;

use App\Models\PortfolioModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Portfolios extends BaseController
{
    public function index(): string
    {
        $model    = new PortfolioModel();
        $category = trim((string) $this->request->getGet('kategori'));
        $search   = trim((string) $this->request->getGet('q'));
        $config   = config('Apex');

        $model->where('status', 'published');

        if ($category !== '' && array_key_exists($category, $config->portfolioCategories)) {
            $model->where('category', $category);
        } else {
            $category = '';
        }

        if ($search !== '') {
            $model->groupStart()
                ->like('title', $search)
                ->orLike('client', $search)
                ->orLike('location', $search)
                ->orLike('excerpt', $search)
                ->groupEnd();
        }

        $portfolios = $model->orderBy('event_date', 'DESC')->orderBy('id', 'DESC')->paginate(9, 'portfolios');
        $pager      = $model->pager;

        return $this->render('portfolios/index', [
            'portfolios' => $portfolios,
            'pager'      => $pager,
            'category'   => $category,
            'search'     => $search,
            'categories' => $config->portfolioCategories,
            'title'      => 'Portofolio Kegiatan Outdoor — Apex Event Organizer',
            'metaDescription' => 'Lihat portofolio kegiatan Apex Event Organizer: open trip, pendakian komunitas, camping, rafting retreat, ekspedisi, dan team building perusahaan.',
            'canonical'  => site_url('portofolio'),
        ]);
    }

    public function show(string $slug): string
    {
        $model     = new PortfolioModel();
        $portfolio = $model->findPublishedBySlug($slug);

        if (! $portfolio) {
            throw PageNotFoundException::forPageNotFound('Portofolio tidak ditemukan.');
        }

        $category = portfolio_category_label($portfolio['category']);
        $related  = $model->related((int) $portfolio['id'], $portfolio['category'], 3);

        return $this->render('portfolios/show', [
            'portfolio'       => $portfolio,
            'categoryLabel'   => $category,
            'related'         => $related,
            'title'           => $portfolio['meta_title'] ?: $portfolio['title'] . ' — Portofolio Apex',
            'metaDescription' => $portfolio['meta_description'] ?: excerpt($portfolio['excerpt'] ?: $portfolio['description'], 155),
            'ogImage'         => $portfolio['image'] ?: (site_setting('hero_image') ?: 'assets/img/placeholder.svg'),
            'canonical'       => site_url('portofolio/' . $portfolio['slug']),
        ]);
    }
}
