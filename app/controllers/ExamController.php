<?php
class ExamController extends Controller {

    public function __construct() {
        $apiFile = dirname(__DIR__) . '/services/PracticeApi.php';
        if (file_exists($apiFile)) {
            require_once $apiFile;
        }
    }

    /**
     * Trang tổng hợp bài thi.
     * Chỉ khi học viên bấm "Bắt đầu" mới chuyển sang đề và bắt đầu tính giờ.
     */
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = 'Bạn cần đăng nhập để xem khu vực bài thi.';
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }

        $questionModel = $this->model('Question');
        $placementQuestions = $questionModel->getPlacementQuestions();

        $this->view('exam/index', [
            'title' => 'Bài thi & luyện tập',
            'placement_count' => count($placementQuestions),
            'placement_time' => 20,
            'practice_count' => 10,
            'practice_time' => 15,
            'level' => $_SESSION['level'] ?? 'A1',
        ]);
    }

    public function placement() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = 'Bạn cần đăng nhập để làm bài kiểm tra.';
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }

        $questionModel = $this->model('Question');
        $userModel = $this->model('User');
        $quizModel = $this->model('Quiz');
        $questions = $questionModel->getPlacementQuestions();

        // Placement Test: 20 phút
        $timeLimitMinutes = 20;
        $timeLimitSeconds = $timeLimitMinutes * 60;

        // Bắt đầu tính giờ khi học viên mở đề lần đầu.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            if (empty($_SESSION['placement_started_at']) ||
                (time() - (int)$_SESSION['placement_started_at']) >= $timeLimitSeconds) {
                $_SESSION['placement_started_at'] = time();
            }
        }

        $startedAt = (int)($_SESSION['placement_started_at'] ?? time());
        $remainingSeconds = max(0, $timeLimitSeconds - (time() - $startedAt));

        $score = null;
        $levelResult = null;
        $review = [];
        $saveError = '';
        $previousAttempt = null;
        $scoreChange = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $answers = $_POST['answers'] ?? [];

            if (empty($questions)) {
                $saveError = 'Chưa có câu hỏi Placement Test trong cơ sở dữ liệu.';
            } elseif (!is_array($answers)) {
                $saveError = 'Dữ liệu câu trả lời không hợp lệ.';
            } else {
                $right = 0;
                $total = count($questions);

                foreach ($questions as $q) {
                    $qid = (int)$q['id'];
                    $userAns = strtoupper(trim($answers[$qid] ?? ''));
                    $correct = strtoupper(trim($q['correct_option'] ?? ''));
                    $ok = ($userAns !== '' && $userAns === $correct);

                    if ($ok) {
                        $right++;
                    }

                    $review[$qid] = [
                        'user' => $userAns,
                        'correct' => $correct,
                        'ok' => $ok,
                        'explanation' => $q['explanation'] ?? '',
                    ];
                }

                $percent = $total > 0 ? round(($right / $total) * 100, 2) : 0;
                $levelResult = Question::suggestLevel($percent);
                $score = [
                    'right' => $right,
                    'total' => $total,
                    'percent' => $percent,
                ];

                // Lấy kết quả gần nhất trước khi lưu để tính tăng/giảm điểm.
                $previousAttempt = $quizModel->getLatestAttempt(
                    (int)$_SESSION['user_id'],
                    'placement'
                );

                if ($previousAttempt !== null) {
                    $scoreChange = round(
                        $percent - (float)($previousAttempt['percent'] ?? 0),
                        2
                    );
                }

                $saved = $quizModel->saveAttempt(
                    (int)$_SESSION['user_id'],
                    'placement',
                    $right,
                    $total,
                    $percent,
                    $levelResult
                );

                if ($saved) {
                    $userModel->updateLevel((int)$_SESSION['user_id'], $levelResult);
                    $_SESSION['level'] = $levelResult;
                } else {
                    $saveError = 'Đã chấm điểm nhưng chưa lưu được kết quả vào test_attempts.';
                }
            }

            // Kết thúc lượt làm bài, lần sau vào lại sẽ có 20 phút mới.
            unset($_SESSION['placement_started_at']);
            $remainingSeconds = 0;
        }

        $this->view('exam/placement', [
            'title'              => 'Placement Test – Xếp lớp',
            'questions'          => $questions,
            'score'              => $score,
            'level_result'       => $levelResult,
            'review'             => $review,
            'save_error'         => $saveError,
            'time_limit_min'     => $timeLimitMinutes,
            'remaining_seconds'  => $remainingSeconds,
            'previous_attempt'     => $previousAttempt,
            'score_change'         => $scoreChange,
        ]);
    }

    /**
     * Route cũ /exam/quiz: chuyển sang phần luyện đề.
     */
    public function quiz($id = null) {
        header('Location: ' . URLROOT . '/exam/practice');
        exit;
    }

    public function practice() {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = 'Bạn cần đăng nhập để làm bài luyện tập từ API.';
            header('Location: ' . URLROOT . '/auth/login');
            exit;
        }

        if (!class_exists('PracticeApi')) {
            require_once dirname(__DIR__) . '/services/PracticeApi.php';
        }

        $quizModel = $this->model('Quiz');

        $level = strtoupper(trim($_GET['level'] ?? ($_SESSION['level'] ?? 'B1')));
        if (!in_array($level, ['A1','A2','B1','B2','C1','C2'], true)) {
            $level = 'B1';
        }

        $amount = (int)($_GET['amount'] ?? 10);
        if (!in_array($amount, [5,10,15,20], true)) {
            $amount = 10;
        }

        $category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
        $difficulty = PracticeApi::mapDifficulty($level);

        // Luyện đề: 15 phút
        $timeLimitMinutes = 15;
        $timeLimitSeconds = $timeLimitMinutes * 60;

        $score = null;
        $review = [];
        $previousAttempt = null;
        $scoreChange = null;
        $apiOk = true;
        $apiMessage = '';
        $source = 'Open Trivia DB';
        $questions = [];
        $remainingSeconds = $timeLimitSeconds;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $questions = $_SESSION['practice_questions'] ?? [];
            $correctMap = $_SESSION['practice_answers'] ?? [];
            $posted = $_POST['answers'] ?? [];

            if (!is_array($posted) || empty($correctMap)) {
                $apiOk = false;
                $apiMessage = 'Phiên làm bài đã hết. Hãy bấm “Lấy đề mới”.';
            } else {
                $total = count($correctMap);
                $right = 0;

                foreach ($correctMap as $qid => $correct) {
                    $userAns = trim($posted[$qid] ?? '');
                    $isOk = ($userAns === $correct);
                    if ($isOk) {
                        $right++;
                    }
                    $review[$qid] = [
                        'user' => $userAns,
                        'correct' => $correct,
                        'ok' => $isOk,
                    ];
                }

                $percent = $total > 0 ? round(($right / $total) * 100, 2) : 0;
                $score = [
                    'right' => $right,
                    'total' => $total,
                    'percent' => $percent,
                ];

                // So sánh với lần luyện đề gần nhất.
                $previousAttempt = $quizModel->getLatestAttempt(
                    (int)$_SESSION['user_id'],
                    'practice'
                );

                if ($previousAttempt !== null) {
                    $scoreChange = round(
                        $percent - (float)($previousAttempt['percent'] ?? 0),
                        2
                    );
                }

                $quizModel->saveAttempt(
                    (int)$_SESSION['user_id'],
                    'practice',
                    $right,
                    $total,
                    $percent
                );
            }

            // Kết thúc lượt làm bài.
            unset($_SESSION['practice_started_at']);
            $remainingSeconds = 0;
        } else {
            $result = PracticeApi::fetchTriviaQuestions(
                $amount,
                $difficulty,
                $category ?: null
            );

            $apiOk = !empty($result['ok']);
            $apiMessage = $result['message'] ?? '';
            $source = $result['source'] ?? 'Open Trivia DB';
            $questions = $result['questions'] ?? [];

            if ($apiOk && !empty($questions)) {
                $map = [];
                foreach ($questions as $q) {
                    $map[$q['id']] = $q['correct'];
                }

                $_SESSION['practice_answers'] = $map;
                $_SESSION['practice_questions'] = $questions;

                // Mỗi lần lấy đề mới bắt đầu lại 15 phút.
                $_SESSION['practice_started_at'] = time();
                $remainingSeconds = $timeLimitSeconds;
            }
        }

        // Nếu học viên refresh trong lúc đang làm, vẫn giữ thời gian cũ
        // khi session đã có mốc bắt đầu và chưa phải một đề mới vừa tạo.
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' && !empty($_SESSION['practice_started_at'])) {
            $elapsed = time() - (int)$_SESSION['practice_started_at'];
            $remainingSeconds = max(0, $timeLimitSeconds - $elapsed);
        }

        $vocab = PracticeApi::fetchIeltsWord();

        $this->view('exam/practice', [
            'title'              => 'Luyện đề thật (API)',
            'questions'          => $questions,
            'api_ok'             => $apiOk,
            'api_message'        => $apiMessage,
            'source'             => $source,
            'level'              => $level,
            'difficulty'         => $difficulty,
            'amount'             => $amount,
            'category'           => $category,
            'categories'         => PracticeApi::fetchCategories(),
            'score'              => $score,
            'review'             => $review,
            'vocab'              => ($vocab['ok'] ?? false) ? $vocab['word'] : null,
            'time_limit_min'     => $timeLimitMinutes,
            'remaining_seconds'  => $remainingSeconds,
            'previous_attempt'     => $previousAttempt,
            'score_change'         => $scoreChange,
        ]);
    }
}
