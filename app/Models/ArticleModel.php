<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'title',
        'slug',
        'category',
        'excerpt',
        'content',
        'image',
        'author',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function findPublishedBySlug(string $slug): ?array
    {
        return $this->where('slug', $slug)
            ->where('status', 'published')
            ->first();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function latestPublished(int $limit = 6): array
    {
        return $this->where('status', 'published')
            ->where('published_at <=', date('Y-m-d H:i:s'))
            ->orderBy('published_at', 'DESC')
            ->findAll($limit);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function related(int $excludeId, string $category, int $limit = 3): array
    {
        return $this->where('status', 'published')
            ->where('id !=', $excludeId)
            ->groupStart()
                ->where('category', $category)
                ->orWhere('published_at <=', date('Y-m-d H:i:s'))
            ->groupEnd()
            ->orderBy('published_at', 'DESC')
            ->findAll($limit);
    }

    public function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = url_title($title, '-', true);
        $slug = $base !== '' ? $base : 'artikel';
        $i    = 2;

        while (true) {
            $query = $this->where('slug', $slug);

            if ($ignoreId !== null) {
                $query = $query->where('id !=', $ignoreId);
            }

            if ($query->countAllResults() === 0) {
                return $slug;
            }

            $slug = $base . '-' . $i;
            $i++;
        }
    }

    public function countPublished(): int
    {
        return $this->where('status', 'published')->countAllResults();
    }
}
