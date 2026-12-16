<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$categoryKeys       = array_keys(config('Apex')->eventCategories);
$categoryHighlights = config('Apex')->categoryHighlights;

$showMarquee      = cms_enabled('show_marquee');
$showFeatured     = cms_enabled('show_featured');
$showAbout        = cms_enabled('show_about');
$showCategories   = cms_enabled('show_categories');
$showStats        = cms_enabled('show_stats');
$showTestimonials = cms_enabled('show_testimonials');
$showJournal      = cms_enabled('show_journal');
$showGallery      = cms_enabled('show_gallery') && ! empty($galleryEvents);
$renderSocial     = $showStats || $showTestimonials;

$testimonials = [];
$testimonialStyles = [
    'bg-forest-100 text-forest-800',
    'bg-ember-100 text-ember-700',
    'bg-sand-200 text-stone-700',
];

for ($i = 1; $i <= 3; $i++) {
    $quote = trim(cms_setting('testimonial_' . $i . '_quote'));
    $name  = trim(cms_setting('testimonial_' . $i . '_name'));

    if ($quote !== '' && $name !== '') {
        $testimonials[] = [
            'quote' => $quote,
            'name'  => $name,
            'meta'  => cms_setting('testimonial_' . $i . '_meta'),
        ];
    }
}

$aboutValues = [
    ['icon' => 'shield-check', 'title' => cms_setting('about_value_1')],
    ['icon' => 'users', 'title' => cms_setting('about_value_2')],
    ['icon' => 'backpack', 'title' => cms_setting('about_value_3')],
    ['icon' => 'leaf', 'title' => cms_setting('about_value_4')],
];
$aboutValues = array_values(array_filter($aboutValues, static fn (array $value): bool => trim($value['title']) !== ''));
?>

<!-- ============================================================ -->
<!-- HERO - VIDEO BACKGROUND                                      -->
<!-- ============================================================ -->
<?= $this->include('partials/home_hero') ?>

<!-- ============================================================ -->
<!-- ACTIVITY MARQUEE                                             -->
<!-- ============================================================ -->
<?php if ($showMarquee) : ?>
<div class="relative overflow-hidden border-y border-forest-900/10 bg-sand-100 py-4">
    <div class="marquee gap-0 group hover:[animation-play-state:paused]">
        <?php for ($copy = 0; $copy < 2; $copy++) : ?>
            <div class="flex shrink-0 items-center" <?= $copy === 1 ? 'aria-hidden="true"' : '' ?>>
                <?php foreach ($categoryKeys as $key) : ?>
                    <a href="<?= site_url('event?kategori=' . $key) ?>" class="group/item flex items-center gap-4 px-6 sm:px-8" <?= $copy === 1 ? 'tabindex="-1"' : '' ?>>
                        <span class="text-forest-900/30 transition group-hover/item:text-ember-500"><?= icon($categoryHighlights[$key]['icon'] ?? 'compass', 'h-5 w-5') ?></span>
                        <span class="text-[12px] font-extrabold uppercase tracking-[0.2em] text-forest-950 transition group-hover/item:text-forest-600"><?= esc(event_category_label($key)) ?></span>
                        <span class="h-1 w-1 rounded-full bg-ember-500"></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>

<!-- ============================================================ -->
<!-- FEATURED EVENTS                                              -->
<!-- ============================================================ -->
<?php if ($showFeatured) : ?>
<section class="relative bg-sand-50 section-space">
    <div class="container-x">
        <div class="grid gap-6 lg:grid-cols-[1fr_.55fr] lg:items-end">
            <div class="reveal">
                <span class="eyebrow"><?= esc(cms_setting('featured_eyebrow')) ?></span>
                <h2 class="mt-5 max-w-2xl text-balance heading-lg text-forest-950">
                    <?= esc(cms_setting('featured_title')) ?> <span class="italic text-forest-600"><?= esc(cms_setting('featured_title_accent')) ?></span>
                </h2>
            </div>
            <div class="reveal reveal-delay-1 lg:pb-2">
                <p class="max-w-md text-pretty text-[13px] leading-6 text-stone-500">
                    <?= esc(cms_setting('featured_description')) ?>
                </p>
                <?php if (cms_setting('featured_link_label') !== '') : ?>
                    <a href="<?= site_url('event') ?>" class="link-arrow mt-4">
                        <?= esc(cms_setting('featured_link_label')) ?>
                        <?= icon('arrow-right', 'h-4 w-4') ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($featuredEvents) : ?>
            <div class="mt-11 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($featuredEvents as $index => $event) : ?>
                    <div class="reveal <?= $index === 1 ? 'reveal-delay-1' : ($index === 2 ? 'reveal-delay-2' : '') ?>">
                        <?= $this->setData(['event' => $event])->include('partials/event_card', null, false) ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="mt-11 rounded-3xl border border-dashed border-stone-300 bg-white p-10 text-center">
                <span class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-sand-100 text-forest-700"><?= icon('calendar', 'h-6 w-6') ?></span>
                <h3 class="mt-4 font-display text-2xl text-forest-950"><?= esc(cms_setting('featured_empty_title')) ?></h3>
                <p class="mt-2 text-sm text-stone-500"><?= esc(cms_setting('featured_empty_text')) ?></p>
                <?php if (cms_setting('featured_empty_button_label') !== '') : ?>
                    <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary mt-6"><?= esc(cms_setting('featured_empty_button_label')) ?></a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (cms_setting('featured_button_label') !== '') : ?>
            <div class="mt-9 flex justify-center">
                <a href="<?= site_url('event') ?>" class="btn btn-outline">
                    <?= esc(cms_setting('featured_button_label')) ?>
                    <?= icon('arrow-right', 'h-4 w-4') ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================ -->
<!-- ABOUT                                                        -->
<!-- ============================================================ -->
<?php if ($showAbout) : ?>
<section class="relative overflow-hidden bg-sand-100 py-20 sm:py-24 lg:py-28">
    <div class="pointer-events-none absolute left-0 top-0 h-full w-1/2 topo-pattern opacity-50"></div>
    <div class="container-x relative">
        <div class="relative overflow-hidden rounded-[2.25rem] bg-forest-950 px-5 py-10 text-white sm:rounded-[2.75rem] sm:px-10 sm:py-14 lg:px-14 lg:py-16">
            <div class="pointer-events-none absolute inset-0 topo-pattern opacity-70"></div>
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-forest-700/20 blur-3xl"></div>

            <div class="relative grid gap-12 lg:grid-cols-[.9fr_1fr] lg:items-center lg:gap-16">
                <div class="reveal">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <div class="grid grid-cols-5 gap-3 sm:gap-4">
                            <div class="col-span-3 overflow-hidden rounded-[1.75rem] bg-forest-800">
                                <img src="<?= esc(media_url(cms_setting('about_image_1') ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="<?= esc(cms_setting('about_image_1_alt'), 'attr') ?>" class="aspect-[3/4] h-full w-full object-cover" loading="lazy">
                            </div>
                            <div class="col-span-2 flex flex-col gap-3 pt-10 sm:gap-4 sm:pt-14">
                                <div class="overflow-hidden rounded-[1.5rem] border border-white/10">
                                    <img src="<?= esc(media_url(cms_setting('about_image_2') ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="<?= esc(cms_setting('about_image_2_alt'), 'attr') ?>" class="aspect-[3/4] w-full object-cover" loading="lazy">
                                </div>
                                <?php if (cms_setting('about_quote') !== '') : ?>
                                    <div class="rounded-[1.5rem] border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                                        <div class="flex items-center gap-2 text-ember-400">
                                            <?php for ($i = 0; $i < 5; $i++) : ?>
                                                <?= icon('star', 'h-3 w-3 fill-current', 1) ?>
                                            <?php endfor; ?>
                                        </div>
                                        <p class="mt-2 font-display text-sm italic leading-snug text-sand-100/90">“<?= esc(cms_setting('about_quote')) ?>”</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <?php if (cms_setting('hero_stat_number') !== '' || cms_setting('hero_stat_label') !== '') : ?>
                            <div class="absolute -bottom-7 left-1/2 z-10 grid h-24 w-24 -translate-x-1/2 place-items-center rounded-full border border-white/15 bg-ember-600 text-center text-white shadow-[0_20px_40px_-18px_rgba(210,71,29,.8)] sm:h-28 sm:w-28">
                                <div class="px-2">
                                    <?php if (cms_setting('hero_stat_number') !== '') : ?>
                                        <span class="block font-display text-2xl font-bold leading-none sm:text-3xl"><?= esc(cms_setting('hero_stat_number')) ?></span>
                                    <?php endif; ?>
                                    <?php if (cms_setting('hero_stat_label') !== '') : ?>
                                        <span class="mt-1 block text-[7px] font-extrabold uppercase leading-tight tracking-[0.14em] text-white/80 sm:text-[8px]"><?= esc(cms_setting('hero_stat_label')) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="reveal reveal-delay-1 lg:pl-2">
                    <span class="eyebrow eyebrow-light"><?= esc(cms_setting('about_eyebrow')) ?></span>
                    <h2 class="mt-5 max-w-xl text-balance font-display text-3xl font-medium leading-[1.1] tracking-[-0.03em] text-sand-50 sm:text-4xl lg:text-[2.8rem]">
                        <?= esc(cms_setting('about_title')) ?>
                    </h2>
                    <div class="mt-6 space-y-4 text-pretty text-[13.5px] leading-7 text-sand-200/65 sm:text-sm">
                        <?php if (cms_setting('about_text_1') !== '') : ?><p><?= esc(cms_setting('about_text_1')) ?></p><?php endif; ?>
                        <?php if (cms_setting('about_text_2') !== '') : ?><p><?= esc(cms_setting('about_text_2')) ?></p><?php endif; ?>
                    </div>

                    <?php if ($aboutValues) : ?>
                        <div class="mt-8 grid gap-x-5 gap-y-4 sm:grid-cols-2">
                            <?php foreach ($aboutValues as $value) : ?>
                                <div class="flex items-center gap-3">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-white/10 bg-white/[0.06] text-ember-400">
                                        <?= icon($value['icon'], 'h-3.5 w-3.5') ?>
                                    </span>
                                    <span class="text-xs font-bold text-sand-100/85"><?= esc($value['title']) ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="mt-9 flex flex-wrap items-center gap-5">
                        <?php if (cms_setting('about_cta_label') !== '') : ?>
                            <a href="<?= site_url('tentang') ?>" class="btn btn-light">
                                <?= esc(cms_setting('about_cta_label')) ?>
                                <?= icon('arrow-up-right', 'h-4 w-4') ?>
                            </a>
                        <?php endif; ?>
                        <?php if (cms_setting('about_since_label') !== '') : ?>
                            <p class="text-[11px] font-semibold text-sand-200/45">
                                <?= esc(cms_setting('about_since_label')) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================ -->
<!-- CATEGORIES                                                   -->
<!-- ============================================================ -->
<?php if ($showCategories) : ?>
<section class="bg-white section-space">
    <div class="container-x">
        <div class="mx-auto max-w-2xl text-center reveal">
            <span class="eyebrow"><?= esc(cms_setting('categories_eyebrow')) ?></span>
            <h2 class="mt-5 text-balance heading-lg text-forest-950">
                <?= esc(cms_setting('categories_title')) ?> <span class="italic text-forest-600"><?= esc(cms_setting('categories_title_accent')) ?></span>
            </h2>
            <p class="mx-auto mt-4 max-w-lg text-pretty text-[13px] leading-6 text-stone-500">
                <?= esc(cms_setting('categories_description')) ?>
            </p>
        </div>

        <div class="mt-11 grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3">
            <?php $number = 1; foreach ($categoryKeys as $key) : ?>
                <a href="<?= site_url('event?kategori=' . $key) ?>" class="reveal group relative overflow-hidden rounded-[1.5rem] border border-stone-200 bg-sand-50/60 p-6 transition-all duration-500 hover:-translate-y-1 hover:border-forest-900 hover:bg-forest-950 hover:shadow-[0_25px_45px_-30px_rgba(18,52,39,.7)]">
                    <div class="flex items-start justify-between">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-forest-800 shadow-sm transition-all duration-500 group-hover:bg-ember-500 group-hover:text-white">
                            <?= icon($categoryHighlights[$key]['icon'] ?? 'compass', 'h-5 w-5') ?>
                        </span>
                        <span class="font-display text-sm italic text-stone-300 transition group-hover:text-white/25">0<?= $number ?></span>
                    </div>
                    <h3 class="mt-8 font-display text-2xl font-semibold tracking-[-0.02em] text-forest-950 transition group-hover:text-white">
                        <?= esc(event_category_label($key)) ?>
                    </h3>
                    <div class="mt-2 flex items-end justify-between gap-4">
                        <p class="max-w-[15rem] text-xs leading-5 text-stone-500 transition group-hover:text-sand-200/55">
                            <?= esc(event_category_description($key)) ?>
                        </p>
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-stone-300 text-forest-900 transition group-hover:border-white/20 group-hover:bg-white group-hover:text-forest-950">
                            <?= icon('arrow-up-right', 'h-3.5 w-3.5') ?>
                        </span>
                    </div>
                </a>
            <?php $number++; endforeach; ?>
        </div>

        <?php if (cms_setting('categories_note') !== '') : ?>
            <div class="mt-9 flex items-center justify-center gap-3 text-center text-xs text-stone-500">
                <?= icon('leaf', 'h-4 w-4 shrink-0 text-forest-500') ?>
                <span><?= esc(cms_setting('categories_note')) ?></span>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================ -->
<!-- STATS + TESTIMONIALS                                         -->
<!-- ============================================================ -->
<?php if ($renderSocial) : ?>
<section class="relative overflow-hidden bg-sand-100 section-space">
    <div class="pointer-events-none absolute -right-40 top-0 h-[30rem] w-[30rem] rounded-full bg-sand-200/50 blur-3xl"></div>
    <div class="container-x relative">
        <?php if ($showStats) : ?>
            <div class="grid grid-cols-2 gap-y-10 <?= $showTestimonials ? 'border-b border-forest-900/10 pb-12 lg:pb-14' : '' ?> sm:grid-cols-4">
                <?php
                $stats = [
                    ['number' => cms_setting('stat_events'), 'label' => cms_setting('stat_events_label')],
                    ['number' => cms_setting('stat_members'), 'label' => cms_setting('stat_members_label')],
                    ['number' => cms_setting('stat_rating'), 'label' => cms_setting('stat_rating_label')],
                    ['number' => cms_setting('stat_destinations'), 'label' => cms_setting('stat_destinations_label')],
                ];
                ?>
                <?php foreach ($stats as $index => $stat) : ?>
                    <div class="reveal px-2 text-center <?= $index > 0 ? 'border-l border-forest-900/10' : '' ?>">
                        <span class="block font-display text-4xl font-medium tracking-[-0.04em] text-forest-950 sm:text-5xl"><?= esc($stat['number']) ?></span>
                        <span class="mt-2 block text-[10px] font-bold uppercase tracking-[0.12em] text-stone-500"><?= esc($stat['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($showTestimonials) : ?>
            <div class="<?= $showStats ? 'mt-14' : '' ?> grid gap-6 lg:grid-cols-[.7fr_1fr] lg:items-end">
                <div class="reveal">
                    <span class="eyebrow"><?= esc(cms_setting('testimonials_eyebrow')) ?></span>
                    <h2 class="mt-5 max-w-md text-balance heading-lg text-forest-950">
                        <?= esc(cms_setting('testimonials_title')) ?> <span class="italic text-forest-600"><?= esc(cms_setting('testimonials_title_accent')) ?></span>
                    </h2>
                </div>
                <p class="reveal reveal-delay-1 max-w-md text-pretty text-[13px] leading-6 text-stone-500 lg:justify-self-end lg:pb-1">
                    <?= esc(cms_setting('testimonials_description')) ?>
                </p>
            </div>

            <?php if ($testimonials) : ?>
                <div class="mt-9 grid gap-4 md:grid-cols-3">
                    <?php foreach ($testimonials as $index => $testimonial) : ?>
                        <figure class="reveal flex h-full flex-col rounded-[1.5rem] border border-stone-200/80 bg-white p-6 shadow-[0_20px_50px_-45px_rgba(8,31,22,.5)] <?= $index === 1 ? 'reveal-delay-1' : ($index === 2 ? 'reveal-delay-2' : '') ?>">
                            <div class="flex items-center justify-between">
                                <div class="flex gap-0.5 text-ember-500">
                                    <?php for ($i = 0; $i < 5; $i++) : ?>
                                        <?= icon('star', 'h-3.5 w-3.5 fill-current', 1) ?>
                                    <?php endfor; ?>
                                </div>
                                <?= icon('quote', 'h-7 w-7 text-forest-100') ?>
                            </div>
                            <blockquote class="mt-5 flex-1 text-pretty text-[13px] leading-6 text-stone-600">
                                “<?= esc($testimonial['quote']) ?>”
                            </blockquote>
                            <figcaption class="mt-6 flex items-center gap-3 border-t border-stone-100 pt-4">
                                <span class="grid h-10 w-10 place-items-center rounded-full text-[10px] font-extrabold <?= $testimonialStyles[$index % 3] ?>"><?= esc(name_initials($testimonial['name'])) ?></span>
                                <div>
                                    <p class="text-xs font-extrabold text-forest-950"><?= esc($testimonial['name']) ?></p>
                                    <?php if ($testimonial['meta'] !== '') : ?>
                                        <p class="mt-0.5 text-[10px] font-semibold text-stone-400"><?= esc($testimonial['meta']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </figcaption>
                        </figure>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================ -->
<!-- JOURNAL                                                      -->
<!-- ============================================================ -->
<?php if ($showJournal) : ?>
<section class="bg-sand-50 section-space">
    <div class="container-x">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div class="reveal">
                <span class="eyebrow"><?= esc(cms_setting('journal_eyebrow')) ?></span>
                <h2 class="mt-5 text-balance heading-lg text-forest-950">
                    <?= esc(cms_setting('journal_title')) ?> <span class="italic text-forest-600"><?= esc(cms_setting('journal_title_accent')) ?></span>
                </h2>
            </div>
            <?php if (cms_setting('journal_link_label') !== '') : ?>
                <a href="<?= site_url('artikel') ?>" class="link-arrow reveal reveal-delay-1 shrink-0 sm:pb-2">
                    <?= esc(cms_setting('journal_link_label')) ?>
                    <?= icon('arrow-right', 'h-4 w-4') ?>
                </a>
            <?php endif; ?>
        </div>

        <div class="mt-10 grid gap-x-6 gap-y-10 md:grid-cols-3">
            <?php foreach ($articles as $index => $article) : ?>
                <div class="reveal <?= $index === 1 ? 'reveal-delay-1' : ($index === 2 ? 'reveal-delay-2' : '') ?>">
                    <?= $this->setData(['article' => $article, 'large' => false])->include('partials/article_card', null, false) ?>
                </div>
            <?php endforeach; ?>
            <?php if (! $articles) : ?>
                <div class="col-span-full rounded-3xl border border-dashed border-stone-300 p-10 text-center">
                    <p class="text-sm text-stone-500"><?= esc(cms_setting('journal_empty_text')) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================ -->
<!-- GALLERY                                                      -->
<!-- ============================================================ -->
<?php if ($showGallery) : ?>
<section class="relative overflow-hidden border-t border-stone-200/70 bg-white py-16 sm:py-20">
    <div class="container-x">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div class="reveal">
                <span class="eyebrow"><?= esc(cms_setting('gallery_eyebrow')) ?></span>
                <h2 class="mt-4 text-balance heading-md text-forest-950">
                    <?= esc(cms_setting('gallery_title')) ?> <span class="italic text-forest-600"><?= esc(cms_setting('gallery_title_accent')) ?></span>
                </h2>
            </div>
            <?php if (cms_setting('gallery_follow_text') !== '' || cms_setting('instagram_handle') !== '') : ?>
                <p class="flex items-center gap-2 text-[11px] font-semibold text-stone-500">
                    <?= icon('instagram', 'h-3.5 w-3.5 text-ember-500') ?>
                    <?= esc(cms_setting('gallery_follow_text')) ?>
                    <?php if (cms_setting('instagram_handle') !== '') : ?>
                        <?php if (cms_setting('instagram') !== '') : ?>
                            <a href="<?= esc(cms_setting('instagram'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="font-extrabold text-forest-800 hover:text-ember-600"><?= esc(cms_setting('instagram_handle')) ?></a>
                        <?php else : ?>
                            <span class="font-extrabold text-forest-800"><?= esc(cms_setting('instagram_handle')) ?></span>
                        <?php endif; ?>
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-9 overflow-hidden">
        <div class="marquee-reverse items-stretch gap-3 px-3 hover:[animation-play-state:paused]">
            <?php for ($copy = 0; $copy < 2; $copy++) : ?>
                <div class="flex shrink-0 gap-3" <?= $copy === 1 ? 'aria-hidden="true"' : '' ?>>
                    <?php foreach ($galleryEvents as $event) : ?>
                        <a href="<?= site_url('event/' . $event['slug']) ?>" class="group relative block h-56 w-72 shrink-0 overflow-hidden rounded-[1.25rem] bg-forest-900 sm:h-64 sm:w-80" <?= $copy === 1 ? 'tabindex="-1"' : '' ?>>
                            <img src="<?= esc(media_url($event['image'] ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="<?= esc($event['title']) ?>" class="h-full w-full object-cover opacity-90 transition duration-700 group-hover:scale-105 group-hover:opacity-100" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-forest-950/80 via-transparent to-transparent"></div>
                            <div class="absolute inset-x-4 bottom-4 flex items-end justify-between gap-3">
                                <div>
                                    <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-sand-200/55"><?= esc(event_category_label($event['category'])) ?></p>
                                    <p class="mt-1 max-w-[14rem] font-display text-base font-semibold leading-tight text-white"><?= esc($event['title']) ?></p>
                                </div>
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white/10 text-white backdrop-blur transition group-hover:bg-ember-500">
                                    <?= icon('arrow-up-right', 'h-3.5 w-3.5') ?>
                                </span>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= $this->endSection() ?>
