<?php
class Controller {
    public function model($model) {
        // Sử dụng dirname(__DIR__) để xác định chính xác thư mục /app
        $file = dirname(__DIR__) . '/models/' . $model . '.php';

        if (file_exists($file)) {
            require_once $file;
            return new $model();
        } else {
            die("<br><strong>Lỗi Model:</strong> Không tìm thấy file <code>{$file}</code>. Vui lòng kiểm tra lại tên file hoặc vị trí lưu trữ.");
        }
    }

    public function view($view, $data = []) {
        $file = dirname(__DIR__) . '/views/' . $view . '.php';

        if (file_exists($file)) {
            require_once $file;
        } else {
            die("<br><strong>Lỗi View:</strong> Không tìm thấy file <code>{$file}</code>.");
        }
    }

    /** Đã đăng nhập chưa */
    protected function isLoggedIn() {
        return !empty($_SESSION['user_id']);
    }

    /** role hiện tại: admin | student | '' */
    protected function currentRole() {
        if (!$this->isLoggedIn()) {
            return '';
        }
        $role = strtolower(trim((string)($_SESSION['role'] ?? 'student')));
        return $role === 'admin' ? 'admin' : 'student';
    }

    /** Chuyển về trang chủ (khách / mặc định) */
    protected function redirectHome() {
        header('Location: ' . URLROOT . '/');
        exit;
    }

    /** Chuyển theo role sau đăng nhập */
    protected function redirectByRole($role = null) {
        $role = $role !== null ? strtolower((string)$role) : $this->currentRole();

        // Chỉ tôn trọng redirect_after_login nếu URL an toàn theo role
        if (!empty($_SESSION['redirect_after_login'])) {
            $to = (string)$_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            if ($this->isSafeRedirect($to, $role)) {
                header('Location: ' . $to);
                exit;
            }
        }

        if ($role === 'admin') {
            header('Location: ' . URLROOT . '/admin');
        } else {
            header('Location: ' . URLROOT . '/student');
        }
        exit;
    }

    /**
     * URL redirect sau login có hợp lệ với role không
     * - admin: chỉ /admin...
     * - student: không được /admin...
     */
    protected function isSafeRedirect($url, $role) {
        $url = trim((string)$url);
        if ($url === '' || strpos($url, '://') !== false && strpos($url, URLROOT) !== 0) {
            // Chỉ cho phép cùng origin (URLROOT) hoặc path tương đối
            if (preg_match('#^https?://#i', $url) && strpos($url, rtrim(URLROOT, '/')) !== 0) {
                return false;
            }
        }
        $path = $url;
        if (strpos($url, URLROOT) === 0) {
            $path = substr($url, strlen(rtrim(URLROOT, '/')));
        }
        $path = '/' . ltrim(parse_url($path, PHP_URL_PATH) ?? '/', '/');

        if ($role === 'admin') {
            return (strpos($path, '/admin') === 0);
        }
        // student / khác: không cho vào admin
        return (strpos($path, '/admin') !== 0);
    }

    /** Bắt buộc đăng nhập — chưa login → trang login (kèm return URL) */
    protected function requireLogin($returnUrl = null) {
        if ($this->isLoggedIn()) {
            return;
        }
        if ($returnUrl) {
            $_SESSION['redirect_after_login'] = $returnUrl;
        }
        $_SESSION['flash_error'] = $_SESSION['flash_error'] ?? 'Vui lòng đăng nhập để tiếp tục.';
        header('Location: ' . URLROOT . '/auth/login');
        exit;
    }

    /** Bắt buộc đúng role */
    protected function requireRole($role) {
        $role = strtolower((string)$role);
        if (!$this->isLoggedIn()) {
            // Lưu URL hiện tại nếu là GET
            if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
                $uri = $_SERVER['REQUEST_URI'] ?? '';
                // Chuẩn hoá thành URL đầy đủ trong app
                $base = rtrim(parse_url(URLROOT, PHP_URL_PATH) ?? '', '/');
                if ($base !== '' && strpos($uri, $base) === 0) {
                    $_SESSION['redirect_after_login'] = URLROOT . substr($uri, strlen($base));
                } else {
                    $_SESSION['redirect_after_login'] = URLROOT . $uri;
                }
            }
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }
        if ($this->currentRole() !== $role) {
            // Đã login nhưng sai role → về khu vực đúng của user
            $this->redirectByRole($this->currentRole());
        }
    }
}
