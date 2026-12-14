<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Apex extends BaseConfig
{
    /**
     * Event categories shown in the public filters and admin select.
     *
     * @var array<string, string>
     */
    public array $eventCategories = [
        'hiking'        => 'Hiking & Pendakian',
        'camping'       => 'Camping',
        'rafting'       => 'Rafting',
        'expedisi'      => 'Ekspedisi',
        'team-building' => 'Team Building',
        'caving'        => 'Susur Goa',
    ];

    /**
     * Article categories.
     *
     * @var array<string, string>
     */
    public array $articleCategories = [
        'tips'         => 'Tips & Panduan',
        'destinasi'    => 'Destinasi',
        'edukasi'      => 'Edukasi Alam',
        'cerita'       => 'Cerita Perjalanan',
        'rekomendasi'  => 'Rekomendasi',
        'aktivitas'    => 'Aktivitas',
    ];

    /**
     * Difficulty levels.
     *
     * @var list<string>
     */
    public array $difficulties = [
        'Mudah',
        'Menengah',
        'Menantang',
        'Ekstrem',
    ];

    /**
     * Category visual treatments used on the homepage.
     *
     * @var array<string, array{icon: string, description: string}>
     */
    public array $categoryHighlights = [
        'hiking' => [
            'icon'        => 'mountain',
            'description' => 'Jejaki punggungan, rasakan puncaknya.',
        ],
        'camping' => [
            'icon'        => 'tent',
            'description' => 'Tidur di bawah langit yang luas.',
        ],
        'rafting' => [
            'icon'        => 'waves',
            'description' => 'Taklukkan arus, raih adrenalin.',
        ],
        'expedisi' => [
            'icon'        => 'compass',
            'description' => 'Perjalanan jauh untuk jiwa petualang.',
        ],
        'team-building' => [
            'icon'        => 'users',
            'description' => 'Tumbuhkan tim lewat alam terbuka.',
        ],
        'caving' => [
            'icon'        => 'route',
            'description' => 'Masuki dunia bawah tanah yang misterius.',
        ],
    ];
}
