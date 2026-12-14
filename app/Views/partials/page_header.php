<?php
$breadcrumbs = $breadcrumbs ?? [];
$eyebrow = $eyebrow ?? 'Jelajahi Apex';
$heading = $heading ?? 'Petualangan menanti';
$description = $description ?? '';
?>
<section class="relative overflow-hidden bg-forest-950 text-sand-50">
    <div class="absolute inset-0 topo-pattern opacity-70"></div>
    <div class="absolute -right-32 -top-40 h-96 w-96 rounded-full bg-forest-700/30 blur-3xl"></div>
    <div class="absolute -bottom-52 left-1/3 h-80 w-80 rounded-full bg-ember-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute right-8 top-10 hidden h-28 w-28 text-sand-100/10 lg:block">
        <?= icon('compass', 'h-full w-full', 0.7) ?>
    </div>

    <div class="container-x relative py-16 sm:py-20 lg:py-24">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-[11px] font-bold text-sand-200/50">
            <a href="<?= site_url('/') ?>" class="transition hover:text-white">Beranda</a>
            <?php foreach ($breadcrumbs as $crumb) : ?>
                <?= icon('chevron-right', 'h-3 w-3 text-sand-200/25') ?>
                <?php if (! empty($crumb['url'])) : ?>
                    <a href="<?= $crumb['url'] ?>" class="transition hover:text-white"><?= esc($crumb['label']) ?></a>
                <?php else : ?>
                    <span class="text-sand-100/80"><?= esc($crumb['label']) ?></span>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>

        <div class="mt-8 grid gap-7 lg:grid-cols-[1fr_.55fr] lg:items-end">
            <div>
                <span class="eyebrow eyebrow-light"><?= esc($eyebrow) ?></span>
                <h1 class="mt-5 max-w-3xl text-balance font-display text-[2.6rem] font-medium leading-[1.02] tracking-[-0.04em] text-sand-50 sm:text-5xl lg:text-[4rem]">
                    <?= $heading ?>
                </h1>
            </div>
            <?php if ($description !== '') : ?>
                <p class="max-w-md text-pretty text-sm leading-7 text-sand-200/65 lg:pb-2">
                    <?= esc($description) ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</section>
