<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php $baseQuery = array_filter(['q' => $search]); ?>
<div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div>
        <a href="<?= site_url('admin') ?>" class="text-[10px] font-bold text-stone-400 hover:text-forest-800">Dashboard</a>
        <h1 class="mt-1 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950">Pesan masuk</h1>
        <p class="mt-1 text-[12px] text-stone-500">Semua pertanyaan dan permintaan dari pengunjung website.</p>
    </div>
    <div class="flex items-center gap-2 rounded-xl border border-ember-200 bg-ember-50 px-4 py-2.5">
        <span class="grid h-7 w-7 place-items-center rounded-full bg-ember-600 text-white"><?= icon('mail', 'h-3.5 w-3.5') ?></span>
        <div>
            <p class="text-[9px] font-extrabold uppercase tracking-[0.1em] text-ember-600">Belum dibaca</p>
            <p class="text-lg font-extrabold leading-none text-ember-800"><?= $unreadMessages ?></p>
        </div>
    </div>
</div>

<div class="admin-card overflow-hidden">
    <div class="flex flex-col gap-3 border-b border-stone-100 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div class="no-scrollbar flex gap-1.5 overflow-x-auto">
            <?php foreach ([['label' => 'Semua', 'value' => ''], ['label' => 'Belum dibaca', 'value' => 'unread'], ['label' => 'Sudah dibaca', 'value' => 'read']] as $tab) : ?>
                <?php
                $query = $baseQuery;
                if ($tab['value'] !== '') {
                    $query['filter'] = $tab['value'];
                }
                $url = site_url('admin/messages') . ($query ? '?' . http_build_query($query) : '');
                ?>
                <a href="<?= esc($url, 'attr') ?>" class="admin-tab <?= $filter === $tab['value'] ? 'is-active' : '' ?>"><?= esc($tab['label']) ?></a>
            <?php endforeach; ?>
        </div>
        <form action="<?= site_url('admin/messages') ?>" method="get" class="flex w-full gap-2 sm:max-w-xs">
            <?php if ($filter !== '') : ?><input type="hidden" name="filter" value="<?= esc($filter, 'attr') ?>"><?php endif; ?>
            <div class="relative flex-1">
                <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('search', 'h-3.5 w-3.5') ?></span>
                <input type="search" name="q" value="<?= esc($search, 'attr') ?>" placeholder="Cari pesan…" class="admin-input pl-9 py-2 text-xs">
            </div>
            <button type="submit" class="admin-btn admin-btn-muted px-3">Cari</button>
        </form>
    </div>

    <?php if ($messages) : ?>
        <div class="divide-y divide-stone-100">
            <?php foreach ($messages as $message) : ?>
                <div class="group flex flex-col gap-3 px-4 py-4 transition hover:bg-sand-50/50 sm:flex-row sm:items-start sm:gap-4 sm:px-5">
                    <a href="<?= site_url('admin/messages/' . $message['id']) ?>" class="flex min-w-0 flex-1 items-start gap-3.5">
                        <span class="relative shrink-0">
                            <span class="grid h-10 w-10 place-items-center rounded-full <?= $message['is_read'] ? 'bg-stone-100 text-stone-500' : 'bg-forest-900 text-white' ?> text-[10px] font-extrabold"><?= esc(strtoupper(substr($message['name'], 0, 2))) ?></span>
                            <?php if (! $message['is_read']) : ?><span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full border-2 border-white bg-ember-500"></span><?php endif; ?>
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-center gap-x-2.5 gap-y-1">
                                <span class="text-[12px] font-extrabold text-forest-950"><?= esc($message['name']) ?></span>
                                <?php if (! $message['is_read']) : ?><span class="rounded-full bg-ember-50 px-2 py-0.5 text-[7px] font-extrabold uppercase tracking-wider text-ember-600">Baru</span><?php endif; ?>
                                <span class="hidden h-3 w-px bg-stone-200 sm:block"></span>
                                <span class="text-[9px] font-semibold text-stone-400"><?= esc($message['email']) ?></span>
                            </span>
                            <span class="mt-1 block truncate text-[11px] font-bold text-stone-600"><?= esc($message['subject']) ?></span>
                            <span class="mt-1 block truncate text-[10px] leading-4 text-stone-400"><?= esc(excerpt($message['message'], 160)) ?></span>
                        </span>
                    </a>
                    <div class="flex shrink-0 items-center justify-between gap-3 pl-[54px] sm:flex-col sm:items-end sm:pl-0">
                        <span class="text-[9px] font-semibold text-stone-400"><?= tanggal_id($message['created_at'], false, true) ?></span>
                        <div class="flex items-center gap-1.5">
                            <a href="<?= site_url('admin/messages/' . $message['id']) ?>" class="grid h-8 w-8 place-items-center rounded-lg border border-stone-200 text-stone-400 transition hover:border-forest-300 hover:text-forest-800" aria-label="Baca pesan">
                                <?= icon('eye', 'h-3.5 w-3.5') ?>
                            </a>
                            <form action="<?= site_url('admin/messages/' . $message['id'] . '/delete') ?>" method="post" data-confirm="Hapus pesan dari <?= esc($message['name'], 'attr') ?>?" class="inline-flex">
                                <?= csrf_field() ?>
                                <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-stone-300 transition hover:bg-red-50 hover:text-red-500" aria-label="Hapus pesan"><?= icon('trash', 'h-3.5 w-3.5') ?></button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="border-t border-stone-100 p-4 sm:p-5"><?= $pager->links('messages', 'apex') ?></div>
    <?php else : ?>
        <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
            <span class="grid h-16 w-16 place-items-center rounded-full bg-forest-50 text-forest-700"><?= icon('mail-open', 'h-7 w-7') ?></span>
            <h2 class="mt-4 font-display text-xl font-semibold text-forest-950">Kotak masuk kosong</h2>
            <p class="mt-1 max-w-sm text-xs leading-5 text-stone-400"><?= ($search || $filter) ? 'Tidak ada pesan yang sesuai filter saat ini.' : 'Pesan dari formulir kontak akan muncul di sini.' ?></p>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
