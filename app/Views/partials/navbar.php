<?php
$logo      = cms_setting('logo');
$shortName = cms_setting('site_short_name') ?: 'Apex';
$logoSub   = cms_setting('logo_subtext');
$headerCta = cms_setting('header_cta_label');
$navItems  = [
    ['label' => 'Beranda', 'url' => site_url('/'), 'match' => url_is('/')],
    ['label' => 'Event', 'url' => site_url('event'), 'match' => url_is('event*')],
    ['label' => 'Portofolio', 'url' => site_url('portofolio'), 'match' => url_is('portofolio*')],
    ['label' => 'Jurnal', 'url' => site_url('artikel'), 'match' => url_is('artikel*')],
    ['label' => 'Tentang', 'url' => site_url('tentang'), 'match' => url_is('tentang*') || url_is('halaman*')],
    ['label' => 'Kontak', 'url' => site_url('kontak'), 'match' => url_is('kontak*')],
];
?>
<header id="site-header" data-site-header class="sticky top-0 z-40 border-b border-transparent bg-sand-50/90 backdrop-blur-xl transition-all duration-300">
    <div class="container-x flex h-[76px] items-center justify-between gap-6">
        <a href="<?= site_url('/') ?>" class="group flex shrink-0 items-center gap-3" aria-label="<?= esc(site_setting('site_name', 'Apex Event Organizer')) ?> — Beranda">
            <span class="relative block shrink-0 transition-transform duration-500 group-hover:-rotate-6">
                <span class="grid h-11 w-11 overflow-hidden rounded-full <?= $logo !== '' ? 'bg-white ring-1 ring-forest-900/10' : 'bg-forest-900 text-sand-50' ?> shadow-[0_8px_20px_-10px_rgba(18,52,39,.6)]">
                    <?php if ($logo !== '') : ?>
                        <img src="<?= esc(media_url($logo), 'attr') ?>" alt="Logo <?= esc(site_setting('site_name', 'Apex Event Organizer'), 'attr') ?>" class="h-full w-full object-cover">
                    <?php else : ?>
                        <span class="grid h-full w-full place-items-center">
                            <svg viewBox="0 0 40 40" class="h-6 w-6" fill="none" aria-hidden="true">
                                <path d="M4 31 17.5 7 24 19l3.8-6L36 31H4Z" fill="currentColor"/>
                                <path d="m17.5 7 5 9-5-3-3.6 4.4L11 12l6.5-5Z" fill="#e65e2e"/>
                            </svg>
                        </span>
                    <?php endif; ?>
                </span>
                <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full border-2 border-sand-50 bg-ember-500"></span>
            </span>
            <span class="flex flex-col leading-none">
                <span class="font-display text-[25px] font-bold tracking-[-0.045em] text-forest-950"><?= esc($shortName) ?><span class="text-ember-500">.</span></span>
                <?php if ($logoSub !== '') : ?>
                    <span class="mt-1 text-[7.5px] font-extrabold uppercase tracking-[0.28em] text-stone-600"><?= esc($logoSub) ?></span>
                <?php endif; ?>
            </span>
        </a>

        <nav class="hidden items-center gap-5 min-[960px]:flex xl:gap-7" aria-label="Navigasi utama">
            <?php foreach ($navItems as $item) : ?>
                <a href="<?= $item['url'] ?>" class="nav-link <?= $item['match'] ? 'is-active' : '' ?>"><?= esc($item['label']) ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="flex items-center gap-2.5">
            <?php if ($headerCta !== '') : ?>
                <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm hidden sm:inline-flex">
                    <?= icon('whatsapp', 'h-4 w-4') ?>
                    <span><?= esc($headerCta) ?></span>
                </a>
            <?php endif; ?>
            <button type="button" id="mobile-menu-button" class="grid h-11 w-11 place-items-center rounded-full border border-stone-300 text-forest-950 transition hover:border-forest-900 hover:bg-white min-[960px]:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="mobile-menu">
                <span class="menu-open-icon"><?= icon('menu', 'h-5 w-5') ?></span>
                <span class="menu-close-icon hidden"><?= icon('x', 'h-5 w-5') ?></span>
            </button>
        </div>
    </div>

    <div id="mobile-menu" class="hidden border-t border-stone-200 bg-sand-50 min-[960px]:hidden">
        <nav class="container-x flex flex-col py-4" aria-label="Navigasi mobile">
            <?php foreach ($navItems as $item) : ?>
                <a href="<?= $item['url'] ?>" class="flex items-center justify-between border-b border-stone-200/70 py-3.5 text-sm font-bold <?= $item['match'] ? 'text-forest-800' : 'text-stone-600' ?>">
                    <?= esc($item['label']) ?>
                    <?= icon('arrow-up-right', 'h-4 w-4 text-stone-400') ?>
                </a>
            <?php endforeach; ?>
            <div class="flex flex-col gap-2.5 pt-5 sm:flex-row">
                <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp flex-1">
                    <?= icon('whatsapp', 'h-4 w-4') ?>
                    WhatsApp
                </a>
                <a href="<?= site_url('event') ?>" class="btn btn-primary flex-1">Lihat Event</a>
            </div>
        </nav>
    </div>
</header>
