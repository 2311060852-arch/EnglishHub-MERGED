<?php require_once dirname(__DIR__) . '/layouts/header.php'; ?>

<?php
$questions        = $data['questions'] ?? [];
$apiOk            = !empty($data['api_ok']);
$apiMessage       = $data['api_message'] ?? '';
$score            = $data['score'] ?? null;
$review           = $data['review'] ?? [];
$level            = strtoupper($data['level'] ?? 'B1');
$difficulty       = $data['difficulty'] ?? '';
$amount           = (int)($data['amount'] ?? 10);
$category         = (int)($data['category'] ?? 0);
$categories       = $data['categories'] ?? [];
$vocab            = $data['vocab'] ?? null;
$source           = $data['source'] ?? 'Open Trivia DB';
$timeLimitMin     = max(1, (int)($data['time_limit_min'] ?? 15));
$remainingSeconds = max(
    0,
    (int)($data['remaining_seconds'] ?? ($timeLimitMin * 60))
);
$previousAttempt = $data['previous_attempt'] ?? null;
$scoreChange = $data['score_change'] ?? null;
?>

<div class="container my-4 pb-5">

    <!-- Tiêu đề -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color:#0f766e">
                <i class="bi bi-clipboard-check me-2"></i>
                Luyện đề
            </h2>

            <p class="text-muted small mb-0">
                Nguồn:
                <strong><?= htmlspecialchars($source, ENT_QUOTES, 'UTF-8') ?></strong>

                <?php if ($difficulty !== ''): ?>
                    · Trình độ:
                    <strong><?= htmlspecialchars($level, ENT_QUOTES, 'UTF-8') ?></strong>
                    · Mức:
                    <strong><?= htmlspecialchars($difficulty, ENT_QUOTES, 'UTF-8') ?></strong>
                <?php endif; ?>
            </p>
        </div>

        <a href="<?= URLROOT ?>/student" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>
            Góc học tập
        </a>
    </div>


    <!-- Từ vựng gợi ý -->
    <?php if (!empty($vocab)): ?>
        <div class="alert alert-info border-0 shadow-sm rounded-4">
            <strong>
                <i class="bi bi-bookmark-star me-1"></i>
                Từ vựng gợi ý:
            </strong>

            <span class="fw-bold">
                <?= htmlspecialchars($vocab['term'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </span>

            <?php if (!empty($vocab['ipa'])): ?>
                <span class="text-muted">
                    /<?= htmlspecialchars($vocab['ipa'], ENT_QUOTES, 'UTF-8') ?>/
                </span>
            <?php endif; ?>

            <?php if (!empty($vocab['meaning'])): ?>
                —
                <?= htmlspecialchars($vocab['meaning'], ENT_QUOTES, 'UTF-8') ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>


    <!-- Bộ lọc đề -->
    <form
        method="get"
        action="<?= URLROOT ?>/exam/practice"
        class="card border-0 shadow-sm rounded-4 mb-4"
    >
        <div class="card-body row g-3 align-items-end">

            <div class="col-md-3">
                <label class="form-label small fw-semibold">
                    Trình độ
                </label>

                <select name="level" class="form-select">
                    <?php foreach (['A1','A2','B1','B2','C1','C2'] as $lv): ?>
                        <option
                            value="<?= $lv ?>"
                            <?= $level === $lv ? 'selected' : '' ?>
                        >
                            <?= $lv ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <div class="col-md-4">
                <label class="form-label small fw-semibold">
                    Chủ đề
                </label>

                <select name="category" class="form-select">
                    <option value="0">
                        Ngẫu nhiên
                    </option>

                    <?php foreach ($categories as $c): ?>
                        <?php
                        $categoryId   = (int)($c['id'] ?? 0);
                        $categoryName = $c['name'] ?? '';
                        ?>

                        <option
                            value="<?= $categoryId ?>"
                            <?= $category === $categoryId ? 'selected' : '' ?>
                        >
                            <?= htmlspecialchars($categoryName, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <div class="col-md-2">
                <label class="form-label small fw-semibold">
                    Số câu
                </label>

                <select name="amount" class="form-select">
                    <?php foreach ([5,10,15,20] as $n): ?>
                        <option
                            value="<?= $n ?>"
                            <?= $amount === $n ? 'selected' : '' ?>
                        >
                            <?= $n ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>


            <div class="col-md-3">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-arrow-repeat me-1"></i>
                    Lấy đề mới
                </button>
            </div>

        </div>
    </form>


    <!-- Kết quả sau khi nộp -->
    <?php if ($score !== null): ?>

        <?php
        $scorePercent = (float)($score['percent'] ?? 0);
        ?>

        <div
            class="alert alert-<?= $scorePercent >= 70 ? 'success' : 'warning' ?> rounded-4 shadow-sm"
        >
            <h5 class="fw-bold mb-1">
                Kết quả:
                <?= (int)($score['right'] ?? 0) ?>
                /
                <?= (int)($score['total'] ?? 0) ?>
                (<?= number_format($scorePercent, 0) ?>%)
            </h5>

            <?php if ($previousAttempt === null): ?>
                <div class="mt-2">
                    <span class="badge rounded-pill bg-light text-dark border">
                        <i class="bi bi-stars me-1"></i>Lần luyện đề đầu tiên
                    </span>
                </div>
            <?php else: ?>
                <?php
                $delta = (float)($scoreChange ?? 0);
                $deltaClass = $delta > 0 ? 'success' : ($delta < 0 ? 'danger' : 'secondary');
                $deltaIcon = $delta > 0 ? 'bi-arrow-up-right' : ($delta < 0 ? 'bi-arrow-down-right' : 'bi-dash');
                ?>
                <div class="mt-2">
                    <span class="badge rounded-pill bg-<?= $deltaClass ?>">
                        <i class="bi <?= $deltaIcon ?> me-1"></i>
                        <?= $delta > 0 ? '+' : '' ?><?= number_format($delta, 0) ?>%
                        so với lần trước
                    </span>
                    <span class="small text-muted ms-2">
                        Lần trước: <?= number_format((float)($previousAttempt['percent'] ?? 0), 0) ?>%
                    </span>
                </div>
            <?php endif; ?>

            <p class="mb-0 small mt-2">
                Bạn có thể bấm <strong>Lấy đề mới</strong> để làm một đề khác.
            </p>
        </div>

    <?php endif; ?>


    <!-- Lỗi API -->
    <?php if (!$apiOk): ?>

        <div class="alert alert-danger rounded-4">
            <?= htmlspecialchars(
                $apiMessage !== '' ? $apiMessage : 'Không lấy được câu hỏi.',
                ENT_QUOTES,
                'UTF-8'
            ) ?>

            <br>

            <small>
                Hãy kiểm tra kết nối Internet và extension
                <code>curl</code> của PHP.
            </small>
        </div>


    <!-- Không có câu hỏi -->
    <?php elseif (empty($questions)): ?>

        <div class="alert alert-secondary rounded-4">
            Chưa có câu hỏi. Hãy bấm <strong>Lấy đề mới</strong>.
        </div>


    <!-- Có đề -->
    <?php else: ?>

        <!-- Đồng hồ chỉ hiện khi chưa nộp bài -->
        <?php if ($score === null): ?>

            <div
                class="alert alert-warning border-0 shadow-sm rounded-4
                       d-flex flex-wrap justify-content-between
                       align-items-center gap-2 sticky-top"
                style="top:70px; z-index:1020;"
            >
                <div>
                    <i class="bi bi-clock-history me-2"></i>

                    Thời gian làm bài:

                    <strong>
                        <?= $timeLimitMin ?> phút
                    </strong>
                </div>

                <div
                    class="fw-bold fs-4"
                    id="practiceTimer"
                    aria-live="polite"
                >
                    --:--
                </div>
            </div>

        <?php endif; ?>


        <!-- Form làm bài -->
        <form
            id="practiceForm"
            method="post"
            action="<?= URLROOT ?>/exam/practice?level=<?= urlencode($level) ?>&amount=<?= $amount ?>&category=<?= $category ?>"
        >

            <?php foreach ($questions as $index => $q): ?>

                <?php
                $qid = (int)($q['id'] ?? ($index + 1));
                $rev = $review[$qid] ?? null;

                $questionText = $q['question'] ?? '';
                $questionCategory = $q['category'] ?? '';
                $questionDifficulty = $q['difficulty'] ?? '';
                $options = is_array($q['options'] ?? null)
                    ? $q['options']
                    : [];
                ?>

                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-4">

                        <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">

                            <span class="badge bg-secondary">
                                Câu <?= $index + 1 ?>
                            </span>

                            <span class="badge bg-light text-dark border">
                                <?= htmlspecialchars($questionCategory, ENT_QUOTES, 'UTF-8') ?>

                                <?php if ($questionDifficulty !== ''): ?>
                                    ·
                                    <?= htmlspecialchars($questionDifficulty, ENT_QUOTES, 'UTF-8') ?>
                                <?php endif; ?>
                            </span>

                        </div>


                        <h6 class="fw-semibold mb-3">
                            <?= htmlspecialchars($questionText, ENT_QUOTES, 'UTF-8') ?>
                        </h6>


                        <?php foreach ($options as $opt): ?>

                            <?php
                            $opt = (string)$opt;
                            $optionId = 'q_' . $qid . '_' . md5($opt);

                            $userAnswer = (string)($rev['user'] ?? '');
                            $correctAnswer = (string)($rev['correct'] ?? '');

                            $checked = (
                                $rev !== null
                                && $userAnswer === $opt
                            );

                            $extraClass = '';

                            if ($rev !== null) {
                                if ($correctAnswer === $opt) {
                                    $extraClass = 'text-success fw-bold';
                                } elseif ($checked) {
                                    $extraClass = 'text-danger fw-semibold';
                                }
                            }
                            ?>

                            <div class="form-check mb-2">

                                <input
                                    class="form-check-input"
                                    type="radio"
                                    name="answers[<?= $qid ?>]"
                                    id="<?= htmlspecialchars($optionId, ENT_QUOTES, 'UTF-8') ?>"
                                    value="<?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $checked ? 'checked' : '' ?>
                                    <?= $score !== null ? 'disabled' : '' ?>
                                >

                                <label
                                    class="form-check-label <?= $extraClass ?>"
                                    for="<?= htmlspecialchars($optionId, ENT_QUOTES, 'UTF-8') ?>"
                                >
                                    <?= htmlspecialchars($opt, ENT_QUOTES, 'UTF-8') ?>
                                </label>

                            </div>

                        <?php endforeach; ?>


                        <?php if ($rev !== null && empty($rev['ok'])): ?>

                            <p class="small text-success mb-0 mt-2">
                                <i class="bi bi-check2-circle me-1"></i>

                                Đáp án đúng:

                                <strong>
                                    <?= htmlspecialchars(
                                        $rev['correct'] ?? '',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </strong>
                            </p>

                        <?php endif; ?>

                    </div>
                </div>

            <?php endforeach; ?>


            <?php if ($score === null): ?>

                <button
                    type="submit"
                    class="btn btn-success btn-lg w-100 rounded-4"
                    id="submitPracticeBtn"
                >
                    <i class="bi bi-send me-1"></i>
                    Nộp bài &amp; chấm điểm
                </button>

            <?php endif; ?>

        </form>

    <?php endif; ?>

</div>


<!-- Đồng hồ đếm ngược -->
<?php if ($score === null && $apiOk && !empty($questions)): ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const timer = document.getElementById('practiceTimer');
    const form  = document.getElementById('practiceForm');

    if (!timer || !form) {
        return;
    }

    const initialSeconds = <?= (int)$remainingSeconds ?>;
    const endTime = Date.now() + (initialSeconds * 1000);

    let submitted = false;
    let countdown = null;


    function getRemainingSeconds() {
        return Math.max(
            0,
            Math.ceil((endTime - Date.now()) / 1000)
        );
    }


    function renderTimer() {

        const remaining = getRemainingSeconds();

        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        timer.textContent =
            String(minutes).padStart(2, '0')
            + ':'
            + String(seconds).padStart(2, '0');

        if (remaining <= 60) {
            timer.classList.add('text-danger');
        }

        if (remaining <= 0) {

            if (countdown !== null) {
                clearInterval(countdown);
            }

            if (!submitted) {

                submitted = true;

                alert(
                    'Đã hết <?= $timeLimitMin ?> phút. '
                    + 'Hệ thống sẽ tự động nộp bài.'
                );

                /*
                 * form.submit() bỏ qua HTML validation.
                 * Nhờ vậy học viên chưa trả lời hết câu vẫn được
                 * tự động nộp khi hết thời gian.
                 */
                form.submit();
            }
        }
    }


    form.addEventListener('submit', function () {

        submitted = true;

        if (countdown !== null) {
            clearInterval(countdown);
        }
    });


    renderTimer();

    if (initialSeconds > 0) {
        countdown = setInterval(renderTimer, 250);
    }

});
</script>

<?php endif; ?>


<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
