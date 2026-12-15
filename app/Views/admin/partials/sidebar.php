<?php
$navGroups = [
    'Ringkasan' => [
        ['label' => 'Dashboard', 'url' => site_url('admin'), 'icon' => 'layout-dashboard', 'active' => url_is('admin') || url_is('admin/')],
    ],
    'Konten' => [
        ['label' => 'Event', 'url' => site_url('admin/events'), 'icon' => 'calendar-days', 'active' => url_is('admin/events*')],
        ['label' => 'Portofolio', 'url' => site_url('admin/portfolios'), 'icon' => 'briefcase', 'active' => url_is('admin/portfolios*')],
        ['label' => 'Artikel', 'url' => site_url('admin/articles'), 'icon' => 'newspaper', 'active' => url_is('admin/articles*')],
        ['label' => 'Halaman & CMS', 'url' => site_url('admin/pages'), 'icon' => 'file-text', 'active' => url_is('admin/pages*')],
    ],
    'Interaksi' => [
        ['label' => 'Pesan masuk', 'url' => site_url('admin/messages'), 'icon' => 'message-circle', 'active' => url_is('admin/messages*'), 'badge' => $unreadMessages ?? 0],
    ],
    'Website' => [
        ['label' => 'Pengaturan', 'url' => site_url('admin/settings'), 'icon' => 'settings', 'active' => url_is('admin/settings*')],
        ['label' => 'Profil saya', 'url' => site_url('admin/profile'), 'icon' => 'user', 'active' => url_is('admin/profile*')],
    ],
];
?>
<aside data-admin-sidebar class="fixed inset-y-0 left-0 z-50 flex w-[264px] -translate-x-full flex-col overflow-hidden bg-forest-950 text-white transition-transform duration-300 lg:translate-x-0">
    <div class="pointer-events-none absolute inset-0 topo-pattern opacity-60"></div>
    <div class="pointer-events-none absolute -right-20 top-24 h-56 w-56 rounded-full bg-forest-700/20 blur-3xl"></div>

    <div class="relative flex h-16 shrink-0 items-center border-b border-white/10 px-5">
        <a href="<?= site_url('admin') ?>" class="flex items-center gap-3">
            <span class="relative shrink-0">
                <span class="grid h-9 w-9 overflow-hidden rounded-full <?= cms_setting('logo') !== '' ? 'bg-white ring-1 ring-white/20' : 'bg-sand-50 text-forest-950' ?>">
                    <?php if (cms_setting('logo') !== '') : ?>
                        <img src="<?= esc(media_url(cms_setting('logo')), 'attr') ?>" alt="Logo <?= esc(cms_setting('site_name') ?: 'Apex Event Organizer', 'attr') ?>" class="h-full w-full object-cover">
                    <?php else : ?>
                        <span class="grid h-full w-full place-items-center">
                            <svg viewBox="0 0 40 40" class="h-5 w-5" fill="none" aria-hidden="true">
                                <path d="M4 31 17.5 7 24 19l3.8-6L36 31H4Z" fill="currentColor"/>
                                <path d="m17.5 7 5 9-5-3-3.6 4.4L11 12l6.5-5Z" fill="#e65e2e"/>
                            </svg>
                        </span>
                    <?php endif; ?>
                </span>
                <span class="absolute -right-0.5 -top-0.5 h-2 w-2 rounded-full border-2 border-forest-950 bg-ember-500"></span>
            </span>
            <span class="flex flex-col leading-none">
                <span class="font-display text-xl font-bold tracking-[-0.04em]"><?= esc(cms_setting('site_short_name') ?: 'Apex') ?><span class="text-ember-400">.</span></span>
                <span class="mt-1 text-[6.5px] font-extrabold uppercase tracking-[0.25em] text-white/35">Control Room</span>
            </span>
        </a>
        <button type="button" data-sidebar-close class="ml-auto grid h-8 w-8 place-items-center rounded-lg text-white/40 transition hover:bg-white/10 hover:text-white lg:hidden" aria-label="Tutup menu">
            <?= icon('x', 'h-4 w-4') ?>
        </button>
    </div>

    <div class="relative flex-1 overflow-y-auto px-3.5 py-5">
        <a href="<?= site_url('admin/events/new') ?>" class="admin-btn mb-6 w-full bg-ember-600 text-white hover:bg-ember-700">
            <?= icon('plus', 'h-3.5 w-3.5', 2.2) ?>
            Buat event baru
        </a>

        <?php foreach ($navGroups as $groupLabel => $items) : ?>
            <div class="mb-5">
                <p class="mb-2 px-3 text-[8px] font-extrabold uppercase tracking-[0.22em] text-white/25"><?= esc($groupLabel) ?></p>
                <nav class="space-y-0.5">
                    <?php foreach ($items as $item) : ?>
                        <a href="<?= $item['url'] ?>" class="admin-nav-link <?= $item['active'] ? 'is-active' : '' ?>">
                            <?= icon($item['icon'], 'h-4 w-4 shrink-0') ?>
                            <span class="flex-1"><?= esc($item['label']) ?></span>
                            <?php if (! empty($item['badge'])) : ?>
                                <span class="grid h-[18px] min-w-[18px] place-items-center rounded-full bg-ember-600 px-1 text-[8px] font-extrabold text-white"><?= $item['badge'] > 9 ? '9+' : $item['badge'] ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="relative shrink-0 border-t border-white/10 p-3.5">
        <div class="rounded-xl border border-white/10 bg-white/[0.04] p-3">
            <div class="flex items-center gap-2.5">
                <?php if (! empty($admin['avatar'])) : ?>
                    <img src="<?= esc(media_url($admin['avatar']), 'attr') ?>" alt="<?= esc($admin['name']) ?>" class="h-8 w-8 rounded-full object-cover">
                <?php else : ?>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white/10 text-[9px] font-extrabold text-white"><?= esc(strtoupper(substr($admin['name'] ?? 'A', 0, 2))) ?></span>
                <?php endif; ?>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[10px] font-extrabold text-white"><?= esc($admin['name'] ?? 'Admin') ?></p>
                    <p class="truncate text-[8px] font-semibold text-white/35"><?= esc($admin['email'] ?? '') ?></p>
                </div>
                <form action="<?= site_url('admin/logout') ?>" method="post" data-confirm="Keluar dari dashboard admin?">
                    <?= csrf_field() ?>
                    <button type="submit" class="grid h-7 w-7 place-items-center rounded-md text-white/35 transition hover:bg-white/10 hover:text-white" aria-label="Keluar">
                        <?= icon('log-out', 'h-3.5 w-3.5') ?>
                    </button>
                </form>
            </div>
        </div>
        <a href="<?= site_url('/') ?>" target="_blank" rel="noopener noreferrer" class="mt-2 flex items-center justify-center gap-1.5 py-2 text-[9px] font-bold text-white/30 transition hover:text-white/70">
            <?= icon('external-link', 'h-3 w-3') ?>
            Kunjungi website publik
        </a>
    </div>
</aside>
