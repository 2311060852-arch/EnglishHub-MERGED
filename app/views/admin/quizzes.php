<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php'; ?>
<?php if (!empty($data['flash'])): ?>
  <div class="alert alert-success border-0 shadow-sm rounded-3 py-2"><?= htmlspecialchars($data['flash']) ?></div>
<?php endif; ?>
<?php if (!empty($data['error'])): ?>
  <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2"><?= htmlspecialchars($data['error']) ?></div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Bài kiểm tra</h5>
    <p class="text-muted small mb-0">Tạo đề + câu hỏi trên form · Học viên làm bài và xem điểm</p>
  </div>
  <a href="<?= URLROOT ?>/admin/quizForm" class="btn btn-success">
    <i class="bi bi-plus-lg me-1"></i>Thêm bài kiểm tra
  </a>
</div>

<div class="admin-table-card">
  <div class="card-head d-flex justify-content-between align-items-center">
    <span>Danh sách đề (<?= count($data['quizzes'] ?? []) ?>)</span>
    <a href="<?= URLROOT ?>/admin/questions" class="btn btn-sm btn-outline-secondary">Ngân hàng câu hỏi</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th style="width:56px">ID</th>
          <th>Tiêu đề</th>
          <th>Thời gian</th>
          <th>Số câu</th>
          <th>Đạt (%)</th>
          <th style="width:200px"></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach (($data['quizzes'] ?? []) as $q): ?>
        <tr>
          <td class="text-muted"><?= (int)($q['id'] ?? 0) ?></td>
          <td class="fw-semibold"><?= htmlspecialchars($q['title'] ?? '') ?></td>
          <td><?= (int)($q['time_limit_min'] ?? $q['duration'] ?? 0) ?> phút</td>
          <td><?= (int)($q['question_count'] ?? $q['total_questions'] ?? 0) ?></td>
          <td><?= (int)($q['pass_score'] ?? 0) ?></td>
          <td class="text-nowrap">
            <?php if ((int)($q['id'] ?? 0) > 0): ?>
              <a class="btn btn-sm btn-outline-primary" href="<?= URLROOT ?>/admin/quizForm/<?= (int)$q['id'] ?>">
                <i class="bi bi-pencil"></i> Sửa
              </a>
              <a class="btn btn-sm btn-outline-danger" href="<?= URLROOT ?>/admin/quizDelete/<?= (int)$q['id'] ?>"
                 onclick="return confirm('Xóa đề này?')">Xóa</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($data['quizzes'])): ?>
        <tr>
          <td colspan="6" class="text-center text-muted py-5">
            <i class="bi bi-clipboard2-plus d-block fs-2 mb-2 opacity-50"></i>
            Chưa có đề — bấm <strong>Thêm bài kiểm tra</strong> để tạo.
          </td>
        </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
