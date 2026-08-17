<?php
require_once dirname(__DIR__)
    . '/layouts/header.php';
?>

<div
    class="container py-5"
    style="max-width: 600px;"
>

    <div
        class="card border-0 shadow-sm rounded-4"
    >

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">

                <h2 class="fw-bold text-success">
                    Quên mật khẩu
                </h2>

                <p class="text-muted mb-0">
                    Nhập email đã đăng ký
                    để tạo liên kết đặt lại mật khẩu.
                </p>

            </div>


            <?php if (!empty($data['error'])): ?>

                <div class="alert alert-danger">
                    <?= htmlspecialchars(
                        $data['error']
                    ) ?>
                </div>

            <?php endif; ?>


            <?php if (!empty($data['success'])): ?>

                <div class="alert alert-success">

                    <?= htmlspecialchars(
                        $data['success']
                    ) ?>

                </div>

            <?php endif; ?>


            <?php if (!empty($data['reset_url'])): ?>

                <div class="alert alert-info">

                    <strong>
                        Demo localhost:
                    </strong>

                    <p class="mb-2 mt-2">
                        Bấm vào liên kết dưới đây
                        để đặt lại mật khẩu:
                    </p>

                    <a
                        href="<?= htmlspecialchars(
                            $data['reset_url']
                        ) ?>"
                        class="btn btn-primary"
                    >
                        Đặt lại mật khẩu
                    </a>

                    <p
                        class="small text-muted mt-3 mb-0"
                    >
                        Khi triển khai thực tế,
                        liên kết này sẽ được gửi
                        qua email.
                    </p>

                </div>

            <?php endif; ?>


            <form method="POST">

                <div class="mb-3">

                    <label
                        class="form-label fw-semibold"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        class="form-control form-control-lg"
                        placeholder="example@gmail.com"
                        value="<?= htmlspecialchars(
                            $data['email'] ?? ''
                        ) ?>"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="btn btn-success btn-lg w-100"
                >
                    Tạo liên kết đặt lại mật khẩu
                </button>

            </form>


            <div class="text-center mt-4">

                <a
                    href="<?= URLROOT ?>/auth/login"
                    class="text-decoration-none"
                >
                    ← Quay lại đăng nhập
                </a>

            </div>

        </div>

    </div>

</div>

<?php
require_once dirname(__DIR__)
    . '/layouts/footer.php';
?>