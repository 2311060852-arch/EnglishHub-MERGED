<?php require_once dirname(__DIR__) . '/layouts/header.php';
$course          = $data['course'] ?? [];
$lessons         = $data['lessons'] ?? [];
$enrolled        = !empty($data['enrolled']);
$progress        = (float)($data['progress'] ?? 0);
$lessonProgress  = $data['lesson_progress'] ?? [];
$loggedIn        = !empty($data['logged_in']) || !empty($_SESSION['user_id']);
?>
<div class="container my-4 pb-5">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="<?= URLROOT ?>/">Trang chủ</a></li>
      <li class="breadcrumb-item"><a href="<?= URLROOT ?>/course">Khóa học</a></li>
      <li class="breadcrumb-item active"><?= htmlspecialchars($course['title'] ?? '') ?></li>
    </ol>
  </nav>

  <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
    <div class="p-4 p-md-5" style="background:linear-gradient(135deg,#0f766e,#2563eb);color:#fff">
      <div class="d-flex flex-wrap gap-2 mb-2">
        <span class="badge bg-light text-dark"><?= htmlspecialchars($course['level'] ?? '') ?></span>
        <span class="badge bg-white" style="color:#0f766e"><?= htmlspecialchars($course['skill'] ?? '') ?></span>
        <?php if (!empty($course['duration'])): ?>
          <span class="badge bg-dark bg-opacity-25"><?= htmlspecialchars($course['duration']) ?></span>
        <?php endif; ?>
      </div>
      <h1 class="h3 fw-bold mb-2"><?= htmlspecialchars($course['title'] ?? '') ?></h1>
      <p class="mb-0 opacity-90"><?= htmlspecialchars($course['description'] ?? '') ?></p>
    </div>

    <div class="card-body p-4">
      <?php if (!empty($course['objective'])): ?>
        <h6 class="fw-bold">Mục tiêu</h6>
        <p class="text-muted"><?= nl2br(htmlspecialchars($course['objective'])) ?></p>
      <?php endif; ?>

      <?php if ($enrolled): ?>
        <div class="mb-2 d-flex justify-content-between align-items-center">
          <strong>Tiến độ của bạn</strong>
          <span class="badge bg-success"><?= number_format($progress, 0) ?>%</span>
        </div>
        <div class="progress mb-2" style="height:10px">
          <div class="progress-bar bg-success" style="width:<?= min(100,$progress) ?>%"></div>
        </div>
        <small class="text-muted">Hoàn thành từng bài học để thanh tiến độ tự tăng.</small>
      <?php elseif ($loggedIn): ?>
        <form method="post" class="mb-0">
          <button type="submit" name="enroll" value="1" class="btn btn-success">
            <i class="bi bi-bookmark-plus me-1"></i> Đăng ký khóa học này
          </button>
        </form>
      <?php else: ?>
        <div class="alert alert-info border-0 mb-0">
          Bạn có thể xem bài miễn phí. <a href="<?= URLROOT ?>/auth/login" class="alert-link">Đăng nhập</a> để đăng ký và lưu tiến độ.
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0"><i class="bi bi-list-ul me-2" style="color:#0d9488"></i>Danh sách bài học (<?= count($lessons) ?>)</h5>
    <?php if ($enrolled): ?><span class="text-muted small">✓ = đã hoàn thành</span><?php endif; ?>
  </div>

  <?php if (empty($lessons)): ?>
    <div class="alert alert-secondary">Chưa có bài học.</div>
  <?php else: ?>
    <div class="list-group shadow-sm rounded-4 overflow-hidden">
      <?php foreach ($lessons as $i => $ls):
        $isFree = empty($ls['is_locked']);
        $canOpen = $isFree || $loggedIn;
        $href = $canOpen ? URLROOT . '/course/lesson/' . (int)$ls['id'] : URLROOT . '/auth/login';
        $done = (($lessonProgress[(int)$ls['id']] ?? '') === 'completed');
      ?>
      <a href="<?= $href ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 <?= $done ? 'border-start border-success border-4' : '' ?>">
        <span class="badge rounded-pill <?= $done ? 'bg-success' : 'bg-light text-dark border' ?>" style="min-width:2rem">
          <?= $done ? '✓' : ($i + 1) ?>
        </span>
        <div class="flex-grow-1 min-w-0">
          <div class="fw-semibold text-truncate"><?= htmlspecialchars($ls['title']) ?></div>
          <?php if (!empty($ls['content'])): ?>
            <small class="text-muted text-truncate d-block"><?= htmlspecialchars(mb_strimwidth(strip_tags($ls['content']), 0, 95, '…')) ?></small>
          <?php endif; ?>
        </div>
        <?php if ($done): ?>
          <span class="badge bg-success">Hoàn thành</span>
        <?php elseif ($isFree): ?>
          <span class="badge bg-success-subtle text-success">Miễn phí</span>
        <?php elseif ($loggedIn): ?>
          <span class="badge bg-primary">Đã mở</span>
        <?php else: ?>
          <span class="badge bg-secondary"><i class="bi bi-lock-fill me-1"></i>Cần login</span>
        <?php endif; ?>
        <i class="bi bi-chevron-right text-muted"></i>
      </a>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
