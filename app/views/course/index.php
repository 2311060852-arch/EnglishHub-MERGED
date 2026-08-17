<?php require_once dirname(__DIR__) . '/layouts/header.php';
$courses = $data['courses'] ?? [];
$lessons = $data['lessons'] ?? [];
$filterSkill = $data['skill'] ?? null;
$filterLevel = $data['level'] ?? null;
$heading = 'Tất cả khóa học';
if ($filterSkill || $filterLevel) {
  $parts = [];
  if ($filterSkill) $parts[] = ucfirst($filterSkill);
  if ($filterLevel) $parts[] = $filterLevel;
  $heading = implode(' · ', $parts);
}
$loggedIn = !empty($_SESSION['user_id']);

function course_img_src($c) {
  $img = trim($c['image'] ?? '');
  if ($img === '' || $img === 'course_default.jpg') return null;
  if (preg_match('#^https?://#i', $img)) return $img;
  $img = ltrim(str_replace('\\', '/', $img), '/');
  $base = rtrim(URLROOT, '/');
  if (preg_match('#^uploads/#i', $img)) return $base . '/' . $img;
  return $base . '/uploads/courses/' . basename($img);
}
function lesson_card_img($ls) {
  $skill = strtolower(trim($ls['skill'] ?? ''));
  if ($skill !== 'vocabulary') return null;
  $img = trim($ls['image'] ?? '');
  if ($img === '') return null;
  if (preg_match('#^https?://#i', $img)) return $img;
  $img = ltrim(str_replace('\\', '/', $img), '/');
  $base = rtrim(URLROOT, '/');
  if (preg_match('#^uploads/#i', $img)) return $base . '/' . $img;
  return $base . '/uploads/lesson/' . basename($img);
}
?>
<style>
.course-card, .lesson-card {
  border: 1px solid #e2e8f0; border-radius: 1.1rem; overflow: hidden; height: 100%; background: #fff;
  transition: transform .15s, box-shadow .15s;
}
.course-card:hover, .lesson-card:hover { transform: translateY(-3px); box-shadow: 0 10px 24px rgba(15,23,42,.08); }
.cc-img { height: 140px; background: #f8fafc; display: flex; align-items: center; justify-content: center; }
.cc-img img { width: 100%; height: 100%; object-fit: contain; }
.cc-body { padding: 1rem 1.1rem 1.15rem; }
.section-h { font-weight: 800; color: #0f766e; font-size: 1.05rem; margin: 1.5rem 0 .75rem; }
</style>
<div class="container my-4">
  <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <h2 class="fw-bold mb-0" style="color:#0f766e"><?= htmlspecialchars($heading) ?></h2>
    <?php if ($filterSkill || $filterLevel): ?>
      <a href="<?= URLROOT ?>/course" class="btn btn-sm btn-outline-secondary">Xem tất cả</a>
    <?php endif; ?>
  </div>

  <?php if ($filterSkill || $filterLevel): ?>
  <div class="section-h"><i class="bi bi-journal-text me-1"></i> Bài học <?= htmlspecialchars($heading) ?></div>
  <?php if (empty($lessons)): ?>
    <div class="alert alert-light border text-muted">Chưa có bài học cho bộ lọc này. Thêm khóa/bài với skill + level tương ứng trong Admin.</div>
  <?php else: ?>
  <div class="row g-3 mb-4">
    <?php foreach ($lessons as $ls):
      $src = lesson_card_img($ls);
      $can = empty($ls['is_locked']) || $loggedIn;
      $href = $can ? (URLROOT . '/course/lesson/' . (int)$ls['id']) : (URLROOT . '/auth/login');
    ?>
    <div class="col-md-6 col-lg-4">
      <div class="lesson-card">
        <?php if ($src): ?>
        <div class="cc-img"><img src="<?= htmlspecialchars($src) ?>" alt="" loading="lazy" onerror="this.parentElement.style.display='none'"></div>
        <?php endif; ?>
        <div class="cc-body">
          <div class="d-flex flex-wrap gap-1 mb-2">
            <span class="badge bg-secondary"><?= htmlspecialchars($ls['level_name'] ?? '') ?></span>
            <span class="badge" style="background:#e0f2fe;color:#0369a1"><?= htmlspecialchars($ls['skill'] ?? '') ?></span>
            <?php if (empty($ls['is_locked'])): ?>
              <span class="badge" style="background:#ccfbf1;color:#0f766e">Miễn phí</span>
            <?php endif; ?>
          </div>
          <h5 class="fw-bold mb-1" style="font-size:1.05rem"><?= htmlspecialchars($ls['title'] ?? '') ?></h5>
          <p class="text-muted small mb-2"><?= htmlspecialchars($ls['course_title'] ?? '') ?></p>
          <a href="<?= $href ?>" class="btn btn-sm btn-success">
            <?= $can ? 'Làm bài' : 'Đăng nhập' ?>
          </a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
  <?php endif; ?>

  <div class="section-h"><i class="bi bi-collection me-1"></i> Khóa học</div>
  <?php if (empty($courses)): ?>
    <div class="text-center text-muted py-4">
      <p class="mb-2">Chưa có khóa học phù hợp bộ lọc này.</p>
      <a href="<?= URLROOT ?>/course" class="btn btn-link">Xem tất cả khóa học</a>
    </div>
  <?php else: ?>
  <div class="row g-4">
    <?php foreach ($courses as $c):
      $isVocab = strtolower(trim($c['skill'] ?? '')) === 'vocabulary';
      $src = $isVocab ? course_img_src($c) : null;
    ?>
    <div class="col-md-6 col-lg-3">
      <div class="course-card">
        <?php if ($isVocab && $src): ?>
        <div class="cc-img">
          <img src="<?= htmlspecialchars($src) ?>" alt="" loading="lazy" onerror="this.parentElement.style.display='none'">
        </div>
        <?php endif; ?>
        <div class="cc-body">
          <div class="d-flex flex-wrap gap-1 mb-2">
            <span class="badge bg-secondary"><?= htmlspecialchars($c['level'] ?? $c['level_code'] ?? '') ?></span>
            <?php if (!empty($c['skill'])): ?>
              <span class="badge" style="background:#e0f2fe;color:#0369a1"><?= htmlspecialchars($c['skill']) ?></span>
            <?php endif; ?>
          </div>
          <h5 class="fw-bold"><?= htmlspecialchars($c['title']) ?></h5>
          <p class="text-muted small"><?= htmlspecialchars($c['description'] ?? $c['subtitle'] ?? '') ?></p>
          <a href="<?= URLROOT ?>/course/detail/<?= (int)$c['id'] ?>" class="btn btn-sm btn-success">Xem chi tiết</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div>
<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
