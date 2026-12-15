<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php $baseQuery = array_filter(['q' => $search]); ?>
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <a href="<?= site_url('admin') ?>" class="text-[10px] font-bold text-stone-400 hover:text-forest-800">Dashboard</a>
        <h1 class="mt-1 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950">Kelola portofolio</h1>
        <p class="mt-1 text-[12px] text-stone-500">Dokumentasikan proyek dan kegiatan yang pernah ditangani Apex.</p>
    </div>
    <a href="<?= site_url('admin/portfolios/new') ?>" class="admin-btn admin-btn-primary">
        <?= icon('plus', 'h-3.5 w-3.5', 2.2) ?>
        Portofolio baru
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-stone-100 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div class="no-scrollbar flex gap-1.5 overflow-x-auto">
            <?php foreach ([['label' => 'Semua', 'value' => ''], ['label' => 'Published', 'value' => 'published'], ['label' => 'Draft', 'value' => 'draft']] as $tab) : ?>
                <?php
                $query = $baseQuery;
                if ($tab['value'] !== '') {
                    $query['status'] = $tab['value'];
                }
                $url = site_url('admin/portfolios') . ($query ? '?' . http_build_query($query) : '');
                ?>
                <a href="<?= esc($url, 'attr') ?>" class="admin-tab <?= $status === $tab['value'] ? 'is-active' : '' ?>"><?= esc($tab['label']) ?></a>
            <?php endforeach; ?>
        </div>
        <form action="<?= site_url('admin/portfolios') ?>" method="get" class="flex w-full gap-2 sm:max-w-xs">
            <?php if ($status !== '') : ?><input type="hidden" name="status" value="<?= esc($status, 'attr') ?>"><?php endif; ?>
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('search', 'h-3.5 w-3.5') ?></span>
                <input type="search" name="q" value="<?= esc($search, 'attr') ?>" placeholder="Cari portofolio…" class="admin-input pl-9 py-2 text-xs">
            </div>
            <button type="submit" class="admin-btn admin-btn-muted px-3">Cari</button>
        </form>
    </div>

    <?php if ($portfolios) : ?>
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Portofolio</th>
                        <th>Klien</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($portfolios as $portfolio) : ?>
                        <tr>
                            <td>
                                <div class="flex min-w-[280px] items-center gap-3">
                                    <img src="<?= esc(media_url($portfolio['image'] ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="" class="h-11 w-14 rounded-lg object-cover">
                                    <div class="min-w-0">
                                        <a href="<?= site_url('admin/portfolios/' . $portfolio['id'] . '/edit') ?>" class="block max-w-[320px] truncate text-[12px] font-extrabold text-forest-950 hover:text-forest-600"><?= esc($portfolio['title']) ?></a>
                                        <p class="mt-1 text-[9px] font-semibold text-stone-400"><?= esc(portfolio_category_label($portfolio['category'])) ?> · <?= esc($portfolio['location'] ?: 'Tanpa lokasi') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap text-[11px] font-bold text-stone-600"><?= esc($portfolio['client'] ?: '—') ?></td>
                            <td class="whitespace-nowrap text-[11px] font-bold text-stone-600"><?= $portfolio['event_date'] ? esc(tanggal_id($portfolio['event_date'])) : '—' ?></td>
                            <td><span class="rounded-full px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-[0.08em] <?= event_status_badge($portfolio['status']) ?>"><?= $portfolio['status'] === 'published' ? 'Published' : 'Draft' ?></span></td>
                            <td>
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="<?= site_url('portofolio/' . $portfolio['slug']) ?>" target="_blank" rel="noopener noreferrer" class="grid h-8 w-8 place-items-center rounded-lg border border-stone-200 text-stone-400 transition hover:border-forest-300 hover:text-forest-800" aria-label="Lihat portofolio"><?= icon('eye', 'h-3.5 w-3.5') ?></a>
                                    <a href="<?= site_url('admin/portfolios/' . $portfolio['id'] . '/edit') ?>" class="grid h-8 w-8 place-items-center rounded-lg border border-stone-200 text-stone-400 transition hover:border-forest-300 hover:text-forest-800" aria-label="Edit portofolio"><?= icon('edit', 'h-3.5 w-3.5') ?></a>
                                    <form action="<?= site_url('admin/portfolios/' . $portfolio['id'] . '/delete') ?>" method="post" data-confirm="Hapus portofolio “<?= esc($portfolio['title'], 'attr') ?>” secara permanen?" class="inline-flex">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg border border-transparent text-stone-400 transition hover:bg-red-50 hover:text-red-500" aria-label="Hapus portofolio"><?= icon('trash', 'h-3.5 w-3.5') ?></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="border-t border-stone-100 p-4 sm:p-5"><?= $pager->links('portfolios', 'apex') ?></div>
    <?php else : ?>
        <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
            <span class="grid h-16 w-16 place-items-center rounded-full bg-forest-50 text-forest-700"><?= icon('briefcase', 'h-7 w-7') ?></span>
            <h2 class="mt-4 font-display text-xl font-semibold text-forest-950"><?= ($search || $status) ? 'Portofolio tidak ditemukan' : 'Belum ada portofolio' ?></h2>
            <p class="mt-1 max-w-sm text-xs leading-5 text-stone-400">Mulai dokumentasikan proyek pertama untuk ditampilkan di halaman portofolio.</p>
            <a href="<?= site_url('admin/portfolios/new') ?>" class="admin-btn admin-btn-primary mt-5"><?= icon('plus', 'h-3.5 w-3.5') ?> Tambah portofolio</a>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
