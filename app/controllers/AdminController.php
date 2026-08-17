<?php
class AdminController extends Controller {
    private $userModel;
    private $courseModel;
    private $questionModel;
    private $quizModel;

    public function __construct() {
        // Chỉ admin; chưa login → login; student → góc học tập
        $this->requireRole('admin');
        $this->userModel = $this->model('User');
        $this->courseModel = $this->model('Course');
        $this->questionModel = $this->model('Question');
        if (file_exists('../app/models/Quiz.php')) {
            $this->quizModel = $this->model('Quiz');
        }
    }

    private function stats() {
        $pdo = null;
        try {
            $pdo = Database::conn('learning');
        } catch (Exception $e) {
            return [];
        }
        $s = [];
        try { $s['users'] = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(); } catch (Exception $e) { $s['users'] = 0; }
        try { $s['students'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn(); } catch (Exception $e) { $s['students'] = 0; }
        try { $s['admins'] = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn(); } catch (Exception $e) { $s['admins'] = 0; }
        try { $s['courses'] = (int)$pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn(); } catch (Exception $e) { $s['courses'] = 0; }
        try { $s['lessons'] = (int)$pdo->query("SELECT COUNT(*) FROM lessons")->fetchColumn(); } catch (Exception $e) { $s['lessons'] = 0; }
        try { $s['flashcards'] = (int)$pdo->query("SELECT COUNT(*) FROM flashcards")->fetchColumn(); } catch (Exception $e) { $s['flashcards'] = 0; }
        try { $s['questions'] = (int)$pdo->query("SELECT COUNT(*) FROM questions")->fetchColumn(); } catch (Exception $e) {
            try { $s['questions'] = (int)$pdo->query("SELECT COUNT(*) FROM lesson_questions")->fetchColumn(); } catch (Exception $e2) { $s['questions'] = 0; }
        }
        try { $s['quizzes'] = (int)$pdo->query("SELECT COUNT(*) FROM quizzes")->fetchColumn(); } catch (Exception $e) { $s['quizzes'] = 0; }
        try { $s['enrollments'] = (int)$pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn(); } catch (Exception $e) { $s['enrollments'] = 0; }
        try { $s['attempts'] = (int)$pdo->query("SELECT COUNT(*) FROM quiz_attempts")->fetchColumn(); } catch (Exception $e) {
            try { $s['attempts'] = (int)$pdo->query("SELECT COUNT(*) FROM attempts")->fetchColumn(); } catch (Exception $e2) { $s['attempts'] = 0; }
        }
        return $s;
    }

    private function dbStatus() {
        $dbStatus = [];
        try {
            $pdoL = Database::conn('learning');
            $n = (int)$pdoL->query('SELECT COUNT(*) FROM courses')->fetchColumn();
            $dbStatus['learning'] = ['ok' => true, 'name' => 'english_learning', 'courses' => $n];
        } catch (Exception $e) {
            $dbStatus['learning'] = ['ok' => false, 'name' => 'english_learning', 'error' => $e->getMessage()];
        }
        try {
            $pdoH = Database::conn('hub');
            $tables = $pdoH->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            $dbStatus['hub'] = ['ok' => true, 'name' => 'english_hub', 'tables' => count($tables)];
        } catch (Exception $e) {
            $dbStatus['hub'] = ['ok' => false, 'name' => 'english_hub', 'error' => $e->getMessage()];
        }
        return $dbStatus;
    }

    /** Dashboard */
    public function index() {
        $users = $this->userModel->getAllUsers();
        $courses = $this->courseModel->getAllCourses(8);
        $this->view('admin/dashboard', [
            'title'      => 'Dashboard',
            'admin_page' => 'dashboard',
            'users'      => $users,
            'courses'    => $courses,
            'stats'      => $this->stats(),
        ]);
    }

    public function analytics() {
        $stats = $this->stats();
        $courses = $this->courseModel->getAllCourses(50);
        // skill breakdown
        $bySkill = [];
        foreach ($courses as $c) {
            $sk = $c['skill'] ?? 'other';
            $bySkill[$sk] = ($bySkill[$sk] ?? 0) + 1;
        }
        $this->view('admin/analytics', [
            'title'      => 'Thống kê & Analytics',
            'admin_page' => 'analytics',
            'stats'      => $stats,
            'by_skill'   => $bySkill,
            'courses'    => $courses,
        ]);
    }

    public function users() {
        $users = $this->userModel->getAllUsers();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_id'], $_POST['role'])) {
            $uid = (int)$_POST['user_id'];
            $role = $_POST['role'] === 'admin' ? 'admin' : 'student';
            if (method_exists($this->userModel, 'updateRole')) {
                $this->userModel->updateRole($uid, $role);
            } else {
                try {
                    $pdo = Database::conn('learning');
                    $st = $pdo->prepare("UPDATE users SET role = :r WHERE id = :id");
                    $st->execute([':r' => $role, ':id' => $uid]);
                } catch (Exception $e) {}
            }
            $_SESSION['flash_ok'] = 'Đã cập nhật quyền người dùng.';
            header('Location: ' . URLROOT . '/admin/users');
            exit;
        }
        $this->view('admin/users', [
            'title'      => 'Quản lý người dùng',
            'admin_page' => 'users',
            'users'      => $users,
            'flash'      => $_SESSION['flash_ok'] ?? null,
        ]);
        unset($_SESSION['flash_ok']);
    }

    public function courses() {
        $courses = $this->courseModel->getAllCourses(100);
        $this->view('admin/courses', [
            'title'      => 'Quản lý khóa học',
            'admin_page' => 'courses',
            'courses'    => $courses,
            'flash'      => $_SESSION['flash_ok'] ?? $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_ok'], $_SESSION['flash_error']);
    }

    public function courseForm($id = null) {
        $course = $id ? $this->courseModel->findById($id) : null;
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title'       => trim($_POST['title'] ?? ''),
                'description' => trim($_POST['description'] ?? ''),
                'objective'   => trim($_POST['objective'] ?? ''),
                'duration'    => trim($_POST['duration'] ?? ''),
                'skill'       => $_POST['skill'] ?? 'vocabulary',
                'level'       => $_POST['level'] ?? 'A1',
                'image'       => trim($_POST['image'] ?? 'course_default.jpg'),
                'is_active'   => isset($_POST['is_active']) ? 1 : 0,
                'created_by'  => $_SESSION['user_id'],
            ];
            if ($data['title'] === '') {
                $error = 'Vui lòng nhập tên khóa học.';
            } else {
                if ($id) {
                    $this->courseModel->update($id, $data);
                    $_SESSION['flash_ok'] = 'Đã cập nhật khóa học.';
                } else {
                    $this->courseModel->create($data);
                    $_SESSION['flash_ok'] = 'Đã thêm khóa học mới.';
                }
                header('Location: ' . URLROOT . '/admin/courses');
                exit;
            }
        }
        $this->view('admin/course_form', [
            'title'      => $id ? 'Sửa khóa học' : 'Thêm khóa học',
            'admin_page' => 'courses',
            'course'     => $course,
            'error'      => $error,
        ]);
    }

    public function courseDelete($id) {
        $this->courseModel->delete((int)$id);
        $_SESSION['flash_ok'] = 'Đã xóa khóa học.';
        header('Location: ' . URLROOT . '/admin/courses');
        exit;
    }

    /** Danh sách TẤT CẢ bài học (tách khỏi khóa) */
    public function allLessons() {
        $lessons = $this->courseModel->getAllLessonsWithCourse(300);
        $courses = $this->courseModel->getAllCourses(100);
        $skill = strtolower(trim($_GET['skill'] ?? ''));
        $allowed = ['grammar', 'reading', 'writing', 'vocabulary'];
        if (!in_array($skill, $allowed, true)) {
            $skill = '';
        }
        $titles = [
            'grammar' => 'Bài học Grammar',
            'reading' => 'Bài học Reading',
            'writing' => 'Bài học Writing',
            'vocabulary' => 'Bài học Vocabulary',
        ];
        $this->view('admin/all_lessons', [
            'title'      => $skill ? $titles[$skill] : 'Quản lý bài học',
            'admin_page' => $skill ? ('all_lessons_' . $skill) : 'all_lessons',
            'lessons'    => $lessons,
            'courses'    => $courses,
            'skill'      => $skill,
            'q'          => trim($_GET['q'] ?? ''),
            'flash'      => $_SESSION['flash_ok'] ?? null,
        ]);
        unset($_SESSION['flash_ok']);
    }

    public function lessons($courseId) {
        $course = $this->courseModel->findById($courseId);
        if (!$course) {
            header('Location: ' . URLROOT . '/admin/courses');
            exit;
        }
        $lessons = $this->courseModel->getLessonsByCourse($courseId);
        $this->view('admin/lessons', [
            'title'      => 'Bài học: ' . $course['title'],
            'admin_page' => 'lessons',
            'course'     => $course,
            'lessons'    => $lessons,
            'flash'      => $_SESSION['flash_ok'] ?? null,
        ]);
        unset($_SESSION['flash_ok']);
    }

    public function lessonForm($courseId = null, $lessonId = null) {
        $allCourses = $this->courseModel->getAllCourses(100);
        // Đảm bảo có 4 nhóm skill (course ẩn) để gắn bài học
        if (method_exists($this->courseModel, 'ensureSkillBuckets')) {
            $this->courseModel->ensureSkillBuckets();
            $allCourses = $this->courseModel->getAllCourses(100);
        }

        $course = $courseId ? $this->courseModel->findById($courseId) : null;
        $lesson = $lessonId ? $this->courseModel->getLessonById($lessonId) : null;
        if ($lesson && !$course) {
            $course = $this->courseModel->findById($lesson['course_id'] ?? 0);
            $courseId = (int)($lesson['course_id'] ?? 0);
        }
        $error = '';
        $skill = strtolower($_POST['skill'] ?? $_GET['skill'] ?? ($course['skill'] ?? 'grammar'));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $skill = strtolower($_POST['skill'] ?? 'grammar');
            $allowed = ['grammar', 'reading', 'writing', 'vocabulary'];
            if (!in_array($skill, $allowed, true)) {
                $skill = 'grammar';
            }

            // Gắn vào course cùng skill (bucket)
            $cid = (int)($_POST['course_id'] ?? 0);
            if ($cid <= 0 && method_exists($this->courseModel, 'getCourseIdBySkill')) {
                $cid = (int)$this->courseModel->getCourseIdBySkill($skill);
            }
            if ($cid <= 0) {
                foreach ($allCourses as $c) {
                    if (strtolower($c['skill'] ?? '') === $skill) {
                        $cid = (int)$c['id'];
                        break;
                    }
                }
            }

            // Ghép content từ các ô khung theo skill (không còn dán Markdown thủ công)
            $content = '';
            {
                $parts = [];
                if ($skill === 'grammar') {
                    if (trim($_POST['sec_form'] ?? '') !== '')     $parts[] = "**Form**\n" . trim($_POST['sec_form']);
                    if (trim($_POST['sec_examples'] ?? '') !== '') $parts[] = "**Examples**\n" . trim($_POST['sec_examples']);
                    if (trim($_POST['sec_practice'] ?? '') !== '') $parts[] = "**Practice A**\n" . trim($_POST['sec_practice']);
                    if (trim($_POST['sec_answers'] ?? '') !== '')  $parts[] = "**Answers**\n" . trim($_POST['sec_answers']);
                } elseif ($skill === 'reading') {
                    if (trim($_POST['sec_passage'] ?? '') !== '')  $parts[] = "**Passage**\n" . trim($_POST['sec_passage']);
                    if (trim($_POST['sec_practice'] ?? '') !== '') $parts[] = "**Practice A**\n" . trim($_POST['sec_practice']);
                    if (trim($_POST['sec_answers'] ?? '') !== '')  $parts[] = "**Answers**\n" . trim($_POST['sec_answers']);
                } elseif ($skill === 'writing') {
                    if (trim($_POST['sec_prompt'] ?? '') !== '')   $parts[] = "**Prompt**\n" . trim($_POST['sec_prompt']);
                    if (trim($_POST['sec_sample'] ?? '') !== '')   $parts[] = "**Sample**\n" . trim($_POST['sec_sample']);
                    if (trim($_POST['sec_tips'] ?? '') !== '')     $parts[] = "**Tips**\n" . trim($_POST['sec_tips']);
                } else { // vocabulary
                    if (trim($_POST['sec_words'] ?? '') !== '')    $parts[] = "**Word list**\n" . trim($_POST['sec_words']);
                    if (trim($_POST['sec_phonetic'] ?? '') !== '')    $parts[] = "**Phonetics**\n" . trim($_POST['sec_phonetic']);
                    if (trim($_POST['sec_examples'] ?? '') !== '') $parts[] = "**Examples**\n" . trim($_POST['sec_examples']);
                    if (trim($_POST['sec_practice'] ?? '') !== '') $parts[] = "**Practice A**\n" . trim($_POST['sec_practice']);
                    if (trim($_POST['sec_answers'] ?? '') !== '')  $parts[] = "**Answers**\n" . trim($_POST['sec_answers']);
                }
                $content = implode("\n\n", $parts);
            }

            $imageName = trim($_POST['image'] ?? '');
            // Upload ảnh từ máy local
            $uploadHelper = dirname(__DIR__) . '/helpers/UploadHelper.php';
            if (file_exists($uploadHelper)) {
                require_once $uploadHelper;
                $uploaded = UploadHelper::image('image_file', 'lesson');
                if ($uploaded) {
                    $imageName = $uploaded;
                }
            }

            $data = [
                'course_id'  => $cid,
                'title'      => trim($_POST['title'] ?? ''),
                'content'    => $content,
                'image'      => $imageName,
                'order_num'  => (int)($_POST['order_num'] ?? 1),
                'is_locked'  => isset($_POST['is_locked']) ? 1 : 0,
            ];
            if ($data['title'] === '') {
                $error = 'Thiếu tên bài học. Vui lòng nhập tiêu đề trước khi lưu.';
                $course = $this->courseModel->findById($cid);
            } elseif ($cid <= 0) {
                $error = 'Chưa xác định kỹ năng. Hãy chọn Grammar / Reading / Writing / Vocabulary ở menu bên trái.';
                $course = $this->courseModel->findById($cid);
            } else {
                if ($lessonId) {
                    $this->courseModel->updateLesson($lessonId, $data);
                    $_SESSION['flash_ok'] = 'Cập nhật bài học thành công.';
                } else {
                    $this->courseModel->createLesson($data);
                    $_SESSION['flash_ok'] = 'Thêm bài học thành công (' . strtoupper($skill) . ').';
                }
                header('Location: ' . URLROOT . '/admin/allLessons' . ($skill ? ('?skill=' . urlencode($skill)) : ''));
                exit;
            }
        }
        $this->view('admin/lesson_form', [
            'title'       => $lessonId ? 'Sửa bài học' : 'Thêm bài học',
            'admin_page'  => 'lesson_' . $skill,
            'course'      => $course,
            'courses'     => $allCourses,
            'lesson'      => $lesson,
            'error'       => $error,
            'skill'       => $skill,
            'from_all'    => true,
        ]);
    }

    public function lessonDelete($courseId, $lessonId) {
        $this->courseModel->deleteLesson((int)$lessonId);
        $_SESSION['flash_ok'] = 'Xóa bài học thành công.';
        header('Location: ' . URLROOT . '/admin/allLessons');
        exit;
    }

    public function quizzes() {
        $quizzes = [];
        if ($this->quizModel && method_exists($this->quizModel, 'getAllQuizzes')) {
            $quizzes = $this->quizModel->getAllQuizzes() ?: [];
        }
        $this->view('admin/quizzes', [
            'title'      => 'Bài kiểm tra',
            'admin_page' => 'quizzes',
            'quizzes'    => $quizzes,
            'flash'      => $_SESSION['flash_ok'] ?? null,
            'error'      => $_SESSION['flash_error'] ?? null,
        ]);
        unset($_SESSION['flash_ok'], $_SESSION['flash_error']);
    }

    /**
     * Form thêm / sửa bài kiểm tra + danh sách câu hỏi (kèm upload ảnh)
     */
    public function quizForm($id = null) {
        if (!$this->quizModel) {
            $this->quizModel = $this->model('Quiz');
        }
        if (!method_exists($this->quizModel, 'findById') || !method_exists($this->quizModel, 'create')) {
            die('Quiz.php chua cap nhat. Copy file app/models/Quiz.php moi (co findById, create, update, getQuestions).');
        }
        $quiz = $id ? $this->quizModel->findById($id) : null;
        $questions = ($id && method_exists($this->quizModel, 'getQuestions'))
            ? $this->quizModel->getQuestions($id) : [];
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $timeLimit = (int)($_POST['time_limit_min'] ?? 15);
            $passScore = (int)($_POST['pass_score'] ?? 60);
            $qTexts = $_POST['q_text'] ?? [];

            if ($title === '') {
                $error = 'Thiếu tiêu đề bài kiểm tra. Vui lòng nhập tên đề trước khi lưu.';
            } elseif ($timeLimit < 1) {
                $error = 'Thời gian làm bài phải từ 1 phút trở lên.';
            } elseif ($passScore < 0 || $passScore > 100) {
                $error = 'Điểm đạt phải nằm trong khoảng 0–100%.';
            } else {
                // Kiểm tra câu hỏi mới: nếu có dòng thì phải đủ A/B
                $invalidQ = null;
                if (is_array($qTexts)) {
                    foreach ($qTexts as $i => $text) {
                        $text = trim($text);
                        if ($text === '') continue;
                        $a = trim($_POST['q_a'][$i] ?? '');
                        $b = trim($_POST['q_b'][$i] ?? '');
                        if ($a === '' || $b === '') {
                            $invalidQ = $i + 1;
                            break;
                        }
                    }
                }
                if ($invalidQ !== null) {
                    $error = "Câu hỏi #{$invalidQ}: cần ít nhất đáp án A và B.";
                } else {
                    $payload = [
                        'title'          => $title,
                        'description'    => trim($_POST['description'] ?? ''),
                        'time_limit_min' => $timeLimit,
                        'pass_score'     => $passScore,
                        'quiz_type'      => 'practice',
                        'is_active'      => isset($_POST['is_active']) ? 1 : 0,
                    ];

                    if ($id) {
                        $ok = $this->quizModel->update($id, $payload);
                        $quizId = $ok ? (int)$id : false;
                        $_SESSION['flash_ok'] = 'Cập nhật bài kiểm tra thành công.';
                    } else {
                        $quizId = $this->quizModel->create($payload);
                        $_SESSION['flash_ok'] = 'Tạo bài kiểm tra thành công.';
                    }

                    if ($quizId) {
                        $uploadHelper = dirname(__DIR__) . '/helpers/UploadHelper.php';
                        if (file_exists($uploadHelper)) {
                            require_once $uploadHelper;
                        }
                        $images = class_exists('UploadHelper')
                            ? UploadHelper::imageArray('q_image', 'questions')
                            : [];

                        $added = 0;
                        if (is_array($qTexts)) {
                            foreach ($qTexts as $i => $text) {
                                $text = trim($text);
                                if ($text === '') continue;
                                $qData = [
                                    'quiz_id'        => $quizId,
                                    'question_text'  => $text,
                                    'option_a'       => trim($_POST['q_a'][$i] ?? ''),
                                    'option_b'       => trim($_POST['q_b'][$i] ?? ''),
                                    'option_c'       => trim($_POST['q_c'][$i] ?? ''),
                                    'option_d'       => trim($_POST['q_d'][$i] ?? ''),
                                    'correct_option' => strtoupper(trim($_POST['q_correct'][$i] ?? 'A')),
                                    'explanation'    => trim($_POST['q_explain'][$i] ?? ''),
                                    'type'           => 'quiz',
                                    'skill'          => trim($_POST['q_skill'][$i] ?? '') ?: null,
                                    'image'          => $images[$i] ?? null,
                                ];
                                if ($this->questionModel->create($qData)) $added++;
                            }
                        }
                        if ($added > 0) {
                            $_SESSION['flash_ok'] .= " Đã thêm {$added} câu hỏi.";
                        }
                        header('Location: ' . URLROOT . '/admin/quizForm/' . $quizId);
                        exit;
                    }
                    $error = 'Không lưu được bài kiểm tra. Kiểm tra kết nối database hoặc bảng quizzes.';
                    unset($_SESSION['flash_ok']);
                }
            }
        }

        $this->view('admin/quiz_form', [
            'title'      => $id ? 'Sửa bài kiểm tra' : 'Thêm bài kiểm tra',
            'admin_page' => 'quizzes',
            'quiz'       => $quiz,
            'questions'  => $questions,
            'error'      => $error,
            'flash'      => $_SESSION['flash_ok'] ?? null,
        ]);
        unset($_SESSION['flash_ok']);
    }

    public function quizDelete($id) {
        if (!$this->quizModel) {
            $this->quizModel = $this->model('Quiz');
        }
        $id = (int)$id;
        $quiz = method_exists($this->quizModel, 'findById') ? $this->quizModel->findById($id) : null;
        if (!$quiz) {
            $_SESSION['flash_error'] = 'Không tìm thấy bài kiểm tra cần xóa (ID không hợp lệ).';
        } else {
            $this->quizModel->delete($id);
            $_SESSION['flash_ok'] = 'Xóa bài kiểm tra thành công.';
        }
        header('Location: ' . URLROOT . '/admin/quizzes');
        exit;
    }

    public function questions() {
        $list = $this->questionModel->getAll(200);
        $lessons = $this->courseModel->getAllLessonsWithCourse(300);
        $courses = $this->courseModel->getAllCourses(100);
        $this->view('admin/questions', [
            'title'      => 'Ngân hàng câu hỏi',
            'admin_page' => 'questions',
            'questions'  => $list ?: [],
            'lessons'    => $lessons,
            'courses'    => $courses,
            'flash'      => $_SESSION['flash_ok'] ?? null,
        ]);
        unset($_SESSION['flash_ok']);
    }

    public function questionForm($id = null) {
        $q = $id ? $this->questionModel->findById($id) : null;
        $lessons = $this->courseModel->getAllLessonsWithCourse(300);
        $courses = $this->courseModel->getAllCourses(100);
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'lesson_id'      => $_POST['lesson_id'] ?? null,
                'course_id'      => $_POST['course_id'] ?? null,
                'question_text'  => trim($_POST['question_text'] ?? ''),
                'option_a'       => trim($_POST['option_a'] ?? ''),
                'option_b'       => trim($_POST['option_b'] ?? ''),
                'option_c'       => trim($_POST['option_c'] ?? ''),
                'option_d'       => trim($_POST['option_d'] ?? ''),
                'correct_option' => $_POST['correct_option'] ?? 'A',
                'explanation'    => trim($_POST['explanation'] ?? ''),
                'type'           => $_POST['type'] ?? 'lesson',
                'skill'          => $_POST['skill'] ?? null,
            ];
            if ($data['question_text'] === '') {
                $error = 'Vui lòng nhập nội dung câu hỏi.';
            } else {
                if ($id) {
                    $this->questionModel->update($id, $data);
                    $_SESSION['flash_ok'] = 'Đã cập nhật câu hỏi.';
                } else {
                    $this->questionModel->create($data);
                    $_SESSION['flash_ok'] = 'Đã thêm câu hỏi.';
                }
                header('Location: ' . URLROOT . '/admin/questions');
                exit;
            }
        }
        $this->view('admin/question_form', [
            'title'      => $id ? 'Sửa câu hỏi' : 'Thêm câu hỏi',
            'admin_page' => 'questions',
            'question'   => $q,
            'lessons'    => $lessons,
            'courses'    => $courses,
            'error'      => $error,
        ]);
    }

    public function questionDelete($id) {
        $this->questionModel->delete((int)$id);
        $_SESSION['flash_ok'] = 'Đã xóa câu hỏi.';
        header('Location: ' . URLROOT . '/admin/questions');
        exit;
    }

    /** Bật/tắt khóa bài học (is_locked) — bắt đăng nhập */
    public function toggleLock($lessonId) {
        $lessonId = (int)$lessonId;
        $lesson = $this->courseModel->getLessonById($lessonId);
        if ($lesson) {
            $new = empty($lesson['is_locked']) ? 1 : 0;
            $this->courseModel->setLessonLock($lessonId, $new);
            $_SESSION['flash_ok'] = $new
                ? 'Đã khóa bài — khách phải đăng nhập mới xem được.'
                : 'Đã mở khóa — khách xem tự do.';
        }
        $back = $_GET['back'] ?? (URLROOT . '/admin/allLessons');
        header('Location: ' . $back);
        exit;
    }

    /** Flashcards của 1 bài */
    public function flashcards($lessonId) {
        $lesson = $this->courseModel->getLessonById($lessonId);
        if (!$lesson) {
            header('Location: ' . URLROOT . '/admin/allLessons');
            exit;
        }
        $cSkill = strtolower($lesson['skill'] ?? '');
        if ($cSkill !== 'vocabulary') {
            $_SESSION['flash_ok'] = 'Flashcard chỉ dùng cho bài Vocabulary.';
            header('Location: ' . URLROOT . '/admin/allLessons' . ($cSkill ? ('?skill=' . urlencode($cSkill)) : ''));
            exit;
        }
        $cards = $this->courseModel->getFlashcards($lessonId);
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $front = trim($_POST['front_text'] ?? '');
            $back  = trim($_POST['back_text'] ?? '');
            if ($front === '' || $back === '') {
                $error = 'Nhập mặt trước và mặt sau.';
            } else {
                $this->courseModel->createFlashcard([
                    'lesson_id'  => (int)$lessonId,
                    'front_text' => $front,
                    'phonetic'   => trim($_POST['phonetic'] ?? ''),
                    'back_text'  => $back,
                    'order_num'  => (int)($_POST['order_num'] ?? 1),
                ]);
                $_SESSION['flash_ok'] = 'Đã thêm flashcard.';
                header('Location: ' . URLROOT . '/admin/flashcards/' . (int)$lessonId);
                exit;
            }
        }
        $this->view('admin/flashcards', [
            'title'      => 'Flashcards: ' . ($lesson['title'] ?? ''),
            'admin_page' => 'all_lessons',
            'lesson'     => $lesson,
            'cards'      => $cards,
            'error'      => $error,
            'flash'      => $_SESSION['flash_ok'] ?? null,
        ]);
        unset($_SESSION['flash_ok']);
    }

    public function flashcardDelete($lessonId, $cardId) {
        $this->courseModel->deleteFlashcard((int)$cardId);
        $_SESSION['flash_ok'] = 'Đã xóa flashcard.';
        header('Location: ' . URLROOT . '/admin/flashcards/' . (int)$lessonId);
        exit;
    }

    public function progress() {
        $enrollments = [];
        $attempts = [];
        try {
            $pdo = Database::conn('learning');
            try {
                $enrollments = $pdo->query(
                    "SELECT e.*, u.username, u.email, c.title AS course_title
                     FROM enrollments e
                     LEFT JOIN users u ON u.id = e.user_id
                     LEFT JOIN courses c ON c.id = e.course_id
                     ORDER BY e.id DESC LIMIT 50"
                )->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {}
            try {
                $attempts = $pdo->query(
                    "SELECT a.*, u.username FROM test_attempts a
                     LEFT JOIN users u ON u.id = a.user_id
                     ORDER BY a.id DESC LIMIT 50"
                )->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {}
        } catch (Exception $e) {}
        $this->view('admin/progress', [
            'title'       => 'Tiến độ & kết quả',
            'admin_page'  => 'progress',
            'enrollments' => $enrollments,
            'attempts'    => $attempts,
            'stats'       => $this->stats(),
        ]);
    }
}
