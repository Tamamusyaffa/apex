<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123427">
    <title><?= esc($title ?? site_setting('meta_title', 'Apex Event Organizer')) ?></title>
    <meta name="description" content="<?= esc($metaDescription ?? site_setting('meta_description')) ?>">
    <?php if (! empty($metaKeywords)) : ?>
        <meta name="keywords" content="<?= esc($metaKeywords) ?>">
    <?php endif; ?>
    <meta name="robots" content="<?= esc($robots ?? 'index, follow') ?>">
    <link rel="canonical" href="<?= esc($canonical ?? current_url()) ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= esc(site_setting('site_name', 'Apex Event Organizer')) ?>">
    <meta property="og:title" content="<?= esc($title ?? site_setting('meta_title')) ?>">
    <meta property="og:description" content="<?= esc($metaDescription ?? site_setting('meta_description')) ?>">
    <meta property="og:url" content="<?= esc($canonical ?? current_url()) ?>">
    <meta property="og:image" content="<?= esc(media_url($ogImage ?? site_setting('hero_image'))) ?>">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="<?= esc(favicon_url(), 'attr') ?>" type="<?= esc(favicon_mime(), 'attr') ?>">
    <link rel="apple-touch-icon" href="<?= esc(favicon_url(), 'attr') ?>">

    <link rel="preload" href="<?= base_url('assets/fonts/fraunces-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= base_url('assets/fonts/manrope-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/app.css') ?>">
    <script>document.documentElement.classList.add('js');</script>

    <?= $this->renderSection('head') ?>
</head>
<body class="<?= esc($bodyClass ?? '') ?> overflow-x-hidden">
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>
    <?= $this->include('partials/announcement') ?>
    <?= $this->include('partials/navbar') ?>

    <main id="main-content">
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('partials/footer') ?>
    <?= $this->include('partials/whatsapp-float') ?>
    <script src="<?= base_url('assets/js/app.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/app.js') ?>" defer></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
