<?php
require_once dirname(__DIR__) . '/layouts/header.php';

// Helper render (đường dẫn chắc chắn)
$_eh_helper = dirname(__DIR__, 2) . '/helpers/lesson_content.php';
if (!is_file($_eh_helper)) {
    $_eh_helper = __DIR__ . '/../../helpers/lesson_content.php';
}
if (!is_file($_eh_helper)) {
    die('Missing helper: app/helpers/lesson_content.php — hãy copy file helper vào project.');
}
require_once $_eh_helper;

$lesson        = $data['lesson'] ?? [];
$flashcards    = $data['flashcards'] ?? [];
$questions     = $data['questions'] ?? [];
$courseLessons  = $data['courseLessons'] ?? [];
$loggedIn       = !empty($data['logged_in']) || !empty($_SESSION['user_id']);
$isFree         = !empty($data['is_free']);
$isCompleted    = !empty($data['is_completed']);
$lessonProgress = $data['lesson_progress'] ?? [];
$quizResult     = $data['quiz_result'] ?? null;
$quizReview     = $data['quiz_review'] ?? [];
$courseId       = (int)($lesson['course_id'] ?? 0);
$currentId      = (int)($lesson['id'] ?? 0);

list($bodyText, $answerLabel, $answerText) = eh_split_answers($lesson['content'] ?? '');
$bodyText    = $bodyText ?? '';
$answerLabel = $answerLabel ?? 'Answer';
$answerText  = $answerText ?? '';
$answerId    = 'ans-' . $currentId;
$skill       = eh_lesson_skill($lesson);
$partialFile = __DIR__ . '/partials/' . $skill . '.php';
if (!is_file($partialFile)) {
    $partialFile = __DIR__ . '/partials/default.php';
}
?>
<style>

.lesson-layout { max-width: 1280px; }
.lesson-layout > .row { --bs-gutter-x: 1.25rem; }
.lesson-main { min-width: 0; }
.lesson-side-col { max-width: 280px; }
@media (min-width: 992px) {
  .lesson-side-col { flex: 0 0 260px; width: 260px; max-width: 260px; }
  .lesson-main { flex: 1 1 auto; width: auto; max-width: calc(100% - 260px - 1.25rem); }
}
.lesson-side { position: sticky; top: 5.5rem; }
.lesson-side .card { border: 1px solid #e2e8f0; }
.lesson-side .list-group-item {
  padding-left: .75rem; padding-right: .65rem;
  font-size: .88rem;
}
.lesson-side .list-group-item { border-left: 3px solid transparent; }
.lesson-side .list-group-item.active-lesson {
  border-left-color: #0d9488; background: #f0fdfa; font-weight: 600;
}
.lesson-side .list-group-item.locked-item { opacity: .65; }
.lesson-body { line-height: 1.8; font-size: 1.05rem; color: #1e293b; }
.lesson-body strong { color: #0f766e; }
.lesson-body .ex-num { font-weight: 700; color: #0f766e; margin-right: .15rem; }
.badge-free { background: #ccfbf1; color: #0f766e; font-weight: 600; }

.hero-illust {
  border-radius: 1.25rem;
  overflow: hidden;
  background: #f8fafc;
  margin: 1rem 0 1.75rem;
  border: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 200px;
  max-height: 360px;
  padding: .5rem;
}
.hero-illust img {
  width: 100%;
  height: auto;
  max-height: 340px;
  object-fit: contain; /* hiện hết ảnh, không cắt */
  display: block;
}
.hero-illust .hero-placeholder {
  height: 160px;
  display: flex; align-items: center; justify-content: center;
  flex-direction: column; gap: .35rem;
  font-size: 2.5rem; color: #cbd5e1;
}
.hero-illust .hero-placeholder small {
  font-size: .75rem; color: #94a3b8; font-weight: 500;
}

/* Word list 3 cột */
.word-list-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  border: 1px solid #e2e8f0;
  border-radius: 1rem;
  overflow: hidden;
  background: #fff;
  margin-bottom: 1.75rem;
  box-shadow: 0 1px 2px rgba(15,23,42,.03);
}
.word-list-table th {
  text-align: left;
  font-size: .7rem;
  text-transform: uppercase;
  letter-spacing: .06em;
  color: #64748b;
  background: #f8fafc;
  padding: .75rem 1rem;
  border-bottom: 1px solid #e2e8f0;
  font-weight: 700;
}
.word-list-table td {
  padding: .7rem 1rem;
  border-bottom: 1px solid #f1f5f9;
  vertical-align: middle;
}
.word-list-table tr:last-child td { border-bottom: 0; }
.word-list-table tr:hover td { background: #f8fafc; }
.word-list-table .wl-word { font-weight: 700; color: #0f172a; }
.word-list-table .wl-ipa {
  color: #64748b;
  font-family: Georgia, 'Times New Roman', serif;
  font-style: italic;
  font-size: .92rem;
}
.word-list-table .wl-mean { color: #475569; }

/* Flashcard — giao diện chuyên nghiệp */
.fc-card {
  --fc-border: #e2e8f0;
  --fc-bg: #ffffff;
  --fc-accent: #0f766e;
  border-radius: 1rem;
  border: 1px solid var(--fc-border);
  background: var(--fc-bg);
  box-shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 4px 12px rgba(15, 23, 42, .04);
  transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
  cursor: pointer;
  height: 100%;
  min-height: 128px;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 1.35rem 1.1rem 1.2rem;
  user-select: none;
}
.fc-card::before {
  content: '';
  position: absolute;
  left: 0; top: 12px; bottom: 12px;
  width: 3px;
  border-radius: 0 3px 3px 0;
  background: #14b8a6;
  opacity: .85;
}
.fc-card:hover {
  transform: translateY(-3px);
  border-color: #cbd5e1;
  box-shadow: 0 4px 6px rgba(15, 23, 42, .04), 0 12px 24px rgba(15, 23, 42, .08);
}
.fc-card.is-flipped {
  background: #f8fafc;
  border-color: #99f6e4;
}
.fc-card.is-flipped::before {
  background: #0d9488;
}
.fc-card .fc-front {
  color: #0f172a;
  font-weight: 700;
  font-size: 1.15rem;
  letter-spacing: -.02em;
  line-height: 1.3;
}
.fc-card .fc-back {
  display: none;
  color: #0f766e;
  font-size: 1.02rem;
  font-weight: 600;
  line-height: 1.4;
}
.fc-card.is-flipped .fc-front { display: none; }
.fc-card.is-flipped .fc-back { display: block; }
.fc-card .fc-hint {
  font-size: .58rem;
  color: #94a3b8;
  position: absolute;
  top: 10px;
  right: 12px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: .08em;
}
.fc-card.is-flipped .fc-hint::after { content: none; }
.fc-card.is-flipped .fc-hint { color: #14b8a6; }

.answer-box {
  border: 1px dashed #99f6e4; border-radius: 1rem; background: #f0fdfa; overflow: hidden;
}
.answer-toggle {
  display: flex; align-items: center; justify-content: space-between;
  width: 100%; border: 0; background: transparent;
  padding: .85rem 1.15rem; font-weight: 700; color: #0f766e; text-align: left;
}
.answer-toggle:hover { background: #ccfbf1; }
.answer-toggle .chev { transition: transform .2s; }
.answer-toggle[aria-expanded="true"] .chev { transform: rotate(180deg); }
.answer-body {
  padding: 0 1.15rem 1.1rem; border-top: 1px dashed #99f6e4; color: #134e4a; line-height: 1.7;
}
.section-title {
  font-weight: 800; font-size: .8rem; letter-spacing: .04em; text-transform: uppercase;
  color: #0f766e; margin-bottom: .75rem;
}

/* ========== Khung ngữ pháp / nội dung bài ========== */
.lesson-body {
  display: flex;
  flex-direction: column;
  gap: .85rem;
}
.content-lead {
  margin: 0 0 .25rem;
  color: #64748b;
  font-size: .98rem;
  line-height: 1.7;
}
.content-box {
  border-radius: 14px;
  border: 1px solid #e2e8f0;
  background: #fff;
  overflow: hidden;
  box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
  position: relative;
}
.content-box::before {
  content: '';
  position: absolute;
  left: 0; top: 0; bottom: 0;
  width: 4px;
  background: #94a3b8;
}
.content-box-title {
  font-weight: 800;
  font-size: .78rem;
  letter-spacing: .06em;
  text-transform: uppercase;
  padding: .7rem 1.1rem .7rem 1.25rem;
  border-bottom: 1px solid #f1f5f9;
  background: #f8fafc;
  color: #334155;
  display: flex;
  align-items: center;
  gap: .5rem;
}
.content-box-body {
  padding: 1.05rem 1.25rem 1.15rem 1.35rem;
  line-height: 1.85;
  color: #1e293b;
  font-size: 1.08rem;
}
.content-box-body .ex-num {
  font-weight: 700;
  color: #0f766e;
  margin-right: .2rem;
}

/* Form / Affirmative — cyan */
.content-box.box-form { border-color: #67e8f9; background: #ecfeff; box-shadow: 0 2px 8px rgba(6,182,212,.08); }
.content-box.box-form::before { background: #0891b2; width: 5px; }
.content-box.box-form .content-box-title {
  background: linear-gradient(90deg, #ecfeff, #f0fdff);
  color: #0e7490;
  border-bottom-color: #cffafe;
}

/* Negative — rose */
.content-box.box-neg { border-color: #fecdd3; background: #fff1f2; }
.content-box.box-neg::before { background: #e11d48; }
.content-box.box-neg .content-box-title {
  background: linear-gradient(90deg, #fff1f2, #fff);
  color: #be123c;
  border-bottom-color: #fecdd3;
}

/* Questions — indigo */
.content-box.box-q { border-color: #c7d2fe; background: #eef2ff; }
.content-box.box-q::before { background: #4f46e5; }
.content-box.box-q .content-box-title {
  background: linear-gradient(90deg, #eef2ff, #fff);
  color: #3730a3;
  border-bottom-color: #c7d2fe;
}

/* Signal words — amber */
.content-box.box-signal { border-color: #fde68a; background: #fffbeb; }
.content-box.box-signal::before { background: #f59e0b; }
.content-box.box-signal .content-box-title {
  background: linear-gradient(90deg, #fffbeb, #fff);
  color: #b45309;
  border-bottom-color: #fde68a;
}

/* Use / Usage — green */
.content-box.box-use { border-color: #bbf7d0; background: #f0fdf4; }
.content-box.box-use::before { background: #16a34a; }
.content-box.box-use .content-box-title {
  background: linear-gradient(90deg, #f0fdf4, #fff);
  color: #15803d;
  border-bottom-color: #bbf7d0;
}

/* Examples — teal */
.content-box.box-ex { border-color: #99f6e4; background: #f0fdfa; }
.content-box.box-ex::before { background: #0d9488; }
.content-box.box-ex .content-box-title {
  background: linear-gradient(90deg, #f0fdfa, #fff);
  color: #0f766e;
  border-bottom-color: #99f6e4;
}

/* Practice — trung tính (không màu nổi) */
.content-box.box-practice {
  border-color: #e2e8f0;
  background: #fff;
}
.content-box.box-practice::before { background: #94a3b8; }
.content-box.box-practice .content-box-title {
  background: #f8fafc;
  color: #475569;
  border-bottom-color: #e2e8f0;
}

/* Note / default */
.content-box.box-note::before,
.content-box.box-default::before { background: #64748b; }
.content-box.box-note .content-box-title,
.content-box.box-default .content-box-title {
  background: #f8fafc;
  color: #475569;
}

@media (max-width: 576px) {
  .content-box-title { font-size: .72rem; padding: .6rem .9rem .6rem 1rem; }
  .content-box-body { padding: .8rem .95rem .9rem 1rem; font-size: .98rem; }
}


.skill-banner {
  display: inline-flex; align-items: center;
  font-size: .8rem; font-weight: 600;
  padding: .4rem .85rem; border-radius: 999px;
  border: 1px solid #e2e8f0; background: #f8fafc; color: #475569;
}
.skill-grammar { background: #ecfeff; border-color: #a5f3fc; color: #0e7490; }
.skill-reading { background: #eef2ff; border-color: #c7d2fe; color: #3730a3; }
.skill-writing { background: #fdf4ff; border-color: #e9d5ff; color: #6b21a8; }
.skill-listening { background: #fff7ed; border-color: #fed7aa; color: #c2410c; }
.skill-speaking { background: #f0fdf4; border-color: #bbf7d0; color: #15803d; }
.content-box.box-passage {
  border-color: #c7d2fe; background: #f8fafc;
}
.content-box.box-passage::before { background: #4f46e5; width: 5px; }
.content-box.box-passage .content-box-title {
  background: linear-gradient(90deg, #eef2ff, #fff);
  color: #3730a3; border-bottom-color: #c7d2fe;
}
.lesson-reading .content-box.box-passage .content-box-body {
  font-size: 1.08rem; line-height: 1.85;
}

</style>

<div class="container my-4 pb-5 lesson-layout">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb mb-0">
      <li class="breadcrumb-item"><a href="<?= URLROOT ?>/">Trang chủ</a></li>
      <li class="breadcrumb-item"><a href="<?= URLROOT ?>/course">Khóa học</a></li>
      <li class="breadcrumb-item">
        <a href="<?= URLROOT ?>/course/detail/<?= $courseId ?>">
          <?= htmlspecialchars($lesson['course_title'] ?? 'Khóa học') ?>
        </a>
      </li>
      <li class="breadcrumb-item active"><?= htmlspecialchars($lesson['title'] ?? '') ?></li>
    </ol>
  </nav>

  <div class="row g-4">
    <div class="col-lg lesson-main">
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 p-md-5">
          <div class="d-flex flex-wrap gap-2 mb-3">
            <?php if (!empty($lesson['level'])): ?>
              <span class="badge bg-secondary"><?= htmlspecialchars($lesson['level']) ?></span>
            <?php endif; ?>
            <?php if (!empty($lesson['skill'])): ?>
              <span class="badge" style="background:#e0f2fe;color:#0369a1"><?= htmlspecialchars($lesson['skill']) ?></span>
            <?php endif; ?>
            <?php if ($isFree): ?>
              <span class="badge badge-free"><i class="bi bi-unlock me-1"></i>Miễn phí</span>
            <?php else: ?>
              <span class="badge bg-primary"><i class="bi bi-person-check me-1"></i>Đã mở</span>
            <?php endif; ?>
            <?php if ($isCompleted): ?>
              <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Đã hoàn thành</span>
            <?php endif; ?>
          </div>

          <h1 class="h3 fw-bold mb-2"><?= htmlspecialchars($lesson['title'] ?? '') ?></h1>
          <p class="text-muted small mb-3">
            <i class="bi bi-journal-bookmark me-1"></i>
            <?= htmlspecialchars($lesson['course_title'] ?? '') ?>
          </p>

          <?php if ($isFree && !$loggedIn): ?>
            <div class="alert alert-success border-0 py-2 small mb-3">
              <i class="bi bi-unlock-fill me-1"></i>
              Bài học <strong>miễn phí</strong> — bạn đang xem với tư cách khách.
              <a href="<?= URLROOT ?>/auth/login" class="alert-link">Đăng nhập</a> để lưu tiến độ.
            </div>
          <?php endif; ?>

          <?php
          // ===== NỘI DUNG THEO SKILL =====
          require $partialFile;
          ?>
        </div>
      </div>

      <?php if (!empty($questions)): ?>
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
              <h5 class="fw-bold mb-1"><i class="bi bi-question-circle me-2" style="color:#0d9488"></i>Quiz ôn tập</h5>
              <small class="text-muted">Chọn đáp án rồi nộp bài. Kết quả được lưu vào lịch sử học tập.</small>
            </div>
            <?php if ($quizResult !== null): ?>
              <span class="badge bg-primary fs-6"><?= number_format((float)$quizResult['percent'], 0) ?>%</span>
            <?php endif; ?>
          </div>

          <?php if ($quizResult !== null): ?>
            <div class="alert <?= $quizResult['percent'] >= 70 ? 'alert-success' : 'alert-warning' ?> rounded-3">
              Bạn đúng <strong><?= (int)$quizResult['right'] ?>/<?= (int)$quizResult['total'] ?></strong> câu
              (<?= number_format((float)$quizResult['percent'], 0) ?>%).
              Bài học đã được đánh dấu hoàn thành.
            </div>
          <?php endif; ?>

          <form method="post" action="<?= URLROOT ?>/course/lesson/<?= $currentId ?>">
            <input type="hidden" name="action" value="submit_lesson_quiz">

            <?php foreach ($questions as $i => $q):
              $qid = (int)$q['id'];
              $rev = $quizReview[$qid] ?? null;
            ?>
              <div class="border rounded-3 p-3 mb-3 bg-white">
                <div class="fw-semibold mb-3"><?= ($i + 1) ?>. <?= htmlspecialchars($q['question_text'] ?? '') ?></div>

                <?php foreach (['A' => 'option_a', 'B' => 'option_b', 'C' => 'option_c', 'D' => 'option_d'] as $L => $col):
                  if (empty($q[$col])) continue;
                  $inputId = 'lesson_q' . $qid . '_' . $L;
                  $checked = $rev && (($rev['user'] ?? '') === $L);
                  $labelClass = '';
                  if ($rev) {
                    if (($rev['correct'] ?? '') === $L) {
                      $labelClass = 'text-success fw-bold';
                    } elseif ($checked && !($rev['ok'] ?? false)) {
                      $labelClass = 'text-danger';
                    }
                  }
                ?>
                  <div class="form-check mb-2">
                    <input class="form-check-input"
                           type="radio"
                           name="answers[<?= $qid ?>]"
                           value="<?= $L ?>"
                           id="<?= $inputId ?>"
                           <?= $checked ? 'checked' : '' ?>
                           <?= $quizResult !== null ? 'disabled' : '' ?>
                           required>
                    <label class="form-check-label <?= $labelClass ?>" for="<?= $inputId ?>">
                      <strong><?= $L ?>.</strong> <?= htmlspecialchars($q[$col]) ?>
                    </label>
                  </div>
                <?php endforeach; ?>

                <?php if ($rev): ?>
                  <div class="small mt-2 <?= $rev['ok'] ? 'text-success' : 'text-danger' ?>">
                    <?php if ($rev['ok']): ?>
                      <i class="bi bi-check-circle me-1"></i>Chính xác.
                    <?php else: ?>
                      <i class="bi bi-x-circle me-1"></i>
                      Đáp án đúng: <strong><?= htmlspecialchars($rev['correct']) ?></strong>
                    <?php endif; ?>
                    <?php if (!empty($rev['explanation'])): ?>
                      <div class="text-muted mt-1"><?= htmlspecialchars($rev['explanation']) ?></div>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>

            <?php if ($quizResult === null): ?>
              <?php if ($loggedIn): ?>
                <button type="submit" class="btn btn-success">
                  <i class="bi bi-send me-1"></i>Nộp quiz
                </button>
              <?php else: ?>
                <a href="<?= URLROOT ?>/auth/login" class="btn btn-primary">Đăng nhập để làm quiz</a>
              <?php endif; ?>
            <?php endif; ?>
          </form>
        </div>
      </div>
      <?php endif; ?>

      <?php if ($loggedIn): ?>
      <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div>
            <div class="fw-bold"><?= $isCompleted ? 'Bạn đã hoàn thành bài này' : 'Hoàn thành nội dung bài học?' ?></div>
            <small class="text-muted">Đánh dấu hoàn thành để hệ thống tự tính % khóa học.</small>
          </div>
          <?php if (!$isCompleted): ?>
          <form method="post" action="<?= URLROOT ?>/course/lesson/<?= $currentId ?>" class="m-0">
            <input type="hidden" name="action" value="complete_lesson">
            <button type="submit" class="btn btn-outline-success">
              <i class="bi bi-check2-circle me-1"></i>Đánh dấu hoàn thành
            </button>
          </form>
          <?php else: ?>
            <span class="badge bg-success fs-6"><i class="bi bi-check-circle-fill me-1"></i>Hoàn thành</span>
          <?php endif; ?>
        </div>
      </div>
      <?php else: ?>
      <div class="alert alert-info rounded-4">
        <a href="<?= URLROOT ?>/auth/login" class="alert-link">Đăng nhập</a> để lưu tiến độ bài học.
      </div>
      <?php endif; ?>

      <div class="d-flex flex-wrap gap-2 mt-2">
        <a href="<?= URLROOT ?>/course/detail/<?= $courseId ?>" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i>Quay lại khóa học
        </a>
        <?php
        $next = null;
        foreach ($courseLessons as $idx => $ls) {
            if ((int)$ls['id'] === $currentId) {
                $next = $courseLessons[$idx + 1] ?? null;
                break;
            }
        }
        if ($next):
            $canNext = empty($next['is_locked']) || $loggedIn;
            $nextHref = $canNext ? URLROOT . '/course/lesson/' . (int)$next['id'] : URLROOT . '/auth/login';
        ?>
        <a href="<?= $nextHref ?>" class="btn btn-success">Bài tiếp theo <i class="bi bi-arrow-right ms-1"></i></a>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-lg-auto lesson-side-col">
      <div class="lesson-side">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
          <div class="card-header bg-white border-0 pt-3 pb-2 px-3">
            <h6 class="fw-bold mb-0">
              <i class="bi bi-list-ul me-1" style="color:#0d9488"></i>
              Bài trong khóa
              <span class="text-muted fw-normal">(<?= count($courseLessons) ?>)</span>
            </h6>
          </div>
          <div class="list-group list-group-flush">
            <?php if (empty($courseLessons)): ?>
              <div class="list-group-item text-muted small">Chưa có bài học khác.</div>
            <?php else: foreach ($courseLessons as $i => $ls):
                $lid = (int)$ls['id'];
                $locked = !empty($ls['is_locked']);
                $canOpen = !$locked || $loggedIn;
                $isCurrent = ($lid === $currentId);
                $done = (($lessonProgress[$lid] ?? '') === 'completed');
                $href = $canOpen ? URLROOT . '/course/lesson/' . $lid : URLROOT . '/auth/login';
            ?>
              <a href="<?= $href ?>"
                 class="list-group-item list-group-item-action d-flex align-items-center gap-2 py-2 px-3
                        <?= $isCurrent ? 'active-lesson' : '' ?>
                        <?= $locked && !$loggedIn ? 'locked-item' : '' ?>">
                <span class="badge rounded-pill bg-light text-dark border" style="min-width:1.75rem"><?= $i + 1 ?></span>
                <span class="flex-grow-1 text-truncate small"><?= htmlspecialchars($ls['title'] ?? '') ?></span>
                <?php if ($done): ?><i class="bi bi-check-circle-fill text-success"></i>
                <?php elseif ($isCurrent): ?><i class="bi bi-play-fill text-success"></i>
                <?php elseif ($locked && !$loggedIn): ?><i class="bi bi-lock-fill text-muted small"></i>
                <?php elseif (!$locked): ?><span class="badge badge-free" style="font-size:.65rem">Free</span>
                <?php endif; ?>
              </a>
            <?php endforeach; endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
