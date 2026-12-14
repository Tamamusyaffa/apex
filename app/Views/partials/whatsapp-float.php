<?php if (site_setting('whatsapp_number')) : ?>
<a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="group fixed bottom-5 right-5 z-50 grid h-14 w-14 place-items-center rounded-full bg-[#0f7a40] text-white shadow-[0_14px_35px_-10px_rgba(15,122,64,.7)] transition-all duration-300 hover:scale-105 hover:bg-[#0b6634] sm:bottom-7 sm:right-7" aria-label="Hubungi Apex via WhatsApp">
    <span class="absolute right-[calc(100%+12px)] pointer-events-none whitespace-nowrap rounded-xl bg-forest-950 px-3.5 py-2 text-[11px] font-extrabold text-white opacity-0 shadow-lg transition-all duration-300 translate-x-2 group-hover:translate-x-0 group-hover:opacity-100">
        Chat tim Apex
        <span class="absolute -right-1 top-1/2 h-2 w-2 -translate-y-1/2 rotate-45 bg-forest-950"></span>
    </span>
    <?= icon('whatsapp', 'relative h-6 w-6') ?>
</a>
<?php endif; ?>
