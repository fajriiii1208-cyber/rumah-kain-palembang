import Alpine from 'alpinejs';
import persist from '@alpinejs/persist';

import { registerRkStore } from './core/store.js';
import { initRkAudio } from './core/audio.js';
import './core/patterns.js';
import { hydrateBarcodes } from './core/barcode.js';
import { initReceiptExport } from './core/receipt-export.js';

import { registerAtelierWheel } from './atelier/wheel.js';
import { initTailorChoreography } from './atelier/tailor-choreography.js';
import { initClosingSequence } from './atelier/closing-sequence.js';

import { registerCabinetDrum } from './cabinet/drum-carousel.js';
import { registerCabinetControls } from './cabinet/controls.js';
import { initDropPhysics } from './cabinet/drop-physics.js';
import { registerCabinetCounter, initCounterScene } from './cabinet/counter-scene.js';

window.Alpine = Alpine;

Alpine.plugin(persist);
registerRkStore(Alpine);
registerAtelierWheel(Alpine);
registerCabinetDrum(Alpine);
registerCabinetControls(Alpine);
registerCabinetCounter(Alpine);

initRkAudio();
initTailorChoreography();
initClosingSequence();
initDropPhysics();
initCounterScene();

Alpine.start();

/* --------------------------------------------------------------------------
 * Hidrasi kode batang & ekspor nota (halaman nota / nota live)
 * -------------------------------------------------------------------------- */
hydrateBarcodes(document);
initReceiptExport();

/* --------------------------------------------------------------------------
 * Pintasan papan tuts global: 1 / 2 · Ctrl+Z · Ctrl+Shift+Z · M · Esc
 * -------------------------------------------------------------------------- */
function isTypingTarget(target) {
    if (!target || !(target instanceof Element)) return false;
    const tag = target.tagName;
    if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT') return true;
    return target.isContentEditable === true;
}

function rkStore() {
    try {
        return Alpine.store('rk');
    } catch {
        return null;
    }
}

window.addEventListener('keydown', (event) => {
    const rk = rkStore();
    const key = (event.key || '').toLowerCase();
    const mod = event.ctrlKey || event.metaKey;

    // Esc menutup lapisan atas lebih dulu, bahkan saat fokus di input.
    if (key === 'escape' && rk) {
        if (rk.ui.checkoutOpen) {
            event.preventDefault();
            window.rkReopenBox?.();
            return;
        }
        if (rk.ui.cabinetCheckoutOpen) {
            event.preventDefault();
            rk.ui.cabinetCheckoutOpen = false;
            rk.resetOrderError?.();
            return;
        }
        if (rk.ui.mobileSheet) {
            event.preventDefault();
            rk.closeMobileSheet();
            return;
        }
    }

    if (isTypingTarget(event.target)) return;
    if (!rk) return;

    if (mod && key === 'z') {
        event.preventDefault();
        if (event.shiftKey) {
            rk.redo();
        } else {
            rk.undo();
        }
        return;
    }

    if (mod && key === 'y') {
        event.preventDefault();
        rk.redo();
        return;
    }

    if (mod || event.altKey) return;

    if (key === '1') {
        rk.setMode('atelier');
    } else if (key === '2') {
        rk.setMode('cabinet');
    } else if (key === 'm') {
        event.preventDefault();
        window.rkAudio?.toggleMute?.();
    }
});

window.addEventListener('rk:audio-muted-changed', () => {
    /* Ikatan reaktif ditangani komponen top-bar lewat event yang sama. */
});

/* Pastikan kode batang hidup kembali setelah navigasi DOM (mis. ganti tahap). */
document.addEventListener('rk:atelier-item-placed', () => {
    hydrateBarcodes(document);
});
