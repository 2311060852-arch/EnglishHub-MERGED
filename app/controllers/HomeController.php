<?php
class HomeController extends Controller {
    public function index() {
        $courseModel = $this->model('Course');

        $q     = trim($_GET['q'] ?? '');
        $skill = strtolower(trim($_GET['skill'] ?? ''));
        $level = strtoupper(trim($_GET['level'] ?? ''));
        $page  = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 12;

        $allowedSkills = ['grammar', 'reading', 'writing', 'vocabulary'];
        if (!in_array($skill, $allowedSkills, true)) $skill = '';
        if (!in_array($level, ['A1','A2','B1','B2','C1'], true)) $level = '';

        $hasFilter = ($q !== '' || $skill !== '' || $level !== '');
        $offset = ($page - 1) * $perPage;
        $total = 0;

        if ($hasFilter && method_exists($courseModel, 'searchLessonsPaged')) {
            $paged = $courseModel->searchLessonsPaged($q, $skill ?: null, $level ?: null, $perPage, $offset);
            $lessons = $paged['items'] ?? [];
            $total   = (int)($paged['total'] ?? 0);
        } else {
            $total   = method_exists($courseModel, 'countActiveLessons')
                ? $courseModel->countActiveLessons()
                : 0;
            $lessons = $courseModel->getRecentLessons($perPage, $offset);
            if ($total <= 0) {
                $total = count($lessons);
            }
        }

        // Bài học mẫu khi DB trống — chỉ khi không lọc
        if (empty($lessons) && !$hasFilter && $page === 1) {
            $lessons = $this->sampleLessons();
            $total = count($lessons);
        }

        $totalPages = max(1, (int)ceil($total / $perPage));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        // Danh sách bài học yêu thích của học viên đang đăng nhập
        $favoriteIds = [];
        if (isset($_SESSION['user_id'])) {
            $favoriteIdList = $courseModel->getFavoriteLessonIds((int)$_SESSION['user_id']);
            $favoriteIds = array_fill_keys($favoriteIdList, true);
        }

        $this->view('home/index', [
            'title'   => 'Trang chủ - EnglishHub',
            'lessons' => $lessons,
            'courses' => [],
            'quizzes' => [],
            'logged_in' => isset($_SESSION['user_id']),
            'favorite_ids' => $favoriteIds,
            'search_q' => $q,
            'search_skill' => $skill,
            'search_level' => $level,
            'page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
        ]);
    }

    public function toggleFavorite($lessonId = null) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . URLROOT . '/#practice-cards');
            exit;
        }

        $studentId = (int)$_SESSION['user_id'];
        $lessonId  = (int)$lessonId;

        if ($lessonId <= 0) {
            $_SESSION['flash_error'] = 'Bài học không hợp lệ.';
            header('Location: ' . URLROOT . '/#practice-cards');
            exit;
        }

        $courseModel = $this->model('Course');
        $lesson = $courseModel->getLessonById($lessonId);

        if (!$lesson) {
            $_SESSION['flash_error'] = 'Không tìm thấy bài học.';
            header('Location: ' . URLROOT . '/#practice-cards');
            exit;
        }

        $wasFavorite = $courseModel->isFavorite($studentId, $lessonId);
        $courseModel->toggleFavorite($studentId, $lessonId);

        $_SESSION['flash_ok'] = $wasFavorite
            ? 'Đã bỏ bài học khỏi danh sách yêu thích.'
            : 'Đã thêm bài học vào danh sách yêu thích ⭐';

        header('Location: ' . URLROOT . '/#practice-cards');
        exit;
    }

    private function sampleLessons() {
        return [
            [
                'id' => 1, 'title' => 'Chào hỏi & Giới thiệu bản thân', 'course_title' => 'Tiếng Anh Giao Tiếp Cơ Bản',
                'content_type' => 'video', 'duration_minutes' => 15, 'level_name' => 'A1', 'skill' => 'grammar',
                'is_preview' => 1, 'course_id' => 0, 'summary' => 'Các mẫu câu khi gặp mặt lần đầu',
            ],
            [
                'id' => 2, 'title' => 'Từ vựng chủ đề gia đình', 'course_title' => 'Tiếng Anh Giao Tiếp Cơ Bản',
                'content_type' => 'flashcard', 'duration_minutes' => 10, 'level_name' => 'A1', 'skill' => 'vocabulary',
                'is_preview' => 1, 'course_id' => 0, 'summary' => '20 từ vựng thiết yếu',
            ],
            [
                'id' => 3, 'title' => 'Thì hiện tại đơn (Present Simple)', 'course_title' => 'Ngữ Pháp & Đọc Hiểu A2',
                'content_type' => 'text', 'duration_minutes' => 20, 'level_name' => 'A2', 'skill' => 'grammar',
                'is_preview' => 1, 'course_id' => 0, 'summary' => 'Cấu trúc và cách dùng',
            ],
            [
                'id' => 4, 'title' => 'Luyện nghe hội thoại quán café', 'course_title' => 'Tiếng Anh Giao Tiếp Cơ Bản',
                'content_type' => 'mixed', 'duration_minutes' => 12, 'level_name' => 'A1', 'skill' => 'reading',
                'is_preview' => 0, 'course_id' => 0, 'summary' => 'Listening practice',
            ],
            [
                'id' => 5, 'title' => 'Photo description – TOEIC Part 1', 'course_title' => 'Luyện Nghe TOEIC Part 1-2',
                'content_type' => 'video', 'duration_minutes' => 18, 'level_name' => 'B1', 'skill' => 'reading',
                'is_preview' => 1, 'course_id' => 0, 'summary' => 'Mẹo mô tả tranh',
            ],
            [
                'id' => 6, 'title' => 'Bài tập thì quá khứ đơn', 'course_title' => 'Ngữ Pháp & Đọc Hiểu A2',
                'content_type' => 'quiz', 'duration_minutes' => 15, 'level_name' => 'A2', 'skill' => 'grammar',
                'is_preview' => 0, 'course_id' => 0, 'summary' => 'Practice Past Simple',
            ],
        ];
    }
}
