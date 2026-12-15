<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <div class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.15em] text-stone-400">
            <?= icon('layout-dashboard', 'h-3.5 w-3.5 text-ember-500') ?>
            Ringkasan hari ini
        </div>
        <h1 class="mt-2 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950 sm:text-[2rem]">Halo, <?= esc(explode(' ', $admin['name'] ?? 'Admin')[0]) ?>.</h1>
        <p class="mt-1 text-[12px] text-stone-500">Ini yang sedang terjadi di website Apex.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="<?= site_url('admin/events/new') ?>" class="admin-btn admin-btn-primary">
            <?= icon('plus', 'h-3.5 w-3.5', 2.2) ?> Event baru
        </a>
        <a href="<?= site_url('admin/articles/new') ?>" class="admin-btn admin-btn-muted">
            <?= icon('newspaper', 'h-3.5 w-3.5') ?> Artikel baru
        </a>
    </div>
</div>

<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    <?php
    $cards = [
        [
            'label' => 'Event dipublikasikan',
            'value' => $publishedEvents,
            'note' => $draftEvents . ' event masih draft',
            'icon' => 'calendar-days',
            'tone' => 'bg-forest-100 text-forest-800',
            'url' => site_url('admin/events'),
        ],
        [
            'label' => 'Total artikel',
            'value' => $totalArticles,
            'note' => $publishedArticles . ' sudah terbit',
            'icon' => 'newspaper',
            'tone' => 'bg-sand-200 text-stone-700',
            'url' => site_url('admin/articles'),
        ],
        [
            'label' => 'Pesan belum dibaca',
            'value' => $unreadTotal,
            'note' => $totalMessages . ' pesan keseluruhan',
            'icon' => 'message-circle',
            'tone' => 'bg-ember-100 text-ember-700',
            'url' => site_url('admin/messages'),
        ],
        [
            'label' => 'Halaman website',
            'value' => $totalPages,
            'note' => 'Termasuk halaman legal',
            'icon' => 'file-text',
            'tone' => 'bg-stone-200 text-stone-700',
            'url' => site_url('admin/pages'),
        ],
    ];
    ?>
    <?php foreach ($cards as $card) : ?>
        <a href="<?= $card['url'] ?>" class="admin-card group p-5 transition duration-300 hover:-translate-y-0.5 hover:border-forest-200 hover:shadow-[0_20px_35px_-30px_rgba(8,31,22,.4)]">
            <div class="flex items-start justify-between">
                <span class="grid h-10 w-10 place-items-center rounded-xl <?= $card['tone'] ?>"><?= icon($card['icon'], 'h-4.5 w-4.5') ?></span>
                <span class="text-stone-300 transition group-hover:text-forest-500"><?= icon('arrow-up-right', 'h-4 w-4') ?></span>
            </div>
            <p class="mt-5 font-display text-3xl font-semibold tracking-[-0.03em] text-forest-950"><?= number_format((int) $card['value'], 0, ',', '.') ?></p>
            <p class="mt-1 text-[11px] font-extrabold text-stone-600"><?= esc($card['label']) ?></p>
            <p class="mt-1 text-[10px] font-semibold text-stone-400"><?= esc($card['note']) ?></p>
        </a>
    <?php endforeach; ?>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-[1.45fr_.8fr]">
    <div class="space-y-5">
        <div class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
                <div>
                    <h2 class="text-sm font-extrabold text-forest-950">Event terbaru</h2>
                    <p class="mt-0.5 text-[10px] text-stone-400">Event yang baru ditambahkan atau diperbarui.</p>
                </div>
                <a href="<?= site_url('admin/events') ?>" class="text-[10px] font-extrabold text-forest-700 hover:text-ember-600">Kelola semua →</a>
            </div>
            <?php if ($recentEvents) : ?>
                <div class="divide-y divide-stone-100">
                    <?php foreach ($recentEvents as $event) : ?>
                        <div class="flex items-center gap-3.5 px-5 py-3.5 transition hover:bg-sand-50/50">
                            <img src="<?= esc(media_url($event['image'] ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="" class="h-11 w-11 shrink-0 rounded-lg object-cover">
                            <div class="min-w-0 flex-1">
                                <a href="<?= site_url('admin/events/' . $event['id'] . '/edit') ?>" class="block truncate text-[12px] font-extrabold text-forest-950 transition hover:text-forest-600"><?= esc($event['title']) ?></a>
                                <div class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[9px] font-semibold text-stone-400">
                                    <span class="inline-flex items-center gap-1"><?= icon('calendar', 'h-3 w-3') ?> <?= tanggal_id($event['start_date']) ?></span>
                                    <span class="inline-flex items-center gap-1"><?= icon('map-pin', 'h-3 w-3') ?> <?= esc($event['location']) ?></span>
                                </div>
                            </div>
                            <span class="hidden rounded-full px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-[0.08em] sm:block <?= event_status_badge($event['status']) ?>">
                                <?= $event['status'] === 'published' ? 'Live' : 'Draft' ?>
                            </span>
                            <a href="<?= site_url('admin/events/' . $event['id'] . '/edit') ?>" class="grid h-8 w-8 shrink-0 place-items-center rounded-lg border border-stone-200 text-stone-400 transition hover:border-forest-300 hover:text-forest-800" aria-label="Edit event">
                                <?= icon('edit', 'h-3.5 w-3.5') ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="px-5 py-12 text-center">
                    <p class="text-sm font-bold text-stone-500">Belum ada event.</p>
                    <a href="<?= site_url('admin/events/new') ?>" class="admin-btn admin-btn-primary mt-4">Buat event pertama</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
                <div>
                    <h2 class="text-sm font-extrabold text-forest-950">Pesan terbaru</h2>
                    <p class="mt-0.5 text-[10px] text-stone-400">Pesan dari formulir kontak website.</p>
                </div>
                <a href="<?= site_url('admin/messages') ?>" class="text-[10px] font-extrabold text-forest-700 hover:text-ember-600">Kotak masuk →</a>
            </div>
            <?php if ($recentMessages) : ?>
                <div class="divide-y divide-stone-100">
                    <?php foreach ($recentMessages as $message) : ?>
                        <a href="<?= site_url('admin/messages/' . $message['id']) ?>" class="flex items-start gap-3.5 px-5 py-4 transition hover:bg-sand-50/50">
                            <?php if (! $message['is_read']) : ?>
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-ember-500" title="Belum dibaca"></span>
                            <?php else : ?>
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-stone-200"></span>
                            <?php endif; ?>
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-forest-100 text-[9px] font-extrabold text-forest-800"><?= esc(strtoupper(substr($message['name'], 0, 2))) ?></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="truncate text-[11px] font-extrabold text-forest-950"><?= esc($message['name']) ?></p>
                                    <span class="shrink-0 text-[8px] font-semibold text-stone-400"><?= tanggal_id($message['created_at']) ?></span>
                                </div>
                                <p class="mt-0.5 truncate text-[10px] font-semibold text-stone-500"><?= esc($message['subject']) ?></p>
                                <p class="mt-1 line-clamp-1 text-[10px] text-stone-400"><?= esc(excerpt($message['message'], 100)) ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="px-5 py-12 text-center">
                    <p class="text-sm font-bold text-stone-500">Belum ada pesan masuk.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="space-y-5">
        <div class="admin-card p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-extrabold text-forest-950">Akses cepat</h2>
                <?= icon('sparkles', 'h-4 w-4 text-ember-500') ?>
            </div>
            <div class="mt-4 grid grid-cols-2 gap-2">
                <a href="<?= site_url('admin/events/new') ?>" class="flex flex-col items-center justify-center gap-2 rounded-xl border border-stone-200 bg-sand-50/60 px-3 py-4 text-center transition hover:border-forest-300 hover:bg-forest-50">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-forest-900 text-white"><?= icon('plus', 'h-4 w-4') ?></span>
                    <span class="text-[10px] font-extrabold text-stone-600">Event</span>
                </a>
                <a href="<?= site_url('admin/articles/new') ?>" class="flex flex-col items-center justify-center gap-2 rounded-xl border border-stone-200 bg-sand-50/60 px-3 py-4 text-center transition hover:border-forest-300 hover:bg-forest-50">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-ember-600 text-white"><?= icon('edit', 'h-4 w-4') ?></span>
                    <span class="text-[10px] font-extrabold text-stone-600">Artikel</span>
                </a>
                <a href="<?= site_url('admin/portfolios') ?>" class="flex flex-col items-center justify-center gap-2 rounded-xl border border-stone-200 bg-sand-50/60 px-3 py-4 text-center transition hover:border-forest-300 hover:bg-forest-50">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-forest-600 text-white"><?= icon('briefcase', 'h-4 w-4') ?></span>
                    <span class="text-[10px] font-extrabold text-stone-600">Portofolio</span>
                </a>
                <a href="<?= site_url('admin/messages') ?>" class="flex flex-col items-center justify-center gap-2 rounded-xl border border-stone-200 bg-sand-50/60 px-3 py-4 text-center transition hover:border-forest-300 hover:bg-forest-50">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-[#0f7a40] text-white"><?= icon('message-circle', 'h-4 w-4') ?></span>
                    <span class="text-[10px] font-extrabold text-stone-600">Pesan</span>
                </a>
                <a href="<?= site_url('admin/pages') ?>" class="flex flex-col items-center justify-center gap-2 rounded-xl border border-stone-200 bg-sand-50/60 px-3 py-4 text-center transition hover:border-forest-300 hover:bg-forest-50">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-stone-700 text-white"><?= icon('file-text', 'h-4 w-4') ?></span>
                    <span class="text-[10px] font-extrabold text-stone-600">Halaman</span>
                </a>
                <a href="<?= site_url('admin/settings') ?>" class="flex flex-col items-center justify-center gap-2 rounded-xl border border-stone-200 bg-sand-50/60 px-3 py-4 text-center transition hover:border-forest-300 hover:bg-forest-50">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-forest-500 text-white"><?= icon('settings', 'h-4 w-4') ?></span>
                    <span class="text-[10px] font-extrabold text-stone-600">Pengaturan</span>
                </a>
            </div>
        </div>

        <div class="admin-card overflow-hidden">
            <div class="flex items-center justify-between px-5 pb-3 pt-5">
                <h2 class="text-sm font-extrabold text-forest-950">Jadwal terdekat</h2>
                <a href="<?= site_url('admin/events') ?>" class="text-[9px] font-extrabold text-forest-700 hover:text-ember-600">Semua</a>
            </div>
            <?php if ($upcomingEvents) : ?>
                <div class="divide-y divide-stone-100">
                    <?php foreach ($upcomingEvents as $event) : ?>
                        <a href="<?= site_url('admin/events/' . $event['id'] . '/edit') ?>" class="flex items-center gap-3 px-5 py-3 transition hover:bg-sand-50/50">
                            <div class="grid h-11 w-11 shrink-0 place-items-center rounded-lg bg-forest-50 text-center">
                                <span class="block font-display text-base font-bold leading-none text-forest-900"><?= date('d', strtotime($event['start_date'])) ?></span>
                                <span class="mt-0.5 block text-[7px] font-extrabold uppercase tracking-wider text-stone-400"><?= date('M', strtotime($event['start_date'])) ?></span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-[11px] font-extrabold text-forest-950"><?= esc($event['title']) ?></p>
                                <p class="mt-0.5 truncate text-[9px] font-semibold text-stone-400"><?= esc($event['location']) ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <p class="px-5 pb-5 text-[11px] text-stone-400">Belum ada jadwal mendatang.</p>
            <?php endif; ?>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-forest-950 p-5 text-white">
            <div class="pointer-events-none absolute inset-0 topo-pattern opacity-60"></div>
            <div class="relative">
                <div class="flex items-center gap-2">
                    <span class="flex h-1.5 w-1.5 rounded-full bg-emerald-400"><span class="h-1.5 w-1.5 animate-ping rounded-full bg-emerald-400"></span></span>
                    <span class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-white/45">Website aktif</span>
                </div>
                <h2 class="mt-3 font-display text-xl font-medium leading-tight">Pastikan cerita di depan selalu segar.</h2>
                <p class="mt-2 text-[10px] leading-5 text-white/45">Periksa informasi kontak, hero, dan event terbaru dari dashboard.</p>
                <div class="mt-4 flex gap-2">
                    <a href="<?= site_url('/') ?>" target="_blank" rel="noopener noreferrer" class="admin-btn flex-1 bg-white text-forest-950 hover:bg-sand-100">
                        <?= icon('external-link', 'h-3.5 w-3.5') ?> Lihat situs
                    </a>
                    <a href="<?= site_url('admin/settings') ?>" class="admin-btn border border-white/20 text-white hover:bg-white/10"><?= icon('settings', 'h-3.5 w-3.5') ?></a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="mt-6 flex flex-col justify-between gap-2 border-t border-stone-200 py-5 text-[9px] font-semibold text-stone-400 sm:flex-row">
    <p>Apex Event Organizer · Content Management System</p>
    <p><?= $totalUsers ?> akun administrator · Versi 1.0</p>
</div>
<?= $this->endSection() ?>
