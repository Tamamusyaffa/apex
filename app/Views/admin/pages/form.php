<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$hasOld = old('title') !== null;
$val = static function (string $key, mixed $default = '') use ($page, $hasOld) {
    $value = old($key, null);

    return $value !== null ? $value : ($page[$key] ?? $default);
};
$isFooter = $hasOld ? old('show_in_footer') === '1' : (bool) ($page['show_in_footer'] ?? false);
$imagePreview = media_url($page['image'] ?: 'assets/img/placeholder.svg');
$isCore = in_array($page['slug'] ?? '', ['tentang-kami', 'syarat-dan-ketentuan', 'kebijakan-privasi'], true);
?>
<?= $this->include('admin/partials/form_errors') ?>

<form action="<?= $formAction ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <a href="<?= site_url('admin/pages') ?>" class="inline-flex items-center gap-1.5 text-[10px] font-bold text-stone-400 transition hover:text-forest-800">
                <?= icon('arrow-left', 'h-3 w-3') ?> Kembali ke halaman
            </a>
            <h1 class="mt-1 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950"><?= $isEdit ? 'Edit halaman' : 'Halaman baru' ?></h1>
            <p class="mt-1 text-[12px] text-stone-500">Kelola konten informasi yang tampil di website publik.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <?php if ($isEdit && $page['status'] === 'published') : ?>
                <a href="<?= site_url($page['slug'] === 'tentang-kami' ? 'tentang' : 'halaman/' . $page['slug']) ?>" target="_blank" rel="noopener noreferrer" class="admin-btn admin-btn-muted"><?= icon('external-link', 'h-3.5 w-3.5') ?> Lihat halaman</a>
            <?php endif; ?>
            <button type="submit" class="admin-btn admin-btn-primary"><?= icon('check', 'h-3.5 w-3.5') ?> <?= $isEdit ? 'Simpan perubahan' : 'Buat halaman' ?></button>
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_330px]">
        <div class="space-y-5">
            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-forest-100 text-forest-800"><?= icon('file-text', 'h-4 w-4') ?></span>
                    <div>
                        <h2 class="text-sm font-extrabold text-forest-950">Informasi halaman</h2>
                        <p class="text-[10px] text-stone-400">Judul, URL, dan ringkasan singkat.</p>
                    </div>
                </div>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="title" class="admin-label">Judul halaman <span class="text-ember-500">*</span></label>
                        <input type="text" id="title" name="title" value="<?= esc($val('title'), 'attr') ?>" required maxlength="200" class="admin-input" placeholder="Contoh: Syarat & Ketentuan" data-slug-source>
                    </div>
                    <div>
                        <label for="slug" class="admin-label">Slug URL</label>
                        <div class="flex rounded-lg border border-stone-300 bg-white focus-within:border-forest-500 focus-within:ring-4 focus-within:ring-forest-500/10">
                            <span class="flex items-center border-r border-stone-200 bg-stone-50 px-2.5 text-[10px] font-bold text-stone-400">/halaman/</span>
                            <input type="text" id="slug" name="slug" value="<?= esc($val('slug'), 'attr') ?>" maxlength="220" class="min-w-0 flex-1 rounded-r-lg border-0 px-3 py-2.5 text-sm outline-none <?= $isCore ? 'cursor-not-allowed bg-stone-50 text-stone-400' : '' ?>" placeholder="otomatis-dari-judul" data-slug-target <?= $isCore ? 'readonly' : '' ?>>
                        </div>
                        <?php if ($isCore) : ?>
                            <p class="mt-1.5 text-[9px] text-stone-400">Slug halaman inti dikunci agar tautan website tidak berubah.</p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label for="excerpt" class="admin-label">Ringkasan</label>
                        <textarea id="excerpt" name="excerpt" rows="3" maxlength="500" class="admin-input" placeholder="Ringkasan halaman untuk tampilan dan pencarian…"><?= esc($val('excerpt')) ?></textarea>
                    </div>
                </div>
            </div>

            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-ember-100 text-ember-700"><?= icon('edit', 'h-4 w-4') ?></span>
                    <div>
                        <h2 class="text-sm font-extrabold text-forest-950">Isi halaman</h2>
                        <p class="text-[10px] text-stone-400">Gunakan editor untuk mengatur paragraf, list, dan link.</p>
                    </div>
                </div>
                <div class="mt-5">
                    <label for="content" class="admin-label">Konten <span class="text-ember-500">*</span></label>
                    <textarea id="content" name="content" class="rich-editor" placeholder="Tulis isi halaman di sini…"><?= esc($val('content')) ?></textarea>
                </div>
            </div>

            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-stone-100 text-stone-600"><?= icon('search', 'h-4 w-4') ?></span>
                    <div>
                        <h2 class="text-sm font-extrabold text-forest-950">SEO & meta</h2>
                        <p class="text-[10px] text-stone-400">Opsional, untuk optimasi mesin pencari.</p>
                    </div>
                </div>
                <div class="mt-5 space-y-4">
                    <div>
                        <label for="meta_title" class="admin-label">Meta title</label>
                        <input type="text" id="meta_title" name="meta_title" value="<?= esc($val('meta_title'), 'attr') ?>" maxlength="200" class="admin-input">
                    </div>
                    <div>
                        <label for="meta_description" class="admin-label">Meta description</label>
                        <textarea id="meta_description" name="meta_description" rows="3" maxlength="300" class="admin-input"><?= esc($val('meta_description')) ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-5 self-start">
            <div class="admin-card p-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-sm font-extrabold text-forest-950">Publikasi</h2>
                    <span class="rounded-full px-2 py-1 text-[8px] font-extrabold uppercase tracking-wider <?= event_status_badge($val('status')) ?>"><?= esc($val('status')) ?></span>
                </div>
                <div class="mt-4 space-y-4">
                    <div>
                        <label for="status" class="admin-label">Status</label>
                        <select id="status" name="status" class="admin-input">
                            <option value="draft" <?= $val('status') === 'draft' ? 'selected' : '' ?>>Draft</option>
                            <option value="published" <?= $val('status') === 'published' ? 'selected' : '' ?>>Published</option>
                        </select>
                    </div>
                    <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-stone-200 bg-sand-50/60 p-3.5">
                        <input type="checkbox" name="show_in_footer" value="1" class="mt-0.5 h-4 w-4 accent-forest-900" <?= $isFooter ? 'checked' : '' ?>>
                        <span>
                            <span class="block text-[11px] font-extrabold text-stone-700">Tampilkan di footer</span>
                            <span class="mt-0.5 block text-[9px] leading-4 text-stone-400">Tautan halaman akan muncul di bagian informasi footer.</span>
                        </span>
                    </label>
                    <button type="submit" class="admin-btn admin-btn-primary w-full"><?= icon('check', 'h-3.5 w-3.5') ?> <?= $isEdit ? 'Simpan perubahan' : 'Buat halaman' ?></button>
                    <?php if ($isCore) : ?>
                        <p class="flex items-start gap-1.5 text-[9px] leading-4 text-stone-400"><?= icon('info', 'mt-0.5 h-3 w-3 shrink-0') ?> Halaman inti tidak dapat dihapus, tetapi isinya tetap bisa kamu ubah.</p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="admin-card p-5">
                <div class="flex items-center gap-2">
                    <span class="text-stone-400"><?= icon('image', 'h-4 w-4') ?></span>
                    <h2 class="text-sm font-extrabold text-forest-950">Gambar halaman</h2>
                </div>
                <div class="mt-4 overflow-hidden rounded-xl border border-stone-200 bg-stone-100">
                    <img id="page-image-preview" src="<?= esc($imagePreview, 'attr') ?>" alt="Preview gambar halaman" class="aspect-[16/10] w-full object-cover">
                </div>
                <label class="dropzone mt-3">
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="sr-only" data-image-input data-preview-target="#page-image-preview">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-forest-100 text-forest-700"><?= icon('upload', 'h-3.5 w-3.5') ?></span>
                    <span class="mt-2 text-[10px] font-extrabold text-stone-600">Pilih gambar</span>
                    <span class="mt-0.5 text-[9px] text-stone-400">JPG, PNG, WEBP · maks. 4 MB</span>
                    <span class="mt-1 max-w-full truncate text-[9px] font-semibold text-forest-700" data-file-name></span>
                </label>
                <p class="mt-2 text-[9px] leading-4 text-stone-400">Opsional. Digunakan pada header halaman informasi.</p>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
