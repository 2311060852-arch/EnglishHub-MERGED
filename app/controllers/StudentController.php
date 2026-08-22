<?php
class StudentController extends Controller {
    private $quizModel;
    private $courseModel;
    private $userModel;

    public function __construct() {
        // Chỉ học viên; chưa đăng nhập -> login, admin -> admin dashboard.
        $this->requireRole('student');
        $this->quizModel   = $this->model('Quiz');
        $this->courseModel = $this->model('Course');
        $this->userModel   = $this->model('User');
    }

    public function index() {
        $studentId = (int)$_SESSION['user_id'];
        $user = $this->userModel->findById($studentId) ?: [];
        $level = strtoupper($user['level'] ?? 'A1');
        if (!in_array($level, ['A1','A2','B1','B2','C1','C2'], true)) {
            $level = 'A1';
        }
        $_SESSION['level'] = $level;

        // Menu bài thi riêng cho học viên, không làm thay đổi danh sách quiz của Admin.
        $quizzes = method_exists($this->quizModel, 'getStudentQuizMenu')
            ? $this->quizModel->getStudentQuizMenu()
            : $this->quizModel->getAllQuizzes();

        $attempts = $this->quizModel->getStudentAttempts($studentId, 10);
        $enrolled = $this->courseModel->getEnrolledCourses($studentId);
        $recommendedLessons = $this->courseModel->getRecommendedLessons($level, 8);
        $learningHistory = $this->courseModel->getLearningHistory($studentId, 8);

        $favoriteLessons = $this->courseModel->getFavoriteLessons($studentId, 10);
        $favoriteIdList  = $this->courseModel->getFavoriteLessonIds($studentId);
        $favoriteIds = array_fill_keys($favoriteIdList, true);

        $completedLessons = $this->courseModel->getCompletedLessonCount($studentId);
        $attemptCount = $this->quizModel->countStudentAttempts($studentId);

        $avgProgress = 0;
        if (!empty($enrolled)) {
            $sum = 0.0;
            foreach ($enrolled as $ec) {
                $sum += (float)($ec['progress_pct'] ?? 0);
            }
            $avgProgress = round($sum / count($enrolled), 0);
        }

        $this->view('student/index', [
            'title'               => 'Góc Học Tập - Học Viên',
            'user'                => $user,
            'level'               => $level,
            'quizzes'             => $quizzes,
            'attempts'            => $attempts,
            'enrolled'            => $enrolled,
            'recommended_lessons' => $recommendedLessons,
            'learning_history'    => $learningHistory,
            'completed_lessons'   => $completedLessons,
            'attempt_count'       => $attemptCount,
            'avg_progress'        => $avgProgress,
            'favorite_lessons'    => $favoriteLessons,
            'favorite_ids'        => $favoriteIds,
        ]);
    }

    /** Trang Hồ sơ cá nhân */
    public function profile() {
        $studentId = (int)($_SESSION['user_id'] ?? 0);
        $user = $this->userModel->findById($studentId);

        if (!$user) {
            $_SESSION['profile_error'] = 'Không tìm thấy thông tin tài khoản.';
            header('Location: ' . URLROOT . '/student');
            exit;
        }

        $this->view('student/profile', [
            'title' => 'Hồ sơ cá nhân - EnglishHub',
            'user'  => $user,
        ]);
    }

    /** Cập nhật họ tên, email và ảnh đại diện */
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/student/profile');
            exit;
        }

        $studentId = (int)($_SESSION['user_id'] ?? 0);
        $user = $this->userModel->findById($studentId);

        if (!$user) {
            $_SESSION['profile_error'] = 'Không tìm thấy tài khoản.';
            header('Location: ' . URLROOT . '/student/profile');
            exit;
        }

        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $email    = trim((string)($_POST['email'] ?? ''));

        $nameLength = function_exists('mb_strlen')
            ? mb_strlen($fullName, 'UTF-8')
            : strlen($fullName);

        if ($fullName === '') {
            $_SESSION['profile_error'] = 'Vui lòng nhập họ tên.';
            header('Location: ' . URLROOT . '/student/profile');
            exit;
        }

        if ($nameLength < 2 || $nameLength > 100) {
            $_SESSION['profile_error'] = 'Họ tên phải từ 2 đến 100 ký tự.';
            header('Location: ' . URLROOT . '/student/profile');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['profile_error'] = 'Email không hợp lệ.';
            header('Location: ' . URLROOT . '/student/profile');
            exit;
        }

        $newAvatar = null;
        $oldAvatar = $user['avatar'] ?? 'default.png';

        if (
            isset($_FILES['avatar'])
            && (int)($_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE
        ) {
            $upload = $this->saveProfileAvatar($_FILES['avatar'], $studentId);

            if (!$upload['status']) {
                $_SESSION['profile_error'] = $upload['message'];
                header('Location: ' . URLROOT . '/student/profile');
                exit;
            }

            $newAvatar = $upload['filename'];
        }

        $result = $this->userModel->updateProfile(
            $studentId,
            $fullName,
            $email,
            $newAvatar
        );

        if (!empty($result['status'])) {
            $updatedUser = $result['user'] ?? $this->userModel->findById($studentId);

            $_SESSION['fullname'] = $updatedUser['full_name'] ?? $fullName;
            $_SESSION['username'] = $updatedUser['username'] ?? ($_SESSION['username'] ?? '');
            $_SESSION['avatar']   = $updatedUser['avatar'] ?? ($newAvatar ?: $oldAvatar);

            // Xóa avatar local cũ sau khi DB đã cập nhật thành công.
            if ($newAvatar !== null) {
                $this->deleteOldLocalAvatar($oldAvatar, $newAvatar);
            }

            $_SESSION['profile_success'] = 'Cập nhật hồ sơ thành công.';
        } else {
            // Nếu DB cập nhật lỗi thì xóa file mới vừa upload để tránh file rác.
            if ($newAvatar !== null) {
                $this->deleteUploadedAvatar($newAvatar);
            }

            $_SESSION['profile_error'] =
                $result['message'] ?? 'Không thể cập nhật hồ sơ.';
        }

        header('Location: ' . URLROOT . '/student/profile');
        exit;
    }

    /** Đổi mật khẩu từ trang hồ sơ */
    public function changePassword() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/student/profile');
            exit;
        }

        $studentId = (int)($_SESSION['user_id'] ?? 0);

        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword     = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $_SESSION['password_error'] = 'Vui lòng nhập đầy đủ thông tin mật khẩu.';
            header('Location: ' . URLROOT . '/student/profile#change-password');
            exit;
        }

        if ($newPassword !== $confirmPassword) {
            $_SESSION['password_error'] = 'Mật khẩu xác nhận không khớp.';
            header('Location: ' . URLROOT . '/student/profile#change-password');
            exit;
        }

        $result = $this->userModel->changePassword(
            $studentId,
            $currentPassword,
            $newPassword
        );

        if (!empty($result['status'])) {
            $_SESSION['password_success'] = $result['message'] ?? 'Đổi mật khẩu thành công.';
        } else {
            $_SESSION['password_error'] = $result['message'] ?? 'Không thể đổi mật khẩu.';
        }

        header('Location: ' . URLROOT . '/student/profile#change-password');
        exit;
    }

    /** Lưu avatar an toàn vào public/uploads/avatars */
    private function saveProfileAvatar($file, $studentId) {
        $error = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($error !== UPLOAD_ERR_OK) {
            $messages = [
                UPLOAD_ERR_INI_SIZE   => 'Ảnh vượt quá dung lượng cho phép của máy chủ.',
                UPLOAD_ERR_FORM_SIZE  => 'Ảnh vượt quá dung lượng cho phép.',
                UPLOAD_ERR_PARTIAL    => 'Ảnh tải lên chưa hoàn tất.',
                UPLOAD_ERR_NO_FILE    => 'Bạn chưa chọn ảnh.',
            ];

            return [
                'status'  => false,
                'message' => $messages[$error] ?? 'Không thể tải ảnh đại diện lên.',
            ];
        }

        $tmpName = $file['tmp_name'] ?? '';
        $size    = (int)($file['size'] ?? 0);

        if ($tmpName === '' || !is_file($tmpName)) {
            return ['status' => false, 'message' => 'File ảnh không hợp lệ.'];
        }

        // Tối đa 2 MB.
        if ($size <= 0 || $size > 2 * 1024 * 1024) {
            return ['status' => false, 'message' => 'Ảnh đại diện phải nhỏ hơn hoặc bằng 2 MB.'];
        }

        $mime = '';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = (string)finfo_file($finfo, $tmpName);
                finfo_close($finfo);
            }
        }

        if ($mime === '' && function_exists('mime_content_type')) {
            $mime = (string)mime_content_type($tmpName);
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed[$mime])) {
            return [
                'status'  => false,
                'message' => 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.',
            ];
        }

        $projectRoot = dirname(__DIR__, 2);
        $uploadDir   = $projectRoot . '/public/uploads/avatars';

        if (!is_dir($uploadDir) && !mkdir($uploadDir, 0775, true)) {
            return [
                'status'  => false,
                'message' => 'Không thể tạo thư mục lưu ảnh đại diện.',
            ];
        }

        try {
            $random = bin2hex(random_bytes(8));
        } catch (Exception $e) {
            $random = str_replace('.', '', uniqid('', true));
        }

        $filename = 'user_' . (int)$studentId . '_' . $random . '.' . $allowed[$mime];
        $target   = $uploadDir . '/' . $filename;

        if (!move_uploaded_file($tmpName, $target)) {
            return [
                'status'  => false,
                'message' => 'Không thể lưu ảnh đại diện.',
            ];
        }

        return [
            'status'   => true,
            'filename' => $filename,
        ];
    }

    /** Xóa file avatar mới nếu cập nhật DB thất bại */
    private function deleteUploadedAvatar($filename) {
        $filename = basename((string)$filename);

        if ($filename === '' || $filename === 'default.png') {
            return;
        }

        $path = dirname(__DIR__, 2) . '/public/uploads/avatars/' . $filename;

        if (is_file($path)) {
            @unlink($path);
        }
    }

    /** Xóa avatar local cũ; không đụng ảnh Google/external */
    private function deleteOldLocalAvatar($oldAvatar, $newAvatar) {
        $oldAvatar = trim((string)$oldAvatar);

        if (
            $oldAvatar === ''
            || $oldAvatar === 'default.png'
            || $oldAvatar === $newAvatar
            || preg_match('#^https?://#i', $oldAvatar)
        ) {
            return;
        }

        $this->deleteUploadedAvatar($oldAvatar);
    }

    public function toggleFavorite($lessonId = null) {
        $studentId = (int)($_SESSION['user_id'] ?? 0);
        $lessonId  = (int)$lessonId;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/student');
            exit;
        }
        if ($studentId <= 0 || $lessonId <= 0) {
            $_SESSION['flash_error'] = 'Bài học không hợp lệ.';
            header('Location: ' . URLROOT . '/student');
            exit;
        }
        if (!$this->courseModel->getLessonById($lessonId)) {
            $_SESSION['flash_error'] = 'Không tìm thấy bài học.';
            header('Location: ' . URLROOT . '/student');
            exit;
        }

        $wasFavorite = $this->courseModel->isFavorite($studentId, $lessonId);
        $ok = $this->courseModel->toggleFavorite($studentId, $lessonId);

        if ($wasFavorite) {
            $_SESSION['flash_ok'] = 'Đã bỏ bài học khỏi danh sách yêu thích.';
        } elseif ($ok) {
            $_SESSION['flash_ok'] = 'Đã thêm bài học vào danh sách yêu thích ⭐';
        } else {
            $_SESSION['flash_error'] = 'Không thể cập nhật bài học yêu thích.';
        }

        header('Location: ' . URLROOT . '/student#recommended-lessons');
        exit;
    }
}
