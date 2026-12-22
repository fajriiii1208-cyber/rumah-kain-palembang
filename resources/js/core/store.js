/**
 * RUMAH KAIN PALEMBANG — CLIENT-SIDE STATE ENGINE (Alpine.store('rk'))
 * Satu sumber kebenaran untuk Mode 1 (atelier) & Mode 2 (cabinet).
 */

import {
    fetchCatalog,
    postOrder,
    postPromoCheck,
    postQuoteAtelier,
    postQuoteCabinet,
} from './api.js';

const STORAGE = {
    mode: 'rk_active_mode',
    atelier: 'rk_atelier_config',
    cabinet: 'rk_cabinet_config',
};

const BUYER_ORDERS_KEY = 'rk_buyer_orders';

const ATELIER_DEFAULTS = {
    garment_style_slug: 'sarimbit-resepsi-klasik',
    fabric_slug: 'songket-wa-gambir-jumputan',
    base_color_slug: 'terakota-gambir',
    panel_placement_slug: 'panel-asimetris-vertikal',
    order_package_slug: 'kain-satuan',
    packaging_addon_slugs: ['hardbox-marun-emas'],
    delivery_method: 'delivery',
    city: 'Palembang',
    promo_code: '',
};

const CABINET_DEFAULTS = {
    cabinet_bundle_slug: 'hampers-seragam-6',
    fabric_slugs: [],
    delivery_method: 'pickup',
    city: 'Palembang',
    promo_code: '',
};

const quoteControllers = { atelier: null, cabinet: null };
const quoteTimers = { atelier: null, cabinet: null };
let toastTimer = null;

function readRaw(key) {
    try {
        return window.localStorage.getItem(key);
    } catch {
        return null;
    }
}

function writeRaw(key, value) {
    try {
        if (value === null || value === undefined) {
            window.localStorage.removeItem(key);
        } else {
            window.localStorage.setItem(key, value);
        }
    } catch {
        /* localStorage diblokir: state tetap berjalan di memori */
    }
}

function readJson(key) {
    const raw = readRaw(key);

    if (!raw) {
        return null;
    }

    try {
        const parsed = JSON.parse(raw);

        return parsed && typeof parsed === 'object' ? parsed : null;
    } catch {
        return null;
    }
}

function clone(value) {
    return JSON.parse(JSON.stringify(value));
}

/**
 * Simpan ringkasan pesanan ke riwayat lokal pembeli (dibaca Panel Pembeli).
 */
function rememberBuyerOrder(data) {
    if (!data || !data.order_code) {
        return;
    }

    try {
        const existing = readJson(BUYER_ORDERS_KEY);
        const list = Array.isArray(existing) ? existing : [];
        const entry = {
            code: String(data.order_code),
            total: String(data.grand_total_formatted || ''),
            mode: String(data.mode || ''),
            created_at: new Date().toISOString(),
        };
        const next = [entry, ...list.filter((item) => item && item.code !== entry.code)].slice(0, 20);

        writeRaw(BUYER_ORDERS_KEY, JSON.stringify(next));
    } catch {
        /* riwayat lokal opsional: abaikan bila penyimpanan diblokir */
    }
}

function slugSet(list) {
    return new Set((list || []).map((item) => item.slug));
}

function defaultPackagingSlug(catalog) {
    const packaging = (catalog?.packaging_addons || []).filter((a) => a.addon_type === 'packaging');

    return (packaging.find((a) => a.is_default) || packaging[0])?.slug || 'hardbox-marun-emas';
}

function defaultBundleSlug(catalog) {
    const bundles = catalog?.cabinet_bundles || [];

    return (bundles.find((b) => b.is_default) || bundles[0])?.slug || 'hampers-seragam-6';
}

function sanitizeAtelier(raw, catalog) {
    const input = { ...ATELIER_DEFAULTS, ...(raw && typeof raw === 'object' ? raw : {}) };

    if (!catalog) {
        return input;
    }

    const garments = catalog.garment_styles || [];
    const fabrics = catalog.fabrics || [];
    const colors = catalog.base_colors || [];
    const panels = catalog.panel_placements || [];
    const packages = catalog.order_packages || [];
    const addons = catalog.packaging_addons || [];

    const garmentSlugs = slugSet(garments);
    const fabricSlugs = slugSet(fabrics);
    const colorSlugs = slugSet(colors);
    const panelSlugs = slugSet(panels);
    const packageSlugs = slugSet(packages);
    const addonSlugs = slugSet(addons);
    const addonMap = new Map(addons.map((a) => [a.slug, a]));

    const pick = (value, set, fallbackSlug, firstItem) => {
        if (value && set.has(value)) {
            return value;
        }

        if (fallbackSlug && set.has(fallbackSlug)) {
            return fallbackSlug;
        }

        return firstItem?.slug || '';
    };

    const atelier = {
        garment_style_slug: pick(input.garment_style_slug, garmentSlugs, ATELIER_DEFAULTS.garment_style_slug, garments[0]),
        fabric_slug: pick(input.fabric_slug, fabricSlugs, ATELIER_DEFAULTS.fabric_slug, fabrics[0]),
        base_color_slug: pick(input.base_color_slug, colorSlugs, ATELIER_DEFAULTS.base_color_slug, colors[0]),
        panel_placement_slug: pick(input.panel_placement_slug, panelSlugs, ATELIER_DEFAULTS.panel_placement_slug, panels[0]),
        order_package_slug: pick(input.order_package_slug, packageSlugs, ATELIER_DEFAULTS.order_package_slug, packages[0]),
        packaging_addon_slugs: [],
        delivery_method: input.delivery_method === 'pickup' ? 'pickup' : 'delivery',
        city: typeof input.city === 'string' ? input.city : 'Palembang',
        promo_code: typeof input.promo_code === 'string' ? input.promo_code.toUpperCase() : '',
    };

    if (atelier.city.trim() === '') {
        atelier.city = 'Palembang';
    }

    let chosenAddons = Array.isArray(input.packaging_addon_slugs)
        ? input.packaging_addon_slugs.filter((slug) => addonSlugs.has(slug))
        : [];
    chosenAddons = [...new Set(chosenAddons)];

    const packagingChosen = chosenAddons.filter((slug) => addonMap.get(slug)?.addon_type === 'packaging');
    const nonPackaging = chosenAddons.filter((slug) => addonMap.get(slug)?.addon_type !== 'packaging');
    const packagingSlug = packagingChosen[0] || defaultPackagingSlug(catalog);

    atelier.packaging_addon_slugs = addonSlugs.has(packagingSlug) ? [packagingSlug, ...nonPackaging] : nonPackaging;

    return atelier;
}

function sanitizeCabinet(raw, catalog) {
    const input = { ...CABINET_DEFAULTS, ...(raw && typeof raw === 'object' ? raw : {}) };

    if (!catalog) {
        return input;
    }

    const bundles = catalog.cabinet_bundles || [];
    const bundleSlugs = slugSet(bundles);
    const fabricSlugsSet = slugSet(catalog.fabrics || []);
    const bundleSlug = bundleSlugs.has(input.cabinet_bundle_slug) ? input.cabinet_bundle_slug : defaultBundleSlug(catalog);
    const bundle = bundles.find((b) => b.slug === bundleSlug) || bundles[0];
    const maxSlots = bundle?.slots_count || 6;

    const fabrics = Array.isArray(input.fabric_slugs)
        ? input.fabric_slugs.filter((slug) => fabricSlugsSet.has(slug)).slice(0, maxSlots)
        : [];

    const cabinet = {
        cabinet_bundle_slug: bundleSlug,
        fabric_slugs: fabrics,
        delivery_method: input.delivery_method === 'delivery' ? 'delivery' : 'pickup',
        city: typeof input.city === 'string' && input.city.trim() !== '' ? input.city : 'Palembang',
        promo_code: typeof input.promo_code === 'string' ? input.promo_code.toUpperCase() : '',
    };

    return cabinet;
}

export function registerRkStore(Alpine) {
    Alpine.store('rk', {
        /* --------------------------------------------------------------
         * META & UI STATE
         * -------------------------------------------------------------- */
        initialized: false,
        _initializing: false,
        activeMode: 'atelier',
        catalog: null,
        catalogLoading: false,

        ui: {
            activeAtelierStep: 0,
            isQuoting: false,
            quoteError: null,
            lidClosed: false,
            checkoutOpen: false,
            cabinetStage: 'machine',
            cabinetDrumIndex: 0,
            cabinetDropActive: false,
            cabinetLidClosed: false,
            cabinetCheckoutOpen: false,
            mobileSheet: null,
            toast: { visible: false, text: '', tone: 'info' },
        },

        /* --------------------------------------------------------------
         * KONFIGURASI & QUOTE
         * -------------------------------------------------------------- */
        atelier: { ...ATELIER_DEFAULTS, packaging_addon_slugs: [...ATELIER_DEFAULTS.packaging_addon_slugs] },
        cabinet: { ...CABINET_DEFAULTS, fabric_slugs: [] },
        quotes: { atelier: null, cabinet: null },
        promoStatus: { atelier: null, cabinet: null },
        promoInput: '',

        history: { past: [], future: [], limit: 20 },

        checkoutForm: {
            customer_name: '',
            customer_phone: '',
            shipping_address: '',
            notes: '',
        },
        order: { submitting: false, error: null, lastOrder: null },

        /* --------------------------------------------------------------
         * GETTERS
         * -------------------------------------------------------------- */
        get currentQuote() {
            return this.quotes[this.activeMode] || null;
        },
        get canUndo() {
            return this.history.past.length > 0;
        },
        get canRedo() {
            return this.history.future.length > 0;
        },
        get selectedGarment() {
            return this.catalog?.garment_styles?.find((g) => g.slug === this.atelier.garment_style_slug) || null;
        },
        get selectedFabric() {
            return this.catalog?.fabrics?.find((f) => f.slug === this.atelier.fabric_slug) || null;
        },
        get hasAtelierProducts() {
            return Boolean(
                (this.catalog?.garment_styles || []).length
                && (this.catalog?.fabrics || []).length,
            );
        },
        get selectedBaseColor() {
            return this.catalog?.base_colors?.find((c) => c.slug === this.atelier.base_color_slug) || null;
        },
        get selectedPanel() {
            return this.catalog?.panel_placements?.find((p) => p.slug === this.atelier.panel_placement_slug) || null;
        },
        get selectedPackage() {
            return this.catalog?.order_packages?.find((p) => p.slug === this.atelier.order_package_slug) || null;
        },
        get selectedPackagingAddon() {
            const addons = this.catalog?.packaging_addons || [];
            const slugs = this.atelier.packaging_addon_slugs || [];
            const packaging = addons.filter((a) => a.addon_type === 'packaging');

            return packaging.find((a) => slugs.includes(a.slug)) || packaging[0] || null;
        },
        get selectedAddons() {
            const addons = this.catalog?.packaging_addons || [];
            return addons.filter((a) => (this.atelier.packaging_addon_slugs || []).includes(a.slug));
        },
        get currentCabinetBundle() {
            const bundles = this.catalog?.cabinet_bundles || [];
            return bundles.find((b) => b.slug === this.cabinet.cabinet_bundle_slug) || bundles[0] || null;
        },
        get cabinetFabrics() {
            return this.catalog?.cabinet_fabrics || [];
        },
        get activeDrumFabric() {
            const list = this.cabinetFabrics;
            if (!list.length) {
                return null;
            }
            const index = Math.max(0, Math.min(list.length - 1, this.ui.cabinetDrumIndex || 0));

            return list[index] || list[0];
        },
        get cabinetRolls() {
            const list = this.cabinetFabrics;
            const total = list.length;

            if (!total) {
                return { prev: null, active: null, next: null, total: 0 };
            }

            const active = ((this.ui.cabinetDrumIndex % total) + total) % total;

            return {
                prev: list[(active - 1 + total) % total],
                active: list[active],
                next: list[(active + 1) % total],
                activeIndex: active,
                total,
            };
        },
        get cabinetSlotsLimit() {
            return this.currentCabinetBundle?.slots_count || 6;
        },
        get cabinetSelectedCount() {
            return this.cabinet.fabric_slugs.length;
        },
        get cabinetIsComplete() {
            return this.cabinetSelectedCount === this.cabinetSlotsLimit && this.cabinetSelectedCount > 0;
        },
        get cabinetGroupedItems() {
            const map = new Map();

            (this.cabinet.fabric_slugs || []).forEach((slug) => {
                const fabric = this.cabinetFabricBySlug(slug);
                if (!fabric) return;
                if (!map.has(slug)) {
                    map.set(slug, { fabric, count: 0 });
                }
                map.get(slug).count += 1;
            });

            return Array.from(map.values());
        },

        /* --------------------------------------------------------------
         * INIT & SINKRONISASI
         * -------------------------------------------------------------- */
        async init() {
            if (this.initialized || this._initializing) {
                return;
            }

            this._initializing = true;
            this.catalogLoading = true;

            try {
                let catalog = (typeof window !== 'undefined' && window.__RK_CATALOG__) ? window.__RK_CATALOG__ : null;

                if (!catalog) {
                    const response = await fetchCatalog();
                    if (response.ok) {
                        catalog = response.data;
                    }
                }

                if (!catalog) {
                    this.showToast('Katalog gagal dimuat. Muat ulang halaman beberapa saat lagi.', 'error', 4200);
                    return;
                }

                this.catalog = catalog;

                // 1) Mode dari localStorage
                const storedMode = readRaw(STORAGE.mode);
                this.activeMode = storedMode === 'cabinet' ? 'cabinet' : 'atelier';

                // 2) Konfigurasi dari localStorage
                const storedAtelier = readJson(STORAGE.atelier);
                const storedCabinet = readJson(STORAGE.cabinet);

                let atelier = sanitizeAtelier(storedAtelier, catalog);
                let cabinet = sanitizeCabinet(storedCabinet, catalog);

                // 3) Override dari parameter URL
                const params = new URLSearchParams(window.location.search);
                const urlMode = params.get('mode');
                if (urlMode === 'atelier' || urlMode === 'cabinet') {
                    this.activeMode = urlMode;
                }

                const validAtelier = {
                    garment: slugSet(catalog.garment_styles),
                    fabric: slugSet(catalog.fabrics),
                    color: slugSet(catalog.base_colors),
                    panel: slugSet(catalog.panel_placements),
                    pkg: slugSet(catalog.order_packages),
                    addons: slugSet(catalog.packaging_addons),
                };

                if (params.has('g') && validAtelier.garment.has(params.get('g'))) atelier.garment_style_slug = params.get('g');
                if (params.has('f') && validAtelier.fabric.has(params.get('f'))) atelier.fabric_slug = params.get('f');
                if (params.has('c') && validAtelier.color.has(params.get('c'))) atelier.base_color_slug = params.get('c');
                if (params.has('p') && validAtelier.panel.has(params.get('p'))) atelier.panel_placement_slug = params.get('p');
                if (params.has('pkg') && validAtelier.pkg.has(params.get('pkg'))) atelier.order_package_slug = params.get('pkg');
                if (params.has('addons')) {
                    const list = (params.get('addons') || '').split(',').map((s) => s.trim()).filter((s) => validAtelier.addons.has(s));
                    if (list.length) atelier.packaging_addon_slugs = list;
                }
                if (params.has('delivery') && ['delivery', 'pickup'].includes(params.get('delivery'))) atelier.delivery_method = params.get('delivery');
                if (params.has('city') && params.get('city')) atelier.city = params.get('city');
                if (params.has('promo') && params.get('promo')) atelier.promo_code = params.get('promo').toUpperCase();

                if (params.has('bundle') && slugSet(catalog.cabinet_bundles).has(params.get('bundle'))) {
                    cabinet.cabinet_bundle_slug = params.get('bundle');
                }
                if (params.has('slots')) {
                    const list = (params.get('slots') || '').split(',').map((s) => s.trim()).filter(Boolean);
                    if (list.length) cabinet.fabric_slugs = list;
                }
                const urlDelivery = params.get('delivery') || params.get('method');
                if (urlDelivery && ['delivery', 'pickup'].includes(urlDelivery)) cabinet.delivery_method = urlDelivery;
                if (params.has('promo') && params.get('promo')) cabinet.promo_code = params.get('promo').toUpperCase();

                // 4) Validasi aman ulang terhadap katalog (fallback default)
                this.atelier = sanitizeAtelier(atelier, catalog);
                this.cabinet = sanitizeCabinet(cabinet, catalog);

                // Selaraskan indeks drum bila ada
                const drumTotal = this.cabinetFabrics.length;
                this.ui.cabinetDrumIndex = drumTotal ? Math.min(this.ui.cabinetDrumIndex, drumTotal - 1) : 0;

                this._persist(false);
                this.initialized = true;

                await this.refreshQuote(this.activeMode);
            } finally {
                this.catalogLoading = false;
                this._initializing = false;
            }
        },

        _persist(syncUrl = true) {
            writeRaw(STORAGE.atelier, JSON.stringify(this.atelier));
            writeRaw(STORAGE.cabinet, JSON.stringify(this.cabinet));
            writeRaw(STORAGE.mode, this.activeMode);

            if (syncUrl && this.initialized) {
                this._syncUrl();
            }
        },

        _syncUrl() {
            try {
                window.history.replaceState({ rk: true }, '', this.buildShareUrl());
            } catch {
                /* abaikan bila history API dibatasi */
            }
        },

        buildShareUrl() {
            const url = new URL(window.location.href);
            url.hash = '';
            url.search = '';
            const p = url.searchParams;
            p.set('mode', this.activeMode);

            if (this.activeMode === 'atelier') {
                if (this.atelier.garment_style_slug) p.set('g', this.atelier.garment_style_slug);
                if (this.atelier.fabric_slug) p.set('f', this.atelier.fabric_slug);
                if (this.atelier.base_color_slug) p.set('c', this.atelier.base_color_slug);
                if (this.atelier.panel_placement_slug) p.set('p', this.atelier.panel_placement_slug);
                if (this.atelier.order_package_slug) p.set('pkg', this.atelier.order_package_slug);

                const addons = this.atelier.packaging_addon_slugs || [];
                const def = [defaultPackagingSlug(this.catalog)];
                if (addons.join(',') !== def.join(',')) {
                    p.set('addons', addons.join(','));
                }
                if (this.atelier.delivery_method !== 'delivery') p.set('delivery', this.atelier.delivery_method);
                if (this.atelier.city && this.atelier.city !== 'Palembang') p.set('city', this.atelier.city);
                if (this.atelier.promo_code) p.set('promo', this.atelier.promo_code);
            } else {
                if (this.cabinet.cabinet_bundle_slug !== defaultBundleSlug(this.catalog)) {
                    p.set('bundle', this.cabinet.cabinet_bundle_slug);
                }
                if (this.cabinet.fabric_slugs.length) {
                    p.set('slots', this.cabinet.fabric_slugs.join(','));
                }
                if (this.cabinet.delivery_method !== 'pickup') p.set('delivery', this.cabinet.delivery_method);
                if (this.cabinet.city && this.cabinet.city !== 'Palembang') p.set('city', this.cabinet.city);
                if (this.cabinet.promo_code) p.set('promo', this.cabinet.promo_code);
            }

            return url.toString();
        },

        async copyShareUrl() {
            const url = this.buildShareUrl();
            let copied = false;

            try {
                if (navigator.clipboard?.writeText) {
                    await navigator.clipboard.writeText(url);
                    copied = true;
                }
            } catch {
                copied = false;
            }

            if (!copied) {
                try {
                    const area = document.createElement('textarea');
                    area.value = url;
                    area.setAttribute('readonly', '');
                    area.style.position = 'fixed';
                    area.style.opacity = '0';
                    document.body.appendChild(area);
                    area.select();
                    copied = document.execCommand('copy');
                    area.remove();
                } catch {
                    copied = false;
                }
            }

            this.showToast(
                copied ? 'Tautan rancangan berhasil disalin' : 'Tautan siap disalin dari bilah alamat browser',
                copied ? 'success' : 'info',
            );

            return url;
        },

        /* --------------------------------------------------------------
         * TOAST
         * -------------------------------------------------------------- */
        showToast(text, tone = 'info', duration = 2600) {
            this.ui.toast = { visible: true, text: String(text || ''), tone };
            if (toastTimer) {
                clearTimeout(toastTimer);
            }
            toastTimer = setTimeout(() => {
                this.ui.toast.visible = false;
            }, duration);
        },
        hideToast() {
            this.ui.toast.visible = false;
        },

        /* --------------------------------------------------------------
         * MODE & TAHAP
         * -------------------------------------------------------------- */
        setMode(mode) {
            const next = mode === 'cabinet' ? 'cabinet' : 'atelier';

            if (this.activeMode === next) {
                return;
            }

            this.activeMode = next;
            this.ui.activeAtelierStep = 0;
            this.ui.mobileSheet = null;
            this.ui.lidClosed = false;
            this.ui.checkoutOpen = false;
            this.ui.cabinetCheckoutOpen = false;

            writeRaw(STORAGE.mode, next);
            this._syncUrl();
            window.rkAudio?.play?.('tick');
            this.refreshQuote(next);
        },

        setAtelierStep(index) {
            const step = Math.max(0, Math.min(5, Number(index) || 0));
            this.ui.activeAtelierStep = step;
        },

        openMobileSheet(sheet) {
            this.ui.mobileSheet = sheet === 'receipt' ? 'receipt' : (sheet === 'wheel' ? 'wheel' : null);
        },
        closeMobileSheet() {
            this.ui.mobileSheet = null;
        },

        /* --------------------------------------------------------------
         * HISTORY (UNDO / REDO)
         * -------------------------------------------------------------- */
        _snapshot() {
            return clone({ atelier: this.atelier, cabinet: this.cabinet });
        },

        _pushHistory() {
            const snap = this._snapshot();
            const last = this.history.past[this.history.past.length - 1];

            if (last && JSON.stringify(last) === JSON.stringify(snap)) {
                return;
            }

            this.history.past.push(snap);
            if (this.history.past.length > this.history.limit) {
                this.history.past.shift();
            }
            this.history.future = [];
        },

        _restoreSnapshot(snap) {
            if (!snap) return;
            this.atelier = sanitizeAtelier(snap.atelier, this.catalog);
            this.cabinet = sanitizeCabinet(snap.cabinet, this.catalog);
            this._persist(true);
            this.scheduleQuoteRefresh('atelier');
            this.scheduleQuoteRefresh('cabinet');
        },

        undo() {
            if (!this.canUndo) return false;

            const snap = this.history.past.pop();
            this.history.future.push(this._snapshot());
            if (this.history.future.length > this.history.limit) {
                this.history.future.shift();
            }
            this._restoreSnapshot(snap);
            window.rkAudio?.play?.('tick');
            this.showToast('Perubahan terakhir dibatalkan', 'info', 1800);

            return true;
        },

        redo() {
            if (!this.canRedo) return false;

            const snap = this.history.future.pop();
            this.history.past.push(this._snapshot());
            if (this.history.past.length > this.history.limit) {
                this.history.past.shift();
            }
            this._restoreSnapshot(snap);
            window.rkAudio?.play?.('tick');
            this.showToast('Perubahan dikembalikan', 'info', 1800);

            return true;
        },

        /* --------------------------------------------------------------
         * QUOTE (DEBOUNCE 180ms + ABORTCONTROLLER)
         * -------------------------------------------------------------- */
        _atelierPayload() {
            return {
                garment_style_slug: this.atelier.garment_style_slug,
                fabric_slug: this.atelier.fabric_slug,
                base_color_slug: this.atelier.base_color_slug,
                panel_placement_slug: this.atelier.panel_placement_slug,
                order_package_slug: this.atelier.order_package_slug,
                packaging_addon_slugs: [...this.atelier.packaging_addon_slugs],
                delivery_method: this.atelier.delivery_method,
                city: this.atelier.city,
                promo_code: this.atelier.promo_code || null,
            };
        },

        _cabinetPayload() {
            return {
                cabinet_bundle_slug: this.cabinet.cabinet_bundle_slug,
                fabric_slugs: [...this.cabinet.fabric_slugs],
                delivery_method: this.cabinet.delivery_method,
                city: this.cabinet.city,
                promo_code: this.cabinet.promo_code || null,
            };
        },

        async refreshQuote(mode = this.activeMode) {
            const m = mode === 'cabinet' ? 'cabinet' : 'atelier';

            if (!this.catalog) {
                return;
            }

            if (m === 'atelier' && (!this.hasAtelierProducts || !this.selectedGarment || !this.selectedFabric)) {
                quoteControllers.atelier?.abort();
                quoteControllers.atelier = null;
                this.quotes.atelier = null;
                this.promoStatus.atelier = null;
                if (this.activeMode === 'atelier') {
                    this.ui.isQuoting = false;
                    this.ui.quoteError = null;
                }
                return;
            }

            if (m === 'cabinet' && this.cabinet.fabric_slugs.length === 0) {
                quoteControllers.cabinet?.abort();
                quoteControllers.cabinet = null;
                this.quotes.cabinet = null;
                this.promoStatus.cabinet = null;
                if (this.activeMode === 'cabinet') {
                    this.ui.isQuoting = false;
                    this.ui.quoteError = null;
                }
                return;
            }

            quoteControllers[m]?.abort();
            const controller = new AbortController();
            quoteControllers[m] = controller;

            if (this.activeMode === m) {
                this.ui.isQuoting = true;
                this.ui.quoteError = null;
            }

            try {
                const payload = m === 'atelier' ? this._atelierPayload() : this._cabinetPayload();
                const response = m === 'atelier'
                    ? await postQuoteAtelier(payload, { signal: controller.signal })
                    : await postQuoteCabinet(payload, { signal: controller.signal });

                if (controller.signal.aborted) {
                    return;
                }

                if (response.ok) {
                    this.quotes[m] = response.data;
                    this.promoStatus[m] = response.data.promo || null;
                    if (this.activeMode === m) {
                        this.ui.quoteError = null;
                    }
                } else {
                    if (this.activeMode === m) {
                        this.ui.quoteError = response.message || 'Gagal menghitung estimasi harga.';
                    }
                }
            } catch (error) {
                if (error?.name === 'AbortError') {
                    return;
                }
                if (this.activeMode === m) {
                    this.ui.quoteError = 'Gagal memperbarui estimasi harga. Periksa koneksi Anda.';
                }
            } finally {
                if (quoteControllers[m] === controller) {
                    quoteControllers[m] = null;
                    if (this.activeMode === m) {
                        this.ui.isQuoting = false;
                    }
                }
            }
        },

        scheduleQuoteRefresh(mode = this.activeMode) {
            const m = mode === 'cabinet' ? 'cabinet' : 'atelier';

            if (quoteTimers[m]) {
                clearTimeout(quoteTimers[m]);
            }

            quoteTimers[m] = setTimeout(() => {
                quoteTimers[m] = null;
                this.refreshQuote(m);
            }, 180);
        },

        /* --------------------------------------------------------------
         * SETTERS MODE 1 (ATELIER)
         * -------------------------------------------------------------- */
        _afterAtelierChange() {
            this._persist(true);
            this.scheduleQuoteRefresh('atelier');
        },

        _setAtelier(key, value) {
            if (!this.catalog || this.atelier[key] === value) {
                return false;
            }

            this._pushHistory();
            this.atelier[key] = value;
            this._afterAtelierChange();

            return true;
        },

        selectGarment(slug) {
            return this._setAtelier('garment_style_slug', slug);
        },
        selectFabric(slug) {
            return this._setAtelier('fabric_slug', slug);
        },
        selectBaseColor(slug) {
            return this._setAtelier('base_color_slug', slug);
        },
        selectPanel(slug) {
            return this._setAtelier('panel_placement_slug', slug);
        },
        selectPackage(slug) {
            return this._setAtelier('order_package_slug', slug);
        },

        toggleAddon(slug) {
            const addons = this.catalog?.packaging_addons || [];
            const addon = addons.find((a) => a.slug === slug);

            if (!addon) {
                return false;
            }

            let next = [...this.atelier.packaging_addon_slugs];
            const has = next.includes(slug);

            if (addon.addon_type === 'packaging') {
                if (has) {
                    // Tepat satu kemasan harus selalu aktif
                    return false;
                }
                const addonMap = new Map(addons.map((a) => [a.slug, a]));
                next = next.filter((s) => addonMap.get(s)?.addon_type !== 'packaging');
                next.unshift(slug);
            } else if (has) {
                next = next.filter((s) => s !== slug);
            } else {
                next.push(slug);
            }

            if (JSON.stringify(next) === JSON.stringify(this.atelier.packaging_addon_slugs)) {
                return false;
            }

            this._pushHistory();
            this.atelier.packaging_addon_slugs = next;
            this._afterAtelierChange();

            return true;
        },

        setAtelierDelivery(method) {
            const value = method === 'pickup' ? 'pickup' : 'delivery';
            if (this.atelier.delivery_method === value) return false;

            this._pushHistory();
            this.atelier.delivery_method = value;
            this._afterAtelierChange();

            return true;
        },

        setAtelierCity(city) {
            this.atelier.city = String(city ?? '').slice(0, 80);
            this._persist(true);
            this.scheduleQuoteRefresh('atelier');
        },

        /* --------------------------------------------------------------
         * PROMO
         * -------------------------------------------------------------- */
        async applyPromo(rawCode = null) {
            const raw = String(rawCode ?? this.promoInput ?? '').trim();
            const mode = this.activeMode;

            if (!this.catalog) return;

            if (raw === '') {
                this.clearPromo();
                return;
            }

            const subtotal = Number(this.quotes[mode]?.summary?.subtotal ?? 0);

            if (subtotal <= 0) {
                this.showToast('Lengkapi pilihan rancangan terlebih dahulu sebelum memakai kode promo.', 'error', 3000);
                return;
            }

            const response = await postPromoCheck({ code: raw, mode, subtotal });

            if (!response.ok) {
                this.showToast(response.message || 'Kode promo tidak dapat diperiksa saat ini.', 'error', 3200);
                return;
            }

            const data = response.data;
            this.promoStatus[mode] = data;

            if (data.applied) {
                if (mode === 'atelier') {
                    this._pushHistory();
                    this.atelier.promo_code = data.code;
                    this._afterAtelierChange();
                } else {
                    this._pushHistory();
                    this.cabinet.promo_code = data.code;
                    this._persist(true);
                    this.scheduleQuoteRefresh('cabinet');
                }
                this.promoInput = '';
                window.rkAudio?.play?.('stamp');
                this.showToast(data.message || 'Kode promo berhasil diterapkan.', 'success', 3000);
                await this.refreshQuote(mode);
            } else {
                if (mode === 'atelier' && this.atelier.promo_code) {
                    this._pushHistory();
                    this.atelier.promo_code = '';
                    this._afterAtelierChange();
                }
                if (mode === 'cabinet' && this.cabinet.promo_code) {
                    this._pushHistory();
                    this.cabinet.promo_code = '';
                    this._persist(true);
                    this.scheduleQuoteRefresh('cabinet');
                }
                this.showToast(data.message || 'Kode promo tidak berlaku untuk pesanan ini.', 'error', 3400);
            }
        },

        clearPromo() {
            const mode = this.activeMode;

            if (mode === 'atelier') {
                if (!this.atelier.promo_code) return;
                this._pushHistory();
                this.atelier.promo_code = '';
                this.promoStatus.atelier = null;
                this._afterAtelierChange();
            } else {
                if (!this.cabinet.promo_code) return;
                this._pushHistory();
                this.cabinet.promo_code = '';
                this.promoStatus.cabinet = null;
                this._persist(true);
                this.scheduleQuoteRefresh('cabinet');
            }

            window.rkAudio?.play?.('tick');
            this.showToast('Kode promo dihapus.', 'info', 2000);
        },

        /* --------------------------------------------------------------
         * AKSI MODE 2 (CABINET)
         * -------------------------------------------------------------- */
        rotateCabinetDrum(delta) {
            const total = this.cabinetFabrics.length;

            if (!total) return;

            const step = Math.trunc(Number(delta) || 0) || Math.sign(Number(delta) || 0);

            if (!step) return;

            this.ui.cabinetDrumIndex = (((this.ui.cabinetDrumIndex + step) % total) + total) % total;
            window.rkAudio?.play?.('tick');
        },

        setCabinetDrumIndex(index) {
            const total = this.cabinetFabrics.length;
            if (!total) return;

            const next = ((Math.trunc(Number(index) || 0) % total) + total) % total;
            if (next !== this.ui.cabinetDrumIndex) {
                this.ui.cabinetDrumIndex = next;
                window.rkAudio?.play?.('tick');
            }
        },

        cabinetFabricBySlug(slug) {
            return this.catalog?.fabrics?.find((f) => f.slug === slug) || null;
        },

        cabinetFabricAt(index) {
            const slug = this.cabinet.fabric_slugs[index];
            return slug ? this.cabinetFabricBySlug(slug) : null;
        },

        cabinetAddActiveFabric() {
            const fabric = this.activeDrumFabric;

            if (!fabric) return false;

            if (this.cabinetSelectedCount >= this.cabinetSlotsLimit) {
                return false;
            }

            this._pushHistory();
            this.cabinet.fabric_slugs = [...this.cabinet.fabric_slugs, fabric.slug];
            this._persist(true);
            this.scheduleQuoteRefresh('cabinet');

            return true;
        },

        cabinetRemoveSlot(index) {
            const i = Number(index);

            if (!Number.isInteger(i) || i < 0 || i >= this.cabinet.fabric_slugs.length) {
                return false;
            }

            this._pushHistory();
            const next = [...this.cabinet.fabric_slugs];
            next.splice(i, 1);
            this.cabinet.fabric_slugs = next;
            window.rkAudio?.play?.('tick');
            this._persist(true);
            this.scheduleQuoteRefresh('cabinet');

            return true;
        },

        cabinetClearBox() {
            if (this.cabinet.fabric_slugs.length > 0) {
                this._pushHistory();
            }

            this.cabinet.fabric_slugs = [];
            this.cabinet.promo_code = '';
            this.promoStatus.cabinet = null;
            this.ui.cabinetStage = 'machine';
            this.ui.cabinetLidClosed = false;
            this.ui.cabinetDropActive = false;
            this.ui.cabinetCheckoutOpen = false;
            this.quotes.cabinet = null;
            quoteControllers.cabinet?.abort();
            this._persist(true);
        },

        setCabinetBundle(slug) {
            if (!this.catalog || this.cabinet.cabinet_bundle_slug === slug) return false;

            const bundle = (this.catalog.cabinet_bundles || []).find((b) => b.slug === slug);
            if (!bundle) return false;

            this._pushHistory();
            this.cabinet.cabinet_bundle_slug = slug;
            this.cabinet.fabric_slugs = this.cabinet.fabric_slugs.slice(0, bundle.slots_count || 6);
            window.rkAudio?.play?.('tick');
            this._persist(true);
            this.scheduleQuoteRefresh('cabinet');

            return true;
        },

        setCabinetDelivery(method) {
            const value = method === 'delivery' ? 'delivery' : 'pickup';
            if (this.cabinet.delivery_method === value) return false;

            this._pushHistory();
            this.cabinet.delivery_method = value;
            this._persist(true);
            this.scheduleQuoteRefresh('cabinet');

            return true;
        },

        setCabinetCity(city) {
            this.cabinet.city = String(city ?? '').slice(0, 80);
            this._persist(true);
            this.scheduleQuoteRefresh('cabinet');
        },

        /* --------------------------------------------------------------
         * CHECKOUT / ORDER
         * -------------------------------------------------------------- */
        resetOrderError() {
            this.order.error = null;
        },

        async submitAtelierOrder() {
            if (this.order.submitting) return;

            const form = this.checkoutForm;
            const name = String(form.customer_name || '').trim();
            const phone = String(form.customer_phone || '').trim();
            const address = String(form.shipping_address || '').trim();
            const city = String(this.atelier.city || '').trim();

            if (name.length < 2) {
                this.order.error = 'Nama lengkap minimal 2 karakter.';
                return;
            }

            const digits = phone.replace(/\D+/g, '');
            if (digits.length < 9) {
                this.order.error = 'Nomor WhatsApp minimal 9 digit angka.';
                return;
            }

            if (this.atelier.delivery_method === 'delivery' && (address === '' || city === '')) {
                this.order.error = 'Alamat lengkap dan kota tujuan wajib diisi untuk pengiriman ekspedisi.';
                return;
            }

            this.order.submitting = true;
            this.order.error = null;

            try {
                const payload = {
                    mode: 'atelier',
                    customer_name: name,
                    customer_phone: phone,
                    delivery_method: this.atelier.delivery_method,
                    shipping_address: this.atelier.delivery_method === 'delivery' ? address : null,
                    city: city || 'Palembang',
                    notes: String(form.notes || '').trim() || null,
                    garment_style_slug: this.atelier.garment_style_slug,
                    fabric_slug: this.atelier.fabric_slug,
                    base_color_slug: this.atelier.base_color_slug,
                    panel_placement_slug: this.atelier.panel_placement_slug,
                    order_package_slug: this.atelier.order_package_slug,
                    packaging_addon_slugs: [...this.atelier.packaging_addon_slugs],
                    promo_code: this.atelier.promo_code || null,
                };

                const response = await postOrder(payload);

                if (!response.ok) {
                    this.order.error = response.message || 'Pesanan belum berhasil dibuat. Periksa kembali data Anda.';
                    return;
                }

                this.order.lastOrder = response.data;
                rememberBuyerOrder(response.data);
                window.rkAudio?.play?.('checkout_chime');
                this.showToast('Pesanan berhasil dibuat. Membuka nota digital…', 'success', 3000);
                window.location.href = response.data.receipt_url;
            } catch {
                this.order.error = 'Terjadi gangguan saat membuat pesanan. Silakan coba lagi.';
            } finally {
                this.order.submitting = false;
            }
        },

        async submitCabinetOrder() {
            if (this.order.submitting) return;

            const form = this.checkoutForm;
            const name = String(form.customer_name || '').trim();
            const phone = String(form.customer_phone || '').trim();
            const address = String(form.shipping_address || '').trim();
            const city = String(this.cabinet.city || '').trim();

            if (!this.cabinetIsComplete) {
                this.order.error = 'Kotak harus berisi tepat 6 gulungan kain sebelum dipesan.';
                return;
            }

            if (name.length < 2) {
                this.order.error = 'Nama lengkap minimal 2 karakter.';
                return;
            }

            const digits = phone.replace(/\D+/g, '');
            if (digits.length < 9) {
                this.order.error = 'Nomor WhatsApp minimal 9 digit angka.';
                return;
            }

            if (this.cabinet.delivery_method === 'delivery' && (address === '' || city === '')) {
                this.order.error = 'Alamat lengkap dan kota tujuan wajib diisi untuk pengiriman ekspedisi.';
                return;
            }

            this.order.submitting = true;
            this.order.error = null;

            try {
                const payload = {
                    mode: 'cabinet',
                    customer_name: name,
                    customer_phone: phone,
                    delivery_method: this.cabinet.delivery_method,
                    shipping_address: this.cabinet.delivery_method === 'delivery' ? address : null,
                    city: city || 'Palembang',
                    notes: String(form.notes || '').trim() || null,
                    cabinet_bundle_slug: this.cabinet.cabinet_bundle_slug,
                    fabric_slugs: [...this.cabinet.fabric_slugs],
                    promo_code: this.cabinet.promo_code || null,
                };

                const response = await postOrder(payload);

                if (!response.ok) {
                    this.order.error = response.message || 'Pesanan belum berhasil dibuat. Periksa kembali data Anda.';
                    return;
                }

                this.order.lastOrder = response.data;
                rememberBuyerOrder(response.data);
                window.rkAudio?.play?.('checkout_chime');
                this.showToast('Pesanan berhasil dibuat. Membuka nota digital…', 'success', 3000);
                window.location.href = response.data.receipt_url;
            } catch {
                this.order.error = 'Terjadi gangguan saat membuat pesanan. Silakan coba lagi.';
            } finally {
                this.order.submitting = false;
            }
        },
    });
}
