<?php
/**
 * Quiz trên schema english_learning
 * - bảng quizzes (đề kiểm tra)
 * - questions.quiz_id (câu thuộc đề)
 * - test_attempts (kết quả học viên)
 */
class Quiz {
    private $conn;

    public function __construct() {
        $db = new Database('learning');
        $this->conn = $db->getConnection();
        $this->ensureSchema();
    }

    private function ensureSchema() {
        try {
            $this->conn->exec(
                "CREATE TABLE IF NOT EXISTS `quizzes` (
                  `id` int(11) NOT NULL AUTO_INCREMENT,
                  `title` varchar(200) NOT NULL,
                  `description` text DEFAULT NULL,
                  `time_limit_min` int(11) DEFAULT 15,
                  `pass_score` int(11) DEFAULT 60,
                  `quiz_type` varchar(30) DEFAULT 'practice',
                  `is_active` tinyint(1) DEFAULT 1,
                  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                  PRIMARY KEY (`id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
            );
        } catch (Exception $e) { /* ignore */ }

        try {
            $this->conn->query("SELECT quiz_id FROM questions LIMIT 1");
        } catch (Exception $e) {
            try {
                $this->conn->exec("ALTER TABLE `questions` ADD COLUMN `quiz_id` int(11) DEFAULT NULL");
            } catch (Exception $e2) { /* ignore */ }
        }
        try {
            $this->conn->query("SELECT image FROM questions LIMIT 1");
        } catch (Exception $e) {
            try {
                $this->conn->exec("ALTER TABLE `questions` ADD COLUMN `image` varchar(255) DEFAULT NULL");
            } catch (Exception $e2) { /* ignore */ }
        }
    }

    public function getAllQuizzes() {
        $rows = [];
        try {
            $sql = "SELECT q.*,
                           (SELECT COUNT(*) FROM questions qs WHERE qs.quiz_id = q.id) AS question_count
                    FROM quizzes q
                    ORDER BY q.id DESC";
            $rows = $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            $rows = [];
        }

        // Chỉ hiện đề thật trong bảng quizzes (ID > 0 mới Sửa/Xóa được)
        return $rows;
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM quizzes WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create($data) {
        $sql = "INSERT INTO quizzes (title, description, time_limit_min, pass_score, quiz_type, is_active)
                VALUES (:title, :description, :time_limit_min, :pass_score, :quiz_type, :is_active)";
        $stmt = $this->conn->prepare($sql);
        $ok = $stmt->execute([
            ':title'          => $data['title'],
            ':description'    => $data['description'] ?? null,
            ':time_limit_min' => (int)($data['time_limit_min'] ?? 15),
            ':pass_score'     => (int)($data['pass_score'] ?? 60),
            ':quiz_type'      => $data['quiz_type'] ?? 'practice',
            ':is_active'      => isset($data['is_active']) ? (int)$data['is_active'] : 1,
        ]);
        return $ok ? (int)$this->conn->lastInsertId() : false;
    }

    public function update($id, $data) {
        $sql = "UPDATE quizzes SET
                    title = :title,
                    description = :description,
                    time_limit_min = :time_limit_min,
                    pass_score = :pass_score,
                    quiz_type = :quiz_type,
                    is_active = :is_active
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'             => (int)$id,
            ':title'          => $data['title'],
            ':description'    => $data['description'] ?? null,
            ':time_limit_min' => (int)($data['time_limit_min'] ?? 15),
            ':pass_score'     => (int)($data['pass_score'] ?? 60),
            ':quiz_type'      => $data['quiz_type'] ?? 'practice',
            ':is_active'      => isset($data['is_active']) ? (int)$data['is_active'] : 1,
        ]);
    }

    public function delete($id) {
        $id = (int)$id;
        try {
            $this->conn->prepare("UPDATE questions SET quiz_id = NULL WHERE quiz_id = :id")->execute([':id' => $id]);
        } catch (Exception $e) { /* ignore */ }
        $stmt = $this->conn->prepare("DELETE FROM quizzes WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getQuestions($quizId) {
        try {
            $stmt = $this->conn->prepare(
                "SELECT * FROM questions WHERE quiz_id = :qid ORDER BY id ASC"
            );
            $stmt->execute([':qid' => (int)$quizId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            return [];
        }
    }
    public function getStudentAttempts($userId, $limit = 20) {
        $limit = max(1, (int)$limit);
        try {
            $sql = "SELECT ta.*,
                           ta.score AS total_score,
                           ta.type AS quiz_type,
                           COALESCE(l.title,
                               CASE
                                 WHEN ta.type = 'placement' THEN 'Placement Test'
                                 WHEN ta.type = 'practice' THEN 'Luyện đề API'
                                 ELSE 'Quiz'
                               END
                           ) AS quiz_title,
                           c.title AS course_title
                    FROM test_attempts ta
                    LEFT JOIN lessons l ON l.id = ta.lesson_id
                    LEFT JOIN courses c ON c.id = ta.course_id
                    WHERE ta.user_id = :uid
                    ORDER BY COALESCE(ta.submitted_at, ta.started_at, ta.created_at) DESC
                    LIMIT {$limit}";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':uid' => (int)$userId]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
            return $this->annotateAttemptChanges($rows);
        } catch (Exception $e) {
            try {
                $sql = "SELECT ta.*,
                               ta.score AS total_score,
                               ta.type AS quiz_type,
                               CASE
                                 WHEN ta.type = 'placement' THEN 'Placement Test'
                                 WHEN ta.type = 'practice' THEN 'Luyện đề API'
                                 ELSE 'Quiz'
                               END AS quiz_title,
                               c.title AS course_title
                        FROM test_attempts ta
                        LEFT JOIN courses c ON c.id = ta.course_id
                        WHERE ta.user_id = :uid
                        ORDER BY COALESCE(ta.submitted_at, ta.created_at) DESC
                        LIMIT {$limit}";
                $stmt = $this->conn->prepare($sql);
                $stmt->execute([':uid' => (int)$userId]);
                return $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e2) {
                return [];
            }
        }
    }

    /**
     * Gắn thông tin tăng/giảm điểm cho từng lần làm bài.
     * Danh sách đầu vào đang sắp xếp mới nhất -> cũ nhất.
     */
    private function annotateAttemptChanges($rows) {
        if (empty($rows)) {
            return [];
        }

        $previousByKey = [];

        // Đi từ lần cũ nhất lên lần mới nhất để biết "lần trước".
        for ($i = count($rows) - 1; $i >= 0; $i--) {
            $type = $rows[$i]['quiz_type'] ?? ($rows[$i]['type'] ?? 'quiz');
            $courseId = (int)($rows[$i]['course_id'] ?? 0);
            $lessonId = (int)($rows[$i]['lesson_id'] ?? 0);

            // Placement và practice được so theo loại bài.
            // Quiz bài học được tách theo course/lesson nếu có.
            if ($type === 'placement' || $type === 'practice') {
                $key = $type;
            } else {
                $key = $type . '|' . $courseId . '|' . $lessonId;
            }

            $currentPercent = (float)($rows[$i]['percent'] ?? 0);

            if (isset($previousByKey[$key])) {
                $rows[$i]['previous_percent'] = $previousByKey[$key]['percent'];
                $rows[$i]['score_change'] = round(
                    $currentPercent - $previousByKey[$key]['percent'],
                    2
                );
                $rows[$i]['previous_level'] = $previousByKey[$key]['level'];
            } else {
                $rows[$i]['previous_percent'] = null;
                $rows[$i]['score_change'] = null;
                $rows[$i]['previous_level'] = null;
            }

            $previousByKey[$key] = [
                'percent' => $currentPercent,
                'level' => $rows[$i]['level_result'] ?? null,
            ];
        }

        return $rows;
    }

    /**
     * Lấy lần làm bài gần nhất trước khi lưu kết quả mới.
     */
    public function getLatestAttempt($userId, $type, $courseId = null, $lessonId = null) {
        $allowed = ['placement', 'quiz', 'practice'];
        if (!in_array($type, $allowed, true)) {
            $type = 'quiz';
        }

        try {
            $sql = "SELECT *
                    FROM test_attempts
                    WHERE user_id = :uid
                      AND type = :type";
            $params = [
                ':uid' => (int)$userId,
                ':type' => $type,
            ];

            if ($type === 'quiz' && $lessonId !== null) {
                $sql .= " AND lesson_id = :lid";
                $params[':lid'] = (int)$lessonId;
            } elseif ($type === 'quiz' && $courseId !== null) {
                $sql .= " AND course_id = :cid";
                $params[':cid'] = (int)$courseId;
            }

            $sql .= " ORDER BY COALESCE(submitted_at, started_at, created_at) DESC
                      LIMIT 1";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (Exception $e) {
            return null;
        }
    }

    public function saveAttempt(
        $userId,
        $type,
        $score,
        $totalQuestions,
        $percent,
        $levelResult = null,
        $courseId = null,
        $lessonId = null
    ) {
        $allowed = ['placement', 'quiz', 'practice'];
        if (!in_array($type, $allowed, true)) {
            $type = 'quiz';
        }

        try {
            $sql = "INSERT INTO test_attempts
                    (user_id, course_id, lesson_id, type, score, total_questions,
                     percent, level_result, status, started_at, submitted_at)
                    VALUES
                    (:uid, :cid, :lid, :type, :score, :total,
                     :percent, :level, 'submitted', NOW(), NOW())";

            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':uid' => (int)$userId,
                ':cid' => $courseId !== null ? (int)$courseId : null,
                ':lid' => $lessonId !== null ? (int)$lessonId : null,
                ':type' => $type,
                ':score' => (float)$score,
                ':total' => (int)$totalQuestions,
                ':percent' => (float)$percent,
                ':level' => $levelResult ?: null,
            ]);
        } catch (Exception $e) {
            // Fallback nếu DB chưa có lesson_id.
            try {
                $sql = "INSERT INTO test_attempts
                        (user_id, course_id, type, score, total_questions,
                         percent, level_result, status, started_at, submitted_at)
                        VALUES
                        (:uid, :cid, :type, :score, :total,
                         :percent, :level, 'submitted', NOW(), NOW())";

                $stmt = $this->conn->prepare($sql);
                return $stmt->execute([
                    ':uid' => (int)$userId,
                    ':cid' => $courseId !== null ? (int)$courseId : null,
                    ':type' => $type,
                    ':score' => (float)$score,
                    ':total' => (int)$totalQuestions,
                    ':percent' => (float)$percent,
                    ':level' => $levelResult ?: null,
                ]);
            } catch (Exception $e2) {
                return false;
            }
        }
    }

    public function countStudentAttempts($userId) {
        try {
            $stmt = $this->conn->prepare(
                "SELECT COUNT(*) FROM test_attempts WHERE user_id = :uid"
            );
            $stmt->execute([':uid' => (int)$userId]);
            return (int)$stmt->fetchColumn();
        } catch (Exception $e) {
            return 0;
        }
    }

    /** Danh sách bài thi hiển thị riêng trong Góc học tập. */
    public function getStudentQuizMenu() {
        $rows = [];
        try {
            $cntPlacement = (int)$this->conn->query(
                "SELECT COUNT(*) FROM questions WHERE type = 'placement'"
            )->fetchColumn();
        } catch (Exception $e) {
            $cntPlacement = 0;
        }

        if ($cntPlacement > 0) {
            $rows[] = [
                'id' => 1,
                'title' => 'Placement Test – Xếp lớp',
                'time_limit_min' => 20,
                'quiz_type' => 'placement',
                'pass_score' => 60,
                'question_count' => $cntPlacement,
                'url' => URLROOT . '/exam/placement',
            ];
        }

        $rows[] = [
            'id' => 0,
            'title' => 'Luyện đề thật (Open Trivia API)',
            'time_limit_min' => 15,
            'quiz_type' => 'api',
            'pass_score' => 0,
            'question_count' => 10,
            'url' => URLROOT . '/exam/practice',
        ];
        return $rows;
    }
}
