<?php
/**
 * @var string      $name
 * @var string|null $current
 * @var string      $label
 * @var string      $help
 * @var string|null $removeName
 */
$previewId = 'preview-video-' . preg_replace('/[^a-z0-9_-]/i', '-', $name);
$current   = $current ?? '';
$hasVideo  = $current !== '' && is_file(FCPATH . ltrim($current, '/'));
?>
<div data-video-field class="rounded-xl border border-stone-200 bg-white p-4 sm:col-span-2">
    <div>
        <p class="text-[11px] font-extrabold text-stone-700"><?= esc($label) ?></p>
        <p class="mt-0.5 text-[9px] leading-4 text-stone-400"><?= esc($help) ?></p>
    </div>

    <div class="mt-3 overflow-hidden rounded-lg border border-stone-200 bg-forest-950">
        <video id="<?= esc($previewId, 'attr') ?>" data-video-preview controls muted loop playsinline preload="metadata" class="aspect-video w-full bg-forest-950 object-cover <?= $hasVideo ? '' : 'hidden' ?>"<?= $hasVideo ? ' src="' . esc(media_url($current), 'attr') . '"' : '' ?>></video>
        <div data-video-empty class="flex aspect-video flex-col items-center justify-center gap-2 bg-forest-950 text-sand-200/50 <?= $hasVideo ? 'hidden' : '' ?>">
            <span class="grid h-11 w-11 place-items-center rounded-full border border-white/10 bg-white/[0.06]"><?= icon('play', 'h-5 w-5') ?></span>
            <span class="text-[10px] font-bold">Belum ada video — hero akan memakai poster/gambar cadangan.</span>
        </div>
    </div>

    <div class="mt-3 flex flex-wrap items-center gap-3">
        <label class="admin-btn admin-btn-muted cursor-pointer">
            <input type="file" name="<?= esc($name, 'attr') ?>" accept="video/mp4,video/webm" class="sr-only" data-video-input data-preview-target="#<?= esc($previewId, 'attr') ?>">
            <?= icon('upload', 'h-3.5 w-3.5') ?>
            Pilih video
            <span class="max-w-[190px] truncate text-[9px] font-semibold text-stone-400" data-file-name><?= $hasVideo ? esc(basename($current)) : '' ?></span>
        </label>
        <?php if ($hasVideo && $removeName) : ?>
            <label class="ml-auto flex cursor-pointer items-center gap-1.5 text-[9px] font-bold text-red-400 hover:text-red-600">
                <input type="checkbox" name="<?= esc($removeName, 'attr') ?>" value="1" class="h-3 w-3 accent-red-500" data-video-remove>
                Hapus video
            </label>
        <?php endif; ?>
    </div>

    <p class="mt-2 text-[9px] leading-4 text-stone-400">Rekomendasi: MP4 H.264, durasi 10–20 detik, 1280×720 atau 1920×1080, tanpa audio. Jika URL video diisi, file ini tidak dipakai.</p>
</div>
