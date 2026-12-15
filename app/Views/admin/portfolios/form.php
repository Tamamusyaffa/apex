<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$hasOld = old('title') !== null;
$val = static function (string $key, mixed $default = '') use ($portfolio) {
    $value = old($key, null);

    return $value !== null ? $value : ($portfolio[$key] ?? $default);
};
$imagePreview = media_url($portfolio['image'] ?: 'assets/img/placeholder.svg');
?>
<?= $this->include('admin/partials/form_errors') ?>

<form action="<?= $formAction ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <a href="<?= site_url('admin/portfolios') ?>" class="inline-flex items-center gap-1.5 text-[10px] font-bold text-stone-400 transition hover:text-forest-800">
                <?= icon('arrow-left', 'h-3 w-3') ?> Kembali ke portofolio
            </a>
            <h1 class="mt-1 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950"><?= $isEdit ? 'Edit portofolio' : 'Portofolio baru' ?></h1>
            <p class="mt-1 text-[12px] text-stone-500"><?= $isEdit ? 'Perbarui dokumentasi proyek yang sudah ada.' : 'Tambahkan dokumentasi proyek baru ke halaman portofolio.' ?></p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <?php if ($isEdit) : ?>
                <a href="<?= site_url('portofolio/' . $portfolio['slug']) ?>" target="_blank" rel="noopener noreferrer" class="admin-btn admin-btn-muted"><?= icon('external-link', 'h-3.5 w-3.5') ?> Lihat di website</a>
            <?php endif; ?>
            <button type="submit" class="admin-btn admin-btn-primary"><?= icon('check', 'h-3.5 w-3.5') ?> <?= $isEdit ? 'Simpan perubahan' : 'Buat portofolio' ?></button>
        </div>
    </div>

    <div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_330px]">
        <div class="space-y-5">
            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-forest-100 text-forest-800"><?= icon('briefcase', 'h-4 w-4') ?></span>
                    <div>
                        <h2 class="text-sm font-extrabold text-forest-950">Informasi proyek</h2>
                        <p class="text-[10px] text-stone-400">Judul, kategori, klien, lokasi, dan tanggal kegiatan.</p>
                    </div>
                </div>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="title" class="admin-label">Judul portofolio <span class="text-ember-500">*</span></label>
                        <input type="text" id="title" name="title" value="<?= esc($val('title'), 'attr') ?>" required maxlength="220" class="admin-input" placeholder="Contoh: Explore Camp Dieng 2026" data-slug-source>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="slug" class="admin-label">Slug URL</label>
                            <div class="flex rounded-lg border border-stone-300 bg-white focus-within:border-forest-500 focus-within:ring-4 focus-within:ring-forest-500/10">
                                <span class="flex items-center border-r border-stone-200 bg-stone-50 px-2.5 text-[10px] font-bold text-stone-400">/portofolio/</span>
                                <input type="text" id="slug" name="slug" value="<?= esc($val('slug'), 'attr') ?>" maxlength="240" class="min-w-0 flex-1 rounded-r-lg border-0 px-3 py-2.5 text-sm outline-none" placeholder="otomatis-dari-judul" data-slug-target>
                            </div>
                        </div>
                        <div>
                            <label for="category" class="admin-label">Kategori <span class="text-ember-500">*</span></label>
                            <select id="category" name="category" class="admin-input" required>
                                <?php foreach ($categories as $key => $label) : ?>
                                    <option value="<?= esc($key, 'attr') ?>" <?= $val('category') === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="client" class="admin-label">Klien / komunitas</label>
                            <input type="text" id="client" name="client" value="<?= esc($val('client'), 'attr') ?>" maxlength="160" class="admin-input" placeholder="Nama klien atau komunitas">
                        </div>
                        <div>
                            <label for="event_date" class="admin-label">Tanggal kegiatan</label>
                            <input type="date" id="event_date" name="event_date" value="<?= esc($val('event_date'), 'attr') ?>" class="admin-input">
                        </div>
                    </div>

                    <div>
                        <label for="location" class="admin-label">Lokasi kegiatan</label>
                        <input type="text" id="location" name="location" value="<?= esc($val('location'), 'attr') ?>" maxlength="200" class="admin-input" placeholder="Contoh: Dieng, Wonosobo, Jawa Tengah">
                    </div>

                    <div>
                        <label for="excerpt" class="admin-label">Ringkasan</label>
                        <textarea id="excerpt" name="excerpt" rows="3" maxlength="500" class="admin-input" placeholder="Ringkasan singkat proyek untuk kartu portofolio…"><?= esc($val('excerpt')) ?></textarea>
                    </div>
                </div>
            </div>

            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-ember-100 text-ember-700"><?= icon('file-text', 'h-4 w-4') ?></span>
                    <div>
                        <h2 class="text-sm font-extrabold text-forest-950">Cerita proyek</h2>
                        <p class="text-[10px] text-stone-400">Tantangan, solusi, dan hasil dari proyek.</p>
                    </div>
                </div>
                <div class="mt-5">
                    <label for="description" class="admin-label">Deskripsi <span class="text-ember-500">*</span></label>
                    <textarea id="description" name="description" class="rich-editor" placeholder="Ceritakan latar belakang, ruang lingkup pekerjaan, dan hasil proyek…"><?= esc($val('description')) ?></textarea>
                </div>
            </div>

            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-stone-100 text-stone-600"><?= icon('search', 'h-4 w-4') ?></span>
                    <div>
                        <h2 class="text-sm font-extrabold text-forest-950">SEO & meta</h2>
                        <p class="text-[10px] text-stone-400">Opsional. Kosongkan untuk menggunakan data default.</p>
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
                    <span class="rounded-full px-2 py-1 text-[8px] font-extrabold uppercase tracking-wider <?= event_status_badge($val('status')) ?>"><?= $val('status') === 'published' ? 'Live' : 'Draft' ?></span>
                </div>
                <div class="mt-4 space-y-4">
                    <div>
                        <label for="status" class="admin-label">Status</label>
                        <select id="status" name="status" class="admin-input">
                            <option value="draft" <?= $val('status') === 'draft' ? 'selected' : '' ?>>Draft — belum tampil</option>
                            <option value="published" <?= $val('status') === 'published' ? 'selected' : '' ?>>Published — tampil di website</option>
                        </select>
                    </div>
                    <button type="submit" class="admin-btn admin-btn-primary w-full"><?= icon('check', 'h-3.5 w-3.5') ?> <?= $isEdit ? 'Simpan perubahan' : 'Buat portofolio' ?></button>
                </div>
            </div>

            <div class="admin-card p-5">
                <div class="flex items-center gap-2">
                    <span class="text-stone-400"><?= icon('image', 'h-4 w-4') ?></span>
                    <h2 class="text-sm font-extrabold text-forest-950">Gambar utama</h2>
                </div>
                <div class="mt-4 overflow-hidden rounded-xl border border-stone-200 bg-stone-100">
                    <img id="portfolio-image-preview" src="<?= esc($imagePreview, 'attr') ?>" alt="Preview gambar portofolio" class="aspect-[16/10] w-full object-cover">
                </div>
                <label class="dropzone mt-3">
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" class="sr-only" data-image-input data-preview-target="#portfolio-image-preview">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-forest-100 text-forest-700"><?= icon('upload', 'h-3.5 w-3.5') ?></span>
                    <span class="mt-2 text-[10px] font-extrabold text-stone-600">Pilih gambar</span>
                    <span class="mt-0.5 text-[9px] text-stone-500">JPG, PNG, WEBP · maks. 4 MB</span>
                    <span class="mt-1 max-w-full truncate text-[9px] font-semibold text-forest-700" data-file-name></span>
                </label>
                <?php if ($isEdit && $portfolio['image']) : ?>
                    <p class="mt-2 text-[9px] leading-4 text-stone-400">Biarkan kosong jika tidak ingin mengganti gambar saat ini.</p>
                <?php endif; ?>
            </div>

            <?php if ($isEdit) : ?>
                <div class="rounded-xl border border-stone-200 p-4 text-[9px] leading-5 text-stone-400">
                    <p><span class="font-extrabold text-stone-500">Dibuat:</span> <?= tanggal_id($portfolio['created_at'] ?? '', true, true) ?></p>
                    <p><span class="font-extrabold text-stone-500">Diperbarui:</span> <?= tanggal_id($portfolio['updated_at'] ?? '', true, true) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
