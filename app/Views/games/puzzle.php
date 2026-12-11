<?= $this->extend('layouts/kids') ?>

<?= $this->section('content') ?>
<div class="kid-card page-header-card">
    <div>
        <h1 style="margin:0;color:var(--accent-violet);font-size:clamp(1.3rem, 2.8vw, 1.75rem);">🧩 Puzzle Gambar EDUCTIVE</h1>
        <p class="muted-copy" style="margin:4px 0 0;font-size:0.92rem;">Ketuk 2 potongan puzzle untuk menukar posisinya hingga gambar tersusun utuh!</p>
    </div>
    <div class="page-header-actions">
        <?php foreach ($templates as $idx => $tpl): ?>
        <button
            type="button"
            class="btn-kid btn-sm puzzle-tpl-btn <?= $idx === 0 ? 'btn-sun' : 'btn-white' ?>"
            data-asset="<?= base_url($tpl['asset_path']) ?>"
            data-grid="<?= (int) $tpl['grid_size'] ?>"
        >
            🧩 <?= esc($tpl['title']) ?>
        </button>
        <?php endforeach; ?>
        <a href="<?= site_url('room') ?>" class="btn-kid btn-white btn-sm">⬅️ Room</a>
    </div>
</div>

<div class="mobile-guide-strip" role="note">
    <span>📱 <strong>Tips HP / iPhone:</strong> Ketuk potongan pertama lalu ketuk potongan kedua untuk menukar posisinya.</span>
</div>

<div class="puzzle-wrap">
    <div class="kid-card" style="text-align:center;">
        <div id="puzzleBoard" class="puzzle-board"></div>
    </div>

    <div class="kid-card">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;">
            <canvas id="puzzleChibi" width="96" height="112" class="pixelated helper-chibi-canvas"></canvas>
            <div>
                <div style="font-weight:800;">Langkah: <span id="moveCount">0</span></div>
                <div style="font-weight:800;color:var(--accent-sky);">Waktu: <span id="puzzleTimer">0</span> dtk</div>
            </div>
        </div>

        <strong style="display:block;margin-bottom:6px;">Ukuran Puzzle:</strong>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px;">
            <button type="button" class="btn-kid btn-sun btn-sm grid-size-btn" data-size="3">3 × 3 (Mudah)</button>
            <button type="button" class="btn-kid btn-white btn-sm grid-size-btn" data-size="4">4 × 4 (Seru)</button>
        </div>

        <div style="margin-bottom:14px;">
            <strong style="display:block;margin-bottom:6px;">Contoh Gambar Utuh:</strong>
            <img id="puzzlePreviewImg" src="" alt="Contoh Gambar Puzzle" style="width:100%;max-width:250px;border-radius:14px;border:2px solid var(--border-soft);">
        </div>

        <button type="button" id="shufflePuzzleBtn" class="btn-kid btn-violet" style="width:100%;">
            🔀 Acak Ulang Puzzle
        </button>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
let currentAsset = '';
let gridSize = 3;
let tileImages = [];
let boardOrder = [];
let selectedPos = null;
let moves = 0;
let seconds = 0;
let timerHandle = null;
let solved = false;
let puzzleChibi = null;

function sliceImageToTiles(img, n) {
    const tiles = [];
    const tileW = Math.floor(img.width / n);
    const tileH = Math.floor(img.height / n);
    for (let r = 0; r < n; r++) {
        for (let c = 0; c < n; c++) {
            const cnv = document.createElement('canvas');
            cnv.width = tileW;
            cnv.height = tileH;
            const ctx = cnv.getContext('2d');
            ctx.drawImage(img, c * tileW, r * tileH, tileW, tileH, 0, 0, tileW, tileH);
            tiles.push(cnv.toDataURL('image/png'));
        }
    }
    return tiles;
}

function shuffleOrder(n) {
    const arr = Array.from({ length: n * n }, (_, i) => i);
    for (let i = arr.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    if (arr.every((val, idx) => val === idx)) {
        [arr[0], arr[1]] = [arr[1], arr[0]];
    }
    return arr;
}

function renderPuzzleBoard() {
    const board = document.getElementById('puzzleBoard');
    board.style.gridTemplateColumns = `repeat(${gridSize}, 1fr)`;
    board.innerHTML = '';

    boardOrder.forEach((tileIndex, posIndex) => {
        const div = document.createElement('button');
        div.type = 'button';
        div.className = 'puzzle-tile';
        if (posIndex === selectedPos) div.classList.add('selected');
        if (tileIndex === posIndex) div.classList.add('correct');

        const img = document.createElement('img');
        img.src = tileImages[tileIndex];
        img.alt = `Potongan ${tileIndex + 1}`;
        img.style.width = '100%';
        img.style.height = '100%';
        img.style.display = 'block';
        img.draggable = false;
        div.appendChild(img);

        div.addEventListener('click', () => handleTileTap(posIndex));
        board.appendChild(div);
    });
}

function handleTileTap(posIndex) {
    if (solved) return;
    if (selectedPos === null) {
        selectedPos = posIndex;
        EductiveAudio.sfx.pop();
        renderPuzzleBoard();
        return;
    }

    if (selectedPos === posIndex) {
        selectedPos = null;
        renderPuzzleBoard();
        return;
    }

    [boardOrder[selectedPos], boardOrder[posIndex]] = [boardOrder[posIndex], boardOrder[selectedPos]];
    selectedPos = null;
    moves++;
    document.getElementById('moveCount').textContent = String(moves);
    EductiveAudio.sfx.paint();
    renderPuzzleBoard();

    if (boardOrder.every((val, idx) => val === idx)) {
        solved = true;
        clearInterval(timerHandle);
        const earned = Math.max(15, (gridSize === 4 ? 40 : 25) - Math.floor(moves / 5));
        const res = EductiveState.recordGameResult('puzzle', earned, true);
        puzzleChibi.celebrate(2200);
        window.showEductiveCelebration(
            '🧩 Puzzle Tersusun Sempurna!',
            'Hebat! Ketelitianmu membuat semua potongan gambar menyatu dengan rapi.',
            res.stars,
            res.newBadges,
            () => startPuzzle(currentAsset, gridSize),
            [`👣 ${moves} Langkah`, `⏱️ ${seconds} Detik`, `⭐ +${earned} Bintang`]
        );
    }
}

function startPuzzle(assetUrl, size) {
    currentAsset = assetUrl;
    gridSize = size;
    solved = false;
    selectedPos = null;
    moves = 0;
    seconds = 0;
    document.getElementById('moveCount').textContent = '0';
    document.getElementById('puzzleTimer').textContent = '0';
    document.getElementById('puzzlePreviewImg').src = assetUrl;

    if (timerHandle) clearInterval(timerHandle);
    timerHandle = setInterval(() => {
        if (!solved) {
            seconds++;
            document.getElementById('puzzleTimer').textContent = String(seconds);
        }
    }, 1000);

    const img = new Image();
    img.onload = () => {
        const off = document.createElement('canvas');
        off.width = 600;
        off.height = 600;
        off.getContext('2d').drawImage(img, 0, 0, 600, 600);
        const raster = new Image();
        raster.onload = () => {
            tileImages = sliceImageToTiles(raster, gridSize);
            boardOrder = shuffleOrder(gridSize);
            renderPuzzleBoard();
        };
        raster.src = off.toDataURL('image/png');
    };
    img.src = assetUrl;
}

document.addEventListener('DOMContentLoaded', () => {
    puzzleChibi = EductiveChibi.mount('puzzleChibi', EductiveState.getAvatar(), { state: 'idle' });

    const tplBtns = document.querySelectorAll('.puzzle-tpl-btn');
    tplBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            tplBtns.forEach((b) => { b.classList.remove('btn-sun'); b.classList.add('btn-white'); });
            btn.classList.remove('btn-white');
            btn.classList.add('btn-sun');
            startPuzzle(btn.dataset.asset, gridSize);
            EductiveAudio.sfx.pop();
        });
    });

    const sizeBtns = document.querySelectorAll('.grid-size-btn');
    sizeBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            sizeBtns.forEach((b) => { b.classList.remove('btn-sun'); b.classList.add('btn-white'); });
            btn.classList.remove('btn-white');
            btn.classList.add('btn-sun');
            startPuzzle(currentAsset, parseInt(btn.dataset.size, 10));
            EductiveAudio.sfx.pop();
        });
    });

    document.getElementById('shufflePuzzleBtn').addEventListener('click', () => {
        EductiveAudio.sfx.pop();
        startPuzzle(currentAsset, gridSize);
    });

    if (tplBtns.length > 0) {
        startPuzzle(tplBtns[0].dataset.asset, parseInt(tplBtns[0].dataset.grid || '3', 10));
    }
});
</script>
<?= $this->endSection() ?>
