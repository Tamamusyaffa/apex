<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$baseUrl   = site_url('portofolio');
$baseQuery = array_filter(['q' => $search], static fn ($value) => $value !== '');
?>
<?= $this->setData([
    'eyebrow'     => 'Portofolio Apex',
    'heading'     => 'Cerita yang sudah <span class="italic text-sand-300">kami wujudkan.</span>',
    'description' => 'Dari pendakian komunitas hingga retreat perusahaan, setiap proyek kami rancang dengan teliti. Lihat beberapa momen dan hasil kerja sama yang pernah kami jalani.',
    'breadcrumbs' => [['label' => 'Portofolio']],
])->include('partials/page_header', null, false) ?>

<section class="bg-sand-50 section-space">
    <div class="container-x">
        <div class="flex flex-col gap-6 border-b border-stone-200 pb-7 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-stone-500">Portofolio kegiatan</p>
                <p class="mt-2 font-display text-2xl text-forest-950">
                    <?= count($portfolios) ?> proyek
                    <span class="font-sans text-sm font-semibold text-stone-400">terdokumentasi di sini</span>
                </p>
            </div>

            <form action="<?= $baseUrl ?>" method="get" class="flex w-full gap-2 lg:max-w-md">
                <?php if ($category !== '') : ?>
                    <input type="hidden" name="kategori" value="<?= esc($category, 'attr') ?>">
                <?php endif; ?>
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-stone-400">
                        <?= icon('search', 'h-4 w-4') ?>
                    </span>
                    <input type="search" name="q" value="<?= esc($search, 'attr') ?>" placeholder="Cari proyek, klien, atau lokasi…" class="form-input pl-11" aria-label="Cari portofolio">
                </div>
                <button type="submit" class="btn btn-primary shrink-0 px-5" aria-label="Cari">
                    <?= icon('search', 'h-4 w-4 sm:hidden') ?>
                    <span class="hidden sm:inline">Cari</span>
                </button>
            </form>
        </div>

        <div class="no-scrollbar mt-6 flex gap-2 overflow-x-auto pb-1">
            <?php
            $allQuery = $baseQuery;
            $allUrl   = $baseUrl . ($allQuery ? '?' . http_build_query($allQuery) : '');
            ?>
            <a href="<?= esc($allUrl, 'attr') ?>" class="filter-pill <?= $category === '' ? 'is-active' : '' ?>">
                <?= icon('briefcase', 'h-3.5 w-3.5') ?>
                Semua proyek
            </a>
            <?php foreach ($categories as $key => $label) : ?>
                <?php
                $query = array_merge($baseQuery, ['kategori' => $key]);
                $url   = $baseUrl . '?' . http_build_query($query);
                ?>
                <a href="<?= esc($url, 'attr') ?>" class="filter-pill <?= $category === $key ? 'is-active' : '' ?>">
                    <?= esc($label) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if ($search !== '' || $category !== '') : ?>
            <div class="mt-6 flex flex-wrap items-center gap-2 text-xs text-stone-500">
                <span>Hasil untuk:</span>
                <?php if ($search !== '') : ?>
                    <span class="rounded-full bg-white px-3 py-1.5 font-bold text-forest-900">“<?= esc($search) ?>”</span>
                <?php endif; ?>
                <?php if ($category !== '') : ?>
                    <span class="rounded-full bg-white px-3 py-1.5 font-bold text-forest-900"><?= esc($categories[$category]) ?></span>
                <?php endif; ?>
                <a href="<?= $baseUrl ?>" class="ml-1 inline-flex items-center gap-1 font-bold text-ember-600 hover:text-ember-700">
                    <?= icon('x', 'h-3 w-3') ?> Reset
                </a>
            </div>
        <?php endif; ?>

        <?php if ($portfolios) : ?>
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($portfolios as $index => $portfolio) : ?>
                    <div class="reveal <?= $index % 3 === 1 ? 'reveal-delay-1' : ($index % 3 === 2 ? 'reveal-delay-2' : '') ?>">
                        <?= $this->setData(['portfolio' => $portfolio])->include('partials/portfolio_card', null, false) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-12">
                <?= $pager->links('portfolios', 'apex') ?>
            </div>
        <?php else : ?>
            <div class="mx-auto mt-12 max-w-xl rounded-[2rem] border border-dashed border-stone-300 bg-white px-8 py-14 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-sand-100 text-forest-700">
                    <?= icon('briefcase', 'h-7 w-7') ?>
                </span>
                <h2 class="mt-5 font-display text-2xl text-forest-950">Belum ada portofolio yang cocok</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-stone-500">
                    Coba kata kunci atau kategori lain. Ingin tahu apakah Apex pernah menangani acara seperti milikmu? Hubungi kami langsung.
                </p>
                <div class="mt-7 flex flex-col justify-center gap-2.5 sm:flex-row">
                    <a href="<?= $baseUrl ?>" class="btn btn-outline">Reset filter</a>
                    <a href="<?= esc(whatsapp_url('Halo Apex! Saya ingin bertanya tentang pengalaman Apex menangani acara/komunitas.'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
                        <?= icon('whatsapp', 'h-4 w-4') ?> Tanya tim Apex
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="bg-sand-100">
    <div class="container-x py-14 sm:py-16">
        <div class="relative overflow-hidden rounded-[2rem] bg-forest-950 px-6 py-10 text-white sm:px-10 lg:flex lg:items-center lg:justify-between lg:px-12">
            <div class="pointer-events-none absolute inset-0 topo-pattern opacity-70"></div>
            <div class="relative max-w-xl">
                <span class="eyebrow eyebrow-light">Proyek berikutnya</span>
                <h2 class="mt-4 font-display text-3xl font-medium tracking-[-0.03em] sm:text-4xl">Ingin acara tim atau komunitasmu <span class="italic text-sand-300">jadi cerita berikutnya?</span></h2>
                <p class="mt-3 text-sm leading-6 text-sand-200/60">Ceritakan jumlah peserta, tanggal, dan konsep acaranya. Kami bantu susun rencana dan estimasi budget-nya.</p>
            </div>
            <a href="<?= esc(whatsapp_url('Halo Apex! Saya ingin konsultasi untuk acara komunitas atau perusahaan.'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-accent relative mt-6 lg:mt-0">
                <?= icon('whatsapp', 'h-4 w-4') ?>
                Diskusikan acaramu
            </a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
