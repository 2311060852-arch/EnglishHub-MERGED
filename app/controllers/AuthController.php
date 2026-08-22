<?php
class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function index() {
        header('Location: ' . URLROOT . '/auth/login');
        exit;
    }

    public function login() {
        // Đã đăng nhập → vào khu vực theo role (không ở lại form login)
        if ($this->isLoggedIn()) {
            $this->redirectByRole($this->currentRole());
        }

        $data = [
            'title' => 'Đăng nhập',
            'error' => '',
        ];

        if (!empty($_SESSION['flash_error'])) {
            $data['error'] = $_SESSION['flash_error'];
            unset($_SESSION['flash_error']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $account  = trim($_POST['account'] ?? '');
            $password = trim($_POST['password'] ?? '');

            if ($account === '' || $password === '') {
                $data['error'] = 'Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu!';
            } else {
                $result = $this->userModel->login($account, $password);
                if (!empty($result['status'])) {
                    $this->setSessionFromUser($result['user']);

                    // Sau khi đăng nhập thành công, không quay lại trang trước đó.
                    unset($_SESSION['redirect_after_login']);

                    // Admin → trang quản trị.
                    if (($_SESSION['role'] ?? 'student') === 'admin') {
                        header('Location: ' . URLROOT . '/admin');
                        exit;
                    }

                    // Học viên → luôn vào Góc học tập.
                    header('Location: ' . URLROOT . '/student');
                    exit;
                } else {
                    $data['error'] = $result['message'] ?? 'Đăng nhập thất bại.';
                }
            }
        }

        $this->view('auth/login', $data);
    }

    /** Đăng ký tài khoản học viên */
    public function register() {
        if ($this->isLoggedIn()) {
            $this->redirectByRole($this->currentRole());
        }

        $data = [
            'title' => 'Đăng ký',
            'error' => '',
            'success' => '',
            'old' => [
                'fullname' => '',
                'username' => '',
                'email' => '',
            ],
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = trim($_POST['fullname'] ?? '');
            $username = trim($_POST['username'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['password_confirm'] ?? '';

            $data['old'] = compact('fullname', 'username', 'email');

            if ($fullname === '' || $username === '' || $email === '' || $password === '') {
                $data['error'] = 'Vui lòng điền đầy đủ thông tin.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $data['error'] = 'Email không hợp lệ.';
            } elseif (!preg_match('/^[a-zA-Z0-9_]{3,30}$/', $username)) {
                $data['error'] = 'Username chỉ gồm chữ, số, gạch dưới (3–30 ký tự).';
            } elseif (strlen($password) < 6) {
                $data['error'] = 'Mật khẩu tối thiểu 6 ký tự.';
            } elseif ($password !== $confirm) {
                $data['error'] = 'Mật khẩu xác nhận không khớp.';
            } else {
                $result = $this->userModel->register($fullname, $username, $email, $password, 'student');
                if (!empty($result['status'])) {
                    $user = $result['user'] ?? $this->userModel->findByEmailOrUsername($username);
                    if ($user) {
                        $this->setSessionFromUser($user);
                        $_SESSION['flash_ok'] = 'Đăng ký thành công! Chào mừng bạn.';
                        // Học viên mới → góc học tập
                        header('Location: ' . URLROOT . '/student');
                        exit;
                    }
                    $data['success'] = 'Đăng ký thành công. Hãy đăng nhập.';
                } else {
                    $data['error'] = $result['message'] ?? 'Không thể đăng ký. Thử lại.';
                }
            }
        }

        $this->view('auth/register', $data);
    }

    public function forgotPassword()
    {
        if (
            isset($_SESSION['user_id'])
        ) {
            $this->redirectByRole(
                $_SESSION['role']
            );
        }

        $data = [
            'title' =>
                'Quên mật khẩu',

            'error' =>
                '',

            'success' =>
                '',

            'reset_url' =>
                '',

            'email' =>
                '',
        ];

        if (
            $_SERVER['REQUEST_METHOD']
            === 'POST'
        ) {
            $email =
                trim(
                    $_POST['email']
                    ?? ''
                );

            $data['email'] =
                $email;

            if ($email === '') {

                $data['error'] =
                    'Vui lòng nhập email.';

            } elseif (
                !filter_var(
                    $email,
                    FILTER_VALIDATE_EMAIL
                )
            ) {
                $data['error'] =
                    'Email không hợp lệ.';

            } else {

                $result =
                    $this->userModel
                         ->createPasswordResetToken(
                             $email
                         );

                if (
                    !empty(
                        $result['status']
                    )
                ) {
                    $token =
                        $result['token'];

                    /*
                     * PROJECT LOCALHOST:
                     * hiển thị link reset trực tiếp.
                     *
                     * Khi triển khai thật,
                     * link này phải gửi qua email.
                     */
                    $data['reset_url'] =
                        URLROOT
                        . '/auth/resetPassword?token='
                        . urlencode($token);

                    $data['success'] =
                        'Đã tạo liên kết đặt lại mật khẩu. '
                        . 'Liên kết có hiệu lực trong 15 phút.';

                } else {
                    $data['error'] =
                        $result['message']
                        ?? 'Không thể tạo liên kết đặt lại mật khẩu.';
                }
            }
        }

        $this->view(
            'auth/forgot_password',
            $data
        );
    }

    public function resetPassword()
    {
        if (
            isset($_SESSION['user_id'])
        ) {
            $this->redirectByRole(
                $_SESSION['role']
            );
        }

        $token =
            trim(
                $_GET['token']
                ?? $_POST['token']
                ?? ''
            );

        $data = [
            'title' =>
                'Đặt lại mật khẩu',

            'token' =>
                $token,

            'error' =>
                '',

            'success' =>
                '',

            'valid' =>
                false,
        ];

        if ($token === '') {

            $data['error'] =
                'Thiếu mã đặt lại mật khẩu.';

            $this->view(
                'auth/reset_password',
                $data
            );

            return;
        }

        $resetInfo =
            $this->userModel
                 ->findValidResetToken(
                     $token
                 );

        if (!$resetInfo) {

            $data['error'] =
                'Liên kết đặt lại mật khẩu không hợp lệ hoặc đã hết hạn.';

            $this->view(
                'auth/reset_password',
                $data
            );

            return;
        }

        $data['valid'] =
            true;

        if (
            $_SERVER['REQUEST_METHOD']
            === 'POST'
        ) {
            $password =
                $_POST['password']
                ?? '';

            $confirm =
                $_POST['password_confirm']
                ?? '';

            if (
                strlen($password) < 6
            ) {
                $data['error'] =
                    'Mật khẩu mới phải có ít nhất 6 ký tự.';

            } elseif (
                $password !== $confirm
            ) {
                $data['error'] =
                    'Mật khẩu xác nhận không khớp.';

            } else {

                $result =
                    $this->userModel
                         ->resetPasswordByToken(
                             $token,
                             $password
                         );

                if (
                    !empty(
                        $result['status']
                    )
                ) {
                    $data['success'] =
                        'Đổi mật khẩu thành công. '
                        . 'Bạn có thể đăng nhập bằng mật khẩu mới.';

                    /*
                     * Token đã dùng rồi
                     * nên không hiện form nữa.
                     */
                    $data['valid'] =
                        false;

                } else {
                    $data['error'] =
                        $result['message']
                        ?? 'Không thể đổi mật khẩu.';
                }
            }
        }

        $this->view(
            'auth/reset_password',
            $data
        );
    }

    private function setSessionFromUser($user) {
        $roleCode = $user['role_code'] ?? ($user['role'] ?? 'student');
        $roleCode = strtolower(trim((string)$roleCode));
        if ($roleCode !== 'admin') {
            $roleCode = 'student';
        }
        $_SESSION['user_id']   = (int)$user['id'];
        $_SESSION['fullname']  = $user['full_name'] ?? $user['fullname'] ?? '';
        $_SESSION['username']  = $user['username'] ?? '';
        $_SESSION['role']      = $roleCode;
        $_SESSION['role_name'] = ($roleCode === 'admin') ? 'Quản trị viên' : 'Học viên';
        $_SESSION['avatar']    = $user['avatar'] ?? 'default.png';
    }

    public function logout() {
        // Xóa sạch session rồi về trang chủ (khách)
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        header('Location: ' . URLROOT . '/');
        exit;
    }
}
