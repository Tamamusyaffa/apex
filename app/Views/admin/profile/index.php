<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?= $this->include('admin/partials/form_errors') ?>

<form action="<?= site_url('admin/profile') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <a href="<?= site_url('admin') ?>" class="text-[10px] font-bold text-stone-400 hover:text-forest-800">Dashboard</a>
            <h1 class="mt-1 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950">Profil saya</h1>
            <p class="mt-1 text-[12px] text-stone-500">Kelola informasi akun dan keamanan akses dashboard.</p>
        </div>
        <button type="submit" class="admin-btn admin-btn-primary"><?= icon('check', 'h-3.5 w-3.5') ?> Simpan profil</button>
    </div>

    <div class="grid gap-5 xl:grid-cols-[320px_minmax(0,1fr)]">
        <div class="space-y-5 self-start">
            <div class="admin-card overflow-hidden">
                <div class="h-24 bg-forest-950" style="background-image:url('<?= base_url('assets/img/topo.svg') ?>');background-size:320px auto;"></div>
                <div class="-mt-10 px-5 pb-5 text-center">
                    <?php if (! empty($admin['avatar'])) : ?>
                        <img id="avatar-preview" src="<?= esc(media_url($admin['avatar']), 'attr') ?>" alt="<?= esc($admin['name']) ?>" class="mx-auto h-20 w-20 rounded-full border-4 border-white object-cover">
                    <?php else : ?>
                        <img id="avatar-preview" src="<?= esc(media_url('assets/img/placeholder.svg'), 'attr') ?>" alt="Avatar" class="mx-auto hidden h-20 w-20 rounded-full border-4 border-white object-cover">
                        <span id="avatar-initials" class="mx-auto grid h-20 w-20 place-items-center rounded-full border-4 border-white bg-forest-900 font-display text-2xl font-bold text-white"><?= esc(strtoupper(substr($admin['name'], 0, 2))) ?></span>
                    <?php endif; ?>
                    <h2 class="mt-3 font-display text-xl font-semibold text-forest-950"><?= esc($admin['name']) ?></h2>
                    <p class="mt-0.5 text-[10px] font-semibold text-stone-400"><?= esc($admin['email']) ?></p>
                    <span class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-forest-50 px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-[0.1em] text-forest-700"><?= icon('shield-check', 'h-3 w-3') ?> <?= esc($admin['role']) ?></span>

                    <label class="admin-btn admin-btn-muted mt-4 w-full cursor-pointer">
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" class="sr-only" data-image-input data-preview-target="#avatar-preview">
                        <?= icon('upload', 'h-3.5 w-3.5') ?> Ganti avatar
                    </label>
                    <span class="mt-1.5 block truncate text-[9px] text-stone-400" data-file-name></span>
                </div>
            </div>

            <div class="rounded-xl border border-stone-200 bg-white/60 p-4 text-[9px] leading-5 text-stone-400">
                <p class="flex items-center gap-1.5 font-extrabold text-stone-500"><?= icon('clock', 'h-3.5 w-3.5') ?> Aktivitas terakhir</p>
                <p class="mt-1">Login terakhir: <?= tanggal_id($admin['last_login'] ?? '', true, true) ?></p>
                <p>Akun dibuat: <?= tanggal_id($admin['created_at'] ?? '', true) ?></p>
            </div>
        </div>

        <div class="space-y-5">
            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-forest-100 text-forest-800"><?= icon('user', 'h-4 w-4') ?></span>
                    <div>
                        <h2 class="text-sm font-extrabold text-forest-950">Informasi akun</h2>
                        <p class="text-[10px] text-stone-400">Nama dan email yang digunakan untuk masuk.</p>
                    </div>
                </div>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="admin-label">Nama lengkap</label>
                        <input type="text" id="name" name="name" value="<?= esc(old('name', $admin['name']), 'attr') ?>" required maxlength="120" class="admin-input">
                    </div>
                    <div>
                        <label for="email" class="admin-label">Email</label>
                        <input type="email" id="email" name="email" value="<?= esc(old('email', $admin['email']), 'attr') ?>" required maxlength="180" class="admin-input">
                    </div>
                </div>
            </div>

            <div class="admin-card p-5 sm:p-6">
                <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-ember-100 text-ember-700"><?= icon('lock', 'h-4 w-4') ?></span>
                    <div>
                        <h2 class="text-sm font-extrabold text-forest-950">Ubah password</h2>
                        <p class="text-[10px] text-stone-400">Kosongkan semua kolom jika tidak ingin mengubah password.</p>
                    </div>
                </div>
                <div class="mt-5 space-y-5">
                    <div>
                        <label for="current_password" class="admin-label">Password saat ini</label>
                        <input type="password" id="current_password" name="current_password" autocomplete="current-password" class="admin-input" placeholder="Masukkan password lama">
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="new_password" class="admin-label">Password baru</label>
                            <input type="password" id="new_password" name="new_password" autocomplete="new-password" minlength="8" class="admin-input" placeholder="Minimal 8 karakter">
                        </div>
                        <div>
                            <label for="confirm_password" class="admin-label">Konfirmasi password</label>
                            <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" minlength="8" class="admin-input" placeholder="Ulangi password baru">
                        </div>
                    </div>
                    <div class="flex items-start gap-2 rounded-xl bg-sand-50 p-3.5 text-[9px] leading-4 text-stone-400">
                        <?= icon('info', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-forest-500') ?>
                        Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol. Jangan gunakan password yang sama dengan akun lain.
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="admin-btn admin-btn-primary"><?= icon('check', 'h-3.5 w-3.5') ?> Simpan perubahan</button>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
