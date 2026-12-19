import { gsap } from 'gsap';

let bound = false;

function reducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
}

function store() {
    return window.Alpine?.store ? window.Alpine.store('rk') : null;
}

function buildRoll(fabric) {
    const roll = document.createElement('div');
    roll.className = 'flying-fabric-roll';
    roll.setAttribute('aria-hidden', 'true');

    try {
        const bg = window.rkPatterns?.fabricBackgroundStyle?.(fabric) || {};
        Object.assign(roll.style, bg);
    } catch {
        roll.style.backgroundColor = fabric?.primary_hex || '#6e1430';
    }

    if (fabric?.image_url) {
        const img = document.createElement('img');
        img.src = fabric.image_url;
        img.alt = '';
        img.loading = 'lazy';
        roll.appendChild(img);
    }

    return roll;
}

function centerOf(el, originRect) {
    const r = el.getBoundingClientRect();
    return {
        x: r.left - originRect.left + r.width / 2,
        y: r.top - originRect.top + r.height / 2,
    };
}

function handleDrop(event) {
    const rk = store();
    if (!rk) return;

    const detail = event?.detail || {};
    const targetIndex = Number.isInteger(detail.targetSlotIndex)
        ? detail.targetSlotIndex
        : rk.cabinetSelectedCount;

    if (rk.ui.cabinetDropActive || rk.cabinetIsComplete) return;
    if (targetIndex < 0 || targetIndex >= rk.cabinetSlotsLimit) return;

    const overlay = document.getElementById('cabinet-drop-overlay');
    const target = document.querySelector(`.cabinet-slot[data-cabinet-slot="${targetIndex}"]`);
    const windowEl = document.getElementById('cabinet-window-slot');
    const sourceEl =
        windowEl?.querySelector('[data-drum-active-roll]') ||
        document.querySelector('[data-drum-active-roll]') ||
        windowEl;

    const finish = () => {
        const added = rk.cabinetAddActiveFabric();
        rk.ui.cabinetDropActive = false;
        if (added && rk.cabinetIsComplete) {
            window.rkAudio?.play?.('checkout_chime');
        }
    };

    if (!overlay || !target) {
        finish();
        return;
    }

    rk.ui.cabinetDropActive = true;

    const overlayRect = overlay.getBoundingClientRect();
    const source = sourceEl
        ? centerOf(sourceEl, overlayRect)
        : { x: overlayRect.width / 2, y: overlayRect.height * 0.3 };
    const dest = centerOf(target, overlayRect);

    const roll = buildRoll(detail.fabric || rk.activeDrumFabric);
    overlay.appendChild(roll);

    const startX = source.x - 43;
    const startY = source.y - 27;
    const targetX = dest.x - 43;
    const targetY = dest.y - 27;

    if (reducedMotion()) {
        gsap.set(roll, { x: targetX, y: targetY, scale: 0.9, opacity: 0 });
        gsap.to(roll, {
            opacity: 1,
            scale: 1,
            duration: 0.18,
            ease: 'power1.out',
            onComplete: () => {
                roll.remove();
                finish();
            },
        });
        return;
    }

    const rot = targetX >= startX ? 12 : -12;

    gsap.set(roll, { x: startX, y: startY, scale: 1, rotation: 0, opacity: 1, transformOrigin: '50% 50%' });

    const tl = gsap.timeline({
        onComplete: () => {
            roll.remove();
            finish();
        },
    });

    // 0–360ms: gulungan terbang dari drum ke slot baki.
    tl.to(roll, { x: targetX, y: targetY, scale: 0.88, rotation: rot, duration: 0.36, ease: 'power2.in' }, 0);

    // 360ms: bunyi gulungan mendarat.
    tl.call(
        () => {
            window.rkAudio?.play?.('roll_drop');
        },
        null,
        0.36,
    );

    // 360–560ms: pantulan mendarat & skala memantul.
    tl.set(roll, { y: targetY - 10, scaleX: 1.08, scaleY: 0.92, rotation: 0, scale: 0.88 }, 0.36)
        .to(
            roll,
            { y: targetY, scaleX: 1, scaleY: 1, scale: 0.88, duration: 0.2, ease: 'bounce.out' },
            0.36,
        );
}

export function initDropPhysics() {
    if (bound) return;
    bound = true;

    window.addEventListener('rk:cabinet-drop-fabric', handleDrop);
}
