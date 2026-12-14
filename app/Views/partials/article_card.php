<?php
$large = $large ?? false;
$image = $article['image'] ?: 'assets/img/placeholder.svg';
$articleUrl = site_url('artikel/' . $article['slug']);
?>
<article class="article-card group reveal <?= $large ? 'lg:col-span-2' : '' ?>">
    <a href="<?= $articleUrl ?>" class="article-card-image <?= $large ? 'lg:aspect-[16/8]' : '' ?>">
        <img src="<?= esc(media_url($image), 'attr') ?>" alt="<?= esc($article['title']) ?>" loading="lazy" decoding="async">
        <div class="absolute inset-0 bg-gradient-to-t from-forest-950/30 to-transparent"></div>
        <span class="badge badge-light absolute left-4 top-4">
            <?= esc(article_category_label($article['category'])) ?>
        </span>
    </a>
    <div class="flex flex-1 flex-col">
        <div class="flex items-center gap-3 text-[10px] font-bold uppercase tracking-[0.1em] text-stone-400">
            <time datetime="<?= esc(date('Y-m-d', strtotime($article['published_at']))) ?>"><?= esc(tanggal_id($article['published_at'])) ?></time>
            <span class="h-1 w-1 rounded-full bg-ember-500"></span>
            <span><?= esc(reading_time($article['content'])) ?></span>
        </div>
        <h3 class="mt-3 text-pretty font-display <?= $large ? 'text-2xl sm:text-3xl' : 'text-xl sm:text-[1.4rem]' ?> font-semibold leading-[1.22] tracking-[-0.02em] text-forest-950 transition-colors group-hover:text-forest-700">
            <a href="<?= $articleUrl ?>"><?= esc($article['title']) ?></a>
        </h3>
        <p class="mt-2.5 line-clamp-2 text-[13px] leading-6 text-stone-500">
            <?= esc(excerpt($article['excerpt'] ?: $article['content'], $large ? 170 : 125)) ?>
        </p>
        <div class="mt-4 flex items-center justify-between pt-1">
            <span class="text-[11px] font-bold text-stone-500">Oleh <?= esc($article['author']) ?></span>
            <a href="<?= $articleUrl ?>" class="link-arrow text-xs">
                Baca
                <?= icon('arrow-right', 'h-3.5 w-3.5') ?>
            </a>
        </div>
    </div>
</article>
