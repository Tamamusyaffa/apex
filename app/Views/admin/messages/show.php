<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$phoneRaw = preg_replace('/\D+/', '', (string) $message['phone']);
if ($phoneRaw && str_starts_with($phoneRaw, '0')) {
    $phoneRaw = '62' . substr($phoneRaw, 1);
}
?>
<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    <div>
        <a href="<?= site_url('admin/messages') ?>" class="inline-flex items-center gap-1.5 text-[10px] font-bold text-stone-400 transition hover:text-forest-800">
            <?= icon('arrow-left', 'h-3 w-3') ?> Kembali ke kotak masuk
        </a>
        <h1 class="mt-1 font-display text-2xl font-medium tracking-[-0.03em] text-forest-950 sm:text-3xl">Detail pesan</h1>
    </div>
    <form action="<?= site_url('admin/messages/' . $message['id'] . '/delete') ?>" method="post" data-confirm="Hapus pesan ini secara permanen?">
        <?= csrf_field() ?>
        <button type="submit" class="admin-btn admin-btn-danger"><?= icon('trash', 'h-3.5 w-3.5') ?> Hapus pesan</button>
    </form>
</div>

<div class="grid gap-5 xl:grid-cols-[minmax(0,1fr)_330px]">
    <div class="admin-card overflow-hidden">
        <div class="border-b border-stone-100 px-5 py-5 sm:px-6">
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-forest-50 px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-[0.08em] text-forest-700">Pesan website</span>
                <span class="text-[9px] font-semibold text-stone-400"><?= tanggal_id($message['created_at'], true, true) ?></span>
            </div>
            <h2 class="mt-3 font-display text-2xl font-semibold tracking-[-0.02em] text-forest-950"><?= esc($message['subject']) ?></h2>
        </div>
        <div class="px-5 py-6 sm:px-6">
            <div class="flex items-center gap-3 border-b border-stone-100 pb-5">
                <span class="grid h-10 w-10 place-items-center rounded-full bg-forest-900 text-[10px] font-extrabold text-white"><?= esc(strtoupper(substr($message['name'], 0, 2))) ?></span>
                <div>
                    <p class="text-[12px] font-extrabold text-forest-950"><?= esc($message['name']) ?></p>
                    <p class="mt-0.5 text-[10px] font-semibold text-stone-400">&lt;<?= esc($message['email']) ?>&gt;</p>
                </div>
            </div>
            <div class="mt-5 whitespace-pre-line text-[13px] leading-7 text-stone-600"><?= nl2br(esc($message['message'])) ?></div>
        </div>
        <div class="flex flex-col gap-2 border-t border-stone-100 bg-stone-50/50 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <a href="mailto:<?= esc($message['email'], 'attr') ?>?subject=<?= rawurlencode('Re: ' . $message['subject']) ?>" class="admin-btn admin-btn-muted"><?= icon('mail', 'h-3.5 w-3.5') ?> Balas via email</a>
            <?php if ($phoneRaw) : ?>
                <a href="https://wa.me/<?= esc($phoneRaw, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="admin-btn admin-btn-primary"><?= icon('whatsapp', 'h-3.5 w-3.5') ?> Balas via WhatsApp</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="space-y-5 self-start">
        <div class="admin-card p-5">
            <h2 class="text-sm font-extrabold text-forest-950">Informasi pengirim</h2>
            <div class="mt-4 space-y-4">
                <div>
                    <p class="admin-label">Nama</p>
                    <p class="text-[12px] font-bold text-stone-600"><?= esc($message['name']) ?></p>
                </div>
                <div>
                    <p class="admin-label">Email</p>
                    <a href="mailto:<?= esc($message['email'], 'attr') ?>" class="break-all text-[12px] font-bold text-forest-700 hover:text-ember-600"><?= esc($message['email']) ?></a>
                </div>
                <div>
                    <p class="admin-label">Nomor telepon</p>
                    <?php if ($message['phone']) : ?>
                        <a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', $message['phone']), 'attr') ?>" class="text-[12px] font-bold text-forest-700 hover:text-ember-600"><?= esc($message['phone']) ?></a>
                    <?php else : ?>
                        <p class="text-[12px] text-stone-400">Tidak dicantumkan</p>
                    <?php endif; ?>
                </div>
                <div>
                    <p class="admin-label">Diterima</p>
                    <p class="text-[12px] font-bold text-stone-600"><?= tanggal_id($message['created_at'], true, true) ?></p>
                </div>
                <div>
                    <p class="admin-label">Status</p>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-forest-50 px-2.5 py-1 text-[8px] font-extrabold uppercase tracking-wider text-forest-700"><?= icon('check', 'h-2.5 w-2.5', 2.5) ?> Sudah dibaca</span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-forest-950 p-5 text-white">
            <span class="grid h-9 w-9 place-items-center rounded-full bg-white/10 text-ember-400"><?= icon('message-circle', 'h-4 w-4') ?></span>
            <h2 class="mt-3 font-display text-lg font-medium">Balas dengan hangat.</h2>
            <p class="mt-2 text-[10px] leading-5 text-white/45">Respons yang baik membuat calon peserta merasa dihargai. Jangan lupa konfirmasi kebutuhan dan tanggal mereka.</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
