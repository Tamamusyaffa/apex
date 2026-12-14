<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$baseQuery = array_filter(['q' => $search], static fn ($value) => $value !== '');
$baseUrl   = site_url('event');
?>
<?= $this->setData([
    'eyebrow'     => 'Open trip & adventure',
    'heading'     => 'Pilih jalurmu, <span class="italic text-sand-300">mulai langkahmu.</span>',
    'description' => 'Dari sunrise di atas awan sampai derasnya sungai — setiap trip dirancang dengan pemandu lokal, logistik matang, dan ruang untuk menikmati momen.',
    'breadcrumbs' => [['label' => 'Event']],
])->include('partials/page_header', null, false) ?>

<section class="bg-sand-50 section-space">
    <div class="container-x">
        <div class="flex flex-col gap-6 border-b border-stone-200 pb-7 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[0.16em] text-stone-400">Temukan petualangan</p>
                <p class="mt-2 font-display text-2xl text-forest-950">
                    <?= count($events) ?> event
                    <span class="font-sans text-sm font-semibold text-stone-400">siap menyambutmu</span>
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
                    <input type="search" name="q" value="<?= esc($search, 'attr') ?>" placeholder="Cari destinasi atau event…" class="form-input pl-11" aria-label="Cari event">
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
                <?= icon('compass', 'h-3.5 w-3.5') ?>
                Semua
            </a>
            <?php foreach ($categories as $key => $label) : ?>
                <?php
                $query = array_merge($baseQuery, ['kategori' => $key]);
                $url   = $baseUrl . '?' . http_build_query($query);
                ?>
                <a href="<?= esc($url, 'attr') ?>" class="filter-pill <?= $category === $key ? 'is-active' : '' ?>">
                    <?= icon(event_category_icon($key), 'h-3.5 w-3.5') ?>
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

        <?php if ($events) : ?>
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <?php foreach ($events as $index => $event) : ?>
                    <div class="reveal <?= $index % 3 === 1 ? 'reveal-delay-1' : ($index % 3 === 2 ? 'reveal-delay-2' : '') ?>">
                        <?= $this->setData(['event' => $event])->include('partials/event_card', null, false) ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-12">
                <?= $pager->links('events', 'apex') ?>
            </div>
        <?php else : ?>
            <div class="mx-auto mt-12 max-w-xl rounded-[2rem] border border-dashed border-stone-300 bg-white px-8 py-14 text-center">
                <span class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-sand-100 text-forest-700">
                    <?= icon('compass', 'h-7 w-7') ?>
                </span>
                <h2 class="mt-5 font-display text-2xl text-forest-950">Belum ada event yang cocok</h2>
                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-stone-500">
                    Coba kata kunci lain atau ceritakan rencanamu. Kami bisa membantu menyusun private trip yang sesuai.
                </p>
                <div class="mt-7 flex flex-col justify-center gap-2.5 sm:flex-row">
                    <a href="<?= $baseUrl ?>" class="btn btn-outline">Reset filter</a>
                    <a href="<?= esc(whatsapp_url('Halo Apex! Saya ingin bertanya tentang private trip.'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp">
                        <?= icon('whatsapp', 'h-4 w-4') ?> Tanya private trip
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
                <span class="eyebrow eyebrow-light">Tidak menemukan yang pas?</span>
                <h2 class="mt-4 font-display text-3xl font-medium tracking-[-0.03em] sm:text-4xl">Kami bisa rancang <span class="italic text-sand-300">trip khusus untukmu.</span></h2>
                <p class="mt-3 text-sm leading-6 text-sand-200/60">Keluarga, komunitas, atau tim kantor — ceritakan kebutuhanmu, kami susun itinerary dan budget-nya.</p>
            </div>
            <a href="<?= esc(whatsapp_url('Halo Apex! Saya ingin konsultasi untuk private trip / custom trip.'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-accent relative mt-6 lg:mt-0">
                <?= icon('whatsapp', 'h-4 w-4') ?>
                Konsultasi sekarang
            </a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
