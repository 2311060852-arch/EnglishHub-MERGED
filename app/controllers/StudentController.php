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
