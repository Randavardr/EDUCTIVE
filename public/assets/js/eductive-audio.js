/**
 * EDUCTIVE Audio & Narration Helper
 * Synthesizes gentle kid-friendly Web Audio SFX and Indonesian Web Speech narration.
 */
(function (global) {
    'use strict';

    const STORAGE_MUTE = 'eductive_audio_muted';
    let audioCtx = null;

    function getCtx() {
        if (!audioCtx && (global.AudioContext || global.webkitAudioContext)) {
            const Ctx = global.AudioContext || global.webkitAudioContext;
            audioCtx = new Ctx();
        }
        if (audioCtx && audioCtx.state === 'suspended') {
            audioCtx.resume().catch(() => {});
        }
        return audioCtx;
    }

    function isMuted() {
        try {
            return global.sessionStorage.getItem(STORAGE_MUTE) === '1';
        } catch (err) {
            return false;
        }
    }

    function setMuted(muted) {
        try {
            global.sessionStorage.setItem(STORAGE_MUTE, muted ? '1' : '0');
        } catch (err) {
            // Ignore restricted storage
        }
        if (muted && 'speechSynthesis' in global) {
            global.speechSynthesis.cancel();
        }
    }

    function playTone(freq, duration, type = 'sine', volume = 0.14, delay = 0) {
        if (isMuted()) return;
        const ctx = getCtx();
        if (!ctx) return;

        const now = ctx.currentTime + delay;
        const osc = ctx.createOscillator();
        const gain = ctx.createGain();
        osc.type = type;
        osc.frequency.setValueAtTime(freq, now);

        gain.gain.setValueAtTime(0.001, now);
        gain.gain.exponentialRampToValueAtTime(volume, now + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.001, now + duration);

        osc.connect(gain);
        gain.connect(ctx.destination);
        osc.start(now);
        osc.stop(now + duration + 0.02);
    }

    const sfx = {
        pop() {
            playTone(520, 0.09, 'triangle', 0.14);
        },
        paint() {
            playTone(660, 0.08, 'sine', 0.12);
            playTone(880, 0.09, 'sine', 0.1, 0.05);
        },
        correct() {
            playTone(523.25, 0.12, 'triangle', 0.16, 0);
            playTone(659.25, 0.12, 'triangle', 0.16, 0.1);
            playTone(783.99, 0.2, 'triangle', 0.18, 0.2);
        },
        wrong() {
            playTone(300, 0.15, 'sine', 0.12, 0);
            playTone(240, 0.22, 'sine', 0.12, 0.14);
        },
        win() {
            [523.25, 659.25, 783.99, 1046.5].forEach((freq, idx) => {
                playTone(freq, 0.18, 'triangle', 0.16, idx * 0.11);
            });
        }
    };

    function speak(text, onStart, onEnd) {
        if (isMuted() || !('speechSynthesis' in global) || !text) {
            if (onEnd) onEnd();
            return;
        }
        global.speechSynthesis.cancel();
        const utter = new SpeechSynthesisUtterance(text);
        utter.lang = 'id-ID';
        utter.rate = 0.95;
        utter.pitch = 1.1;

        const voices = global.speechSynthesis.getVoices();
        const idVoice = voices.find((v) => v.lang && v.lang.toLowerCase().startsWith('id'));
        if (idVoice) utter.voice = idVoice;

        utter.onstart = () => { if (onStart) onStart(); };
        utter.onend = () => { if (onEnd) onEnd(); };
        utter.onerror = () => { if (onEnd) onEnd(); };
        global.speechSynthesis.speak(utter);
    }

    function stopSpeech() {
        if ('speechSynthesis' in global) {
            global.speechSynthesis.cancel();
        }
    }

    global.EductiveAudio = {
        isMuted,
        setMuted,
        sfx,
        speak,
        stopSpeech,
    };
})(window);
