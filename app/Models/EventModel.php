<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table            = 'events';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'title',
        'slug',
        'category',
        'location',
        'meeting_point',
        'start_date',
        'end_date',
        'duration',
        'difficulty',
        'price',
        'quota',
        'excerpt',
        'description',
        'itinerary',
        'facilities',
        'image',
        'featured',
        'status',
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
            ->where('start_date >=', date('Y-m-d'))
            ->orderBy('start_date', 'ASC')
            ->findAll($limit);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function featured(int $limit = 3): array
    {
        return $this->where('status', 'published')
            ->where('featured', 1)
            ->where('start_date >=', date('Y-m-d'))
            ->orderBy('start_date', 'ASC')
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
                ->orWhere('start_date >=', date('Y-m-d'))
            ->groupEnd()
            ->orderBy('start_date', 'ASC')
            ->findAll($limit);
    }

    public function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = url_title($title, '-', true);
        $slug = $base !== '' ? $base : 'event';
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
