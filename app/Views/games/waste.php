<?= $this->extend('layouts/kids') ?>

<?= $this->section('content') ?>
<div class="kid-card page-header-card">
    <div>
        <h1 style="margin:0;color:var(--accent-mint);font-size:clamp(1.3rem, 2.8vw, 1.75rem);">♻️ Memilah Sampah Ceria</h1>
        <p class="muted-copy" style="margin:4px 0 0;font-size:0.92rem;">Pisahkan sampah ke 4 tempat sampah warna-warni agar lingkungan selalu bersih!</p>
    </div>
    <div class="page-header-actions">
        <span class="stat-chip mint">Benar: <span id="wasteScore">0</span> ⭐</span>
        <span class="stat-chip">Sisa: <span id="wasteLeft">0</span></span>
        <button type="button" id="showWasteGuideBtn" class="btn-kid btn-white btn-sm">📖 Panduan</button>
        <button type="button" id="resetWasteBtn" class="btn-kid btn-white btn-sm">🔄 Ulangi</button>
        <a href="<?= site_url('room') ?>" class="btn-kid btn-white btn-sm">⬅️ Room</a>
    </div>
</div>

<!-- Pre-Game Instructions Screen -->
<div id="wasteIntro" class="kid-card" style="text-align:center;">
    <canvas id="wasteIntroChibi" width="96" height="112" class="pixelated hero-chibi-canvas" style="margin:0 auto;"></canvas>
    <h2 style="margin:8px 0 6px;color:var(--accent-mint);font-size:1.35rem;">Cara Bermain Pilah Sampah</h2>
    <p class="muted-copy" style="margin:0 auto 12px;max-width:620px;font-size:0.95rem;line-height:1.5;">
        <strong>Di HP / iPhone / Tablet:</strong> Ketuk gambar sampah lalu ketuk salah satu tempat sampah di bawah (atau seret langsung).<br>
        Kenali 4 kategori tempat sampah berikut sebelum memulai:
    </p>

    <div class="waste-guide-grid">
        <?php foreach ($wasteBins as $bin): ?>
        <div class="waste-guide-card bin-<?= esc($bin['id']) ?>">
            <div style="font-size:1.65rem;margin-bottom:4px;" aria-hidden="true"><?= esc($bin['icon']) ?></div>
            <strong style="display:block;font-size:1rem;"><?= esc($bin['name']) ?> (<?= esc($bin['color']) ?>)</strong>
            <p class="muted-copy" style="margin:4px 0;font-size:0.86rem;line-height:1.4;"><?= esc($bin['desc']) ?></p>
            <small class="muted-copy" style="display:block;font-size:0.8rem;font-weight:800;"><?= esc($bin['example']) ?></small>
        </div>
        <?php endforeach; ?>
    </div>

    <button type="button" id="startWasteBtn" class="btn-kid btn-mint" style="font-size:1.05rem;padding:11px 26px;margin-top:6px;">
        🚀 Mulai Pilah Sampah!
    </button>
</div>

<!-- Active Waste Sorting Play Area -->
<div id="wastePlay" class="kid-card" style="text-align:center;display:none;">
    <div class="mobile-guide-strip" style="margin-bottom:12px;text-align:left;" role="note">
        <span>📱 <strong>Tips HP / iPhone:</strong> Ketuk satu gambar sampah di kotak, lalu ketuk salah satu dari 4 tempat sampah di bawah (atau seret langsung).</span>
    </div>

    <div style="display:flex;align-items:center;justify-content:center;gap:12px;flex-wrap:wrap;margin-bottom:12px;">
        <canvas id="wasteChibi" width="96" height="112" class="pixelated helper-chibi-canvas"></canvas>
        <div class="speech-bubble" id="wasteFeedback" style="margin:0;max-width:540px;" aria-live="polite">
            "Ayo pilih atau seret sampah di bawah ke tempat sampah yang tepat ya!"
        </div>
    </div>

    <!-- Active Draggable / Selectable Items Tray -->
    <div id="wasteTray" class="waste-tray"></div>

    <!-- 4 Improved Color-Coded Illustrated Bin Cards -->
    <div class="waste-bins">
        <?php foreach ($wasteBins as $bin): ?>
        <button
            type="button"
            class="waste-bin bin-<?= esc($bin['id']) ?>"
            data-bin="<?= esc($bin['id']) ?>"
            data-bin-label="<?= esc($bin['name']) ?> (<?= esc($bin['color']) ?>)"
        >
            <div class="waste-bin-lid">
                <span><?= esc($bin['color']) ?></span>
            </div>
            <div class="waste-bin-body">
                <div class="waste-bin-icon-badge" aria-hidden="true"><?= esc($bin['icon']) ?></div>
                <div class="waste-bin-title"><?= esc($bin['name']) ?></div>
                <div class="waste-bin-desc"><?= esc($bin['desc']) ?></div>
            </div>
        </button>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const ALL_WASTE_ITEMS = <?= json_encode($wasteItems) ?>;
const BIN_LABELS = {
    organic: 'Organik (Hijau)',
    inorganic: 'Anorganik (Kuning)',
    paper: 'Kertas (Biru)',
    hazardous: 'B3 / Khusus (Merah)',
};

let roundItems = [];
let wasteScore = 0;
let selectedCard = null;
let wasteChibi = null;

function pickBalancedWasteItems(totalCount = 10) {
    const groups = { organic: [], inorganic: [], paper: [], hazardous: [] };
    ALL_WASTE_ITEMS.forEach((item) => {
        if (groups[item.category]) groups[item.category].push(item);
    });

    const picked = [];
    Object.values(groups).forEach((list) => {
        const shuffled = [...list].sort(() => Math.random() - 0.5);
        picked.push(...shuffled.slice(0, 2));
    });

    const usedIds = new Set(picked.map((i) => i.id));
    const leftovers = ALL_WASTE_ITEMS.filter((i) => !usedIds.has(i.id)).sort(() => Math.random() - 0.5);
    while (picked.length < totalCount && leftovers.length > 0) {
        picked.push(leftovers.shift());
    }
    return picked.sort(() => Math.random() - 0.5);
}

function initWasteRound() {
    roundItems = pickBalancedWasteItems(10);
    wasteScore = 0;
    selectedCard = null;
    document.getElementById('wasteScore').textContent = '0';
    document.getElementById('wasteLeft').textContent = String(roundItems.length);
    document.getElementById('wasteFeedback').textContent =
        '"Ayo pilih atau seret sampah di bawah ke tempat sampah yang tepat ya!"';

    const tray = document.getElementById('wasteTray');
    tray.innerHTML = '';

    roundItems.forEach((item) => {
        const card = document.createElement('div');
        card.className = 'waste-card';
        card.tabIndex = 0;
        card.setAttribute('role', 'button');
        card.setAttribute('aria-label', item.name);
        card.dataset.category = item.category;
        card.dataset.hint = item.hint || '';
        card.dataset.name = item.name;
        card.innerHTML = `<span style="font-size:2rem;" aria-hidden="true">${item.icon || '🗑️'}</span><strong style="font-size:0.88rem;">${item.name}</strong>`;
        attachPointerDrag(card);
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                selectCard(card);
            }
        });
        tray.appendChild(card);
    });
}

function selectCard(card) {
    document.querySelectorAll('.waste-card').forEach((c) => {
        c.classList.remove('is-selected');
    });
    selectedCard = card;
    card.classList.add('is-selected');
    card.classList.remove('is-retry');
    document.getElementById('wasteFeedback').textContent =
        `Kamu memilih "${card.dataset.name}". Sekarang ketuk tempat sampah yang cocok ya!`;
    EductiveAudio.sfx.pop();
}

function attachPointerDrag(card) {
    let dragging = false;
    let moved = false;
    let startX = 0, startY = 0;
    let clone = null;

    card.addEventListener('pointerdown', (e) => {
        dragging = true;
        moved = false;
        startX = e.clientX;
        startY = e.clientY;
        if (card.setPointerCapture) card.setPointerCapture(e.pointerId);
    });

    card.addEventListener('pointermove', (e) => {
        if (!dragging) return;
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        if (!moved && Math.hypot(dx, dy) > 8) {
            moved = true;
            clone = card.cloneNode(true);
            clone.classList.add('dragging');
            clone.style.position = 'fixed';
            clone.style.left = (e.clientX - card.offsetWidth / 2) + 'px';
            clone.style.top = (e.clientY - card.offsetHeight / 2) + 'px';
            clone.style.pointerEvents = 'none';
            document.body.appendChild(clone);
            card.style.opacity = '0.35';
        }
        if (moved && clone) {
            clone.style.left = (e.clientX - clone.offsetWidth / 2) + 'px';
            clone.style.top = (e.clientY - clone.offsetHeight / 2) + 'px';
            highlightBinAt(e.clientX, e.clientY);
        }
    });

    card.addEventListener('pointerup', (e) => {
        if (!dragging) return;
        dragging = false;
        card.style.opacity = '1';

        if (clone) {
            clone.remove();
            clone = null;
        }
        clearBinHighlights();

        if (moved) {
            const targetBin = getBinAt(e.clientX, e.clientY);
            if (targetBin) {
                evaluateDrop(card, targetBin.dataset.bin);
            }
        } else {
            selectCard(card);
        }
    });

    card.addEventListener('pointercancel', () => {
        dragging = false;
        card.style.opacity = '1';
        if (clone) { clone.remove(); clone = null; }
        clearBinHighlights();
    });
}

function getBinAt(x, y) {
    const bins = document.querySelectorAll('.waste-bin');
    for (const bin of bins) {
        const rect = bin.getBoundingClientRect();
        if (x >= rect.left && x <= rect.right && y >= rect.top && y <= rect.bottom) {
            return bin;
        }
    }
    return null;
}

function highlightBinAt(x, y) {
    clearBinHighlights();
    const bin = getBinAt(x, y);
    if (bin) bin.classList.add('drop-hover');
}

function clearBinHighlights() {
    document.querySelectorAll('.waste-bin').forEach((b) => b.classList.remove('drop-hover'));
}

function evaluateDrop(card, binCategory) {
    const fb = document.getElementById('wasteFeedback');
    if (card.dataset.category === binCategory) {
        wasteScore += 10;
        document.getElementById('wasteScore').textContent = String(wasteScore);
        fb.textContent = `✅ Hebat! ${card.dataset.name} masuk ke ${BIN_LABELS[binCategory]}! (+10 ⭐)`;
        EductiveAudio.sfx.correct();
        wasteChibi.celebrate(1000);
        card.remove();
        selectedCard = null;

        const remaining = document.querySelectorAll('#wasteTray .waste-card').length;
        document.getElementById('wasteLeft').textContent = String(remaining);

        if (remaining === 0) {
            const res = EductiveState.recordGameResult('waste', wasteScore, true);
            window.showEductiveCelebration(
                '🌱 Lingkungan Jadi Bersih!',
                'Keren! Kamu berhasil memilah semua sampah ke tempat yang tepat.',
                res.stars,
                res.newBadges,
                () => initWasteRound(),
                [`♻️ ${roundItems.length} Sampah Terpilah`, `⭐ +${wasteScore} Bintang`]
            );
        }
    } else {
        EductiveAudio.sfx.wrong();
        card.classList.remove('is-selected');
        card.classList.add('is-retry');
        selectedCard = card;
        fb.textContent = `💡 Yuk coba tempat sampah lain untuk ${card.dataset.name}!`;

        window.showEductiveNotice({
            emoji: '🌿',
            title: 'Pilihan Belum Tepat, Yuk Coba Lagi!',
            text: `${card.dataset.name} belum cocok dimasukkan ke tempat sampah ${BIN_LABELS[binCategory] || ''}.`,
            hint: `Petunjuk: ${card.dataset.hint}`,
            buttonLabel: '👍 Oke, Coba Lagi',
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const avatar = EductiveState.getAvatar();
    EductiveChibi.mount('wasteIntroChibi', avatar, { state: 'idle' });
    wasteChibi = EductiveChibi.mount('wasteChibi', avatar, { state: 'idle' });

    initWasteRound();

    document.getElementById('startWasteBtn').addEventListener('click', () => {
        EductiveAudio.sfx.pop();
        document.getElementById('wasteIntro').style.display = 'none';
        document.getElementById('wastePlay').style.display = 'block';
    });

    document.getElementById('showWasteGuideBtn').addEventListener('click', () => {
        EductiveAudio.sfx.pop();
        document.getElementById('wastePlay').style.display = 'none';
        document.getElementById('wasteIntro').style.display = 'block';
    });

    document.querySelectorAll('.waste-bin').forEach((bin) => {
        bin.addEventListener('click', () => {
            if (!selectedCard) {
                document.getElementById('wasteFeedback').textContent =
                    'Ketuk salah satu gambar sampah di atas terlebih dahulu, lalu ketuk tempat sampahnya ya!';
                return;
            }
            evaluateDrop(selectedCard, bin.dataset.bin);
        });
    });

    document.getElementById('resetWasteBtn').addEventListener('click', () => {
        EductiveAudio.sfx.pop();
        initWasteRound();
        document.getElementById('wasteIntro').style.display = 'none';
        document.getElementById('wastePlay').style.display = 'block';
    });
});
</script>
<?= $this->endSection() ?>
