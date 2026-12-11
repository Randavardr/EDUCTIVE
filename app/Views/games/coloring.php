<?= $this->extend('layouts/kids') ?>

<?= $this->section('content') ?>
<!-- Title & Template Selector strictly OUTSIDE the coloring canvas -->
<div class="kid-card page-header-card">
    <div>
        <h1 style="margin:0;color:var(--accent-coral);font-size:clamp(1.3rem, 2.8vw, 1.75rem);">🖍️ Mewarnai Gambar</h1>
        <p class="muted-copy" style="margin:4px 0 0;font-size:0.92rem;">Pilih warna kesukaanmu lalu ketuk bagian gambar untuk mewarnainya.</p>
    </div>
    <div class="page-header-actions">
        <?php foreach ($templates as $idx => $tpl): ?>
        <button
            type="button"
            class="btn-kid btn-sm tpl-btn <?= $idx === 0 ? 'btn-sun' : 'btn-white' ?>"
            data-asset="<?= base_url($tpl['asset_path']) ?>"
            data-title="<?= esc($tpl['title']) ?>"
        >
            🖼️ <?= esc($tpl['title']) ?>
        </button>
        <?php endforeach; ?>
        <a href="<?= site_url('room') ?>" class="btn-kid btn-white btn-sm">⬅️ Room</a>
    </div>
</div>

<div class="mobile-guide-strip" role="note">
    <span>📱 <strong>Tips HP / iPhone:</strong> Ketuk warna pada palet, lalu ketuk langsung area putih di gambar untuk mewarnai.</span>
</div>

<div class="coloring-workspace">
    <div class="svg-canvas-box" id="svgCanvasBox" aria-label="Kanvas Gambar Mewarnai">
        <p class="muted-copy">Memuat kanvas gambar...</p>
    </div>

    <div class="kid-card">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
            <canvas id="coloringChibi" width="96" height="112" class="pixelated helper-chibi-canvas"></canvas>
            <div>
                <strong style="display:block;">Palet Warna Lembut</strong>
                <small id="coloredCountText" class="muted-copy" style="font-weight:700;">0 bagian diwarnai</small>
            </div>
        </div>

        <div class="palette-grid" id="paletteGrid"></div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:14px;">
            <button type="button" id="undoBtn" class="btn-kid btn-white btn-sm">↩️ Mundur</button>
            <button type="button" id="resetColorBtn" class="btn-kid btn-white btn-sm">🧹 Hapus</button>
        </div>

        <div id="coloringHint" style="margin-top:10px;font-weight:700;font-size:0.9rem;color:var(--accent-sun-text);min-height:20px;" aria-live="polite"></div>

        <button type="button" id="downloadArtBtn" class="btn-kid btn-primary" style="width:100%;margin-top:6px;">
            📥 Unduh Gambarku
        </button>

        <button type="button" id="finishColorBtn" class="btn-kid btn-mint" style="width:100%;margin-top:10px;">
            ⭐ Simpan Karya &amp; Ambil Bintang
        </button>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const COLORS = [
    '#D46B73', '#DF8A4E', '#DFAD3F', '#65B588', '#439B76',
    '#4C9AC2', '#3B6CB0', '#7764AD', '#D46B9C', '#9E6BB5',
    '#8C5A3C', '#EEDB9C', '#B6D9EA', '#94A3B8', '#FFFFFF'
];

let selectedColor = COLORS[0];
let historyStack = [];
let coloredRegions = new Set();
let coloringChibi = null;

function updateRegionCounter() {
    document.getElementById('coloredCountText').textContent = `${coloredRegions.size} bagian diwarnai`;
}

function recomputeColoredRegions() {
    coloredRegions.clear();
    document.querySelectorAll('#svgCanvasBox .colorable').forEach((el) => {
        const fill = (el.getAttribute('fill') || '#FFFFFF').toUpperCase();
        if (fill !== '#FFFFFF') {
            coloredRegions.add(el.dataset.regionId);
        }
    });
    updateRegionCounter();
}

function clearCanvasColors() {
    document.querySelectorAll('#svgCanvasBox .colorable').forEach((el) => el.setAttribute('fill', '#FFFFFF'));
    historyStack = [];
    coloredRegions.clear();
    updateRegionCounter();
    document.getElementById('coloringHint').textContent = '';
}

async function loadSvgTemplate(url) {
    const box = document.getElementById('svgCanvasBox');
    historyStack = [];
    coloredRegions.clear();
    updateRegionCounter();
    document.getElementById('coloringHint').textContent = '';

    const res = await fetch(url);
    const svgText = await res.text();
    box.innerHTML = svgText;

    // Ensure no <text> ever renders inside the coloring canvas
    box.querySelectorAll('text').forEach((t) => t.remove());

    const regions = box.querySelectorAll('.colorable');
    regions.forEach((el, idx) => {
        el.dataset.regionId = String(idx);
        el.addEventListener('click', () => {
            const prevFill = el.getAttribute('fill') || '#FFFFFF';
            historyStack.push({ el, prevFill });
            el.setAttribute('fill', selectedColor);
            recomputeColoredRegions();
            document.getElementById('coloringHint').textContent = '';
            EductiveAudio.sfx.paint();
            if (coloringChibi && coloredRegions.size > 0 && coloredRegions.size % 4 === 0) {
                coloringChibi.celebrate(900);
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    coloringChibi = EductiveChibi.mount('coloringChibi', EductiveState.getAvatar(), { state: 'idle' });

    const paletteGrid = document.getElementById('paletteGrid');
    COLORS.forEach((hex, i) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'swatch-btn' + (i === 0 ? ' active' : '');
        btn.style.background = hex;
        btn.title = hex === '#FFFFFF' ? 'Penghapus / Putih' : hex;
        btn.setAttribute('aria-label', hex === '#FFFFFF' ? 'Penghapus Putih' : 'Warna ' + hex);
        btn.addEventListener('click', () => {
            document.querySelectorAll('.swatch-btn').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            selectedColor = hex;
            EductiveAudio.sfx.pop();
        });
        paletteGrid.appendChild(btn);
    });

    const tplBtns = document.querySelectorAll('.tpl-btn');
    tplBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            tplBtns.forEach((b) => { b.classList.remove('btn-sun'); b.classList.add('btn-white'); });
            btn.classList.remove('btn-white');
            btn.classList.add('btn-sun');
            loadSvgTemplate(btn.dataset.asset);
            EductiveAudio.sfx.pop();
        });
    });

    if (tplBtns.length > 0) {
        loadSvgTemplate(tplBtns[0].dataset.asset);
    }

    document.getElementById('undoBtn').addEventListener('click', () => {
        const last = historyStack.pop();
        if (!last) return;
        last.el.setAttribute('fill', last.prevFill);
        recomputeColoredRegions();
        EductiveAudio.sfx.pop();
    });

    document.getElementById('resetColorBtn').addEventListener('click', () => {
        clearCanvasColors();
        EductiveAudio.sfx.pop();
    });

    document.getElementById('downloadArtBtn').addEventListener('click', () => {
        const svgEl = document.querySelector('#svgCanvasBox svg');
        if (!svgEl) return;
        const cloned = svgEl.cloneNode(true);
        cloned.setAttribute('width', '900');
        cloned.setAttribute('height', '630');
        const xml = new XMLSerializer().serializeToString(cloned);
        const svgBlob = new Blob([xml], { type: 'image/svg+xml;charset=utf-8' });
        const url = URL.createObjectURL(svgBlob);
        const img = new Image();
        img.onload = () => {
            const canvas = document.createElement('canvas');
            canvas.width = 900;
            canvas.height = 630;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
            URL.revokeObjectURL(url);
            const link = document.createElement('a');
            link.download = 'karya-eductive.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        };
        img.src = url;
    });

    document.getElementById('finishColorBtn').addEventListener('click', () => {
        if (coloredRegions.size < 3) {
            EductiveAudio.sfx.wrong();
            document.getElementById('coloringHint').textContent = 'Yuk warnai minimal 3 bagian gambar dulu agar karyamu makin ceria!';
            return;
        }
        const parts = coloredRegions.size;
        const earned = Math.min(30, 10 + parts * 2);
        const res = EductiveState.recordGameResult('coloring', earned, true);
        coloringChibi.celebrate(2000);
        window.showEductiveCelebration(
            '🎨 Karyamu Indah Sekali!',
            'Terima kasih sudah berkreasi dengan warna-warna lembut!',
            res.stars,
            res.newBadges,
            () => clearCanvasColors(),
            [`🖍️ ${parts} Bagian Diwarnai`, `⭐ +${earned} Bintang`]
        );
    });
});
</script>
<?= $this->endSection() ?>
