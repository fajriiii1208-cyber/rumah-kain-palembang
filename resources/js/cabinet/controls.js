import { gsap } from 'gsap';

const KNOB_STEP_DEG = 40;

function reducedMotion() {
    return window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
}

export function registerCabinetControls(Alpine) {
    Alpine.data('cabinetControls', () => ({
        wheelAccum: 0,
        leverDrag: { active: false, startY: 0, pulled: false },
        _pulling: false,
        _pullResetTimer: null,

        get rk() {
            return this.$store.rk;
        },

        init() {
            this._lastIndex = this.rk.ui.cabinetDrumIndex || 0;

            this.$watch('rk.ui.cabinetDrumIndex', (value) => {
                this.rotateKnob(value);
            });

            this.$nextTick(() => {
                this.rotateKnob(this.rk.ui.cabinetDrumIndex || 0, false);
            });

            window.rkPullLever = () => this.pullLever();
        },

        destroy() {
            if (window.rkPullLever) {
                window.rkPullLever = null;
            }
            if (this._pullResetTimer) {
                clearTimeout(this._pullResetTimer);
            }
        },

        knobEl() {
            return this.$root?.querySelector('.cabinet-knob');
        },

        leverBall() {
            return this.$root?.querySelector('.cabinet-lever-ball');
        },

        panelEl() {
            return this.$root?.querySelector('.cabinet-control-panel');
        },

        rotateKnob(index, animate = true) {
            const knob = this.knobEl();
            if (!knob) return;
            const angle = (Number(index) || 0) * KNOB_STEP_DEG;

            if (!animate || reducedMotion()) {
                gsap.set(knob, { rotation: angle, transformOrigin: '50% 50%' });
                return;
            }

            gsap.to(knob, {
                rotation: angle,
                duration: 0.34,
                ease: 'power3.out',
                overwrite: 'auto',
                transformOrigin: '50% 50%',
            });
        },

        rotate(delta) {
            const step = Math.trunc(Number(delta) || 0);
            if (!step) return;
            this.rk.rotateCabinetDrum(step);
        },

        onKnobClick() {
            this.rotate(1);
        },

        onKnobWheel(event) {
            const modeScale = event.deltaMode === 1 ? 32 : event.deltaMode === 2 ? 320 : 1;
            this.wheelAccum += (event.deltaY || 0) * modeScale;
            if (Math.abs(this.wheelAccum) >= 40) {
                const dir = this.wheelAccum > 0 ? 1 : -1;
                this.wheelAccum = 0;
                this.rotate(dir);
            }
        },

        shakePanel() {
            const panel = this.panelEl();
            if (!panel || reducedMotion()) return;
            gsap.killTweensOf(panel);
            gsap.fromTo(
                panel,
                { x: -3 },
                {
                    keyframes: [{ x: 3 }, { x: -2 }, { x: 1.5 }, { x: 0 }],
                    duration: 0.26,
                    ease: 'power1.out',
                    clearProps: 'transform',
                },
            );
        },

        pullLever() {
            const rk = this.rk;
            if (!rk) return;

            if (rk.cabinetIsComplete || rk.ui.cabinetDropActive || this._pulling) {
                if (rk.cabinetIsComplete || rk.ui.cabinetDropActive) {
                    rk.showToast('Kotak sudah penuh 6/6 — klik Lanjut Kemas', 'error', 2600);
                    this.shakePanel();
                }
                return;
            }

            const fabric = rk.activeDrumFabric;
            if (!fabric) return;

            this._pulling = true;
            window.rkAudio?.play?.('lever_pull');

            const ball = this.leverBall();
            const dispatchDrop = () => {
                window.dispatchEvent(
                    new CustomEvent('rk:cabinet-drop-fabric', {
                        detail: {
                            fabric,
                            targetSlotIndex: rk.cabinetSelectedCount,
                        },
                    }),
                );
                this._pullResetTimer = setTimeout(() => {
                    this._pulling = false;
                }, 260);
            };

            if (!ball || reducedMotion()) {
                if (ball) gsap.set(ball, { y: 0 });
                dispatchDrop();
                return;
            }

            gsap.killTweensOf(ball);
            const tl = gsap.timeline();
            tl.to(ball, { y: 64, duration: 0.16, ease: 'power2.in' })
                .call(dispatchDrop, null, 0.16)
                .to(ball, { y: 0, duration: 0.34, ease: 'elastic.out(1, 0.55)' });
        },

        /* Drag tuas ke bawah untuk menarik. */
        onLeverPointerDown(event) {
            if (event.button !== undefined && event.button !== 0) return;
            this.leverDrag.active = true;
            this.leverDrag.startY = event.clientY;
            this.leverDrag.pulled = false;
            try {
                event.currentTarget.setPointerCapture?.(event.pointerId);
            } catch {
                /* ignore */
            }
        },

        onLeverPointerMove(event) {
            if (!this.leverDrag.active || this.leverDrag.pulled) return;
            const dy = event.clientY - this.leverDrag.startY;
            if (dy >= 26) {
                this.leverDrag.pulled = true;
                this.pullLever();
            }
        },

        onLeverPointerUp(event) {
            if (!this.leverDrag.active) return;
            const wasPulled = this.leverDrag.pulled;
            this.leverDrag.active = false;
            this.leverDrag.pulled = false;
            try {
                event.currentTarget?.releasePointerCapture?.(event.pointerId);
            } catch {
                /* ignore */
            }
            if (wasPulled) {
                // Cegah klik susulan setelah drag.
                this._suppressClick = true;
                setTimeout(() => {
                    this._suppressClick = false;
                }, 60);
            }
        },

        onLeverClick() {
            if (this._suppressClick) {
                this._suppressClick = false;
                return;
            }
            this.pullLever();
        },
    }));
}
