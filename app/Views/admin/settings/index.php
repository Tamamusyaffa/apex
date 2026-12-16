<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$firstTab      = array_key_first($tabs);
$uploadTitles  = [
    'general' => 'Logo & Favicon',
    'hero'    => 'Video & Poster Hero',
    'about'   => 'Foto Tentang',
];
?>
<?= $this->include('admin/partials/form_errors') ?>

<form action="<?= site_url('admin/settings') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="active_tab" id="active-settings-tab" value="<?= esc($firstTab, 'attr') ?>">

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <a href="<?= site_url('admin') ?>" class="text-[10px] font-bold text-stone-400 hover:text-forest-800">Dashboard</a>
            <h1 class="mt-1 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950">Pengaturan website</h1>
            <p class="mt-1 text-[12px] text-stone-500">Semua konten yang tampil di landing page, kontak, logo, dan favicon dapat diatur di sini.</p>
        </div>
        <button type="submit" class="admin-btn admin-btn-primary"><?= icon('check', 'h-3.5 w-3.5') ?> Simpan pengaturan</button>
    </div>

    <div class="grid gap-5 xl:grid-cols-[230px_minmax(0,1fr)]">
        <aside class="admin-card w-full min-w-0 max-w-full self-start overflow-hidden p-2 xl:sticky xl:top-24">
            <div class="no-scrollbar flex w-full min-w-0 gap-1 overflow-x-auto xl:flex-col">
                <?php foreach ($tabs as $tabKey => $tab) : ?>
                    <button type="button" data-settings-tab="<?= esc($tabKey, 'attr') ?>" class="settings-tab flex shrink-0 items-center gap-2.5 whitespace-nowrap rounded-lg px-3 py-2.5 text-left text-[11px] font-extrabold transition xl:w-full <?= $tabKey === $firstTab ? 'is-active' : '' ?>" aria-selected="<?= $tabKey === $firstTab ? 'true' : 'false' ?>">
                        <?= icon($tab['icon'], 'h-4 w-4 shrink-0') ?>
                        <?= esc($tab['label']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="mt-2 hidden rounded-lg bg-sand-50 p-3 xl:block">
                <p class="text-[9px] font-extrabold uppercase tracking-[0.1em] text-stone-400">Tips</p>
                <p class="mt-1.5 text-[9px] leading-4 text-stone-400">Setiap tab disimpan sekaligus. Jangan lupa klik <span class="font-bold text-stone-500">Simpan pengaturan</span> setelah selesai mengedit.</p>
            </div>
        </aside>

        <div class="min-w-0">
            <?php foreach ($tabs as $tabKey => $tab) : ?>
                <section data-settings-panel="<?= esc($tabKey, 'attr') ?>" class="<?= $tabKey === $firstTab ? '' : 'hidden' ?> space-y-5">
                    <?php if (! empty($fieldsByGroup[$tabKey])) : ?>
                        <div class="admin-card p-5 sm:p-6">
                            <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-forest-100 text-forest-800"><?= icon($tab['icon'], 'h-4 w-4') ?></span>
                                <div>
                                    <h2 class="text-sm font-extrabold text-forest-950"><?= esc($tab['label']) ?></h2>
                                    <p class="text-[10px] text-stone-400"><?= esc($tab['description']) ?></p>
                                </div>
                            </div>
                            <div class="mt-5 grid gap-5 sm:grid-cols-2">
                                <?php foreach ($fieldsByGroup[$tabKey] as $key => $field) : ?>
                                    <?php
                                    $default = (string) ($settings[$key] ?? ($field['default'] ?? ''));
                                    $value   = (string) old($key, $default, 'raw');
                                    ?>
                                    <?= $this->setData([
                                        'name'  => $key,
                                        'field' => $field,
                                        'value' => $value,
                                    ])->include('admin/partials/setting_field', null, false) ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (! empty($uploadsByGroup[$tabKey])) : ?>
                        <div class="admin-card p-5 sm:p-6">
                            <div class="flex items-center gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-ember-100 text-ember-700"><?= icon('image', 'h-4 w-4') ?></span>
                                <div>
                                    <h2 class="text-sm font-extrabold text-forest-950"><?= esc($uploadTitles[$tabKey] ?? 'Gambar') ?></h2>
                                    <p class="text-[10px] text-stone-400">Kelola gambar dan video untuk bagian ini. Ikuti ketentuan format pada masing-masing kolom.</p>
                                </div>
                            </div>
                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <?php foreach ($uploadsByGroup[$tabKey] as $key => $upload) : ?>
                                    <?php
                                    $partial = ($upload['kind'] ?? 'image') === 'video'
                                        ? 'admin/partials/video_setting'
                                        : 'admin/partials/image_setting';
                                    ?>
                                    <?= $this->setData([
                                        'name'         => $upload['field'],
                                        'current'      => (string) ($settings[$key] ?? ''),
                                        'label'        => $upload['label'],
                                        'help'         => $upload['help'],
                                        'removeName'   => $upload['remove'],
                                        'previewClass' => $upload['preview'] ?? '',
                                    ])->include($partial, null, false) ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>

            <div class="mt-5 flex justify-end">
                <button type="submit" class="admin-btn admin-btn-primary"><?= icon('check', 'h-3.5 w-3.5') ?> Simpan semua pengaturan</button>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
