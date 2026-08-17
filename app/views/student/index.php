<?php require_once dirname(__DIR__) . '/layouts/header.php'; ?>
<?php
$user               = $data['user'] ?? [];
$level              = $data['level'] ?? 'A1';
$courses            = $data['courses'] ?? [];
$recommendedCourses = $data['recommended_courses'] ?? [];
$recommendedLessons = $data['recommended_lessons'] ?? [];
$quizzes            = $data['quizzes'] ?? [];
$attempts            = $data['attempts'] ?? [];
$enrolled            = $data['enrolled'] ?? [];
$learningHistory     = $data['learning_history'] ?? [];
$completedLessons    = (int)($data['completed_lessons'] ?? 0);
$attemptCount        = (int)($data['attempt_count'] ?? 0);
$avgProgress         = (float)($data['avg_progress'] ?? 0);
$favoriteLessons = $data['favorite_lessons'] ?? [];
$favoriteIds     = $data['favorite_ids'] ?? [];
?>

<div class="container my-4 pb-5">
    <div class="hero-student text-white p-4 p-md-5 mb-4 shadow-sm">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <p class="mb-1 opacity-75 small text-uppercase fw-semibold">Góc học tập</p>
                <h2 class="fw-bold mb-2">
                    Xin chào, <?= htmlspecialchars($user['full_name'] ?? $_SESSION['fullname'] ?? $_SESSION['username'] ?? 'bạn') ?>! 👋
                </h2>
                <p class="mb-3 opacity-90">Hệ thống đang cá nhân hóa lộ trình theo trình độ hiện tại của bạn.</p>
                <div class="d-flex flex-wrap gap-2">
                    <span class="stat-pill"><i class="bi bi-bar-chart me-1"></i>Level: <?= htmlspecialchars($level) ?></span>
                    <span class="stat-pill"><i class="bi bi-check2-circle me-1"></i><?= $completedLessons ?> bài hoàn thành</span>
                    <span class="stat-pill"><i class="bi bi-clipboard-check me-1"></i><?= $attemptCount ?> lần làm bài</span>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="<?= URLROOT ?>/exam/placement" class="btn btn-light fw-semibold text-primary px-4">
                    <i class="bi bi-lightning-charge-fill me-1"></i> Test trình độ
                </a>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small">Trình độ hiện tại</div>
                    <div class="display-6 fw-bold text-primary"><?= htmlspecialchars($level) ?></div>
                    <div class="small text-muted">Cập nhật sau Placement Test</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small">Tiến độ trung bình</div>
                    <div class="display-6 fw-bold text-success"><?= number_format($avgProgress, 0) ?>%</div>
                    <div class="progress progress-thin mt-2">
                        <div class="progress-bar bg-success" style="width:<?= min(100, $avgProgress) ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small">Bài đã hoàn thành</div>
                    <div class="display-6 fw-bold" style="color:#7c3aed"><?= $completedLessons ?></div>
                    <div class="small text-muted">Được ghi trong lesson_progress</div>
                </div>
            </div>
        </div>
    </div>
<div class="row g-4 mb-4" id="recommended-lessons">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="section-title mb-3"><i class="bi bi-journal-text text-primary me-2"></i>Bài học dành cho bạn</h5>
                    <?php if (empty($recommendedLessons)): ?>
                        <div class="text-muted">Chưa có bài học gợi ý.</div>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($recommendedLessons as $ls): ?>
                                <?php
                                    $lessonId = (int)($ls['id'] ?? 0);
                                    $isFavorite = isset($favoriteIds[$lessonId]);
                                ?>

                                <div class="lesson-row p-3 d-flex align-items-center gap-3">
                                    <div class="lesson-icon bg-primary bg-opacity-10 text-primary">
                                        <i class="bi bi-play-circle"></i>
                                    </div>

                                    <div class="flex-grow-1 min-w-0">
                                        <div class="fw-semibold text-truncate">
                                            <?= htmlspecialchars($ls['title'] ?? '') ?>
                                        </div>

                                        <small class="text-muted">
                                            <?= htmlspecialchars($ls['skill'] ?? '') ?>
                                            · <?= htmlspecialchars($ls['level_name'] ?? '') ?>
                                        </small>
                                    </div>

                                    <!-- Nút đánh dấu bài học yêu thích -->
                                    <form
                                        method="POST"
                                        action="<?= URLROOT ?>/student/toggleFavorite/<?= $lessonId ?>"
                                        class="m-0"
                                    >
                                        <button
                                            type="submit"
                                            class="btn btn-sm <?= $isFavorite ? 'btn-warning' : 'btn-outline-warning' ?>"
                                            title="<?= $isFavorite ? 'Bỏ khỏi yêu thích' : 'Thêm vào yêu thích' ?>"
                                        >
                                            <i class="bi <?= $isFavorite ? 'bi-star-fill' : 'bi-star' ?>"></i>
                                        </button>
                                    </form>

                                    <a
                                        href="<?= URLROOT ?>/course/lesson/<?= $lessonId ?>"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        Học
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="section-title mb-3"><i class="bi bi-clipboard2-check text-success me-2"></i>Bài thi & luyện tập</h5>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($quizzes as $q): ?>
                            <div class="quiz-row p-3 d-flex justify-content-between align-items-center">
                                <div class="me-2">
                                    <div class="fw-semibold"><?= htmlspecialchars($q['title'] ?? '') ?></div>
                                    <small class="text-muted"><?= (int)($q['question_count'] ?? 0) ?> câu · <?= (int)($q['time_limit_min'] ?? 15) ?> phút</small>
                                </div>
                                <a href="<?= htmlspecialchars($q['url'] ?? (URLROOT . '/exam/placement')) ?>" class="btn btn-sm btn-success">Làm bài</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="section-title mb-3"><i class="bi bi-trophy text-warning me-2"></i>Lịch sử làm bài</h5>
                    <?php if (empty($attempts)): ?>
                        <p class="text-muted small mb-0">Bạn chưa có kết quả nào.</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($attempts as $att): ?>
                                <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="fw-semibold d-block"><?= htmlspecialchars($att['quiz_title'] ?? 'Bài kiểm tra') ?></span>
                                        <small class="text-muted">
                                            <?= !empty($att['submitted_at']) ? date('d/m/Y H:i', strtotime($att['submitted_at'])) : '' ?>
                                        </small>
                                    </div>
                                    <span class="badge rounded-pill bg-primary"><?= number_format((float)($att['percent'] ?? 0), 0) ?>%</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <section class="mb-4">
        <h5 class="section-title mb-3"><i class="bi bi-clock-history me-2" style="color:#7c3aed"></i>Lịch sử học tập</h5>
        <?php if (empty($learningHistory)): ?>
            <div class="alert alert-light border">Bạn chưa hoàn thành bài học nào.</div>
        <?php else: ?>
            <div class="card border-0 shadow-sm rounded-4">
                <div class="list-group list-group-flush">
                    <?php foreach ($learningHistory as $h): ?>
                        <a href="<?= URLROOT ?>/course/lesson/<?= (int)$h['lesson_id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                            <div>
                                <div class="fw-semibold"><?= htmlspecialchars($h['lesson_title'] ?? '') ?></div>
                                <small class="text-muted"><?= htmlspecialchars($h['level'] ?? '') ?> · <?= htmlspecialchars($h['skill'] ?? '') ?></small>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success">Hoàn thành</span>
                                <div class="small text-muted mt-1"><?= !empty($h['completed_at']) ? date('d/m/Y H:i', strtotime($h['completed_at'])) : '' ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
