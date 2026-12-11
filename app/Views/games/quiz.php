<?= $this->extend('layouts/kids') ?>

<?= $this->section('content') ?>
<!-- Level Selection Screen -->
<div id="quizLobby" class="kid-card" style="max-width:780px;margin:0 auto;text-align:center;">
    <div style="display:flex;justify-content:flex-end;">
        <a href="<?= site_url('room') ?>" class="btn-kid btn-white btn-sm">⬅️ Kembali ke Room</a>
    </div>
    <canvas id="quizLobbyChibi" width="96" height="112" class="pixelated hero-chibi-canvas" style="margin:0 auto;"></canvas>
    <h1 style="margin:6px 0;color:var(--accent-sun-text);font-size:clamp(1.4rem, 3vw, 1.85rem);">❓ Kuis Edukasi EDUCTIVE</h1>
    <p class="muted-copy" style="margin:0 0 14px;font-size:0.96rem;">
        Pilih tingkat kesulitan soal tentang kebersihan, sopan santun ruang bersama, dan Kota Pontianak!
    </p>

    <div class="quiz-rule-banner" role="note">
        ⭐ <strong>Aturan Poin:</strong> Jawab benar minimal <strong>3 dari 5 soal</strong> di level pilihanmu untuk memperoleh poin Bintang dan Lencana!
    </div>

    <div class="mobile-guide-strip" style="text-align:left;" role="note">
        <span>📱 <strong>Tips HP / iPhone:</strong> Ketuk pilihan jawaban A, B, C, atau D. Kamu bisa menekan tombol 🔊 Bacakan saat soal tampil.</span>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;">
        <button type="button" class="btn-kid btn-mint start-quiz-btn" data-diff="easy" data-label="Mudah" style="flex-direction:column;padding:16px;min-height:106px;">
            <span style="font-size:1.6rem;">🌱</span>
            <span>Level Mudah</span>
            <small style="font-weight:700;opacity:0.92;">10 Bintang / Jawaban Benar</small>
        </button>
        <button type="button" class="btn-kid btn-sun start-quiz-btn" data-diff="medium" data-label="Sedang" style="flex-direction:column;padding:16px;min-height:106px;">
            <span style="font-size:1.6rem;">🌟</span>
            <span>Level Sedang</span>
            <small style="font-weight:700;opacity:0.92;">15 Bintang / Jawaban Benar</small>
        </button>
        <button type="button" class="btn-kid btn-coral start-quiz-btn" data-diff="hard" data-label="Sulit" style="flex-direction:column;padding:16px;min-height:106px;">
            <span style="font-size:1.6rem;">🚀</span>
            <span>Level Sulit</span>
            <small style="font-weight:700;opacity:0.94;">20 Bintang / Jawaban Benar</small>
        </button>
    </div>
</div>

<!-- Quiz Play Screen -->
<div id="quizPlay" class="kid-card" style="max-width:820px;margin:0 auto;display:none;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <span class="stat-chip" id="quizProgressChip">Soal 1 / 5</span>
            <span class="stat-chip mint">Benar: <span id="quizCorrectChip">0</span> / 3 min.</span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <span class="stat-chip">Calon Poin: <span id="quizLiveScore">0</span> ⭐</span>
            <button type="button" id="readQuestionBtn" class="btn-kid btn-primary btn-sm">🔊 Bacakan</button>
            <button type="button" id="quitQuizBtn" class="btn-kid btn-white btn-sm">⬅️ Pilih Level</button>
        </div>
    </div>

    <div class="quiz-question-box">
        <canvas id="quizPlayChibi" width="96" height="112" class="pixelated helper-chibi-canvas"></canvas>
        <h2 id="quizQuestionText" style="margin:0;font-size:clamp(1.06rem, 2.5vw, 1.28rem);flex:1;min-width:200px;"></h2>
    </div>

    <div class="quiz-options" id="quizOptions"></div>

    <div id="quizFeedback" style="display:none;margin-top:14px;padding:13px 15px;border-radius:15px;font-weight:700;font-size:0.95rem;" aria-live="polite"></div>

    <div style="margin-top:14px;text-align:right;">
        <button type="button" id="nextQuestionBtn" class="btn-kid btn-sun" style="display:none;">
            Soal Berikutnya ➜
        </button>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const QUIZ_BANK = <?= json_encode($quizBank) ?>;
const MIN_PASS_CORRECT = 3;

let quizQuestions = [];
let currentIdx = 0;
let quizScore = 0;
let correctCount = 0;
let currentDiff = 'easy';
let currentDiffLabel = 'Mudah';
let quizPlayChibi = null;

function startQuizLevel(diff, label) {
    currentDiff = diff;
    currentDiffLabel = label || diff;
    const pool = Array.isArray(QUIZ_BANK[diff]) ? [...QUIZ_BANK[diff]] : [];
    quizQuestions = pool.sort(() => Math.random() - 0.5);
    currentIdx = 0;
    quizScore = 0;
    correctCount = 0;
    document.getElementById('quizLiveScore').textContent = '0';
    document.getElementById('quizCorrectChip').textContent = '0';
    document.getElementById('quizLobby').style.display = 'none';
    document.getElementById('quizPlay').style.display = 'block';
    renderQuestion();
}

function renderQuestion() {
    const q = quizQuestions[currentIdx];
    document.getElementById('quizProgressChip').textContent = `Soal ${currentIdx + 1} / ${quizQuestions.length}`;
    document.getElementById('quizQuestionText').textContent = q.question;

    const fb = document.getElementById('quizFeedback');
    fb.style.display = 'none';
    document.getElementById('nextQuestionBtn').style.display = 'none';

    const optsWrap = document.getElementById('quizOptions');
    optsWrap.innerHTML = '';

    Object.entries(q.options).forEach(([letter, text]) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'quiz-opt-btn';
        btn.dataset.letter = letter;
        btn.innerHTML = `<span style="width:34px;height:34px;border-radius:10px;background:var(--accent-sky-soft);color:var(--accent-sky-text);display:inline-flex;align-items:center;justify-content:center;font-weight:800;flex-shrink:0;">${letter}</span><span></span>`;
        btn.querySelector('span:last-child').textContent = text;
        btn.addEventListener('click', () => handleAnswer(letter, btn, q));
        optsWrap.appendChild(btn);
    });
}

function handleAnswer(chosen, btn, q) {
    const allBtns = document.querySelectorAll('.quiz-opt-btn');
    allBtns.forEach((b) => { b.disabled = true; });

    const fb = document.getElementById('quizFeedback');
    fb.style.display = 'block';

    if (chosen === q.correct) {
        btn.classList.add('is-correct');
        correctCount++;
        quizScore += parseInt(q.points || 10, 10);
        document.getElementById('quizLiveScore').textContent = String(quizScore);
        document.getElementById('quizCorrectChip').textContent = String(correctCount);
        fb.style.background = 'var(--accent-mint-soft)';
        fb.style.border = '2px solid var(--accent-mint)';
        fb.style.color = 'var(--accent-mint-text)';
        fb.textContent = '🎉 Wah, tepat sekali! ' + (q.feedback || 'Hebat!');
        EductiveAudio.sfx.correct();
        quizPlayChibi.celebrate(1400);
    } else {
        btn.classList.add('is-wrong');
        allBtns.forEach((b) => {
            if (b.dataset.letter === q.correct) {
                b.classList.add('is-correct');
            }
        });
        fb.style.background = 'var(--accent-sun-soft)';
        fb.style.border = '2px solid var(--accent-sun)';
        fb.style.color = 'var(--accent-sun-text)';
        fb.textContent = `💡 Bagus sudah berani mencoba! Jawaban yang tepat adalah ${q.correct}. ${q.feedback || ''}`;
        EductiveAudio.sfx.pop();
    }

    const nextBtn = document.getElementById('nextQuestionBtn');
    nextBtn.textContent = (currentIdx + 1 < quizQuestions.length) ? 'Soal Berikutnya ➜' : '🌟 Lihat Hasil Kuis!';
    nextBtn.style.display = 'inline-flex';
}

function finishQuiz() {
    if (correctCount < MIN_PASS_CORRECT) {
        EductiveAudio.sfx.wrong();
        window.showEductiveNotice({
            emoji: '🌱',
            title: 'Poin Belum Diperoleh Kali Ini',
            text: `Kamu menjawab ${correctCount} dari ${quizQuestions.length} soal dengan benar di Level ${currentDiffLabel}.`,
            hint: `Untuk memperoleh poin Bintang, kamu perlu menjawab minimal ${MIN_PASS_CORRECT} soal dengan tepat. Kamu sudah berusaha dengan baik, yuk coba lagi!`,
            buttonLabel: '🔄 Coba Lagi',
            showRoomButton: true,
            onClose: () => startQuizLevel(currentDiff, currentDiffLabel),
        });
        return;
    }

    const earned = quizScore;
    const res = EductiveState.recordGameResult('quiz', earned, true);
    window.showEductiveCelebration(
        '🌟 Hasil Kuis Pintarmu!',
        `Keren! Kamu berhasil melewati batas minimal di Level ${currentDiffLabel}.`,
        res.stars,
        res.newBadges,
        () => {
            document.getElementById('quizPlay').style.display = 'none';
            document.getElementById('quizLobby').style.display = 'block';
        },
        [`✅ ${correctCount} / ${quizQuestions.length} Benar`, `⭐ +${earned} Bintang`]
    );
}

document.addEventListener('DOMContentLoaded', () => {
    const avatar = EductiveState.getAvatar();
    EductiveChibi.mount('quizLobbyChibi', avatar, { state: 'idle' });
    quizPlayChibi = EductiveChibi.mount('quizPlayChibi', avatar, { state: 'idle' });

    document.querySelectorAll('.start-quiz-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            EductiveAudio.sfx.pop();
            startQuizLevel(btn.dataset.diff, btn.dataset.label || btn.dataset.diff);
        });
    });

    document.getElementById('quitQuizBtn').addEventListener('click', () => {
        EductiveAudio.stopSpeech();
        document.getElementById('quizPlay').style.display = 'none';
        document.getElementById('quizLobby').style.display = 'block';
    });

    document.getElementById('nextQuestionBtn').addEventListener('click', () => {
        EductiveAudio.stopSpeech();
        if (currentIdx + 1 < quizQuestions.length) {
            currentIdx++;
            renderQuestion();
        } else {
            finishQuiz();
        }
    });

    const readQuestionBtn = document.getElementById('readQuestionBtn');
    readQuestionBtn.addEventListener('click', () => {
        const q = quizQuestions[currentIdx];
        if (!q) return;
        const speechText = `${q.question}. Pilihan A: ${q.options.A}. Pilihan B: ${q.options.B}. Pilihan C: ${q.options.C}. Pilihan D: ${q.options.D}.`;
        EductiveAudio.toggleSpeech(readQuestionBtn, speechText);
    });
});
</script>
<?= $this->endSection() ?>
