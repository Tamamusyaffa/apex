<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$articleUrl = site_url('artikel/' . $article['slug']);
$shareText  = rawurlencode($article['title'] . ' — ' . $articleUrl);
$initials   = strtoupper(substr($article['author'], 0, 1));
$words      = str_word_count(strip_tags((string) $article['content']));
?>
<section class="relative overflow-hidden bg-sand-50 pb-10 pt-10 sm:pb-14 sm:pt-14">
    <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-gradient-to-b from-sand-100 to-transparent"></div>
    <div class="pointer-events-none absolute right-0 top-20 hidden h-[420px] w-1/2 topo-pattern opacity-60 lg:block"></div>
    <div class="container-x relative">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center justify-center gap-2 text-[11px] font-bold text-stone-400">
            <a href="<?= site_url('/') ?>" class="transition hover:text-forest-950">Beranda</a>
            <?= icon('chevron-right', 'h-3 w-3 text-stone-300') ?>
            <a href="<?= site_url('artikel') ?>" class="transition hover:text-forest-950">Jurnal</a>
            <?= icon('chevron-right', 'h-3 w-3 text-stone-300') ?>
            <span class="max-w-[12rem] truncate text-stone-500 sm:max-w-none"><?= esc(article_category_label($article['category'])) ?></span>
        </nav>

        <div class="mx-auto mt-8 max-w-4xl text-center">
            <span class="badge badge-forest"><?= esc($categoryLabel) ?></span>
            <h1 class="mt-5 text-balance font-display text-[2.35rem] font-medium leading-[1.03] tracking-[-0.04em] text-forest-950 sm:text-5xl lg:text-[3.7rem]">
                <?= esc($article['title']) ?>
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-pretty text-[13px] leading-6 text-stone-500 sm:text-sm sm:leading-7">
                <?= esc($article['excerpt'] ?: excerpt($article['content'], 200)) ?>
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-x-5 gap-y-3 text-[11px] font-semibold text-stone-400">
                <span class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-forest-900 text-[10px] font-extrabold text-white"><?= esc($initials) ?></span>
                    <span class="text-stone-600">Oleh <strong class="font-extrabold text-forest-950"><?= esc($article['author']) ?></strong></span>
                </span>
                <span class="h-3 w-px bg-stone-300"></span>
                <time datetime="<?= date('Y-m-d', strtotime($article['published_at'])) ?>" class="flex items-center gap-1.5"><?= icon('calendar', 'h-3.5 w-3.5 text-ember-500') ?> <?= tanggal_id($article['published_at'], true) ?></time>
                <span class="hidden h-3 w-px bg-stone-300 sm:block"></span>
                <span class="flex items-center gap-1.5"><?= icon('clock', 'h-3.5 w-3.5 text-ember-500') ?> <?= esc(reading_time($article['content'])) ?></span>
            </div>
        </div>

        <div class="mx-auto mt-10 max-w-5xl overflow-hidden rounded-[1.5rem] border-[5px] border-white bg-forest-900 shadow-[0_30px_65px_-50px_rgba(8,31,22,.6)] sm:rounded-[2rem] sm:border-8">
            <img src="<?= esc(media_url($article['image'] ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="<?= esc($article['title']) ?>" class="aspect-[16/9] w-full object-cover" fetchpriority="high">
        </div>
    </div>
</section>

<section class="bg-sand-50 pb-20 sm:pb-24">
    <div class="container-x grid justify-center gap-10 lg:grid-cols-[64px_minmax(0,720px)] lg:gap-12">
        <aside class="hidden pt-2 lg:block">
            <div class="sticky top-32 flex flex-col items-center gap-2">
                <span class="mb-2 text-[8px] font-extrabold uppercase tracking-[0.14em] text-stone-400 [writing-mode:vertical-rl]">Bagikan</span>
                <a href="https://wa.me/?text=<?= $shareText ?>" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-full border border-stone-300 text-stone-400 transition hover:border-forest-900 hover:bg-forest-900 hover:text-white" aria-label="Bagikan ke WhatsApp"><?= icon('whatsapp', 'h-4 w-4') ?></a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($articleUrl) ?>" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-full border border-stone-300 text-stone-400 transition hover:border-forest-900 hover:bg-forest-900 hover:text-white" aria-label="Bagikan ke Facebook"><?= icon('facebook', 'h-4 w-4') ?></a>
                <a href="mailto:?subject=<?= rawurlencode($article['title']) ?>&body=<?= $shareText ?>" class="grid h-9 w-9 place-items-center rounded-full border border-stone-300 text-stone-400 transition hover:border-forest-900 hover:bg-forest-900 hover:text-white" aria-label="Bagikan lewat email"><?= icon('mail', 'h-4 w-4') ?></a>
            </div>
        </aside>

        <div>
            <article class="rich-content">
                <?= $article['content'] ?>
            </article>

            <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-y border-stone-200 py-5">
                <div class="flex items-center gap-2">
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-stone-400">Topik</span>
                    <a href="<?= site_url('artikel?kategori=' . $article['category']) ?>" class="badge badge-sand transition hover:bg-forest-100 hover:text-forest-800"><?= esc($categoryLabel) ?></a>
                </div>
                <div class="flex items-center gap-2 lg:hidden">
                    <span class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-stone-400">Bagikan</span>
                    <a href="https://wa.me/?text=<?= $shareText ?>" target="_blank" rel="noopener noreferrer" class="grid h-8 w-8 place-items-center rounded-full border border-stone-300 text-stone-400 hover:text-forest-900" aria-label="Bagikan ke WhatsApp"><?= icon('whatsapp', 'h-3.5 w-3.5') ?></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?= rawurlencode($articleUrl) ?>" target="_blank" rel="noopener noreferrer" class="grid h-8 w-8 place-items-center rounded-full border border-stone-300 text-stone-400 hover:text-forest-900" aria-label="Bagikan ke Facebook"><?= icon('facebook', 'h-3.5 w-3.5') ?></a>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-4 rounded-[1.5rem] border border-stone-200 bg-white p-5 sm:flex-row sm:items-center">
                <span class="grid h-14 w-14 shrink-0 place-items-center rounded-full bg-forest-100 font-display text-xl font-bold text-forest-800"><?= esc($initials) ?></span>
                <div class="flex-1">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.16em] text-stone-400">Ditulis oleh</p>
                    <p class="mt-1 font-display text-lg font-semibold text-forest-950"><?= esc($article['author']) ?></p>
                    <p class="mt-1 text-[11px] leading-5 text-stone-500">Bagian dari tim Apex yang percaya bahwa cerita terbaik lahir saat kita berani keluar dan menjelajah.</p>
                </div>
                <a href="<?= site_url('artikel') ?>" class="link-arrow shrink-0 text-xs">Semua jurnal <?= icon('arrow-right', 'h-3.5 w-3.5') ?></a>
            </div>

            <div class="relative mt-8 overflow-hidden rounded-[1.5rem] bg-forest-950 p-7 text-white sm:p-8">
                <div class="pointer-events-none absolute -right-10 -top-10 h-40 w-40 rounded-full border border-white/10"></div>
                <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[9px] font-extrabold uppercase tracking-[0.18em] text-ember-400">Langkah berikutnya</p>
                        <h2 class="mt-2 max-w-sm font-display text-2xl font-medium leading-tight">Sudah siap membuat cerita versimu sendiri?</h2>
                    </div>
                    <a href="<?= site_url('event') ?>" class="btn btn-accent shrink-0">Cari event <?= icon('arrow-up-right', 'h-4 w-4') ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($related) : ?>
<section class="border-t border-stone-200 bg-white section-space">
    <div class="container-x">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
            <div>
                <span class="eyebrow">Bacaan selanjutnya</span>
                <h2 class="mt-4 heading-md text-forest-950">Masih ingin <span class="italic text-forest-600">menjelajah?</span></h2>
            </div>
            <a href="<?= site_url('artikel') ?>" class="link-arrow shrink-0">Semua jurnal <?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>
        <div class="mt-9 grid gap-x-6 gap-y-10 md:grid-cols-3">
            <?php foreach ($related as $relatedArticle) : ?>
                <?= $this->setData(['article' => $relatedArticle, 'large' => false])->include('partials/article_card', null, false) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $article['title'],
    'description' => $article['meta_description'] ?: excerpt($article['excerpt'] ?: $article['content'], 200),
    'image' => media_url($article['image']),
    'datePublished' => date('c', strtotime($article['published_at'])),
    'dateModified' => date('c', strtotime($article['updated_at'] ?? $article['published_at'])),
    'author' => ['@type' => 'Person', 'name' => $article['author']],
    'publisher' => ['@type' => 'Organization', 'name' => site_setting('site_name', 'Apex Event Organizer')],
    'mainEntityOfPage' => $articleUrl,
    'wordCount' => $words,
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
</script>
<?= $this->endSection() ?>
