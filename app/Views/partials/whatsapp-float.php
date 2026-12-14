<?php if (site_setting('whatsapp_number')) : ?>
<?php
$waNumber  = whatsapp_number();
$waDisplay = cms_setting('whatsapp_display') ?: site_setting('whatsapp_display', '+62 812-3456-7890');
$waMessage = cms_setting('whatsapp_message') ?: 'Halo Apex Event Organizer! Saya ingin berkonsultasi tentang petualangan outdoor.';
?>
<a href="<?= esc(whatsapp_url($waMessage), 'attr') ?>" target="_blank" rel="noopener noreferrer" data-wa-modal-open class="group fixed bottom-5 right-5 z-50 grid h-14 w-14 place-items-center rounded-full bg-[#0f7a40] text-white shadow-[0_14px_35px_-10px_rgba(15,122,64,.7)] transition-all duration-300 hover:scale-105 hover:bg-[#0b6634] sm:bottom-7 sm:right-7" aria-label="Buka dialog chat WhatsApp" aria-haspopup="dialog" aria-controls="wa-modal">
    <span class="absolute right-[calc(100%+12px)] pointer-events-none whitespace-nowrap rounded-xl bg-forest-950 px-3.5 py-2 text-[11px] font-extrabold text-white opacity-0 shadow-lg transition-all duration-300 translate-x-2 group-hover:translate-x-0 group-hover:opacity-100">
        Chat tim Apex
        <span class="absolute -right-1 top-1/2 h-2 w-2 -translate-y-1/2 rotate-45 bg-forest-950"></span>
    </span>
    <?= icon('whatsapp', 'relative h-6 w-6') ?>
</a>

<div id="wa-modal" data-wa-modal class="fixed inset-0 z-[80] hidden">
    <div class="absolute inset-0 bg-forest-950/65 backdrop-blur-sm" data-wa-modal-close></div>
    <div class="relative flex min-h-full items-center justify-center overflow-y-auto p-4 sm:p-6">
        <div class="relative w-full max-w-lg overflow-hidden rounded-[1.75rem] border border-white/60 bg-sand-50 shadow-[0_35px_90px_-30px_rgba(8,31,22,.8)]" role="dialog" aria-modal="true" aria-labelledby="wa-modal-title" aria-describedby="wa-modal-desc">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-36 topo-pattern opacity-70"></div>
            <div class="pointer-events-none absolute -right-16 -top-16 h-48 w-48 rounded-full bg-forest-100/80 blur-2xl"></div>

            <button type="button" data-wa-modal-close class="absolute right-4 top-4 z-10 grid h-9 w-9 place-items-center rounded-full border border-stone-200 bg-white/80 text-stone-500 backdrop-blur transition hover:border-forest-300 hover:text-forest-900" aria-label="Tutup dialog">
                <?= icon('x', 'h-4 w-4') ?>
            </button>

            <div class="relative p-6 sm:p-8">
                <div class="flex items-start gap-4 pr-8">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-[#0f7a40] text-white shadow-[0_12px_25px_-12px_rgba(15,122,64,.7)]">
                        <?= icon('whatsapp', 'h-6 w-6') ?>
                    </span>
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-[0.18em] text-ember-600">Chat via WhatsApp</span>
                        <h2 id="wa-modal-title" class="mt-2 font-display text-2xl font-semibold leading-tight tracking-[-0.03em] text-forest-950 sm:text-[1.75rem]">Ada yang bisa kami bantu?</h2>
                        <p id="wa-modal-desc" class="mt-2 text-[12px] leading-6 text-stone-600">Pilih topik cepat atau tulis pesanmu sendiri. Kami akan membalas secepatnya pada jam kerja.</p>
                    </div>
                </div>

                <div class="mt-6">
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-stone-500">Topik cepat</p>
                    <div class="mt-2.5 flex flex-wrap gap-2">
                        <button type="button" data-wa-topic="Halo Apex! Saya ingin bertanya tentang open trip yang tersedia." class="wa-topic-btn">Open trip</button>
                        <button type="button" data-wa-topic="Halo Apex! Saya ingin konsultasi mengenai private trip atau custom trip." class="wa-topic-btn">Private trip</button>
                        <button type="button" data-wa-topic="Halo Apex! Saya ingin bertanya tentang team building untuk kantor atau komunitas." class="wa-topic-btn">Team building</button>
                        <button type="button" data-wa-topic="Halo Apex! Saya ingin bertanya tentang jadwal dan harga trip terbaru." class="wa-topic-btn">Jadwal &amp; harga</button>
                    </div>
                </div>

                <div class="mt-5">
                    <label for="wa-modal-message" class="form-label">Pesan kamu</label>
                    <textarea id="wa-modal-message" data-wa-message rows="4" maxlength="1000" class="form-textarea min-h-[110px]" placeholder="Tulis pertanyaanmu di sini…"><?= esc($waMessage) ?></textarea>
                    <div class="mt-1.5 flex items-center justify-between gap-3 text-[10px] text-stone-500">
                        <span>Pesan masih bisa diubah sebelum dikirim.</span>
                        <span data-wa-count>0/1000</span>
                    </div>
                </div>

                <div class="mt-5 flex flex-col gap-2.5 sm:flex-row">
                    <a href="<?= esc(whatsapp_url($waMessage), 'attr') ?>" data-wa-submit data-wa-base="https://wa.me/<?= esc($waNumber, 'attr') ?>" data-wa-default="<?= esc($waMessage, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp flex-1">
                        <?= icon('whatsapp', 'h-4 w-4') ?>
                        Lanjut ke WhatsApp
                    </a>
                    <button type="button" data-wa-modal-close class="btn btn-outline">Tutup</button>
                </div>

                <div class="mt-5 flex flex-col justify-between gap-2 border-t border-stone-200 pt-4 text-[10px] font-semibold text-stone-500 sm:flex-row sm:items-center">
                    <span class="flex items-center gap-1.5">
                        <?= icon('clock', 'h-3.5 w-3.5 text-ember-500') ?>
                        <?= esc(cms_setting('operational_hours')) ?>
                    </span>
                    <span class="flex items-center gap-1.5">
                        <?= icon('shield-check', 'h-3.5 w-3.5 text-forest-600') ?>
                        Tujuan: <?= esc($waDisplay) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
