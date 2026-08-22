
<?php require_once dirname(__DIR__) . '/layouts/header.php'; ?>
<?php
$questions   = $data['questions'] ?? [];
$score       = $data['score'] ?? null;
$levelResult = $data['level_result'] ?? null;
$review      = $data['review'] ?? [];
$saveError   = $data['save_error'] ?? '';
$timeLimitMin = (int)($data['time_limit_min'] ?? 20);
$remainingSeconds = (int)($data['remaining_seconds'] ?? ($timeLimitMin * 60));
$previousAttempt = $data['previous_attempt'] ?? null;
$scoreChange = $data['score_change'] ?? null;
?>

<div class="container my-4 pb-5" style="max-width:900px">
    <div class="text-center mb-4">
        <h2 class="fw-bold" style="color:#0f766e">Bài kiểm tra đầu vào</h2>
        <p class="text-muted mb-0">
            Làm bài để hệ thống xếp trình độ CEFR A1–C2 và gợi ý khóa học phù hợp.
        </p>
    </div>

    <?php if ($saveError !== ''): ?>
        <div class="alert alert-warning rounded-4"><?= htmlspecialchars($saveError) ?></div>
    <?php endif; ?>

    <?php if ($score !== null): ?>
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4 text-center">
                <div class="text-muted small text-uppercase fw-semibold mb-1">Kết quả Placement Test</div>
                <div class="display-4 fw-bold text-success"><?= number_format((float)$score['percent'], 0) ?>%</div>
                <p class="mb-2">
                    Đúng <strong><?= (int)$score['right'] ?>/<?= (int)$score['total'] ?></strong> câu
                </p>
                <p class="mb-3">Trình độ được xếp:</p>
                <span class="badge bg-primary fs-4 px-4 py-2"><?= htmlspecialchars($levelResult ?? '') ?></span>

                <div class="mt-3 d-flex justify-content-center gap-2 flex-wrap">
                    <?php if ($previousAttempt === null): ?>
                        <span class="badge rounded-pill bg-light text-dark border px-3 py-2">
                            <i class="bi bi-stars me-1"></i>Lần kiểm tra đầu tiên
                        </span>
                    <?php else: ?>
                        <?php
                        $delta = (float)($scoreChange ?? 0);
                        $deltaClass = $delta > 0 ? 'success' : ($delta < 0 ? 'danger' : 'secondary');
                        $deltaIcon = $delta > 0 ? 'bi-arrow-up-right' : ($delta < 0 ? 'bi-arrow-down-right' : 'bi-dash');
                        ?>
                        <span class="badge rounded-pill bg-<?= $deltaClass ?> px-3 py-2">
                            <i class="bi <?= $deltaIcon ?> me-1"></i>
                            <?= $delta > 0 ? '+' : '' ?><?= number_format($delta, 0) ?>%
                            so với lần trước
                        </span>

                        <?php
                        $previousLevel = $previousAttempt['level_result'] ?? null;
                        if (!empty($previousLevel) && !empty($levelResult) && $previousLevel !== $levelResult):
                        ?>
                            <span class="badge rounded-pill bg-info text-dark px-3 py-2">
                                Level: <?= htmlspecialchars($previousLevel) ?>
                                <i class="bi bi-arrow-right mx-1"></i>
                                <?= htmlspecialchars($levelResult) ?>
                            </span>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <div class="mt-4 d-flex justify-content-center gap-2 flex-wrap">
                    <a href="<?= URLROOT ?>/student" class="btn btn-success">Xem lộ trình được gợi ý</a>
                    <a href="<?= URLROOT ?>/exam/placement" class="btn btn-outline-primary">Làm lại</a>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (empty($questions)): ?>
        <div class="alert alert-warning rounded-4">Chưa có câu hỏi Placement Test.</div>
    <?php else: ?>
        <?php if ($score === null): ?>
            <div class="alert alert-warning border-0 shadow-sm rounded-4 d-flex justify-content-between align-items-center sticky-top"
                 style="top:70px; z-index:1020;">
                <div>
                    <i class="bi bi-clock-history me-2"></i>
                    Thời gian làm bài: <strong><?= $timeLimitMin ?> phút</strong>
                </div>
                <div class="fw-bold fs-4" id="placementTimer">20:00</div>
            </div>
        <?php endif; ?>

        <form id="placementForm" method="post" action="<?= URLROOT ?>/exam/placement">
            <?php foreach ($questions as $index => $q): ?>
                <?php
                $qid = (int)$q['id'];
                $rev = $review[$qid] ?? null;
                $options = [
                    'A' => 'option_a',
                    'B' => 'option_b',
                    'C' => 'option_c',
                    'D' => 'option_d',
                ];
                ?>
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3">
                            Câu <?= $index + 1 ?>. <?= htmlspecialchars($q['question_text'] ?? '') ?>
                        </h5>

                        <?php foreach ($options as $letter => $column): ?>
                            <?php if (!empty($q[$column])): ?>
                                <?php
                                $inputId = 'q' . $qid . '_' . $letter;
                                $checked = $rev && (($rev['user'] ?? '') === $letter);
                                $labelClass = '';
                                if ($rev) {
                                    if (($rev['correct'] ?? '') === $letter) {
                                        $labelClass = 'text-success fw-bold';
                                    } elseif ($checked && !($rev['ok'] ?? false)) {
                                        $labelClass = 'text-danger';
                                    }
                                }
                                ?>
                                <div class="form-check mb-2">
                                    <input
                                        class="form-check-input"
                                        type="radio"
                                        name="answers[<?= $qid ?>]"
                                        value="<?= $letter ?>"
                                        id="<?= $inputId ?>"
                                        <?= $checked ? 'checked' : '' ?>
                                        <?= $score !== null ? 'disabled' : '' ?>
                                        required
                                    >
                                    <label class="form-check-label <?= $labelClass ?>" for="<?= $inputId ?>">
                                        <strong><?= $letter ?>.</strong> <?= htmlspecialchars($q[$column]) ?>
                                    </label>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>

                        <?php if ($rev): ?>
                            <div class="alert <?= $rev['ok'] ? 'alert-success' : 'alert-danger' ?> mt-3 mb-0">
                                <?php if ($rev['ok']): ?>
                                    <strong>Chính xác!</strong>
                                <?php else: ?>
                                    Bạn chọn: <strong><?= htmlspecialchars($rev['user'] ?: 'Không chọn') ?></strong><br>
                                    Đáp án đúng: <strong><?= htmlspecialchars($rev['correct']) ?></strong>
                                <?php endif; ?>
                                <?php if (!empty($rev['explanation'])): ?>
                                    <div class="mt-1"><strong>Giải thích:</strong> <?= htmlspecialchars($rev['explanation']) ?></div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if ($score === null): ?>
                <button type="submit" class="btn btn-success btn-lg w-100 rounded-4">
                    <i class="bi bi-send me-1"></i>Nộp bài &amp; Nhận kết quả
                </button>
            <?php endif; ?>
        </form>
    <?php endif; ?>
</div>

<?php if ($score === null && !empty($questions)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let remaining = <?= max(0, $remainingSeconds) ?>;
    const timer = document.getElementById('placementTimer');
    const form = document.getElementById('placementForm');
    let submitted = false;

    function renderTimer() {
        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;
        timer.textContent = String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');

        if (remaining <= 60) {
            timer.classList.add('text-danger');
        }
    }

    renderTimer();

    const countdown = setInterval(function () {
        remaining--;
        renderTimer();

        if (remaining <= 0) {
            clearInterval(countdown);

            if (!submitted) {
                submitted = true;
                alert('Đã hết <?= $timeLimitMin ?> phút. Hệ thống sẽ tự động nộp bài.');
                form.submit();
            }
        }
    }, 1000);

    form.addEventListener('submit', function () {
        submitted = true;
        clearInterval(countdown);
    });
});
</script>
<?php endif; ?>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
