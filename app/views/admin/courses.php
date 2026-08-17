<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php'; ?>
<?php if (!empty($data['flash'])): ?>
  <div class="alert alert-success py-2"><?= htmlspecialchars($data['flash']) ?></div>
<?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <p class="text-muted small mb-0">Thêm / sửa / xóa khóa học · phân loại skill &amp; level</p>
  <a href="<?= URLROOT ?>/admin/courseForm" class="btn btn-success btn-sm"><i class="bi bi-plus-lg me-1"></i>Thêm khóa</a>
</div>
<div class="admin-table-card">
  <div class="card-head">Danh sách khóa học</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th><th>Tên</th><th>Skill</th><th>Level</th><th>Bài</th><th>TT</th><th></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach (($data['courses'] ?? []) as $c): ?>
        <tr>
          <td><?= (int)$c['id'] ?></td>
          <td class="fw-semibold"><?= htmlspecialchars($c['title'] ?? '') ?></td>
          <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($c['skill'] ?? '') ?></span></td>
          <td><?= htmlspecialchars($c['level'] ?? '') ?></td>
          <td><?= (int)($c['total_lessons'] ?? 0) ?></td>
          <td><?= !empty($c['is_active']) ? '<span class="text-success">ON</span>' : '<span class="text-muted">OFF</span>' ?></td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-outline-primary" href="<?= URLROOT ?>/admin/lessons/<?= (int)$c['id'] ?>">Bài học</a>
            <a class="btn btn-sm btn-outline-secondary" href="<?= URLROOT ?>/admin/courseForm/<?= (int)$c['id'] ?>">Sửa</a>
            <a class="btn btn-sm btn-outline-danger" href="<?= URLROOT ?>/admin/courseDelete/<?= (int)$c['id'] ?>"
               onclick="return confirm('Xóa khóa học này?')">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($data['courses'])): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">Chưa có khóa học</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
