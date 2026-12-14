<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->setData([
    'eyebrow'     => 'Informasi Apex',
    'heading'     => esc($page['title']),
    'description' => $page['excerpt'] ?: 'Informasi penting mengenai layanan dan kebijakan Apex Event Organizer.',
    'breadcrumbs' => [['label' => $page['title']]],
])->include('partials/page_header', null, false) ?>

<section class="bg-sand-50 section-space">
    <div class="container-x">
        <div class="mx-auto max-w-3xl">
            <div class="mb-8 flex flex-wrap items-center justify-between gap-3 border-b border-stone-200 pb-5">
                <span class="badge badge-forest">Diperbarui <?= tanggal_id($page['updated_at'] ?? $page['created_at']) ?></span>
                <a href="<?= site_url('kontak') ?>" class="link-arrow text-xs">
                    Pertanyaan? Hubungi kami
                    <?= icon('arrow-up-right', 'h-3.5 w-3.5') ?>
                </a>
            </div>

            <?php if (! empty($page['image'])) : ?>
                <img src="<?= esc(media_url($page['image']), 'attr') ?>" alt="<?= esc($page['title']) ?>" class="mb-10 aspect-[16/9] w-full rounded-[1.75rem] object-cover">
            <?php endif; ?>

            <div class="rich-content">
                <?= $page['content'] ?>
            </div>

            <div class="mt-12 rounded-[1.5rem] border border-stone-200 bg-white p-6 sm:flex sm:items-center sm:justify-between sm:gap-6">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-forest-100 text-forest-800"><?= icon('message-circle', 'h-4.5 w-4.5') ?></span>
                    <div>
                        <h2 class="font-display text-lg font-semibold text-forest-950">Masih ada yang ingin ditanyakan?</h2>
                        <p class="mt-1 text-[11px] leading-5 text-stone-500">Tim Apex siap membantu pada jam kerja.</p>
                    </div>
                </div>
                <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp btn-sm mt-4 shrink-0 sm:mt-0">
                    <?= icon('whatsapp', 'h-3.5 w-3.5') ?> Tanya via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
