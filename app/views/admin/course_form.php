<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php';
$c = $data['course'] ?? null;
?>
<?php if (!empty($data['error'])): ?><div class="alert alert-danger"><?= htmlspecialchars($data['error']) ?></div><?php endif; ?>
<form method="post" class="admin-table-card p-4" style="max-width:720px">
  <div class="mb-3">
    <label class="form-label fw-semibold">Tên khóa học *</label>
    <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($c['title'] ?? '') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Mô tả</label>
    <textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($c['description'] ?? '') ?></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Mục tiêu</label>
    <textarea name="objective" class="form-control" rows="2"><?= htmlspecialchars($c['objective'] ?? '') ?></textarea>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-md-4">
      <label class="form-label">Thời lượng</label>
      <input type="text" name="duration" class="form-control" placeholder="2 weeks" value="<?= htmlspecialchars($c['duration'] ?? '') ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label">Skill</label>
      <select name="skill" class="form-select">
        <?php foreach (['vocabulary','grammar','reading','writing','listening','speaking'] as $s): ?>
          <option value="<?= $s ?>" <?= (($c['skill']??'')===$s)?'selected':'' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-4">
      <label class="form-label">Level</label>
      <select name="level" class="form-select">
        <?php foreach (['PRE-A1','A1','A2','B1','B2','C1','C2'] as $lv): ?>
          <option value="<?= $lv ?>" <?= (($c['level']??'A1')===$lv)?'selected':'' ?>><?= $lv ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Ảnh (URL hoặc tên file)</label>
    <input type="text" name="image" class="form-control" value="<?= htmlspecialchars($c['image'] ?? '') ?>" placeholder="course_default.jpg">
  </div>
  <div class="mb-3 form-check">
    <input type="checkbox" name="is_active" class="form-check-input" id="act" <?= !isset($c['is_active']) || !empty($c['is_active']) ? 'checked' : '' ?>>
    <label class="form-check-label" for="act">Đang mở (is_active)</label>
  </div>
  <button type="submit" class="btn btn-success">Lưu</button>
  <a href="<?= URLROOT ?>/admin/courses" class="btn btn-link">Hủy</a>
</form>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
