<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <a href="<?= site_url('admin') ?>" class="text-[10px] font-bold text-stone-400 hover:text-forest-800">Dashboard</a>
        <h1 class="mt-1 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950">Halaman & CMS</h1>
        <p class="mt-1 text-[12px] text-stone-500">Atur halaman statis, informasi legal, dan konten website.</p>
    </div>
    <a href="<?= site_url('admin/pages/new') ?>" class="admin-btn admin-btn-primary">
        <?= icon('plus', 'h-3.5 w-3.5', 2.2) ?>
        Halaman baru
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-stone-100 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div>
            <h2 class="text-sm font-extrabold text-forest-950">Daftar halaman</h2>
            <p class="mt-0.5 text-[10px] text-stone-400">Halaman inti ditandai dan tidak dapat dihapus.</p>
        </div>
        <form action="<?= site_url('admin/pages') ?>" method="get" class="flex w-full gap-2 sm:max-w-xs">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('search', 'h-3.5 w-3.5') ?></span>
                <input type="search" name="q" value="<?= esc($search, 'attr') ?>" placeholder="Cari halaman…" class="admin-input pl-9 py-2 text-xs">
            </div>
            <button type="submit" class="admin-btn admin-btn-muted px-3">Cari</button>
        </form>
    </div>

    <?php if ($pages) : ?>
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Halaman</th>
                        <th>Slug</th>
                        <th>Footer</th>
                        <th>Status</th>
                        <th>Terakhir diperbarui</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pages as $page) : ?>
                        <?php $isCore = in_array($page['slug'], ['tentang-kami', 'syarat-dan-ketentuan', 'kebijakan-privasi'], true); ?>
                        <tr>
                            <td>
                                <div class="flex min-w-[220px] items-center gap-3">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-sand-100 text-forest-700"><?= icon('file-text', 'h-4 w-4') ?></span>
                                    <div>
                                        <a href="<?= site_url('admin/pages/' . $page['id'] . '/edit') ?>" class="text-[12px] font-extrabold text-forest-950 hover:text-forest-600"><?= esc($page['title']) ?></a>
                                        <div class="mt-0.5 flex items-center gap-2">
                                            <p class="max-w-[230px] truncate text-[9px] text-stone-400"><?= esc($page['excerpt'] ?: 'Tidak ada ringkasan') ?></p>
                                            <?php if ($isCore) : ?><span class="rounded bg-forest-50 px-1.5 py-0.5 text-[7px] font-extrabold uppercase tracking-wider text-forest-700">Inti</span><?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap text-[10px] font-semibold text-stone-400">/halaman/<?= esc($page['slug']) ?></td>
                            <td>
                                <?php if ($page['show_in_footer']) : ?>
                                    <span class="inline-flex items-center gap-1 rounded-full bg-forest-50 px-2 py-1 text-[8px] font-extrabold text-forest-700"><?= icon('check', 'h-2.5 w-2.5', 2.5) ?> Tampil</span>
                                <?php else : ?>
                                    <span class="text-[9px] font-semibold text-stone-300">—</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="rounded-full px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-[0.08em] <?= event_status_badge($page['status']) ?>"><?= esc($page['status']) ?></span></td>
                            <td class="whitespace-nowrap text-[10px] font-semibold text-stone-400"><?= tanggal_id($page['updated_at'], true) ?></td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="<?= site_url($page['slug'] === 'tentang-kami' ? 'tentang' : 'halaman/' . $page['slug']) ?>" target="_blank" rel="noopener noreferrer" class="grid h-8 w-8 place-items-center rounded-lg border border-stone-200 text-stone-400 transition hover:border-forest-300 hover:text-forest-800" aria-label="Lihat halaman"><?= icon('eye', 'h-3.5 w-3.5') ?></a>
                                    <a href="<?= site_url('admin/pages/' . $page['id'] . '/edit') ?>" class="grid h-8 w-8 place-items-center rounded-lg border border-stone-200 text-stone-400 transition hover:border-forest-300 hover:text-forest-800" aria-label="Edit halaman"><?= icon('edit', 'h-3.5 w-3.5') ?></a>
                                    <?php if (! $isCore) : ?>
                                        <form action="<?= site_url('admin/pages/' . $page['id'] . '/delete') ?>" method="post" data-confirm="Hapus halaman “<?= esc($page['title'], 'attr') ?>”?" class="inline-flex">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg border border-transparent text-stone-400 transition hover:bg-red-50 hover:text-red-500" aria-label="Hapus halaman"><?= icon('trash', 'h-3.5 w-3.5') ?></button>
                                        </form>
                                    <?php else : ?>
                                        <span class="grid h-8 w-8 place-items-center rounded-lg text-stone-200" title="Halaman inti tidak dapat dihapus"><?= icon('lock', 'h-3.5 w-3.5') ?></span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else : ?>
        <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
            <span class="grid h-16 w-16 place-items-center rounded-full bg-forest-50 text-forest-700"><?= icon('file-text', 'h-7 w-7') ?></span>
            <h2 class="mt-4 font-display text-xl font-semibold text-forest-950"><?= $search ? 'Halaman tidak ditemukan' : 'Belum ada halaman' ?></h2>
            <p class="mt-1 max-w-sm text-xs leading-5 text-stone-400">Tambahkan halaman untuk informasi tambahan di website.</p>
            <a href="<?= site_url('admin/pages/new') ?>" class="admin-btn admin-btn-primary mt-5"><?= icon('plus', 'h-3.5 w-3.5') ?> Buat halaman</a>
        </div>
    <?php endif; ?>
</div>

<div class="mt-5 rounded-xl border border-stone-200 bg-white/60 p-4 text-[10px] leading-5 text-stone-400">
    <div class="flex items-start gap-2.5">
        <?= icon('info', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-forest-500') ?>
        <p>Untuk mengubah nama website, nomor WhatsApp, alamat, media sosial, hero homepage, dan statistik, gunakan menu <a href="<?= site_url('admin/settings') ?>" class="font-extrabold text-forest-700 hover:text-ember-600">Pengaturan Website</a>.</p>
    </div>
</div>
<?= $this->endSection() ?>
