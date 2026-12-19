/* Panel Admin Rumah Kain Palembang — interaksi ringan tanpa framework. */
(function () {
    'use strict';

    function ready(fn) {
        if (document.readyState !== 'loading') {
            fn();
        } else {
            document.addEventListener('DOMContentLoaded', fn);
        }
    }

    ready(function () {
        /* ------------------------------------------------------------------
         * Laci navigasi mobile
         * ------------------------------------------------------------------ */
        const sidebar = document.getElementById('admin-sidebar');
        const overlay = document.querySelector('[data-admin-overlay]');
        const toggles = document.querySelectorAll('[data-admin-menu-toggle]');

        function setSidebar(open) {
            if (!sidebar) return;
            sidebar.classList.toggle('is-open', open);
            if (overlay) overlay.classList.toggle('is-open', open);
            document.body.classList.toggle('admin-nav-open', open);
            toggles.forEach(function (btn) {
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }

        toggles.forEach(function (btn) {
            btn.addEventListener('click', function () {
                setSidebar(!sidebar.classList.contains('is-open'));
            });
        });
        if (overlay) {
            overlay.addEventListener('click', function () {
                setSidebar(false);
            });
        }
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') setSidebar(false);
        });

        /* ------------------------------------------------------------------
         * Konfirmasi hapus / aksi destruktif
         * ------------------------------------------------------------------ */
        document.querySelectorAll('form[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                const message = form.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';
                if (!window.confirm(message)) {
                    event.preventDefault();
                }
            });
        });

        /* ------------------------------------------------------------------
         * Pratinjau unggahan gambar
         * ------------------------------------------------------------------ */
        document.querySelectorAll('[data-image-input]').forEach(function (input) {
            const previewSelector = input.getAttribute('data-image-input');
            const preview = previewSelector ? document.querySelector(previewSelector) : null;
            const emptySelector = input.getAttribute('data-image-empty');
            const empty = emptySelector ? document.querySelector(emptySelector) : null;

            input.addEventListener('change', function () {
                const file = input.files && input.files[0];
                if (!file || !preview) return;
                const reader = new FileReader();
                reader.onload = function (ev) {
                    preview.src = String(ev.target && ev.target.result ? ev.target.result : '');
                    preview.hidden = false;
                    if (empty) empty.hidden = true;
                };
                reader.readAsDataURL(file);
            });
        });

        /* ------------------------------------------------------------------
         * Tutup otomatis pesan flash setelah 6 detik
         * ------------------------------------------------------------------ */
        document.querySelectorAll('[data-flash]').forEach(function (el) {
            const dismiss = function () {
                el.style.transition = 'opacity 240ms ease, transform 240ms ease';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-6px)';
                window.setTimeout(function () {
                    el.remove();
                }, 260);
            };
            const btn = el.querySelector('[data-flash-close]');
            if (btn) btn.addEventListener('click', dismiss);
            window.setTimeout(dismiss, 6500);
        });

        /* ------------------------------------------------------------------
         * Salin kode pesanan / tautan nota
         * ------------------------------------------------------------------ */
        document.querySelectorAll('[data-copy]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const text = btn.getAttribute('data-copy') || '';
                const original = btn.getAttribute('data-copy-label') || btn.textContent;
                const done = function () {
                    btn.textContent = 'Tersalin!';
                    window.setTimeout(function () {
                        btn.textContent = original;
                    }, 1600);
                };
                if (navigator.clipboard && text) {
                    navigator.clipboard.writeText(text).then(done).catch(function () {});
                }
            });
        });
    });
})();
