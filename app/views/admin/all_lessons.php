<?php require dirname(__DIR__) . '/layouts/admin_layout_start.php';
$lessons = $data['lessons'] ?? [];
$q = trim($data['q'] ?? $_GET['q'] ?? '');
$skillFilter = strtolower(trim($data['skill'] ?? $_GET['skill'] ?? ''));
$q = trim($data['q'] ?? $q);
$allowedSkills = ['grammar', 'reading', 'writing', 'vocabulary'];
if (!in_array($skillFilter, $allowedSkills, true)) {
    $skillFilter = '';
}

// Lọc phía view (nhanh, không cần đổi model)
$filtered = array_values(array_filter($lessons, function ($ls) use ($q, $skillFilter) {
    if ($skillFilter !== '' && strtolower($ls['skill'] ?? '') !== $skillFilter) {
        return false;
    }
    if ($q === '') return true;
    $hay = mb_strtolower(
        ($ls['title'] ?? '') . ' ' .
        ($ls['course_title'] ?? '') . ' ' .
        ($ls['skill'] ?? '') . ' ' .
        ($ls['level_name'] ?? '')
    );
    return mb_strpos($hay, mb_strtolower($q)) !== false;
}));

$skillColors = [
    'grammar' => '#6366f1',
    'reading' => '#0d9488',
    'writing' => '#ea580c',
    'vocabulary' => '#2563eb',
];
?>
<?php if (!empty($data['flash'])): ?>
  <div class="alert alert-success border-0 shadow-sm rounded-3 py-2"><?= htmlspecialchars($data['flash']) ?></div>
<?php endif; ?>

<?php
$skillLabels = [
  'grammar' => ['Grammar', 'Ngữ pháp', '#6366f1', 'bi-journal-text'],
  'reading' => ['Reading', 'Đọc hiểu', '#0d9488', 'bi-book'],
  'writing' => ['Writing', 'Viết', '#ea580c', 'bi-pencil-square'],
  'vocabulary' => ['Vocabulary', 'Từ vựng', '#2563eb', 'bi-card-text'],
];
$skMeta = $skillFilter !== '' ? ($skillLabels[$skillFilter] ?? null) : null;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <?php if ($skMeta): ?>
      <h5 class="fw-bold mb-1">
        <i class="bi <?= $skMeta[3] ?> me-1" style="color:<?= $skMeta[2] ?>"></i>
        Bài học · <?= htmlspecialchars($skMeta[0]) ?>
        <span class="badge rounded-pill ms-1" style="background:<?= $skMeta[2] ?>18;color:<?= $skMeta[2] ?>"><?= htmlspecialchars($skMeta[1]) ?></span>
      </h5>
      <p class="text-muted small mb-0"><?= count($filtered) ?> bài trong kỹ năng này</p>
    <?php else: ?>
      <h5 class="fw-bold mb-1">Quản lý bài học</h5>
      <p class="text-muted small mb-0">
        Chọn skill ở menu trái để xem danh sách ·
        <i class="bi bi-lock-fill text-warning"></i> Khóa = bắt đăng nhập
      </p>
    <?php endif; ?>
  </div>
  <div class="d-flex gap-2">
    <?php if ($skillFilter !== ''): ?>
      <a href="<?= URLROOT ?>/admin/lessonForm?from_all=1&skill=<?= urlencode($skillFilter) ?>"
         class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>Thêm bài <?= htmlspecialchars(ucfirst($skillFilter)) ?>
      </a>
      <a href="<?= URLROOT ?>/admin/allLessons" class="btn btn-outline-secondary">Tất cả bài</a>
    <?php else: ?>
      <a href="<?= URLROOT ?>/admin/lessonForm?from_all=1&skill=grammar" class="btn btn-success">
        <i class="bi bi-plus-lg me-1"></i>Thêm bài học
      </a>
    <?php endif; ?>
  </div>
</div>

<?php if ($skillFilter !== ''): ?>
  <?php /* Đang xem 1 skill (từ menu) — chỉ tìm trong skill đó */ ?>
  <form method="get" action="<?= URLROOT ?>/admin/allLessons" class="admin-table-card p-3 mb-3">
    <input type="hidden" name="skill" value="<?= htmlspecialchars($skillFilter) ?>">
    <div class="row g-2 align-items-end">
      <div class="col-md-9">
        <label class="form-label small fw-semibold mb-1">Tìm trong <?= htmlspecialchars(ucfirst($skillFilter)) ?></label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control"
                 value="<?= htmlspecialchars($q) ?>"
                 placeholder="Tên bài, level…">
        </div>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-fill">
          <i class="bi bi-search me-1"></i>Tìm
        </button>
        <?php if ($q !== ''): ?>
          <a href="<?= URLROOT ?>/admin/allLessons?skill=<?= urlencode($skillFilter) ?>" class="btn btn-outline-secondary">Xóa</a>
        <?php endif; ?>
      </div>
    </div>
    <?php if ($q !== ''): ?>
      <div class="mt-2 small text-muted">
        “<?= htmlspecialchars($q) ?>” · <strong><?= count($filtered) ?></strong> bài
      </div>
    <?php endif; ?>
  </form>
<?php else: ?>
  <?php /* Tất cả bài — tìm + lọc skill */ ?>
  <form method="get" action="<?= URLROOT ?>/admin/allLessons" class="admin-table-card p-3 mb-3">
    <div class="row g-2 align-items-end">
      <div class="col-md-5">
        <label class="form-label small fw-semibold mb-1">Tìm kiếm</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-search"></i></span>
          <input type="text" name="q" class="form-control"
                 value="<?= htmlspecialchars($q) ?>"
                 placeholder="Tên bài, level, skill…">
        </div>
      </div>
      <div class="col-md-4">
        <label class="form-label small fw-semibold mb-1">Phân loại skill</label>
        <select name="skill" class="form-select">
          <option value="">Tất cả kỹ năng</option>
          <?php foreach ($allowedSkills as $sk): ?>
            <option value="<?= $sk ?>"><?= ucfirst($sk) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-fill">
          <i class="bi bi-funnel me-1"></i>Lọc
        </button>
        <?php if ($q !== ''): ?>
          <a href="<?= URLROOT ?>/admin/allLessons" class="btn btn-outline-secondary">Xóa lọc</a>
        <?php endif; ?>
      </div>
    </div>
  </form>
<?php endif; ?>

<div class="admin-table-card">
  <div class="card-head d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span>Danh sách (<?= count($filtered) ?>)</span>
    <?php if ($skillFilter !== ''): ?>
      <a href="<?= URLROOT ?>/admin/lessonForm?from_all=1&skill=<?= urlencode($skillFilter) ?>" class="btn btn-sm btn-success">
        <i class="bi bi-plus-lg"></i> Thêm bài
      </a>
    <?php endif; ?>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Tên bài</th>
          <th>Skill</th>
          <th>Level</th>
          <th>Trạng thái</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($filtered as $ls):
        $locked = !empty($ls['is_locked']);
        $sk = strtolower($ls['skill'] ?? '');
        $color = $skillColors[$sk] ?? '#64748b';
      ?>
        <tr>
          <td class="text-muted"><?= (int)$ls['id'] ?></td>
          <td class="fw-semibold"><?= htmlspecialchars($ls['title'] ?? '') ?></td>
          <td>
            <?php if ($sk !== ''): ?>
              <span class="badge rounded-pill" style="background:<?= $color ?>18;color:<?= $color ?>;border:1px solid <?= $color ?>44">
                <?= htmlspecialchars(ucfirst($sk)) ?>
              </span>
            <?php else: ?>—<?php endif; ?>
          </td>
          <td><?= htmlspecialchars($ls['level_name'] ?? $ls['level'] ?? '') ?></td>
          <td>
            <?php if ($locked): ?>
              <span class="badge bg-warning text-dark"><i class="bi bi-lock-fill"></i> Khóa</span>
            <?php else: ?>
              <span class="badge bg-success"><i class="bi bi-unlock"></i> Mở</span>
            <?php endif; ?>
          </td>
          <td class="text-nowrap">
            <a class="btn btn-sm <?= $locked ? 'btn-outline-success' : 'btn-outline-warning' ?>"
               href="<?= URLROOT ?>/admin/toggleLock/<?= (int)$ls['id'] ?>?back=<?= urlencode(URLROOT.'/admin/allLessons') ?>"
               title="<?= $locked ? 'Mở khóa' : 'Khóa bài' ?>">
              <i class="bi bi-<?= $locked ? 'unlock' : 'lock' ?>"></i>
            </a>
            <?php if (strtolower($ls['skill'] ?? '') === 'vocabulary'): ?>
            <a class="btn btn-sm btn-outline-info" href="<?= URLROOT ?>/admin/flashcards/<?= (int)$ls['id'] ?>" title="Quản lý flashcard (mặt trước / phiên âm / nghĩa)">
              Flashcards
            </a>
            <?php endif; ?>
            <a class="btn btn-sm btn-outline-primary"
               href="<?= URLROOT ?>/admin/lessonForm/<?= (int)($ls['course_id'] ?? 0) ?>/<?= (int)$ls['id'] ?>?from_all=1&skill=<?= urlencode($sk) ?>">Sửa</a>
            <a class="btn btn-sm btn-outline-danger"
               href="<?= URLROOT ?>/admin/lessonDelete/<?= (int)($ls['course_id'] ?? 0) ?>/<?= (int)$ls['id'] ?>"
               onclick="return confirm('Xóa bài này?')">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($filtered)): ?>
        <tr>
          <td colspan="6" class="text-center text-muted py-4">
            Không có bài<?= $skillFilter ? ' ' . htmlspecialchars($skillFilter) : '' ?><?= $q ? ' khớp “' . htmlspecialchars($q) . '”' : '' ?>.
            <?php if ($skillFilter !== ''): ?>
              <div class="mt-3">
                <a href="<?= URLROOT ?>/admin/lessonForm?from_all=1&skill=<?= urlencode($skillFilter) ?>" class="btn btn-success btn-sm">
                  <i class="bi bi-plus-lg me-1"></i>Thêm bài <?= htmlspecialchars(ucfirst($skillFilter)) ?>
                </a>
              </div>
            <?php endif; ?>
          </td>
        </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require dirname(__DIR__) . '/layouts/admin_layout_end.php'; ?>
