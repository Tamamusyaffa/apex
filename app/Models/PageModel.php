<?php

namespace App\Models;

use CodeIgniter\Model;

class PageModel extends Model
{
    protected $table            = 'pages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'status',
        'show_in_footer',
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
    public function footerPages(): array
    {
        return $this->select('id,title,slug')
            ->where('status', 'published')
            ->where('show_in_footer', 1)
            ->orderBy('title', 'ASC')
            ->findAll();
    }

    public function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = url_title($title, '-', true);
        $slug = $base !== '' ? $base : 'halaman';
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
}
