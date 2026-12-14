<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$errors  = session()->getFlashdata('errors') ?: [];
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
$socials = array_filter([
    'instagram' => site_setting('instagram'),
    'facebook'  => site_setting('facebook'),
    'youtube'   => site_setting('youtube'),
    'tiktok'    => site_setting('tiktok'),
]);
?>

<section class="relative overflow-hidden bg-forest-950 pb-24 pt-12 text-sand-50 sm:pt-16">
    <div class="pointer-events-none absolute inset-0 topo-pattern opacity-70"></div>
    <div class="pointer-events-none absolute -right-20 -top-20 h-80 w-80 rounded-full bg-forest-700/30 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-52 left-1/4 h-80 w-80 rounded-full bg-ember-500/10 blur-3xl"></div>

    <div class="container-x relative">
        <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[11px] font-bold text-sand-200/50">
            <a href="<?= site_url('/') ?>" class="transition hover:text-white">Beranda</a>
            <?= icon('chevron-right', 'h-3 w-3 text-sand-200/25') ?>
            <span class="text-sand-100/80">Kontak</span>
        </nav>

        <div class="mt-9 grid gap-8 lg:grid-cols-[1fr_.65fr] lg:items-end">
            <div>
                <span class="eyebrow eyebrow-light">Mari berbincang</span>
                <h1 class="mt-5 max-w-2xl text-balance font-display text-[2.8rem] font-medium leading-[1] tracking-[-0.04em] text-sand-50 sm:text-5xl lg:text-[4.2rem]">
                    Petualanganmu dimulai dari <span class="italic text-sand-300">satu pesan.</span>
                </h1>
            </div>
            <p class="max-w-md text-pretty text-sm leading-7 text-sand-200/65">
                Ada pertanyaan tentang jadwal, paket, atau itinerary custom? Pilih cara yang paling nyaman — tim kami akan merespons dengan senang hati.
            </p>
        </div>

        <div class="mt-12 grid gap-3 sm:grid-cols-3">
            <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm transition hover:border-white/20 hover:bg-white/[0.09]">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#0f7a40] text-white"><?= icon('whatsapp', 'h-5 w-5') ?></span>
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-sand-200/45">Paling cepat</p>
                    <p class="mt-0.5 truncate text-xs font-extrabold text-white">WhatsApp</p>
                </div>
                <?= icon('arrow-up-right', 'ml-auto h-4 w-4 shrink-0 text-sand-200/35 transition group-hover:text-white') ?>
            </a>
            <a href="mailto:<?= esc(site_setting('email'), 'attr') ?>" class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm transition hover:border-white/20 hover:bg-white/[0.09]">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-ember-600 text-white"><?= icon('mail', 'h-5 w-5') ?></span>
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-sand-200/45">Email resmi</p>
                    <p class="mt-0.5 truncate text-xs font-extrabold text-white"><?= esc(site_setting('email')) ?></p>
                </div>
                <?= icon('arrow-up-right', 'ml-auto h-4 w-4 shrink-0 text-sand-200/35 transition group-hover:text-white') ?>
            </a>
            <a href="<?= esc(site_setting('maps_url', '#'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur-sm transition hover:border-white/20 hover:bg-white/[0.09]">
                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-sand-200 text-forest-900"><?= icon('map-pin', 'h-5 w-5') ?></span>
                <div class="min-w-0">
                    <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-sand-200/45">Kantor kami</p>
                    <p class="mt-0.5 truncate text-xs font-extrabold text-white">Yogyakarta</p>
                </div>
                <?= icon('arrow-up-right', 'ml-auto h-4 w-4 shrink-0 text-sand-200/35 transition group-hover:text-white') ?>
            </a>
        </div>
    </div>
</section>

<section class="relative bg-sand-50 pb-20 sm:pb-24">
    <div class="container-x">
        <div class="grid gap-6 lg:grid-cols-[1.15fr_.85fr] lg:items-start">
            <!-- Contact form -->
            <div id="form" class="scroll-mt-28 -mt-14 rounded-[1.75rem] border border-stone-200 bg-white p-5 shadow-[0_30px_70px_-55px_rgba(8,31,22,.5)] sm:-mt-16 sm:p-8 lg:p-10">
                <span class="eyebrow">Kirim pesan</span>
                <h2 class="mt-4 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950 sm:text-[2rem]">Ceritakan rencanamu.</h2>
                <p class="mt-2 text-[12px] leading-6 text-stone-500">Isi formulir di bawah. Kami biasanya membalas dalam 1×24 jam kerja.</p>

                <?php if ($success) : ?>
                    <div data-flash class="flash-success mt-6">
                        <span class="mt-0.5"><?= icon('check-circle', 'h-5 w-5 shrink-0') ?></span>
                        <span class="flex-1"><?= esc($success) ?></span>
                        <button type="button" data-flash-close class="-mt-1 rounded-full p-1 text-forest-600 transition hover:bg-forest-100" aria-label="Tutup notifikasi"><?= icon('x', 'h-4 w-4') ?></button>
                    </div>
                <?php endif; ?>

                <?php if ($error) : ?>
                    <div data-flash class="flash-error mt-6">
                        <span class="mt-0.5"><?= icon('alert-circle', 'h-5 w-5 shrink-0') ?></span>
                        <span class="flex-1"><?= esc($error) ?></span>
                        <button type="button" data-flash-close class="-mt-1 rounded-full p-1 text-red-500 transition hover:bg-red-100" aria-label="Tutup notifikasi"><?= icon('x', 'h-4 w-4') ?></button>
                    </div>
                <?php endif; ?>

                <?php if ($errors) : ?>
                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-xs text-red-700">
                        <p class="font-extrabold">Mohon periksa isian berikut:</p>
                        <ul class="mt-2 list-disc space-y-1 pl-4">
                            <?php foreach ($errors as $message) : ?>
                                <li><?= esc($message) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('kontak') ?>" method="post" class="mt-7 space-y-5">
                    <?= csrf_field() ?>
                    <div class="absolute -left-[9999px] top-auto h-px w-px overflow-hidden" aria-hidden="true">
                        <label>Jangan diisi <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="form-label">Nama lengkap <span class="text-ember-500">*</span></label>
                            <input type="text" id="name" name="name" value="<?= esc(old('name'), 'attr') ?>" required maxlength="120" autocomplete="name" placeholder="Nama kamu" class="form-input">
                        </div>
                        <div>
                            <label for="email" class="form-label">Email <span class="text-ember-500">*</span></label>
                            <input type="email" id="email" name="email" value="<?= esc(old('email'), 'attr') ?>" required maxlength="180" autocomplete="email" placeholder="nama@email.com" class="form-input">
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="form-label">Nomor WhatsApp</label>
                            <input type="tel" id="phone" name="phone" value="<?= esc(old('phone'), 'attr') ?>" maxlength="40" autocomplete="tel" placeholder="0812 3456 7890" class="form-input">
                        </div>
                        <div>
                            <label for="subject" class="form-label">Subjek <span class="text-ember-500">*</span></label>
                            <input type="text" id="subject" name="subject" value="<?= esc(old('subject'), 'attr') ?>" required maxlength="200" placeholder="Contoh: Trip camping keluarga" class="form-input">
                        </div>
                    </div>

                    <div>
                        <label for="message" class="form-label">Pesan <span class="text-ember-500">*</span></label>
                        <textarea id="message" name="message" rows="5" required maxlength="5000" placeholder="Ceritakan jumlah peserta, tanggal rencana, dan kebutuhanmu…" class="form-textarea"><?= esc(old('message')) ?></textarea>
                    </div>

                    <div class="flex flex-col gap-4 border-t border-stone-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                        <p class="max-w-xs text-[10px] leading-4 text-stone-400">
                            Dengan mengirim pesan, kamu menyetujui <a href="<?= site_url('halaman/kebijakan-privasi') ?>" class="font-bold text-forest-700 underline underline-offset-2">kebijakan privasi</a> kami.
                        </p>
                        <button type="submit" class="btn btn-primary shrink-0">
                            Kirim pesan
                            <?= icon('send', 'h-4 w-4') ?>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Contact details -->
            <div class="-mt-2 space-y-4 lg:pl-2 lg:pt-4">
                <div class="rounded-[1.75rem] bg-forest-950 p-7 text-white">
                    <span class="eyebrow eyebrow-light">Respons cepat</span>
                    <h2 class="mt-4 font-display text-2xl font-medium leading-tight">Butuh jawaban sekarang? <span class="italic text-sand-300">Chat kami.</span></h2>
                    <p class="mt-3 text-xs leading-6 text-sand-200/60">Tim trip advisor kami online pada jam kerja. Konsultasi awal tidak dipungut biaya.</p>
                    <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-whatsapp mt-5 w-full">
                        <?= icon('whatsapp', 'h-4 w-4') ?>
                        <?= esc(site_setting('whatsapp_display')) ?>
                    </a>
                    <p class="mt-3 flex items-center justify-center gap-1.5 text-[9px] font-semibold uppercase tracking-[0.12em] text-sand-200/40">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        <?= esc(site_setting('operational_hours')) ?>
                    </p>
                </div>

                <div class="rounded-[1.75rem] border border-stone-200 bg-white p-7">
                    <h3 class="font-display text-lg font-semibold text-forest-950">Kantor & operasional</h3>
                    <div class="mt-5 space-y-5">
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-sand-100 text-forest-800"><?= icon('map-pin', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-400">Alamat</p>
                                <p class="mt-1 text-xs font-semibold leading-5 text-stone-600"><?= esc(site_setting('address')) ?></p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-sand-100 text-forest-800"><?= icon('phone', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-400">Telepon</p>
                                <a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', site_setting('phone')), 'attr') ?>" class="mt-1 block text-xs font-semibold text-stone-600 hover:text-forest-800"><?= esc(site_setting('phone')) ?></a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-sand-100 text-forest-800"><?= icon('mail', 'h-4 w-4') ?></span>
                            <div class="min-w-0">
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-400">Email</p>
                                <a href="mailto:<?= esc(site_setting('email'), 'attr') ?>" class="mt-1 block truncate text-xs font-semibold text-stone-600 hover:text-forest-800"><?= esc(site_setting('email')) ?></a>
                            </div>
                        </div>
                        <div class="flex items-start gap-3.5">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-sand-100 text-forest-800"><?= icon('clock', 'h-4 w-4') ?></span>
                            <div>
                                <p class="text-[9px] font-extrabold uppercase tracking-[0.14em] text-stone-400">Jam kerja</p>
                                <p class="mt-1 text-xs font-semibold leading-5 text-stone-600"><?= esc(site_setting('operational_hours')) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[1.75rem] border border-stone-200 bg-sand-100 p-6">
                    <div class="absolute inset-0 topo-pattern opacity-60"></div>
                    <div class="relative">
                        <div class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-[0.14em] text-forest-700"><?= icon('instagram', 'h-3.5 w-3.5') ?> Dari jalur</div>
                        <p class="mt-2 font-display text-lg text-forest-950">Ikuti keseharian kami di Instagram.</p>
                        <div class="mt-4 flex gap-2">
                            <?php foreach ($socials as $name => $url) : ?>
                                <a href="<?= esc($url, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-full border border-stone-300 bg-white text-stone-500 transition hover:border-forest-900 hover:bg-forest-900 hover:text-white" aria-label="<?= esc(ucfirst($name)) ?>">
                                    <?= icon($name, 'h-4 w-4') ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white section-space">
    <div class="container-x grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
        <div class="reveal">
            <span class="eyebrow">Sebelum bertanya</span>
            <h2 class="mt-5 heading-lg text-forest-950">Mungkin jawabannya <span class="italic text-forest-600">ada di sini.</span></h2>
            <p class="mt-4 max-w-sm text-[13px] leading-6 text-stone-500">Beberapa pertanyaan yang paling sering kami terima. Jika belum terjawab, jangan ragu menghubungi kami.</p>
            <a href="<?= esc(whatsapp_url('Halo Apex! Saya punya pertanyaan yang belum ada di FAQ.'), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="link-arrow mt-6">Tanya langsung <?= icon('arrow-right', 'h-4 w-4') ?></a>
        </div>

        <div class="reveal reveal-delay-1">
            <?php
            $faqs = [
                ['q' => 'Apakah pemula bisa ikut trip Apex?', 'a' => 'Tentu. Sebagian besar open trip kami dirancang untuk pemula dan dipandu oleh tim yang berpengalaman. Setiap event mencantumkan tingkat kesulitan agar kamu bisa memilih sesuai kemampuan.'],
                ['q' => 'Apa saja yang sudah termasuk dalam harga?', 'a' => 'Setiap paket memiliki cakupan yang berbeda. Rincian fasilitas selalu tercantum di halaman event. Jika ada yang belum jelas, tim kami akan membantu menjelaskan sebelum kamu mendaftar.'],
                ['q' => 'Bagaimana cara mendaftar?', 'a' => 'Klik tombol WhatsApp pada event yang kamu minati. Tim kami akan mengirimkan detail ketersediaan, formulir pendaftaran, dan instruksi pembayaran.'],
                ['q' => 'Bisakah membuat private trip atau team building?', 'a' => 'Bisa. Kami sering menyusun itinerary khusus untuk keluarga, komunitas, dan perusahaan. Ceritakan jumlah peserta, tanggal, dan kebutuhanmu melalui formulir kontak atau WhatsApp.'],
                ['q' => 'Bagaimana kebijakan pembatalan?', 'a' => 'Ketentuan pembatalan mengikuti syarat dan ketentuan yang berlaku. Secara umum, pembatalan lebih awal memiliki biaya administrasi lebih kecil. Detail lengkap dapat dilihat di halaman Syarat & Ketentuan.'],
            ];
            ?>
            <?php foreach ($faqs as $index => $faq) : ?>
                <details class="accordion-item" <?= $index === 0 ? 'open' : '' ?>>
                    <summary>
                        <?= esc($faq['q']) ?>
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-sand-100 text-forest-800 transition-transform duration-300"><?= icon('plus', 'h-3.5 w-3.5') ?></span>
                    </summary>
                    <p class="pb-5 pr-10 text-[13px] leading-6 text-stone-500"><?= esc($faq['a']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
