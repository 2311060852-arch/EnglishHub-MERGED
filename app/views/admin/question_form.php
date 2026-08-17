<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php';
$q = $data['question'] ?? null;
?>
<?php if (!empty($data['error'])): ?><div class="alert alert-danger"><?= htmlspecialchars($data['error']) ?></div><?php endif; ?>
<form method="post" class="admin-table-card p-4" style="max-width:720px">
  <div class="mb-3">
    <label class="form-label fw-semibold">Nội dung câu hỏi *</label>
    <textarea name="question_text" class="form-control" rows="3" required><?= htmlspecialchars($q['question_text'] ?? '') ?></textarea>
  </div>
  <div class="row g-2 mb-3">
    <div class="col-md-6"><label class="form-label">A</label><input name="option_a" class="form-control" value="<?= htmlspecialchars($q['option_a'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">B</label><input name="option_b" class="form-control" value="<?= htmlspecialchars($q['option_b'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">C</label><input name="option_c" class="form-control" value="<?= htmlspecialchars($q['option_c'] ?? '') ?>"></div>
    <div class="col-md-6"><label class="form-label">D</label><input name="option_d" class="form-control" value="<?= htmlspecialchars($q['option_d'] ?? '') ?>"></div>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-md-3">
      <label class="form-label">Đáp án đúng</label>
      <select name="correct_option" class="form-select">
        <?php foreach (['A','B','C','D'] as $opt): ?>
          <option value="<?= $opt ?>" <?= (($q['correct_option']??'A')===$opt)?'selected':'' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Loại</label>
      <select name="type" class="form-select">
        <?php foreach (['lesson'=>'Bài học','placement'=>'Placement','quiz'=>'Quiz'] as $k=>$lab): ?>
          <option value="<?= $k ?>" <?= (($q['type']??'lesson')===$k)?'selected':'' ?>><?= $lab ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-3">
      <label class="form-label">Kỹ năng</label>
      <select name="skill" class="form-select">
        <option value="">—</option>
        <?php foreach (['grammar'=>'Grammar','reading'=>'Reading','writing'=>'Writing','speaking'=>'Speaking','vocabulary'=>'Vocabulary'] as $k=>$lab): ?>
          <option value="<?= $k ?>" <?= (($q['skill']??'')===$k)?'selected':'' ?>><?= $lab ?></option>
        <?php endforeach; ?>
      </select>
      <div class="form-text">Placement: không dùng Listening</div>
    </div>
    <div class="col-md-3">
      <label class="form-label">Bài học</label>
      <select name="lesson_id" class="form-select">
        <option value="">—</option>
        <?php foreach (($data['lessons'] ?? []) as $ls): ?>
          <option value="<?= (int)$ls['id'] ?>" <?= ((int)($q['lesson_id']??0)===(int)$ls['id'])?'selected':'' ?>>
            #<?= (int)$ls['id'] ?> · <?= htmlspecialchars(mb_substr($ls['title']??'',0,40)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Khóa học</label>
    <select name="course_id" class="form-select">
      <option value="">—</option>
      <?php foreach (($data['courses'] ?? []) as $c): ?>
        <option value="<?= (int)$c['id'] ?>" <?= ((int)($q['course_id']??0)===(int)$c['id'])?'selected':'' ?>>
          <?= htmlspecialchars($c['title'] ?? '') ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Giải thích</label>
    <textarea name="explanation" class="form-control" rows="2"><?= htmlspecialchars($q['explanation'] ?? '') ?></textarea>
  </div>
  <button type="submit" class="btn btn-success">Lưu</button>
  <a href="<?= URLROOT ?>/admin/questions" class="btn btn-link">Hủy</a>
</form>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
