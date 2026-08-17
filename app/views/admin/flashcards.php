<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php';
$lesson = $data['lesson'];
?>
<?php if (!empty($data['flash'])): ?><div class="alert alert-success py-2"><?= htmlspecialchars($data['flash']) ?></div><?php endif; ?>
<?php if (!empty($data['error'])): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($data['error']) ?></div><?php endif; ?>
<p class="text-muted small">
  <a href="<?= URLROOT ?>/admin/allLessons">← Bài học</a> ·
  <?= htmlspecialchars($lesson['title'] ?? '') ?>
</p>
<div class="row g-3">
  <div class="col-lg-5">
    <form method="post" class="admin-table-card p-3">
      <div class="card-head border-0 px-0 pt-0">Thêm flashcard</div>
      <div class="mb-2">
        <label class="form-label small">Mặt trước (EN) *</label>
        <input name="front_text" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label small">Phiên âm</label>
        <input name="phonetic" class="form-control" placeholder="/ˈfɑːðə(r)/">
      </div>
      <div class="mb-2">
        <label class="form-label small">Mặt sau (VN) *</label>
        <input name="back_text" class="form-control" required>
      </div>
      <div class="mb-2">
        <label class="form-label small">Thứ tự</label>
        <input type="number" name="order_num" class="form-control" value="1">
      </div>
      <button class="btn btn-success btn-sm">Thêm</button>
    </form>
  </div>
  <div class="col-lg-7">
    <div class="admin-table-card">
      <div class="card-head">Danh sách (<?= count($data['cards'] ?? []) ?>)</div>
      <div class="table-responsive">
        <table class="table table-sm mb-0 align-middle">
          <thead class="table-light"><tr><th>#</th><th>Front</th><th>Phonetic</th><th>Back</th><th></th></tr></thead>
          <tbody>
          <?php foreach (($data['cards'] ?? []) as $c): ?>
            <tr>
              <td><?= (int)($c['order_num'] ?? 0) ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($c['front_text'] ?? '') ?></td>
              <td class="small text-muted"><?= htmlspecialchars($c['phonetic'] ?? '') ?></td>
              <td><?= htmlspecialchars($c['back_text'] ?? '') ?></td>
              <td>
                <a class="btn btn-sm btn-outline-danger"
                   href="<?= URLROOT ?>/admin/flashcardDelete/<?= (int)$lesson['id'] ?>/<?= (int)$c['id'] ?>"
                   onclick="return confirm('Xóa?')">Xóa</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($data['cards'])): ?>
            <tr><td colspan="5" class="text-muted text-center">Chưa có thẻ</td></tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
