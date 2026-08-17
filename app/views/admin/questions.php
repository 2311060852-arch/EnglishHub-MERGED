<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php'; ?>
<?php if (!empty($data['flash'])): ?>
  <div class="alert alert-success py-2"><?= htmlspecialchars($data['flash']) ?></div>
<?php endif; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <p class="text-muted small mb-0">
    Câu hỏi trong hệ thống · Thêm câu vào đề tại
    <a href="<?= URLROOT ?>/admin/quizForm">Form thêm bài kiểm tra</a>
  </p>
  <div class="d-flex gap-2">
    <a href="<?= URLROOT ?>/admin/quizForm" class="btn btn-success btn-sm">
      <i class="bi bi-plus-lg"></i> Thêm bài kiểm tra + câu hỏi
    </a>
  </div>
</div>
<div class="admin-table-card">
  <div class="card-head">Danh sách (<?= count($data['questions'] ?? []) ?>)</div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr><th>ID</th><th>Câu hỏi</th><th>Đáp án</th><th>Loại</th><th>Kỹ năng</th><th>Bài / Khóa</th><th></th></tr>
      </thead>
      <tbody>
      <?php foreach (($data['questions'] ?? []) as $q): ?>
        <tr>
          <td><?= (int)$q['id'] ?></td>
          <td class="small" style="max-width:280px"><?= htmlspecialchars(mb_substr($q['question_text'] ?? '', 0, 90)) ?></td>
          <td><span class="badge bg-primary"><?= htmlspecialchars($q['correct_option'] ?? '') ?></span></td>
          <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($q['type'] ?? '') ?></span></td>
          <td>
            <?php if (!empty($q['skill'])): ?>
              <span class="badge bg-info-subtle text-dark border"><?= htmlspecialchars($q['skill']) ?></span>
            <?php else: ?>
              <span class="text-muted">—</span>
            <?php endif; ?>
          </td>
          <td class="small text-muted">
            <?= htmlspecialchars($q['lesson_title'] ?? ('L' . ($q['lesson_id'] ?? '—'))) ?>
          </td>
          <td class="text-nowrap">
            <a class="btn btn-sm btn-outline-secondary" href="<?= URLROOT ?>/admin/questionForm/<?= (int)$q['id'] ?>">Sửa</a>
            <a class="btn btn-sm btn-outline-danger" href="<?= URLROOT ?>/admin/questionDelete/<?= (int)$q['id'] ?>"
               onclick="return confirm('Xóa câu hỏi?')">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($data['questions'])): ?>
        <tr><td colspan="7" class="text-center text-muted py-4">Chưa có câu hỏi — bấm Thêm câu hỏi</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
