<?php
/**
 * @var string      $name
 * @var string|null $current
 * @var string      $label
 * @var string      $help
 * @var string|null $removeName
 */
$previewId    = 'preview-' . preg_replace('/[^a-z0-9_-]/i', '-', $name);
$current      = $current ?? '';
$previewClass = $previewClass ?? '';
$previewAspect = $previewAspect ?? 'aspect-[16/9]';
?>
<div class="rounded-xl border border-stone-200 bg-white p-4">
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-[11px] font-extrabold text-stone-700"><?= esc($label) ?></p>
            <p class="mt-0.5 text-[9px] leading-4 text-stone-400"><?= esc($help) ?></p>
        </div>
    </div>
    <div class="mt-3 overflow-hidden rounded-lg border border-stone-200 bg-stone-100">
        <img id="<?= esc($previewId, 'attr') ?>" src="<?= esc(media_url($current ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="Preview <?= esc($label, 'attr') ?>" class="<?= esc($previewAspect) ?> w-full object-cover <?= esc($previewClass) ?>">
    </div>
    <div class="mt-3 flex flex-wrap items-center gap-3">
        <label class="admin-btn admin-btn-muted cursor-pointer">
            <input type="file" name="<?= esc($name, 'attr') ?>" accept="image/jpeg,image/png,image/webp,image/gif" class="sr-only" data-image-input data-preview-target="#<?= esc($previewId, 'attr') ?>">
            <?= icon('upload', 'h-3.5 w-3.5') ?>
            Pilih gambar
        </label>
        <span class="max-w-[220px] truncate text-[9px] font-semibold text-stone-400" data-file-name></span>
        <?php if ($current && $removeName) : ?>
            <label class="ml-auto flex cursor-pointer items-center gap-1.5 text-[9px] font-bold text-red-400 hover:text-red-600">
                <input type="checkbox" name="<?= esc($removeName, 'attr') ?>" value="1" class="h-3 w-3 accent-red-500">
                Hapus gambar
            </label>
        <?php endif; ?>
    </div>
</div>
