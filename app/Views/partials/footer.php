<?php
$footerPages = $footerPages ?? [];
$socials = array_filter([
    'instagram' => cms_setting('instagram'),
    'facebook'  => cms_setting('facebook'),
    'youtube'   => cms_setting('youtube'),
    'tiktok'    => cms_setting('tiktok'),
]);
$exploreLinks = array_filter([
    ['label' => cms_setting('footer_link_events'), 'url' => site_url('event')],
    ['label' => cms_setting('footer_link_journal'), 'url' => site_url('artikel')],
    ['label' => cms_setting('footer_link_about'), 'url' => site_url('tentang')],
    ['label' => cms_setting('footer_link_contact'), 'url' => site_url('kontak')],
], static fn (array $link): bool => trim($link['label']) !== '');
$footerLogo = cms_setting('logo');
$shortName  = cms_setting('site_short_name') ?: 'Apex';
$logoSub    = cms_setting('logo_subtext');
$siteName   = cms_setting('site_name') ?: 'Apex Event Organizer';
?>
<footer class="relative overflow-hidden bg-forest-950 text-sand-100">
    <div class="pointer-events-none absolute inset-0 topo-pattern opacity-[0.55]"></div>
    <div class="pointer-events-none absolute -right-28 -top-28 h-96 w-96 rounded-full bg-forest-800/50 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-48 -left-32 h-[28rem] w-[28rem] rounded-full bg-forest-700/25 blur-3xl"></div>

    <div class="relative">
        <div class="container-x border-b border-white/10 py-14 sm:py-16">
            <div class="grid gap-10 lg:grid-cols-[1.2fr_.8fr] lg:items-end">
                <div>
                    <?php if (cms_setting('footer_cta_eyebrow') !== '') : ?>
                        <span class="eyebrow eyebrow-light"><?= esc(cms_setting('footer_cta_eyebrow')) ?></span>
                    <?php endif; ?>
                    <h2 class="mt-5 max-w-2xl text-balance font-display text-4xl font-medium leading-[1.05] tracking-[-0.035em] text-sand-50 sm:text-5xl lg:text-[3.7rem]">
                        <?= esc(cms_setting('footer_cta_title')) ?> <span class="italic text-sand-300"><?= esc(cms_setting('footer_cta_accent')) ?></span>
                    </h2>
                </div>
                <div class="flex flex-col gap-4 sm:flex-row lg:justify-end">
                    <?php if (cms_setting('footer_cta_button_label') !== '') : ?>
                        <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-accent">
                            <?= icon('whatsapp', 'h-4 w-4') ?>
                            <?= esc(cms_setting('footer_cta_button_label')) ?>
                        </a>
                    <?php endif; ?>
                    <?php if (cms_setting('footer_cta_secondary_label') !== '') : ?>
                        <a href="<?= site_url('event') ?>" class="btn border border-white/20 text-white hover:border-white hover:bg-white hover:text-forest-950">
                            <?= esc(cms_setting('footer_cta_secondary_label')) ?>
                            <?= icon('arrow-up-right', 'h-4 w-4') ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="container-x grid gap-12 py-14 sm:grid-cols-2 lg:grid-cols-[1.55fr_.8fr_.8fr_1.2fr] lg:py-16">
            <div>
                <a href="<?= site_url('/') ?>" class="inline-flex items-center gap-3" aria-label="<?= esc($siteName, 'attr') ?>">
                    <span class="relative block shrink-0">
                        <span class="grid h-11 w-11 overflow-hidden rounded-full <?= $footerLogo !== '' ? 'bg-white ring-1 ring-white/20' : 'bg-sand-50 text-forest-950' ?>">
                            <?php if ($footerLogo !== '') : ?>
                                <img src="<?= esc(media_url($footerLogo), 'attr') ?>" alt="Logo <?= esc($siteName, 'attr') ?>" class="h-full w-full object-cover">
                            <?php else : ?>
                                <span class="grid h-full w-full place-items-center">
                                    <svg viewBox="0 0 40 40" class="h-6 w-6" fill="none" aria-hidden="true">
                                        <path d="M4 31 17.5 7 24 19l3.8-6L36 31H4Z" fill="currentColor"/>
                                        <path d="m17.5 7 5 9-5-3-3.6 4.4L11 12l6.5-5Z" fill="#e65e2e"/>
                                    </svg>
                                </span>
                            <?php endif; ?>
                        </span>
                    </span>
                    <span class="flex flex-col leading-none">
                        <span class="font-display text-2xl font-bold tracking-[-0.04em]"><?= esc($shortName) ?><span class="text-ember-400">.</span></span>
                        <?php if ($logoSub !== '') : ?>
                            <span class="mt-1 text-[7.5px] font-extrabold uppercase tracking-[0.28em] text-sand-200/55"><?= esc($logoSub) ?></span>
                        <?php endif; ?>
                    </span>
                </a>
                <?php if (cms_setting('footer_description') !== '') : ?>
                    <p class="mt-6 max-w-sm text-pretty text-sm leading-7 text-sand-200/65">
                        <?= esc(cms_setting('footer_description')) ?>
                    </p>
                <?php endif; ?>
                <div class="mt-7 flex items-center gap-2.5">
                    <?php foreach ($socials as $name => $url) : ?>
                        <a href="<?= esc($url, 'attr') ?>" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-full border border-white/15 text-sand-100/70 transition hover:border-ember-400 hover:bg-ember-500 hover:text-white" aria-label="<?= esc(ucfirst($name)) ?>">
                            <?= icon($name, 'h-4 w-4') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div>
                <h3 class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-sand-200/45"><?= esc(cms_setting('footer_explore_title')) ?></h3>
                <ul class="mt-5 space-y-3.5">
                    <?php foreach ($exploreLinks as $link) : ?>
                        <li><a href="<?= $link['url'] ?>" class="footer-link"><?= esc($link['label']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div>
                <h3 class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-sand-200/45"><?= esc(cms_setting('footer_information_title')) ?></h3>
                <ul class="mt-5 space-y-3.5">
                    <?php foreach ($footerPages as $page) : ?>
                        <li>
                            <a href="<?= site_url($page['slug'] === 'tentang-kami' ? 'tentang' : 'halaman/' . $page['slug']) ?>" class="footer-link">
                                <?= esc($page['title']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <?php if (cms_setting('footer_faq_label') !== '') : ?>
                        <li><a href="<?= site_url('kontak') ?>" class="footer-link"><?= esc(cms_setting('footer_faq_label')) ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <div>
                <h3 class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-sand-200/45"><?= esc(cms_setting('footer_contact_title')) ?></h3>
                <address class="mt-5 not-italic">
                    <?php if (cms_setting('address') !== '') : ?>
                        <p class="flex items-start gap-3 text-sm leading-6 text-sand-200/70">
                            <?= icon('map-pin', 'mt-0.5 h-4 w-4 shrink-0 text-ember-400') ?>
                            <span><?= esc(cms_setting('address')) ?></span>
                        </p>
                    <?php endif; ?>
                    <?php if (cms_setting('email') !== '') : ?>
                        <a href="mailto:<?= esc(cms_setting('email'), 'attr') ?>" class="mt-4 flex items-center gap-3 text-sm text-sand-200/70 transition hover:text-white">
                            <?= icon('mail', 'h-4 w-4 shrink-0 text-ember-400') ?>
                            <?= esc(cms_setting('email')) ?>
                        </a>
                    <?php endif; ?>
                    <?php if (site_setting('whatsapp_number') !== '' && cms_setting('whatsapp_display') !== '') : ?>
                        <a href="<?= esc(whatsapp_url(), 'attr') ?>" target="_blank" rel="noopener noreferrer" class="mt-4 flex items-center gap-3 text-sm text-sand-200/70 transition hover:text-white">
                            <?= icon('whatsapp', 'h-4 w-4 shrink-0 text-ember-400') ?>
                            <?= esc(cms_setting('whatsapp_display')) ?>
                        </a>
                    <?php endif; ?>
                </address>
                <?php if (cms_setting('operational_hours') !== '') : ?>
                    <div class="mt-5 flex items-center gap-2 text-[11px] font-semibold text-sand-200/50">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                        <?= esc(cms_setting('operational_hours')) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="container-x flex flex-col gap-3 border-t border-white/10 py-6 text-[11px] font-medium text-sand-200/40 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; <?= date('Y') ?> <?= esc($siteName) ?>. <?= esc(cms_setting('footer_copyright_text')) ?></p>
            <?php if (cms_setting('footer_credit_text') !== '') : ?>
                <p class="flex items-center gap-1.5">
                    <?= esc(cms_setting('footer_credit_text')) ?>
                    <?= icon('mountain-snow', 'h-3.5 w-3.5 text-ember-400/70') ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</footer>
