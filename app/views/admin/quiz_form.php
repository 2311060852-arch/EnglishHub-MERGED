<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php';
$quiz = $data['quiz'] ?? null;
$questions = $data['questions'] ?? [];
$isEdit = !empty($quiz['id']);
?>
<style>
  .qf-wrap { max-width: 920px; margin: 0 auto; }
  .qf-card {
    background: #fff; border: 1px solid #e8eef5; border-radius: 16px;
    box-shadow: 0 4px 20px rgba(15,23,42,.04); padding: 1.5rem 1.6rem; margin-bottom: 1.25rem;
  }
  .qf-title { font-weight: 800; color: #0f172a; font-size: 1.35rem; }
  .qf-sub { color: #64748b; font-size: .9rem; }
  .qf-label { font-size: .82rem; font-weight: 600; color: #334155; margin-bottom: .4rem; }
  .qf-label .req { color: #ef4444; }
  .q-block {
    border: 1px solid #e8eef5; border-radius: 14px; padding: 1.15rem 1.25rem;
    background: #fafbfc; margin-bottom: 1rem; position: relative;
  }
  .q-block .q-head {
    display: flex; justify-content: space-between; align-items: center; margin-bottom: .85rem;
  }
  .q-block .q-badge {
    background: #eef2ff; color: #4f46e5; font-weight: 700; font-size: .78rem;
    padding: .3rem .65rem; border-radius: 999px;
  }
  .opt-row {
    display: flex; align-items: center; gap: .65rem;
    background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;
    padding: .45rem .65rem; margin-bottom: .5rem;
  }
  .opt-row:focus-within { border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
  .opt-letter {
    width: 28px; height: 28px; border-radius: 8px; background: #f1f5f9;
    display: inline-flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: .8rem; color: #475569; flex-shrink: 0;
  }
  .opt-row input[type="text"] { border: 0; box-shadow: none; flex: 1; padding: .25rem .2rem; background: transparent; }
  .opt-row input[type="text"]:focus { outline: none; box-shadow: none; }
  .opt-correct { flex-shrink: 0; display: flex; align-items: center; gap: .3rem; font-size: .75rem; color: #64748b; }
  .btn-save {
    background: #2563eb; border: none; color: #fff; font-weight: 600;
    padding: .65rem 1.4rem; border-radius: 10px;
  }
  .btn-save:hover { background: #1d4ed8; color: #fff; }
</style>

<div class="qf-wrap">
<?php if (!empty($data['flash'])): ?>
  <div class="alert alert-success border-0 shadow-sm rounded-3 py-2"><?= htmlspecialchars($data['flash']) ?></div>
<?php endif; ?>
<?php if (!empty($data['error'])): ?>
  <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2"><?= htmlspecialchars($data['error']) ?></div>
<?php endif; ?>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
  <div>
    <div class="qf-title"><?= $isEdit ? 'Sửa bài kiểm tra' : 'Thêm bài kiểm tra' ?></div>
    <p class="qf-sub mb-0">Tạo đề và thêm câu hỏi (kỹ năng · nội dung · đáp án đúng)</p>
  </div>
  <a href="<?= URLROOT ?>/admin/quizzes" class="btn btn-sm btn-outline-secondary rounded-pill">
    <i class="bi bi-arrow-left me-1"></i>Quay lại
  </a>
</div>

<form method="post" enctype="multipart/form-data"
      action="<?= URLROOT ?>/admin/quizForm<?= $isEdit ? '/' . (int)$quiz['id'] : '' ?>">

  <!-- Meta đề -->
  <div class="qf-card">
    <div class="row g-3">
      <div class="col-12">
        <div class="qf-label">Tiêu đề đề thi <span class="req">*</span></div>
        <input type="text" name="title" class="form-control form-control-lg" required
               value="<?= htmlspecialchars($quiz['title'] ?? '') ?>"
               placeholder="VD: Kiểm tra tổng hợp A2">
      </div>
      <div class="col-12">
        <div class="qf-label">Mô tả</div>
        <textarea name="description" class="form-control" rows="2"
                  placeholder="Mô tả ngắn cho học viên…"><?= htmlspecialchars($quiz['description'] ?? '') ?></textarea>
      </div>
      <div class="col-md-4">
        <div class="qf-label">Thời gian (phút)</div>
        <input type="number" name="time_limit_min" class="form-control" min="1"
               value="<?= (int)($quiz['time_limit_min'] ?? 20) ?>">
      </div>
      <div class="col-md-4">
        <div class="qf-label">Điểm đạt (%)</div>
        <input type="number" name="pass_score" class="form-control" min="0" max="100"
               value="<?= (int)($quiz['pass_score'] ?? 60) ?>">
      </div>
      <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch">
          <input type="checkbox" class="form-check-input" name="is_active" id="act"
                 <?= (!isset($quiz['is_active']) || !empty($quiz['is_active'])) ? 'checked' : '' ?>>
          <label class="form-check-label fw-semibold" for="act">Mở cho học viên</label>
        </div>
      </div>
    </div>
  </div>

  <?php if ($isEdit && !empty($questions)): ?>
  <div class="qf-card">
    <div class="fw-bold mb-3">Câu hỏi đã có (<?= count($questions) ?>)</div>
    <div class="table-responsive">
      <table class="table table-sm table-hover align-middle mb-0">
        <thead class="table-light">
          <tr><th>#</th><th>Nội dung</th><th>Đáp án</th><th>Skill</th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($questions as $i => $q): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td class="small" style="max-width:320px"><?= htmlspecialchars(mb_substr($q['question_text'] ?? '', 0, 90)) ?></td>
            <td><span class="badge text-bg-primary rounded-pill"><?= htmlspecialchars($q['correct_option'] ?? '') ?></span></td>
            <td class="small"><?= htmlspecialchars($q['skill'] ?? '—') ?></td>
            <td><a class="btn btn-sm btn-outline-secondary" href="<?= URLROOT ?>/admin/questionForm/<?= (int)$q['id'] ?>">Sửa</a></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endif; ?>

  <!-- Thêm câu hỏi theo design -->
  <div class="qf-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div class="fw-bold">Thêm câu hỏi mới</div>
      <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" id="btnAddQ">
        <i class="bi bi-plus-lg me-1"></i>Thêm câu hỏi
      </button>
    </div>
    <div id="qRows"></div>
  </div>

  <div class="d-flex justify-content-end gap-2 mb-4">
    <a href="<?= URLROOT ?>/admin/quizzes" class="btn btn-outline-secondary px-4">Hủy bỏ</a>
    <button type="submit" class="btn btn-save">
      <i class="bi bi-save me-1"></i><?= $isEdit ? 'Lưu thay đổi' : 'Lưu đề thi' ?>
    </button>
  </div>
</form>
</div>

<template id="qRowTpl">
  <div class="q-block">
    <div class="q-head">
      <span class="q-badge">Câu hỏi <span class="q-index">1</span></span>
      <button type="button" class="btn btn-sm btn-outline-danger btn-rm">
        <i class="bi bi-trash"></i>
      </button>
    </div>

    <div class="row g-3 mb-3">
      <div class="col-md-6">
        <div class="qf-label">1. Kỹ năng (Skill) <span class="req">*</span></div>
        <select name="q_skill[]" class="form-select" required>
          <option value="grammar">Ngữ pháp (Grammar)</option>
          <option value="vocabulary">Từ vựng (Vocabulary)</option>
          <option value="reading">Đọc (Reading)</option>
          <option value="writing">Viết (Writing)</option>
          <option value="listening">Nghe (Listening)</option>
        </select>
      </div>
      <div class="col-md-6">
        <div class="qf-label">2. Level <span class="req">*</span></div>
        <select name="q_level[]" class="form-select">
          <option value="A1">A1 – Beginner</option>
          <option value="A2" selected>A2 – Elementary</option>
          <option value="B1">B1 – Intermediate</option>
          <option value="B2">B2 – Upper-Intermediate</option>
          <option value="C1">C1 – Advanced</option>
        </select>
      </div>
    </div>

    <div class="mb-3">
      <div class="qf-label">3. Nội dung câu hỏi <span class="req">*</span></div>
      <textarea name="q_text[]" class="form-control" rows="3"
                placeholder="Nhập nội dung câu hỏi đầy đủ…" required></textarea>
    </div>

    <div class="mb-2">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <div class="qf-label mb-0">4. Các lựa chọn đáp án <span class="req">*</span></div>
        <span class="small text-muted">5. Đáp án đúng →</span>
      </div>
      <?php foreach (['A','B','C','D'] as $L):
        $name = 'q_' . strtolower($L) . '[]';
      ?>
      <div class="opt-row">
        <span class="opt-letter"><?= $L ?></span>
        <input type="text" name="<?= $name ?>" placeholder="Nhập đáp án <?= $L ?>" <?= in_array($L, ['A','B'], true) ? 'required' : '' ?>>
        <label class="opt-correct">
          <input type="radio" name="q_correct_radio_IDX" value="<?= $L ?>" class="form-check-input q-correct-radio" <?= $L === 'A' ? 'checked' : '' ?>>
          Đúng
        </label>
      </div>
      <?php endforeach; ?>
      <input type="hidden" name="q_correct[]" class="q-correct-hidden" value="A">
    </div>

    <div class="row g-2 mt-1">
      <div class="col-md-8">
        <div class="qf-label">Giải thích (tuỳ chọn)</div>
        <input type="text" name="q_explain[]" class="form-control form-control-sm" placeholder="Giải thích đáp án…">
      </div>
      <div class="col-md-4">
        <div class="qf-label">Ảnh minh họa</div>
        <input type="file" name="q_image[]" class="form-control form-control-sm" accept="image/*">
      </div>
    </div>
  </div>
</template>

<script>
(function(){
  const box = document.getElementById('qRows');
  const tpl = document.getElementById('qRowTpl');
  let seq = 0;

  function wireCorrect(row) {
    const radios = row.querySelectorAll('.q-correct-radio');
    const hidden = row.querySelector('.q-correct-hidden');
    radios.forEach(function(r){
      r.addEventListener('change', function(){
        if (this.checked) hidden.value = this.value;
      });
    });
  }

  function renumber(){
    box.querySelectorAll('.q-block').forEach(function(row, i){
      var n = row.querySelector('.q-index');
      if (n) n.textContent = i + 1;
    });
  }

  function addRow(){
    seq++;
    const html = tpl.innerHTML.replace(/q_correct_radio_IDX/g, 'q_correct_radio_' + seq);
    const wrap = document.createElement('div');
    wrap.innerHTML = html;
    const row = wrap.firstElementChild;
    row.querySelector('.btn-rm').addEventListener('click', function(){
      row.remove();
      renumber();
    });
    wireCorrect(row);
    box.appendChild(row);
    renumber();
  }

  document.getElementById('btnAddQ').addEventListener('click', addRow);
  addRow();
})();
</script>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
