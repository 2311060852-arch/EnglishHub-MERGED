<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php';
$stats = $data['stats'] ?? [];
$bySkill = $data['by_skill'] ?? [];
?>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= (int)($stats['students']??0) ?></div><div class="stat-label">Số học viên</div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= (int)($stats['courses']??0) ?></div><div class="stat-label">Khóa học</div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= (int)($stats['lessons']??0) ?></div><div class="stat-label">Bài học</div></div></div>
  <div class="col-md-3"><div class="stat-card"><div class="stat-num"><?= (int)($stats['attempts']??0) ?></div><div class="stat-label">Lượt làm bài</div></div></div>
</div>
<div class="row g-3">
  <div class="col-md-6">
    <div class="admin-table-card">
      <div class="card-head">Khóa học theo kỹ năng</div>
      <ul class="list-group list-group-flush">
        <?php if (empty($bySkill)): ?>
          <li class="list-group-item text-muted">Chưa có dữ liệu</li>
        <?php else: foreach ($bySkill as $sk => $n): ?>
          <li class="list-group-item d-flex justify-content-between">
            <span class="text-capitalize"><?= htmlspecialchars($sk) ?></span>
            <strong><?= (int)$n ?></strong>
          </li>
        <?php endforeach; endif; ?>
      </ul>
    </div>
  </div>
  <div class="col-md-6">
    <div class="admin-table-card">
      <div class="card-head">Ghi chú (theo phân tích yêu cầu)</div>
      <div class="p-3 small text-muted">
        <ul class="mb-0">
          <li>Thống kê số học viên, khóa học phổ biến</li>
          <li>Tỷ lệ hoàn thành &amp; kết quả kiểm tra (khi có bảng attempts)</li>
          <li>Phân tích hiệu suất học tập</li>
        </ul>
      </div>
    </div>
  </div>
</div>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
