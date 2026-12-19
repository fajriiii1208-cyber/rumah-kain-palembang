/**
 * RUMAH KAIN PALEMBANG — GENERATOR 9 MOTIF WASTRA (SVG)
 * Menghasilkan tile SVG tajam untuk tiap pattern_key di database.
 */

const FALLBACK_FABRIC = {
    slug: 'songket-wa-gambir-jumputan',
    short_label: 'WA Gambir',
    pattern_key: 'gambir_diamond',
    primary_hex: '#B8532A',
    secondary_hex: '#9E3E1D',
    motif_hex: '#F3DF9F',
};

function normalizeFabric(fabric) {
    const f = { ...FALLBACK_FABRIC, ...(fabric || {}) };

    return {
        pattern_key: f.pattern_key || FALLBACK_FABRIC.pattern_key,
        primary_hex: /^#[0-9a-fA-F]{6}$/.test(f.primary_hex) ? f.primary_hex : FALLBACK_FABRIC.primary_hex,
        secondary_hex: /^#[0-9a-fA-F]{6}$/.test(f.secondary_hex) ? f.secondary_hex : FALLBACK_FABRIC.secondary_hex,
        motif_hex: /^#[0-9a-fA-F]{6}$/.test(f.motif_hex) ? f.motif_hex : FALLBACK_FABRIC.motif_hex,
    };
}

function tileBody({ pattern_key, primary_hex: p, secondary_hex: s, motif_hex: m }) {
    switch (pattern_key) {
        case 'sriwijaya_star':
            return `
                <rect width="72" height="72" fill="${p}"/>
                <g fill="none" stroke="${m}" stroke-width="2">
                    <rect x="16" y="16" width="40" height="40"/>
                    <rect x="16" y="16" width="40" height="40" transform="rotate(45 36 36)"/>
                </g>
                <path d="M36 8v56M8 36h56" stroke="${m}" stroke-width="1.2" opacity=".65"/>
                <circle cx="36" cy="36" r="5.5" fill="${m}"/>
                <circle cx="36" cy="36" r="2.4" fill="${s}"/>
                <g fill="${s}">
                    <rect x="31" y="0" width="10" height="4" rx="1"/>
                    <rect x="31" y="68" width="10" height="4" rx="1"/>
                    <rect x="0" y="31" width="4" height="10" rx="1"/>
                    <rect x="68" y="31" width="4" height="10" rx="1"/>
                </g>`;
        case 'jumputan_dot':
            return `
                <rect width="72" height="72" fill="${p}"/>
                <g fill="none" stroke="${m}" stroke-width="2">
                    <circle cx="18" cy="18" r="11"/>
                    <circle cx="18" cy="18" r="4" stroke="${s}"/>
                    <circle cx="54" cy="50" r="13"/>
                    <circle cx="54" cy="50" r="6" stroke="${s}"/>
                </g>
                <g fill="${m}" opacity=".9">
                    <circle cx="52" cy="14" r="4.5"/>
                    <circle cx="12" cy="52" r="5.5"/>
                    <circle cx="38" cy="36" r="2.8"/>
                </g>
                <g fill="${s}">
                    <circle cx="64" cy="30" r="3"/>
                    <circle cx="32" cy="64" r="3"/>
                    <circle cx="2" cy="36" r="2.4"/>
                    <circle cx="38" cy="2" r="2.4"/>
                </g>`;
        case 'chevron_gold':
            return `
                <rect width="72" height="72" fill="${p}"/>
                <rect y="0" width="72" height="9" fill="${s}"/>
                <rect y="63" width="72" height="9" fill="${s}"/>
                <path d="M0 28 12 17 24 28 36 17 48 28 60 17 72 28" fill="none" stroke="${m}" stroke-width="3"/>
                <path d="M0 43 12 32 24 43 36 32 48 43 60 32 72 43" fill="none" stroke="${m}" stroke-width="2" opacity=".85"/>
                <path d="M0 56 12 45 24 56 36 45 48 56 60 45 72 56" fill="none" stroke="${s}" stroke-width="2"/>
                <g fill="${m}">
                    <circle cx="12" cy="17" r="1.8"/>
                    <circle cx="36" cy="17" r="1.8"/>
                    <circle cx="60" cy="17" r="1.8"/>
                    <circle cx="24" cy="45" r="1.8"/>
                    <circle cx="48" cy="45" r="1.8"/>
                </g>`;
        case 'magenta_wave':
            return `
                <rect width="72" height="72" fill="${p}"/>
                <g fill="${m}">
                    <path d="M18 6 30 18 18 30 6 18Z"/>
                    <path d="M54 42 66 54 54 66 42 54Z" fill="${s}"/>
                </g>
                <g fill="none" stroke="${m}" stroke-width="2">
                    <path d="M54 6 66 18 54 30 42 18Z"/>
                    <path d="M18 42 30 54 18 66 6 54Z"/>
                </g>
                <g fill="${m}">
                    <circle cx="18" cy="18" r="2.6" fill="${s}"/>
                    <circle cx="54" cy="54" r="2.6" fill="${s}"/>
                    <circle cx="36" cy="0" r="2"/>
                    <circle cx="36" cy="36" r="2"/>
                    <circle cx="36" cy="72" r="2"/>
                    <circle cx="0" cy="36" r="2"/>
                    <circle cx="72" cy="36" r="2"/>
                </g>`;
        case 'indigo_lattice':
            return `
                <rect width="72" height="72" fill="${p}"/>
                <g stroke="${s}" stroke-width="3" fill="none">
                    <path d="M0 18 18 0M0 54 54 0M18 72 72 18M54 72 72 54M0 36 36 0M36 72 72 36"/>
                    <path d="M18 0 72 54M0 18 54 72M36 0 72 36M0 36 36 72M54 0 72 18M0 54 18 72" opacity=".55"/>
                </g>
                <g fill="${m}" opacity=".92">
                    <circle cx="36" cy="27" r="3.6"/>
                    <circle cx="44" cy="33" r="3.6"/>
                    <circle cx="41" cy="42" r="3.6"/>
                    <circle cx="31" cy="42" r="3.6"/>
                    <circle cx="28" cy="33" r="3.6"/>
                </g>
                <circle cx="36" cy="36" r="2.8" fill="${s}"/>`;
        case 'runway_medallion':
            return `
                <rect width="72" height="72" fill="${p}"/>
                <g fill="none" stroke="${m}">
                    <circle cx="36" cy="36" r="25" stroke-width="2"/>
                    <circle cx="36" cy="36" r="17" stroke-width="3" stroke="${s}"/>
                    <circle cx="0" cy="0" r="12" stroke-width="2" opacity=".8"/>
                    <circle cx="72" cy="0" r="12" stroke-width="2" opacity=".8"/>
                    <circle cx="0" cy="72" r="12" stroke-width="2" opacity=".8"/>
                    <circle cx="72" cy="72" r="12" stroke-width="2" opacity=".8"/>
                </g>
                <path d="M36 15 41 31 57 36 41 41 36 57 31 41 15 36 31 31Z" fill="${m}"/>
                <circle cx="36" cy="36" r="3.2" fill="${p}"/>
                <circle cx="36" cy="36" r="1.4" fill="${m}"/>`;
        case 'rose_tie_dye':
            return `
                <rect width="72" height="72" fill="${p}"/>
                <circle cx="20" cy="22" r="20" fill="none" stroke="${m}" stroke-width="6" opacity=".65"/>
                <circle cx="20" cy="22" r="9" fill="${m}" opacity=".55"/>
                <circle cx="54" cy="52" r="22" fill="none" stroke="${s}" stroke-width="8" opacity=".8"/>
                <circle cx="54" cy="52" r="10" fill="${s}" opacity=".7"/>
                <circle cx="58" cy="16" r="7" fill="${m}" opacity=".45"/>
                <circle cx="12" cy="56" r="8" fill="${s}" opacity=".5"/>
                <circle cx="28" cy="38" r="4" fill="${m}" opacity=".6"/>`;
        case 'limar_stripe':
            return `
                <rect width="72" height="72" fill="${p}"/>
                <g fill="${s}" opacity=".92">
                    <rect x="13" y="0" width="6" height="72"/>
                    <rect x="53" y="0" width="6" height="72"/>
                </g>
                <g stroke="${m}" stroke-width="2" fill="none">
                    <path d="M6 0v72M24 0v72M48 0v72M66 0v72"/>
                </g>
                <path d="M36 0v72" stroke="${m}" stroke-width="5"/>
                <g fill="${m}">
                    <circle cx="18" cy="12" r="1.8"/>
                    <circle cx="18" cy="36" r="1.8"/>
                    <circle cx="18" cy="60" r="1.8"/>
                    <circle cx="58" cy="24" r="1.8"/>
                    <circle cx="58" cy="48" r="1.8"/>
                </g>`;
        case 'gambir_diamond':
        default:
            return `
                <rect width="72" height="72" fill="${p}"/>
                <g fill="none">
                    <path d="M36 6 66 36 36 66 6 36Z" stroke="${m}" stroke-width="2"/>
                    <path d="M36 18 54 36 36 54 18 36Z" stroke="${s}" stroke-width="3"/>
                </g>
                <g fill="${m}">
                    <circle cx="36" cy="36" r="3.2"/>
                    <circle cx="36" cy="6" r="2.2"/>
                    <circle cx="36" cy="66" r="2.2"/>
                    <circle cx="6" cy="36" r="2.2"/>
                    <circle cx="66" cy="36" r="2.2"/>
                </g>
                <g fill="${s}" opacity=".85">
                    <circle cx="0" cy="0" r="3"/>
                    <circle cx="72" cy="0" r="3"/>
                    <circle cx="0" cy="72" r="3"/>
                    <circle cx="72" cy="72" r="3"/>
                </g>`;
    }
}

export function buildFabricPatternSvg(fabric) {
    const f = normalizeFabric(fabric);

    return `<svg xmlns="http://www.w3.org/2000/svg" width="72" height="72" viewBox="0 0 72 72">${tileBody(f)}</svg>`;
}

export function fabricDataUri(fabric) {
    return `data:image/svg+xml;charset=utf-8,${encodeURIComponent(buildFabricPatternSvg(fabric))}`;
}

export function fabricBackgroundStyle(fabric) {
    const f = normalizeFabric(fabric);

    return {
        backgroundColor: f.primary_hex,
        backgroundImage: `url("${fabricDataUri(f)}")`,
        backgroundSize: '72px 72px',
        backgroundRepeat: 'repeat',
    };
}

if (typeof window !== 'undefined') {
    window.rkPatterns = {
        buildFabricPatternSvg,
        fabricDataUri,
        fabricBackgroundStyle,
    };
}
