<?php
/**
 * CourseController — khóa học, bài học, tiến độ và quiz trong bài.
 */
class CourseController extends Controller {

    private $courseModel;

    public function __construct() {
        $this->courseModel = $this->model('Course');
    }

    /** Danh sách khóa học — public */
    public function index() {
        $skill = isset($_GET['skill']) ? strtolower(trim($_GET['skill'])) : null;
        $level = isset($_GET['level']) ? strtoupper(trim($_GET['level'])) : null;

        $allowedSkills = ['listening','speaking','reading','writing','grammar','vocabulary'];
        if ($skill && !in_array($skill, $allowedSkills, true)) {
            $skill = null;
        }

        $allowedLevels = ['PRE-A1','A1','A2','B1','B2','C1','C2'];
        if ($level && !in_array($level, $allowedLevels, true)) {
            $level = null;
        }

        $courses = $this->courseModel->getPublishedCourses(50);
        if (empty($courses)) {
            $courses = $this->courseModel->getAllCourses(50);
        }

        if ($skill || $level) {
            $courses = array_values(array_filter($courses, function ($c) use ($skill, $level) {
                $ok = true;
                if ($skill) {
                    $ok = $ok && (strtolower($c['skill'] ?? '') === $skill);
                }
                if ($level) {
                    $ok = $ok && (strtoupper($c['level'] ?? '') === $level);
                }
                return $ok;
            }));
        }

        $lessons = [];
        if ($skill || $level) {
            $lessons = $this->courseModel->getLessonsBySkillLevel($skill, $level, 80);
        }

        $titleParts = ['Danh sách khóa học'];
        if ($skill) $titleParts[] = ucfirst($skill);
        if ($level) $titleParts[] = $level;

        $this->view('course/index', [
            'title'   => implode(' · ', $titleParts),
            'courses' => $courses,
            'lessons' => $lessons,
            'skill'   => $skill,
            'level'   => $level,
        ]);
    }

    /** Chi tiết khóa học */
    public function detail($id = null) {
        $id = (int)$id;
        if ($id <= 0) {
            header('Location: ' . URLROOT . '/course');
            exit;
        }

        $course = $this->courseModel->findById($id);
        if (!$course) {
            $_SESSION['flash_error'] = 'Không tìm thấy khóa học.';
            header('Location: ' . URLROOT . '/course');
            exit;
        }

        $lessons = $this->courseModel->getLessonsByCourse($id);
        $loggedIn = isset($_SESSION['user_id']);
        $enrolled = false;
        $progress = 0.0;
        $lessonProgress = [];

        if ($loggedIn) {
            $userId = (int)$_SESSION['user_id'];

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
                if ($this->courseModel->enroll($userId, $id)) {
                    $_SESSION['flash_ok'] = 'Đăng ký khóa học thành công.';
                } else {
                    $_SESSION['flash_error'] = 'Không thể đăng ký khóa học.';
                }
                header('Location: ' . URLROOT . '/course/detail/' . $id);
                exit;
            }

            $enrolled = $this->courseModel->isEnrolled($userId, $id);
            if ($enrolled) {
                $progress = $this->courseModel->getEnrollmentProgress($userId, $id);
                $lessonProgress = $this->courseModel->getLessonProgressMap($userId, $id);
            }
        }

        $this->view('course/detail', [
            'title'           => $course['title'] ?? 'Chi tiết khóa học',
            'course'          => $course,
            'lessons'         => $lessons,
            'enrolled'        => $enrolled,
            'progress'        => $progress,
            'lesson_progress' => $lessonProgress,
            'logged_in'       => $loggedIn,
            'id'              => $id,
        ]);
    }

    /**
     * Xem bài học + làm quiz + đánh dấu hoàn thành.
     */
    public function lesson($id = null) {
        $id = (int)$id;
        if ($id <= 0) {
            header('Location: ' . URLROOT . '/course');
            exit;
        }

        $lesson = $this->courseModel->getLessonById($id);
        if (!$lesson) {
            $_SESSION['flash_error'] = 'Không tìm thấy bài học.';
            header('Location: ' . URLROOT . '/course');
            exit;
        }

        $courseId = (int)$lesson['course_id'];
        $isLocked = !empty($lesson['is_locked']);
        $loggedIn = isset($_SESSION['user_id']);
        $userId = $loggedIn ? (int)$_SESSION['user_id'] : 0;

        if ($isLocked && !$loggedIn) {
            $_SESSION['flash_error'] = 'Bài học này yêu cầu đăng nhập.';
            $_SESSION['redirect_after_login'] = URLROOT . '/course/lesson/' . $id;
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }

        if ($isLocked && $loggedIn && !$this->courseModel->isEnrolled($userId, $courseId)) {
            $_SESSION['flash_error'] = 'Hãy đăng ký khóa học trước khi mở bài bị khóa.';
            header('Location: ' . URLROOT . '/course/detail/' . $courseId);
            exit;
        }

        $questions = [];
        try {
            $qModel = $this->model('Question');
            $questions = $qModel->getByLesson($id);
        } catch (Exception $e) {
            $questions = [];
        }

        $quizResult = null;
        $quizReview = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!$loggedIn) {
                $_SESSION['flash_error'] = 'Bạn cần đăng nhập để lưu tiến độ.';
                $_SESSION['redirect_after_login'] = URLROOT . '/course/lesson/' . $id;
                header('Location: ' . URLROOT . '/auth/login');
                exit;
            }

            $action = $_POST['action'] ?? '';

            if ($action === 'complete_lesson') {
                $progressInfo = $this->courseModel->markLessonCompleted($userId, $id);
                if ($progressInfo !== false) {
                    $_SESSION['flash_ok'] = 'Đã đánh dấu hoàn thành bài học. Tiến độ khóa: '
                        . number_format((float)$progressInfo['progress'], 0) . '%.';
                } else {
                    $_SESSION['flash_error'] = 'Không thể cập nhật tiến độ bài học.';
                }
                header('Location: ' . URLROOT . '/course/lesson/' . $id);
                exit;
            }

            if ($action === 'submit_lesson_quiz' && !empty($questions)) {
                $answers = $_POST['answers'] ?? [];
                $right = 0;
                $total = count($questions);

                foreach ($questions as $q) {
                    $qid = (int)$q['id'];
                    $userAns = strtoupper(trim($answers[$qid] ?? ''));
                    $correct = strtoupper(trim($q['correct_option'] ?? ''));
                    $ok = ($userAns !== '' && $userAns === $correct);
                    if ($ok) $right++;

                    $quizReview[$qid] = [
                        'user' => $userAns,
                        'correct' => $correct,
                        'ok' => $ok,
                        'explanation' => $q['explanation'] ?? '',
                    ];
                }

                $percent = $total > 0 ? round(($right / $total) * 100, 2) : 0;
                $quizResult = [
                    'right' => $right,
                    'total' => $total,
                    'percent' => $percent,
                ];

                $quizModel = $this->model('Quiz');
                $quizModel->saveAttempt(
                    $userId,
                    'quiz',
                    $right,
                    $total,
                    $percent,
                    null,
                    $courseId,
                    $id
                );

                // Nộp quiz xong được tính là hoàn thành bài học.
                $this->courseModel->markLessonCompleted($userId, $id);
            }
        }

        $flashcards = $this->courseModel->getFlashcards($id);
        $courseLessons = $this->courseModel->getLessonsByCourse($courseId);

        if (empty(trim($lesson['content'] ?? ''))) {
            $lesson['content'] = $this->sampleLessonContent($lesson);
        }

        $isCompleted = $loggedIn
            ? $this->courseModel->isLessonCompleted($userId, $id)
            : false;

        $lessonProgress = $loggedIn
            ? $this->courseModel->getLessonProgressMap($userId, $courseId)
            : [];

        $this->view('course/lesson', [
            'title'           => $lesson['title'] ?? 'Bài học',
            'lesson'          => $lesson,
            'flashcards'      => $flashcards,
            'questions'       => $questions,
            'courseLessons'   => $courseLessons,
            'is_free'         => !$isLocked,
            'logged_in'       => $loggedIn,
            'is_completed'    => $isCompleted,
            'lesson_progress' => $lessonProgress,
            'quiz_result'     => $quizResult,
            'quiz_review'     => $quizReview,
        ]);
    }

    private function sampleLessonContent(array $lesson): string {
        $title = $lesson['title'] ?? 'Bài học';
        $level = $lesson['level'] ?? 'A1';
        $skill = $lesson['skill'] ?? 'vocabulary';
        return "Chào mừng bạn đến với bài học « {$title} » ({$level} · {$skill}).\n\n"
             . "Trong bài này bạn sẽ:\n"
             . "• Học từ vựng và cấu trúc liên quan\n"
             . "• Xem ví dụ minh họa trong ngữ cảnh\n"
             . "• Ôn lại bằng flashcard (nếu có)\n\n"
             . "Mẹo học: đọc to, ghi chú và làm lại flashcard vài lần trong ngày.\n\n"
             . "(Nội dung mẫu — Admin có thể sửa tại trang quản lý bài học.)";
    }
}
