<?php
$nextEvent   = $featuredEvents[0] ?? null;
$posterImage = cms_setting('hero_image') ?: 'assets/img/placeholder.svg';
$videoSource = hero_video_source();
$heroAccent  = cms_setting('hero_title_accent');
$badgeText   = cms_setting('hero_badge_text');
$trustText   = str_replace('{members}', cms_setting('stat_members'), cms_setting('hero_trust_text'));
$heroInitials = array_slice(array_values(array_filter(array_map('trim', explode(',', cms_setting('hero_avatar_initials'))))), 0, 3);
$avatarStyles = [
    'bg-forest-200 text-forest-800',
    'bg-ember-200 text-ember-800',
    'bg-sand-300 text-stone-700',
];
$statRating = cms_setting('stat_rating');
$primaryCta = cms_setting('hero_cta_primary_label');
?>
<section class="relative isolate flex min-h-[620px] items-center overflow-hidden bg-forest-950 text-sand-50 sm:min-h-[680px] lg:min-h-[calc(100svh-116px)]" data-hero>
    <div class="absolute inset-0 overflow-hidden">
        <img src="<?= esc(media_url($posterImage), 'attr') ?>" alt="<?= $videoSource === '' ? esc(cms_setting('hero_image_alt'), 'attr') : '' ?>" class="h-full w-full object-cover"<?= $videoSource !== '' ? ' aria-hidden="true"' : '' ?>>
        <?php if ($videoSource !== '') : ?>
            <video class="absolute inset-0 h-full w-full object-cover" autoplay muted loop playsinline preload="metadata" poster="<?= esc(media_url($posterImage), 'attr') ?>" data-hero-video aria-hidden="true" tabindex="-1">
                <source src="<?= esc($videoSource, 'attr') ?>">
            </video>
        <?php endif; ?>
        <div class="absolute inset-0 bg-gradient-to-r from-forest-950/95 via-forest-950/80 to-forest-950/55 lg:to-forest-950/25"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/90 via-forest-950/10 to-forest-950/45"></div>
        <div class="pointer-events-none absolute inset-0 topo-pattern opacity-25"></div>
    </div>

    <?php if (cms_setting('hero_stamp_text') !== '') : ?>
        <div class="pointer-events-none absolute right-10 top-10 z-20 hidden h-24 w-24 xl:block">
            <div class="relative grid h-full w-full place-items-center rounded-full border border-white/20 bg-forest-950/30 text-sand-50 backdrop-blur-md">
                <svg viewBox="0 0 120 120" class="absolute inset-0 h-full w-full animate-spin [animation-duration:28s]" aria-hidden="true">
                    <defs>
                        <path id="stamp-path" d="M60,60 m-43,0 a43,43 0 1,1 86,0 a43,43 0 1,1 -86,0"/>
                    </defs>
                    <text fill="currentColor" font-size="9" font-weight="700" letter-spacing="2.2">
                        <textPath href="#stamp-path"><?= esc(cms_setting('hero_stamp_text')) ?></textPath>
                    </text>
                </svg>
                <span class="grid h-10 w-10 place-items-center rounded-full bg-forest-900/80 text-ember-300">
                    <?= icon('mountain-snow', 'h-5 w-5') ?>
                </span>
            </div>
        </div>
    <?php endif; ?>

    <div class="container-x relative z-10 w-full py-14 sm:py-16 lg:py-20">
        <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_330px] lg:items-end lg:gap-12">
            <div class="max-w-3xl">
                <?php if ($badgeText !== '') : ?>
                    <span class="reveal inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-[10px] font-extrabold uppercase tracking-[0.16em] text-sand-50 backdrop-blur-md">
                        <?= icon('sparkles', 'h-3.5 w-3.5 text-ember-300') ?>
                        <?= esc($badgeText) ?>
                    </span>
                <?php endif; ?>

                <div class="reveal reveal-delay-1 mt-6">
                    <span class="eyebrow eyebrow-light"><?= icon('compass', 'h-3.5 w-3.5') ?> <?= esc(cms_setting('hero_eyebrow')) ?></span>
                </div>

                <h1 class="reveal reveal-delay-1 mt-5 text-balance font-display text-[3.05rem] font-medium leading-[0.95] tracking-[-0.05em] text-sand-50 drop-shadow-[0_4px_24px_rgba(8,31,22,.45)] sm:text-[4.1rem] lg:text-[4.7rem] xl:text-[5.25rem]">
                    <?= esc(cms_setting('hero_title')) ?>
                    <?php if ($heroAccent !== '') : ?>
                        <span class="relative mt-1 block w-fit italic text-sand-200">
                            <?= esc($heroAccent) ?>
                            <svg class="absolute -bottom-2 left-0 h-3 w-full text-ember-400/90" viewBox="0 0 360 18" fill="none" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M2 13.5c74-10 160-11 245-5 40 3 74 1 111-2" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                            </svg>
                        </span>
                    <?php endif; ?>
                </h1>

                <p class="reveal reveal-delay-2 mt-7 max-w-xl text-pretty text-sm leading-7 text-sand-100/80 sm:text-[15px] sm:leading-8">
                    <?= esc(cms_setting('hero_subtitle')) ?>
                </p>

                <div class="reveal reveal-delay-2 mt-8 flex flex-col gap-3 sm:flex-row">
                    <?php if ($primaryCta !== '') : ?>
                        <a href="<?= site_url('event') ?>" class="btn btn-light group">
                            <?= esc($primaryCta) ?>
                            <span class="grid h-5 w-5 place-items-center rounded-full bg-forest-900/10 transition-transform duration-300 group-hover:translate-x-1">
                                <?= icon('arrow-right', 'h-3 w-3') ?>
                            </span>
                        </a>
                    <?php endif; ?>
                    <?php if (cms_setting('hero_cta_secondary_label') !== '') : ?>
                        <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn border border-white/25 bg-white/[0.08] text-white backdrop-blur-md hover:border-white hover:bg-white hover:text-forest-950">
                            <?= icon('whatsapp', 'h-4 w-4') ?>
                            <?= esc(cms_setting('hero_cta_secondary_label')) ?>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="reveal reveal-delay-3 mt-9 flex flex-wrap items-center gap-x-6 gap-y-4">
                    <?php if ($heroInitials || cms_setting('hero_avatar_more') !== '') : ?>
                        <div class="flex items-center">
                            <div class="flex -space-x-2.5">
                                <?php foreach ($heroInitials as $index => $initial) : ?>
                                    <span class="grid h-9 w-9 place-items-center rounded-full border-2 border-white/30 text-[10px] font-extrabold <?= $avatarStyles[$index % 3] ?>"><?= esc($initial) ?></span>
                                <?php endforeach; ?>
                                <?php if (cms_setting('hero_avatar_more') !== '') : ?>
                                    <span class="grid h-9 w-9 place-items-center rounded-full border-2 border-white/30 bg-sand-50 text-[9px] font-extrabold text-forest-950"><?= esc(cms_setting('hero_avatar_more')) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div>
                        <?php if ($statRating !== '') : ?>
                            <div class="flex items-center gap-1 text-ember-400">
                                <?php for ($i = 0; $i < 5; $i++) : ?>
                                    <?= icon('star', 'h-3.5 w-3.5 fill-current', 1) ?>
                                <?php endfor; ?>
                                <span class="ml-1 text-[11px] font-extrabold text-white"><?= esc($statRating) ?>/5</span>
                            </div>
                        <?php endif; ?>
                        <?php if ($trustText !== '') : ?>
                            <p class="mt-1 text-[11px] font-semibold text-sand-100/85">
                                <?= esc($trustText) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <?php if ($nextEvent || cms_setting('hero_next_empty_text') !== '') : ?>
                <aside class="reveal reveal-delay-2 w-full max-w-md lg:justify-self-end lg:pb-1">
                    <div class="relative overflow-hidden rounded-[1.75rem] border border-white/15 bg-forest-950/60 p-5 text-white shadow-[0_28px_70px_-35px_rgba(0,0,0,.85)] backdrop-blur-xl sm:p-6">
                        <div class="pointer-events-none absolute inset-0 topo-pattern opacity-30"></div>
                        <div class="relative">
                            <div class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.16em] text-sand-200/75">
                                <?= icon('map-pin', 'h-3.5 w-3.5 text-ember-400') ?>
                                <?= esc(cms_setting('hero_next_label')) ?>
                            </div>

                            <?php if ($nextEvent) : ?>
                                <a href="<?= site_url('event/' . $nextEvent['slug']) ?>" class="mt-3 block font-display text-2xl font-semibold leading-[1.15] tracking-[-0.025em] text-white transition hover:text-sand-200">
                                    <?= esc($nextEvent['title']) ?>
                                </a>
                                <p class="mt-2.5 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-[11px] font-semibold text-sand-100/80">
                                    <span class="inline-flex items-center gap-1.5">
                                        <?= icon('calendar', 'h-3.5 w-3.5 text-ember-400') ?>
                                        <?= esc(tanggal_range($nextEvent['start_date'], $nextEvent['end_date'])) ?>
                                    </span>
                                    <?php if (! empty($nextEvent['duration'])) : ?>
                                        <span class="h-3 w-px bg-white/15"></span>
                                        <span class="inline-flex items-center gap-1.5">
                                            <?= icon('clock', 'h-3.5 w-3.5 text-ember-400') ?>
                                            <?= esc($nextEvent['duration']) ?>
                                        </span>
                                    <?php endif; ?>
                                </p>

                                <div class="mt-5 flex items-end justify-between gap-4 border-t border-white/10 pt-4">
                                    <div>
                                        <span class="block text-[9px] font-extrabold uppercase tracking-[0.16em] text-sand-200/60">Mulai dari</span>
                                        <span class="mt-0.5 block font-display text-xl font-semibold text-white">
                                            <?= rupiah($nextEvent['price']) ?>
                                            <?php if ((float) $nextEvent['price'] > 0) : ?>
                                                <span class="font-sans text-[10px] font-bold text-sand-200/60"> /pax</span>
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <a href="<?= site_url('event/' . $nextEvent['slug']) ?>" class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-ember-600 text-white transition hover:rotate-6 hover:bg-ember-500" aria-label="Lihat detail event <?= esc($nextEvent['title'], 'attr') ?>">
                                        <?= icon('arrow-up-right', 'h-5 w-5') ?>
                                    </a>
                                </div>
                            <?php else : ?>
                                <p class="mt-3 font-display text-2xl font-semibold leading-tight text-white"><?= esc(cms_setting('hero_next_empty_text')) ?></p>
                                <?php if ($primaryCta !== '') : ?>
                                    <a href="<?= site_url('event') ?>" class="btn btn-accent mt-5 w-full">
                                        <?= esc($primaryCta) ?>
                                        <?= icon('arrow-right', 'h-4 w-4') ?>
                                    </a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </aside>
            <?php endif; ?>
        </div>
    </div>
</section>
