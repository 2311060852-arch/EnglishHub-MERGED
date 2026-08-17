<?php
require dirname(__DIR__) . '/layouts/admin_layout_start.php';
$stats = $data['stats'] ?? [];
$dbStatus = $data['db_status'] ?? [];
$users = $data['users'] ?? [];
$courses = $data['courses'] ?? [];
?>

<?php if (!empty($dbStatus)): ?>
<div class="row g-3 mb-4">
  <?php foreach ($dbStatus as $key => $st): ?>
  <div class="col-md-6">
    <div class="stat-card border-start border-4 <?= !empty($st['ok']) ? 'border-success' : 'border-danger' ?>">
      <div class="d-flex justify-content-between align-items-center">
        <strong><?= htmlspecialchars($st['name'] ?? $key) ?></strong>
        <span class="badge bg-<?= !empty($st['ok']) ? 'success' : 'danger' ?>"><?= !empty($st['ok']) ? 'Connected' : 'Error' ?></span>
      </div>
      <?php if (!empty($st['ok'])): ?>
        <p class="small text-muted mb-0 mt-1">
          <?php if (isset($st['courses'])): ?>courses: <?= (int)$st['courses'] ?><?php endif; ?>
          <?php if (isset($st['tables'])): ?>tables: <?= (int)$st['tables'] ?><?php endif; ?>
        </p>
      <?php else: ?>
        <p class="small text-danger mb-0 mt-1"><?= htmlspecialchars($st['error'] ?? '') ?></p>
      <?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="row g-3 mb-4">
  <?php
  $cards = [
    ['label' => 'Học viên', 'num' => $stats['students'] ?? 0, 'ico' => 'bi-people', 'bg' => '#dbeafe', 'fg' => '#1d4ed8'],
    ['label' => 'Khóa học', 'num' => $stats['courses'] ?? 0, 'ico' => 'bi-journal-bookmark', 'bg' => '#ccfbf1', 'fg' => '#0f766e'],
    ['label' => 'Bài học', 'num' => $stats['lessons'] ?? 0, 'ico' => 'bi-list-check', 'bg' => '#fef3c7', 'fg' => '#b45309'],
    ['label' => 'Câu hỏi', 'num' => $stats['questions'] ?? 0, 'ico' => 'bi-question-circle', 'bg' => '#f3e8ff', 'fg' => '#7e22ce'],
    ['label' => 'Bài kiểm tra', 'num' => $stats['quizzes'] ?? 0, 'ico' => 'bi-ui-checks', 'bg' => '#ffe4e6', 'fg' => '#be123c'],
    ['label' => 'Ghi danh', 'num' => $stats['enrollments'] ?? 0, 'ico' => 'bi-person-check', 'bg' => '#e0f2fe', 'fg' => '#0369a1'],
  ];
  foreach ($cards as $c): ?>
  <div class="col-6 col-md-4 col-xl-2">
    <div class="stat-card">
      <div class="stat-ico mb-2" style="background:<?= $c['bg'] ?>;color:<?= $c['fg'] ?>">
        <i class="bi <?= $c['ico'] ?>"></i>
      </div>
      <div class="stat-num"><?= (int)$c['num'] ?></div>
      <div class="stat-label"><?= htmlspecialchars($c['label']) ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <a href="<?= URLROOT ?>/admin/courses" class="stat-card text-decoration-none d-block h-100">
      <i class="bi bi-plus-circle fs-4 text-success"></i>
      <h6 class="fw-bold mt-2 text-dark mb-1">Khóa học &amp; bài học</h6>
      <p class="text-muted small mb-0">Thêm / sửa / xóa nội dung học</p>
    </a>
  </div>
  <div class="col-md-4">
    <a href="<?= URLROOT ?>/admin/users" class="stat-card text-decoration-none d-block h-100">
      <i class="bi bi-shield-lock fs-4 text-primary"></i>
      <h6 class="fw-bold mt-2 text-dark mb-1">Người dùng &amp; quyền</h6>
      <p class="text-muted small mb-0">Phân quyền Admin / Học viên</p>
    </a>
  </div>
  <div class="col-md-4">
    <a href="<?= URLROOT ?>/admin/quizzes" class="stat-card text-decoration-none d-block h-100">
      <i class="bi bi-clipboard-check fs-4 text-warning"></i>
      <h6 class="fw-bold mt-2 text-dark mb-1">Bài kiểm tra</h6>
      <p class="text-muted small mb-0">Placement test &amp; ngân hàng câu hỏi</p>
    </a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="admin-table-card">
      <div class="card-head d-flex justify-content-between align-items-center">
        <span>Người dùng gần đây</span>
        <a href="<?= URLROOT ?>/admin/users" class="small">Xem tất cả</a>
      </div>
      <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
          <thead class="table-light"><tr><th>ID</th><th>User</th><th>Email</th><th>Role</th></tr></thead>
          <tbody>
          <?php foreach (array_slice($users, 0, 8) as $u): ?>
            <tr>
              <td><?= (int)$u['id'] ?></td>
              <td><?= htmlspecialchars($u['username'] ?? '') ?></td>
              <td class="small"><?= htmlspecialchars($u['email'] ?? '') ?></td>
              <td><span class="badge bg-<?= ($u['role']??'')==='admin'?'danger':'secondary' ?>"><?= htmlspecialchars($u['role']??'') ?></span></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($users)): ?><tr><td colspan="4" class="text-muted text-center">Chưa có dữ liệu</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="admin-table-card">
      <div class="card-head d-flex justify-content-between align-items-center">
        <span>Khóa học</span>
        <a href="<?= URLROOT ?>/admin/courses" class="small">Quản lý</a>
      </div>
      <ul class="list-group list-group-flush">
        <?php foreach ($courses as $c): ?>
        <li class="list-group-item d-flex justify-content-between align-items-center">
          <span class="text-truncate me-2"><?= htmlspecialchars($c['title'] ?? '') ?></span>
          <span class="badge bg-light text-dark border"><?= htmlspecialchars($c['skill'] ?? '') ?> · <?= htmlspecialchars($c['level'] ?? '') ?></span>
        </li>
        <?php endforeach; ?>
        <?php if (empty($courses)): ?><li class="list-group-item text-muted">Chưa có khóa</li><?php endif; ?>
      </ul>
    </div>
  </div>
</div>

<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
