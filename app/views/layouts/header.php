<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['title'] ?? 'EnglishHub') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --eh-primary: #4f46e5;
            --eh-primary-dark: #3730a3;
            --eh-success: #059669;
            --eh-bg: #f8fafc;
            --eh-teal: #0d9488;
        }
        body { background: var(--eh-bg); min-height: 100vh; display: flex; flex-direction: column; }
        .navbar-brand { letter-spacing: -0.5px; color: var(--eh-teal) !important; }
        .navbar { box-shadow: 0 1px 3px rgba(0,0,0,.06); background: #fff; }
        .nav-search .form-control:focus {
            box-shadow: none; border-color: #ced4da;
        }
        .nav-search .input-group-text { border-radius: 999px 0 0 999px; }
        .nav-search .form-control { border-radius: 0 999px 999px 0; }
        @media (max-width: 991.98px) {
            .nav-search { width: 100%; }
            .nav-search .input-group { max-width: 100% !important; min-width: 0 !important; }
        }
        .card-hover { transition: transform .2s ease, box-shadow .2s ease; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,.08) !important; }
        .lesson-icon {
            width: 48px; height: 48px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem;
        }
        .progress-thin { height: 6px; border-radius: 99px; }
        .hero-student {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #2563eb 100%);
            border-radius: 1.25rem;
        }
        .stat-pill {
            background: rgba(255,255,255,.15);
            border-radius: 999px;
            padding: .35rem .9rem;
            font-size: .85rem;
        }
        .badge-level { font-weight: 600; letter-spacing: .02em; }
        .section-title { font-weight: 700; letter-spacing: -.02em; }
        .empty-state { padding: 2.5rem 1rem; color: #94a3b8; }
        .empty-state i { font-size: 2.5rem; opacity: .5; }
        .quiz-row, .lesson-row {
            border: 1px solid #e2e8f0;
            border-radius: .85rem;
            transition: border-color .15s, background .15s;
        }
        .quiz-row:hover, .lesson-row:hover {
            border-color: #c7d2fe;
            background: #f5f3ff;
        }

        /* Skill links trên cùng 1 thanh */
        .nav-link.skill-link {
            font-weight: 700;
            font-size: .75rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #334155 !important;
            padding: .7rem .7rem !important;
            position: relative;
            white-space: nowrap;
        }
        .nav-link.skill-link:hover,
        .nav-link.skill-link.show,
        .nav-item:hover > .nav-link.skill-link {
            color: var(--eh-teal) !important;
        }
        .nav-link.skill-link::after {
            content: '';
            position: absolute;
            left: .55rem; right: .55rem; bottom: 0;
            height: 2.5px;
            background: transparent;
            border-radius: 2px 2px 0 0;
            transition: background .15s;
            border: none !important; /* bỏ caret Bootstrap */
        }
        .nav-item:hover > .nav-link.skill-link::after,
        .nav-link.skill-link.show::after {
            background: var(--eh-teal);
        }
        /* Ẩn mũi tên dropdown mặc định của Bootstrap trên skill */
        .nav-link.skill-link.dropdown-toggle::after {
            display: none;
        }

        .skill-dropdown {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 16px 40px rgba(15,23,42,.12);
            padding: .55rem;
            min-width: 300px;
            margin-top: .25rem !important;
        }
        .skill-dropdown .dropdown-item {
            border-radius: .65rem;
            padding: .55rem .75rem;
            display: flex;
            align-items: flex-start;
            gap: .7rem;
            white-space: normal;
        }
        .skill-dropdown .dropdown-item:hover,
        .skill-dropdown .dropdown-item:focus {
            background: #f0fdfa;
        }
        .skill-dropdown .lv-icon {
            width: 34px; height: 34px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
            background: #f1f5f9;
        }
        .skill-dropdown .lv-title {
            font-weight: 700;
            font-size: .88rem;
            line-height: 1.25;
            margin-bottom: .05rem;
        }
        .skill-dropdown .lv-sub {
            font-size: .74rem;
            color: #64748b;
            line-height: 1.3;
        }
        .lv-pre .lv-icon { color: #0ea5e9; background: #e0f2fe; }
        .lv-pre .lv-title { color: #0ea5e9; }
        .lv-a1 .lv-icon { color: #2563eb; background: #dbeafe; }
        .lv-a1 .lv-title { color: #2563eb; }
        .lv-a2 .lv-icon { color: #1d4ed8; background: #dbeafe; }
        .lv-a2 .lv-title { color: #1d4ed8; }
        .lv-b1 .lv-icon { color: #7c3aed; background: #ede9fe; }
        .lv-b1 .lv-title { color: #7c3aed; }
        .lv-b2 .lv-icon { color: #ea580c; background: #ffedd5; }
        .lv-b2 .lv-title { color: #ea580c; }
        .lv-c1 .lv-icon { color: #dc2626; background: #fee2e2; }
        .lv-c1 .lv-title { color: #dc2626; }

        .navbar-nav .dropdown-menu { border: 0; box-shadow: 0 12px 28px rgba(15,23,42,.1); border-radius: .85rem; }
        .navbar-nav .dropdown-item:active,
        .navbar-nav .dropdown-item.active { background: #eef2ff; color: var(--eh-primary); }

        @media (min-width: 992px) {
            .navbar-nav .nav-item.dropdown:hover > .dropdown-menu {
                display: block;
            }
        }
        @media (max-width: 1199.98px) {
            .nav-link.skill-link { font-size: .7rem; padding: .65rem .5rem !important; letter-spacing: .04em; }
        }
    </style>
</head>
<body>
<?php
$__loggedIn = isset($_SESSION['user_id']);
$__role     = $_SESSION['role'] ?? '';

/* Mỗi skill: label, icon dropdown, danh sách cấp (code + name + class màu) */
$__skills = [
    'grammar' => [
        'label'  => 'GRAMMAR',
        'icon'   => 'bi-book',
        'levels' => [
            ['code' => 'A1', 'name' => 'ELEMENTARY',         'class' => 'lv-a1'],
            ['code' => 'A2', 'name' => 'PRE-INTERMEDIATE',   'class' => 'lv-a2'],
            ['code' => 'B1', 'name' => 'INTERMEDIATE',       'class' => 'lv-b1'],
            ['code' => 'B2', 'name' => 'UPPER-INTERMEDIATE', 'class' => 'lv-b2'],
            ['code' => 'C1', 'name' => 'ADVANCED',           'class' => 'lv-c1'],
        ],
    ],
    'reading' => [
        'label'  => 'READING',
        'icon'   => 'bi-file-earmark-text',
        'levels' => [
            ['code' => 'PRE-A1', 'name' => 'STARTERS',          'class' => 'lv-pre'],
            ['code' => 'A1',     'name' => 'ELEMENTARY',        'class' => 'lv-a1'],
            ['code' => 'A2',     'name' => 'PRE-INTERMEDIATE',  'class' => 'lv-a2'],
            ['code' => 'B1',     'name' => 'INTERMEDIATE',      'class' => 'lv-b1'],
            ['code' => 'B2',     'name' => 'UPPER-INTERMEDIATE','class' => 'lv-b2'],
        ],
    ],
    'writing' => [
        'label'  => 'WRITING',
        'icon'   => 'bi-pencil-square',
        'levels' => [
            ['code' => 'PRE-A1', 'name' => 'STARTERS',          'class' => 'lv-pre'],
            ['code' => 'A1',     'name' => 'ELEMENTARY',        'class' => 'lv-a1'],
            ['code' => 'A2',     'name' => 'PRE-INTERMEDIATE',  'class' => 'lv-a2'],
            ['code' => 'B1',     'name' => 'INTERMEDIATE',      'class' => 'lv-b1'],
            ['code' => 'B2',     'name' => 'UPPER-INTERMEDIATE','class' => 'lv-b2'],
        ],
    ],
    'vocabulary' => [
        'label'  => 'VOCABULARY',
        'icon'   => 'bi-clipboard',
        'levels' => [
            ['code' => 'A1', 'name' => 'ELEMENTARY',         'class' => 'lv-a1'],
            ['code' => 'A2', 'name' => 'PRE-INTERMEDIATE',   'class' => 'lv-a2'],
            ['code' => 'B1', 'name' => 'INTERMEDIATE',       'class' => 'lv-b1'],
            ['code' => 'B2', 'name' => 'UPPER-INTERMEDIATE', 'class' => 'lv-b2'],
        ],
    ],
];
?>
<nav class="navbar navbar-expand-lg sticky-top py-1">
  <div class="container">
    <a class="navbar-brand fw-bold fs-4 me-2" href="<?= URLROOT ?>">
        <i class="bi bi-translate me-1"></i>EnglishHub
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav me-auto align-items-lg-center flex-wrap">
        <li class="nav-item">
            <a class="nav-link fw-semibold" href="<?= URLROOT ?>/">Trang chủ</a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-semibold" href="<?= URLROOT ?>/course">Bài học</a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-semibold" href="<?= URLROOT ?>/exam/placement">EXAMS</a>
        </li>

        <!-- Skills sau EXAMS: GRAMMAR · READING · WRITING · VOCABULARY -->
        <?php foreach ($__skills as $skillKey => $skill):
          $skillLabel = $skill['label'];
          $skillIcon  = $skill['icon'];
          $skillName  = ucfirst($skillKey);
        ?>
        <li class="nav-item dropdown">
          <a class="nav-link skill-link dropdown-toggle"
             href="<?= URLROOT ?>/course?skill=<?= urlencode($skillKey) ?>"
             role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
            <?= $skillLabel ?>
          </a>
          <ul class="dropdown-menu skill-dropdown">
            <?php foreach ($skill['levels'] as $meta):
              $lv   = $meta['code'];
              $href = URLROOT . '/course?skill=' . urlencode($skillKey) . '&level=' . urlencode($lv);
              $subLv = ($lv === 'PRE-A1') ? 'STARTERS' : $lv;
              $sub  = 'Practice ' . $skillName . ' Tests for ' . $subLv . ' with Answer';
            ?>
            <li>
              <a class="dropdown-item <?= $meta['class'] ?>" href="<?= $href ?>">
                <span class="lv-icon"><i class="bi <?= $skillIcon ?>"></i></span>
                <span>
                  <div class="lv-title"><?= htmlspecialchars($lv) ?> – <?= htmlspecialchars($meta['name']) ?></div>
                  <div class="lv-sub"><?= htmlspecialchars($sub) ?></div>
                </span>
              </a>
            </li>
            <?php endforeach; ?>
          </ul>
        </li>
        <?php endforeach; ?>
        <?php if ($__role === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link fw-semibold text-danger" href="<?= URLROOT ?>/admin">Admin</a>
            </li>
        <?php elseif ($__loggedIn): ?>
            <li class="nav-item">
                <a class="nav-link fw-semibold" href="<?= URLROOT ?>/student">Góc học tập</a>
            </li>
        <?php endif; ?>
      </ul>

      <form class="d-flex align-items-center ms-lg-auto me-lg-2 my-2 my-lg-0 nav-search" method="get" action="<?= URLROOT ?>/" role="search">
        <div class="input-group input-group-sm" style="min-width:200px;max-width:280px">
          <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
          <input type="search" name="q" class="form-control border-start-0" placeholder="Tìm bài, skill, level…"
                 value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" aria-label="Tìm kiếm">
        </div>
      </form>

      <div class="d-flex align-items-center gap-2">
        <?php if ($__loggedIn): ?>
            <div class="dropdown">
              <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2 py-1 px-2" data-bs-toggle="dropdown">
                <span class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px">
                    <i class="bi bi-person-fill"></i>
                </span>
                <span class="d-none d-sm-inline"><?= htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username'] ?? 'User') ?></span>
                <span class="badge bg-<?= $__role === 'admin' ? 'danger' : 'success' ?>">
                    <?= htmlspecialchars($_SESSION['role_name'] ?? $__role) ?>
                </span>
              </button>
              <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <?php if ($__role !== 'admin'): ?>
                <li><a class="dropdown-item" href="<?= URLROOT ?>/student"><i class="bi bi-journal me-2"></i>Góc học tập</a></li>
                <li><hr class="dropdown-divider"></li>
                <?php endif; ?>
                <li><a class="dropdown-item text-danger" href="<?= URLROOT ?>/auth/logout"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</a></li>
              </ul>
            </div>
        <?php else: ?>
            <a href="<?= URLROOT ?>/auth/login" class="btn btn-outline-primary btn-sm">Đăng nhập</a>
            <a href="<?= URLROOT ?>/auth/register" class="btn btn-primary btn-sm">Đăng ký</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
