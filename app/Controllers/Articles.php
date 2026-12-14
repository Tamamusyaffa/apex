<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Articles extends BaseController
{
    public function index(): string
    {
        $model    = new ArticleModel();
        $category = trim((string) $this->request->getGet('kategori'));
        $search   = trim((string) $this->request->getGet('q'));
        $config   = config('Apex');

        $model->where('status', 'published')
            ->where('published_at <=', date('Y-m-d H:i:s'));

        if ($category !== '' && array_key_exists($category, $config->articleCategories)) {
            $model->where('category', $category);
        } else {
            $category = '';
        }

        if ($search !== '') {
            $model->groupStart()
                ->like('title', $search)
                ->orLike('excerpt', $search)
                ->orLike('content', $search)
                ->groupEnd();
        }

        $articles = $model->orderBy('published_at', 'DESC')->paginate(6, 'articles');
        $pager    = $model->pager;

        return $this->render('articles/index', [
            'articles'   => $articles,
            'pager'      => $pager,
            'category'   => $category,
            'search'     => $search,
            'categories' => $config->articleCategories,
            'title'      => 'Jurnal & Panduan Outdoor — Apex Event Organizer',
            'metaDescription' => 'Tips mendaki, panduan destinasi, cerita perjalanan, dan cara menjaga alam dari tim Apex Event Organizer.',
        ]);
    }

    public function show(string $slug): string
    {
        $model   = new ArticleModel();
        $article = $model->findPublishedBySlug($slug);

        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Artikel tidak ditemukan.');
        }

        $config       = config('Apex');
        $category     = $config->articleCategories[$article['category']] ?? 'Jurnal';
        $related      = $model->related((int) $article['id'], $article['category'], 3);

        return $this->render('articles/show', [
            'article'         => $article,
            'categoryLabel'   => $category,
            'related'         => $related,
            'title'           => $article['meta_title'] ?: $article['title'] . ' — Jurnal Apex',
            'metaDescription' => $article['meta_description'] ?: excerpt($article['excerpt'] ?: $article['content'], 155),
            'ogImage'         => $article['image'] ?: site_setting('hero_image'),
            'canonical'       => site_url('artikel/' . $article['slug']),
        ]);
    }
}
