<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php';
$course = $data['course'] ?? [];
$flash  = $data['flash'] ?? ($_SESSION['flash_ok'] ?? null);
unset($_SESSION['flash_ok']);
?>
<?php if (!empty($flash)): ?>
  <div class="alert alert-success py-2"><?= htmlspecialchars($flash) ?></div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <a href="<?= URLROOT ?>/admin/courses" class="small text-decoration-none">
      <i class="bi bi-arrow-left"></i> Khóa học
    </a>
    <h5 class="fw-bold mb-0 mt-1"><?= htmlspecialchars($course['title'] ?? 'Bài học') ?></h5>
    <div class="text-muted small">
      <?= htmlspecialchars($course['skill'] ?? '') ?>
      <?php if (!empty($course['level'])): ?> · <?= htmlspecialchars($course['level']) ?><?php endif; ?>
    </div>
  </div>
  <a href="<?= URLROOT ?>/admin/lessonForm/<?= (int)($course['id'] ?? 0) ?>" class="btn btn-success btn-sm">
    <i class="bi bi-plus-lg me-1"></i>Thêm bài
  </a>
</div>

<div class="admin-table-card">
  <div class="card-head">
    Bài học trong khóa
    <span class="text-muted fw-normal">(<?= count($data['lessons'] ?? []) ?>)</span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th style="width:4rem">#</th>
          <th>Tên bài</th>
          <th>Ảnh</th>
          <th>Trạng thái</th>
          <th style="width:14rem"></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach (($data['lessons'] ?? []) as $i => $ls):
        $locked = !empty($ls['is_locked']);
      ?>
        <tr>
          <td><?= (int)($ls['order_num'] ?? $i + 1) ?></td>
          <td class="fw-semibold"><?= htmlspecialchars($ls['title'] ?? '') ?></td>
          <td class="small text-muted"><?= htmlspecialchars($ls['image'] ?? '—') ?></td>
          <td>
            <?php if ($locked): ?>
              <span class="badge bg-warning text-dark"><i class="bi bi-lock-fill"></i> Khóa</span>
            <?php else: ?>
              <span class="badge bg-success"><i class="bi bi-unlock"></i> Mở</span>
            <?php endif; ?>
          </td>
          <td class="text-nowrap">
            <a class="btn btn-sm <?= $locked ? 'btn-outline-success' : 'btn-outline-warning' ?>"
               href="<?= URLROOT ?>/admin/toggleLock/<?= (int)$ls['id'] ?>?back=<?= urlencode(URLROOT . '/admin/lessons/' . (int)($course['id'] ?? 0)) ?>"
               title="<?= $locked ? 'Mở khóa' : 'Khóa bài' ?>">
              <i class="bi bi-<?= $locked ? 'unlock' : 'lock' ?>"></i>
            </a>
            <?php if (strtolower($course['skill'] ?? '') === 'vocabulary'): ?>
            <a class="btn btn-sm btn-outline-info"
               href="<?= URLROOT ?>/admin/flashcards/<?= (int)$ls['id'] ?>">Flashcards</a>
            <?php endif; ?>
            <a class="btn btn-sm btn-outline-secondary"
               href="<?= URLROOT ?>/admin/lessonForm/<?= (int)($course['id'] ?? 0) ?>/<?= (int)$ls['id'] ?>">Sửa</a>
            <a class="btn btn-sm btn-outline-danger"
               href="<?= URLROOT ?>/admin/lessonDelete/<?= (int)($course['id'] ?? 0) ?>/<?= (int)$ls['id'] ?>"
               onclick="return confirm('Xóa bài này?')">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($data['lessons'])): ?>
        <tr>
          <td colspan="5" class="text-center text-muted py-4">Chưa có bài học trong khóa này</td>
        </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
