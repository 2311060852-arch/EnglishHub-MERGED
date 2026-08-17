<?php require_once dirname(__DIR__) . '/layouts/header.php';
$error = $data['error'] ?? '';
$success = $data['success'] ?? '';
$old = $data['old'] ?? [];
?>
<div class="container my-5" style="max-width:480px">
  <div class="card border-0 shadow-sm rounded-4 p-4">
    <h2 class="fw-bold text-center mb-1" style="color:#0f766e">Đăng ký</h2>
    <p class="text-muted text-center small mb-4">Tạo tài khoản học viên miễn phí</p>
    <?php if ($error): ?>
      <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
      <div class="alert alert-success py-2"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= URLROOT ?>/auth/register">
      <div class="mb-3">
        <label class="form-label">Họ và tên *</label>
        <input type="text" name="fullname" class="form-control" required
               value="<?= htmlspecialchars($old['fullname'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Username *</label>
        <input type="text" name="username" class="form-control" required
               pattern="[a-zA-Z0-9_]{3,30}" title="3–30 ký tự: chữ, số, _"
               value="<?= htmlspecialchars($old['username'] ?? '') ?>">
        <div class="form-text">Chữ, số, gạch dưới · 3–30 ký tự</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" required
               value="<?= htmlspecialchars($old['email'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Mật khẩu *</label>
        <input type="password" name="password" class="form-control" required minlength="6">
        <div class="form-text">Tối thiểu 6 ký tự</div>
      </div>
      <div class="mb-3">
        <label class="form-label">Xác nhận mật khẩu *</label>
        <input type="password" name="password_confirm" class="form-control" required minlength="6">
      </div>
      <button type="submit" class="btn btn-success w-100 btn-lg">Đăng ký</button>
    </form>
    <p class="text-center small mt-3 mb-0">
      Đã có tài khoản?
      <a href="<?= URLROOT ?>/auth/login" class="fw-semibold text-decoration-none">Đăng nhập</a>
    </p>
  </div>
</div>
<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
