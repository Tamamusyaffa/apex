<?php
$announcement = cms_setting('announcement_text');
$topLocation  = cms_setting('topbar_location');
$socials      = array_filter([
    'instagram' => site_setting('instagram'),
    'facebook'  => site_setting('facebook'),
    'youtube'   => site_setting('youtube'),
    'tiktok'    => site_setting('tiktok'),
]);
?>
<?php if ($announcement !== '') : ?>
<div class="relative z-50 bg-forest-950 text-sand-100">
    <div class="container-x flex h-10 items-center justify-between gap-4">
        <a href="<?= esc(site_url('event'), 'attr') ?>" class="flex min-w-0 items-center gap-2.5 text-[10px] font-bold tracking-wide text-sand-100/90 transition hover:text-white sm:text-[11px]">
            <?= icon('sparkles', 'h-3.5 w-3.5 shrink-0 text-ember-400') ?>
            <span class="truncate"><?= esc($announcement) ?></span>
            <?= icon('arrow-right', 'hidden h-3 w-3 shrink-0 sm:block') ?>
        </a>
        <div class="hidden items-center gap-4 text-[10px] font-bold uppercase tracking-[0.14em] text-sand-200/60 md:flex">
            <?php if ($topLocation !== '') : ?>
                <span class="flex items-center gap-1.5">
                    <?= icon('map-pin', 'h-3 w-3') ?>
                    <?= esc($topLocation) ?>
                </span>
            <?php endif; ?>
            <?php if ($topLocation !== '' && $socials) : ?>
                <span class="h-3 w-px bg-white/15"></span>
            <?php endif; ?>
            <div class="flex items-center gap-3">
                <?php foreach ($socials as $name => $url) : ?>
                    <a href="<?= esc($url, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="transition hover:text-white" aria-label="<?= esc(ucfirst($name)) ?>">
                        <?= icon($name, 'h-3.5 w-3.5') ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
