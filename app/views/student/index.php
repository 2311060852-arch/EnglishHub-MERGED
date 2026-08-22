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

    <style>
        .student-overview {
            position: relative;
            overflow: hidden;
            background: #ffffff;
            border: 1px solid #e7eaf2;
            border-radius: 1.25rem;
            box-shadow: 0 10px 28px rgba(15, 23, 42, .06);
        }

        .student-overview::before {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 4px;
            background: linear-gradient(90deg, #6d28d9, #7c3aed, #0f766e);
        }

        .overview-item {
            min-height: 148px;
            padding: 1.6rem 1.8rem 1.45rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .overview-item-left {
            border-right: 1px solid #edf0f5;
        }

        .overview-eyebrow {
            display: flex;
            align-items: center;
            gap: .45rem;
            font-size: .78rem;
            font-weight: 700;
            letter-spacing: .03em;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: .55rem;
        }

        .overview-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #7c3aed;
            flex: 0 0 auto;
        }

        .overview-dot.completed {
            background: #0f766e;
        }

        .overview-value-wrap,
        .completed-number {
            display: flex;
            align-items: baseline;
            gap: .65rem;
        }

        .overview-value {
            font-size: 3rem;
            line-height: .95;
            font-weight: 850;
            letter-spacing: -.055em;
            color: #111827;
        }

        .completed-number .overview-value {
            color: #0f766e;
        }

        .overview-unit {
            color: #64748b;
            font-size: .9rem;
            font-weight: 600;
        }

        .overview-caption {
            margin-top: .7rem;
            color: #64748b;
            font-size: .84rem;
            line-height: 1.45;
        }

        .overview-action {
            display: inline-flex;
            align-items: center;
            gap: .25rem;
            align-self: flex-start;
            margin-top: .95rem;
            padding: .5rem .75rem;
            border-radius: .75rem;
            background: #f5f3ff;
            color: #6d28d9;
            text-decoration: none;
            font-size: .82rem;
            font-weight: 750;
            transition: transform .15s ease, background .15s ease;
        }

        .overview-action:hover {
            background: #ede9fe;
            color: #5b21b6;
            transform: translateX(2px);
        }

        @media (max-width: 767.98px) {
            .overview-item {
                min-height: auto;
                padding: 1.3rem 1.25rem;
            }

            .overview-item-left {
                border-right: 0;
                border-bottom: 1px solid #edf0f5;
            }

            .overview-value {
                font-size: 2.6rem;
            }
        }
    </style>

    <div class="student-overview mb-4">
        <div class="row g-0">
            <div class="col-md-6">
                <div class="overview-item overview-item-left">
                    <div class="overview-eyebrow">
                        <span class="overview-dot"></span>
                        Trình độ hiện tại
                    </div>

                    <div class="overview-value-wrap">
                        <div class="overview-value"><?= htmlspecialchars($level) ?></div>
                        <div class="overview-unit">CEFR</div>
                    </div>

                    <div class="overview-caption">
                        Dùng để gợi ý bài học phù hợp với trình độ hiện tại của bạn.
                    </div>

                    <a href="<?= URLROOT ?>/exam" class="overview-action">
                        Kiểm tra lại trình độ
                        <i class="bi bi-arrow-right-short"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-6">
                <div class="overview-item">
                    <div class="overview-eyebrow">
                        <span class="overview-dot completed"></span>
                        Bài đã hoàn thành
                    </div>

                    <div class="completed-number">
                        <div class="overview-value"><?= $completedLessons ?></div>
                        <div class="overview-unit">bài học</div>
                    </div>

                    <div class="overview-caption">
                        Tổng số bài học bạn đã hoàn thành trong quá trình học.
                    </div>

                    <a href="#recent-activity" class="overview-action">
                        Xem hoạt động gần đây
                        <i class="bi bi-arrow-down-short"></i>
                    </a>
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

        </div>
    </div>

    <style>
        .activity-card {
            border: 1px solid #e8edf5;
            border-radius: 1.15rem;
            background: #fff;
            box-shadow: 0 8px 22px rgba(15, 23, 42, .05);
            height: 100%;
        }

        .activity-head {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: 1.1rem 1.2rem;
            border-bottom: 1px solid #eef2f7;
        }

        .activity-head-icon {
            width: 42px;
            height: 42px;
            border-radius: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            font-size: 1.1rem;
        }

        .activity-head-icon.lesson {
            background: #ede9fe;
            color: #7c3aed;
        }

        .activity-head-icon.exam {
            background: #fef3c7;
            color: #d97706;
        }

        .activity-title {
            font-weight: 800;
            margin: 0;
            font-size: 1rem;
        }

        .activity-subtitle {
            color: #64748b;
            font-size: .78rem;
            margin-top: .1rem;
        }

        .activity-list {
            padding: .35rem 1.2rem .7rem;
        }

        .activity-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: .9rem 0;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            color: inherit;
        }

        .activity-row:last-child {
            border-bottom: 0;
        }

        a.activity-row:hover .activity-name {
            color: #4f46e5;
        }

        .activity-name {
            font-weight: 700;
            color: #111827;
            transition: color .15s;
        }

        .activity-meta {
            color: #64748b;
            font-size: .78rem;
            margin-top: .15rem;
        }

        .activity-status {
            flex: 0 0 auto;
            text-align: right;
        }

        .activity-empty {
            padding: 1.4rem 1.2rem;
            color: #94a3b8;
            font-size: .9rem;
        }
    </style>

    <section class="mb-4" id="recent-activity">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h5 class="section-title mb-1">
                    <i class="bi bi-activity me-2" style="color:#7c3aed"></i>Hoạt động gần đây
                </h5>
                <div class="small text-muted">
                    Bài học đã hoàn thành và kết quả kiểm tra của bạn.
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <div class="activity-card">
                    <div class="activity-head">
                        <div class="activity-head-icon lesson">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                        <div>
                            <h6 class="activity-title">Bài học đã hoàn thành</h6>
                            <div class="activity-subtitle"><?= $completedLessons ?> bài đã hoàn thành</div>
                        </div>
                    </div>

                    <?php if (empty($learningHistory)): ?>
                        <div class="activity-empty">Bạn chưa hoàn thành bài học nào.</div>
                    <?php else: ?>
                        <div class="activity-list">
                            <?php foreach (array_slice($learningHistory, 0, 5) as $h): ?>
                                <a
                                    href="<?= URLROOT ?>/course/lesson/<?= (int)$h['lesson_id'] ?>"
                                    class="activity-row"
                                >
                                    <div>
                                        <div class="activity-name">
                                            <?= htmlspecialchars($h['lesson_title'] ?? '') ?>
                                        </div>
                                        <div class="activity-meta">
                                            <?= htmlspecialchars($h['level'] ?? '') ?>
                                            · <?= htmlspecialchars($h['skill'] ?? '') ?>
                                        </div>
                                    </div>

                                    <div class="activity-status">
                                        <span class="badge rounded-pill bg-success">Hoàn thành</span>
                                        <div class="activity-meta mt-1">
                                            <?= !empty($h['completed_at']) ? date('d/m/Y H:i', strtotime($h['completed_at'])) : '' ?>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="activity-card">
                    <div class="activity-head">
                        <div class="activity-head-icon exam">
                            <i class="bi bi-trophy"></i>
                        </div>
                        <div>
                            <h6 class="activity-title">Kết quả kiểm tra</h6>
                            <div class="activity-subtitle">
                                <?= $attemptCount ?> lần làm bài · có so sánh với lần trước
                            </div>
                        </div>
                    </div>

                    <?php if (empty($attempts)): ?>
                        <div class="activity-empty">Bạn chưa có kết quả kiểm tra nào.</div>
                    <?php else: ?>
                        <div class="activity-list">
                            <?php foreach (array_slice($attempts, 0, 5) as $att): ?>
                                <div class="activity-row">
                                    <div>
                                        <div class="activity-name">
                                            <?= htmlspecialchars($att['quiz_title'] ?? 'Bài kiểm tra') ?>
                                        </div>
                                        <div class="activity-meta">
                                            <?= !empty($att['submitted_at']) ? date('d/m/Y H:i', strtotime($att['submitted_at'])) : '' ?>
                                        </div>
                                    </div>

                                    <div class="activity-status">
                                        <span class="badge rounded-pill bg-primary">
                                            <?= number_format((float)($att['percent'] ?? 0), 0) ?>%
                                        </span>

                                        <?php if (($att['score_change'] ?? null) === null): ?>
                                            <div class="activity-meta mt-1">Lần đầu</div>
                                        <?php else: ?>
                                            <?php
                                            $delta = (float)$att['score_change'];
                                            $deltaClass = $delta > 0 ? 'text-success' : ($delta < 0 ? 'text-danger' : 'text-muted');
                                            $deltaIcon = $delta > 0 ? 'bi-arrow-up-right' : ($delta < 0 ? 'bi-arrow-down-right' : 'bi-dash');
                                            ?>
                                            <div class="activity-meta mt-1 <?= $deltaClass ?> fw-semibold">
                                                <i class="bi <?= $deltaIcon ?>"></i>
                                                <?= $delta > 0 ? '+' : '' ?><?= number_format($delta, 0) ?>%
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
