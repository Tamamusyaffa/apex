<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$baseUrl = site_url('artikel');
$baseQuery = array_filter(['q' => $search], static fn ($value) => $value !== '');
?>
<?= $this->setData([
    'eyebrow'     => 'Jurnal & panduan',
    'heading'     => 'Catatan kecil dari <span class="italic text-sand-300">hidup di luar.</span>',
    'description' => 'Tips pendakian, panduan destinasi, etika alam, dan cerita dari jalur. Ditulis oleh orang-orang yang benar-benar suka keluar rumah.',
    'breadcrumbs' => [['label' => 'Jurnal']],
])->include('partials/page_header', null, false) ?>

<section class="bg-sand-50 section-space">
    <div class="container-x">
        <div class="flex flex-col gap-6 border-b border-stone-200 pb-7 lg:flex-row lg:items-end lg:justify-between">
            <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1 lg:flex-wrap">
                <?php
                $allQuery = $baseQuery;
                $allUrl   = $baseUrl . ($allQuery ? '?' . http_build_query($allQuery) : '');
                ?>
                <a href="<?= esc($allUrl, 'attr') ?>" class="filter-pill <?= $category === '' ? 'is-active' : '' ?>">
                    <?= icon('newspaper', 'h-3.5 w-3.5') ?>
                    Semua tulisan
                </a>
                <?php foreach ($categories as $key => $label) : ?>
                    <?php
                    $query = array_merge($baseQuery, ['kategori' => $key]);
                    $url   = $baseUrl . '?' . http_build_query($query);
                    ?>
                    <a href="<?= esc($url, 'attr') ?>" class="filter-pill <?= $category === $key ? 'is-active' : '' ?>"><?= esc($label) ?></a>
                <?php endforeach; ?>
            </div>

            <form action="<?= $baseUrl ?>" method="get" class="flex w-full gap-2 lg:max-w-xs">
                <?php if ($category !== '') : ?>
                    <input type="hidden" name="kategori" value="<?= esc($category, 'attr') ?>">
                <?php endif; ?>
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('search', 'h-4 w-4') ?></span>
                    <input type="search" name="q" value="<?= esc($search, 'attr') ?>" placeholder="Cari tulisan…" class="form-input pl-11" aria-label="Cari artikel">
                </div>
                <button type="submit" class="btn btn-primary shrink-0 px-5" aria-label="Cari"><?= icon('search', 'h-4 w-4 sm:hidden') ?><span class="hidden sm:inline">Cari</span></button>
            </form>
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

        <?php if ($articles) : ?>
            <div class="mt-11 grid gap-x-7 gap-y-12 md:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($articles as $index => $article) : ?>
                    <div class="reveal <?= $index === 1 ? 'reveal-delay-1' : ($index === 2 ? 'reveal-delay-2' : '') ?>">
                        <?= $this->setData(['article' => $article, 'large' => $index === 0])->include('partials/article_card', null, false) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-14">
                <?= $pager->links('articles', 'apex') ?>
            </div>
        <?php else : ?>
            <div class="mx-auto mt-12 max-w-xl rounded-[2rem] border border-dashed border-stone-300 bg-white px-8 py-14 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-sand-100 text-forest-700"><?= icon('file-text', 'h-7 w-7') ?></span>
                <h2 class="mt-5 font-display text-2xl text-forest-950">Belum ada tulisan yang cocok</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-stone-500">Coba kata kunci lain, atau kembali ke semua tulisan untuk menjelajah.</p>
                <a href="<?= $baseUrl ?>" class="btn btn-outline mt-7">Lihat semua jurnal</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="bg-white">
    <div class="container-x py-14 sm:py-16">
        <div class="flex flex-col items-start justify-between gap-6 rounded-[2rem] border border-stone-200 bg-sand-50 p-7 sm:flex-row sm:items-center sm:p-9">
            <div class="flex items-start gap-4">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-forest-900 text-sand-50"><?= icon('send', 'h-5 w-5') ?></span>
                <div>
                    <h2 class="font-display text-xl font-semibold text-forest-950">Ada pertanyaan sebelum berangkat?</h2>
                    <p class="mt-1 text-xs leading-5 text-stone-500">Tim kami siap bantu memilih trip dan menjawab pertanyaan teknismu.</p>
                </div>
            </div>
            <a href="<?= esc(whatsapp_url('Halo Apex! Saya sudah membaca jurnal dan ingin bertanya tentang trip.'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp shrink-0">
                <?= icon('whatsapp', 'h-4 w-4') ?> Tanya tim Apex
            </a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
