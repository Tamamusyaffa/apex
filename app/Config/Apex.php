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
     * Portfolio categories.
     *
     * @var array<string, string>
     */
    public array $portfolioCategories = [
        'hiking'        => 'Pendakian',
        'camping'       => 'Camping',
        'rafting'       => 'Rafting',
        'ekspedisi'     => 'Ekspedisi',
        'team-building' => 'Team Building',
        'corporate'     => 'Corporate Event',
        'lainnya'       => 'Lainnya',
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

    /**
     * Tabs for Settings -> Website Content.
     *
     * @var array<string, array{label: string, icon: string, description: string}>
     */
    public array $settingTabs = [
        'general' => [
            'label'       => 'Identitas & Brand',
            'icon'        => 'globe',
            'description' => 'Nama website, logo, favicon, tagline, dan pengumuman.',
        ],
        'hero' => [
            'label'       => 'Hero',
            'icon'        => 'sparkles',
            'description' => 'Konten utama yang pertama dilihat pengunjung di homepage.',
        ],
        'featured' => [
            'label'       => 'Event Unggulan',
            'icon'        => 'calendar-days',
            'description' => 'Judul dan teks bagian event unggulan di homepage.',
        ],
        'about' => [
            'label'       => 'Tentang',
            'icon'        => 'mountain-snow',
            'description' => 'Cerita, foto, nilai, dan tombol bagian Tentang Apex.',
        ],
        'categories' => [
            'label'       => 'Kategori',
            'icon'        => 'compass',
            'description' => 'Judul bagian kategori serta label dan deskripsi tiap aktivitas.',
        ],
        'socialproof' => [
            'label'       => 'Statistik & Testimoni',
            'icon'        => 'star',
            'description' => 'Angka statistik, judul testimoni, dan isi testimoni pengunjung.',
        ],
        'journal_gallery' => [
            'label'       => 'Jurnal & Galeri',
            'icon'        => 'newspaper',
            'description' => 'Judul bagian jurnal, label kategori artikel, dan galeri momen.',
        ],
        'footer' => [
            'label'       => 'Footer',
            'icon'        => 'layout-dashboard',
            'description' => 'CTA penutup, judul kolom footer, label tautan, dan kredit.',
        ],
        'contact' => [
            'label'       => 'Kontak',
            'icon'        => 'phone',
            'description' => 'WhatsApp, email, alamat, jam operasional, dan tautan peta.',
        ],
        'social' => [
            'label'       => 'Media Sosial',
            'icon'        => 'instagram',
            'description' => 'Tautan akun media sosial Apex.',
        ],
        'seo' => [
            'label'       => 'SEO',
            'icon'        => 'search',
            'description' => 'Meta title, description, dan keywords default website.',
        ],
    ];

    /**
     * Editable website content fields.
     * type: text | textarea | email | url | toggle.
     *
     * @var array<string, array<string, mixed>>
     */
    public array $settingFields = [
        // ------------------------------------------------------------ GENERAL
        'site_name' => ['label' => 'Nama website', 'group' => 'general', 'default' => 'Apex Event Organizer', 'required' => true],
        'site_short_name' => ['label' => 'Nama pendek / wordmark', 'group' => 'general', 'default' => 'Apex'],
        'logo_subtext' => ['label' => 'Teks kecil di bawah logo', 'group' => 'general', 'default' => 'Event Organizer'],
        'site_tagline' => ['label' => 'Tagline', 'group' => 'general', 'default' => 'Outdoor Event & Adventure'],
        'topbar_location' => ['label' => 'Lokasi di bar atas', 'group' => 'general', 'default' => 'Yogyakarta, Indonesia'],
        'header_cta_label' => ['label' => 'Label tombol WhatsApp di header', 'group' => 'general', 'default' => 'Ngobrol dengan kami'],
        'announcement_text' => ['label' => 'Teks pengumuman bar atas', 'group' => 'general', 'type' => 'textarea', 'rows' => 2, 'wide' => true, 'default' => 'Open trip bulan ini sudah dibuka — kuota terbatas!', 'hint' => 'Kosongkan untuk menyembunyikan bar pengumuman.'],
        'site_description' => ['label' => 'Deskripsi singkat website', 'group' => 'general', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Apex Event Organizer merancang open trip, pendakian, camping, rafting, dan team building yang aman dan berkesan di seluruh Indonesia.'],

        // ------------------------------------------------------------ HERO
        'hero_eyebrow' => ['label' => 'Eyebrow', 'group' => 'hero', 'default' => 'Outdoor Event & Adventure'],
        'hero_badge_text' => ['label' => 'Teks badge di hero', 'group' => 'hero', 'default' => 'Curated adventure'],
        'hero_video_url' => ['label' => 'URL video background (opsional)', 'group' => 'hero', 'type' => 'url', 'wide' => true, 'default' => '', 'hint' => 'Jika diisi, URL video ini dipakai menggantikan file video yang diunggah. Gunakan link langsung ke file MP4/WebM.'],
        'hero_title' => ['label' => 'Judul utama', 'group' => 'hero', 'default' => 'Temukan sisi liar'],
        'hero_title_accent' => ['label' => 'Judul aksen (italic)', 'group' => 'hero', 'default' => 'dalam dirimu.'],
        'hero_subtitle' => ['label' => 'Subjudul', 'group' => 'hero', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Apex merancang perjalanan outdoor yang aman, bermakna, dan tak mudah dilupakan. Dari puncak gunung hingga derasnya sungai — waktunya keluar, bergerak, dan hidup lebih penuh.'],
        'hero_cta_primary_label' => ['label' => 'Label tombol utama', 'group' => 'hero', 'default' => 'Jelajahi event'],
        'hero_cta_secondary_label' => ['label' => 'Label tombol kedua', 'group' => 'hero', 'default' => 'Konsultasi gratis'],
        'hero_next_label' => ['label' => 'Label event berikutnya', 'group' => 'hero', 'default' => 'Petualangan berikutnya'],
        'hero_next_empty_text' => ['label' => 'Teks jika belum ada event', 'group' => 'hero', 'default' => 'Jelajahi tempat baru, temukan cerita baru.'],
        'hero_trust_text' => ['label' => 'Teks kepercayaan', 'group' => 'hero', 'default' => 'Dipercaya {members} petualang Indonesia', 'hint' => 'Gunakan {members} untuk menampilkan angka statistik peserta.', 'wide' => true],
        'hero_avatar_initials' => ['label' => 'Inisial avatar', 'group' => 'hero', 'default' => 'RA, DN, KA', 'hint' => 'Pisahkan dengan koma, maksimal 3 inisial.'],
        'hero_avatar_more' => ['label' => 'Teks avatar lebih', 'group' => 'hero', 'default' => '+4k'],
        'hero_stamp_text' => ['label' => 'Teks stempel bundar', 'group' => 'hero', 'default' => 'EXPLORE • CONNECT • CONQUER • APEX •', 'wide' => true],
        'hero_image_alt' => ['label' => 'Alt text poster / gambar cadangan', 'group' => 'hero', 'default' => 'Petualangan outdoor bersama Apex Event Organizer', 'wide' => true],

        // ------------------------------------------------------------ FEATURED
        'show_featured' => ['label' => 'Tampilkan bagian event unggulan', 'group' => 'featured', 'type' => 'toggle', 'default' => '1'],
        'featured_eyebrow' => ['label' => 'Eyebrow', 'group' => 'featured', 'default' => 'Pilih petualanganmu'],
        'featured_title' => ['label' => 'Judul', 'group' => 'featured', 'default' => 'Event yang sedang'],
        'featured_title_accent' => ['label' => 'Judul aksen (italic)', 'group' => 'featured', 'default' => 'ramai diburu.'],
        'featured_description' => ['label' => 'Deskripsi', 'group' => 'featured', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Dirancang oleh pemandu yang benar-benar mengenal jalurnya. Pilih sesuai ritme dan levelmu — sisanya biar kami yang siapkan.'],
        'featured_link_label' => ['label' => 'Label tautan kecil', 'group' => 'featured', 'default' => 'Lihat semua event'],
        'featured_button_label' => ['label' => 'Label tombol bawah', 'group' => 'featured', 'default' => 'Jelajahi semua petualangan'],
        'featured_empty_title' => ['label' => 'Judul saat belum ada event', 'group' => 'featured', 'default' => 'Event baru segera hadir'],
        'featured_empty_button_label' => ['label' => 'Label tombol saat kosong', 'group' => 'featured', 'default' => 'Tanya jadwal'],
        'featured_empty_text' => ['label' => 'Teks saat belum ada event', 'group' => 'featured', 'type' => 'textarea', 'rows' => 2, 'wide' => true, 'default' => 'Hubungi kami untuk melihat jadwal private trip yang tersedia.'],

        // ------------------------------------------------------------ ABOUT
        'show_about' => ['label' => 'Tampilkan bagian tentang', 'group' => 'about', 'type' => 'toggle', 'default' => '1'],
        'about_eyebrow' => ['label' => 'Eyebrow', 'group' => 'about', 'default' => 'Tentang Apex'],
        'about_title' => ['label' => 'Judul', 'group' => 'about', 'type' => 'textarea', 'rows' => 2, 'wide' => true, 'default' => 'Bukan sekadar trip. Ini cara pulang ke diri sendiri.'],
        'about_text_1' => ['label' => 'Paragraf 1', 'group' => 'about', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Apex lahir dari kecintaan pada alam dan keyakinan bahwa petualangan bisa mengubah cara kita melihat hidup. Kami merancang setiap perjalanan dengan detail: pemandu berpengalaman, logistik yang matang, dan ritme yang membuat semua orang nyaman.'],
        'about_text_2' => ['label' => 'Paragraf 2', 'group' => 'about', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Kami tidak hanya membawa kamu ke tempat baru. Kami mengajakmu bertemu orang baru, belajar menghargai alam, dan pulang dengan cerita yang layak diceritakan ulang.'],
        'about_quote' => ['label' => 'Kutipan di kolase foto', 'group' => 'about', 'default' => 'Selalu pulang dengan cerita.'],
        'hero_stat_number' => ['label' => 'Angka badge pengalaman', 'group' => 'about', 'default' => '7+'],
        'hero_stat_label' => ['label' => 'Label badge pengalaman', 'group' => 'about', 'default' => 'Tahun berpetualang'],
        'about_value_1' => ['label' => 'Nilai 1', 'group' => 'about', 'default' => 'Aman & terencana'],
        'about_value_2' => ['label' => 'Nilai 2', 'group' => 'about', 'default' => 'Kelompok kecil'],
        'about_value_3' => ['label' => 'Nilai 3', 'group' => 'about', 'default' => 'Logistik lengkap'],
        'about_value_4' => ['label' => 'Nilai 4', 'group' => 'about', 'default' => 'Menjaga alam'],
        'about_cta_label' => ['label' => 'Label tombol', 'group' => 'about', 'default' => 'Kenali cerita kami'],
        'about_since_label' => ['label' => 'Teks di samping tombol', 'group' => 'about', 'default' => 'Sejak 2019 · Yogyakarta'],
        'about_image_1_alt' => ['label' => 'Alt text foto 1', 'group' => 'about', 'default' => 'Kebersamaan di api unggun', 'wide' => true],
        'about_image_2_alt' => ['label' => 'Alt text foto 2', 'group' => 'about', 'default' => 'Pendaki menikmati jalur pegunungan', 'wide' => true],

        // ------------------------------------------------------------ CATEGORIES
        'show_marquee' => ['label' => 'Tampilkan strip kategori berjalan', 'group' => 'categories', 'type' => 'toggle', 'default' => '1'],
        'show_categories' => ['label' => 'Tampilkan bagian kategori', 'group' => 'categories', 'type' => 'toggle', 'default' => '1'],
        'categories_eyebrow' => ['label' => 'Eyebrow', 'group' => 'categories', 'default' => 'Ikuti rasa ingin tahu'],
        'categories_title' => ['label' => 'Judul', 'group' => 'categories', 'default' => 'Satu alam.'],
        'categories_title_accent' => ['label' => 'Judul aksen (italic)', 'group' => 'categories', 'default' => 'Banyak cara menikmatinya.'],
        'categories_description' => ['label' => 'Deskripsi', 'group' => 'categories', 'type' => 'textarea', 'rows' => 2, 'wide' => true, 'default' => 'Baru pertama kali atau sudah punya jalur favorit, selalu ada cara baru untuk dekat dengan alam.'],
        'categories_note' => ['label' => 'Catatan di bawah kategori', 'group' => 'categories', 'type' => 'textarea', 'rows' => 2, 'wide' => true, 'default' => 'Setiap perjalanan Apex membawa prinsip Leave No Trace.'],
        'category_hiking_label' => ['label' => 'Label kategori Hiking', 'group' => 'categories', 'default' => 'Hiking & Pendakian'],
        'category_hiking_description' => ['label' => 'Deskripsi kategori Hiking', 'group' => 'categories', 'default' => 'Jejaki punggungan, rasakan puncaknya.'],
        'category_camping_label' => ['label' => 'Label kategori Camping', 'group' => 'categories', 'default' => 'Camping'],
        'category_camping_description' => ['label' => 'Deskripsi kategori Camping', 'group' => 'categories', 'default' => 'Tidur di bawah langit yang luas.'],
        'category_rafting_label' => ['label' => 'Label kategori Rafting', 'group' => 'categories', 'default' => 'Rafting'],
        'category_rafting_description' => ['label' => 'Deskripsi kategori Rafting', 'group' => 'categories', 'default' => 'Taklukkan arus, raih adrenalin.'],
        'category_expedisi_label' => ['label' => 'Label kategori Ekspedisi', 'group' => 'categories', 'default' => 'Ekspedisi'],
        'category_expedisi_description' => ['label' => 'Deskripsi kategori Ekspedisi', 'group' => 'categories', 'default' => 'Perjalanan jauh untuk jiwa petualang.'],
        'category_team_building_label' => ['label' => 'Label kategori Team Building', 'group' => 'categories', 'default' => 'Team Building'],
        'category_team_building_description' => ['label' => 'Deskripsi kategori Team Building', 'group' => 'categories', 'default' => 'Tumbuhkan tim lewat alam terbuka.'],
        'category_caving_label' => ['label' => 'Label kategori Susur Goa', 'group' => 'categories', 'default' => 'Susur Goa'],
        'category_caving_description' => ['label' => 'Deskripsi kategori Susur Goa', 'group' => 'categories', 'default' => 'Masuki dunia bawah tanah yang misterius.'],

        // ------------------------------------------------------------ SOCIAL PROOF
        'show_stats' => ['label' => 'Tampilkan statistik', 'group' => 'socialproof', 'type' => 'toggle', 'default' => '1'],
        'show_testimonials' => ['label' => 'Tampilkan testimoni', 'group' => 'socialproof', 'type' => 'toggle', 'default' => '1'],
        'stat_events' => ['label' => 'Angka statistik 1', 'group' => 'socialproof', 'default' => '180+'],
        'stat_events_label' => ['label' => 'Label statistik 1', 'group' => 'socialproof', 'default' => 'Perjalanan terselenggara'],
        'stat_members' => ['label' => 'Angka statistik 2', 'group' => 'socialproof', 'default' => '4.800+'],
        'stat_members_label' => ['label' => 'Label statistik 2', 'group' => 'socialproof', 'default' => 'Petualang bahagia'],
        'stat_rating' => ['label' => 'Angka statistik 3', 'group' => 'socialproof', 'default' => '4.9'],
        'stat_rating_label' => ['label' => 'Label statistik 3', 'group' => 'socialproof', 'default' => 'Rating kepuasan'],
        'stat_destinations' => ['label' => 'Angka statistik 4', 'group' => 'socialproof', 'default' => '32'],
        'stat_destinations_label' => ['label' => 'Label statistik 4', 'group' => 'socialproof', 'default' => 'Destinasi dijelajahi'],
        'testimonials_eyebrow' => ['label' => 'Eyebrow testimoni', 'group' => 'socialproof', 'default' => 'Kata mereka'],
        'testimonials_title' => ['label' => 'Judul testimoni', 'group' => 'socialproof', 'default' => 'Pulang bawa cerita,'],
        'testimonials_title_accent' => ['label' => 'Judul aksen (italic)', 'group' => 'socialproof', 'default' => 'bukan cuma foto.'],
        'testimonials_description' => ['label' => 'Deskripsi testimoni', 'group' => 'socialproof', 'type' => 'textarea', 'rows' => 2, 'wide' => true, 'default' => 'Kepercayaan tidak dibangun dari kata-kata. Ia tumbuh dari pengalaman nyata ribuan peserta yang sudah berjalan bersama kami.'],
        'testimonial_1_quote' => ['label' => 'Testimoni 1 — kutipan', 'group' => 'socialproof', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Pertama kali camping dan sama sekali nggak ribet. Tenda, makan, semuanya diurus. Pemandunya sabar dan benar-benar tahu medan.'],
        'testimonial_1_name' => ['label' => 'Testimoni 1 — nama', 'group' => 'socialproof', 'default' => 'Dinda Ayu'],
        'testimonial_1_meta' => ['label' => 'Testimoni 1 — trip / keterangan', 'group' => 'socialproof', 'default' => 'Sunrise Camping Sikunir'],
        'testimonial_2_quote' => ['label' => 'Testimoni 2 — kutipan', 'group' => 'socialproof', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Rafting tim kantor kami jadi momen paling seru tahun ini. Safety-nya jelas, fasilitatornya hidup, dan semua orang ikut kebawa energi.'],
        'testimonial_2_name' => ['label' => 'Testimoni 2 — nama', 'group' => 'socialproof', 'default' => 'Bagas Pratama'],
        'testimonial_2_meta' => ['label' => 'Testimoni 2 — trip / keterangan', 'group' => 'socialproof', 'default' => 'Corporate Team Retreat'],
        'testimonial_3_quote' => ['label' => 'Testimoni 3 — kutipan', 'group' => 'socialproof', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Apex bukan cuma membawa kami ke puncak. Tapi juga mengingatkan kenapa kita perlu menjaga jalur dan alam yang kita lewati.'],
        'testimonial_3_name' => ['label' => 'Testimoni 3 — nama', 'group' => 'socialproof', 'default' => 'Karina Putri'],
        'testimonial_3_meta' => ['label' => 'Testimoni 3 — trip / keterangan', 'group' => 'socialproof', 'default' => 'Pendakian Gunung Gede'],

        // ------------------------------------------------------------ JOURNAL & GALLERY
        'show_journal' => ['label' => 'Tampilkan bagian jurnal', 'group' => 'journal_gallery', 'type' => 'toggle', 'default' => '1'],
        'journal_eyebrow' => ['label' => 'Eyebrow jurnal', 'group' => 'journal_gallery', 'default' => 'Jurnal Apex'],
        'journal_title' => ['label' => 'Judul jurnal', 'group' => 'journal_gallery', 'default' => 'Catatan dari'],
        'journal_title_accent' => ['label' => 'Judul aksen (italic)', 'group' => 'journal_gallery', 'default' => 'jalur.'],
        'journal_link_label' => ['label' => 'Label tautan jurnal', 'group' => 'journal_gallery', 'default' => 'Baca semua jurnal'],
        'journal_empty_text' => ['label' => 'Teks saat belum ada artikel', 'group' => 'journal_gallery', 'type' => 'textarea', 'rows' => 2, 'wide' => true, 'default' => 'Jurnal baru sedang kami siapkan.'],
        'article_category_tips_label' => ['label' => 'Label artikel: Tips & Panduan', 'group' => 'journal_gallery', 'default' => 'Tips & Panduan'],
        'article_category_destinasi_label' => ['label' => 'Label artikel: Destinasi', 'group' => 'journal_gallery', 'default' => 'Destinasi'],
        'article_category_edukasi_label' => ['label' => 'Label artikel: Edukasi Alam', 'group' => 'journal_gallery', 'default' => 'Edukasi Alam'],
        'article_category_cerita_label' => ['label' => 'Label artikel: Cerita Perjalanan', 'group' => 'journal_gallery', 'default' => 'Cerita Perjalanan'],
        'article_category_rekomendasi_label' => ['label' => 'Label artikel: Rekomendasi', 'group' => 'journal_gallery', 'default' => 'Rekomendasi'],
        'article_category_aktivitas_label' => ['label' => 'Label artikel: Aktivitas', 'group' => 'journal_gallery', 'default' => 'Aktivitas'],
        'show_gallery' => ['label' => 'Tampilkan galeri momen', 'group' => 'journal_gallery', 'type' => 'toggle', 'default' => '1'],
        'gallery_eyebrow' => ['label' => 'Eyebrow galeri', 'group' => 'journal_gallery', 'default' => 'Sepotong momen'],
        'gallery_title' => ['label' => 'Judul galeri', 'group' => 'journal_gallery', 'default' => 'Sebanyak itu cerita,'],
        'gallery_title_accent' => ['label' => 'Judul aksen (italic)', 'group' => 'journal_gallery', 'default' => 'dalam satu bidikan.'],
        'gallery_follow_text' => ['label' => 'Teks ajakan media sosial', 'group' => 'journal_gallery', 'default' => 'Ikuti keseharian kami'],
        'instagram_handle' => ['label' => 'Handle Instagram', 'group' => 'journal_gallery', 'default' => '@apexeventorganizer'],

        // ------------------------------------------------------------ FOOTER
        'footer_description' => ['label' => 'Deskripsi brand di footer', 'group' => 'footer', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Kami percaya petualangan terbaik adalah yang membuat pulang dengan cerita baru. Sejak 2019, Apex menemani ribuan orang menjelajah alam Indonesia dengan aman dan bertanggung jawab.'],
        'footer_cta_eyebrow' => ['label' => 'Eyebrow CTA footer', 'group' => 'footer', 'default' => 'Sampai jumpa di jalur'],
        'footer_cta_title' => ['label' => 'Judul CTA footer', 'group' => 'footer', 'default' => 'Jangan cuma lihat fotonya.'],
        'footer_cta_accent' => ['label' => 'Judul CTA aksen (italic)', 'group' => 'footer', 'wide' => true, 'default' => 'Rasakan jalannya.'],
        'footer_cta_button_label' => ['label' => 'Label tombol CTA', 'group' => 'footer', 'default' => 'Mulai rencana trip'],
        'footer_cta_secondary_label' => ['label' => 'Label tombol sekunder', 'group' => 'footer', 'default' => 'Lihat event'],
        'footer_explore_title' => ['label' => 'Judul kolom Jelajahi', 'group' => 'footer', 'default' => 'Jelajahi'],
        'footer_information_title' => ['label' => 'Judul kolom Informasi', 'group' => 'footer', 'default' => 'Informasi'],
        'footer_contact_title' => ['label' => 'Judul kolom Kantor', 'group' => 'footer', 'default' => 'Kantor kami'],
        'footer_link_events' => ['label' => 'Tautan: Semua Event', 'group' => 'footer', 'default' => 'Semua Event'],
        'footer_link_journal' => ['label' => 'Tautan: Jurnal Apex', 'group' => 'footer', 'default' => 'Jurnal Apex'],
        'footer_link_about' => ['label' => 'Tautan: Tentang Kami', 'group' => 'footer', 'default' => 'Tentang Kami'],
        'footer_link_contact' => ['label' => 'Tautan: Hubungi Kami', 'group' => 'footer', 'default' => 'Hubungi Kami'],
        'footer_faq_label' => ['label' => 'Tautan: FAQ & Bantuan', 'group' => 'footer', 'default' => 'FAQ & Bantuan'],
        'footer_copyright_text' => ['label' => 'Teks hak cipta', 'group' => 'footer', 'default' => 'Semua hak dilindungi.'],
        'footer_credit_text' => ['label' => 'Teks kredit bawah', 'group' => 'footer', 'default' => 'Dibuat dengan semangat menjelajah di Yogyakarta', 'wide' => true],

        // ------------------------------------------------------------ CONTACT
        'whatsapp_number' => ['label' => 'Nomor WhatsApp', 'group' => 'contact', 'default' => '6281234567890', 'required' => true, 'hint' => 'Gunakan format 62… tanpa spasi.'],
        'whatsapp_display' => ['label' => 'Tampilan nomor WhatsApp', 'group' => 'contact', 'default' => '+62 812-3456-7890'],
        'whatsapp_message' => ['label' => 'Pesan default WhatsApp', 'group' => 'contact', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Halo Apex Event Organizer! Saya ingin berkonsultasi tentang petualangan outdoor.'],
        'phone' => ['label' => 'Nomor telepon', 'group' => 'contact', 'default' => '+62 812-3456-7890'],
        'email' => ['label' => 'Email', 'group' => 'contact', 'type' => 'email', 'default' => 'halo@apexeventorganizer.id'],
        'operational_hours' => ['label' => 'Jam operasional', 'group' => 'contact', 'default' => 'Senin–Sabtu · 08.00–18.00 WIB'],
        'maps_url' => ['label' => 'URL Google Maps', 'group' => 'contact', 'type' => 'url', 'wide' => true, 'default' => 'https://maps.google.com/?q=Kaliurang+Yogyakarta'],
        'address' => ['label' => 'Alamat kantor', 'group' => 'contact', 'type' => 'textarea', 'rows' => 2, 'wide' => true, 'default' => 'Jl. Kaliurang KM 9, Sleman, D.I. Yogyakarta 55581'],

        // ------------------------------------------------------------ SOCIAL
        'instagram' => ['label' => 'Instagram URL', 'group' => 'social', 'type' => 'url', 'default' => 'https://instagram.com/apexeventorganizer'],
        'facebook' => ['label' => 'Facebook URL', 'group' => 'social', 'type' => 'url', 'default' => 'https://facebook.com/apexeventorganizer'],
        'youtube' => ['label' => 'YouTube URL', 'group' => 'social', 'type' => 'url', 'default' => 'https://youtube.com/@apexeventorganizer'],
        'tiktok' => ['label' => 'TikTok URL', 'group' => 'social', 'type' => 'url', 'default' => 'https://tiktok.com/@apexeventorganizer'],

        // ------------------------------------------------------------ SEO
        'meta_title' => ['label' => 'Meta title default', 'group' => 'seo', 'wide' => true, 'default' => 'Apex Event Organizer — Outdoor Event & Adventure Indonesia'],
        'meta_description' => ['label' => 'Meta description default', 'group' => 'seo', 'type' => 'textarea', 'rows' => 3, 'wide' => true, 'default' => 'Open trip hiking, camping, rafting, dan team building di Indonesia bersama Apex Event Organizer. Aman, terencana, dan penuh cerita.'],
        'meta_keywords' => ['label' => 'Meta keywords', 'group' => 'seo', 'type' => 'textarea', 'rows' => 2, 'wide' => true, 'default' => 'event organizer outdoor, open trip hiking, camping, rafting, pendakian, team building, Apex Event Organizer'],
    ];

    /**
     * Uploadable website images.
     * Key is the setting key; field is the file input name.
     *
     * @var array<string, array<string, mixed>>
     */
    public array $settingUploads = [
        'logo' => [
            'field'   => 'logo_image',
            'group'   => 'general',
            'folder'  => 'settings',
            'remove'  => 'remove_logo',
            'label'   => 'Logo website',
            'help'    => 'Hanya mengganti ikon logo bulat di samping nama brand. Gunakan gambar persegi (PNG/JPG/WEBP), maksimal 4 MB.',
            'default' => '',
            'preview' => 'object-contain bg-white p-3',
        ],
        'favicon' => [
            'field'      => 'favicon_image',
            'group'      => 'general',
            'folder'     => 'settings',
            'remove'     => 'remove_favicon',
            'label'      => 'Favicon website',
            'help'       => 'Gunakan gambar persegi (PNG/JPG/WEBP disarankan 64×64 px, ICO juga didukung), maksimal 4 MB. Kosongkan untuk memakai favicon bawaan.',
            'default'    => '',
            'allow_icon' => true,
            'preview'    => 'object-contain bg-white p-3',
        ],
        'hero_video' => [
            'field'   => 'hero_video_file',
            'group'   => 'hero',
            'folder'  => 'videos',
            'remove'  => 'remove_hero_video',
            'label'   => 'Video background hero',
            'help'    => 'Format MP4 atau WebM, maksimal 40 MB. Video diputar otomatis tanpa suara (muted). Jika dihapus, hero memakai poster/gambar cadangan.',
            'default' => 'uploads/videos/hero.mp4',
            'kind'    => 'video',
        ],
        'hero_image' => [
            'field'   => 'hero_image',
            'group'   => 'hero',
            'folder'  => 'settings',
            'remove'  => 'remove_hero_image',
            'label'   => 'Poster / gambar cadangan hero',
            'help'    => 'Ditampilkan saat video dimuat, tidak didukung browser, atau video dihapus. Maksimal 4 MB.',
            'default' => 'uploads/settings/hero.jpg',
        ],
        'about_image_1' => [
            'field'   => 'about_image_1',
            'group'   => 'about',
            'folder'  => 'settings',
            'remove'  => 'remove_about_1',
            'label'   => 'Foto tentang 1',
            'help'    => 'Foto utama pada kolase about, rasio potret. Maksimal 4 MB.',
            'default' => 'uploads/settings/about-1.jpg',
        ],
        'about_image_2' => [
            'field'   => 'about_image_2',
            'group'   => 'about',
            'folder'  => 'settings',
            'remove'  => 'remove_about_2',
            'label'   => 'Foto tentang 2',
            'help'    => 'Foto pendamping pada kolase about. Maksimal 4 MB.',
            'default' => 'uploads/settings/about-2.jpg',
        ],
    ];
}
