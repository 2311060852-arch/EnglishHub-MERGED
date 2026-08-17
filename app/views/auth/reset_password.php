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
                    Đặt lại mật khẩu
                </h2>

                <p class="text-muted">
                    Nhập mật khẩu mới cho tài khoản.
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

                <a
                    href="<?= URLROOT ?>/auth/login"
                    class="btn btn-success w-100"
                >
                    Đăng nhập ngay
                </a>

            <?php endif; ?>


            <?php
            if (
                !empty($data['valid'])
                && empty($data['success'])
            ):
            ?>

                <form method="POST">

                    <input
                        type="hidden"
                        name="token"
                        value="<?= htmlspecialchars(
                            $data['token']
                        ) ?>"
                    >

                    <div class="mb-3">

                        <label
                            class="form-label fw-semibold"
                        >
                            Mật khẩu mới
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control form-control-lg"
                            minlength="6"
                            required
                        >

                    </div>


                    <div class="mb-4">

                        <label
                            class="form-label fw-semibold"
                        >
                            Xác nhận mật khẩu mới
                        </label>

                        <input
                            type="password"
                            name="password_confirm"
                            class="form-control form-control-lg"
                            minlength="6"
                            required
                        >

                    </div>


                    <button
                        type="submit"
                        class="btn btn-success btn-lg w-100"
                    >
                        Đổi mật khẩu
                    </button>

                </form>

            <?php endif; ?>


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