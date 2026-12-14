<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="relative overflow-hidden bg-sand-50">
    <div class="pointer-events-none absolute right-0 top-0 h-full w-1/2 topo-pattern opacity-60"></div>
    <div class="pointer-events-none absolute -left-24 top-1/3 h-72 w-72 rounded-full bg-sand-200/70 blur-3xl"></div>

    <div class="container-x relative flex min-h-[68vh] flex-col items-center justify-center py-20 text-center sm:py-28">
        <span class="relative font-display text-[9rem] font-medium italic leading-none tracking-[-0.08em] text-forest-900/10 sm:text-[13rem]">404</span>
        <div class="-mt-16 grid h-16 w-16 place-items-center rounded-full bg-ember-600 text-white shadow-[0_18px_35px_-15px_rgba(230,94,46,.7)] sm:-mt-24 sm:h-20 sm:w-20">
            <?= icon('compass', 'h-8 w-8 sm:h-9 sm:w-9') ?>
        </div>

        <span class="eyebrow mt-7">Jalur ini sepertinya tidak ada</span>
        <h1 class="mt-5 max-w-2xl text-balance font-display text-4xl font-medium leading-[1.05] tracking-[-0.035em] text-forest-950 sm:text-5xl">
            Kamu tersesat di <span class="italic text-forest-600">jalur yang salah.</span>
        </h1>
        <p class="mt-4 max-w-md text-pretty text-sm leading-7 text-stone-500">
            Halaman yang kamu cari mungkin sudah dipindahkan, dihapus, atau belum pernah ada. Mari kembali ke jalur utama.
        </p>

        <div class="mt-8 flex flex-col gap-2.5 sm:flex-row">
            <a href="<?= site_url('/') ?>" class="btn btn-primary">
                <?= icon('arrow-left', 'h-4 w-4') ?> Kembali ke beranda
            </a>
            <a href="<?= site_url('event') ?>" class="btn btn-outline">Jelajahi event</a>
        </div>

        <p class="mt-8 text-[11px] font-semibold text-stone-400">
            Butuh bantuan? <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="font-extrabold text-forest-800 underline underline-offset-4 hover:text-ember-600">Chat tim Apex</a>
        </p>
    </div>
</section>
<?= $this->endSection() ?>
