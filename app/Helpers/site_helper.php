<?php

/**
 * Global helper functions used by the public site and the admin panel.
 */

if (! function_exists('site_settings')) {
    /**
     * Load all settings once per request.
     *
     * @return array<string, string>
     */
    function site_settings(bool $refresh = false): array
    {
        static $settings = null;

        if ($settings === null || $refresh) {
            $settings = [];

            try {
                $db = db_connect();

                if ($db->tableExists('site_settings')) {
                    foreach ($db->table('site_settings')->get()->getResultArray() as $row) {
                        $settings[$row['setting_key']] = (string) $row['setting_value'];
                    }
                }
            } catch (Throwable $e) {
                // The site can still render its setup/error page if the DB is not ready.
                $settings = [];
            }
        }

        return $settings;
    }
}

if (! function_exists('site_setting')) {
    function site_setting(string $key, string $default = ''): string
    {
        $value = site_settings()[$key] ?? '';

        return $value !== '' ? $value : $default;
    }
}

if (! function_exists('cms_defaults')) {
    /**
     * Default values for all editable website content fields.
     *
     * @return array<string, string>|string
     */
    function cms_defaults(?string $key = null)
    {
        static $defaults = null;

        if ($defaults === null) {
            $defaults = [];
            $config   = config('Apex');

            foreach ($config->settingFields as $fieldKey => $field) {
                $defaults[$fieldKey] = (string) ($field['default'] ?? '');
            }

            foreach ($config->settingUploads as $uploadKey => $upload) {
                $defaults[$uploadKey] = (string) ($upload['default'] ?? '');
            }
        }

        if ($key !== null) {
            return $defaults[$key] ?? '';
        }

        return $defaults;
    }
}

if (! function_exists('cms_setting')) {
    /**
     * Read a CMS value. Unlike site_setting(), an intentionally empty value
     * in the database is preserved so admin can hide text or sections.
     */
    function cms_setting(string $key, ?string $fallback = null): string
    {
        $settings = site_settings();

        if (array_key_exists($key, $settings)) {
            return (string) $settings[$key];
        }

        return $fallback ?? (string) cms_defaults($key);
    }
}

if (! function_exists('cms_enabled')) {
    function cms_enabled(string $key): bool
    {
        return cms_setting($key) === '1';
    }
}

if (! function_exists('favicon_url')) {
    function favicon_url(): string
    {
        $favicon = cms_setting('favicon');

        return $favicon !== '' ? media_url($favicon) : base_url('favicon.svg');
    }
}

if (! function_exists('favicon_mime')) {
    function favicon_mime(): string
    {
        $favicon = cms_setting('favicon');

        if ($favicon === '') {
            return 'image/svg+xml';
        }

        $extension = strtolower(pathinfo((string) parse_url($favicon, PHP_URL_PATH), PATHINFO_EXTENSION));

        return match ($extension) {
            'ico'   => 'image/x-icon',
            'png'   => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp'  => 'image/webp',
            'gif'   => 'image/gif',
            'svg'   => 'image/svg+xml',
            default => 'image/png',
        };
    }
}

if (! function_exists('hero_video_source')) {
    /**
     * URL video background hero: URL eksternal diprioritaskan, lalu file lokal.
     * Mengembalikan string kosong jika tidak ada video yang bisa dipakai.
     */
    function hero_video_source(): string
    {
        $url = trim(cms_setting('hero_video_url'));

        if ($url !== '') {
            return $url;
        }

        $path = trim(cms_setting('hero_video'));

        if ($path === '') {
            return '';
        }

        if (preg_match('#^(https?:)?//#i', $path)) {
            return $path;
        }

        $local = ltrim($path, '/');

        if (! is_file(FCPATH . $local)) {
            return '';
        }

        return media_url($local);
    }
}

if (! function_exists('name_initials')) {
    function name_initials(?string $name, string $fallback = 'AP'): string
    {
        $name  = trim((string) $name);
        $parts = preg_split('/\s+/u', $name) ?: [];

        if ($parts === [] || $parts[0] === '') {
            return $fallback;
        }

        if (count($parts) === 1) {
            return mb_strtoupper(mb_substr($parts[0], 0, 2));
        }

        return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[count($parts) - 1], 0, 1));
    }
}

if (! function_exists('media_url')) {
    function media_url(?string $path, string $fallback = 'assets/img/placeholder.svg'): string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return base_url($fallback);
        }

        if (preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }

        return base_url(ltrim($path, '/'));
    }
}

if (! function_exists('whatsapp_number')) {
    function whatsapp_number(): string
    {
        $number = preg_replace('/\D+/', '', site_setting('whatsapp_number', '6281234567890')) ?? '';

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        } elseif (str_starts_with($number, '8')) {
            $number = '62' . $number;
        }

        return $number;
    }
}

if (! function_exists('whatsapp_url')) {
    function whatsapp_url(?string $message = null): string
    {
        $message ??= site_setting(
            'whatsapp_message',
            'Halo Apex Event Organizer! Saya ingin berkonsultasi tentang petualangan outdoor.'
        );

        return 'https://wa.me/' . whatsapp_number() . '?text=' . rawurlencode($message);
    }
}

if (! function_exists('whatsapp_event_url')) {
    function whatsapp_event_url(array $event): string
    {
        $message = 'Halo Apex Event Organizer! Saya tertarik dengan event *'
            . ($event['title'] ?? 'yang tersedia')
            . '*'
            . (($event['start_date'] ?? '') ? ' (' . tanggal_id($event['start_date']) . ')' : '')
            . '. Boleh saya mendapatkan informasi lebih lanjut?';

        return whatsapp_url($message);
    }
}

if (! function_exists('rupiah')) {
    function rupiah(float|int|string|null $amount, bool $freeLabel = true): string
    {
        $amount = (float) $amount;

        if ($freeLabel && $amount <= 0) {
            return 'Gratis';
        }

        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (! function_exists('tanggal_id')) {
    function tanggal_id(?string $date, bool $withDay = false, bool $withTime = false): string
    {
        if (empty($date) || $date === '0000-00-00') {
            return '—';
        }

        $timestamp = strtotime($date);

        if ($timestamp === false) {
            return '—';
        }

        $days   = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        $output = ($withDay ? $days[(int) date('w', $timestamp)] . ', ' : '')
            . date('j', $timestamp) . ' ' . $months[(int) date('n', $timestamp)] . ' ' . date('Y', $timestamp);

        if ($withTime) {
            $output .= ' · ' . date('H:i', $timestamp) . ' WIB';
        }

        return $output;
    }
}

if (! function_exists('tanggal_range')) {
    function tanggal_range(?string $start, ?string $end): string
    {
        if (empty($start)) {
            return 'Tanggal menyusul';
        }

        if (empty($end) || $end === $start) {
            return tanggal_id($start);
        }

        $startTime = strtotime($start);
        $endTime   = strtotime($end);

        if ($startTime === false || $endTime === false) {
            return tanggal_id($start);
        }

        $months = [
            1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
        ];

        if (date('Y-m', $startTime) === date('Y-m', $endTime)) {
            return date('j', $startTime) . '–' . date('j', $endTime) . ' '
                . $months[(int) date('n', $startTime)] . ' ' . date('Y', $startTime);
        }

        return date('j', $startTime) . ' ' . $months[(int) date('n', $startTime)] . ' ' . date('Y', $startTime)
            . ' – ' . date('j', $endTime) . ' ' . $months[(int) date('n', $endTime)] . ' ' . date('Y', $endTime);
    }
}

if (! function_exists('reading_time')) {
    function reading_time(?string $content): string
    {
        $words = str_word_count(strip_tags((string) $content));

        return max(1, (int) ceil($words / 200)) . ' menit baca';
    }
}

if (! function_exists('excerpt')) {
    function excerpt(?string $text, int $limit = 150): string
    {
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)) ?? '');

        if (mb_strlen($plain) <= $limit) {
            return $plain;
        }

        return mb_substr($plain, 0, $limit - 1) . '…';
    }
}

if (! function_exists('active_class')) {
    function active_class(string $pattern, string $class = 'is-active'): string
    {
        return url_is($pattern) ? $class : '';
    }
}

if (! function_exists('admin_active')) {
    function admin_active(string $pattern, string $class = 'is-active'): string
    {
        return url_is($pattern) ? $class : '';
    }
}

if (! function_exists('event_status_badge')) {
    function event_status_badge(?string $status): string
    {
        return $status === 'published'
            ? 'bg-forest-100 text-forest-700'
            : 'bg-amber-100 text-amber-700';
    }
}

if (! function_exists('event_category_label')) {
    function event_category_label(?string $key): string
    {
        $key     = (string) $key;
        $default = config('Apex')->eventCategories[$key] ?? 'Adventure';
        $value   = cms_setting('category_' . str_replace('-', '_', $key) . '_label', $default);

        return $value !== '' ? $value : $default;
    }
}

if (! function_exists('event_category_description')) {
    function event_category_description(?string $key): string
    {
        $key      = (string) $key;
        $defaults = config('Apex')->categoryHighlights;
        $default  = $defaults[$key]['description'] ?? '';
        $value    = cms_setting('category_' . str_replace('-', '_', $key) . '_description', $default);

        return $value !== '' ? $value : $default;
    }
}

if (! function_exists('event_categories')) {
    /**
     * @return array<string, string>
     */
    function event_categories(): array
    {
        $categories = [];

        foreach (array_keys(config('Apex')->eventCategories) as $key) {
            $categories[$key] = event_category_label($key);
        }

        return $categories;
    }
}

if (! function_exists('event_category_icon')) {
    function event_category_icon(?string $key): string
    {
        $highlights = config('Apex')->categoryHighlights;

        return $highlights[$key]['icon'] ?? 'compass';
    }
}

if (! function_exists('article_category_label')) {
    function article_category_label(?string $key): string
    {
        $key     = (string) $key;
        $default = config('Apex')->articleCategories[$key] ?? 'Jurnal';
        $value   = cms_setting('article_category_' . $key . '_label', $default);

        return $value !== '' ? $value : $default;
    }
}

if (! function_exists('article_categories')) {
    /**
     * @return array<string, string>
     */
    function article_categories(): array
    {
        $categories = [];

        foreach (array_keys(config('Apex')->articleCategories) as $key) {
            $categories[$key] = article_category_label($key);
        }

        return $categories;
    }
}

if (! function_exists('portfolio_category_label')) {
    function portfolio_category_label(?string $key): string
    {
        return config('Apex')->portfolioCategories[$key] ?? 'Portofolio';
    }
}

if (! function_exists('days_until')) {
    function days_until(?string $date): ?int
    {
        if (empty($date)) {
            return null;
        }

        $target = strtotime(date('Y-m-d', strtotime($date)));
        $today  = strtotime(date('Y-m-d'));

        if ($target === false || $today === false) {
            return null;
        }

        return (int) floor(($target - $today) / DAY);
    }
}
