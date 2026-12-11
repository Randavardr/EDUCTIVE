/**
 * EDUCTIVE Audio & Narration Helper
 * Synthesizes gentle kid-friendly Web Audio SFX and Indonesian Web Speech narration
 * with per-button play/pause/resume and stop controls.
 */
(function (global) {
    'use strict';

    const STORAGE_MUTE = 'eductive_audio_muted';
    let audioCtx = null;

    // Active speech state shared across all narration buttons on the page
    let speechSessionId = 0;
    let speechState = 'idle'; // 'idle' | 'playing' | 'paused'
    let activeButton = null;
    let activeStopButton = null;
    let activeText = '';
    let lastCharIndex = 0;
    let baseCharOffset = 0;
    let usedCancelPause = false;
    let activeCallbacks = {};
    let pauseFallbackTimer = null;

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
        if (muted) {
            stopSpeech();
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

    function clearPauseFallbackTimer() {
        if (pauseFallbackTimer) {
            clearTimeout(pauseFallbackTimer);
            pauseFallbackTimer = null;
        }
    }

    function removeStopButton() {
        if (activeStopButton && activeStopButton.parentNode) {
            activeStopButton.parentNode.removeChild(activeStopButton);
        }
        activeStopButton = null;
    }

    function ensureStopButton(btn) {
        removeStopButton();
        if (!btn || !btn.parentNode) return;

        const stopBtn = document.createElement('button');
        stopBtn.type = 'button';
        stopBtn.className = 'btn-kid btn-white btn-speech-stop' + (btn.classList.contains('btn-sm') ? ' btn-sm' : '');
        stopBtn.textContent = '⏹️';
        stopBtn.setAttribute('aria-label', 'Hentikan suara');
        stopBtn.title = 'Hentikan suara';
        stopBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sfx.pop();
            stopSpeech();
        });

        btn.insertAdjacentElement('afterend', stopBtn);
        activeStopButton = stopBtn;
    }

    function syncActiveButtonUI() {
        if (!activeButton) return;
        const idleLabel = activeButton.dataset.idleLabel || activeButton.textContent.trim();
        activeButton.dataset.idleLabel = idleLabel;

        activeButton.classList.remove('is-speech-playing', 'is-speech-paused');
        if (speechState === 'playing') {
            activeButton.textContent = activeButton.dataset.pauseLabel || '⏸️ Jeda';
            activeButton.classList.add('is-speech-playing');
            activeButton.setAttribute('aria-pressed', 'true');
            ensureStopButton(activeButton);
        } else if (speechState === 'paused') {
            activeButton.textContent = activeButton.dataset.resumeLabel || '▶️ Lanjutkan';
            activeButton.classList.add('is-speech-paused');
            activeButton.setAttribute('aria-pressed', 'true');
            ensureStopButton(activeButton);
        } else {
            activeButton.textContent = idleLabel;
            activeButton.removeAttribute('aria-pressed');
            removeStopButton();
        }
    }

    function resetSpeechState(notifyEnd) {
        clearPauseFallbackTimer();
        const endedCallback = notifyEnd ? activeCallbacks.onEnd : null;
        const prevButton = activeButton;

        speechState = 'idle';
        activeText = '';
        lastCharIndex = 0;
        baseCharOffset = 0;
        usedCancelPause = false;
        activeCallbacks = {};

        if (prevButton) {
            syncActiveButtonUI();
            activeButton = null;
        } else {
            removeStopButton();
        }

        if (typeof endedCallback === 'function') {
            endedCallback();
        }
    }

    /**
     * Find a clean word boundary at or slightly before the last spoken character
     * so cancel-based pause/resume continues smoothly on browsers without native pause().
     */
    function findWordStart(text, index) {
        if (!text || index <= 0) return 0;
        if (index >= text.length) return text.length;
        let i = index;
        while (i > 0 && !/\s/.test(text[i - 1])) {
            i--;
        }
        return i;
    }

    function startUtterance(textFragment, offset, sessionId) {
        const utter = new SpeechSynthesisUtterance(textFragment);
        utter.lang = 'id-ID';
        utter.rate = 0.95;
        utter.pitch = 1.1;

        const voices = global.speechSynthesis.getVoices();
        const idVoice = voices.find((v) => v.lang && v.lang.toLowerCase().startsWith('id'));
        if (idVoice) utter.voice = idVoice;

        utter.onstart = () => {
            if (sessionId !== speechSessionId) return;
            speechState = 'playing';
            syncActiveButtonUI();
            if (typeof activeCallbacks.onStart === 'function') {
                activeCallbacks.onStart();
            }
        };

        utter.onboundary = (event) => {
            if (sessionId !== speechSessionId) return;
            if (typeof event.charIndex === 'number') {
                lastCharIndex = offset + event.charIndex;
            }
        };

        utter.onend = () => {
            if (sessionId !== speechSessionId) return;
            if (speechState === 'paused') return;
            resetSpeechState(true);
        };

        utter.onerror = () => {
            if (sessionId !== speechSessionId) return;
            if (speechState === 'paused') return;
            resetSpeechState(true);
        };

        global.speechSynthesis.speak(utter);
    }

    function speak(text, onStart, onEnd, buttonEl) {
        if (isMuted() || !('speechSynthesis' in global) || !text) {
            stopSpeech();
            if (typeof onEnd === 'function') onEnd();
            return false;
        }

        stopSpeech();

        speechSessionId += 1;
        const sessionId = speechSessionId;
        activeText = String(text);
        lastCharIndex = 0;
        baseCharOffset = 0;
        usedCancelPause = false;
        activeCallbacks = { onStart, onEnd };
        activeButton = buttonEl || null;

        if (activeButton && !activeButton.dataset.idleLabel) {
            activeButton.dataset.idleLabel = activeButton.textContent.trim();
        }

        speechState = 'playing';
        syncActiveButtonUI();
        startUtterance(activeText, 0, sessionId);
        return true;
    }

    function pauseSpeech() {
        if (!('speechSynthesis' in global) || speechState !== 'playing') return false;

        clearPauseFallbackTimer();
        speechState = 'paused';
        usedCancelPause = false;
        syncActiveButtonUI();

        try {
            global.speechSynthesis.pause();
        } catch (err) {
            // Handled by fallback below
        }

        const sessionAtPause = speechSessionId;
        pauseFallbackTimer = setTimeout(() => {
            if (sessionAtPause !== speechSessionId || speechState !== 'paused') return;
            // Some mobile browsers (e.g. Android Chrome) ignore speechSynthesis.pause().
            if (!global.speechSynthesis.paused && global.speechSynthesis.speaking) {
                usedCancelPause = true;
                speechSessionId += 1; // Ignore onend triggered by cancel()
                global.speechSynthesis.cancel();
            }
        }, 120);

        return true;
    }

    function resumeSpeech() {
        if (!('speechSynthesis' in global) || speechState !== 'paused') return false;
        if (isMuted()) {
            stopSpeech();
            return false;
        }

        clearPauseFallbackTimer();

        if (!usedCancelPause && global.speechSynthesis.paused) {
            speechState = 'playing';
            syncActiveButtonUI();
            global.speechSynthesis.resume();
            return true;
        }

        // Re-speak remaining text from the nearest word boundary
        const resumeAt = findWordStart(activeText, lastCharIndex);
        const remaining = activeText.slice(resumeAt).trimStart();
        if (!remaining) {
            resetSpeechState(true);
            return false;
        }

        const adjustedOffset = activeText.length - remaining.length;
        baseCharOffset = adjustedOffset;
        lastCharIndex = adjustedOffset;
        usedCancelPause = false;
        speechSessionId += 1;
        const sessionId = speechSessionId;

        global.speechSynthesis.cancel();
        speechState = 'playing';
        syncActiveButtonUI();
        startUtterance(remaining, adjustedOffset, sessionId);
        return true;
    }

    function stopSpeech() {
        speechSessionId += 1;
        clearPauseFallbackTimer();
        if ('speechSynthesis' in global) {
            global.speechSynthesis.cancel();
        }
        resetSpeechState(false);
    }

    /**
     * Play, pause, or resume narration bound to a specific trigger button.
     */
    function toggleSpeech(btn, textOrGetter, options) {
        const opts = options || {};
        if (!btn) return false;

        if (!btn.dataset.idleLabel) {
            btn.dataset.idleLabel = btn.textContent.trim();
        }

        if (activeButton === btn) {
            if (speechState === 'playing') {
                return pauseSpeech();
            }
            if (speechState === 'paused') {
                return resumeSpeech();
            }
        }

        const text = typeof textOrGetter === 'function' ? textOrGetter() : textOrGetter;
        if (!text) return false;

        return speak(text, opts.onStart, opts.onEnd, btn);
    }

    function getSpeechState() {
        return speechState;
    }

    global.addEventListener('pagehide', stopSpeech);

    global.EductiveAudio = {
        isMuted,
        setMuted,
        sfx,
        speak,
        pauseSpeech,
        resumeSpeech,
        stopSpeech,
        toggleSpeech,
        getSpeechState,
    };
})(window);
