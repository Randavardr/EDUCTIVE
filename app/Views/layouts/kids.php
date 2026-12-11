<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="theme-color" id="metaThemeColor" content="#E8EFF6">
    <title><?= esc($pageTitle ?? 'EDUCTIVE — Media Edukasi Anak') ?></title>
    <script>
        (function () {
            try {
                var savedTheme = sessionStorage.getItem('eductive_session_theme');
                if (savedTheme === 'dark' || savedTheme === 'light') {
                    document.documentElement.setAttribute('data-theme', savedTheme);
                    var meta = document.getElementById('metaThemeColor');
                    if (meta) meta.setAttribute('content', savedTheme === 'dark' ? '#0F172A' : '#E8EFF6');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/eductive.css') ?>">
</head>
<body class="kids-body">

<header class="kids-topbar">
    <div class="kids-topbar-inner">
        <a href="<?= site_url('/') ?>" class="brand-pill">
            <span class="brand-badge" aria-hidden="true">★</span>
            <span>
                EDUCTIVE
                <small class="brand-sub">Edukasi &amp; Permainan Anak</small>
            </span>
        </a>

        <nav class="topbar-status" aria-label="Navigasi Utama">
            <a href="<?= site_url('karakter') ?>" class="stat-chip chip-avatar" title="Atur Karakter Chibi">
                <canvas id="topbarChibiCanvas" width="48" height="56" class="pixelated topbar-chibi-canvas"></canvas>
                <span>Karakter</span>
            </a>

            <span class="stat-chip" id="topbarPoints" aria-live="polite">
                <span aria-hidden="true">⭐</span>
                <span id="topbarPointsValue">0</span>
                <span class="chip-unit">Bintang</span>
            </span>

            <button type="button" id="themeToggleBtn" class="btn-kid btn-white btn-sm" aria-label="Ganti Tema Terang atau Gelap">
                🌙 Gelap
            </button>

            <button type="button" id="audioToggleBtn" class="btn-kid btn-white btn-sm" aria-label="Atur Suara">
                🔊 Suara
            </button>

            <?php if (! empty($showBackRoom)): ?>
                <a href="<?= site_url('room') ?>" class="btn-kid btn-sun btn-sm">🎮 Room</a>
            <?php endif; ?>

            <?php if (! empty($showBackHome)): ?>
                <a href="<?= site_url('/') ?>" class="btn-kid btn-white btn-sm">🏠 Beranda</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="kids-container">
    <?= $this->renderSection('content') ?>
</main>

<footer class="kids-footer">
    <div class="kids-footer-inner">
        <span><strong>EDUCTIVE</strong> • Media Edukasi Anak • Berjalan lokal selama sesi tanpa database</span>
        <div class="kids-footer-links">
            <a href="<?= site_url('/') ?>">Beranda</a>
            <a href="<?= site_url('karakter') ?>">Karakter</a>
            <a href="<?= site_url('room') ?>">Room Permainan</a>
        </div>
    </div>
</footer>

<!-- Post-Game Result Modal (non-judgmental, no "Selesai" wording) -->
<div class="celebrate-overlay" id="celebrateOverlay" role="dialog" aria-modal="true" aria-labelledby="celebrateTitle">
    <div class="celebrate-box">
        <canvas id="celebrateChibi" width="96" height="112" class="pixelated modal-chibi-canvas"></canvas>
        <h2 id="celebrateTitle" class="modal-title-primary">Hebat Sekali!</h2>
        <p id="celebrateText" class="modal-body-text"></p>
        <div id="celebrateStats" class="modal-badges-wrap"></div>
        <div id="celebrateBadges" class="modal-badges-wrap"></div>
        <div class="modal-actions-row">
            <button type="button" class="btn-kid btn-mint" id="celebrateReplayBtn">✨ Main Lagi</button>
            <a href="<?= site_url('room') ?>" class="btn-kid btn-sun">🎮 Kembali ke Room</a>
        </div>
    </div>
</div>

<!-- Friendly Guidance / Try-Again Modal -->
<div class="celebrate-overlay" id="noticeOverlay" role="dialog" aria-modal="true" aria-labelledby="noticeTitle">
    <div class="celebrate-box notice-box">
        <div id="noticeEmoji" class="notice-emoji" aria-hidden="true">💡</div>
        <h2 id="noticeTitle" class="modal-title-warm">Yuk Coba Lagi!</h2>
        <p id="noticeText" class="modal-body-text"></p>
        <div id="noticeHint" class="notice-hint-box" style="display:none;"></div>
        <div class="modal-actions-row">
            <button type="button" class="btn-kid btn-sun" id="noticePrimaryBtn">👍 Oke, Coba Lagi</button>
            <a href="<?= site_url('room') ?>" class="btn-kid btn-white" id="noticeRoomLink" style="display:none;">🎮 Kembali ke Room</a>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/eductive-state.js') ?>"></script>
<script src="<?= base_url('assets/js/eductive-audio.js') ?>"></script>
<script src="<?= base_url('assets/js/chibi-pixel.js') ?>"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const state = EductiveState.get();
    const ptEl = document.getElementById('topbarPointsValue');
    if (ptEl) ptEl.textContent = String(state.stars || 0);

    // Light / Dark Theme Toggle
    const themeBtn = document.getElementById('themeToggleBtn');
    const metaTheme = document.getElementById('metaThemeColor');
    const applyTheme = (mode) => {
        const theme = EductiveState.setTheme(mode);
        document.documentElement.setAttribute('data-theme', theme);
        if (metaTheme) metaTheme.setAttribute('content', theme === 'dark' ? '#0F172A' : '#E8EFF6');
        if (themeBtn) {
            themeBtn.textContent = theme === 'dark' ? '☀️ Terang' : '🌙 Gelap';
            themeBtn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
        }
    };
    applyTheme(EductiveState.getTheme());
    if (themeBtn) {
        themeBtn.addEventListener('click', () => {
            const next = EductiveState.getTheme() === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            EductiveAudio.sfx.pop();
        });
    }

    const toggleBtn = document.getElementById('audioToggleBtn');
    if (toggleBtn) {
        const refreshAudioBtn = () => {
            const muted = EductiveAudio.isMuted();
            toggleBtn.textContent = muted ? '🔇 Senyap' : '🔊 Suara';
            toggleBtn.setAttribute('aria-pressed', muted ? 'true' : 'false');
        };
        refreshAudioBtn();
        toggleBtn.addEventListener('click', () => {
            EductiveAudio.setMuted(!EductiveAudio.isMuted());
            refreshAudioBtn();
            if (!EductiveAudio.isMuted()) EductiveAudio.sfx.pop();
        });
    }

    const topCanvas = document.getElementById('topbarChibiCanvas');
    if (topCanvas && window.EductiveChibi) {
        window.topbarChibi = EductiveChibi.mount(topCanvas, state.avatar, { state: 'idle' });
    }

    const celebrateOverlay = document.getElementById('celebrateOverlay');
    const replayBtn = document.getElementById('celebrateReplayBtn');
    if (replayBtn) {
        replayBtn.addEventListener('click', () => {
            celebrateOverlay.classList.remove('show');
        });
    }

    const noticeOverlay = document.getElementById('noticeOverlay');
    const noticeBtn = document.getElementById('noticePrimaryBtn');
    if (noticeBtn) {
        noticeBtn.addEventListener('click', () => {
            noticeOverlay.classList.remove('show');
        });
    }

    if (noticeOverlay) {
        noticeOverlay.addEventListener('click', (e) => {
            if (e.target === noticeOverlay) {
                noticeOverlay.classList.remove('show');
                if (typeof window._activeNoticeClose === 'function') {
                    window._activeNoticeClose();
                    window._activeNoticeClose = null;
                }
            }
        });
    }

    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && noticeOverlay && noticeOverlay.classList.contains('show')) {
            noticeOverlay.classList.remove('show');
            if (typeof window._activeNoticeClose === 'function') {
                window._activeNoticeClose();
                window._activeNoticeClose = null;
            }
        }
    });
});

window.refreshTopbarState = function () {
    const state = EductiveState.get();
    const ptEl = document.getElementById('topbarPointsValue');
    if (ptEl) ptEl.textContent = String(state.stars || 0);
    if (window.topbarChibi) {
        window.topbarChibi.setConfig(state.avatar);
    }
};

window.showEductiveCelebration = function (title, text, totalStars, newBadges, onReplay, statsList) {
    window.refreshTopbarState();
    if (typeof totalStars === 'number') {
        const ptEl = document.getElementById('topbarPointsValue');
        if (ptEl) ptEl.textContent = String(totalStars);
    }

    const overlay = document.getElementById('celebrateOverlay');
    document.getElementById('celebrateTitle').textContent = title || 'Hebat Sekali!';
    document.getElementById('celebrateText').textContent = text || '';

    const statsWrap = document.getElementById('celebrateStats');
    statsWrap.innerHTML = '';
    if (Array.isArray(statsList)) {
        statsList.forEach((txt) => {
            const pill = document.createElement('span');
            pill.className = 'stat-chip';
            pill.textContent = txt;
            statsWrap.appendChild(pill);
        });
    }

    const badgesWrap = document.getElementById('celebrateBadges');
    badgesWrap.innerHTML = '';
    if (Array.isArray(newBadges) && newBadges.length > 0) {
        newBadges.forEach((b) => {
            const pill = document.createElement('span');
            pill.className = 'stat-chip mint';
            pill.textContent = `${b.icon || '🏅'} Lencana Baru: ${b.name}`;
            badgesWrap.appendChild(pill);
        });
    }

    const cCanvas = document.getElementById('celebrateChibi');
    if (cCanvas) {
        EductiveChibi.mount(cCanvas, EductiveState.getAvatar(), { state: 'jump' });
    }

    const replayBtn = document.getElementById('celebrateReplayBtn');
    replayBtn.onclick = () => {
        overlay.classList.remove('show');
        if (typeof onReplay === 'function') onReplay();
    };

    EductiveAudio.sfx.win();
    overlay.classList.add('show');
};

window.showEductiveNotice = function (options) {
    const opts = options || {};
    const overlay = document.getElementById('noticeOverlay');
    document.getElementById('noticeEmoji').textContent = opts.emoji || '💡';
    document.getElementById('noticeTitle').textContent = opts.title || 'Yuk Coba Lagi!';
    document.getElementById('noticeText').textContent = opts.text || '';

    const hintEl = document.getElementById('noticeHint');
    if (opts.hint) {
        hintEl.textContent = opts.hint;
        hintEl.style.display = 'block';
    } else {
        hintEl.style.display = 'none';
    }

    const roomLink = document.getElementById('noticeRoomLink');
    roomLink.style.display = opts.showRoomButton ? 'inline-flex' : 'none';

    const primaryBtn = document.getElementById('noticePrimaryBtn');
    primaryBtn.textContent = opts.buttonLabel || '👍 Oke, Coba Lagi';

    window._activeNoticeClose = typeof opts.onClose === 'function' ? opts.onClose : null;
    primaryBtn.onclick = () => {
        overlay.classList.remove('show');
        if (typeof opts.onClose === 'function') {
            opts.onClose();
        }
        window._activeNoticeClose = null;
    };

    overlay.classList.add('show');
    primaryBtn.focus();
};
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
