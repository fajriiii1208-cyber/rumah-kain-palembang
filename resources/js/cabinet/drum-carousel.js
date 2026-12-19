import { gsap } from 'gsap';

const SWIPE_THRESHOLD = 32;
const WHEEL_THRESHOLD = 40;

function reducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
}

function mod(n, m) {
    return ((n % m) + m) % m;
}

export function registerCabinetDrum(Alpine) {
    Alpine.data('cabinetDrum', () => ({
        swipe: { active: false, pointerId: null, x: 0, y: 0, accum: 0 },
        wheelAccum: 0,
        _lastIndex: 0,
        _rotateHandler: null,

        get rk() {
            return this.$store.rk;
        },

        get rolls() {
            return this.rk.cabinetRolls;
        },

        get activeIndex() {
            return this.rolls.activeIndex ?? 0;
        },

        init() {
            this._lastIndex = this.rk.ui.cabinetDrumIndex || 0;

            this.$watch('rk.ui.cabinetDrumIndex', (value) => {
                const total = this.rk.cabinetFabrics.length || 1;
                const prev = this._lastIndex;
                this._lastIndex = value;
                if (value === prev) return;
                const forward = mod(value - prev, total);
                const backward = mod(prev - value, total);
                const dir = forward <= backward ? 1 : -1;
                this.animateSwap(dir);
            });

            this._rotateHandler = (event) => {
                const delta = Number(event?.detail?.delta || 0);
                if (!delta) return;
                this.rk.rotateCabinetDrum(delta);
            };
            window.addEventListener('rk:cabinet-rotate', this._rotateHandler);

            this.$nextTick(() => {
                const track = this.$root?.querySelector('.cabinet-drum-track');
                if (track) gsap.set(track, { x: 0, opacity: 1 });
            });
        },

        destroy() {
            if (this._rotateHandler) {
                window.removeEventListener('rk:cabinet-rotate', this._rotateHandler);
                this._rotateHandler = null;
            }
        },

        rotate(delta) {
            const step = Math.trunc(Number(delta) || 0);
            if (!step) return;
            this.rk.rotateCabinetDrum(step);
        },

        pickRoll(offset) {
            const total = this.rk.cabinetFabrics.length;
            if (!total) return;
            const next = mod((this.rk.ui.cabinetDrumIndex || 0) + Number(offset), total);
            this.rk.setCabinetDrumIndex(next);
        },

        animateSwap(dir) {
            const track = this.$root?.querySelector('.cabinet-drum-track');
            if (!track) return;

            gsap.killTweensOf(track);

            if (reducedMotion()) {
                gsap.set(track, { x: 0, opacity: 1 });
                return;
            }

            const fromX = dir > 0 ? 28 : -28;
            gsap.fromTo(
                track,
                { x: fromX, opacity: 0.6 },
                { x: 0, opacity: 1, duration: 0.28, ease: 'power3.out', overwrite: 'auto' },
            );
        },

        onWheel(event) {
            const modeScale = event.deltaMode === 1 ? 32 : event.deltaMode === 2 ? 320 : 1;
            const delta = Math.abs(event.deltaX) > Math.abs(event.deltaY) ? event.deltaX : event.deltaY;
            this.wheelAccum += delta * modeScale;
            if (Math.abs(this.wheelAccum) >= WHEEL_THRESHOLD) {
                const dir = this.wheelAccum > 0 ? 1 : -1;
                this.wheelAccum = 0;
                this.rotate(dir);
            }
        },

        onPointerDown(event) {
            if (event.button !== undefined && event.button !== 0) return;
            if (event.target?.closest?.('button.cabinet-drum-arrow')) return;
            if (event.target?.closest?.('.cabinet-roll--next, .cabinet-roll--prev')) return;
            this.swipe.active = true;
            this.swipe.pointerId = event.pointerId;
            this.swipe.x = event.clientX;
            this.swipe.y = event.clientY;
            this.swipe.accum = 0;
        },

        onPointerMove(event) {
            if (!this.swipe.active) return;
            const dx = event.clientX - this.swipe.x;
            const dy = event.clientY - this.swipe.y;
            this.swipe.x = event.clientX;
            this.swipe.y = event.clientY;
            if (Math.abs(dx) >= Math.abs(dy)) {
                this.swipe.accum += dx;
            }
            if (Math.abs(this.swipe.accum) >= SWIPE_THRESHOLD) {
                const dir = this.swipe.accum < 0 ? 1 : -1;
                this.swipe.accum = 0;
                this.rotate(dir);
            }
        },

        onPointerUp() {
            this.swipe.active = false;
            this.swipe.pointerId = null;
            this.swipe.accum = 0;
        },
    }));
}
