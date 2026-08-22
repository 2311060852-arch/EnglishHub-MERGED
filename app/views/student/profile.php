<?php require_once dirname(__DIR__) . '/layouts/header.php'; ?>
<?php
$user = $data['user'] ?? [];

$fullName = $user['full_name'] ?? $user['fullname'] ?? '';
$username = $user['username'] ?? '';
$email    = $user['email'] ?? '';
$level    = strtoupper((string)($user['level'] ?? 'A1'));
$avatar   = trim((string)($user['avatar'] ?? 'default.png'));

$profileSuccess  = $_SESSION['profile_success'] ?? '';
$profileError    = $_SESSION['profile_error'] ?? '';
$passwordSuccess = $_SESSION['password_success'] ?? '';
$passwordError   = $_SESSION['password_error'] ?? '';

unset(
    $_SESSION['profile_success'],
    $_SESSION['profile_error'],
    $_SESSION['password_success'],
    $_SESSION['password_error']
);

$avatarUrl = '';
if ($avatar !== '' && $avatar !== 'default.png') {
    if (preg_match('#^https?://#i', $avatar)) {
        $avatarUrl = $avatar;
    } else {
        $avatarUrl = URLROOT . '/uploads/avatars/' . rawurlencode(basename($avatar));
    }
}

$initial = '';
if ($fullName !== '') {
    if (function_exists('mb_substr')) {
        $initial = mb_strtoupper(mb_substr(trim($fullName), 0, 1, 'UTF-8'), 'UTF-8');
    } else {
        $initial = strtoupper(substr(trim($fullName), 0, 1));
    }
}
if ($initial === '') {
    $initial = 'U';
}
?>

<style>
    .profile-page {
        max-width: 1180px;
    }

    .profile-hero {
        background:
            radial-gradient(circle at 85% 15%, rgba(255,255,255,.22), transparent 28%),
            linear-gradient(135deg, #4f46e5 0%, #7c3aed 48%, #0d9488 100%);
        border-radius: 1.4rem;
        color: #fff;
        overflow: hidden;
    }

    .profile-avatar-wrap {
        width: 112px;
        height: 112px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,.85);
        box-shadow: 0 10px 28px rgba(15, 23, 42, .2);
        overflow: hidden;
        background: rgba(255,255,255,.16);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.8rem;
        font-weight: 800;
    }

    .profile-avatar-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .profile-role {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        border-radius: 999px;
        padding: .35rem .8rem;
        background: rgba(255,255,255,.16);
        font-size: .82rem;
        font-weight: 700;
    }

    .profile-shell {
        margin-top: -2.3rem;
        position: relative;
        z-index: 2;
    }

    .profile-card {
        border: 1px solid #e8edf5;
        border-radius: 1.15rem;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .06);
        background: #fff;
    }

    .profile-section-title {
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -.02em;
    }

    .profile-side-item {
        display: flex;
        gap: .8rem;
        align-items: flex-start;
        padding: .85rem 0;
        border-bottom: 1px solid #eef2f7;
    }

    .profile-side-item:last-child {
        border-bottom: 0;
    }

    .profile-side-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #f3f0ff;
        color: #6d28d9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    }

    .profile-meta-label {
        color: #64748b;
        font-size: .76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .profile-meta-value {
        color: #111827;
        font-weight: 700;
        margin-top: .08rem;
        word-break: break-word;
    }

    .avatar-preview {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #eef2ff;
    }

    .avatar-fallback {
        width: 84px;
        height: 84px;
        border-radius: 50%;
        background: #ede9fe;
        color: #6d28d9;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 800;
        border: 3px solid #eef2ff;
    }

    .form-control:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 .2rem rgba(124, 58, 237, .12);
    }

    .password-eye-btn {
        border-color: #dee2e6;
        background: #fff;
    }

    @media (max-width: 767.98px) {
        .profile-shell {
            margin-top: -1.2rem;
        }

        .profile-avatar-wrap {
            width: 92px;
            height: 92px;
        }
    }
</style>

<div class="container profile-page my-4 pb-5">

    <section class="profile-hero p-4 p-md-5 shadow-sm">
        <div class="d-flex flex-column flex-md-row align-items-md-center gap-4">
            <div class="profile-avatar-wrap">
                <?php if ($avatarUrl !== ''): ?>
                    <img src="<?= htmlspecialchars($avatarUrl) ?>" alt="Ảnh đại diện">
                <?php else: ?>
                    <?= htmlspecialchars($initial) ?>
                <?php endif; ?>
            </div>

            <div class="flex-grow-1">
                <div class="small text-uppercase fw-semibold opacity-75 mb-1">
                    Hồ sơ cá nhân
                </div>

                <h2 class="fw-bold mb-2">
                    <?= htmlspecialchars($fullName ?: $username) ?>
                </h2>

                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="profile-role">
                        <i class="bi bi-person-badge"></i> Học viên
                    </span>
                    <span class="profile-role">
                        <i class="bi bi-bar-chart"></i> Level <?= htmlspecialchars($level) ?>
                    </span>
                    <span class="profile-role">
                        <i class="bi bi-at"></i> <?= htmlspecialchars($username) ?>
                    </span>
                </div>
            </div>

            <div>
                <a href="<?= URLROOT ?>/student" class="btn btn-light fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Góc học tập
                </a>
            </div>
        </div>
    </section>

    <div class="profile-shell">
        <div class="row g-4">

            <div class="col-lg-4">
                <div class="profile-card p-4 h-100">
                    <h5 class="profile-section-title mb-3">
                        Thông tin tài khoản
                    </h5>

                    <div class="profile-side-item">
                        <div class="profile-side-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <div>
                            <div class="profile-meta-label">Họ tên</div>
                            <div class="profile-meta-value">
                                <?= htmlspecialchars($fullName ?: 'Chưa cập nhật') ?>
                            </div>
                        </div>
                    </div>

                    <div class="profile-side-item">
                        <div class="profile-side-icon">
                            <i class="bi bi-at"></i>
                        </div>
                        <div>
                            <div class="profile-meta-label">Username</div>
                            <div class="profile-meta-value">
                                <?= htmlspecialchars($username) ?>
                            </div>
                        </div>
                    </div>

                    <div class="profile-side-item">
                        <div class="profile-side-icon">
                            <i class="bi bi-envelope"></i>
                        </div>
                        <div>
                            <div class="profile-meta-label">Email</div>
                            <div class="profile-meta-value">
                                <?= htmlspecialchars($email) ?>
                            </div>
                        </div>
                    </div>

                    <div class="profile-side-item">
                        <div class="profile-side-icon">
                            <i class="bi bi-mortarboard"></i>
                        </div>
                        <div>
                            <div class="profile-meta-label">Trình độ</div>
                            <div class="profile-meta-value">
                                <?= htmlspecialchars($level) ?> · CEFR
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-light border mt-4 mb-0 small text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Username và trình độ không sửa trực tiếp tại hồ sơ.
                        Trình độ được cập nhật qua Placement Test.
                    </div>
                </div>
            </div>

            <div class="col-lg-8">

                <div class="profile-card p-4 mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 class="profile-section-title mb-1">
                                Chỉnh sửa hồ sơ
                            </h5>
                            <div class="small text-muted">
                                Cập nhật họ tên, email và ảnh đại diện của bạn.
                            </div>
                        </div>
                        <i class="bi bi-pencil-square fs-4 text-primary"></i>
                    </div>

                    <?php if ($profileSuccess): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-1"></i>
                            <?= htmlspecialchars($profileSuccess) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($profileError): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            <?= htmlspecialchars($profileError) ?>
                        </div>
                    <?php endif; ?>

                    <form
                        method="POST"
                        action="<?= URLROOT ?>/student/updateProfile"
                        enctype="multipart/form-data"
                    >
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 p-3 rounded-4 bg-light border">
                                    <div id="avatarPreviewBox">
                                        <?php if ($avatarUrl !== ''): ?>
                                            <img
                                                id="avatarPreview"
                                                src="<?= htmlspecialchars($avatarUrl) ?>"
                                                class="avatar-preview"
                                                alt="Ảnh đại diện"
                                            >
                                        <?php else: ?>
                                            <div id="avatarFallback" class="avatar-fallback">
                                                <?= htmlspecialchars($initial) ?>
                                            </div>
                                            <img
                                                id="avatarPreview"
                                                src=""
                                                class="avatar-preview d-none"
                                                alt="Ảnh đại diện"
                                            >
                                        <?php endif; ?>
                                    </div>

                                    <div class="flex-grow-1">
                                        <label for="avatar" class="form-label fw-semibold mb-1">
                                            Ảnh đại diện
                                        </label>
                                        <input
                                            type="file"
                                            class="form-control"
                                            id="avatar"
                                            name="avatar"
                                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                        >
                                        <div class="form-text">
                                            JPG, PNG hoặc WEBP · tối đa 2 MB.
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="full_name" class="form-label fw-semibold">
                                    Họ và tên
                                </label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="full_name"
                                    name="full_name"
                                    maxlength="100"
                                    required
                                    value="<?= htmlspecialchars($fullName) ?>"
                                >
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">
                                    Email
                                </label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    maxlength="100"
                                    required
                                    value="<?= htmlspecialchars($email) ?>"
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Username</label>
                                <input
                                    type="text"
                                    class="form-control bg-light"
                                    value="<?= htmlspecialchars($username) ?>"
                                    readonly
                                >
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Trình độ hiện tại</label>
                                <input
                                    type="text"
                                    class="form-control bg-light"
                                    value="<?= htmlspecialchars($level) ?>"
                                    readonly
                                >
                            </div>

                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-floppy me-1"></i> Lưu thay đổi
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="profile-card p-4" id="change-password">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h5 class="profile-section-title mb-1">
                                Đổi mật khẩu
                            </h5>
                            <div class="small text-muted">
                                Nhập mật khẩu hiện tại trước khi đặt mật khẩu mới.
                            </div>
                        </div>
                        <i class="bi bi-shield-lock fs-4 text-success"></i>
                    </div>

                    <?php if ($passwordSuccess): ?>
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle me-1"></i>
                            <?= htmlspecialchars($passwordSuccess) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($passwordError): ?>
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-circle me-1"></i>
                            <?= htmlspecialchars($passwordError) ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= URLROOT ?>/student/changePassword">
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="current_password" class="form-label fw-semibold">
                                    Mật khẩu hiện tại
                                </label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="current_password"
                                        name="current_password"
                                        required
                                        autocomplete="current-password"
                                    >
                                    <button
                                        class="btn password-eye-btn"
                                        type="button"
                                        data-password-toggle="current_password"
                                        aria-label="Hiện hoặc ẩn mật khẩu"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="new_password" class="form-label fw-semibold">
                                    Mật khẩu mới
                                </label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="new_password"
                                        name="new_password"
                                        minlength="6"
                                        required
                                        autocomplete="new-password"
                                    >
                                    <button
                                        class="btn password-eye-btn"
                                        type="button"
                                        data-password-toggle="new_password"
                                        aria-label="Hiện hoặc ẩn mật khẩu"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label fw-semibold">
                                    Xác nhận mật khẩu mới
                                </label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="confirm_password"
                                        name="confirm_password"
                                        minlength="6"
                                        required
                                        autocomplete="new-password"
                                    >
                                    <button
                                        class="btn password-eye-btn"
                                        type="button"
                                        data-password-toggle="confirm_password"
                                        aria-label="Hiện hoặc ẩn mật khẩu"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-text">
                                    Mật khẩu mới phải có ít nhất 6 ký tự và khác mật khẩu hiện tại.
                                </div>
                            </div>

                            <div class="col-12 d-flex justify-content-end">
                                <button type="submit" class="btn btn-success px-4">
                                    <i class="bi bi-key me-1"></i> Đổi mật khẩu
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatarPreview');
    const avatarFallback = document.getElementById('avatarFallback');

    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function () {
            const file = this.files && this.files[0] ? this.files[0] : null;

            if (!file) {
                return;
            }

            if (!file.type.startsWith('image/')) {
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                avatarPreview.src = event.target.result;
                avatarPreview.classList.remove('d-none');

                if (avatarFallback) {
                    avatarFallback.classList.add('d-none');
                }
            };

            reader.readAsDataURL(file);
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            const inputId = this.getAttribute('data-password-toggle');
            const input = document.getElementById(inputId);
            const icon = this.querySelector('i');

            if (!input || !icon) {
                return;
            }

            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';

            icon.classList.toggle('bi-eye', !show);
            icon.classList.toggle('bi-eye-slash', show);
        });
    });
});
</script>

<?php require_once dirname(__DIR__) . '/layouts/footer.php'; ?>
