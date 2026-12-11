<?= $this->extend('layouts/kids') ?>

<?= $this->section('content') ?>
<!-- Simple, Calm Welcome Header -->
<section class="hero-compact">
    <div>
        <span class="hero-badge">🌟 EDUCTIVE • Edukasi Anak</span>
        <h1 class="hero-title">Belajar &amp; Bermain Interaktif untuk Anak</h1>
        <p class="hero-desc">
            Atur karakter chibimu, lihat daftar kegiatan edukatif di bawah, lalu jelajahi room permainan tanpa akun atau login.
        </p>
        <div class="hero-cta-row">
            <a href="<?= site_url('karakter') ?>" class="btn-kid btn-sun">
                🎨 Atur Karakter Chibi
            </a>
            <a href="<?= site_url('room') ?>" class="btn-kid btn-mint">
                🎮 Masuk Room Permainan
            </a>
            <button type="button" id="greetVoiceBtn" class="btn-kid btn-white">
                🔊 Sapaan
            </button>
        </div>
    </div>

    <div class="chibi-play-meadow">
        <canvas id="heroChibiCanvas" width="96" height="112" class="pixelated hero-chibi-canvas"></canvas>
        <div style="display:flex;gap:6px;margin-top:8px;">
            <button type="button" class="btn-kid btn-white btn-sm" id="heroWalkBtn" aria-label="Animasi Jalan">🚶</button>
            <button type="button" class="btn-kid btn-white btn-sm" id="heroJumpBtn" aria-label="Animasi Lompat">⭐</button>
            <button type="button" class="btn-kid btn-white btn-sm" id="heroIdleBtn" aria-label="Animasi Diam">😊</button>
        </div>
    </div>
</section>

<!-- Clean & Simple Activity List -->
<section class="kid-card" style="margin-top:16px;">
    <div class="section-heading-row">
        <div>
            <h2 style="margin:0;font-size:1.35rem;">📋 Daftar Kegiatan Edukatif</h2>
            <p class="muted-copy" style="margin:2px 0 0;font-size:0.9rem;">
                Pilih kegiatan untuk mendengarkan penjelasan singkat atau langsung membuka permainannya.
            </p>
        </div>
        <div class="filter-pills" role="group" aria-label="Filter Daftar Kegiatan">
            <button type="button" class="filter-pill active" data-filter="all">Semua (<?= count($activities) ?>)</button>
            <button type="button" class="filter-pill" data-filter="playable">Ada Permainan</button>
            <button type="button" class="filter-pill" data-filter="creative">Seni &amp; Cerita</button>
        </div>
    </div>

    <div class="activity-list" id="activityList">
        <?php foreach ($activities as $act):
            $hasGame = ! empty($act['game_route']);
            $isCreative = in_array($act['id'], ['mewarnai-pontianak', 'senam-pagi-ceria', 'susun-puzzle-seru', 'kreasi-lipat-kertas', 'pojok-dongeng-sore'], true);
        ?>
        <article
            class="activity-row"
            data-playable="<?= $hasGame ? '1' : '0' ?>"
            data-creative="<?= $isCreative ? '1' : '0' ?>"
        >
            <div class="activity-row-main">
                <div class="tile-icon" aria-hidden="true"><?= esc($act['icon']) ?></div>
                <div>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:4px;">
                        <span class="tile-tag"><?= esc($act['category']) ?></span>
                        <span class="muted-copy" style="font-size:0.8rem;font-weight:800;"><?= esc($act['time_slot']) ?></span>
                    </div>
                    <h3 style="margin:0 0 3px;font-size:1.05rem;line-height:1.3;">
                        <?= esc($act['title']) ?>
                    </h3>
                    <p class="muted-copy" style="margin:0;font-size:0.9rem;line-height:1.45;">
                        <?= esc($act['summary']) ?>
                    </p>
                </div>
            </div>

            <div class="activity-row-actions">
                <button
                    type="button"
                    class="btn-kid btn-white btn-sm listen-act-btn"
                    data-narration="<?= esc($act['narration']) ?>"
                >
                    🔊 Dengarkan
                </button>
                <?php if ($hasGame): ?>
                <a href="<?= site_url($act['game_route']) ?>" class="btn-kid btn-sun btn-sm">
                    <?= esc($act['game_label']) ?> ➜
                </a>
                <?php endif; ?>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <div class="draft-banner" role="note">
        <span aria-hidden="true">ℹ️</span>
        <span>
            <strong>Catatan Konten:</strong> Daftar kegiatan dan perkiraan waktu di atas merupakan draf edukatif umum sementara berdasarkan observasi awal (bukan jadwal resmi hotel tertentu).
        </span>
    </div>
</section>

<!-- Compact Session Badges & Reset -->
<section class="kid-card" style="margin-top:16px;">
    <div class="section-heading-row" style="margin-bottom:4px;">
        <div>
            <h2 style="margin:0;font-size:1.2rem;color:var(--accent-sky);">🏅 Lencana Sesi Ini</h2>
            <p class="muted-copy" style="margin:2px 0 0;font-size:0.88rem;">
                Karakter, bintang, dan lencana tersimpan sementara selama sesi ini (otomatis direset saat browser ditutup, tanpa peringkat atau perbandingan antar anak).
            </p>
        </div>
        <button type="button" id="resetSessionBtn" class="btn-kid btn-white btn-sm">🔄 Reset Sesi</button>
    </div>
    <div id="dashboardBadges" class="badge-inline-strip"></div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const state = EductiveState.get();
    const heroChibi = EductiveChibi.mount('heroChibiCanvas', state.avatar, {
        state: 'idle',
        roam: true,
    });

    function renderBadges() {
        const current = EductiveState.get();
        const badgesWrap = document.getElementById('dashboardBadges');
        badgesWrap.innerHTML = '';
        const catalog = EductiveState.getBadgeCatalog();

        Object.values(catalog).forEach((badge) => {
            const unlocked = current.badges.includes(badge.id);
            const pill = document.createElement('span');
            pill.className = 'stat-chip' + (unlocked ? ' mint' : '');
            if (!unlocked) {
                pill.style.background = 'var(--surface-elevated)';
                pill.style.borderColor = 'var(--border-soft)';
                pill.style.color = 'var(--text-soft)';
            }
            pill.title = badge.desc;
            pill.textContent = `${unlocked ? badge.icon : '🔒'} ${badge.name}`;
            badgesWrap.appendChild(pill);
        });
    }

    renderBadges();

    document.getElementById('resetSessionBtn').addEventListener('click', () => {
        const fresh = EductiveState.resetSession();
        window.refreshTopbarState();
        heroChibi.setConfig(fresh.avatar);
        renderBadges();
        EductiveAudio.sfx.pop();
        window.showEductiveNotice({
            emoji: '✨',
            title: 'Sesi Baru Dimulai!',
            text: 'Karakter chibi, bintang, dan lencana telah dikembalikan ke pengaturan awal untuk sesi baru.',
            buttonLabel: '👍 Siap Bermain!',
        });
    });

    document.getElementById('heroWalkBtn').addEventListener('click', () => heroChibi.setState('walk'));
    document.getElementById('heroJumpBtn').addEventListener('click', () => heroChibi.celebrate());
    document.getElementById('heroIdleBtn').addEventListener('click', () => heroChibi.setState('idle'));

    const greetBtn = document.getElementById('greetVoiceBtn');
    greetBtn.addEventListener('click', () => {
        EductiveAudio.sfx.pop();
        EductiveAudio.toggleSpeech(
            greetBtn,
            'Halo teman! Selamat datang di EDUCTIVE. Ayo atur karakter chibimu dan lihat daftar kegiatan seru hari ini!',
            {
                onStart: () => heroChibi.celebrate(2200),
            }
        );
    });

    document.querySelectorAll('.listen-act-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            EductiveAudio.sfx.pop();
            EductiveAudio.toggleSpeech(btn, btn.dataset.narration || '');
        });
    });

    const filterBtns = document.querySelectorAll('.filter-pill');
    const actRows = document.querySelectorAll('#activityList .activity-row');
    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            EductiveAudio.sfx.pop();
            filterBtns.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.dataset.filter;
            actRows.forEach((row) => {
                let show = true;
                if (filter === 'playable') show = row.dataset.playable === '1';
                if (filter === 'creative') show = row.dataset.creative === '1';
                row.style.display = show ? '' : 'none';
            });
        });
    });
});
</script>
<?= $this->endSection() ?>
