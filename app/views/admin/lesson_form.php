<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php';
$ls = $data['lesson'] ?? null;
$course = $data['course'] ?? null;
$courses = $data['courses'] ?? [];
$fromAll = !empty($data['from_all']) || isset($_GET['from_all']);
$selectedCid = (int)($course['id'] ?? $ls['course_id'] ?? 0);

// skill hiện tại (từ course gắn bài, hoặc GET)
$skill = strtolower($data['skill'] ?? $course['skill'] ?? $_GET['skill'] ?? 'grammar');
$allowedSkills = ['grammar', 'reading', 'writing', 'vocabulary'];
if (!in_array($skill, $allowedSkills, true)) {
    $skill = 'grammar';
}

// map course_id theo skill nếu có
$skillCourseMap = [];
foreach ($courses as $c) {
    $sk = strtolower($c['skill'] ?? '');
    if (in_array($sk, $allowedSkills, true) && empty($skillCourseMap[$sk])) {
        $skillCourseMap[$sk] = (int)$c['id'];
    }
}
if ($selectedCid <= 0 && !empty($skillCourseMap[$skill])) {
    $selectedCid = $skillCourseMap[$skill];
}

$content = $ls['content'] ?? '';
// Parse markdown sections if editing
function eh_extract_section($text, $names) {
    foreach ((array)$names as $name) {
        $pat = '/\*\*' . preg_quote($name, '/') . '\*\*\s*\n(.*?)(?=\n\*\*[A-Za-z]|\z)/is';
        if (preg_match($pat, $text, $m)) {
            return trim($m[1]);
        }
    }
    return '';
}
$sec_form      = eh_extract_section($content, ['Form', 'Cấu trúc']);
$sec_examples  = eh_extract_section($content, ['Examples', 'Ví dụ']);
$sec_practice  = eh_extract_section($content, ['Practice A', 'Practice', 'Luyện tập']);
$sec_answers   = eh_extract_section($content, ['Answers', 'Đáp án']);
$sec_passage   = eh_extract_section($content, ['Passage', 'Reading', 'Đoạn văn']);
$sec_prompt    = eh_extract_section($content, ['Prompt', 'Đề bài', 'Writing task']);
$sec_sample    = eh_extract_section($content, ['Sample', 'Bài mẫu']);
$sec_tips      = eh_extract_section($content, ['Tips', 'Gợi ý']);
$sec_words     = eh_extract_section($content, ['Word list', 'Từ vựng', 'Vocabulary']);
$sec_phonetic  = eh_extract_section($content, ['Phonetics', 'Phiên âm', 'IPA']);
// fallback: nếu không parse được, đổ full content vào khung chính
$hasStructured = ($sec_form || $sec_examples || $sec_practice || $sec_passage || $sec_prompt || $sec_words);
?>

<style>
  .lf-card {
    background:#fff; border:1px solid #e2e8f0; border-radius:1rem;
    box-shadow:0 1px 3px rgba(15,23,42,.04); padding:1.35rem 1.5rem;
    max-width:880px;
  }
  .lf-label { font-size:.8rem; font-weight:600; color:#475569; margin-bottom:.35rem; }
  .lf-skill-banner {
    border-radius:.85rem; padding:.85rem 1.1rem; margin-bottom:1.15rem;
    display:flex; align-items:center; gap:.65rem;
  }
</style>

<?php if (!empty($data['error'])): ?>
  <div class="alert alert-danger border-0 shadow-sm rounded-3"><?= htmlspecialchars($data['error']) ?></div>
<?php endif; ?>
<?php if (!empty($data['flash'])): ?>
  <div class="alert alert-success border-0 shadow-sm rounded-3"><?= htmlspecialchars($data['flash']) ?></div>
<?php endif; ?>

<?php
$skillMeta = [
  'grammar'     => ['Ngữ pháp', 'bi-journal-text', '#6366f1'],
  'reading'     => ['Đọc hiểu', 'bi-book', '#0d9488'],
  'writing'     => ['Viết', 'bi-pencil-square', '#ea580c'],
  'vocabulary'  => ['Từ vựng', 'bi-card-text', '#2563eb'],
];
$sm = $skillMeta[$skill] ?? $skillMeta['grammar'];
?>
<div class="lf-skill-banner mb-3" style="background:<?= $sm[2] ?>14;border:1px solid <?= $sm[2] ?>33">
  <i class="bi <?= $sm[1] ?> fs-4" style="color:<?= $sm[2] ?>"></i>
  <div>
    <div class="fw-bold" style="color:<?= $sm[2] ?>"><?= !empty($ls) ? 'Sửa bài học' : 'Thêm bài học' ?> · <?= $sm[0] ?></div>
    <div class="small text-muted">Chọn kỹ năng ở menu trái · Điền nội dung khung bên dưới</div>
  </div>
</div>

<form method="post" enctype="multipart/form-data" class="lf-card" id="lessonSkillForm">
  <?php if ($fromAll): ?><input type="hidden" name="from_all" value="1"><?php endif; ?>
  <input type="hidden" name="skill" value="<?= htmlspecialchars($skill) ?>">
  <input type="hidden" name="course_id" id="course_id" value="<?= (int)$selectedCid ?>">

  <?php if (empty($skillCourseMap)): ?>
    <div class="alert alert-warning small">
      Chưa có “nhóm skill” trong DB. Import seed hoặc tạo 4 khóa ẩn (grammar/reading/writing/vocabulary) để gắn bài học.
      Tạm thời chọn course_id thủ công bên dưới.
      <select name="course_id" class="form-select form-select-sm mt-2" required>
        <option value="">— Chọn —</option>
        <?php foreach ($courses as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $selectedCid === (int)$c['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars(($c['title'] ?? '') . ' (' . ($c['skill'] ?? '') . ')') ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
  <?php else: ?>
    <script>
      // cập nhật course_id theo skill đã chọn
      document.getElementById('course_id').value = <?= (int)($skillCourseMap[$skill] ?? $selectedCid) ?>;
    </script>
  <?php endif; ?>

  <div class="mb-3">
    <label class="form-label fw-semibold">Tên bài học *</label>
    <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($ls['title'] ?? '') ?>"
           placeholder="<?= $skill === 'grammar' ? 'VD: Present Simple' : ($skill === 'reading' ? 'VD: Reading – Daily routines' : ($skill === 'writing' ? 'VD: Writing an email' : 'VD: Family vocabulary')) ?>">
  </div>

  <div class="row g-3 mb-3">
    <div class="col-md-6">
      <label class="form-label">Level</label>
      <select name="level" class="form-select">
        <?php foreach (['A1','A2','B1','B2','C1'] as $lv): ?>
          <option value="<?= $lv ?>" <?= (($data['level'] ?? $course['level'] ?? 'A1') === $lv) ? 'selected' : '' ?>><?= $lv ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-6 d-flex align-items-end">
      <div class="form-check">
        <input type="checkbox" name="is_locked" class="form-check-input" id="lk" <?= !empty($ls['is_locked'])?'checked':'' ?>>
        <label class="form-check-label" for="lk">Khóa bài (bắt đăng nhập)</label>
      </div>
    </div>
  </div>
  <input type="hidden" name="order_num" value="<?= (int)($ls['order_num'] ?? 1) ?>">

  <div class="mb-3 p-3 border rounded-3" style="background:#f8fafc">
    <label class="form-label fw-semibold mb-2">
      <i class="bi bi-image me-1"></i>Ảnh minh họa bài học
    </label>
    <?php if (!empty($ls['image'])): ?>
      <div class="mb-2 d-flex align-items-center gap-3">
        <img src="<?= (preg_match('#^https?://#i', $ls['image']??'') ? $ls['image'] : (URLROOT . '/uploads/lesson/' . basename($ls['image']))) ?>"
             alt="" style="max-height:96px;border-radius:10px;object-fit:cover" class="border shadow-sm">
        <div class="small text-muted">Đang dùng: <code><?= htmlspecialchars($ls['image']) ?></code><br>Chọn file mới bên dưới để thay.</div>
      </div>
    <?php endif; ?>
    <input type="file" name="image_file" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp">
    <input type="hidden" name="image" value="<?= htmlspecialchars($ls['image'] ?? '') ?>">
    <div class="form-text mb-0">Chọn file từ máy (jpg / png / gif / webp · ≤ 5MB) · giống form bài kiểm tra · lưu <code>uploads/lesson/</code></div>
  </div>

  <!-- ========== FRAME THEO SKILL ========== -->
  <?php if ($skill === 'grammar'): ?>
    <div class="border rounded-3 p-3 mb-3" style="border-color:#c7d2fe!important;background:#f5f3ff">
      <div class="fw-semibold mb-2" style="color:#4f46e5"><i class="bi bi-journal-text me-1"></i>Khung Ngữ pháp</div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Form / Cấu trúc</label>
        <textarea name="sec_form" class="form-control" rows="3" placeholder="I/you/we/they + V1 · he/she/it + V-s/es"><?= htmlspecialchars($sec_form ?: (!$hasStructured ? $content : '')) ?></textarea>
      </div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Examples</label>
        <textarea name="sec_examples" class="form-control" rows="3" placeholder="1. She works every day."><?= htmlspecialchars($sec_examples) ?></textarea>
      </div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Practice</label>
        <textarea name="sec_practice" class="form-control" rows="3" placeholder="1. He (work) ___ in an office."><?= htmlspecialchars($sec_practice) ?></textarea>
      </div>
      <div class="mb-0">
        <label class="form-label small fw-semibold">Answers</label>
        <textarea name="sec_answers" class="form-control" rows="2" placeholder="1. works"><?= htmlspecialchars($sec_answers) ?></textarea>
      </div>
    </div>

  <?php elseif ($skill === 'reading'): ?>
    <div class="border rounded-3 p-3 mb-3" style="border-color:#99f6e4!important;background:#f0fdfa">
      <div class="fw-semibold mb-2" style="color:#0d9488"><i class="bi bi-book me-1"></i>Khung Đọc hiểu</div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Passage (đoạn văn)</label>
        <textarea name="sec_passage" class="form-control" rows="6" placeholder="Tom works in a bank..."><?= htmlspecialchars($sec_passage ?: (!$hasStructured ? $content : '')) ?></textarea>
      </div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Questions</label>
        <textarea name="sec_practice" class="form-control" rows="4" placeholder="1. Where does Tom work?"><?= htmlspecialchars($sec_practice) ?></textarea>
      </div>
      <div class="mb-0">
        <label class="form-label small fw-semibold">Answers</label>
        <textarea name="sec_answers" class="form-control" rows="2"><?= htmlspecialchars($sec_answers) ?></textarea>
      </div>
    </div>

  <?php elseif ($skill === 'writing'): ?>
    <div class="border rounded-3 p-3 mb-3" style="border-color:#fdba74!important;background:#fff7ed">
      <div class="fw-semibold mb-2" style="color:#ea580c"><i class="bi bi-pencil-square me-1"></i>Khung Viết</div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Prompt / Đề bài</label>
        <textarea name="sec_prompt" class="form-control" rows="3" placeholder="Write an email to apply for a part-time job..."><?= htmlspecialchars($sec_prompt ?: (!$hasStructured ? $content : '')) ?></textarea>
      </div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Sample (bài mẫu)</label>
        <textarea name="sec_sample" class="form-control" rows="5"><?= htmlspecialchars($sec_sample) ?></textarea>
      </div>
      <div class="mb-0">
        <label class="form-label small fw-semibold">Tips</label>
        <textarea name="sec_tips" class="form-control" rows="3" placeholder="Use formal greeting; state purpose clearly..."><?= htmlspecialchars($sec_tips) ?></textarea>
      </div>
    </div>

  <?php else: /* vocabulary */ ?>
    <div class="border rounded-3 p-3 mb-3" style="border-color:#93c5fd!important;background:#eff6ff">
      <div class="fw-semibold mb-2" style="color:#2563eb"><i class="bi bi-card-text me-1"></i>Khung Từ vựng</div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Word list *</label>
        <textarea name="sec_words" class="form-control" rows="4" placeholder="father – bố&#10;mother – mẹ&#10;brother – anh/em trai"><?= htmlspecialchars($sec_words ?: (!$hasStructured ? $content : '')) ?></textarea>
        <div class="form-text">Mỗi dòng: từ – nghĩa</div>
      </div>
      <div class="mb-2">
        <label class="form-label small fw-semibold"><i class="bi bi-soundwave me-1"></i>Phiên âm (IPA)</label>
        <textarea name="sec_phonetic" class="form-control" rows="4" placeholder="father – /ˈfɑːðə(r)/&#10;mother – /ˈmʌðə(r)/&#10;brother – /ˈbrʌðə(r)/"><?= htmlspecialchars($sec_phonetic ?? '') ?></textarea>
        <div class="form-text">Mỗi dòng: từ – /phiên âm/</div>
      </div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Examples</label>
        <textarea name="sec_examples" class="form-control" rows="3" placeholder="1. This is my father."><?= htmlspecialchars($sec_examples) ?></textarea>
      </div>
      <div class="mb-2">
        <label class="form-label small fw-semibold">Practice</label>
        <textarea name="sec_practice" class="form-control" rows="3"><?= htmlspecialchars($sec_practice) ?></textarea>
      </div>
      <div class="mb-0">
        <label class="form-label small fw-semibold">Answers</label>
        <textarea name="sec_answers" class="form-control" rows="2"><?= htmlspecialchars($sec_answers) ?></textarea>
      </div>
    </div>
  <?php endif; ?>



  <button type="submit" class="btn btn-success">Lưu bài học</button>
  <a href="<?= URLROOT ?>/admin/allLessons" class="btn btn-link">Hủy</a>
</form>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
