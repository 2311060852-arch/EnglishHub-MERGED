<?php require_once dirname(__DIR__) . '/layouts/header.php'; ?>
<?php
$placementCount = (int)($data['placement_count'] ?? 0);
$placementTime  = (int)($data['placement_time'] ?? 20);
$practiceCount  = (int)($data['practice_count'] ?? 10);
$practiceTime   = (int)($data['practice_time'] ?? 15);
$level          = $data['level'] ?? 'A1';
?>

<div class="container my-5 pb-5" style="max-width:1050px">
    <div class="text-center mb-5">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-3"
             style="width:64px;height:64px;font-size:1.7rem">
            <i class="bi bi-clipboard2-check"></i>
        </div>
        <h2 class="fw-bold mb-2" style="color:#0f766e">Bài thi &amp; luyện tập</h2>
        <p class="text-muted mb-0">
            Chọn bài bạn muốn làm. Thời gian chỉ bắt đầu tính sau khi bạn bấm nút bắt đầu.
        </p>
    </div>

    <div class="row g-4 justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 p-lg-5 d-flex flex-column">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                             style="width:54px;height:54px;font-size:1.4rem">
                            <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <div>
                            <span class="badge bg-primary mb-1">XẾP LỚP</span>
                            <h4 class="fw-bold mb-0">Placement Test</h4>
                        </div>
                    </div>

                    <p class="text-muted">
                        Kiểm tra trình độ đầu vào và cập nhật cấp độ CEFR phù hợp cho tài khoản của bạn.
                    </p>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="border rounded-3 p-3 text-center h-100">
                                <i class="bi bi-list-check text-primary d-block mb-1"></i>
                                <strong><?= $placementCount ?></strong>
                                <div class="small text-muted">câu hỏi</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded-3 p-3 text-center h-100">
                                <i class="bi bi-clock text-warning d-block mb-1"></i>
                                <strong><?= $placementTime ?> phút</strong>
                                <div class="small text-muted">thời gian</div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-light border small mb-4">
                        <i class="bi bi-info-circle me-1"></i>
                        Đồng hồ chưa chạy ở trang này. Bấm bắt đầu khi bạn đã sẵn sàng.
                    </div>

                    <a href="<?= URLROOT ?>/exam/placement" class="btn btn-primary btn-lg rounded-3 mt-auto">
                        <i class="bi bi-play-fill me-1"></i>Bắt đầu kiểm tra
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 p-lg-5 d-flex flex-column">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                             style="width:54px;height:54px;font-size:1.4rem">
                            <i class="bi bi-journal-check"></i>
                        </div>
                        <div>
                            <span class="badge bg-success mb-1">LUYỆN TẬP</span>
                            <h4 class="fw-bold mb-0">Luyện đề</h4>
                        </div>
                    </div>

                    <p class="text-muted">
                        Làm một đề luyện tập theo trình độ hiện tại của bạn. Bạn có thể đổi level và số câu trước khi làm.
                    </p>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="border rounded-3 p-3 text-center h-100">
                                <i class="bi bi-list-ol text-success d-block mb-1"></i>
                                <strong><?= $practiceCount ?></strong>
                                <div class="small text-muted">câu mặc định</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded-3 p-3 text-center h-100">
                                <i class="bi bi-bar-chart text-success d-block mb-1"></i>
                                <strong><?= htmlspecialchars($level) ?></strong>
                                <div class="small text-muted">level hiện tại</div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-light border small mb-4">
                        <i class="bi bi-clock me-1"></i>
                        Thời lượng mặc định <?= $practiceTime ?> phút. Chỉ bắt đầu tính khi mở đề luyện tập.
                    </div>

                    <a href="<?= URLROOT ?>/exam/practice" class="btn btn-success btn-lg rounded-3 mt-auto">
                        <i class="bi bi-play-fill me-1"></i>Vào luyện đề
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
