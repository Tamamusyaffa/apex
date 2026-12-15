<?php
$categoryLabel = portfolio_category_label($portfolio['category']);
$image         = $portfolio['image'] ?: 'assets/img/placeholder.svg';
$portfolioUrl  = site_url('portofolio/' . $portfolio['slug']);
?>
<article class="event-card group reveal">
    <a href="<?= $portfolioUrl ?>" class="absolute inset-0 z-20" aria-label="Lihat portofolio <?= esc($portfolio['title'], 'attr') ?>"></a>
    <div class="event-card-image">
        <img src="<?= esc(media_url($image), 'attr') ?>" alt="<?= esc($portfolio['title'], 'attr') ?>" loading="lazy" decoding="async">
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-forest-950/45 via-transparent to-transparent"></div>
        <span class="badge badge-light absolute left-4 top-4 shadow-sm">
            <?= icon('briefcase', 'h-3.5 w-3.5') ?>
            <?= esc($categoryLabel) ?>
        </span>
        <?php if (! empty($portfolio['event_date'])) : ?>
            <span class="absolute bottom-4 left-4 rounded-full bg-forest-950/85 px-3 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.1em] text-white backdrop-blur">
                <?= esc(date('Y', strtotime($portfolio['event_date']))) ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[11px] font-semibold text-stone-500">
            <?php if (! empty($portfolio['client'])) : ?>
                <span class="inline-flex min-w-0 items-center gap-1.5">
                    <?= icon('user', 'h-3.5 w-3.5 shrink-0 text-ember-500') ?>
                    <span class="truncate"><?= esc($portfolio['client']) ?></span>
                </span>
            <?php endif; ?>
            <?php if (! empty($portfolio['client']) && ! empty($portfolio['event_date'])) : ?>
                <span class="h-3 w-px bg-stone-200"></span>
            <?php endif; ?>
            <?php if (! empty($portfolio['event_date'])) : ?>
                <span class="inline-flex items-center gap-1.5">
                    <?= icon('calendar', 'h-3.5 w-3.5 text-ember-500') ?>
                    <?= esc(tanggal_id($portfolio['event_date'])) ?>
                </span>
            <?php endif; ?>
        </div>

        <h3 class="mt-4 text-pretty font-display text-[1.35rem] font-semibold leading-[1.2] tracking-[-0.02em] text-forest-950 transition-colors group-hover:text-forest-700">
            <?= esc($portfolio['title']) ?>
        </h3>
        <p class="mt-2.5 line-clamp-2 text-[13px] leading-6 text-stone-500">
            <?= esc(excerpt($portfolio['excerpt'] ?: $portfolio['description'], 130)) ?>
        </p>

        <div class="mt-5 flex items-center justify-between gap-4 border-t border-stone-100 pt-4">
            <span class="inline-flex min-w-0 items-center gap-1.5 text-[11px] font-bold text-stone-500">
                <?= icon('map-pin', 'h-3.5 w-3.5 shrink-0 text-ember-500') ?>
                <span class="truncate"><?= esc($portfolio['location'] ?: 'Indonesia') ?></span>
            </span>
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-sand-100 text-forest-900 transition-all duration-300 group-hover:bg-ember-600 group-hover:text-white">
                <?= icon('arrow-up-right', 'h-4 w-4') ?>
            </span>
        </div>
    </div>
</article>
