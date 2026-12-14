<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$aboutImage = $page['image'] ?: 'assets/img/placeholder.svg';
$stats = [
    ['number' => site_setting('stat_events', '180+'), 'label' => 'Trip terselenggara'],
    ['number' => site_setting('stat_members', '4.800+'), 'label' => 'Peserta berpetualang'],
    ['number' => site_setting('stat_rating', '4.9'), 'label' => 'Rating rata-rata'],
    ['number' => site_setting('stat_destinations', '32'), 'label' => 'Destinasi dijelajahi'],
];
?>
<section class="relative overflow-hidden bg-sand-50 pb-16 pt-10 sm:pb-20 sm:pt-14 lg:pb-24">
    <div class="pointer-events-none absolute -right-40 top-0 h-[34rem] w-[34rem] rounded-full bg-sand-200/60 blur-3xl"></div>
    <div class="pointer-events-none absolute right-0 top-0 hidden h-full w-1/2 topo-pattern opacity-60 lg:block"></div>

    <div class="container-x relative">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[11px] font-bold text-stone-400">
            <a href="<?= site_url('/') ?>" class="transition hover:text-forest-950">Beranda</a>
            <?= icon('chevron-right', 'h-3 w-3 text-stone-300') ?>
            <span class="text-stone-500"><?= esc($page['title']) ?></span>
        </nav>

        <div class="mt-9 grid items-center gap-12 lg:grid-cols-[1.02fr_.98fr] lg:gap-16">
            <div>
                <span class="eyebrow reveal">Tentang Apex</span>
                <h1 class="reveal reveal-delay-1 mt-5 text-balance font-display text-[2.8rem] font-medium leading-[0.97] tracking-[-0.045em] text-forest-950 sm:text-[3.8rem] lg:text-[4.5rem]">
                    Petualangan yang <span class="italic text-forest-600">dibuat dengan hati.</span>
                </h1>
                <p class="reveal reveal-delay-2 mt-6 max-w-xl text-pretty text-sm leading-7 text-stone-500 sm:text-[15px] sm:leading-8">
                    <?= esc($page['excerpt'] ?: 'Kami percaya bahwa setiap orang membutuhkan ruang untuk keluar dari rutinitas, bergerak, dan kembali merasa hidup.') ?>
                </p>

                <div class="reveal reveal-delay-3 mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="<?= site_url('event') ?>" class="btn btn-primary">Lihat petualangan kami <?= icon('arrow-right', 'h-4 w-4') ?></a>
                    <a href="<?= esc(whatsapp_url('Halo Apex! Saya ingin mengenal lebih jauh tentang tim dan trip Apex.'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline">
                        <?= icon('whatsapp', 'h-4 w-4') ?> Sapa tim kami
                    </a>
                </div>

                <div class="reveal reveal-delay-3 mt-9 flex items-center gap-4">
                    <div class="flex -space-x-2.5">
                        <span class="grid h-9 w-9 place-items-center rounded-full border-2 border-sand-50 bg-forest-200 text-[9px] font-extrabold text-forest-800">AR</span>
                        <span class="grid h-9 w-9 place-items-center rounded-full border-2 border-sand-50 bg-ember-200 text-[9px] font-extrabold text-ember-800">MA</span>
                        <span class="grid h-9 w-9 place-items-center rounded-full border-2 border-sand-50 bg-sand-300 text-[9px] font-extrabold text-stone-700">BS</span>
                    </div>
                    <p class="text-[11px] leading-5 text-stone-500">
                        <span class="font-extrabold text-forest-950">Orang-orang di balik jalur.</span><br>
                        Pemandu, porter, dan tim operasional yang percaya pada kekuatan alam.
                    </p>
                </div>
            </div>

            <div class="reveal reveal-delay-1">
                <div class="relative mx-auto max-w-lg lg:ml-auto lg:mr-0">
                    <div class="absolute -inset-3 rotate-2 rounded-[2.5rem] border border-forest-900/10"></div>
                    <div class="relative overflow-hidden rounded-[2rem] bg-forest-900 shadow-[0_30px_70px_-45px_rgba(8,31,22,.6)]">
                        <img src="<?= esc(media_url($aboutImage), 'attr') ?>" alt="Tim dan peserta Apex Event Organizer" class="aspect-[4/5] w-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/75 via-transparent to-transparent"></div>
                        <div class="absolute inset-x-5 bottom-5 rounded-2xl border border-white/10 bg-white/[0.08] p-5 text-white backdrop-blur-md">
                            <div class="flex items-center gap-2 text-ember-400">
                                <?php for ($i = 0; $i < 5; $i++) : ?><?= icon('star', 'h-3 w-3 fill-current', 1) ?><?php endfor; ?>
                            </div>
                            <p class="mt-2 font-display text-lg italic leading-snug text-sand-50">“Selalu pulang dengan cerita baru.”</p>
                            <p class="mt-2 text-[9px] font-extrabold uppercase tracking-[0.16em] text-sand-200/50">Filosofi Apex sejak 2019</p>
                        </div>
                    </div>
                    <div class="absolute -left-5 top-7 grid h-24 w-24 -rotate-6 place-items-center rounded-full bg-ember-600 text-center text-white shadow-[0_20px_40px_-18px_rgba(230,94,46,.8)] sm:-left-8 sm:h-28 sm:w-28">
                        <div>
                            <span class="block font-display text-2xl font-bold leading-none sm:text-3xl"><?= esc(site_setting('hero_stat_number', '7+')) ?></span>
                            <span class="mt-1 block text-[7px] font-extrabold uppercase leading-tight tracking-[0.14em] text-white/75 sm:text-[8px]">Tahun<br>berpetualang</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-16 grid grid-cols-2 gap-y-8 border-y border-forest-900/10 py-9 sm:grid-cols-4 lg:mt-20">
            <?php foreach ($stats as $index => $stat) : ?>
                <div class="text-center <?= $index > 0 ? 'border-l border-forest-900/10' : '' ?>">
                    <span class="block font-display text-3xl font-medium tracking-[-0.04em] text-forest-950 sm:text-4xl"><?= esc($stat['number']) ?></span>
                    <span class="mt-1.5 block text-[9px] font-extrabold uppercase tracking-[0.12em] text-stone-400"><?= esc($stat['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-white section-space">
    <div class="container-x grid gap-12 lg:grid-cols-[.7fr_1.3fr] lg:gap-20">
        <aside class="lg:sticky lg:top-32 lg:h-fit">
            <span class="eyebrow">Cerita kami</span>
            <h2 class="mt-5 text-balance font-display text-3xl font-medium leading-[1.1] tracking-[-0.03em] text-forest-950 sm:text-4xl">
                Alam yang sama, <span class="italic text-forest-600">sudut pandang yang baru.</span>
            </h2>
            <p class="mt-4 text-[13px] leading-6 text-stone-500">
                Apex dimulai dari obrolan sederhana di tepi jalur: bagaimana kalau lebih banyak orang bisa merasakan hal baik yang kita rasakan di sini?
            </p>
            <div class="mt-7 flex items-center gap-3 rounded-2xl bg-sand-50 p-4">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-forest-900 text-sand-50"><?= icon('mountain-snow', 'h-4.5 w-4.5') ?></span>
                <p class="text-[11px] font-bold leading-5 text-stone-600">Dibangun oleh orang-orang yang mencintai jalur dan ceritanya.</p>
            </div>
        </aside>

        <article class="rich-content">
            <?= $page['content'] ?>
        </article>
    </div>
</section>

<section class="bg-sand-100 section-space">
    <div class="container-x">
        <div class="mx-auto max-w-2xl text-center reveal">
            <span class="eyebrow">Cara kami bekerja</span>
            <h2 class="mt-5 heading-lg text-forest-950">Detail kecil, <span class="italic text-forest-600">perbedaan besar.</span></h2>
            <p class="mx-auto mt-4 max-w-lg text-[13px] leading-6 text-stone-500">Petualangan yang baik tidak terjadi kebetulan. Ini empat hal yang selalu kami pegang.</p>
        </div>

        <div class="mt-11 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <?php
            $principles = [
                ['number' => '01', 'icon' => 'route', 'title' => 'Rencanakan dengan benar', 'text' => 'Setiap jalur, cuaca, dan kebutuhan peserta kami pertimbangkan sebelum berangkat.'],
                ['number' => '02', 'icon' => 'shield-check', 'title' => 'Utamakan keselamatan', 'text' => 'Pemandu bersertifikat, perlengkapan terawat, dan keputusan lapangan yang tidak terburu-buru.'],
                ['number' => '03', 'icon' => 'users', 'title' => 'Jaga kenyamanan', 'text' => 'Kelompok kecil dan ritme yang manusiawi agar semua bisa menikmati perjalanan.'],
                ['number' => '04', 'icon' => 'leaf', 'title' => 'Tinggalkan jejak baik', 'text' => 'Prinsip Leave No Trace dan dukungan pada pemandu serta penyedia lokal.'],
            ];
            ?>
            <?php foreach ($principles as $index => $principle) : ?>
                <div class="reveal <?= $index === 1 ? 'reveal-delay-1' : ($index === 2 ? 'reveal-delay-2' : ($index === 3 ? 'reveal-delay-3' : '')) ?> flex h-full flex-col rounded-[1.5rem] border border-stone-200/80 bg-white p-6">
                    <div class="flex items-start justify-between">
                        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-forest-100 text-forest-800"><?= icon($principle['icon'], 'h-5 w-5') ?></span>
                        <span class="font-display text-sm italic text-stone-300"><?= $principle['number'] ?></span>
                    </div>
                    <h3 class="mt-7 font-display text-xl font-semibold tracking-[-0.02em] text-forest-950"><?= $principle['title'] ?></h3>
                    <p class="mt-2 text-[12px] leading-5 text-stone-500"><?= $principle['text'] ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="bg-sand-50">
    <div class="container-x py-14 sm:py-16">
        <div class="relative overflow-hidden rounded-[2rem] bg-forest-950 px-6 py-12 text-center text-sand-50 sm:px-10 lg:px-14 lg:text-left">
            <div class="pointer-events-none absolute inset-0 topo-pattern opacity-70"></div>
            <div class="relative lg:flex lg:items-center lg:justify-between">
                <div>
                    <span class="eyebrow eyebrow-light">Mari berkenalan</span>
                    <h2 class="mt-4 font-display text-3xl font-medium tracking-[-0.03em] sm:text-4xl">Ceritakan petualangan <span class="italic text-sand-300">versimu.</span></h2>
                    <p class="mt-3 max-w-lg text-sm leading-6 text-sand-200/60">Apakah kamu ingin ikut open trip, private trip keluarga, atau membawa tim kantor? Kami siap mendengar.</p>
                </div>
                <div class="mt-7 flex flex-col justify-center gap-2.5 sm:flex-row lg:mt-0">
                    <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-accent"><?= icon('whatsapp', 'h-4 w-4') ?> WhatsApp kami</a>
                    <a href="<?= site_url('kontak') ?>" class="btn border border-white/20 text-white hover:border-white hover:bg-white hover:text-forest-950">Halaman kontak</a>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
