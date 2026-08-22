<?php
require_once dirname(__DIR__) . '/layouts/header.php';

$flash = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);

$error = $data['error'] ?? '';
if ($flash) {
    $error = $flash;
}
?>

<div class="container my-5" style="max-width:420px">
    <div class="card border-0 shadow-sm rounded-4 p-4">

        <h2 class="fw-bold text-center mb-1" style="color:#0f766e">
            Đăng nhập
        </h2>

        <p class="text-muted text-center small mb-4">
            EnglishHub · Học tiếng Anh
        </p>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="<?= URLROOT ?>/auth/login">

            <div class="mb-3">
                <label for="account" class="form-label">
                    Username hoặc Email
                </label>

                <input
                    type="text"
                    id="account"
                    name="account"
                    class="form-control form-control-lg"
                    required
                    autofocus
                    value="<?= htmlspecialchars($_POST['account'] ?? '') ?>"
                >
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">
                    Mật khẩu
                </label>

                <div class="input-group input-group-lg">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="togglePassword"
                        aria-label="Hiện mật khẩu"
                        title="Hiện/ẩn mật khẩu"
                    >
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <div class="text-end mb-3">
                <a
                    href="<?= URLROOT ?>/auth/forgotPassword"
                    class="text-decoration-none"
                >
                    Quên mật khẩu?
                </a>
            </div>

            <button
                type="submit"
                class="btn btn-success w-100 btn-lg"
            >
                Đăng nhập
            </button>

        </form>

        <p class="text-center small mt-3 mb-0">
            Chưa có tài khoản?
            <a
                href="<?= URLROOT ?>/auth/register"
                class="fw-semibold text-decoration-none"
            >
                Đăng ký ngay
            </a>
        </p>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('togglePassword');
    const eyeIcon = document.getElementById('eyeIcon');

    if (!passwordInput || !toggleButton || !eyeIcon) {
        return;
    }

    toggleButton.addEventListener('click', function () {
        const isHidden = passwordInput.type === 'password';

        passwordInput.type = isHidden ? 'text' : 'password';

        eyeIcon.classList.toggle('bi-eye', !isHidden);
        eyeIcon.classList.toggle('bi-eye-slash', isHidden);

        toggleButton.setAttribute(
            'aria-label',
            isHidden ? 'Ẩn mật khẩu' : 'Hiện mật khẩu'
        );
    });
});
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
