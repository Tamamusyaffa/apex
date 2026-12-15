<!DOCTYPE html>
<html lang="id" class="h-full bg-sand-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#123427">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title ?? 'Masuk Admin') ?></title>
    <link rel="icon" href="<?= esc(favicon_url(), 'attr') ?>" type="<?= esc(favicon_mime(), 'attr') ?>">
    <link rel="preload" href="<?= base_url('assets/fonts/fraunces-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= base_url('assets/fonts/manrope-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/app.css') ?>">
</head>
<body class="min-h-full bg-sand-50 font-sans text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1.04fr_.96fr]">
        <aside class="relative hidden overflow-hidden bg-forest-950 p-10 text-sand-50 lg:flex lg:flex-col xl:p-14">
            <img src="<?= esc(media_url(site_setting('about_image_1') ?: 'assets/img/placeholder.svg'), 'attr') ?>" alt="" class="absolute inset-0 h-full w-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-b from-forest-950/85 via-forest-950/55 to-forest-950/95"></div>
            <div class="absolute inset-0 topo-pattern opacity-60"></div>

            <div class="relative flex items-center gap-3">
                <span class="relative shrink-0">
                    <span class="grid h-11 w-11 overflow-hidden rounded-full <?= cms_setting('logo') !== '' ? 'bg-white ring-1 ring-white/20' : 'bg-sand-50 text-forest-950' ?>">
                        <?php if (cms_setting('logo') !== '') : ?>
                            <img src="<?= esc(media_url(cms_setting('logo')), 'attr') ?>" alt="Logo <?= esc(cms_setting('site_name') ?: 'Apex Event Organizer', 'attr') ?>" class="h-full w-full object-cover">
                        <?php else : ?>
                            <span class="grid h-full w-full place-items-center">
                                <svg viewBox="0 0 40 40" class="h-6 w-6" fill="none" aria-hidden="true">
                                    <path d="M4 31 17.5 7 24 19l3.8-6L36 31H4Z" fill="currentColor"/>
                                    <path d="m17.5 7 5 9-5-3-3.6 4.4L11 12l6.5-5Z" fill="#e65e2e"/>
                                </svg>
                            </span>
                        <?php endif; ?>
                    </span>
                    <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full border-2 border-forest-950 bg-ember-500"></span>
                </span>
                <span class="flex flex-col leading-none">
                    <span class="font-display text-2xl font-bold tracking-[-0.04em]"><?= esc(cms_setting('site_short_name') ?: 'Apex') ?><span class="text-ember-400">.</span></span>
                    <span class="mt-1 text-[7px] font-extrabold uppercase tracking-[0.28em] text-sand-200/50"><?= esc(cms_setting('logo_subtext')) ?></span>
                </span>
            </div>

            <div class="relative mt-auto max-w-xl">
                <span class="eyebrow eyebrow-light">Apex Control Room</span>
                <h1 class="mt-5 text-balance font-display text-4xl font-medium leading-[1.05] tracking-[-0.04em] xl:text-5xl">
                    Kelola cerita, <span class="italic text-sand-300">ciptakan petualangan.</span>
                </h1>
                <p class="mt-5 max-w-md text-sm leading-7 text-sand-200/60">
                    Satu tempat untuk mengatur event, artikel, halaman website, pesan masuk, dan informasi kontak Apex.
                </p>
                <div class="mt-9 flex items-center gap-4 border-t border-white/10 pt-6">
                    <div class="flex -space-x-2">
                        <span class="grid h-8 w-8 place-items-center rounded-full border-2 border-forest-950 bg-forest-600 text-[8px] font-extrabold">AP</span>
                        <span class="grid h-8 w-8 place-items-center rounded-full border-2 border-forest-950 bg-ember-500 text-[8px] font-extrabold">TM</span>
                    </div>
                    <p class="text-[10px] leading-4 text-sand-200/45"><span class="font-bold text-sand-100/70">Dibuat oleh tim Apex.</span><br>Untuk petualangan yang lebih baik.</p>
                </div>
            </div>
        </aside>

        <main class="relative flex min-h-screen items-center justify-center overflow-hidden px-5 py-12 sm:px-8">
            <div class="pointer-events-none absolute inset-x-0 top-0 h-80 bg-sand-100"></div>
            <div class="pointer-events-none absolute right-0 top-0 h-80 w-1/2 topo-pattern opacity-60"></div>

            <div class="relative w-full max-w-[430px]">
                <a href="<?= site_url('/') ?>" class="mb-10 flex items-center gap-3 lg:hidden">
                    <span class="relative shrink-0">
                        <span class="grid h-10 w-10 overflow-hidden rounded-full <?= cms_setting('logo') !== '' ? 'bg-white ring-1 ring-forest-900/10' : 'bg-forest-900 text-sand-50' ?>">
                            <?php if (cms_setting('logo') !== '') : ?>
                                <img src="<?= esc(media_url(cms_setting('logo')), 'attr') ?>" alt="Logo <?= esc(cms_setting('site_name') ?: 'Apex Event Organizer', 'attr') ?>" class="h-full w-full object-cover">
                            <?php else : ?>
                                <span class="grid h-full w-full place-items-center">
                                    <svg viewBox="0 0 40 40" class="h-5 w-5" fill="none" aria-hidden="true">
                                        <path d="M4 31 17.5 7 24 19l3.8-6L36 31H4Z" fill="currentColor"/>
                                        <path d="m17.5 7 5 9-5-3-3.6 4.4L11 12l6.5-5Z" fill="#e65e2e"/>
                                    </svg>
                                </span>
                            <?php endif; ?>
                        </span>
                        <span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full border-2 border-sand-100 bg-ember-500"></span>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-2xl font-bold tracking-[-0.04em] text-forest-950"><?= esc(cms_setting('site_short_name') ?: 'Apex') ?><span class="text-ember-500">.</span></span>
                        <?php if (cms_setting('logo_subtext') !== '') : ?>
                            <span class="mt-1 text-[7px] font-extrabold uppercase tracking-[0.28em] text-stone-500"><?= esc(cms_setting('logo_subtext')) ?></span>
                        <?php endif; ?>
                    </span>
                </a>

                <div class="rounded-[1.75rem] border border-stone-200/80 bg-white p-6 shadow-[0_30px_70px_-55px_rgba(8,31,22,.5)] sm:p-9">
                    <div class="flex items-center gap-2 text-[9px] font-extrabold uppercase tracking-[0.18em] text-ember-600">
                        <span class="h-px w-6 bg-current"></span>
                        Akses terbatas
                    </div>
                    <h2 class="mt-4 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950">Selamat datang kembali.</h2>
                    <p class="mt-2 text-[12px] leading-6 text-stone-500">Masuk untuk mengelola konten dan petualangan Apex.</p>

                    <?php $error = session()->getFlashdata('error'); ?>
                    <?php $success = session()->getFlashdata('success'); ?>
                    <?php $errors = session()->getFlashdata('errors') ?: []; ?>

                    <?php if ($success) : ?>
                        <div class="flash-success mt-6 text-xs"><?= icon('check-circle', 'h-4 w-4 shrink-0') ?><span><?= esc($success) ?></span></div>
                    <?php endif; ?>
                    <?php if ($error) : ?>
                        <div class="flash-error mt-6 text-xs"><?= icon('alert-circle', 'h-4 w-4 shrink-0') ?><span><?= esc($error) ?></span></div>
                    <?php endif; ?>
                    <?php if ($errors) : ?>
                        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                            <ul class="list-disc space-y-1 pl-4">
                                <?php foreach ($errors as $message) : ?><li><?= esc($message) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= site_url('admin/login') ?>" method="post" class="mt-7 space-y-5">
                        <?= csrf_field() ?>
                        <div>
                            <label for="email" class="form-label">Alamat email</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('mail', 'h-4 w-4') ?></span>
                                <input type="email" name="email" id="email" value="<?= esc(old('email'), 'attr') ?>" required autocomplete="username" placeholder="nama@apexeventorganizer.id" class="form-input pl-11">
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between">
                                <label for="password" class="form-label">Password</label>
                                <span class="mb-2 text-[10px] font-semibold text-stone-400">Minimal 8 karakter</span>
                            </div>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('lock', 'h-4 w-4') ?></span>
                                <input type="password" name="password" id="password" required autocomplete="current-password" placeholder="Masukkan password" class="form-input pl-11 pr-12">
                                <button type="button" data-password-toggle="password" class="absolute right-2 top-1/2 grid h-8 w-8 -translate-y-1/2 place-items-center rounded-lg text-stone-400 transition hover:bg-stone-100 hover:text-forest-800" aria-label="Tampilkan password">
                                    <?= icon('eye', 'h-4 w-4') ?>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-full">
                            Masuk ke dashboard
                            <?= icon('arrow-right', 'h-4 w-4') ?>
                        </button>
                    </form>

                    <div class="mt-7 flex items-center justify-between border-t border-stone-100 pt-5">
                        <a href="<?= site_url('/') ?>" class="inline-flex items-center gap-1.5 text-[10px] font-bold text-stone-400 transition hover:text-forest-800">
                            <?= icon('arrow-left', 'h-3.5 w-3.5') ?> Kembali ke website
                        </a>
                        <span class="flex items-center gap-1.5 text-[9px] font-bold uppercase tracking-[0.12em] text-stone-300">
                            <?= icon('shield-check', 'h-3.5 w-3.5') ?> Secure login
                        </span>
                    </div>
                </div>

                <p class="mt-6 text-center text-[10px] text-stone-400">
                    &copy; <?= date('Y') ?> Apex Event Organizer. Area khusus administrator.
                </p>
            </div>
        </main>
    </div>

    <script src="<?= base_url('assets/js/app.js') ?>?v=<?= filemtime(FCPATH . 'assets/js/app.js') ?>" defer></script>
</body>
</html>
