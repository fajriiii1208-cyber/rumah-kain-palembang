/**
 * RUMAH KAIN PALEMBANG — BARCODE SVG DETERMINISTIK
 * Menghasilkan barcode bergaya ritel (guard bars + quiet zone) tanpa library eksternal.
 */

function hashSeed(seed) {
    const s = String(seed ?? 'RKP-AT-000000');
    let h = 2166136261 >>> 0;

    for (let i = 0; i < s.length; i++) {
        h ^= s.charCodeAt(i);
        h = Math.imul(h, 16777619) >>> 0;
    }

    return (h >>> 0) || 0x9e3779b9;
}

export function barcodeBars(seed) {
    let state = hashSeed(seed);
    const rand = () => {
        state ^= state << 13;
        state >>>= 0;
        state ^= state >>> 17;
        state ^= state << 5;
        state >>>= 0;

        return state / 4294967296;
    };

    const bars = [];
    let x = 8;

    // Guard bar awal
    bars.push({ x, w: 2.6 });
    x += 2.6 + 1.4;

    while (x < 196) {
        const w = 0.9 + Math.floor(rand() * 3) * 0.8;
        const gap = 0.9 + Math.floor(rand() * 2) * 0.7;

        if (x + w > 198) {
            break;
        }

        bars.push({ x, w });
        x += w + gap;
    }

    // Guard bar akhir
    bars.push({ x: Math.min(Math.max(x + 0.6, 200), 209), w: 2.6 });

    return bars;
}

export function renderBarcodeSvg(seed, options = {}) {
    const { width = '100%', height = 44, color = '#2b1b16' } = options;
    const code = String(seed ?? 'RKP-AT-000000').replace(/[^A-Za-z0-9\-_]/g, '');
    const bars = barcodeBars(code);
    const safeColor = /^#[0-9a-fA-F]{3,8}$/.test(color) ? color : '#2b1b16';

    const rects = bars
        .map((bar) => `<rect x="${bar.x.toFixed(2)}" y="2" width="${bar.w.toFixed(2)}" height="39" fill="${safeColor}"/>`)
        .join('');

    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 220 44" width="${width}" height="${height}" preserveAspectRatio="none" role="img" aria-label="Barcode ${code}" shape-rendering="crispEdges">${rects}</svg>`;
}

export function hydrateBarcodes(root = document) {
    root.querySelectorAll('[data-rk-barcode]').forEach((el) => {
        const seed = el.getAttribute('data-rk-barcode') || '';
        const color = el.getAttribute('data-barcode-color') || '#2b1b16';
        el.innerHTML = renderBarcodeSvg(seed, { color, width: '100%', height: el.getAttribute('data-barcode-height') || 44 });
    });
}

if (typeof window !== 'undefined') {
    window.rkRenderBarcode = renderBarcodeSvg;
    window.rkBarcodeBars = barcodeBars;
}
