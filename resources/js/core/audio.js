/**
 * RUMAH KAIN PALEMBANG — MESIN AUDIO INTERAKTIF (WEB AUDIO API SYNTHESIZER)
 * 7 sound cue prosedural tanpa file MP3/WAV eksternal.
 */

const STORAGE_KEY = 'rk_audio_muted';
const MASTER_GAIN = 0.75;

let ctx = null;
let master = null;
let noiseBuffer = null;
let muted = readMuted();
let unlocked = false;
const lastPlayed = {};

function readMuted() {
    try {
        return window.localStorage.getItem(STORAGE_KEY) === '1';
    } catch {
        return false;
    }
}

function writeMuted(value) {
    try {
        window.localStorage.setItem(STORAGE_KEY, value ? '1' : '0');
    } catch {
        /* abaikan penyimpanan yang diblokir */
    }
}

function getAudioContext() {
    if (ctx) {
        return ctx;
    }

    const AC = window.AudioContext || window.webkitAudioContext;

    if (!AC) {
        return null;
    }

    try {
        ctx = new AC();
        master = ctx.createGain();
        master.gain.value = muted ? 0 : MASTER_GAIN;
        master.connect(ctx.destination);
    } catch {
        ctx = null;
        master = null;
    }

    return ctx;
}

function getNoiseBuffer() {
    const context = getAudioContext();

    if (!context) {
        return null;
    }

    if (noiseBuffer) {
        return noiseBuffer;
    }

    const length = Math.floor(context.sampleRate * 0.6);
    noiseBuffer = context.createBuffer(1, length, context.sampleRate);
    const data = noiseBuffer.getChannelData(0);

    for (let i = 0; i < length; i++) {
        data[i] = Math.random() * 2 - 1;
    }

    return noiseBuffer;
}

function unlock() {
    const context = getAudioContext();

    if (!context) {
        return;
    }

    if (context.state === 'suspended') {
        context.resume().catch(() => {});
    }

    unlocked = true;
}

function rampGain(gainNode, t, attack, peak, duration) {
    const g = gainNode.gain;
    g.cancelScheduledValues(t);
    g.setValueAtTime(0.0001, t);
    g.exponentialRampToValueAtTime(Math.max(0.0002, peak), t + attack);
    g.exponentialRampToValueAtTime(0.0001, t + Math.max(attack + 0.01, duration));
}

function tone({
    type = 'sine',
    f0 = 440,
    f1 = f0,
    dur = 0.12,
    vol = 0.1,
    at = 0,
    attack = 0.006,
    detune = 0,
    filterType = null,
    filterFreq = 1200,
    filterQ = 0.8,
}) {
    const context = getAudioContext();

    if (!context || !master) {
        return;
    }

    const t = context.currentTime + at;
    const osc = context.createOscillator();
    const gain = context.createGain();

    osc.type = type;
    osc.frequency.setValueAtTime(f0, t);

    if (f1 !== f0) {
        osc.frequency.exponentialRampToValueAtTime(Math.max(20, f1), t + dur);
    }

    if (detune) {
        osc.detune.setValueAtTime(detune, t);
    }

    rampGain(gain, t, attack, vol, dur);

    if (filterType) {
        const filter = context.createBiquadFilter();
        filter.type = filterType;
        filter.frequency.setValueAtTime(filterFreq, t);
        filter.Q.setValueAtTime(filterQ, t);
        osc.connect(filter);
        filter.connect(gain);
    } else {
        osc.connect(gain);
    }

    gain.connect(master);
    osc.start(t);
    osc.stop(t + dur + 0.05);
}

function noise({
    dur = 0.12,
    vol = 0.08,
    at = 0,
    filterType = 'bandpass',
    filterFreq = 900,
    filterFreqEnd = null,
    filterQ = 1.2,
    attack = 0.008,
}) {
    const context = getAudioContext();

    if (!context || !master) {
        return;
    }

    const buffer = getNoiseBuffer();

    if (!buffer) {
        return;
    }

    const t = context.currentTime + at;
    const src = context.createBufferSource();
    src.buffer = buffer;
    src.loop = true;

    const filter = context.createBiquadFilter();
    filter.type = filterType;
    filter.frequency.setValueAtTime(filterFreq, t);
    filter.Q.setValueAtTime(filterQ, t);

    if (filterFreqEnd) {
        filter.frequency.exponentialRampToValueAtTime(Math.max(40, filterFreqEnd), t + dur);
    }

    const gain = context.createGain();
    rampGain(gain, t, attack, vol, dur);

    src.connect(filter);
    filter.connect(gain);
    gain.connect(master);
    src.start(t);
    src.stop(t + dur + 0.05);
}

const CUES = {
    tick: {
        cooldown: 45,
        play() {
            tone({ type: 'triangle', f0: 720, f1: 340, dur: 0.038, vol: 0.08, attack: 0.003 });
        },
    },
    fabric_place: {
        cooldown: 90,
        play() {
            noise({ dur: 0.11, vol: 0.1, filterType: 'bandpass', filterFreq: 900, filterQ: 1.2, attack: 0.005 });
            tone({ type: 'sine', f0: 140, f1: 80, dur: 0.11, vol: 0.11, attack: 0.006 });
        },
    },
    lever_pull: {
        cooldown: 150,
        play() {
            tone({ type: 'square', f0: 520, f1: 480, dur: 0.032, vol: 0.045, at: 0, attack: 0.002, filterType: 'lowpass', filterFreq: 1800 });
            tone({ type: 'square', f0: 380, f1: 350, dur: 0.034, vol: 0.045, at: 0.045, attack: 0.002, filterType: 'lowpass', filterFreq: 1600 });
            tone({ type: 'triangle', f0: 190, f1: 440, dur: 0.12, vol: 0.075, at: 0.055, attack: 0.012 });
        },
    },
    roll_drop: {
        cooldown: 120,
        play() {
            tone({ type: 'sine', f0: 160, f1: 68, dur: 0.14, vol: 0.14, attack: 0.006 });
            tone({ type: 'triangle', f0: 185, f1: 110, dur: 0.1, vol: 0.085, at: 0.11, attack: 0.005 });
        },
    },
    lid_close: {
        cooldown: 200,
        play() {
            tone({ type: 'sine', f0: 125, f1: 48, dur: 0.24, vol: 0.16, attack: 0.008 });
            noise({ dur: 0.16, vol: 0.05, filterType: 'bandpass', filterFreq: 1700, filterFreqEnd: 500, filterQ: 0.9, attack: 0.012 });
        },
    },
    stamp: {
        cooldown: 150,
        play() {
            tone({ type: 'sine', f0: 1320, dur: 0.06, vol: 0.085, at: 0, attack: 0.004 });
            tone({ type: 'sine', f0: 1760, dur: 0.12, vol: 0.08, at: 0.045, attack: 0.004 });
            tone({ type: 'triangle', f0: 1320, dur: 0.05, vol: 0.035, at: 0, attack: 0.003 });
        },
    },
    checkout_chime: {
        cooldown: 300,
        play() {
            const notes = [392.0, 493.88, 587.33];
            notes.forEach((freq, index) => {
                const at = index * 0.12;
                tone({ type: 'triangle', f0: freq, dur: 0.34, vol: 0.09, at, attack: 0.008 });
                tone({ type: 'sine', f0: freq * 2, dur: 0.24, vol: 0.035, at, attack: 0.008 });
            });
        },
    },
};

export const AUDIO_CUES = Object.keys(CUES);

function play(cue) {
    if (muted || !cue || !CUES[cue]) {
        return;
    }

    const context = getAudioContext();

    if (!context || !master) {
        return;
    }

    if (context.state === 'suspended') {
        context.resume().catch(() => {});
    }

    const now = typeof performance !== 'undefined' ? performance.now() : Date.now();
    const cooldown = CUES[cue].cooldown || 0;

    if (lastPlayed[cue] && now - lastPlayed[cue] < cooldown) {
        return;
    }

    lastPlayed[cue] = now;

    try {
        CUES[cue].play();
    } catch {
        /* audio tidak boleh mengganggu alur UI */
    }
}

function setMuted(value) {
    muted = Boolean(value);
    writeMuted(muted);

    if (master && ctx) {
        try {
            master.gain.cancelScheduledValues(ctx.currentTime);
            master.gain.setTargetAtTime(muted ? 0 : MASTER_GAIN, ctx.currentTime, 0.012);
        } catch {
            master.gain.value = muted ? 0 : MASTER_GAIN;
        }
    }

    window.dispatchEvent(new CustomEvent('rk:audio-muted-changed', { detail: { muted } }));
}

function toggleMute() {
    setMuted(!muted);

    return muted;
}

function isMuted() {
    return muted;
}

export function initRkAudio() {
    if (typeof window === 'undefined') {
        return;
    }

    window.rkAudio = {
        play,
        toggleMute,
        setMuted,
        isMuted,
        unlock,
    };

    window.addEventListener('pointerdown', unlock, { passive: true });
    window.addEventListener('keydown', unlock, { passive: true });
    window.addEventListener('touchstart', unlock, { passive: true });

    // Jaga sinkronisasi antar tab
    window.addEventListener('storage', (event) => {
        if (event.key === STORAGE_KEY) {
            muted = event.newValue === '1';

            if (master && ctx) {
                master.gain.value = muted ? 0 : MASTER_GAIN;
            }

            window.dispatchEvent(new CustomEvent('rk:audio-muted-changed', { detail: { muted } }));
        }
    });

    if (unlocked) {
        unlock();
    }
}
