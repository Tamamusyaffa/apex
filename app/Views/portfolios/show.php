<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$portfolioUrl = site_url('portofolio/' . $portfolio['slug']);
$waMessage    = 'Halo Apex! Saya melihat portofolio "' . $portfolio['title'] . '" dan ingin konsultasi untuk acara serupa.';
?>
<section class="relative overflow-hidden bg-forest-950 text-sand-50">
    <div class="pointer-events-none absolute inset-0 topo-pattern opacity-70"></div>
    <div class="pointer-events-none absolute -right-24 top-0 h-80 w-80 rounded-full bg-forest-700/25 blur-3xl"></div>
    <div class="container-x relative pb-28 pt-10 sm:pt-14 lg:pb-36">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[11px] font-bold text-sand-200/50">
            <a href="<?= site_url('/') ?>" class="transition hover:text-white">Beranda</a>
            <?= icon('chevron-right', 'h-3 w-3 text-sand-200/25') ?>
            <a href="<?= site_url('portofolio') ?>" class="transition hover:text-white">Portofolio</a>
            <?= icon('chevron-right', 'h-3 w-3 text-sand-200/25') ?>
            <span class="max-w-[16rem] truncate text-sand-100/80 sm:max-w-none"><?= esc($portfolio['title']) ?></span>
        </nav>

        <div class="mt-8 flex flex-wrap items-center gap-2.5">
            <span class="badge border border-white/10 bg-white/[0.08] text-sand-100 backdrop-blur">
                <?= icon('briefcase', 'h-3.5 w-3.5 text-ember-400') ?>
                <?= esc($categoryLabel) ?>
            </span>
            <span class="badge bg-ember-600 text-white">
                <?= icon('check', 'h-3.5 w-3.5', 2.2) ?>
                Proyek terlaksana
            </span>
        </div>

        <h1 class="mt-5 max-w-4xl text-balance font-display text-[2.6rem] font-medium leading-[1.02] tracking-[-0.04em] text-sand-50 sm:text-5xl lg:text-[3.7rem]">
            <?= esc($portfolio['title']) ?>
        </h1>
        <p class="mt-5 max-w-2xl text-pretty text-sm leading-7 text-sand-200/65">
            <?= esc($portfolio['excerpt'] ?: excerpt($portfolio['description'], 200)) ?>
        </p>

        <div class="mt-8 flex flex-wrap items-center gap-x-7 gap-y-3 text-[11px] font-bold text-sand-200/65">
            <?php if (! empty($portfolio['client'])) : ?>
                <span class="inline-flex items-center gap-2">
                    <?= icon('user', 'h-4 w-4 text-ember-400') ?>
                    <?= esc($portfolio['client']) ?>
                </span>
            <?php endif; ?>
            <?php if (! empty($portfolio['location'])) : ?>
                <span class="hidden h-4 w-px bg-white/15 sm:block"></span>
                <span class="inline-flex items-center gap-2">
                    <?= icon('map-pin', 'h-4 w-4 text-ember-400') ?>
                    <?= esc($portfolio['location']) ?>
                </span>
            <?php endif; ?>
            <?php if (! empty($portfolio['event_date'])) : ?>
                <span class="hidden h-4 w-px bg-white/15 sm:block"></span>
                <span class="inline-flex items-center gap-2">
                    <?= icon('calendar', 'h-4 w-4 text-ember-400') ?>
                    <?= esc(tanggal_id($portfolio['event_date'])) ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="relative bg-sand-50 pb-20 sm:pb-24">
    <div class="container-x">
        <div class="-mt-20 overflow-hidden rounded-[1.75rem] border-[6px] border-sand-50 bg-forest-900 shadow-[0_35px_80px_-45px_rgba(8,31,22,.5)] sm:-mt-24 sm:rounded-[2.25rem] sm:border-8">
            <div class="relative aspect-[16/9] sm:aspect-[16/7]">
                <img src="<?= esc(media_url($portfolio['image'] ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="<?= esc($portfolio['title'], 'attr') ?>" class="h-full w-full object-cover" fetchpriority="high">
                <div class="absolute inset-0 bg-gradient-to-t from-forest-950/25 to-transparent"></div>
                <span class="badge badge-light absolute bottom-4 left-4 sm:bottom-6 sm:left-6">
                    <?= icon('briefcase', 'h-3.5 w-3.5') ?>
                    <?= esc($categoryLabel) ?>
                </span>
            </div>
        </div>

        <div class="mt-12 grid gap-10 lg:grid-cols-[minmax(0,1fr)_350px] lg:gap-14">
            <article>
                <span class="eyebrow">Studi kasus</span>
                <h2 class="mt-4 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950 sm:text-4xl">
                    Cerita di balik <span class="italic text-forest-600">proyek ini.</span>
                </h2>
                <div class="rich-content mt-6">
                    <?= $portfolio['description'] ?>
                </div>

                <div class="mt-10 flex flex-wrap items-center justify-between gap-4 rounded-[1.5rem] border border-stone-200 bg-white p-5 sm:p-6">
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-forest-100 text-forest-800"><?= icon('briefcase', 'h-4 w-4') ?></span>
                        <div>
                            <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-stone-500">Lihat proyek lainnya</p>
                            <p class="mt-0.5 text-xs font-bold text-forest-950">Masih banyak cerita dari lapangan.</p>
                        </div>
                    </div>
                    <a href="<?= site_url('portofolio') ?>" class="link-arrow text-xs">
                        Semua portofolio <?= icon('arrow-right', 'h-3.5 w-3.5') ?>
                    </a>
                </div>
            </article>

            <aside class="lg:sticky lg:top-28 lg:h-fit">
                <div class="overflow-hidden rounded-[1.75rem] border border-stone-200 bg-white shadow-[0_25px_60px_-45px_rgba(8,31,22,.5)]">
                    <div class="bg-forest-950 px-6 py-6 text-white">
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-sand-200/55">Ringkasan proyek</p>
                        <h2 class="mt-2 font-display text-2xl font-semibold leading-tight tracking-[-0.025em]"><?= esc($portfolio['title']) ?></h2>
                    </div>

                    <div class="divide-y divide-stone-100 px-6">
                        <div class="flex items-start gap-3 py-4">
                            <span class="mt-0.5 text-ember-500"><?= icon('briefcase', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-500">Kategori</p>
                                <p class="mt-1 text-xs font-bold text-forest-950"><?= esc($categoryLabel) ?></p>
                            </div>
                        </div>
                        <?php if (! empty($portfolio['client'])) : ?>
                            <div class="flex items-start gap-3 py-4">
                                <span class="mt-0.5 text-ember-500"><?= icon('user', 'h-4 w-4') ?></span>
                                <div>
                                    <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-500">Klien / komunitas</p>
                                    <p class="mt-1 text-xs font-bold text-forest-950"><?= esc($portfolio['client']) ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (! empty($portfolio['location'])) : ?>
                            <div class="flex items-start gap-3 py-4">
                                <span class="mt-0.5 text-ember-500"><?= icon('map-pin', 'h-4 w-4') ?></span>
                                <div>
                                    <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-500">Lokasi</p>
                                    <p class="mt-1 text-xs font-bold leading-5 text-forest-950"><?= esc($portfolio['location']) ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (! empty($portfolio['event_date'])) : ?>
                            <div class="flex items-start gap-3 py-4">
                                <span class="mt-0.5 text-ember-500"><?= icon('calendar', 'h-4 w-4') ?></span>
                                <div>
                                    <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-500">Tanggal kegiatan</p>
                                    <p class="mt-1 text-xs font-bold text-forest-950"><?= esc(tanggal_id($portfolio['event_date'])) ?></p>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="px-6 pb-6 pt-2">
                        <a href="<?= esc(whatsapp_url($waMessage), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp w-full">
                            <?= icon('whatsapp', 'h-4 w-4') ?>
                            Diskusikan acara serupa
                        </a>
                        <a href="<?= site_url('event') ?>" class="btn btn-outline mt-2.5 w-full">
                            <?= icon('calendar', 'h-4 w-4') ?>
                            Lihat jadwal event
                        </a>
                        <p class="mt-4 flex items-start gap-2 text-[10px] leading-4 text-stone-500">
                            <?= icon('info', 'mt-0.5 h-3.5 w-3.5 shrink-0') ?>
                            Setiap proyek dapat disesuaikan dengan jumlah peserta, lokasi, dan budget timmu.
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php if ($related) : ?>
<section class="border-t border-stone-200 bg-white section-space">
    <div class="container-x">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="eyebrow">Portofolio lainnya</span>
                <h2 class="mt-4 heading-md text-forest-950">Proyek yang juga <span class="italic text-forest-600">berkesan.</span></h2>
            </div>
            <a href="<?= site_url('portofolio') ?>" class="link-arrow shrink-0">Lihat semua portofolio <?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>
        <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($related as $relatedPortfolio) : ?>
                <?= $this->setData(['portfolio' => $relatedPortfolio])->include('partials/portfolio_card', null, false) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'CreativeWork',
    'name' => $portfolio['title'],
    'headline' => $portfolio['title'],
    'description' => $portfolio['meta_description'] ?: excerpt($portfolio['excerpt'] ?: $portfolio['description'], 250),
    'image' => media_url($portfolio['image']),
    'dateCreated' => $portfolio['event_date'] ?: null,
    'locationCreated' => $portfolio['location'] ? ['@type' => 'Place', 'name' => $portfolio['location']] : null,
    'creator' => [
        '@type' => 'Organization',
        'name' => cms_setting('site_name') ?: 'Apex Event Organizer',
        'url' => site_url('/'),
    ],
    'url' => $portfolioUrl,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
</script>
<?= $this->endSection() ?>
