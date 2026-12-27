<!DOCTYPE html>
<html lang="id" class="h-full bg-[#f3f1eb]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#081f16">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title ?? 'Admin — Apex Event Organizer') ?></title>
    <link rel="icon" href="<?= esc(favicon_url(), 'attr') ?>" type="<?= esc(favicon_mime(), 'attr') ?>">
    <link rel="preload" href="<?= base_url('assets/fonts/fraunces-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= base_url('assets/fonts/manrope-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/app.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/quill/quill.snow.css') ?>?v=<?= filemtime(FCPATH . 'assets/vendor/quill/quill.snow.css') ?>">
    <?= $this->renderSection('head') ?>
</head>
<body class="min-h-full bg-[#f3f1eb] font-sans text-stone-800 antialiased">
    <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-forest-950/55 backdrop-blur-sm lg:hidden"></div>

    <?= $this->include('admin/partials/sidebar') ?>

    <div class="min-h-screen lg:pl-[264px]">
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-stone-200/80 bg-[#f8f6f0]/90 px-4 backdrop-blur-xl sm:px-6 lg:px-8">
            <div class="flex items-center gap-3">
                <button type="button" data-sidebar-toggle class="grid h-9 w-9 place-items-center rounded-lg border border-stone-300 bg-white text-stone-600 transition hover:text-forest-900 lg:hidden" aria-label="Buka menu admin">
                    <?= icon('menu', 'h-4.5 w-4.5') ?>
                </button>
                <div class="hidden sm:block">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-stone-400">Apex Control Room</p>
                    <p class="mt-0.5 text-[11px] font-bold text-stone-600"><?= tanggal_id(date('Y-m-d'), true) ?></p>
                </div>
                <a href="<?= site_url('/') ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-stone-300 bg-white px-3 py-2 text-[10px] font-extrabold text-stone-500 transition hover:border-forest-300 hover:text-forest-800 sm:hidden">
                    <?= icon('globe', 'h-3.5 w-3.5') ?> Website
                </a>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="<?= site_url('/') ?>" target="_blank" rel="noopener noreferrer" class="hidden items-center gap-2 rounded-lg border border-stone-300 bg-white px-3 py-2 text-[10px] font-extrabold text-stone-500 transition hover:border-forest-300 hover:text-forest-800 sm:inline-flex">
                    <?= icon('external-link', 'h-3.5 w-3.5') ?>
                    Lihat website
                </a>
                <a href="<?= site_url('admin/messages') ?>" class="relative grid h-9 w-9 place-items-center rounded-lg border border-stone-300 bg-white text-stone-500 transition hover:text-forest-900" aria-label="Pesan masuk">
                    <?= icon('message-circle', 'h-4 w-4') ?>
                    <?php if ($unreadMessages > 0) : ?>
                        <span class="absolute -right-1 -top-1 grid h-4 min-w-4 place-items-center rounded-full bg-ember-600 px-1 text-[8px] font-extrabold text-white"><?= $unreadMessages > 9 ? '9+' : $unreadMessages ?></span>
                    <?php endif; ?>
                </a>
                <span class="hidden h-6 w-px bg-stone-200 sm:block"></span>
                <a href="<?= site_url('admin/profile') ?>" class="flex items-center gap-2.5">
                    <?php if (! empty($admin['avatar'])) : ?>
                        <img src="<?= esc(media_url($admin['avatar']), 'attr') ?>" alt="<?= esc($admin['name']) ?>" class="h-9 w-9 rounded-full object-cover">
                    <?php else : ?>
                        <span class="grid h-9 w-9 place-items-center rounded-full bg-forest-900 text-[10px] font-extrabold text-white"><?= esc(strtoupper(substr($admin['name'] ?? 'A', 0, 2))) ?></span>
                    <?php endif; ?>
                    <span class="hidden text-left md:block">
                        <span class="block max-w-[120px] truncate text-[11px] font-extrabold text-forest-950"><?= esc($admin['name'] ?? 'Admin') ?></span>
                        <span class="block text-[9px] font-semibold capitalize text-stone-400"><?= esc($admin['role'] ?? 'admin') ?></span>
                    </span>
                </a>
            </div>
        </header>

        <main id="main-content" class="mx-auto w-full max-w-[1500px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <?= $this->include('admin/partials/flash') ?>
            <?= $this->renderSection('content') ?>
        </main>
    </div>

    <script src="<?= base_url('assets/vendor/quill/quill.js') ?>?v=<?= filemtime(FCPATH . 'assets/vendor/quill/quill.js') ?>"></script>
    <script src="<?= base_url('assets/js/app.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/app.js') ?>" defer></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
