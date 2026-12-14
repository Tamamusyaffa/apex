<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$isPast = strtotime($event['start_date']) < strtotime(date('Y-m-d'));
$eventUrl = site_url('event/' . $event['slug']);
$shareText = rawurlencode('Cek event ini: ' . $event['title'] . ' — ' . $eventUrl);
?>
<section class="relative overflow-hidden bg-forest-950 text-sand-50">
    <div class="pointer-events-none absolute inset-0 topo-pattern opacity-70"></div>
    <div class="pointer-events-none absolute -right-24 top-0 h-80 w-80 rounded-full bg-forest-700/25 blur-3xl"></div>
    <div class="container-x relative pb-28 pt-10 sm:pt-14 lg:pb-36">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[11px] font-bold text-sand-200/50">
            <a href="<?= site_url('/') ?>" class="transition hover:text-white">Beranda</a>
            <?= icon('chevron-right', 'h-3 w-3 text-sand-200/25') ?>
            <a href="<?= site_url('event') ?>" class="transition hover:text-white">Event</a>
            <?= icon('chevron-right', 'h-3 w-3 text-sand-200/25') ?>
            <span class="max-w-[16rem] truncate text-sand-100/80 sm:max-w-none"><?= esc($event['title']) ?></span>
        </nav>

        <div class="mt-8 flex flex-wrap items-center gap-2.5">
            <span class="badge border border-white/10 bg-white/[0.08] text-sand-100 backdrop-blur">
                <?= icon(event_category_icon($event['category']), 'h-3.5 w-3.5 text-ember-400') ?>
                <?= esc($categoryLabel) ?>
            </span>
            <?php if ($isPast) : ?>
                <span class="badge bg-white/10 text-sand-200">Telah berlangsung</span>
            <?php else : ?>
                <span class="badge bg-ember-600 text-white">
                    <?= icon('sparkles', 'h-3.5 w-3.5') ?>
                    Open trip
                </span>
                <?php $days = days_until($event['start_date']); ?>
                <?php if ($days !== null && $days <= 30) : ?>
                    <span class="badge bg-white/10 text-sand-200"><?= $days === 0 ? 'Hari ini!' : 'H-' . $days . ' lagi' ?></span>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <h1 class="mt-5 max-w-4xl text-balance font-display text-[2.7rem] font-medium leading-[1.02] tracking-[-0.04em] text-sand-50 sm:text-5xl lg:text-[3.8rem]">
            <?= esc($event['title']) ?>
        </h1>
        <p class="mt-5 max-w-2xl text-pretty text-sm leading-7 text-sand-200/65">
            <?= esc($event['excerpt'] ?: excerpt($event['description'], 200)) ?>
        </p>

        <div class="mt-8 flex flex-wrap items-center gap-x-7 gap-y-3 text-[11px] font-bold text-sand-200/65">
            <span class="inline-flex items-center gap-2">
                <?= icon('calendar', 'h-4 w-4 text-ember-400') ?>
                <?= esc(tanggal_range($event['start_date'], $event['end_date'])) ?>
            </span>
            <span class="hidden h-4 w-px bg-white/15 sm:block"></span>
            <span class="inline-flex items-center gap-2">
                <?= icon('map-pin', 'h-4 w-4 text-ember-400') ?>
                <?= esc($event['location']) ?>
            </span>
            <span class="hidden h-4 w-px bg-white/15 sm:block"></span>
            <span class="inline-flex items-center gap-2">
                <?= icon('clock', 'h-4 w-4 text-ember-400') ?>
                <?= esc($event['duration']) ?>
            </span>
        </div>
    </div>
</section>

<section class="relative bg-sand-50 pb-20 sm:pb-24">
    <div class="container-x">
        <div class="-mt-20 overflow-hidden rounded-[1.75rem] border-[6px] border-sand-50 bg-forest-900 shadow-[0_35px_80px_-45px_rgba(8,31,22,.5)] sm:-mt-24 sm:rounded-[2.25rem] sm:border-8">
            <div class="relative aspect-[16/9] sm:aspect-[16/7]">
                <img src="<?= esc(media_url($event['image'] ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="<?= esc($event['title']) ?>" class="h-full w-full object-cover" fetchpriority="high">
                <div class="absolute inset-0 bg-gradient-to-t from-forest-950/25 to-transparent"></div>
                <span class="badge badge-light absolute bottom-4 left-4 sm:bottom-6 sm:left-6">
                    <?= icon('image', 'h-3.5 w-3.5') ?>
                    <?= esc($categoryLabel) ?>
                </span>
            </div>
        </div>

        <div class="mt-12 grid gap-10 lg:grid-cols-[minmax(0,1fr)_360px] lg:gap-14 xl:grid-cols-[minmax(0,1fr)_390px]">
            <article>
                <span class="eyebrow">Tentang perjalanan</span>
                <h2 class="mt-4 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950 sm:text-4xl">
                    Kenapa trip ini <span class="italic text-forest-600">layak diikuti?</span>
                </h2>
                <div class="rich-content mt-6">
                    <?= $event['description'] ?>
                </div>

                <?php if (! empty($event['itinerary'])) : ?>
                    <div class="mt-12 overflow-hidden rounded-[1.75rem] border border-stone-200 bg-white">
                        <div class="flex items-center gap-3 border-b border-stone-100 px-6 py-5 sm:px-8">
                            <span class="grid h-10 w-10 place-items-center rounded-full bg-forest-100 text-forest-700">
                                <?= icon('route', 'h-4.5 w-4.5') ?>
                            </span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-stone-400">Susunan acara</p>
                                <h3 class="mt-0.5 font-display text-lg font-semibold text-forest-950">Rencana perjalanan</h3>
                            </div>
                        </div>
                        <div class="rich-content px-6 py-6 text-[14px] sm:px-8 sm:py-7">
                            <?= $event['itinerary'] ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($facilities) : ?>
                    <div class="mt-10">
                        <div class="flex items-center gap-3">
                            <span class="grid h-9 w-9 place-items-center rounded-full bg-ember-100 text-ember-600">
                                <?= icon('backpack', 'h-4 w-4') ?>
                            </span>
                            <h3 class="font-display text-2xl font-semibold text-forest-950">Yang termasuk dalam trip</h3>
                        </div>
                        <ul class="mt-5 grid gap-3 sm:grid-cols-2">
                            <?php foreach ($facilities as $facility) : ?>
                                <li class="flex items-start gap-3 rounded-xl border border-stone-200/80 bg-white px-4 py-3.5 text-[12.5px] font-semibold leading-5 text-stone-600">
                                    <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-forest-100 text-forest-700">
                                        <?= icon('check', 'h-3 w-3', 2.4) ?>
                                    </span>
                                    <?= esc($facility) ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="mt-10 rounded-[1.5rem] border border-stone-200 bg-white p-6 sm:p-7">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-forest-100 text-forest-700">
                                <?= icon('map-pin', 'h-4.5 w-4.5') ?>
                            </span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-stone-400">Titik kumpul</p>
                                <p class="mt-1 text-sm font-bold text-forest-950"><?= esc($event['meeting_point'] ?: $event['location']) ?></p>
                            </div>
                        </div>
                        <a href="<?= esc(site_setting('maps_url', '#'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="link-arrow text-xs">
                            Lihat peta <?= icon('external-link', 'h-3.5 w-3.5') ?>
                        </a>
                    </div>
                </div>

                <div class="mt-9 flex flex-wrap items-center justify-between gap-4 border-t border-stone-200 pt-6">
                    <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-stone-400">Bagikan petualangan ini</p>
                    <div class="flex items-center gap-2">
                        <a href="https://wa.me/?text=<?= $shareText ?>" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-full border border-stone-300 text-stone-500 transition hover:border-forest-900 hover:bg-forest-900 hover:text-white" aria-label="Bagikan ke WhatsApp">
                            <?= icon('whatsapp', 'h-4 w-4') ?>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($eventUrl) ?>" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-full border border-stone-300 text-stone-500 transition hover:border-forest-900 hover:bg-forest-900 hover:text-white" aria-label="Bagikan ke Facebook">
                            <?= icon('facebook', 'h-4 w-4') ?>
                        </a>
                        <a href="mailto:?subject=<?= rawurlencode($event['title']) ?>&body=<?= $shareText ?>" class="grid h-9 w-9 place-items-center rounded-full border border-stone-300 text-stone-500 transition hover:border-forest-900 hover:bg-forest-900 hover:text-white" aria-label="Bagikan lewat email">
                            <?= icon('mail', 'h-4 w-4') ?>
                        </a>
                    </div>
                </div>
            </article>

            <aside class="lg:sticky lg:top-28 lg:h-fit">
                <div class="overflow-hidden rounded-[1.75rem] border border-stone-200 bg-white shadow-[0_25px_60px_-45px_rgba(8,31,22,.5)]">
                    <div class="bg-forest-950 px-6 py-6 text-white">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-sand-200/50">Investasi petualangan</p>
                                <p class="mt-2 font-display text-3xl font-semibold tracking-[-0.03em]">
                                    <?= rupiah($event['price']) ?>
                                    <?php if ((float) $event['price'] > 0) : ?>
                                        <span class="font-sans text-[11px] font-semibold text-sand-200/50">/pax</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <span class="badge <?= $isPast ? 'bg-white/10 text-sand-200' : 'bg-ember-600 text-white' ?>">
                                <?= $isPast ? 'Arsip' : 'Tersedia' ?>
                            </span>
                        </div>
                    </div>

                    <div class="divide-y divide-stone-100 px-6">
                        <div class="flex items-start gap-3 py-4">
                            <span class="mt-0.5 text-ember-500"><?= icon('calendar', 'h-4 w-4') ?></span>
                            <div class="min-w-0">
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-400">Tanggal</p>
                                <p class="mt-1 text-xs font-bold text-forest-950"><?= esc(tanggal_range($event['start_date'], $event['end_date'])) ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 py-4">
                            <span class="mt-0.5 text-ember-500"><?= icon('clock', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-400">Durasi</p>
                                <p class="mt-1 text-xs font-bold text-forest-950"><?= esc($event['duration']) ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 py-4">
                            <span class="mt-0.5 text-ember-500"><?= icon('activity', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-400">Tingkat kesulitan</p>
                                <p class="mt-1 text-xs font-bold text-forest-950"><?= esc($event['difficulty']) ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 py-4">
                            <span class="mt-0.5 text-ember-500"><?= icon('users', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-400">Kuota</p>
                                <p class="mt-1 text-xs font-bold text-forest-950"><?= (int) $event['quota'] ?> peserta</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 py-4">
                            <span class="mt-0.5 text-ember-500"><?= icon('map-pin', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-400">Titik kumpul</p>
                                <p class="mt-1 text-xs font-bold leading-5 text-forest-950"><?= esc($event['meeting_point'] ?: $event['location']) ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2">
                        <a href="<?= esc(whatsapp_event_url($event), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp w-full">
                            <?= icon('whatsapp', 'h-4 w-4') ?>
                            <?= $isPast ? 'Tanya jadwal berikutnya' : 'Ajukan via WhatsApp' ?>
                        </a>
                        <a href="mailto:<?= esc(site_setting('email'), 'attr') ?>?subject=<?= rawurlencode('Tanya event: ' . $event['title']) ?>" class="btn btn-outline mt-2.5 w-full">
                            <?= icon('mail', 'h-4 w-4') ?>
                            Tanya lewat email
                        </a>
                        <p class="mt-4 flex items-start gap-2 text-[10px] leading-4 text-stone-400">
                            <?= icon('info', 'mt-0.5 h-3.5 w-3.5 shrink-0') ?>
                            Ketersediaan dikonfirmasi manual oleh tim. Harga dapat berubah sesuai kondisi dan jumlah peserta.
                        </p>
                    </div>
                </div>

                <div class="mt-4 flex items-center gap-3 rounded-2xl border border-stone-200 bg-sand-100 p-4">
                    <div class="flex -space-x-2">
                        <span class="grid h-8 w-8 place-items-center rounded-full border-2 border-sand-100 bg-forest-200 text-[9px] font-extrabold text-forest-800">AP</span>
                        <span class="grid h-8 w-8 place-items-center rounded-full border-2 border-sand-100 bg-ember-200 text-[9px] font-extrabold text-ember-800">TM</span>
                    </div>
                    <div>
                        <p class="text-[11px] font-extrabold text-forest-950">Butuh itinerary custom?</p>
                        <a href="<?= esc(whatsapp_url('Halo Apex! Saya ingin membuat itinerary custom untuk event ini.'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="text-[10px] font-bold text-ember-600 hover:text-ember-700">Ceritakan ke tim kami →</a>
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
                <span class="eyebrow">Lanjutkan menjelajah</span>
                <h2 class="mt-4 heading-md text-forest-950">Petualangan <span class="italic text-forest-600">lainnya.</span></h2>
            </div>
            <a href="<?= site_url('event') ?>" class="link-arrow shrink-0">Lihat semua event <?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>
        <div class="mt-9 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($related as $relatedEvent) : ?>
                <?= $this->setData(['event' => $relatedEvent])->include('partials/event_card', null, false) ?>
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
    '@type' => 'Event',
    'name' => $event['title'],
    'description' => excerpt($event['excerpt'] ?: $event['description'], 300),
    'image' => media_url($event['image']),
    'startDate' => $event['start_date'],
    'endDate' => $event['end_date'] ?: $event['start_date'],
    'eventStatus' => 'https://schema.org/EventScheduled',
    'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
    'location' => [
        '@type' => 'Place',
        'name' => $event['location'],
        'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'ID', 'addressLocality' => $event['location']],
    ],
    'offers' => [
        '@type' => 'Offer',
        'price' => (float) $event['price'],
        'priceCurrency' => 'IDR',
        'availability' => 'https://schema.org/InStock',
        'url' => $eventUrl,
    ],
    'organizer' => [
        '@type' => 'Organization',
        'name' => site_setting('site_name', 'Apex Event Organizer'),
        'url' => site_url('/'),
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
</script>
<?= $this->endSection() ?>
