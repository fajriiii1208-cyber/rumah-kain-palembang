import { gsap } from 'gsap';

export const ATELIER_STEPS = [
    {
        key: 'garment',
        label: 'PILIH MODEL BUSANA',
        hint: 'Gaya & potongan acara',
        collection: 'garment_styles',
        slugKey: 'garment_style_slug',
        action: 'selectGarment',
    },
    {
        key: 'fabric',
        label: 'PILIH KAIN WASTRA',
        hint: 'Songket & Jumputan',
        collection: 'fabrics',
        slugKey: 'fabric_slug',
        action: 'selectFabric',
    },
    {
        key: 'color',
        label: 'WARNA PENDAMPING',
        hint: 'Kain polos selaras',
        collection: 'base_colors',
        slugKey: 'base_color_slug',
        action: 'selectBaseColor',
    },
    {
        key: 'panel',
        label: 'PENEMPATAN MOTIF',
        hint: 'Panel & aksen tenun',
        collection: 'panel_placements',
        slugKey: 'panel_placement_slug',
        action: 'selectPanel',
    },
    {
        key: 'package',
        label: 'SKALA PESANAN',
        hint: 'Satuan, jahit, sarimbit',
        collection: 'order_packages',
        slugKey: 'order_package_slug',
        action: 'selectPackage',
    },
    {
        key: 'addons',
        label: 'KEMASAN & EKSTRA',
        hint: 'Hardbox, selendang, kartu',
        collection: 'packaging_addons',
        slugKey: 'packaging_addon_slugs',
        action: 'toggleAddon',
    },
];

const RADIUS = 158;
const MAX_OFFSET = 3;
const OFFSET_DEG = 25;
const THRESHOLD = 45;

function mod(n, m) {
    return ((n % m) + m) % m;
}

function initials(name) {
    const parts = String(name || 'RK').trim().split(/\s+/).filter(Boolean);
    if (parts.length === 0) return 'RK';
    if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
    return (parts[0][0] + parts[1][0]).toUpperCase();
}

function prefersReducedMotion() {
    return typeof window !== 'undefined' && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
}

export function registerAtelierWheel(Alpine) {
    Alpine.data('atelierWheel', () => ({
        steps: ATELIER_STEPS,
        stepIndex: 0,
        index: 0,
        drag: { active: false, pointerId: null, x: 0, y: 0, accum: 0 },
        wheelAccum: 0,
        _wheelLockUntil: 0,
        _lastStickerKey: '',

        get rk() {
            return this.$store.rk;
        },

        get step() {
            return this.steps[this.stepIndex] || this.steps[0];
        },

        get items() {
            const list = this.rk.catalog?.[this.step.collection];
            return Array.isArray(list) ? list : [];
        },

        get activeItem() {
            return this.items[this.index] || null;
        },

        get medallions() {
            const list = this.items;
            const total = list.length;
            if (!total) return [];

            const out = [];
            const start = Math.max(0, this.index - MAX_OFFSET);
            const end = Math.min(total - 1, this.index + MAX_OFFSET);
            for (let i = start; i <= end; i += 1) {
                out.push({ item: list[i], i, offset: i - this.index, far: false });
            }
            return out;
        },

        init() {
            this.stepIndex = Math.max(0, Math.min(this.steps.length - 1, Number(this.rk.ui.activeAtelierStep) || 0));
            this.syncIndexFromStore();
            this._lastStickerKey = this.stickerKey();

            this.$watch('rk.ui.activeAtelierStep', (value) => {
                const next = Math.max(0, Math.min(this.steps.length - 1, Number(value) || 0));
                if (next === this.stepIndex) return;
                this.stepIndex = next;
                this.syncIndexFromStore();
                this.afterVisualChange(true);
            });

            this.$watch('rk.atelier', () => {
                this.syncIndexFromStore();
            });

            this.$watch('rk.catalog', () => {
                this.syncIndexFromStore();
                this.$nextTick(() => this.animateMedallions(false));
            });

            this.$nextTick(() => this.animateMedallions(false));
        },

        selectedSlug() {
            const step = this.step;
            if (step.key === 'addons') {
                return this.rk.atelier.packaging_addon_slugs?.[0] || null;
            }
            return this.rk.atelier[step.slugKey] || null;
        },

        isSelected(item) {
            if (!item) return false;
            if (this.step.key === 'addons') {
                if (item.addon_type === 'packaging') {
                    return this.rk.atelier.packaging_addon_slugs?.includes(item.slug) || false;
                }
                return this.rk.atelier.packaging_addon_slugs?.includes(item.slug) || false;
            }
            return this.rk.atelier[this.step.slugKey] === item.slug;
        },

        syncIndexFromStore() {
            const list = this.items;
            if (!list.length) {
                this.index = 0;
                return;
            }
            const slug = this.selectedSlug();
            const found = list.findIndex((it) => it.slug === slug);
            this.index = found >= 0 ? found : mod(this.index, list.length);
        },

        stickerKey() {
            return `${this.step.key}:${this.activeItem?.slug || ''}`;
        },

        priceLabel(item) {
            if (!item) return '';
            switch (this.step.key) {
                case 'garment':
                    return item.base_price_formatted || '';
                case 'fabric':
                    return `${item.price_per_piece_formatted || ''} / potong`;
                case 'color':
                case 'panel': {
                    const delta = Number(item.price_delta || 0);
                    return delta > 0 ? `+${item.price_delta_formatted}` : 'Termasuk';
                }
                case 'package': {
                    const sets = item.multiplier_sets || 1;
                    const disc = Number(item.discount_percent || 0);
                    return `${sets}× set${disc > 0 ? ` · Hemat ${disc}%` : ''}`;
                }
                case 'addons':
                    return item.price_formatted || 'Gratis';
                default:
                    return '';
            }
        },

        medallionStyle(m) {
            const angle = (m.offset * OFFSET_DEG * Math.PI) / 180;
            const x = RADIUS * Math.cos(angle);
            const y = RADIUS * Math.sin(angle);
            const abs = Math.abs(m.offset);
            const scale = abs === 0 ? 1 : abs === 1 ? 0.9 : abs === 2 ? 0.8 : 0.68;
            const opacity = abs === 0 ? 1 : abs === 1 ? 0.88 : abs === 2 ? 0.64 : 0.3;
            return `transform: translate3d(${x.toFixed(2)}px, ${y.toFixed(2)}px, 0) scale(${scale}); opacity: ${opacity}; z-index: ${10 - abs};`;
        },

        animateMedallions(animate = true) {
            const root = this.$root;
            if (!root) return;
            const nodes = root.querySelectorAll('.rk-wheel-medallion');
            const reduced = prefersReducedMotion();

            nodes.forEach((node) => {
                const idx = Number(node.getAttribute('data-medallion-index'));
                const item = this.items[idx];
                if (!item) return;
                const offset = idx - this.index;
                const far = Math.abs(offset) > MAX_OFFSET;
                const angle = (offset * OFFSET_DEG * Math.PI) / 180;
                const x = RADIUS * Math.cos(angle);
                const y = RADIUS * Math.sin(angle);
                const abs = Math.abs(offset);
                const scale = abs === 0 ? 1 : abs === 1 ? 0.9 : abs === 2 ? 0.8 : 0.68;
                const opacity = far ? 0 : abs === 0 ? 1 : abs === 1 ? 0.88 : abs === 2 ? 0.64 : 0.3;

                node.classList.toggle('is-active', offset === 0);
                node.classList.toggle('is-far', far);
                node.style.pointerEvents = far ? 'none' : '';
                node.style.zIndex = String(10 - Math.min(abs, 9));
                node.setAttribute('aria-hidden', far ? 'true' : 'false');

                if (animate && !reduced) {
                    gsap.to(node, {
                        x,
                        y,
                        scale,
                        opacity,
                        duration: 0.34,
                        ease: 'power3.out',
                        overwrite: 'auto',
                    });
                } else {
                    gsap.set(node, { x, y, scale, opacity });
                }
            });
        },

        popSticker() {
            const el = this.$root?.querySelector('.rk-wheel-sticker');
            if (!el || prefersReducedMotion()) return;
            gsap.killTweensOf(el);
            gsap.fromTo(
                el,
                { scale: 0.9 },
                {
                    keyframes: [
                        { scale: 1.03, duration: 0.12, ease: 'power2.out' },
                        { scale: 1, duration: 0.14, ease: 'power2.inOut' },
                    ],
                    duration: 0.26,
                    overwrite: 'auto',
                },
            );
        },

        afterVisualChange(stepChanged = false) {
            this.$nextTick(() => {
                this.animateMedallions(true);
                const key = this.stickerKey();
                if (stepChanged || key !== this._lastStickerKey) {
                    this._lastStickerKey = key;
                    this.popSticker();
                }
            });
        },

        tick() {
            window.rkAudio?.play?.('tick');
        },

        stepBy(dir, { silent = false } = {}) {
            const total = this.items.length;
            if (total < 2) return;
            const next = mod(this.index + dir, total);
            if (next === this.index) return;
            this.index = next;
            if (!silent) this.tick();
            this.afterVisualChange(false);
        },

        pickAt(itemIndex) {
            const i = Number(itemIndex);
            if (!Number.isInteger(i) || i < 0 || i >= this.items.length) return;
            if (i === this.index) {
                this.selectActive();
                return;
            }
            const total = this.items.length;
            const forward = mod(i - this.index, total) <= Math.floor(total / 2);
            this.index = i;
            this.tick();
            void forward;
            this.afterVisualChange(false);
        },

        selectActive() {
            const item = this.activeItem;
            if (!item) return false;

            const step = this.step;
            const action = step.action;
            let changed = false;

            if (typeof this.rk[action] === 'function') {
                changed = Boolean(this.rk[action](item.slug));
            }

            if (!changed && step.key !== 'addons' && !this.isSelected(item)) {
                return false;
            }

            this.popSticker();
            this.tick();

            window.dispatchEvent(
                new CustomEvent('rk:atelier-item-placed', {
                    detail: { step: step.key, slug: item.slug, item, changed },
                }),
            );

            return true;
        },

        goToStep(next) {
            const clamped = Math.max(0, Math.min(this.steps.length - 1, next));
            if (clamped === this.stepIndex) return;
            this.rk.setAtelierStep(clamped);
            this.tick();
        },

        prevStep() {
            if (this.stepIndex <= 0) return;
            this.rk.setAtelierStep(this.stepIndex - 1);
            this.tick();
        },

        nextStep() {
            if (this.stepIndex >= this.steps.length - 1) {
                this.selectActive();
                window.dispatchEvent(new CustomEvent('rk:atelier-trigger-checkout'));
                return;
            }
            this.selectActive();
            this.rk.setAtelierStep(this.stepIndex + 1);
            this.tick();
        },

        onWheel(event) {
            const now = performance.now();
            if (now < this._wheelLockUntil) return;
            const modeScale = event.deltaMode === 1 ? 32 : event.deltaMode === 2 ? 320 : 1;
            this.wheelAccum += event.deltaY * modeScale;
            if (Math.abs(this.wheelAccum) >= THRESHOLD) {
                const dir = this.wheelAccum > 0 ? 1 : -1;
                this.wheelAccum = 0;
                this._wheelLockUntil = now + 110;
                this.stepBy(dir);
            }
        },

        onPointerDown(event) {
            if (event.button !== undefined && event.button !== 0) return;
            if (event.target?.closest?.('.rk-wheel-arrow')) return;
            this.drag.active = true;
            this.drag.pointerId = event.pointerId;
            this.drag.x = event.clientX;
            this.drag.y = event.clientY;
            this.drag.accum = 0;
            try {
                event.currentTarget.setPointerCapture?.(event.pointerId);
            } catch {
                /* ignore */
            }
        },

        onPointerMove(event) {
            if (!this.drag.active) return;
            const dx = event.clientX - this.drag.x;
            const dy = event.clientY - this.drag.y;
            this.drag.x = event.clientX;
            this.drag.y = event.clientY;
            const dominant = Math.abs(dx) > Math.abs(dy) ? dx : -dy;
            this.drag.accum += dominant;

            if (Math.abs(this.drag.accum) >= THRESHOLD) {
                const dir = this.drag.accum > 0 ? 1 : -1;
                this.drag.accum = 0;
                this.stepBy(dir);
            }
        },

        onPointerUp(event) {
            if (!this.drag.active) return;
            this.drag.active = false;
            this.drag.pointerId = null;
            this.drag.accum = 0;
            try {
                event.currentTarget?.releasePointerCapture?.(event.pointerId);
            } catch {
                /* ignore */
            }
        },

        onKeydown(event) {
            const key = event.key;
            if (key === 'ArrowUp' || key === 'ArrowLeft') {
                event.preventDefault();
                this.stepBy(-1);
            } else if (key === 'ArrowDown' || key === 'ArrowRight') {
                event.preventDefault();
                this.stepBy(1);
            } else if (key === 'Enter' || key === ' ') {
                event.preventDefault();
                if (key === 'Enter' && event.shiftKey) {
                    this.nextStep();
                } else {
                    this.selectActive();
                }
            }
        },

        /* ----------------------- Medallion view helpers ----------------------- */
        initialsFor(item) {
            return initials(item?.short_label || item?.name || 'RK');
        },

        fabricStyle(item) {
            try {
                return window.rkPatterns?.fabricBackgroundStyle?.(item) || {};
            } catch {
                return {};
            }
        },

        addonIsPackaging(item) {
            return item?.addon_type === 'packaging';
        },
    }));
}
