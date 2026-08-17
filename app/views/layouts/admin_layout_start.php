<?php
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ' . URLROOT . '/auth/login');
    exit;
}
$__adminPage = $data['admin_page'] ?? '';
$__adminName = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'Admin';
function admin_nav_active($key, $cur) {
    return $key === $cur ? 'active' : '';
}
function admin_nav_skill($skill, $cur) {
    return ($cur === 'lesson_' . $skill || $cur === 'all_lessons_' . $skill) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($data['title'] ?? 'Admin - EnglishHub') ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root {
      --admin-sidebar: #0f172a;
      --admin-sidebar-hover: #1e293b;
      --admin-accent: #14b8a6;
      --admin-bg: #f1f5f9;
    }
    body { background: var(--admin-bg); min-height: 100vh; }
    .admin-shell { display: flex; min-height: 100vh; }
    .admin-sidebar {
      width: 260px; flex-shrink: 0;
      background: var(--admin-sidebar); color: #e2e8f0;
      position: sticky; top: 0; height: 100vh; overflow-y: auto;
      display: flex; flex-direction: column;
    }
    .admin-brand {
      padding: 1.25rem 1.15rem;
      border-bottom: 1px solid rgba(255,255,255,.08);
      font-weight: 800; font-size: 1.15rem; color: #fff;
      text-decoration: none; display: flex; align-items: center; gap: .5rem;
    }
    .admin-brand span { color: var(--admin-accent); }
    .admin-nav { padding: .75rem 0; flex: 1; }
    .admin-nav .nav-label {
      font-size: .65rem; letter-spacing: .08em; text-transform: uppercase;
      color: #64748b; padding: .75rem 1.15rem .35rem; font-weight: 700;
    }
    .admin-nav a {
      display: flex; align-items: center; gap: .65rem;
      padding: .55rem 1.15rem; color: #cbd5e1; text-decoration: none;
      font-size: .92rem; font-weight: 500; border-left: 3px solid transparent;
      transition: background .15s, color .15s, border-color .15s;
    }
    .admin-nav a:hover { background: var(--admin-sidebar-hover); color: #fff; }
    .admin-nav a.active {
      background: rgba(20,184,166,.12); color: #5eead4;
      border-left-color: var(--admin-accent);
    }
    .admin-nav a i { font-size: 1.1rem; width: 1.35rem; text-align: center; opacity: .9; }
    .admin-nav .nav-sub {
      padding: .15rem 0 .35rem;
      margin: 0 .65rem .35rem 1.15rem;
      border-left: 2px solid rgba(148,163,184,.25);
    }
    .admin-nav .nav-sub a {
      padding: .4rem .75rem .4rem .9rem;
      font-size: .82rem;
      border-left: none;
      border-radius: .5rem;
      margin: .1rem 0;
      gap: .5rem;
    }
    .admin-nav .nav-sub a .sk-dot {
      width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
    }
    .admin-nav .nav-sub a:hover { background: rgba(255,255,255,.06); }
    .admin-nav .nav-sub a.active {
      background: rgba(20,184,166,.22); color: #5eead4;
      font-weight: 700;
      box-shadow: inset 0 0 0 1px rgba(94,234,212,.25);
    }
    .admin-side-foot {
      border-top: 1px solid rgba(255,255,255,.08);
      padding: .9rem 1.15rem; font-size: .82rem; color: #94a3b8;
    }
    .admin-side-foot a { color: #5eead4; text-decoration: none; }
    .admin-main { flex: 1; min-width: 0; display: flex; flex-direction: column; }
    .admin-topbar {
      background: #fff; border-bottom: 1px solid #e2e8f0;
      padding: .75rem 1.5rem; display: flex; align-items: center;
      justify-content: space-between; gap: 1rem; position: sticky; top: 0; z-index: 20;
    }
    .admin-topbar h1 { font-size: 1.15rem; font-weight: 800; color: #0f172a; margin: 0; }
    .admin-content { padding: 1.5rem; flex: 1; }
    .stat-card {
      background: #fff; border: 1px solid #e2e8f0; border-radius: 1rem;
      padding: 1.15rem 1.25rem; height: 100%;
      box-shadow: 0 1px 2px rgba(15,23,42,.04);
    }
    .stat-card .stat-ico {
      width: 42px; height: 42px; border-radius: 12px;
      display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
    }
    .stat-card .stat-num { font-size: 1.65rem; font-weight: 800; color: #0f172a; line-height: 1.2; }
    .stat-card .stat-label { font-size: .85rem; color: #64748b; }
    .admin-table-card {
      background: #fff; border: 1px solid #e2e8f0; border-radius: 1rem;
      overflow: hidden; box-shadow: 0 1px 2px rgba(15,23,42,.04);
    }
    .admin-table-card .card-head {
      padding: .9rem 1.15rem; border-bottom: 1px solid #e2e8f0;
      font-weight: 700; color: #0f172a;
    }
    @media (max-width: 991.98px) {
      .admin-sidebar { position: fixed; z-index: 1040; transform: translateX(-100%); transition: transform .25s; }
      .admin-sidebar.show { transform: translateX(0); }
      .admin-main { width: 100%; }
    }
  </style>
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar" id="adminSidebar">
    <a class="admin-brand" href="<?= URLROOT ?>/admin">
      <i class="bi bi-translate"></i> English<span>Hub</span>
    </a>
    <nav class="admin-nav">
      <div class="nav-label">Tổng quan</div>
      <a href="<?= URLROOT ?>/admin" class="<?= admin_nav_active('dashboard', $__adminPage) ?>">
        <i class="bi bi-speedometer2"></i> Dashboard
      </a>
      <a href="<?= URLROOT ?>/admin/analytics" class="<?= admin_nav_active('analytics', $__adminPage) ?>">
        <i class="bi bi-bar-chart-line"></i> Thống kê &amp; Analytics
      </a>

      <div class="nav-label">Người dùng</div>
      <a href="<?= URLROOT ?>/admin/users" class="<?= admin_nav_active('users', $__adminPage) ?>">
        <i class="bi bi-people"></i> Quản lý người dùng
      </a>

      <div class="nav-label">Nội dung học</div>
      <a href="<?= URLROOT ?>/admin/allLessons" class="<?= (strpos($__adminPage, 'lesson') === 0 || $__adminPage === 'all_lessons') ? 'active' : '' ?>">
        <i class="bi bi-list-check"></i> Bài học
      </a>
      <div class="nav-sub">
        <a href="<?= URLROOT ?>/admin/allLessons?skill=grammar"
           class="<?= admin_nav_skill('grammar', $__adminPage) ?>">
          <span class="sk-dot" style="background:#818cf8"></span> Grammar
        </a>
        <a href="<?= URLROOT ?>/admin/allLessons?skill=reading"
           class="<?= admin_nav_skill('reading', $__adminPage) ?>">
          <span class="sk-dot" style="background:#2dd4bf"></span> Reading
        </a>
        <a href="<?= URLROOT ?>/admin/allLessons?skill=writing"
           class="<?= admin_nav_skill('writing', $__adminPage) ?>">
          <span class="sk-dot" style="background:#fb923c"></span> Writing
        </a>
        <a href="<?= URLROOT ?>/admin/allLessons?skill=vocabulary"
           class="<?= admin_nav_skill('vocabulary', $__adminPage) ?>">
          <span class="sk-dot" style="background:#60a5fa"></span> Vocabulary
        </a>
      </div>

      <div class="nav-label">Kiểm tra</div>
      <a href="<?= URLROOT ?>/admin/quizzes" class="<?= admin_nav_active('quizzes', $__adminPage) ?>">
        <i class="bi bi-ui-checks"></i> Bài kiểm tra
      </a>
      <a href="<?= URLROOT ?>/admin/quizForm" class="">
        <i class="bi bi-plus-square"></i> Thêm bài kiểm tra
      </a>
      <a href="<?= URLROOT ?>/admin/questions" class="<?= admin_nav_active('questions', $__adminPage) ?>">
        <i class="bi bi-question-circle"></i> Ngân hàng câu hỏi
      </a>

      <div class="nav-label">Học tập</div>
      <a href="<?= URLROOT ?>/admin/progress" class="<?= admin_nav_active('progress', $__adminPage) ?>">
        <i class="bi bi-graph-up"></i> Tiến độ &amp; kết quả
      </a>
    </nav>
    <div class="admin-side-foot">
      <div class="mb-1 text-white-50"><?= htmlspecialchars($__adminName) ?></div>
      <a href="<?= URLROOT ?>/"><i class="bi bi-box-arrow-up-right me-1"></i>Về trang học</a>
      ·
      <a href="<?= URLROOT ?>/auth/logout">Đăng xuất</a>
    </div>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
          <i class="bi bi-list"></i>
        </button>
        <h1><?= htmlspecialchars($data['title'] ?? 'Admin') ?></h1>
      </div>
      <div class="d-flex align-items-center gap-2">
        <span class="badge rounded-pill" style="background:#ccfbf1;color:#0f766e">Admin</span>
        <a href="<?= URLROOT ?>/" class="btn btn-sm btn-outline-secondary">Trang chủ</a>
      </div>
    </header>
    <div class="admin-content">
