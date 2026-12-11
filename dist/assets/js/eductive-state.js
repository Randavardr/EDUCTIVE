/**
 * EDUCTIVE Session State Manager (sessionStorage)
 * Stores chibi appearance (including gender & hairstyle), room position,
 * stars, badges, and light/dark theme ONLY for the active browser session.
 */
(function (global) {
    'use strict';

    const SESSION_KEY = 'eductive_session_state_v2';
    const THEME_KEY = 'eductive_session_theme';
    const LEGACY_LOCAL_KEY = 'eductive_guest_state_v1';

    const DEFAULT_STATE = {
        avatar: {
            gender: 'boy',
            hat_code: 'hat_none',
            hair_style: 'hair_short',
            hair_color: '#3B2F2F',
            shirt_code: 'shirt_eductive',
            pants_code: 'pants_sunny',
            shoes_code: 'shoes_red',
            skin_tone: '#FFD4B2',
        },
        genderChosen: false,
        avatarCustomized: false,
        stars: 0,
        completedGames: [],
        badges: [],
        roomPos: { x: 50, y: 60 },
    };

    const BADGE_CATALOG = {
        first_play: {
            id: 'first_play',
            icon: '🌟',
            name: 'Sahabat EDUCTIVE',
            desc: 'Mencoba permainan pertama di sesi ini',
        },
        coloring: {
            id: 'coloring',
            icon: '🖍️',
            name: 'Seniman Cilik',
            desc: 'Menyimpan karya di Pojok Mewarnai',
        },
        puzzle: {
            id: 'puzzle',
            icon: '🧩',
            name: 'Penyusun Hebat',
            desc: 'Menyusun gambar puzzle hingga utuh',
        },
        quiz: {
            id: 'quiz',
            icon: '🎓',
            name: 'Anak Cerdas Pontianak',
            desc: 'Menjawab benar minimal 3 dari 5 soal kuis',
        },
        waste: {
            id: 'waste',
            icon: '♻️',
            name: 'Pahlawan Kebersihan',
            desc: 'Memilah semua sampah dengan tepat',
        },
        explorer_all: {
            id: 'explorer_all',
            icon: '🏆',
            name: 'Penjelajah Semua Zona',
            desc: 'Meraih lencana di keempat permainan',
        },
    };

    let memoryFallback = null;

    // Remove legacy permanent localStorage state so characters never persist permanently.
    try {
        if (global.localStorage && global.localStorage.getItem(LEGACY_LOCAL_KEY)) {
            global.localStorage.removeItem(LEGACY_LOCAL_KEY);
        }
    } catch (err) {
        // Ignore storage restrictions
    }

    function cloneDefault() {
        return JSON.parse(JSON.stringify(DEFAULT_STATE));
    }

    function readRaw() {
        try {
            const raw = global.sessionStorage.getItem(SESSION_KEY);
            if (!raw) return cloneDefault();
            const parsed = JSON.parse(raw);
            return Object.assign(cloneDefault(), parsed, {
                avatar: Object.assign({}, DEFAULT_STATE.avatar, parsed.avatar || {}),
                roomPos: Object.assign({}, DEFAULT_STATE.roomPos, parsed.roomPos || {}),
                completedGames: Array.isArray(parsed.completedGames) ? parsed.completedGames : [],
                badges: Array.isArray(parsed.badges) ? parsed.badges : [],
            });
        } catch (err) {
            return memoryFallback ? JSON.parse(JSON.stringify(memoryFallback)) : cloneDefault();
        }
    }

    function writeRaw(state) {
        memoryFallback = state;
        try {
            global.sessionStorage.setItem(SESSION_KEY, JSON.stringify(state));
        } catch (err) {
            // Restricted storage fallback: keep in-memory state silently.
        }
    }

    function get() {
        return readRaw();
    }

    function getDefaultAvatar() {
        return Object.assign({}, DEFAULT_STATE.avatar);
    }

    function getAvatar() {
        return readRaw().avatar;
    }

    function saveAvatar(avatarConfig, markGenderChosen) {
        const state = readRaw();
        state.avatar = Object.assign({}, DEFAULT_STATE.avatar, avatarConfig || {});
        state.avatarCustomized = true;
        if (markGenderChosen) {
            state.genderChosen = true;
        }
        writeRaw(state);
        return state;
    }

    function markGenderChosen(gender) {
        const state = readRaw();
        state.genderChosen = true;
        if (gender) state.avatar.gender = gender;
        writeRaw(state);
        return state;
    }

    function resetAvatar() {
        const state = readRaw();
        state.avatar = getDefaultAvatar();
        state.avatarCustomized = false;
        state.genderChosen = false;
        writeRaw(state);
        return state;
    }

    function resetSession() {
        const fresh = cloneDefault();
        writeRaw(fresh);
        return fresh;
    }

    function saveRoomPos(x, y) {
        const state = readRaw();
        state.roomPos = {
            x: Math.max(8, Math.min(92, Number(x) || 50)),
            y: Math.max(26, Math.min(88, Number(y) || 60)),
        };
        writeRaw(state);
    }

    function recordGameResult(gameKey, earnedStars, passed) {
        const isPassed = passed !== false;
        const state = readRaw();
        const add = isPassed ? Math.max(0, parseInt(earnedStars, 10) || 0) : 0;
        state.stars = (parseInt(state.stars, 10) || 0) + add;

        const newBadges = [];
        if (isPassed) {
            if (gameKey && !state.completedGames.includes(gameKey)) {
                state.completedGames.push(gameKey);
            }

            const unlock = (badgeId) => {
                if (BADGE_CATALOG[badgeId] && !state.badges.includes(badgeId)) {
                    state.badges.push(badgeId);
                    newBadges.push(BADGE_CATALOG[badgeId]);
                }
            };

            unlock('first_play');
            if (BADGE_CATALOG[gameKey]) unlock(gameKey);
            if (['coloring', 'puzzle', 'quiz', 'waste'].every((k) => state.completedGames.includes(k))) {
                unlock('explorer_all');
            }
        }

        writeRaw(state);
        return {
            stars: state.stars,
            completedGames: state.completedGames,
            badges: state.badges,
            newBadges,
        };
    }

    function getBadgeCatalog() {
        return BADGE_CATALOG;
    }

    function getTheme() {
        try {
            const saved = global.sessionStorage.getItem(THEME_KEY);
            if (saved === 'dark' || saved === 'light') return saved;
        } catch (err) {
            // Ignore storage errors
        }
        return 'light';
    }

    function setTheme(theme) {
        const val = theme === 'dark' ? 'dark' : 'light';
        try {
            global.sessionStorage.setItem(THEME_KEY, val);
        } catch (err) {
            // Ignore storage errors
        }
        return val;
    }

    global.EductiveState = {
        get,
        getAvatar,
        getDefaultAvatar,
        saveAvatar,
        markGenderChosen,
        resetAvatar,
        resetSession,
        saveRoomPos,
        recordGameResult,
        getBadgeCatalog,
        getTheme,
        setTheme,
    };
})(window);
