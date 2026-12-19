import { gsap } from 'gsap';

let activeTimeline = null;
let bound = false;

function reducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
}

function store() {
    return window.Alpine?.store ? window.Alpine.store('rk') : null;
}

function els() {
    return {
        lid: document.querySelector('.hardbox-lid'),
        stage: document.getElementById('atelier-tray-stage'),
        trayBody: document.querySelector('#atelier-tray-stage .heritage-tray-body'),
        pen: document.querySelector('#atelier-scanner-layer .scanner-pen'),
        beam: document.querySelector('#atelier-scanner-layer .scan-beam-line'),
        barcode: document.getElementById('atelier-barcode-target'),
    };
}

function killPrevious() {
    if (activeTimeline) {
        activeTimeline.kill();
        activeTimeline = null;
    }
}

function openCheckoutCard() {
    const rk = store();
    if (!rk) return;
    rk.ui.checkoutOpen = true;
    if (reducedMotion()) return;

    requestAnimationFrame(() => {
        const card = document.querySelector('.checkout-modal-layer .checkout-card');
        if (!card) return;
        gsap.fromTo(
            card,
            { scale: 0.92, opacity: 0 },
            { scale: 1, opacity: 1, duration: 0.26, ease: 'back.out(1.6)', clearProps: 'transform,opacity' },
        );
    });
}

export function runClosingSequence() {
    const { lid, trayBody, pen, beam, barcode } = els();
    const rk = store();
    if (!rk || !lid) return;

    killPrevious();

    // Mode gerak dikurangi: hanya fade lembut.
    if (reducedMotion()) {
        gsap.set(lid, { y: 0, scale: 1, autoAlpha: 0 });
        gsap.to(lid, {
            autoAlpha: 1,
            duration: 0.2,
            ease: 'power1.out',
            onComplete: () => {
                window.rkAudio?.play?.('lid_close');
                rk.ui.lidClosed = true;
                openCheckoutCard();
            },
        });
        return;
    }

    gsap.set(lid, { autoAlpha: 0, y: -85, scale: 1.06, transformOrigin: '50% 50%' });
    gsap.set([pen, beam], { opacity: 0 });

    const tl = gsap.timeline({
        defaults: { overwrite: 'auto' },
        onComplete: () => {
            activeTimeline = null;
        },
    });

    // 0–420ms: tutup hardbox turun menutup baki.
    tl.to(lid, { autoAlpha: 1, y: 0, scale: 1, duration: 0.42, ease: 'power3.out' }, 0);

    // 420ms: bunyi tutup + baki bergetar halus.
    tl.call(
        () => {
            window.rkAudio?.play?.('lid_close');
            rk.ui.lidClosed = true;
        },
        null,
        0.42,
    );
    if (trayBody) {
        tl.fromTo(trayBody, { y: 3 }, { y: 0, duration: 0.16, ease: 'power2.out', clearProps: 'transform' }, 0.42);
    }

    // 420–860ms: pena pemindai kode batang.
    if (pen && beam && barcode) {
        const rect = barcode.getBoundingClientRect();
        const penW = 150;
        const penH = 88;
        const beamY = rect.top + rect.height / 2 - 1.5;
        const startX = Math.min(window.innerWidth - penW - 8, rect.right + 90);
        const startY = Math.max(8, rect.top - 78);
        const endX = Math.max(8, rect.left - penW * 0.72);
        const endY = Math.max(8, rect.top - 34);

        gsap.set(beam, {
            x: rect.left,
            y: beamY,
            width: Math.max(20, rect.width),
            scaleX: 0,
            opacity: 0,
            transformOrigin: 'left center',
        });
        gsap.set(pen, {
            x: startX,
            y: startY,
            rotation: -14,
            opacity: 0,
            transformOrigin: '30% 80%',
        });

        tl.to(pen, { x: endX, y: endY, opacity: 1, rotation: -6, duration: 0.14, ease: 'power3.out' }, 0.42)
            .to(beam, { scaleX: 1, opacity: 1, duration: 0.14, ease: 'power2.out' }, 0.56)
            .to(pen, { x: endX + 26, y: endY - 4, duration: 0.16, ease: 'sine.inOut' }, 0.56)
            .to(beam, { opacity: 0, duration: 0.08, ease: 'power1.in' }, 0.76)
            .to(beam, { scaleX: 0, opacity: 0, duration: 0.06, ease: 'power1.in' }, 0.78)
            .to(pen, { x: startX + 130, y: endY - 70, opacity: 0, rotation: 10, duration: 0.14, ease: 'power2.in' }, 0.74);
    }

    // 860ms: bunyi stempel → buka kartu checkout.
    tl.call(
        () => {
            window.rkAudio?.play?.('stamp');
        },
        null,
        0.86,
    );
    tl.call(
        () => {
            openCheckoutCard();
        },
        null,
        0.86,
    );

    // Penahan agar durasi total pas 1120ms.
    tl.to({}, { duration: 0.26 }, 0.86);

    activeTimeline = tl;
}

export function reopenAtelierBox() {
    killPrevious();
    const { lid, pen, beam } = els();
    const rk = store();

    if (rk) {
        rk.ui.checkoutOpen = false;
        rk.ui.lidClosed = false;
        rk.resetOrderError?.();
    }

    if (pen) gsap.set(pen, { opacity: 0 });
    if (beam) gsap.set(beam, { opacity: 0, scaleX: 0 });
    if (!lid) return;

    if (reducedMotion()) {
        gsap.set(lid, { autoAlpha: 0 });
        return;
    }

    gsap.to(lid, {
        autoAlpha: 0,
        y: -60,
        duration: 0.28,
        ease: 'power2.out',
        overwrite: 'auto',
        onComplete: () => {
            gsap.set(lid, { y: -60 });
        },
    });
}

export function initClosingSequence() {
    if (bound) return;
    bound = true;

    window.addEventListener('rk:atelier-trigger-checkout', () => {
        runClosingSequence();
    });

    window.rkReopenBox = reopenAtelierBox;
}
