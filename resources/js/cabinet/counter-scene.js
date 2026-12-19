import { gsap } from 'gsap';

let bound = false;
let packTimeline = null;

function reducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
}

function store() {
    return window.Alpine?.store ? window.Alpine.store('rk') : null;
}

function q(selector) {
    return document.querySelector(selector);
}

function nextFrame(fn) {
    requestAnimationFrame(() => requestAnimationFrame(fn));
}

/* --------------------------------------------------------------------------
 * Transisi panggung: mesin lemari → meja butik malam (counter)
 * -------------------------------------------------------------------------- */
export function enterCounterStage() {
    const rk = store();
    if (!rk || rk.ui.cabinetStage !== 'machine') return;

    const machine = q('.cabinet-machine-layer');
    if (reducedMotion() || !machine) {
        rk.ui.cabinetStage = 'counter';
        window.rkAudio?.play?.('tick');
        return;
    }

    gsap.killTweensOf(machine);
    gsap.to(machine, {
        opacity: 0,
        scale: 0.97,
        duration: 0.18,
        ease: 'power1.in',
        onComplete: () => {
            gsap.set(machine, { clearProps: 'opacity,transform' });
            rk.ui.cabinetStage = 'counter';
            window.rkAudio?.play?.('tick');

            nextFrame(() => {
                const scene = q('.boutique-counter-scene');
                if (!scene) return;
                gsap.fromTo(
                    scene,
                    { opacity: 0, scale: 0.98 },
                    { opacity: 1, scale: 1, duration: 0.55, ease: 'power2.out', clearProps: 'opacity,transform' },
                );
            });
        },
    });
}

function animateMachineIn() {
    const machine = q('.cabinet-machine-layer');
    if (!machine || reducedMotion()) return;
    nextFrame(() => {
        gsap.fromTo(
            machine,
            { opacity: 0, scale: 0.985 },
            { opacity: 1, scale: 1, duration: 0.32, ease: 'power2.out', clearProps: 'opacity,transform' },
        );
    });
}

/* --------------------------------------------------------------------------
 * Kemas pesanan: tutup tutup kotak hadiah → panggung "packed"
 * -------------------------------------------------------------------------- */
export function packGiftBoxScene() {
    const rk = store();
    if (!rk) return;
    if (rk.ui.cabinetStage !== 'counter' || !rk.cabinetIsComplete) return;

    const lid = q('#cabinet-gift-lid');
    const box = q('.cabinet-gift-box');
    const card = q('.boutique-card');

    const goPacked = () => {
        rk.ui.cabinetLidClosed = true;
        if (!card || reducedMotion()) {
            rk.ui.cabinetStage = 'packed';
            return;
        }
        gsap.to(card, {
            opacity: 0,
            y: 8,
            duration: 0.14,
            ease: 'power1.in',
            onComplete: () => {
                rk.ui.cabinetStage = 'packed';
                nextFrame(() => {
                    gsap.fromTo(
                        card,
                        { opacity: 0, y: 10 },
                        { opacity: 1, y: 0, duration: 0.3, ease: 'power2.out', clearProps: 'opacity,transform' },
                    );
                });
            },
        });
    };

    if (!lid) {
        goPacked();
        return;
    }

    if (packTimeline) {
        packTimeline.kill();
        packTimeline = null;
    }

    if (reducedMotion()) {
        gsap.set(lid, { autoAlpha: 1, y: 0, scale: 1 });
        window.rkAudio?.play?.('lid_close');
        goPacked();
        return;
    }

    gsap.set(lid, { autoAlpha: 0, y: -90, scale: 1.05, transformOrigin: '50% 50%' });

    packTimeline = gsap.timeline({
        onComplete: () => {
            packTimeline = null;
        },
    });

    // 0–450ms: tutup emas turun menutup kotak hadiah.
    packTimeline.to(lid, { autoAlpha: 1, y: 0, scale: 1, duration: 0.45, ease: 'power3.out' }, 0);

    // Saat mendarat: bunyi tutup + kotak bergetar halus.
    packTimeline.call(
        () => {
            window.rkAudio?.play?.('lid_close');
        },
        null,
        0.45,
    );
    if (box) {
        packTimeline.fromTo(box, { y: 3 }, { y: 0, duration: 0.16, ease: 'power2.out', clearProps: 'transform' }, 0.45);
    }

    // Lalu kartu kanan berganti ke panggung "packed".
    packTimeline.call(goPacked, null, 0.5);
}

/* --------------------------------------------------------------------------
 * Kembali ke mesin (isi box dipertahankan) & rancang box baru
 * -------------------------------------------------------------------------- */
export function backToMachineScene() {
    const rk = store();
    if (!rk || rk.ui.cabinetStage !== 'counter') return;

    const lid = q('#cabinet-gift-lid');
    if (lid) {
        gsap.killTweensOf(lid);
        gsap.set(lid, { autoAlpha: 0, y: -60, scale: 1 });
    }
    rk.ui.cabinetLidClosed = false;
    rk.ui.cabinetStage = 'machine';
    window.rkAudio?.play?.('tick');
    animateMachineIn();
}

export function buildAnotherBoxScene() {
    const rk = store();
    if (!rk) return;

    const lid = q('#cabinet-gift-lid');
    if (lid) {
        gsap.killTweensOf(lid);
        gsap.set(lid, { autoAlpha: 0, y: -60, scale: 1 });
    }

    rk.cabinetClearBox();
    rk.ui.cabinetStage = 'machine';
    rk.ui.cabinetLidClosed = false;
    rk.ui.cabinetCheckoutOpen = false;
    window.rkAudio?.play?.('tick');
    animateMachineIn();
}

/* --------------------------------------------------------------------------
 * Modal checkout cabinet
 * -------------------------------------------------------------------------- */
export function openCabinetCheckout() {
    const rk = store();
    if (!rk) return;
    rk.resetOrderError?.();
    rk.ui.cabinetCheckoutOpen = true;

    if (reducedMotion()) return;
    nextFrame(() => {
        const card = q('.cabinet-checkout-layer .checkout-card');
        if (!card) return;
        gsap.fromTo(
            card,
            { scale: 0.92, opacity: 0 },
            { scale: 1, opacity: 1, duration: 0.26, ease: 'back.out(1.6)', clearProps: 'transform,opacity' },
        );
    });
}

export function closeCabinetCheckout() {
    const rk = store();
    if (!rk) return;
    rk.ui.cabinetCheckoutOpen = false;
    rk.resetOrderError?.();
}

export function registerCabinetCounter(Alpine) {
    Alpine.data('cabinetCounter', () => ({
        get rk() {
            return this.$store.rk;
        },
        packGiftBox() {
            packGiftBoxScene();
        },
        backToMachine() {
            backToMachineScene();
        },
        buildAnotherBox() {
            buildAnotherBoxScene();
        },
        openCheckout() {
            openCabinetCheckout();
        },
        closeCheckout() {
            closeCabinetCheckout();
        },
    }));
}

export function initCounterScene() {
    if (bound) return;
    bound = true;

    window.addEventListener('rk:cabinet-enter-counter', () => {
        enterCounterStage();
    });
}
