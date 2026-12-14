<?php
$categoryLabel = event_category_label($event['category']);
$days = days_until($event['start_date']);
$image = $event['image'] ?: 'assets/img/placeholder.svg';
?>
<article class="event-card group reveal">
    <a href="<?= site_url('event/' . $event['slug']) ?>" class="absolute inset-0 z-20" aria-label="Lihat detail <?= esc($event['title']) ?>"></a>
    <div class="event-card-image">
        <img src="<?= esc(media_url($image), 'attr') ?>" alt="<?= esc($event['title']) ?>" loading="lazy" decoding="async">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-forest-950/40 via-transparent to-transparent"></div>
        <span class="badge badge-light absolute left-4 top-4 shadow-sm">
            <?= icon(event_category_icon($event['category']), 'h-3.5 w-3.5') ?>
            <?= esc($categoryLabel) ?>
        </span>
        <?php if (! empty($event['featured'])) : ?>
            <span class="badge absolute right-4 top-4 bg-ember-600 text-white">
                <?= icon('sparkles', 'h-3.5 w-3.5') ?>
                Pilihan
            </span>
        <?php endif; ?>
        <?php if ($days !== null && $days >= 0 && $days <= 30) : ?>
            <span class="absolute bottom-4 left-4 rounded-full bg-forest-950/85 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.12em] text-white backdrop-blur">
                <?= $days === 0 ? 'Hari ini' : 'H-' . $days ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[11px] font-semibold text-stone-500">
            <span class="inline-flex items-center gap-1.5">
                <?= icon('calendar', 'h-3.5 w-3.5 text-ember-500') ?>
                <?= esc(tanggal_range($event['start_date'], $event['end_date'])) ?>
            </span>
            <span class="h-3 w-px bg-stone-200"></span>
            <span class="inline-flex min-w-0 items-center gap-1.5">
                <?= icon('map-pin', 'h-3.5 w-3.5 shrink-0 text-ember-500') ?>
                <span class="truncate"><?= esc($event['location']) ?></span>
            </span>
        </div>

        <h3 class="mt-4 text-pretty font-display text-[1.35rem] font-semibold leading-[1.2] tracking-[-0.02em] text-forest-950 transition-colors group-hover:text-forest-700">
            <?= esc($event['title']) ?>
        </h3>
        <p class="mt-2.5 line-clamp-2 text-[13px] leading-6 text-stone-500">
            <?= esc(excerpt($event['excerpt'] ?: $event['description'], 125)) ?>
        </p>

        <div class="mt-5 flex items-end justify-between gap-4 border-t border-stone-100 pt-4">
            <div>
                <span class="block text-[9px] font-extrabold uppercase tracking-[0.16em] text-stone-400">Mulai dari</span>
                <span class="mt-0.5 block font-display text-lg font-semibold text-forest-900"><?= rupiah($event['price']) ?><?php if ((float) $event['price'] > 0) : ?><span class="font-sans text-[10px] font-bold text-stone-400"> /pax</span><?php endif; ?></span>
            </div>
            <span class="grid h-10 w-10 place-items-center rounded-full bg-sand-100 text-forest-900 transition-all duration-300 group-hover:bg-ember-500 group-hover:text-white">
                <?= icon('arrow-up-right', 'h-4 w-4') ?>
            </span>
        </div>
    </div>
</article>
