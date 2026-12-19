import { gsap } from 'gsap';

const STEP_SLOT = {
    garment: 0,
    fabric: 1,
    color: 2,
    panel: 3,
    package: 4,
    addons: 5,
};

let activeTimeline = null;
let bound = false;

function reducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
}

function slotElement(step) {
    const stage = document.getElementById('atelier-tray-stage');
    if (!stage) return null;
    const slotIndex = STEP_SLOT[step];
    if (slotIndex === undefined) return null;
    return (
        stage.querySelector(`.tray-compartment[data-tray-slot="${step}"]`) ||
        stage.querySelector(`.tray-compartment[data-slot-index="${slotIndex}"]`)
    );
}

function paintswatch(step) {
    const layer = document.querySelector('.tailor-tool-layer');
    if (!layer) return;
    const swatch = layer.querySelector('.tailor-swatch');
    const ripple = layer.querySelector('.tailor-ripple');
    if (!swatch) return;

    const rk = (window.Alpine && window.Alpine.store) ? window.Alpine.store('rk') : null;
    let bg = {};
    try {
        if (step === 'color' && rk?.selectedBaseColor) {
            bg = {
                backgroundColor: rk.selectedBaseColor.hex_code,
                backgroundImage: `linear-gradient(140deg, ${rk.selectedBaseColor.hex_code}, ${rk.selectedBaseColor.shadow_hex})`,
            };
        } else if (step === 'addons' && rk?.selectedPackagingAddon) {
            bg = {
                backgroundColor: rk.selectedPackagingAddon.box_color_hex,
                backgroundImage: `linear-gradient(140deg, ${rk.selectedPackagingAddon.box_color_hex}, ${rk.selectedPackagingAddon.ribbon_hex})`,
            };
        } else if (rk?.selectedFabric) {
            bg = window.rkPatterns?.fabricBackgroundStyle?.(rk.selectedFabric) || {};
        }
    } catch {
        bg = {};
    }

    swatch.style.backgroundColor = bg.backgroundColor || '#d4af37';
    swatch.style.backgroundImage = bg.backgroundImage || 'none';
    swatch.style.backgroundSize = bg.backgroundSize || '26px 26px';
    swatch.style.backgroundPosition = 'center';

    if (ripple) {
        ripple.style.borderColor = step === 'color' && rk?.selectedBaseColor?.hex_code
            ? rk.selectedBaseColor.hex_code
            : '';
    }
}

function playPlaceCue() {
    window.rkAudio?.play?.('fabric_place');
}

export function runTailorChoreography(step) {
    const stage = document.getElementById('atelier-tray-stage');
    const layer = stage?.querySelector('.tailor-tool-layer');
    const rig = layer?.querySelector('.tailor-tool-rig');
    const swatch = layer?.querySelector('.tailor-swatch');
    const ripple = layer?.querySelector('.tailor-ripple');
    if (!stage || !layer || !rig || !ripple || !swatch) return null;

    // Bersihkan animasi sebelumnya.
    if (activeTimeline) {
        activeTimeline.kill();
        activeTimeline = null;
    }
    gsap.set(stage.querySelectorAll('.tray-compartment'), { clearProps: 'transform' });

    const target = slotElement(step);
    if (!target) return null;

    const stageRect = stage.getBoundingClientRect();
    const rect = target.getBoundingClientRect();
    const targetX = rect.left - stageRect.left + rect.width / 2;
    const targetY = rect.top - stageRect.top + rect.height / 2 + 6;

    paintswatch(step);

    // Mode gerak dikurangi: tanpa terbang, hanya bunyi kain & kilau singkat.
    if (reducedMotion()) {
        playPlaceCue();
        gsap.set([rig, ripple, swatch], { opacity: 0 });
        gsap.fromTo(
            target,
            { boxShadow: '0 0 0 0 rgba(231, 200, 110, 0.55)' },
            { boxShadow: '0 0 0 10px rgba(231, 200, 110, 0)', duration: 0.35, ease: 'power1.out', clearProps: 'boxShadow' },
        );
        return null;
    }

    const compact = window.innerWidth < 640;

    // Ripple selalu berada di titik slot tujuan.
    gsap.set(ripple, { x: targetX, y: targetY - 12, scale: 0.4, opacity: 0 });
    gsap.set(swatch, { opacity: 0, scale: 0.7 });

    const tl = gsap.timeline({
        defaults: { overwrite: 'auto' },
        onComplete: () => {
            gsap.set(rig, { clearProps: 'transform,opacity' });
            gsap.set(target, { clearProps: 'transform,boxShadow' });
            activeTimeline = null;
        },
    });

    tl.call(() => playPlaceCue(), null, 0.19);

    if (!compact) {
        // 0–190ms: pendekatan gunting penjepit dari kanan-atas.
        gsap.set(rig, {
            x: targetX + 160,
            y: targetY - 140,
            rotation: -18,
            opacity: 0,
            transformOrigin: '50% 50%',
        });
        tl.to(rig, { x: targetX, y: targetY - 10, rotation: -4, opacity: 1, duration: 0.19, ease: 'power3.out' }, 0)
            .to(swatch, { opacity: 1, scale: 1, duration: 0.12, ease: 'power2.out' }, 0.07)
            // 190–260ms: jatuhkan kain ke slot.
            .to(swatch, { opacity: 0, scale: 0.6, duration: 0.09, ease: 'power2.in' }, 0.2)
            // 260–520ms: alat penjepit keluar menjauh.
            .to(
                rig,
                { x: targetX + 120, y: targetY - 100, rotation: 8, opacity: 0, duration: 0.26, ease: 'power2.in' },
                0.26,
            );
    } else {
        gsap.set(rig, { opacity: 0 });
    }

    // 190–260ms: riak emas & pantulan mikro slot.
    tl.fromTo(
        ripple,
        { scale: 0.4, opacity: 0.75 },
        { scale: 1.35, opacity: 0, duration: 0.2, ease: 'power2.out' },
        0.19,
    ).fromTo(
        target,
        { scale: 0.96 },
        { scale: 1, duration: 0.09, ease: 'back.out(2.2)', transformOrigin: '50% 50%' },
        0.19,
    );

    activeTimeline = tl;

    return tl;
}

export function initTailorChoreography() {
    if (bound) return;
    bound = true;

    window.addEventListener('rk:atelier-item-placed', (event) => {
        const step = event?.detail?.step;
        if (!step) return;
        // Tunggu Alpine memperbarui DOM (slot aktif dsb.) sebelum diukur.
        requestAnimationFrame(() => {
            runTailorChoreography(step);
        });
    });
}
