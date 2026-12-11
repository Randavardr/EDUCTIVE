<?= $this->extend('layouts/kids') ?>

<?= $this->section('content') ?>
<div class="kid-card page-header-card">
    <div>
        <h1 style="margin:0;color:var(--accent-sky);font-size:clamp(1.3rem, 2.8vw, 1.75rem);">🎨 Kustomisasi Karakter Chibi</h1>
        <p class="muted-copy" style="margin:4px 0 0;font-size:0.92rem;">
            Atur gaya rambut, baju, celana, sepatu, topi, dan warna sesuai pilihanmu. Gaya hanya aktif selama sesi bermain ini.
        </p>
    </div>
    <div class="page-header-actions">
        <button type="button" id="openGenderModalBtn" class="btn-kid btn-white btn-sm">👦👧 Laki-laki / Perempuan</button>
        <button type="button" id="resetAvatarBtn" class="btn-kid btn-white btn-sm">🔄 Reset Gaya</button>
        <a href="<?= site_url('/') ?>" class="btn-kid btn-white btn-sm">🏠 Beranda</a>
    </div>
</div>

<div class="mobile-guide-strip" role="note">
    <span>📱 <strong>Tips HP / iPhone:</strong> Ketuk pilihan item di bawah untuk langsung melihat perubahannya pada pratinjau karakter.</span>
</div>

<div class="studio-layout">
    <!-- Live Preview Card -->
    <div class="kid-card studio-preview-card">
        <div class="chibi-play-meadow" style="min-height:175px;">
            <canvas id="studioChibiCanvas" width="96" height="112" class="pixelated studio-chibi-canvas"></canvas>
        </div>

        <div class="gender-toggle-row" role="group" aria-label="Pilihan Karakter Laki-laki atau Perempuan">
            <button type="button" class="btn-kid btn-white btn-sm gender-quick-btn" data-gender="boy">👦 Laki-laki</button>
            <button type="button" class="btn-kid btn-white btn-sm gender-quick-btn" data-gender="girl">👧 Perempuan</button>
        </div>

        <div style="display:flex;gap:6px;justify-content:center;margin-top:10px;flex-wrap:wrap;">
            <button type="button" class="btn-kid btn-white btn-sm" id="poseIdleBtn">😊 Diam</button>
            <button type="button" class="btn-kid btn-white btn-sm" id="poseWalkBtn">🚶 Jalan</button>
            <button type="button" class="btn-kid btn-white btn-sm" id="poseJumpBtn">⭐ Lompat</button>
        </div>

        <div style="margin-top:14px;text-align:left;">
            <strong style="display:block;margin-bottom:6px;font-size:0.88rem;">Warna Kulit:</strong>
            <div class="swatch-row">
                <?php foreach ($skinTones as $tone): ?>
                <button
                    type="button"
                    class="swatch-circle skin-btn"
                    style="background:<?= esc($tone['hex']) ?>;"
                    title="<?= esc($tone['name']) ?>"
                    aria-label="Warna kulit <?= esc($tone['name']) ?>"
                    data-skin="<?= esc($tone['hex']) ?>"
                ></button>
                <?php endforeach; ?>
            </div>
        </div>

        <div style="margin-top:12px;text-align:left;">
            <strong style="display:block;margin-bottom:6px;font-size:0.88rem;">Warna Rambut:</strong>
            <div class="swatch-row">
                <?php foreach ($hairColors as $hair): ?>
                <button
                    type="button"
                    class="swatch-circle hair-color-btn"
                    style="background:<?= esc($hair['hex']) ?>;"
                    title="<?= esc($hair['name']) ?>"
                    aria-label="Warna rambut <?= esc($hair['name']) ?>"
                    data-hair-color="<?= esc($hair['hex']) ?>"
                ></button>
                <?php endforeach; ?>
            </div>
        </div>

        <button type="button" id="saveAndGoBtn" class="btn-kid btn-mint" style="width:100%;margin-top:15px;">
            🎮 Masuk Room Permainan ➜
        </button>
        <div id="saveAvatarStatus" style="margin-top:8px;font-weight:800;font-size:0.88rem;color:var(--accent-mint);min-height:18px;" aria-live="polite"></div>
    </div>

    <!-- Wardrobe Tabs (includes Rambut!) -->
    <div class="kid-card">
        <div class="tab-pills" role="tablist" aria-label="Kategori Kustomisasi Chibi">
            <button type="button" class="tab-pill active" data-tab="hair" role="tab" aria-selected="true">💇 Rambut (<?= count($items['hair']) ?>)</button>
            <button type="button" class="tab-pill" data-tab="shirt" role="tab" aria-selected="false">👕 Baju (<?= count($items['shirt']) ?>)</button>
            <button type="button" class="tab-pill" data-tab="pants" role="tab" aria-selected="false">👖 Celana (<?= count($items['pants']) ?>)</button>
            <button type="button" class="tab-pill" data-tab="shoes" role="tab" aria-selected="false">👟 Sepatu (<?= count($items['shoes']) ?>)</button>
            <button type="button" class="tab-pill" data-tab="hat" role="tab" aria-selected="false">🎩 Topi (<?= count($items['hat']) ?>)</button>
        </div>

        <?php
        $categoryLabels = [
            'hair'  => 'Pilih Gaya Rambut',
            'shirt' => 'Pilih Baju Favoritmu',
            'pants' => 'Pilih Celana atau Rok',
            'shoes' => 'Pilih Sepatu Nyaman',
            'hat'   => 'Pilih Topi atau Aksesori',
        ];
        ?>

        <?php foreach (['hair', 'shirt', 'pants', 'shoes', 'hat'] as $category): ?>
        <div class="wardrobe-panel" data-panel="<?= esc($category) ?>" style="<?= $category === 'hair' ? '' : 'display:none;' ?>">
            <h2 style="margin:0 0 12px;font-size:1.15rem;"><?= esc($categoryLabels[$category]) ?></h2>
            <div class="item-grid">
                <?php foreach ($items[$category] as $item): ?>
                <button
                    type="button"
                    class="item-choice avatar-item-btn"
                    data-category="<?= esc($category) ?>"
                    data-code="<?= esc($item['code']) ?>"
                >
                    <canvas
                        class="pixelated item-mini-preview"
                        width="96"
                        height="112"
                        data-preview-cat="<?= esc($category) ?>"
                        data-preview-code="<?= esc($item['code']) ?>"
                    ></canvas>
                    <strong style="font-size:0.84rem;line-height:1.2;"><?= esc($item['name']) ?></strong>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Boy / Girl Character Question Popup -->
<div class="celebrate-overlay" id="genderModalOverlay" role="dialog" aria-modal="true" aria-labelledby="genderModalTitle">
    <div class="celebrate-box notice-box">
        <div style="font-size:2rem;margin-bottom:4px;" aria-hidden="true">✨</div>
        <h2 id="genderModalTitle" class="modal-title-primary">Pilih Karakter Chibimu</h2>
        <p class="modal-body-text" style="margin-bottom:8px;">
            Kamu ingin membuat karakter chibi <strong>Laki-laki</strong> atau <strong>Perempuan</strong>? Setelah memilih, kamu tetap bebas mengganti rambut dan bajunya!
        </p>

        <div class="gender-popup-grid">
            <button type="button" class="gender-choice-card boy" id="chooseBoyBtn">
                <canvas id="previewBoyCanvas" width="96" height="112" class="pixelated" style="width:76px;height:89px;"></canvas>
                <span>👦 Laki-laki</span>
            </button>
            <button type="button" class="gender-choice-card girl" id="chooseGirlBtn">
                <canvas id="previewGirlCanvas" width="96" height="112" class="pixelated" style="width:76px;height:89px;"></canvas>
                <span>👧 Perempuan</span>
            </button>
        </div>

        <button type="button" class="btn-kid btn-white btn-sm" id="closeGenderModalBtn" style="margin-top:6px;">
            Atur Sendiri Nanti
        </button>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const GENDER_PRESETS = <?= json_encode($genderPresets) ?>;

document.addEventListener('DOMContentLoaded', () => {
    let avatarDraft = Object.assign({}, EductiveState.getAvatar());
    const studioChibi = EductiveChibi.mount('studioChibiCanvas', avatarDraft, {
        state: 'idle',
        roam: true,
    });

    function fieldForCategory(cat) {
        return cat === 'hair' ? 'hair_style' : cat + '_code';
    }

    function syncActiveButtons() {
        ['hair', 'hat', 'shirt', 'pants', 'shoes'].forEach((cat) => {
            const currentCode = avatarDraft[fieldForCategory(cat)];
            document.querySelectorAll(`.avatar-item-btn[data-category="${cat}"]`).forEach((btn) => {
                btn.classList.toggle('active', btn.dataset.code === currentCode);
            });
        });

        document.querySelectorAll('.gender-quick-btn').forEach((btn) => {
            const active = btn.dataset.gender === avatarDraft.gender;
            btn.classList.toggle('btn-primary', active);
            btn.classList.toggle('btn-white', !active);
        });

        document.querySelectorAll('.skin-btn').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.skin.toUpperCase() === (avatarDraft.skin_tone || '').toUpperCase());
        });

        document.querySelectorAll('.hair-color-btn').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.hairColor.toUpperCase() === (avatarDraft.hair_color || '').toUpperCase());
        });
    }

    function renderMiniPreviews() {
        document.querySelectorAll('.item-mini-preview').forEach((c) => {
            const cat = c.dataset.previewCat;
            const code = c.dataset.previewCode;
            EductiveChibi.drawStatic(c, {
                gender:     avatarDraft.gender || 'boy',
                hair_style: cat === 'hair'  ? code : avatarDraft.hair_style,
                hat_code:   cat === 'hat'   ? code : avatarDraft.hat_code,
                shirt_code: cat === 'shirt' ? code : avatarDraft.shirt_code,
                pants_code: cat === 'pants' ? code : avatarDraft.pants_code,
                shoes_code: cat === 'shoes' ? code : avatarDraft.shoes_code,
                skin_tone:  avatarDraft.skin_tone || '#FFD4B2',
                hair_color: avatarDraft.hair_color || '#3B2F2F',
            });
        });
    }

    function applyGenderPreset(gender) {
        const preset = GENDER_PRESETS[gender];
        if (!preset) return;
        avatarDraft.gender = gender;
        avatarDraft.hair_style = preset.hair_style;
        avatarDraft.shirt_code = preset.shirt_code;
        avatarDraft.pants_code = preset.pants_code;
        avatarDraft.shoes_code = preset.shoes_code;
        avatarDraft.hat_code = preset.hat_code;
        EductiveState.saveAvatar(avatarDraft, true);
        syncActiveButtons();
        renderMiniPreviews();
        studioChibi.setConfig(avatarDraft);
        studioChibi.celebrate(900);
        window.refreshTopbarState();
    }

    syncActiveButtons();
    renderMiniPreviews();

    // Render Boy & Girl Previews inside popup
    const boyCanvas = document.getElementById('previewBoyCanvas');
    const girlCanvas = document.getElementById('previewGirlCanvas');
    if (boyCanvas && GENDER_PRESETS.boy) {
        EductiveChibi.drawStatic(boyCanvas, Object.assign({}, avatarDraft, GENDER_PRESETS.boy, { gender: 'boy' }));
    }
    if (girlCanvas && GENDER_PRESETS.girl) {
        EductiveChibi.drawStatic(girlCanvas, Object.assign({}, avatarDraft, GENDER_PRESETS.girl, { gender: 'girl' }));
    }

    const genderModal = document.getElementById('genderModalOverlay');
    const openGenderModal = () => genderModal.classList.add('show');
    const closeGenderModal = () => genderModal.classList.remove('show');

    if (!EductiveState.get().genderChosen) {
        openGenderModal();
    }

    document.getElementById('openGenderModalBtn').addEventListener('click', () => {
        EductiveAudio.sfx.pop();
        openGenderModal();
    });

    document.getElementById('chooseBoyBtn').addEventListener('click', () => {
        EductiveAudio.sfx.pop();
        applyGenderPreset('boy');
        closeGenderModal();
    });

    document.getElementById('chooseGirlBtn').addEventListener('click', () => {
        EductiveAudio.sfx.pop();
        applyGenderPreset('girl');
        closeGenderModal();
    });

    document.getElementById('closeGenderModalBtn').addEventListener('click', () => {
        EductiveState.markGenderChosen(avatarDraft.gender);
        closeGenderModal();
    });

    document.querySelectorAll('.gender-quick-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            EductiveAudio.sfx.pop();
            applyGenderPreset(btn.dataset.gender);
        });
    });

    document.getElementById('poseIdleBtn').addEventListener('click', () => studioChibi.setState('idle'));
    document.getElementById('poseWalkBtn').addEventListener('click', () => studioChibi.setState('walk'));
    document.getElementById('poseJumpBtn').addEventListener('click', () => studioChibi.setState('jump'));

    // Tab switching
    document.querySelectorAll('.tab-pill').forEach((tab) => {
        tab.addEventListener('click', () => {
            EductiveAudio.sfx.pop();
            document.querySelectorAll('.tab-pill').forEach((t) => {
                t.classList.remove('active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('active');
            tab.setAttribute('aria-selected', 'true');
            const target = tab.dataset.tab;
            document.querySelectorAll('.wardrobe-panel').forEach((p) => {
                p.style.display = p.dataset.panel === target ? '' : 'none';
            });
        });
    });

    // Item selection (hair, shirt, pants, shoes, hat)
    document.querySelectorAll('.avatar-item-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.category;
            avatarDraft[fieldForCategory(cat)] = btn.dataset.code;
            syncActiveButtons();
            renderMiniPreviews();
            studioChibi.setConfig(avatarDraft);
            studioChibi.celebrate(850);
            EductiveState.saveAvatar(avatarDraft, true);
            window.refreshTopbarState();
            EductiveAudio.sfx.pop();
        });
    });

    // Skin tone selection
    document.querySelectorAll('.skin-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            avatarDraft.skin_tone = btn.dataset.skin;
            syncActiveButtons();
            renderMiniPreviews();
            studioChibi.setConfig(avatarDraft);
            EductiveState.saveAvatar(avatarDraft, true);
            window.refreshTopbarState();
            EductiveAudio.sfx.pop();
        });
    });

    // Hair color selection
    document.querySelectorAll('.hair-color-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            avatarDraft.hair_color = btn.dataset.hairColor;
            syncActiveButtons();
            renderMiniPreviews();
            studioChibi.setConfig(avatarDraft);
            EductiveState.saveAvatar(avatarDraft, true);
            window.refreshTopbarState();
            EductiveAudio.sfx.pop();
        });
    });

    // Reset avatar
    document.getElementById('resetAvatarBtn').addEventListener('click', () => {
        const fresh = EductiveState.resetAvatar();
        avatarDraft = Object.assign({}, fresh.avatar);
        syncActiveButtons();
        renderMiniPreviews();
        studioChibi.setConfig(avatarDraft);
        window.refreshTopbarState();
        EductiveAudio.sfx.pop();
        document.getElementById('saveAvatarStatus').textContent = '🔄 Gaya karakter dikembalikan ke awal.';
        openGenderModal();
    });

    // Confirm and enter game room
    document.getElementById('saveAndGoBtn').addEventListener('click', () => {
        EductiveState.saveAvatar(avatarDraft, true);
        window.refreshTopbarState();
        studioChibi.celebrate(1000);
        EductiveAudio.sfx.win();
        document.getElementById('saveAvatarStatus').textContent = '✨ Gaya siap! Menuju Room Permainan...';
        setTimeout(() => {
            window.location.href = '<?= site_url('room') ?>';
        }, 420);
    });
});
</script>
<?= $this->endSection() ?>
