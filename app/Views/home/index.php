<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$categories   = config('Apex')->categoryHighlights;
$categoryKeys = config('Apex')->eventCategories;
$nextEvent    = $featuredEvents[0] ?? null;
$heroImage    = site_setting('hero_image') ?: 'assets/img/placeholder.svg';
$heroSecondary = site_setting('hero_secondary_image') ?: 'assets/img/placeholder.svg';
?>

<!-- ============================================================ -->
<!-- HERO                                                         -->
<!-- ============================================================ -->
<section class="relative overflow-hidden bg-sand-50">
    <div class="pointer-events-none absolute inset-y-0 right-0 w-[58%] topo-pattern opacity-70"></div>
    <div class="pointer-events-none absolute -left-32 top-20 h-80 w-80 rounded-full bg-sand-200/50 blur-3xl"></div>
    <div class="pointer-events-none absolute right-1/4 top-10 h-2.5 w-2.5 rounded-full bg-ember-400"></div>
    <div class="pointer-events-none absolute left-[54%] top-32 hidden h-1.5 w-1.5 rounded-full bg-forest-400 lg:block"></div>

    <div class="container-x relative grid gap-12 pb-14 pt-12 sm:pt-16 lg:grid-cols-[1.04fr_.96fr] lg:items-center lg:gap-12 lg:pb-24 lg:pt-20">
        <div class="relative z-10">
            <span class="eyebrow reveal"><?= icon('compass', 'h-3.5 w-3.5') ?> <?= esc(site_setting('hero_eyebrow', 'Outdoor Event & Adventure')) ?></span>

            <h1 class="reveal reveal-delay-1 mt-6 text-balance font-display text-[3.25rem] font-medium leading-[0.95] tracking-[-0.05em] text-forest-950 sm:text-[4.2rem] lg:text-[4.9rem] xl:text-[5.25rem]">
                <?= esc(site_setting('hero_title', 'Temukan sisi liar')) ?>
                <span class="relative mt-1 block w-fit italic text-forest-700">
                    <?= esc(site_setting('hero_title_accent', 'dalam dirimu.')) ?>
                    <svg class="absolute -bottom-2 left-0 h-3 w-full text-ember-500/75" viewBox="0 0 360 18" fill="none" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M2 13.5c74-10 160-11 245-5 40 3 74 1 111-2" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                </span>
            </h1>

            <p class="reveal reveal-delay-2 mt-7 max-w-lg text-pretty text-sm leading-7 text-stone-500 sm:text-[15px] sm:leading-8">
                <?= esc(site_setting('hero_subtitle')) ?>
            </p>

            <div class="reveal reveal-delay-2 mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="<?= site_url('event') ?>" class="btn btn-primary group">
                    Jelajahi event
                    <span class="grid h-5 w-5 place-items-center rounded-full bg-white/10 transition-transform duration-300 group-hover:translate-x-1">
                        <?= icon('arrow-right', 'h-3 w-3') ?>
                    </span>
                </a>
                <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                    <?= icon('whatsapp', 'h-4 w-4') ?>
                    Konsultasi gratis
                </a>
            </div>

            <div class="reveal reveal-delay-3 mt-9 flex flex-wrap items-center gap-x-6 gap-y-4">
                <div class="flex items-center">
                    <div class="flex -space-x-2.5">
                        <span class="grid h-9 w-9 place-items-center rounded-full border-2 border-sand-50 bg-forest-200 text-[10px] font-extrabold text-forest-800">RA</span>
                        <span class="grid h-9 w-9 place-items-center rounded-full border-2 border-sand-50 bg-ember-200 text-[10px] font-extrabold text-ember-800">DN</span>
                        <span class="grid h-9 w-9 place-items-center rounded-full border-2 border-sand-50 bg-sand-300 text-[10px] font-extrabold text-stone-700">KA</span>
                        <span class="grid h-9 w-9 place-items-center rounded-full border-2 border-sand-50 bg-forest-900 text-[9px] font-extrabold text-white">+4k</span>
                    </div>
                </div>
                <div>
                    <div class="flex items-center gap-1 text-ember-500">
                        <?php for ($i = 0; $i < 5; $i++) : ?>
                            <?= icon('star', 'h-3.5 w-3.5 fill-current', 1) ?>
                        <?php endfor; ?>
                        <span class="ml-1 text-[11px] font-extrabold text-forest-950"><?= esc(site_setting('stat_rating', '4.9')) ?>/5</span>
                    </div>
                    <p class="mt-1 text-[11px] font-semibold text-stone-600">
                        Dipercaya <?= esc(site_setting('stat_members', '4.800+')) ?> petualang Indonesia
                    </p>
                </div>
            </div>
        </div>

        <div class="relative z-10 mx-auto w-full max-w-[520px] lg:max-w-none">
            <div class="pointer-events-none absolute -left-8 top-12 hidden h-28 w-28 rounded-full border border-forest-900/10 sm:block"></div>
            <div class="pointer-events-none absolute -right-6 bottom-10 hidden h-48 w-48 rounded-full bg-forest-100/70 blur-2xl sm:block"></div>

            <div class="relative">
                <div class="hero-arch relative overflow-hidden bg-forest-950 p-2 shadow-[0_35px_80px_-40px_rgba(12,46,33,.55)] sm:p-2.5">
                    <div class="hero-arch relative aspect-[4/5] overflow-hidden bg-forest-800">
                        <img src="<?= esc(media_url($heroImage), 'attr') ?>" alt="Petualangan outdoor bersama Apex Event Organizer" class="h-full w-full object-cover" fetchpriority="high">
                        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/85 via-forest-950/5 to-transparent"></div>

                        <span class="badge badge-light absolute left-4 top-24 sm:left-6 sm:top-24">
                            <?= icon('sparkles', 'h-3.5 w-3.5') ?>
                            Curated adventure
                        </span>

                        <div class="absolute inset-x-5 bottom-5 sm:inset-x-6 sm:bottom-6">
                            <div class="flex items-end justify-between gap-4">
                                <div class="text-white">
                                    <span class="flex items-center gap-1.5 text-[10px] font-extrabold uppercase tracking-[0.16em] text-sand-200/70">
                                        <?= icon('map-pin', 'h-3 w-3 text-ember-400') ?>
                                        Petualangan berikutnya
                                    </span>
                                    <?php if ($nextEvent) : ?>
                                        <a href="<?= site_url('event/' . $nextEvent['slug']) ?>" class="mt-2 block max-w-[19rem] font-display text-2xl font-semibold leading-tight tracking-[-0.025em] transition hover:text-sand-200">
                                            <?= esc($nextEvent['title']) ?>
                                        </a>
                                        <p class="mt-2 flex items-center gap-2 text-[11px] font-semibold text-white/60">
                                            <?= icon('calendar', 'h-3.5 w-3.5') ?>
                                            <?= esc(tanggal_range($nextEvent['start_date'], $nextEvent['end_date'])) ?>
                                        </p>
                                    <?php else : ?>
                                        <p class="mt-2 max-w-[18rem] font-display text-2xl font-semibold leading-tight">Jelajahi tempat baru, temukan cerita baru.</p>
                                    <?php endif; ?>
                                </div>
                                <?php if ($nextEvent) : ?>
                                    <a href="<?= esc(whatsapp_event_url($nextEvent), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-ember-600 text-white transition hover:rotate-6 hover:bg-ember-400" aria-label="Tanya jadwal event terdekat via WhatsApp">
                                        <?= icon('arrow-up-right', 'h-5 w-5') ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="absolute -right-2 -top-5 z-20 h-[104px] w-[104px] sm:-right-5 sm:h-28 sm:w-28">
                    <div class="relative grid h-full w-full place-items-center rounded-full border border-forest-900/10 bg-sand-50 shadow-[0_12px_30px_-18px_rgba(18,52,39,.4)]">
                        <svg viewBox="0 0 120 120" class="absolute inset-0 h-full w-full animate-spin text-forest-900 [animation-duration:28s]" aria-hidden="true">
                            <defs>
                                <path id="stamp-path" d="M60,60 m-43,0 a43,43 0 1,1 86,0 a43,43 0 1,1 -86,0"/>
                            </defs>
                            <text fill="currentColor" font-size="9" font-weight="700" letter-spacing="2.2">
                                <textPath href="#stamp-path">EXPLORE • CONNECT • CONQUER • APEX •</textPath>
                            </text>
                        </svg>
                        <span class="grid h-11 w-11 place-items-center rounded-full bg-forest-900 text-sand-50">
                            <?= icon('mountain-snow', 'h-5 w-5') ?>
                        </span>
                    </div>
                </div>

                <div class="absolute -left-5 top-[36%] z-20 hidden w-[185px] rotate-[-3deg] rounded-2xl border-[5px] border-white bg-white shadow-[0_20px_45px_-25px_rgba(8,31,22,.55)] lg:block xl:-left-10">
                    <img src="<?= esc(media_url($heroSecondary), 'attr') ?>" alt="Camping di atas awan" class="aspect-[4/3] w-full rounded-xl object-cover" loading="lazy">
                    <div class="flex items-center justify-between gap-2 px-2 py-2.5">
                        <span class="text-[10px] font-extrabold text-forest-950">Weekend escape</span>
                        <?= icon('heart', 'h-3.5 w-3.5 text-ember-500') ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- ACTIVITY MARQUEE                                             -->
<!-- ============================================================ -->
<div class="relative overflow-hidden border-y border-forest-900/10 bg-sand-100 py-4">
    <div class="marquee gap-0 group hover:[animation-play-state:paused]">
        <?php for ($copy = 0; $copy < 2; $copy++) : ?>
            <div class="flex shrink-0 items-center" <?= $copy === 1 ? 'aria-hidden="true"' : '' ?>>
                <?php foreach ($categoryKeys as $key => $label) : ?>
                    <a href="<?= site_url('event?kategori=' . $key) ?>" class="group/item flex items-center gap-4 px-6 sm:px-8" <?= $copy === 1 ? 'tabindex="-1"' : '' ?>>
                        <span class="text-forest-900/30 transition group-hover/item:text-ember-500"><?= icon($categories[$key]['icon'] ?? 'compass', 'h-5 w-5') ?></span>
                        <span class="text-[12px] font-extrabold uppercase tracking-[0.2em] text-forest-950 transition group-hover/item:text-forest-600"><?= esc($label) ?></span>
                        <span class="h-1 w-1 rounded-full bg-ember-500"></span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endfor; ?>
    </div>
</div>

<!-- ============================================================ -->
<!-- FEATURED EVENTS                                              -->
<!-- ============================================================ -->
<section class="relative bg-sand-50 section-space">
    <div class="container-x">
        <div class="grid gap-6 lg:grid-cols-[1fr_.55fr] lg:items-end">
            <div class="reveal">
                <span class="eyebrow">Pilih petualanganmu</span>
                <h2 class="mt-5 max-w-2xl text-balance heading-lg text-forest-950">
                    Event yang sedang <span class="italic text-forest-600">ramai diburu.</span>
                </h2>
            </div>
            <div class="reveal reveal-delay-1 lg:pb-2">
                <p class="max-w-md text-pretty text-[13px] leading-6 text-stone-500">
                    Dirancang oleh pemandu yang benar-benar mengenal jalurnya. Pilih sesuai ritme dan levelmu — sisanya biar kami yang siapkan.
                </p>
                <a href="<?= site_url('event') ?>" class="link-arrow mt-4">
                    Lihat semua event
                    <?= icon('arrow-right', 'h-4 w-4') ?>
                </a>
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
                <h3 class="mt-4 font-display text-2xl text-forest-950">Event baru segera hadir</h3>
                <p class="mt-2 text-sm text-stone-500">Hubungi kami untuk melihat jadwal private trip yang tersedia.</p>
                <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary mt-6">Tanya jadwal</a>
            </div>
        <?php endif; ?>

        <div class="mt-9 flex justify-center">
            <a href="<?= site_url('event') ?>" class="btn btn-outline">
                Jelajahi semua petualangan
                <?= icon('arrow-right', 'h-4 w-4') ?>
            </a>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- ABOUT                                                        -->
<!-- ============================================================ -->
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
                                <img src="<?= esc(media_url(site_setting('about_image_1') ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="Kebersamaan di api unggun" class="aspect-[3/4] h-full w-full object-cover" loading="lazy">
                            </div>
                            <div class="col-span-2 flex flex-col gap-3 pt-10 sm:gap-4 sm:pt-14">
                                <div class="overflow-hidden rounded-[1.5rem] border border-white/10">
                                    <img src="<?= esc(media_url(site_setting('about_image_2') ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="Pendaki menikmati jalur pegunungan" class="aspect-[3/4] w-full object-cover" loading="lazy">
                                </div>
                                <div class="rounded-[1.5rem] border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm">
                                    <div class="flex items-center gap-2 text-ember-400">
                                        <?php for ($i = 0; $i < 5; $i++) : ?>
                                            <?= icon('star', 'h-3 w-3 fill-current', 1) ?>
                                        <?php endfor; ?>
                                    </div>
                                    <p class="mt-2 font-display text-sm italic leading-snug text-sand-100/90">“Selalu pulang dengan cerita.”</p>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -bottom-7 left-1/2 z-10 grid h-24 w-24 -translate-x-1/2 place-items-center rounded-full border border-white/15 bg-ember-500 text-center text-white shadow-[0_20px_40px_-18px_rgba(230,94,46,.8)] sm:h-28 sm:w-28">
                            <div>
                                <span class="block font-display text-2xl font-bold leading-none sm:text-3xl"><?= esc(site_setting('hero_stat_number', '7+')) ?></span>
                                <span class="mt-1 block text-[7px] font-extrabold uppercase leading-tight tracking-[0.14em] text-white/75 sm:text-[8px]">Tahun<br>berpetualang</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="reveal reveal-delay-1 lg:pl-2">
                    <span class="eyebrow eyebrow-light"><?= esc(site_setting('about_eyebrow', 'Tentang Apex')) ?></span>
                    <h2 class="mt-5 max-w-xl text-balance font-display text-3xl font-medium leading-[1.1] tracking-[-0.03em] text-sand-50 sm:text-4xl lg:text-[2.8rem]">
                        <?= esc(site_setting('about_title', 'Bukan sekadar trip. Ini cara pulang ke diri sendiri.')) ?>
                    </h2>
                    <div class="mt-6 space-y-4 text-pretty text-[13.5px] leading-7 text-sand-200/65 sm:text-sm">
                        <p><?= esc(site_setting('about_text_1')) ?></p>
                        <p><?= esc(site_setting('about_text_2')) ?></p>
                    </div>

                    <div class="mt-8 grid gap-x-5 gap-y-4 sm:grid-cols-2">
                        <?php
                        $values = [
                            ['icon' => 'shield-check', 'title' => 'Aman & terencana'],
                            ['icon' => 'users', 'title' => 'Kelompok kecil'],
                            ['icon' => 'backpack', 'title' => 'Logistik lengkap'],
                            ['icon' => 'leaf', 'title' => 'Menjaga alam'],
                        ];
                        ?>
                        <?php foreach ($values as $value) : ?>
                            <div class="flex items-center gap-3">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-white/10 bg-white/[0.06] text-ember-400">
                                    <?= icon($value['icon'], 'h-3.5 w-3.5') ?>
                                </span>
                                <span class="text-xs font-bold text-sand-100/85"><?= $value['title'] ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="mt-9 flex flex-wrap items-center gap-5">
                        <a href="<?= site_url('tentang') ?>" class="btn btn-light">
                            Kenali cerita kami
                            <?= icon('arrow-up-right', 'h-4 w-4') ?>
                        </a>
                        <p class="text-[11px] font-semibold text-sand-200/45">
                            Sejak 2019 · Yogyakarta
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- CATEGORIES                                                   -->
<!-- ============================================================ -->
<section class="bg-white section-space">
    <div class="container-x">
        <div class="mx-auto max-w-2xl text-center reveal">
            <span class="eyebrow">Ikuti rasa ingin tahu</span>
            <h2 class="mt-5 text-balance heading-lg text-forest-950">
                Satu alam. <span class="italic text-forest-600">Banyak cara menikmatinya.</span>
            </h2>
            <p class="mx-auto mt-4 max-w-lg text-pretty text-[13px] leading-6 text-stone-500">
                Baru pertama kali atau sudah punya jalur favorit, selalu ada cara baru untuk dekat dengan alam.
            </p>
        </div>

        <div class="mt-11 grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3">
            <?php $number = 1; foreach ($categories as $key => $category) : ?>
                <a href="<?= site_url('event?kategori=' . $key) ?>" class="reveal group relative overflow-hidden rounded-[1.5rem] border border-stone-200 bg-sand-50/60 p-6 transition-all duration-500 hover:-translate-y-1 hover:border-forest-900 hover:bg-forest-950 hover:shadow-[0_25px_45px_-30px_rgba(18,52,39,.7)]">
                    <div class="flex items-start justify-between">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-forest-800 shadow-sm transition-all duration-500 group-hover:bg-ember-500 group-hover:text-white">
                            <?= icon($category['icon'], 'h-5 w-5') ?>
                        </span>
                        <span class="font-display text-sm italic text-stone-300 transition group-hover:text-white/25">0<?= $number ?></span>
                    </div>
                    <h3 class="mt-8 font-display text-2xl font-semibold tracking-[-0.02em] text-forest-950 transition group-hover:text-white">
                        <?= esc($categoryKeys[$key] ?? ucfirst($key)) ?>
                    </h3>
                    <div class="mt-2 flex items-end justify-between gap-4">
                        <p class="max-w-[15rem] text-xs leading-5 text-stone-500 transition group-hover:text-sand-200/55">
                            <?= esc($category['description']) ?>
                        </p>
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-stone-300 text-forest-900 transition group-hover:border-white/20 group-hover:bg-white group-hover:text-forest-950">
                            <?= icon('arrow-up-right', 'h-3.5 w-3.5') ?>
                        </span>
                    </div>
                </a>
            <?php $number++; endforeach; ?>
        </div>

        <div class="mt-9 flex items-center justify-center gap-3 text-center text-xs text-stone-500">
            <?= icon('leaf', 'h-4 w-4 text-forest-500') ?>
            Setiap perjalanan Apex membawa prinsip <span class="font-bold text-forest-800">Leave No Trace</span>.
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- STATS + TESTIMONIALS                                         -->
<!-- ============================================================ -->
<section class="relative overflow-hidden bg-sand-100 section-space">
    <div class="pointer-events-none absolute -right-40 top-0 h-[30rem] w-[30rem] rounded-full bg-sand-200/50 blur-3xl"></div>
    <div class="container-x relative">
        <div class="grid grid-cols-2 gap-y-10 border-b border-forest-900/10 pb-12 sm:grid-cols-4 lg:pb-14">
            <?php
            $stats = [
                ['number' => site_setting('stat_events', '180+'), 'label' => 'Perjalanan terselenggara'],
                ['number' => site_setting('stat_members', '4.800+'), 'label' => 'Petualang bahagia'],
                ['number' => site_setting('stat_rating', '4.9'), 'label' => 'Rating kepuasan'],
                ['number' => site_setting('stat_destinations', '32'), 'label' => 'Destinasi dijelajahi'],
            ];
            ?>
            <?php foreach ($stats as $index => $stat) : ?>
                <div class="reveal px-2 text-center <?= $index > 0 ? 'border-l border-forest-900/10' : '' ?>">
                    <span class="block font-display text-4xl font-medium tracking-[-0.04em] text-forest-950 sm:text-5xl"><?= esc($stat['number']) ?></span>
                    <span class="mt-2 block text-[10px] font-bold uppercase tracking-[0.12em] text-stone-500"><?= esc($stat['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-14 grid gap-6 lg:grid-cols-[.7fr_1fr] lg:items-end">
            <div class="reveal">
                <span class="eyebrow">Kata mereka</span>
                <h2 class="mt-5 max-w-md text-balance heading-lg text-forest-950">
                    Pulang bawa cerita, <span class="italic text-forest-600">bukan cuma foto.</span>
                </h2>
            </div>
            <p class="reveal reveal-delay-1 max-w-md text-pretty text-[13px] leading-6 text-stone-500 lg:justify-self-end lg:pb-1">
                Kepercayaan tidak dibangun dari kata-kata. Ia tumbuh dari pengalaman nyata ribuan peserta yang sudah berjalan bersama kami.
            </p>
        </div>

        <div class="mt-9 grid gap-4 md:grid-cols-3">
            <?php
            $testimonials = [
                [
                    'quote' => 'Pertama kali camping dan sama sekali nggak ribet. Tenda, makan, semuanya diurus. Pemandunya sabar dan benar-benar tahu medan.',
                    'name' => 'Dinda Ayu',
                    'meta' => 'Sunrise Camping Sikunir',
                    'initial' => 'DA',
                    'color' => 'bg-forest-100 text-forest-800',
                ],
                [
                    'quote' => 'Rafting tim kantor kami jadi momen paling seru tahun ini. Safety-nya jelas, fasilitatornya hidup, dan semua orang ikut kebawa energi.',
                    'name' => 'Bagas Pratama',
                    'meta' => 'Corporate Team Retreat',
                    'initial' => 'BP',
                    'color' => 'bg-ember-100 text-ember-700',
                ],
                [
                    'quote' => 'Apex bukan cuma membawa kami ke puncak. Tapi juga mengingatkan kenapa kita perlu menjaga jalur dan alam yang kita lewati.',
                    'name' => 'Karina Putri',
                    'meta' => 'Pendakian Gunung Gede',
                    'initial' => 'KP',
                    'color' => 'bg-sand-200 text-stone-700',
                ],
            ];
            ?>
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
                        <span class="grid h-10 w-10 place-items-center rounded-full text-[10px] font-extrabold <?= $testimonial['color'] ?>"><?= $testimonial['initial'] ?></span>
                        <div>
                            <p class="text-xs font-extrabold text-forest-950"><?= esc($testimonial['name']) ?></p>
                            <p class="mt-0.5 text-[10px] font-semibold text-stone-400"><?= esc($testimonial['meta']) ?></p>
                        </div>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- JOURNAL                                                      -->
<!-- ============================================================ -->
<section class="bg-sand-50 section-space">
    <div class="container-x">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end">
            <div class="reveal">
                <span class="eyebrow">Jurnal Apex</span>
                <h2 class="mt-5 text-balance heading-lg text-forest-950">
                    Catatan dari <span class="italic text-forest-600">jalur.</span>
                </h2>
            </div>
            <a href="<?= site_url('artikel') ?>" class="link-arrow reveal reveal-delay-1 shrink-0 sm:pb-2">
                Baca semua jurnal
                <?= icon('arrow-right', 'h-4 w-4') ?>
            </a>
        </div>

        <div class="mt-10 grid gap-x-6 gap-y-10 md:grid-cols-3">
            <?php foreach ($articles as $index => $article) : ?>
                <div class="reveal <?= $index === 1 ? 'reveal-delay-1' : ($index === 2 ? 'reveal-delay-2' : '') ?>">
                    <?= $this->setData(['article' => $article, 'large' => false])->include('partials/article_card', null, false) ?>
                </div>
            <?php endforeach; ?>
            <?php if (! $articles) : ?>
                <div class="col-span-full rounded-3xl border border-dashed border-stone-300 p-10 text-center">
                    <p class="text-sm text-stone-500">Jurnal baru sedang kami siapkan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- GALLERY                                                      -->
<!-- ============================================================ -->
<?php if ($galleryEvents) : ?>
<section class="relative overflow-hidden border-t border-stone-200/70 bg-white py-16 sm:py-20">
    <div class="container-x">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
            <div class="reveal">
                <span class="eyebrow">Sepotong momen</span>
                <h2 class="mt-4 text-balance heading-md text-forest-950">
                    Sebanyak itu cerita, <span class="italic text-forest-600">dalam satu bidikan.</span>
                </h2>
            </div>
            <p class="flex items-center gap-2 text-[11px] font-semibold text-stone-500">
                <?= icon('instagram', 'h-3.5 w-3.5 text-ember-500') ?>
                Ikuti keseharian kami <a href="<?= esc(site_setting('instagram', '#'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="font-extrabold text-forest-800 hover:text-ember-600">@apexeventorganizer</a>
            </p>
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
