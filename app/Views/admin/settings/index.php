<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<?php
$get = static fn (string $key, string $default = ''): string => old($key, $settings[$key] ?? $default);
$tabs = [
    'general' => ['label' => 'Identitas', 'icon' => 'globe'],
    'home'    => ['label' => 'Homepage', 'icon' => 'sparkles'],
    'contact' => ['label' => 'Kontak', 'icon' => 'phone'],
    'social'  => ['label' => 'Media sosial', 'icon' => 'instagram'],
    'seo'     => ['label' => 'SEO', 'icon' => 'search'],
];
?>
<?= $this->include('admin/partials/form_errors') ?>

<form action="<?= site_url('admin/settings') ?>" method="post" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="active_tab" id="active-settings-tab" value="general">
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <a href="<?= site_url('admin') ?>" class="text-[10px] font-bold text-stone-400 hover:text-forest-800">Dashboard</a>
            <h1 class="mt-1 font-display text-3xl font-medium tracking-[-0.03em] text-forest-950">Pengaturan website</h1>
            <p class="mt-1 text-[12px] text-stone-500">Atur identitas, konten utama, kontak, dan informasi website.</p>
        </div>
        <button type="submit" class="admin-btn admin-btn-primary"><?= icon('check', 'h-3.5 w-3.5') ?> Simpan pengaturan</button>
    </div>

    <div class="grid gap-5 xl:grid-cols-[220px_minmax(0,1fr)]">
        <aside class="admin-card self-start p-2 xl:sticky xl:top-24">
            <div class="no-scrollbar flex gap-1 overflow-x-auto xl:flex-col">
                <?php foreach ($tabs as $key => $tab) : ?>
                    <button type="button" data-settings-tab="<?= esc($key, 'attr') ?>" class="settings-tab flex shrink-0 items-center gap-2.5 whitespace-nowrap rounded-lg px-3 py-2.5 text-left text-[11px] font-extrabold transition xl:w-full <?= $key === 'general' ? 'is-active' : '' ?>" aria-selected="<?= $key === 'general' ? 'true' : 'false' ?>">
                        <?= icon($tab['icon'], 'h-4 w-4') ?>
                        <?= esc($tab['label']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="mt-2 hidden rounded-lg bg-sand-50 p-3 xl:block">
                <p class="text-[9px] font-extrabold uppercase tracking-[0.1em] text-stone-400">Tips</p>
                <p class="mt-1.5 text-[9px] leading-4 text-stone-400">Gunakan gambar minimal 1200px agar tetap tajam di layar besar.</p>
            </div>
        </aside>

        <div class="min-w-0">
            <!-- GENERAL -->
            <section data-settings-panel="general" class="space-y-5">
                <div class="admin-card p-5 sm:p-6">
                    <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-forest-100 text-forest-800"><?= icon('globe', 'h-4 w-4') ?></span>
                        <div>
                            <h2 class="text-sm font-extrabold text-forest-950">Identitas website</h2>
                            <p class="text-[10px] text-stone-400">Nama, tagline, dan deskripsi yang tampil di seluruh situs.</p>
                        </div>
                    </div>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="site_name" class="admin-label">Nama website <span class="text-ember-500">*</span></label>
                            <input type="text" id="site_name" name="site_name" value="<?= esc($get('site_name', 'Apex Event Organizer'), 'attr') ?>" required class="admin-input">
                        </div>
                        <div>
                            <label for="site_short_name" class="admin-label">Nama pendek</label>
                            <input type="text" id="site_short_name" name="site_short_name" value="<?= esc($get('site_short_name', 'Apex'), 'attr') ?>" class="admin-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="site_tagline" class="admin-label">Tagline</label>
                            <input type="text" id="site_tagline" name="site_tagline" value="<?= esc($get('site_tagline'), 'attr') ?>" class="admin-input" placeholder="Outdoor Event & Adventure">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="site_description" class="admin-label">Deskripsi website</label>
                            <textarea id="site_description" name="site_description" rows="3" class="admin-input"><?= esc($get('site_description')) ?></textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="footer_description" class="admin-label">Deskripsi footer</label>
                            <textarea id="footer_description" name="footer_description" rows="3" class="admin-input"><?= esc($get('footer_description')) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="admin-card p-5 sm:p-6">
                    <h2 class="text-sm font-extrabold text-forest-950">Logo</h2>
                    <p class="mt-0.5 text-[10px] text-stone-400">Biarkan kosong untuk menggunakan logo teks Apex bawaan.</p>
                    <div class="mt-4">
                        <?= $this->setData([
                            'name'       => 'logo_image',
                            'current'    => $settings['logo'] ?? '',
                            'label'      => 'Logo website',
                            'help'       => 'Gunakan PNG transparan atau SVG. Maksimal 4 MB.',
                            'removeName' => 'remove_logo',
                        ])->include('admin/partials/image_setting', null, false) ?>
                    </div>
                </div>
            </section>

            <!-- HOMEPAGE -->
            <section data-settings-panel="home" class="hidden space-y-5">
                <div class="admin-card p-5 sm:p-6">
                    <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-ember-100 text-ember-700"><?= icon('sparkles', 'h-4 w-4') ?></span>
                        <div>
                            <h2 class="text-sm font-extrabold text-forest-950">Hero homepage</h2>
                            <p class="text-[10px] text-stone-400">Kesan pertama yang dilihat pengunjung.</p>
                        </div>
                    </div>
                    <div class="mt-5 space-y-5">
                        <div>
                            <label for="hero_eyebrow" class="admin-label">Eyebrow</label>
                            <input type="text" id="hero_eyebrow" name="hero_eyebrow" value="<?= esc($get('hero_eyebrow'), 'attr') ?>" class="admin-input">
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="hero_title" class="admin-label">Judul utama</label>
                                <input type="text" id="hero_title" name="hero_title" value="<?= esc($get('hero_title'), 'attr') ?>" class="admin-input">
                            </div>
                            <div>
                                <label for="hero_title_accent" class="admin-label">Judul aksen (italic)</label>
                                <input type="text" id="hero_title_accent" name="hero_title_accent" value="<?= esc($get('hero_title_accent'), 'attr') ?>" class="admin-input">
                            </div>
                        </div>
                        <div>
                            <label for="hero_subtitle" class="admin-label">Subjudul hero</label>
                            <textarea id="hero_subtitle" name="hero_subtitle" rows="3" class="admin-input"><?= esc($get('hero_subtitle')) ?></textarea>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="hero_badge_location" class="admin-label">Lokasi badge</label>
                                <input type="text" id="hero_badge_location" name="hero_badge_location" value="<?= esc($get('hero_badge_location'), 'attr') ?>" class="admin-input">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="hero_stat_number" class="admin-label">Angka pengalaman</label>
                                    <input type="text" id="hero_stat_number" name="hero_stat_number" value="<?= esc($get('hero_stat_number'), 'attr') ?>" class="admin-input">
                                </div>
                                <div>
                                    <label for="hero_stat_label" class="admin-label">Label</label>
                                    <input type="text" id="hero_stat_label" name="hero_stat_label" value="<?= esc($get('hero_stat_label'), 'attr') ?>" class="admin-input">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <?= $this->setData([
                            'name'       => 'hero_image',
                            'current'    => $settings['hero_image'] ?? '',
                            'label'      => 'Gambar hero utama',
                            'help'       => 'Gunakan foto potret / vertikal untuk komposisi terbaik.',
                            'removeName' => 'remove_hero_image',
                        ])->include('admin/partials/image_setting', null, false) ?>
                        <?= $this->setData([
                            'name'       => 'hero_secondary_image',
                            'current'    => $settings['hero_secondary_image'] ?? '',
                            'label'      => 'Gambar hero sekunder',
                            'help'       => 'Foto kecil yang muncul di sudut kiri bawah hero.',
                            'removeName' => 'remove_hero_secondary',
                        ])->include('admin/partials/image_setting', null, false) ?>
                    </div>
                </div>

                <div class="admin-card p-5 sm:p-6">
                    <h2 class="text-sm font-extrabold text-forest-950">Tentang & statistik</h2>
                    <p class="mt-0.5 text-[10px] text-stone-400">Konten pada bagian tentang Apex dan angka kepercayaan.</p>
                    <div class="mt-5 space-y-5">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="about_eyebrow" class="admin-label">Eyebrow</label>
                                <input type="text" id="about_eyebrow" name="about_eyebrow" value="<?= esc($get('about_eyebrow'), 'attr') ?>" class="admin-input">
                            </div>
                            <div>
                                <label for="stat_rating" class="admin-label">Rating</label>
                                <input type="text" id="stat_rating" name="stat_rating" value="<?= esc($get('stat_rating'), 'attr') ?>" class="admin-input">
                            </div>
                        </div>
                        <div>
                            <label for="about_title" class="admin-label">Judul tentang</label>
                            <input type="text" id="about_title" name="about_title" value="<?= esc($get('about_title'), 'attr') ?>" class="admin-input">
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="about_text_1" class="admin-label">Paragraf 1</label>
                                <textarea id="about_text_1" name="about_text_1" rows="5" class="admin-input"><?= esc($get('about_text_1')) ?></textarea>
                            </div>
                            <div>
                                <label for="about_text_2" class="admin-label">Paragraf 2</label>
                                <textarea id="about_text_2" name="about_text_2" rows="5" class="admin-input"><?= esc($get('about_text_2')) ?></textarea>
                            </div>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="stat_events" class="admin-label">Statistik event</label>
                                <input type="text" id="stat_events" name="stat_events" value="<?= esc($get('stat_events'), 'attr') ?>" class="admin-input">
                            </div>
                            <div>
                                <label for="stat_members" class="admin-label">Statistik peserta</label>
                                <input type="text" id="stat_members" name="stat_members" value="<?= esc($get('stat_members'), 'attr') ?>" class="admin-input">
                            </div>
                            <div>
                                <label for="stat_destinations" class="admin-label">Statistik destinasi</label>
                                <input type="text" id="stat_destinations" name="stat_destinations" value="<?= esc($get('stat_destinations'), 'attr') ?>" class="admin-input">
                            </div>
                        </div>
                    </div>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <?= $this->setData([
                            'name'       => 'about_image_1',
                            'current'    => $settings['about_image_1'] ?? '',
                            'label'      => 'Foto tentang 1',
                            'help'       => 'Foto utama pada kolase about, rasio potret.',
                            'removeName' => 'remove_about_1',
                        ])->include('admin/partials/image_setting', null, false) ?>
                        <?= $this->setData([
                            'name'       => 'about_image_2',
                            'current'    => $settings['about_image_2'] ?? '',
                            'label'      => 'Foto tentang 2',
                            'help'       => 'Foto pendamping pada kolase about.',
                            'removeName' => 'remove_about_2',
                        ])->include('admin/partials/image_setting', null, false) ?>
                    </div>
                </div>

                <div class="admin-card p-5 sm:p-6">
                    <h2 class="text-sm font-extrabold text-forest-950">Pengumuman & CTA</h2>
                    <div class="mt-5 space-y-5">
                        <div>
                            <label for="announcement_text" class="admin-label">Teks pengumuman atas</label>
                            <input type="text" id="announcement_text" name="announcement_text" value="<?= esc($get('announcement_text'), 'attr') ?>" class="admin-input">
                            <p class="mt-1.5 text-[9px] text-stone-400">Kosongkan untuk menyembunyikan bar pengumuman.</p>
                        </div>
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="cta_title" class="admin-label">Judul CTA</label>
                                <input type="text" id="cta_title" name="cta_title" value="<?= esc($get('cta_title'), 'attr') ?>" class="admin-input">
                            </div>
                            <div>
                                <label for="cta_text" class="admin-label">Teks CTA</label>
                                <textarea id="cta_text" name="cta_text" rows="2" class="admin-input"><?= esc($get('cta_text')) ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CONTACT -->
            <section data-settings-panel="contact" class="hidden space-y-5">
                <div class="admin-card p-5 sm:p-6">
                    <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-forest-100 text-forest-800"><?= icon('phone', 'h-4 w-4') ?></span>
                        <div>
                            <h2 class="text-sm font-extrabold text-forest-950">Kontak & WhatsApp</h2>
                            <p class="text-[10px] text-stone-400">Nomor ini dipakai untuk semua tombol WhatsApp di website.</p>
                        </div>
                    </div>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="whatsapp_number" class="admin-label">Nomor WhatsApp <span class="text-ember-500">*</span></label>
                            <input type="text" id="whatsapp_number" name="whatsapp_number" value="<?= esc($get('whatsapp_number'), 'attr') ?>" required class="admin-input" placeholder="6281234567890">
                            <p class="mt-1.5 text-[9px] text-stone-400">Gunakan format 62… tanpa spasi untuk hasil terbaik.</p>
                        </div>
                        <div>
                            <label for="whatsapp_display" class="admin-label">Tampilan nomor</label>
                            <input type="text" id="whatsapp_display" name="whatsapp_display" value="<?= esc($get('whatsapp_display'), 'attr') ?>" class="admin-input" placeholder="+62 812-3456-7890">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="whatsapp_message" class="admin-label">Pesan default WhatsApp</label>
                            <textarea id="whatsapp_message" name="whatsapp_message" rows="3" class="admin-input"><?= esc($get('whatsapp_message')) ?></textarea>
                        </div>
                        <div>
                            <label for="phone" class="admin-label">Nomor telepon</label>
                            <input type="text" id="phone" name="phone" value="<?= esc($get('phone'), 'attr') ?>" class="admin-input">
                        </div>
                        <div>
                            <label for="email" class="admin-label">Email</label>
                            <input type="email" id="email" name="email" value="<?= esc($get('email'), 'attr') ?>" class="admin-input">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="address" class="admin-label">Alamat kantor</label>
                            <textarea id="address" name="address" rows="2" class="admin-input"><?= esc($get('address')) ?></textarea>
                        </div>
                        <div>
                            <label for="operational_hours" class="admin-label">Jam operasional</label>
                            <input type="text" id="operational_hours" name="operational_hours" value="<?= esc($get('operational_hours'), 'attr') ?>" class="admin-input">
                        </div>
                        <div>
                            <label for="maps_url" class="admin-label">URL Google Maps</label>
                            <input type="url" id="maps_url" name="maps_url" value="<?= esc($get('maps_url'), 'attr') ?>" class="admin-input" placeholder="https://maps.google.com/…">
                        </div>
                    </div>
                </div>
            </section>

            <!-- SOCIAL -->
            <section data-settings-panel="social" class="hidden space-y-5">
                <div class="admin-card p-5 sm:p-6">
                    <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-ember-100 text-ember-700"><?= icon('instagram', 'h-4 w-4') ?></span>
                        <div>
                            <h2 class="text-sm font-extrabold text-forest-950">Media sosial</h2>
                            <p class="text-[10px] text-stone-400">Tautan ini tampil di header, footer, dan halaman kontak.</p>
                        </div>
                    </div>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="instagram" class="admin-label">Instagram</label>
                            <div class="relative"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('instagram', 'h-4 w-4') ?></span><input type="url" id="instagram" name="instagram" value="<?= esc($get('instagram'), 'attr') ?>" class="admin-input pl-9" placeholder="https://instagram.com/…"></div>
                        </div>
                        <div>
                            <label for="facebook" class="admin-label">Facebook</label>
                            <div class="relative"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('facebook', 'h-4 w-4') ?></span><input type="url" id="facebook" name="facebook" value="<?= esc($get('facebook'), 'attr') ?>" class="admin-input pl-9" placeholder="https://facebook.com/…"></div>
                        </div>
                        <div>
                            <label for="youtube" class="admin-label">YouTube</label>
                            <div class="relative"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('youtube', 'h-4 w-4') ?></span><input type="url" id="youtube" name="youtube" value="<?= esc($get('youtube'), 'attr') ?>" class="admin-input pl-9" placeholder="https://youtube.com/@…"></div>
                        </div>
                        <div>
                            <label for="tiktok" class="admin-label">TikTok</label>
                            <div class="relative"><span class="absolute left-3 top-1/2 -translate-y-1/2 text-stone-400"><?= icon('tiktok', 'h-4 w-4') ?></span><input type="url" id="tiktok" name="tiktok" value="<?= esc($get('tiktok'), 'attr') ?>" class="admin-input pl-9" placeholder="https://tiktok.com/@…"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SEO -->
            <section data-settings-panel="seo" class="hidden space-y-5">
                <div class="admin-card p-5 sm:p-6">
                    <div class="flex items-center gap-2.5 border-b border-stone-100 pb-4">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-stone-100 text-stone-600"><?= icon('search', 'h-4 w-4') ?></span>
                        <div>
                            <h2 class="text-sm font-extrabold text-forest-950">SEO website</h2>
                            <p class="text-[10px] text-stone-400">Informasi default untuk mesin pencari. Halaman tertentu dapat menimpanya.</p>
                        </div>
                    </div>
                    <div class="mt-5 space-y-5">
                        <div>
                            <label for="meta_title" class="admin-label">Meta title default</label>
                            <input type="text" id="meta_title" name="meta_title" value="<?= esc($get('meta_title'), 'attr') ?>" maxlength="200" class="admin-input">
                        </div>
                        <div>
                            <label for="meta_description" class="admin-label">Meta description default</label>
                            <textarea id="meta_description" name="meta_description" rows="3" maxlength="300" class="admin-input"><?= esc($get('meta_description')) ?></textarea>
                        </div>
                        <div>
                            <label for="meta_keywords" class="admin-label">Meta keywords</label>
                            <input type="text" id="meta_keywords" name="meta_keywords" value="<?= esc($get('meta_keywords'), 'attr') ?>" class="admin-input" placeholder="outdoor event organizer, open trip, camping, rafting">
                        </div>
                    </div>
                </div>
            </section>

            <div class="mt-5 flex justify-end">
                <button type="submit" class="admin-btn admin-btn-primary"><?= icon('check', 'h-3.5 w-3.5') ?> Simpan semua pengaturan</button>
            </div>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
