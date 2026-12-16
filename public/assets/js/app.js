(() => {
    'use strict';

    const ready = (callback) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback, { once: true });
        } else {
            callback();
        }
    };

    ready(() => {
        initMobileMenu();
        initHeader();
        initHeroVideo();
        initReveal();
        initUploadPreviews();
        initVideoPreviews();
        initSlugFields();
        initAdminSidebar();
        initSettingsTabs();
        initRichEditors();
        initConfirmations();
        initPasswordToggles();
        initAutoSubmit();
        initWhatsAppModal();
        initFlashDismiss();
    });

    function initWhatsAppModal() {
        const modal = document.querySelector('[data-wa-modal]');
        if (!modal) return;

        const openers = document.querySelectorAll('[data-wa-modal-open]');
        const message = modal.querySelector('[data-wa-message]');
        const submit = modal.querySelector('[data-wa-submit]');
        const counter = modal.querySelector('[data-wa-count]');
        const topics = modal.querySelectorAll('[data-wa-topic]');
        const dialog = modal.querySelector('[role="dialog"]');

        if (!message || !submit) return;

        const baseUrl = submit.dataset.waBase || '';
        const defaultText = (submit.dataset.waDefault || '').trim();
        let lastFocused = null;

        const buildUrl = () => {
            const text = message.value.trim() || defaultText;
            return `${baseUrl}?text=${encodeURIComponent(text)}`;
        };

        const update = () => {
            submit.href = buildUrl();
            if (counter) counter.textContent = `${message.value.length}/1000`;
        };

        const setOpen = (open) => {
            modal.classList.toggle('hidden', !open);
            document.body.classList.toggle('overflow-hidden', open);

            if (open) {
                lastFocused = document.activeElement;
                update();
                window.setTimeout(() => {
                    message.focus();
                    message.setSelectionRange(message.value.length, message.value.length);
                }, 40);
            } else {
                if (lastFocused && typeof lastFocused.focus === 'function') {
                    lastFocused.focus();
                }
            }
        };

        openers.forEach((opener) => {
            opener.addEventListener('click', (event) => {
                event.preventDefault();
                setOpen(true);
            });
        });

        modal.querySelectorAll('[data-wa-modal-close]').forEach((button) => {
            button.addEventListener('click', () => setOpen(false));
        });

        topics.forEach((topic) => {
            topic.addEventListener('click', () => {
                topics.forEach((item) => item.classList.remove('is-active'));
                topic.classList.add('is-active');
                message.value = topic.dataset.waTopic || '';
                update();
                message.focus();
            });
        });

        message.addEventListener('input', () => {
            if (message.value === '') {
                topics.forEach((item) => item.classList.remove('is-active'));
            }
            update();
        });

        submit.addEventListener('click', () => {
            window.setTimeout(() => setOpen(false), 150);
        });

        modal.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setOpen(false);
                return;
            }

            if (event.key !== 'Tab' || !dialog) return;

            const focusable = [...dialog.querySelectorAll('a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])')]
                .filter((el) => el.offsetParent !== null);

            if (!focusable.length) return;

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        });

        update();
    }

    function initMobileMenu() {
        const button = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');

        if (!button || !menu) return;

        const openIcon = button.querySelector('.menu-open-icon');
        const closeIcon = button.querySelector('.menu-close-icon');

        const setOpen = (open) => {
            menu.classList.toggle('hidden', !open);
            button.setAttribute('aria-expanded', String(open));
            openIcon?.classList.toggle('hidden', open);
            closeIcon?.classList.toggle('hidden', !open);
        };

        button.addEventListener('click', () => {
            setOpen(menu.classList.contains('hidden'));
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setOpen(false);
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 960) setOpen(false);
        });
    }

    function initHeader() {
        const header = document.querySelector('[data-site-header]');
        if (!header) return;

        const update = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 12);
        };

        update();
        window.addEventListener('scroll', update, { passive: true });
    }

    function initHeroVideo() {
        const video = document.querySelector('[data-hero-video]');
        if (!video) return;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

        const syncPlayback = () => {
            if (reduceMotion.matches) {
                video.pause();
                video.removeAttribute('autoplay');
                return;
            }

            const playback = video.play();
            if (playback && typeof playback.catch === 'function') {
                playback.catch(() => {});
            }
        };

        const hideBrokenVideo = () => {
            video.style.display = 'none';
        };

        video.addEventListener('error', hideBrokenVideo);
        video.querySelector('source')?.addEventListener('error', hideBrokenVideo);

        syncPlayback();

        if (typeof reduceMotion.addEventListener === 'function') {
            reduceMotion.addEventListener('change', syncPlayback);
        } else if (typeof reduceMotion.addListener === 'function') {
            reduceMotion.addListener(syncPlayback);
        }
    }

    function initReveal() {
        const items = document.querySelectorAll('.reveal');
        if (!items.length) return;

        if (!('IntersectionObserver' in window)) {
            items.forEach((item) => item.classList.add('is-visible'));
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

        items.forEach((item) => observer.observe(item));
    }

    function initUploadPreviews() {
        document.querySelectorAll('[data-image-input]').forEach((input) => {
            const targetSelector = input.dataset.previewTarget;
            const target = targetSelector ? document.querySelector(targetSelector) : null;
            const fileName = input.closest('label')?.querySelector('[data-file-name]');

            input.addEventListener('change', () => {
                const file = input.files?.[0];

                if (!file) return;

                if (fileName) fileName.textContent = file.name;

                if (target && file.type.startsWith('image/')) {
                    const reader = new FileReader();

                    reader.addEventListener('load', () => {
                        target.src = String(reader.result);
                        target.classList.remove('hidden');
                        document.getElementById('avatar-initials')?.classList.add('hidden');
                    });

                    reader.readAsDataURL(file);
                }
            });
        });
    }

    function initVideoPreviews() {
        document.querySelectorAll('[data-video-input]').forEach((input) => {
            const field = input.closest('[data-video-field]');
            const targetSelector = input.dataset.previewTarget;
            const target = targetSelector ? document.querySelector(targetSelector) : null;
            const emptyState = field?.querySelector('[data-video-empty]');
            const fileName = input.closest('label')?.querySelector('[data-file-name]');
            const removeCheckbox = field?.querySelector('[data-video-remove]');

            input.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file) return;

                if (removeCheckbox) removeCheckbox.checked = false;
                if (fileName) fileName.textContent = file.name;

                if (target && file.type.startsWith('video/')) {
                    target.src = URL.createObjectURL(file);
                    target.classList.remove('hidden');
                    emptyState?.classList.add('hidden');
                    target.load();
                }
            });
        });
    }

    function slugify(value) {
        return value
            .toString()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/&/g, ' dan ')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/-+/g, '-')
            .replace(/^-|-$/g, '');
    }

    function initSlugFields() {
        const source = document.querySelector('[data-slug-source]');
        const target = document.querySelector('[data-slug-target]');

        if (!source || !target) return;

        let auto = target.value.trim() === '';
        target.dataset.auto = String(auto);

        target.addEventListener('input', () => {
            auto = target.value.trim() === '';
            target.dataset.auto = String(auto);
        });

        source.addEventListener('input', () => {
            if (auto) target.value = slugify(source.value);
        });
    }

    function initAdminSidebar() {
        const toggle = document.querySelector('[data-sidebar-toggle]');
        const sidebar = document.querySelector('[data-admin-sidebar]');
        const overlay = document.querySelector('[data-sidebar-overlay]');

        if (!toggle || !sidebar) return;

        const setOpen = (open) => {
            sidebar.classList.toggle('-translate-x-full', !open);
            overlay?.classList.toggle('hidden', !open);
            document.body.classList.toggle('overflow-hidden', open);
        };

        toggle.addEventListener('click', () => {
            setOpen(sidebar.classList.contains('-translate-x-full'));
        });

        sidebar.querySelectorAll('[data-sidebar-close]').forEach((button) => {
            button.addEventListener('click', () => setOpen(false));
        });

        overlay?.addEventListener('click', () => setOpen(false));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setOpen(false);
        });
    }

    function initSettingsTabs() {
        const tabs = document.querySelectorAll('[data-settings-tab]');
        const panels = document.querySelectorAll('[data-settings-panel]');

        if (!tabs.length || !panels.length) return;

        const activate = (name, updateHash = true) => {
            tabs.forEach((tab) => {
                const active = tab.dataset.settingsTab === name;
                tab.classList.toggle('is-active', active);
                tab.setAttribute('aria-selected', String(active));
            });

            panels.forEach((panel) => {
                panel.classList.toggle('hidden', panel.dataset.settingsPanel !== name);
            });

            const hiddenTab = document.getElementById('active-settings-tab');
            if (hiddenTab) hiddenTab.value = name;

            if (updateHash && history.replaceState) {
                history.replaceState(null, '', `#${name}`);
            }
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => activate(tab.dataset.settingsTab));
        });

        const hash = window.location.hash.replace('#', '');
        const valid = [...tabs].some((tab) => tab.dataset.settingsTab === hash);
        activate(valid ? hash : tabs[0].dataset.settingsTab, false);

        window.addEventListener('hashchange', () => {
            const next = window.location.hash.replace('#', '');
            if ([...tabs].some((tab) => tab.dataset.settingsTab === next)) {
                activate(next, false);
            }
        });
    }

    function initRichEditors() {
        const textareas = document.querySelectorAll('textarea.rich-editor');

        if (!textareas.length || typeof window.Quill === 'undefined') return;

        textareas.forEach((textarea) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'rich-editor-shell overflow-hidden rounded-xl border border-stone-300 bg-white';
            textarea.parentNode.insertBefore(wrapper, textarea.nextSibling);

            const editor = document.createElement('div');
            editor.innerHTML = textarea.value || '';
            wrapper.appendChild(editor);
            textarea.classList.add('hidden');

            const quill = new window.Quill(editor, {
                theme: 'snow',
                placeholder: textarea.getAttribute('placeholder') || 'Tulis konten di sini…',
                modules: {
                    toolbar: [
                        [{ header: [2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['blockquote', 'link'],
                        ['clean'],
                    ],
                },
            });

            textarea.closest('form')?.addEventListener('submit', () => {
                const html = quill.root.innerHTML.trim();
                textarea.value = html === '<p><br></p>' ? '' : html;
            });
        });
    }

    function initConfirmations() {
        document.querySelectorAll('[data-confirm]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const message = form.dataset.confirm || 'Yakin ingin melanjutkan?';

                if (!window.confirm(message)) {
                    event.preventDefault();
                }
            });
        });
    }

    function initPasswordToggles() {
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            const input = document.getElementById(button.dataset.passwordToggle);

            if (!input) return;

            button.addEventListener('click', () => {
                const visible = input.type === 'text';
                input.type = visible ? 'password' : 'text';
                button.setAttribute('aria-label', visible ? 'Tampilkan password' : 'Sembunyikan password');
            });
        });
    }

    function initAutoSubmit() {
        document.querySelectorAll('[data-auto-submit]').forEach((select) => {
            select.addEventListener('change', () => select.form?.requestSubmit());
        });
    }

    function initFlashDismiss() {
        document.querySelectorAll('[data-flash]').forEach((flash) => {
            const close = flash.querySelector('[data-flash-close]');

            close?.addEventListener('click', () => flash.remove());

            window.setTimeout(() => {
                flash.style.transition = 'opacity 400ms ease, transform 400ms ease';
                flash.style.opacity = '0';
                flash.style.transform = 'translateY(-6px)';

                window.setTimeout(() => flash.remove(), 450);
            }, 7000);
        });
    }
})();
