<?= $this->extend('layouts/kids') ?>

<?= $this->section('content') ?>
<div class="kid-card page-header-card">
    <div>
        <h1 style="margin:0;color:var(--accent-sky);font-size:clamp(1.25rem, 2.8vw, 1.7rem);">🎮 Room Permainan EDUCTIVE</h1>
        <p class="muted-copy" style="margin:3px 0 0;font-size:0.9rem;">
            Arahkan karaktermu ke salah satu pintu permainan di bawah ini!
        </p>
    </div>
    <div class="page-header-actions">
        <button type="button" id="roomGuideVoiceBtn" class="btn-kid btn-white btn-sm">🔊 Petunjuk Suara</button>
        <a href="<?= site_url('/') ?>" class="btn-kid btn-white btn-sm">📋 Daftar Kegiatan</a>
    </div>
</div>

<!-- Mobile / iOS & Desktop Play Instructions -->
<div class="mobile-guide-strip" id="roomMobileGuide" role="note">
    <span>
        📱 <strong>Cara Bermain (HP / iPhone / Tablet):</strong> Ketuk langsung lantai room untuk berjalan, tahan tombol arah ▲▼◀▶, atau ketuk langsung ikon permainan.
        &nbsp;|&nbsp; 💻 <strong>Komputer:</strong> Pakai panah keyboard / WASD + Enter.
    </span>
    <button type="button" class="btn-kid btn-white btn-sm" id="hideRoomGuideBtn">Tutup</button>
</div>

<div class="room-shell">
    <!-- Interactive Room Viewport -->
    <div class="room-stage" id="roomStage" aria-label="Area Room Permainan EDUCTIVE">
        <svg class="room-backdrop-svg" viewBox="0 0 1000 560" preserveAspectRatio="none" aria-hidden="true">
            <defs>
                <linearGradient id="wallGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#DCE8F2"/>
                    <stop offset="100%" stop-color="#F2F5F8"/>
                </linearGradient>
                <linearGradient id="floorGrad" x1="0" y1="0" x2="0" y2="1">
                    <stop offset="0%" stop-color="#EFE4C8"/>
                    <stop offset="100%" stop-color="#E5D5AE"/>
                </linearGradient>
            </defs>

            <!-- Back Wall & Floor -->
            <rect width="1000" height="235" fill="url(#wallGrad)"/>
            <rect y="235" width="1000" height="14" fill="#B89F72" opacity="0.35"/>
            <rect y="249" width="1000" height="311" fill="url(#floorGrad)"/>

            <!-- Subtle Floor Tile Lines -->
            <g stroke="#B89F72" stroke-opacity="0.22" stroke-width="2">
                <line x1="0" y1="320" x2="1000" y2="320"/>
                <line x1="0" y1="400" x2="1000" y2="400"/>
                <line x1="0" y1="480" x2="1000" y2="480"/>
                <line x1="200" y1="249" x2="120" y2="560"/>
                <line x1="400" y1="249" x2="350" y2="560"/>
                <line x1="600" y1="249" x2="650" y2="560"/>
                <line x1="800" y1="249" x2="880" y2="560"/>
            </g>

            <!-- Panoramic Center Window overlooking Pontianak Kapuas & Khatulistiwa -->
            <rect x="365" y="42" width="270" height="158" rx="22" fill="#BDD8E8" stroke="#5A8EAD" stroke-width="6"/>
            <circle cx="585" cy="84" r="20" fill="#E6C96E"/>
            <path d="M369 156 Q440 142 500 156 T631 156 L631 196 L369 196 Z" fill="#6AA1BF"/>
            <rect x="488" y="108" width="6" height="48" fill="#2A6382"/>
            <rect x="506" y="108" width="6" height="48" fill="#2A6382"/>
            <circle cx="500" cy="98" r="14" fill="#DFAD3F" stroke="#2A6382" stroke-width="3"/>
            <line x1="478" y1="98" x2="522" y2="98" stroke="#C95D63" stroke-width="3"/>
            <line x1="500" y1="42" x2="500" y2="200" stroke="#EEF3F7" stroke-width="5"/>

            <!-- Left & Right Bookshelves -->
            <rect x="35" y="75" width="95" height="145" rx="10" fill="#D9B28C" stroke="#8C623D" stroke-width="3"/>
            <rect x="45" y="92" width="75" height="14" rx="4" fill="#6E4A2C" opacity="0.25"/>
            <rect x="50" y="78" width="14" height="24" rx="2" fill="#C95D63"/>
            <rect x="67" y="81" width="14" height="21" rx="2" fill="#4B79A1"/>
            <rect x="84" y="76" width="14" height="26" rx="2" fill="#439B76"/>
            <rect x="45" y="146" width="75" height="14" rx="4" fill="#6E4A2C" opacity="0.25"/>
            <circle cx="70" cy="137" r="12" fill="#DFAD3F"/>
            <circle cx="100" cy="138" r="10" fill="#C96A8A"/>

            <rect x="870" y="75" width="95" height="145" rx="10" fill="#D9B28C" stroke="#8C623D" stroke-width="3"/>
            <rect x="880" y="92" width="75" height="14" rx="4" fill="#6E4A2C" opacity="0.25"/>
            <rect x="888" y="79" width="15" height="23" rx="2" fill="#7764AD"/>
            <rect x="907" y="77" width="15" height="25" rx="2" fill="#DFAD3F"/>
            <rect x="926" y="82" width="15" height="20" rx="2" fill="#3B82A6"/>
            <rect x="880" y="146" width="75" height="14" rx="4" fill="#6E4A2C" opacity="0.25"/>

            <!-- Potted Plants -->
            <g>
                <rect x="305" y="184" width="34" height="36" rx="7" fill="#C96A73"/>
                <circle cx="322" cy="168" r="22" fill="#529E7C"/>
                <circle cx="308" cy="176" r="14" fill="#3D8564"/>
                <circle cx="336" cy="176" r="14" fill="#3D8564"/>
            </g>
            <g>
                <rect x="661" y="184" width="34" height="36" rx="7" fill="#4C8DAE"/>
                <circle cx="678" cy="168" r="22" fill="#529E7C"/>
                <circle cx="664" cy="176" r="14" fill="#3D8564"/>
                <circle cx="692" cy="176" r="14" fill="#3D8564"/>
            </g>

            <!-- Soft Bunting Flags -->
            <path d="M135 28 Q315 58 500 28 Q685 58 865 28" fill="none" stroke="#94A3B8" stroke-width="3"/>
            <polygon points="175,34 195,38 182,58" fill="#D46B73"/>
            <polygon points="235,42 255,44 244,64" fill="#DFAD3F"/>
            <polygon points="295,43 315,41 306,62" fill="#439B76"/>
            <polygon points="685,41 705,43 694,62" fill="#4B8CAE"/>
            <polygon points="745,44 765,42 756,64" fill="#7764AD"/>
            <polygon points="805,38 825,34 818,58" fill="#DFAD3F"/>

            <!-- Cozy Center Play Rug & Paths -->
            <path d="M500 355 L200 220 M500 355 L800 220 M500 355 L200 410 M500 355 L800 410 M500 355 L500 465"
                  stroke="#FAFBFD" stroke-width="24" stroke-linecap="round" opacity="0.5"/>
            <ellipse cx="500" cy="348" rx="135" ry="62" fill="#D5E4EE" stroke="#8EB3CA" stroke-width="5"/>
            <ellipse cx="500" cy="348" rx="95" ry="40" fill="#EFE4C4" stroke="#D1B975" stroke-width="4"/>
        </svg>

        <div class="room-backdrop-arch">🌟 RUANG BERMAIN EDUCTIVE</div>

        <!-- Stations -->
        <button type="button" class="room-station station-coloring" data-station="coloring" data-x="20" data-y="34"
            data-url="<?= site_url('games/coloring') ?>"
            data-title="Pojok Mewarnai"
            data-desc="Warnai gambar kamar ceria, Perahu Kapuas, dan Tugu Khatulistiwa!"
            style="left:20%;top:34%;">
            <span class="room-station-icon" aria-hidden="true">🖍️</span>
            <span class="room-station-label">Mewarnai</span>
            <span class="room-station-badge" data-badge-game="coloring">Buka</span>
        </button>

        <button type="button" class="room-station station-puzzle" data-station="puzzle" data-x="80" data-y="34"
            data-url="<?= site_url('games/puzzle') ?>"
            data-title="Meja Puzzle"
            data-desc="Susun potongan gambar menjadi utuh dalam mode 3×3 atau 4×4!"
            style="left:80%;top:34%;">
            <span class="room-station-icon" aria-hidden="true">🧩</span>
            <span class="room-station-label">Puzzle</span>
            <span class="room-station-badge" data-badge-game="puzzle">Buka</span>
        </button>

        <button type="button" class="room-station station-quiz" data-station="quiz" data-x="20" data-y="72"
            data-url="<?= site_url('games/quiz') ?>"
            data-title="Papan Kuis Pintar"
            data-desc="Jawab pertanyaan seru tingkat Mudah, Sedang, dan Sulit!"
            style="left:20%;top:72%;">
            <span class="room-station-icon" aria-hidden="true">❓</span>
            <span class="room-station-label">Kuis</span>
            <span class="room-station-badge" data-badge-game="quiz">Buka</span>
        </button>

        <button type="button" class="room-station station-waste" data-station="waste" data-x="80" data-y="72"
            data-url="<?= site_url('games/waste') ?>"
            data-title="Pojok Pilah Sampah"
            data-desc="Pilih sampah ke tempat Organik, Anorganik, Kertas, dan B3!"
            style="left:80%;top:72%;">
            <span class="room-station-icon" aria-hidden="true">♻️</span>
            <span class="room-station-label">Pilah Sampah</span>
            <span class="room-station-badge" data-badge-game="waste">Buka</span>
        </button>

        <button type="button" class="room-station station-character" data-station="character" data-x="50" data-y="83"
            data-url="<?= site_url('karakter') ?>"
            data-title="Lemari Karakter"
            data-desc="Ubah rambut, topi, baju, celana, dan sepatu chibimu!"
            style="left:50%;top:83%;">
            <span class="room-station-icon" aria-hidden="true">👕</span>
            <span class="room-station-label">Ganti Gaya</span>
            <span class="room-station-badge">Studio</span>
        </button>

        <!-- Moving Chibi Player -->
        <div class="room-player" id="roomPlayer" style="left:50%;top:60%;">
            <canvas id="roomChibiCanvas" width="96" height="112" class="pixelated room-chibi-canvas"></canvas>
        </div>
    </div>

    <!-- Touch & Keyboard Controls Bar -->
    <div class="kid-card" style="padding:14px 16px;">
        <div class="room-controls-bar">
            <div>
                <div class="muted-copy" style="font-weight:800;font-size:0.8rem;margin-bottom:5px;text-align:center;">
                    Kontrol Arah Sentuh
                </div>
                <div class="dpad-grid" role="group" aria-label="Tombol Arah Karakter">
                    <span></span>
                    <button type="button" class="dpad-btn" data-dir="up" aria-label="Jalan ke atas">▲</button>
                    <span></span>
                    <button type="button" class="dpad-btn" data-dir="left" aria-label="Jalan ke kiri">◀</button>
                    <button type="button" class="dpad-btn" data-dir="down" aria-label="Jalan ke bawah">▼</button>
                    <button type="button" class="dpad-btn" data-dir="right" aria-label="Jalan ke kanan">▶</button>
                </div>
            </div>

            <div class="room-action-panel">
                <div class="speech-bubble" id="roomPromptBubble" style="margin:0;width:100%;text-align:left;">
                    Arahkan chibimu ke salah satu pojok permainan, atau ketuk langsung ikonnya!
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:flex-end;width:100%;">
                    <button type="button" id="roomActionBtn" class="btn-kid btn-sun" style="min-width:210px;" disabled>
                        🚶 Dekati Area Permainan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const state = EductiveState.get();
    const stage = document.getElementById('roomStage');
    const playerEl = document.getElementById('roomPlayer');
    const chibiCanvas = document.getElementById('roomChibiCanvas');
    const promptBubble = document.getElementById('roomPromptBubble');
    const actionBtn = document.getElementById('roomActionBtn');
    const stationEls = Array.from(document.querySelectorAll('.room-station'));

    const roomChibi = EductiveChibi.mount(chibiCanvas, state.avatar, { state: 'idle' });

    const hideGuideBtn = document.getElementById('hideRoomGuideBtn');
    if (hideGuideBtn) {
        hideGuideBtn.addEventListener('click', () => {
            document.getElementById('roomMobileGuide').style.display = 'none';
        });
    }

    document.querySelectorAll('[data-badge-game]').forEach((badgeEl) => {
        const key = badgeEl.dataset.badgeGame;
        if (state.completedGames.includes(key)) {
            badgeEl.textContent = '★ Dicoba';
            badgeEl.classList.add('done');
        }
    });

    let posX = state.roomPos ? state.roomPos.x : 50;
    let posY = state.roomPos ? state.roomPos.y : 60;
    let facing = 1;
    let tapTarget = null;
    let nearStation = null;

    const heldDirs = { up: false, down: false, left: false, right: false };

    function renderPlayerPosition() {
        playerEl.style.left = posX + '%';
        playerEl.style.top = posY + '%';
        chibiCanvas.style.transform = `scaleX(${facing})`;
    }

    function updateNearStation() {
        let closest = null;
        let minDist = Infinity;

        stationEls.forEach((st) => {
            const sx = parseFloat(st.dataset.x);
            const sy = parseFloat(st.dataset.y);
            const dist = Math.hypot(posX - sx, posY - sy);
            st.classList.remove('is-near');
            if (dist < 17 && dist < minDist) {
                minDist = dist;
                closest = st;
            }
        });

        nearStation = closest;
        if (nearStation) {
            nearStation.classList.add('is-near');
            promptBubble.textContent = `${nearStation.dataset.title}: ${nearStation.dataset.desc}`;
            actionBtn.disabled = false;
            actionBtn.className = 'btn-kid btn-mint';
            actionBtn.textContent = `✨ Masuk ${nearStation.dataset.title} ➜`;
        } else {
            promptBubble.textContent = 'Arahkan chibimu ke salah satu area permainan, atau ketuk langsung ikonnya!';
            actionBtn.disabled = true;
            actionBtn.className = 'btn-kid btn-sun';
            actionBtn.textContent = '🚶 Dekati Area Permainan';
        }
    }

    function openStation(stationEl) {
        if (!stationEl) return;
        EductiveAudio.sfx.pop();
        EductiveState.saveRoomPos(posX, posY);
        window.location.href = stationEl.dataset.url;
    }

    document.querySelectorAll('.dpad-btn').forEach((btn) => {
        const dir = btn.dataset.dir;
        const startMove = (e) => {
            e.preventDefault();
            tapTarget = null;
            heldDirs[dir] = true;
            btn.classList.add('pressed');
        };
        const stopMove = () => {
            heldDirs[dir] = false;
            btn.classList.remove('pressed');
        };
        btn.addEventListener('pointerdown', startMove);
        btn.addEventListener('pointerup', stopMove);
        btn.addEventListener('pointercancel', stopMove);
        btn.addEventListener('pointerleave', stopMove);
    });

    const keyMap = {
        ArrowUp: 'up', w: 'up', W: 'up',
        ArrowDown: 'down', s: 'down', S: 'down',
        ArrowLeft: 'left', a: 'left', A: 'left',
        ArrowRight: 'right', d: 'right', D: 'right',
    };

    window.addEventListener('keydown', (e) => {
        if (keyMap[e.key]) {
            e.preventDefault();
            tapTarget = null;
            heldDirs[keyMap[e.key]] = true;
        } else if ((e.key === 'Enter' || e.key === ' ') && nearStation) {
            e.preventDefault();
            openStation(nearStation);
        }
    });

    window.addEventListener('keyup', (e) => {
        if (keyMap[e.key]) {
            heldDirs[keyMap[e.key]] = false;
        }
    });

    stage.addEventListener('pointerdown', (e) => {
        if (e.target.closest('.room-station')) return;
        const rect = stage.getBoundingClientRect();
        const xPct = ((e.clientX - rect.left) / rect.width) * 100;
        const yPct = ((e.clientY - rect.top) / rect.height) * 100;
        tapTarget = {
            x: Math.max(8, Math.min(92, xPct)),
            y: Math.max(26, Math.min(88, yPct)),
        };
    });

    stationEls.forEach((st) => {
        st.addEventListener('click', () => {
            if (nearStation === st) {
                openStation(st);
                return;
            }
            const sx = parseFloat(st.dataset.x);
            const sy = parseFloat(st.dataset.y);
            tapTarget = { x: sx, y: sy, autoOpen: st };
            EductiveAudio.sfx.pop();
        });
    });

    actionBtn.addEventListener('click', () => {
        if (nearStation) openStation(nearStation);
    });

    const roomGuideBtn = document.getElementById('roomGuideVoiceBtn');
    roomGuideBtn.addEventListener('click', () => {
        EductiveAudio.sfx.pop();
        EductiveAudio.toggleSpeech(
            roomGuideBtn,
            'Selamat datang di room permainan EDUCTIVE. Ketuk lantai room atau tekan tombol arah untuk menggerakkan chibimu ke area mewarnai, puzzle, kuis, dan pilah sampah.'
        );
    });

    let lastTs = performance.now();
    let saveTick = 0;

    function tick(now) {
        const dt = Math.min(0.05, (now - lastTs) / 1000);
        lastTs = now;

        let dx = (heldDirs.right ? 1 : 0) - (heldDirs.left ? 1 : 0);
        let dy = (heldDirs.down ? 1 : 0) - (heldDirs.up ? 1 : 0);

        if (dx === 0 && dy === 0 && tapTarget) {
            const tx = tapTarget.x - posX;
            const ty = tapTarget.y - posY;
            const dist = Math.hypot(tx, ty);
            if (dist < 2.2) {
                const autoStation = tapTarget.autoOpen;
                tapTarget = null;
                if (autoStation) {
                    openStation(autoStation);
                    return;
                }
            } else {
                dx = tx / dist;
                dy = ty / dist;
            }
        }

        const moving = dx !== 0 || dy !== 0;
        if (moving) {
            const len = Math.hypot(dx, dy);
            const speed = 34;
            posX = Math.max(8, Math.min(92, posX + (dx / len) * speed * dt));
            posY = Math.max(26, Math.min(88, posY + (dy / len) * speed * dt));
            if (Math.abs(dx) > 0.05) facing = dx < 0 ? -1 : 1;
            if (roomChibi.state !== 'walk') roomChibi.setState('walk');
            renderPlayerPosition();
            updateNearStation();

            saveTick++;
            if (saveTick % 20 === 0) {
                EductiveState.saveRoomPos(posX, posY);
            }
        } else if (roomChibi.state === 'walk') {
            roomChibi.setState('idle');
            EductiveState.saveRoomPos(posX, posY);
        }

        requestAnimationFrame(tick);
    }

    renderPlayerPosition();
    updateNearStation();
    requestAnimationFrame(tick);
});
</script>
<?= $this->endSection() ?>
