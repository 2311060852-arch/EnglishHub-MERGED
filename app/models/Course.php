<?php
/**
 * Schema english_learning: courses, lessons, enrollments, flashcards
 */
class Course {
    private $conn;

    public function __construct() {
        $db = new Database('learning');
        $this->conn = $db->getConnection();
    }

    public function getPublishedCourses($limit = 20) {
        $limit = (int)$limit;
        $sql = "SELECT c.*,
                       c.level AS level_code,
                       c.level AS level_name,
                       c.description AS subtitle,
                       1 AS is_free,
                       0 AS duration_hours,
                       (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS total_lessons
                FROM courses c
                WHERE c.is_active = 1
                ORDER BY c.id DESC
                LIMIT {$limit}";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllCourses($limit = 50) {
        $limit = (int)$limit;
        $sql = "SELECT c.*,
                       c.level AS level_code,
                       c.level AS level_name,
                       c.description AS subtitle,
                       1 AS is_free,
                       0 AS duration_hours,
                       (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS total_lessons
                FROM courses c
                ORDER BY c.id DESC
                LIMIT {$limit}";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM courses WHERE id = :id LIMIT 1");
        $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Khóa học gợi ý theo level CEFR sau Placement Test.
     * Đủ kỹ năng trừ Speaking: grammar, vocabulary, reading, writing, listening.
     */
    public function getCoursesByLevel($level, $limit = 8) {
        $level = strtoupper(trim((string)$level));
        $limit = (int)$limit;
        $sql = "SELECT c.*,
                       c.level AS level_code,
                       c.level AS level_name,
                       (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS total_lessons
                FROM courses c
                WHERE c.is_active = 1
                  AND UPPER(c.level) = :level
                  AND (c.skill IS NULL OR LOWER(c.skill) NOT IN ('speaking'))
                ORDER BY
                  FIELD(LOWER(IFNULL(c.skill,'')), 'grammar','vocabulary','reading','writing','listening') ASC,
                  c.id ASC
                LIMIT {$limit}";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':level' => $level]);
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                return $rows;
            }
            $neighbors = [
                'A1' => ['A1', 'A2'],
                'A2' => ['A1', 'A2', 'B1'],
                'B1' => ['A2', 'B1', 'B2'],
                'B2' => ['B1', 'B2', 'C1'],
                'C1' => ['B2', 'C1', 'C2'],
                'C2' => ['C1', 'C2'],
            ];
            $levels = $neighbors[$level] ?? [$level];
            $in = implode(',', array_map(function ($lv) {
                return $this->conn->quote($lv);
            }, $levels));
            $sql2 = "SELECT c.*,
                            c.level AS level_code,
                            c.level AS level_name,
                            (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS total_lessons
                     FROM courses c
                     WHERE c.is_active = 1
                       AND UPPER(c.level) IN ({$in})
                       AND (c.skill IS NULL OR LOWER(c.skill) NOT IN ('speaking'))
                     ORDER BY FIELD(UPPER(c.level), {$in}), c.id ASC
                     LIMIT {$limit}";
            return $this->conn->query($sql2)->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            return [];
        }
    }

    public function create($data) {
        $sql = "INSERT INTO courses (title, description, objective, duration, skill, level, image, is_active, created_by)
                VALUES (:title, :description, :objective, :duration, :skill, :level, :image, :is_active, :created_by)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':title'       => $data['title'],
            ':description' => $data['description'] ?? null,
            ':objective'   => $data['objective'] ?? null,
            ':duration'    => $data['duration'] ?? null,
            ':skill'       => $data['skill'] ?? 'vocabulary',
            ':level'       => $data['level'] ?? 'A1',
            ':image'       => $data['image'] ?? 'course_default.jpg',
            ':is_active'   => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            ':created_by'  => $data['created_by'] ?? null,
        ]) ? (int)$this->conn->lastInsertId() : false;
    }

    public function update($id, $data) {
        $sql = "UPDATE courses SET
                    title = :title, description = :description, objective = :objective,
                    duration = :duration, skill = :skill, level = :level,
                    image = :image, is_active = :is_active
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':title'       => $data['title'],
            ':description' => $data['description'] ?? null,
            ':objective'   => $data['objective'] ?? null,
            ':duration'    => $data['duration'] ?? null,
            ':skill'       => $data['skill'] ?? 'vocabulary',
            ':level'       => $data['level'] ?? 'A1',
            ':image'       => $data['image'] ?? 'course_default.jpg',
            ':is_active'   => isset($data['is_active']) ? (int)$data['is_active'] : 1,
            ':id'          => (int)$id,
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM courses WHERE id = :id");
        return $stmt->execute([':id' => (int)$id]);
    }

    public function getAllLessonsWithCourse($limit = 200) {
        $limit = (int)$limit;
        $sql = "SELECT l.*, c.title AS course_title, c.skill, c.level AS level_name
                FROM lessons l
                LEFT JOIN courses c ON c.id = l.course_id
                ORDER BY c.skill ASC, c.level ASC, l.order_num ASC, l.id DESC
                LIMIT {$limit}";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLessonsByCourse($courseId) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM lessons WHERE course_id = :cid ORDER BY order_num ASC, id ASC"
        );
        $stmt->execute([':cid' => (int)$courseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Lọc bài học theo skill + level của khóa (menu GRAMMAR A1, READING B1…)
     */
    public function getLessonsBySkillLevel($skill = null, $level = null, $limit = 60) {
        $limit = (int)$limit;
        $sql = "SELECT l.*, c.title AS course_title, c.level AS level_name, c.skill,
                       1 AS is_preview, 15 AS duration_minutes
                FROM lessons l
                JOIN courses c ON c.id = l.course_id
                WHERE c.is_active = 1";
        $params = [];
        if ($skill) {
            $sql .= " AND LOWER(c.skill) = :skill";
            $params[':skill'] = strtolower($skill);
        }
        if ($level) {
            $sql .= " AND UPPER(c.level) = :level";
            $params[':level'] = strtoupper($level);
        }
        $sql .= " ORDER BY c.level ASC, l.order_num ASC, l.id ASC LIMIT {$limit}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Tìm bài học theo tên + skill + level (trang chủ)
     */
    public function searchLessons($q = '', $skill = null, $level = null, $limit = 24) {
        $limit = (int)$limit;
        $q = trim((string)$q);

        // Chuẩn hoá từ khóa skill tiếng Việt / English
        $skillMap = [
            'ngu phap' => 'grammar', 'ngữ pháp' => 'grammar', 'grammar' => 'grammar',
            'doc' => 'reading', 'đọc' => 'reading', 'reading' => 'reading',
            'viet' => 'writing', 'viết' => 'writing', 'writing' => 'writing',
            'tu vung' => 'vocabulary', 'từ vựng' => 'vocabulary', 'vocabulary' => 'vocabulary', 'vocab' => 'vocabulary',
        ];
        $qLower = mb_strtolower($q);
        if ($skill === null && isset($skillMap[$qLower])) {
            $skill = $skillMap[$qLower];
        }
        // Level: A1, A2...
        if ($level === null && preg_match('/^(pre-)?a1|a2|b1|b2|c1|c2$/i', $q)) {
            $level = strtoupper($q);
        }

        $sql = "SELECT l.*, c.title AS course_title, c.level AS level_name, c.skill,
                       1 AS is_preview, 15 AS duration_minutes
                FROM lessons l
                JOIN courses c ON c.id = l.course_id
                WHERE c.is_active = 1";
        $params = [];

        if ($skill) {
            $sql .= " AND LOWER(c.skill) = :skill";
            $params[':skill'] = strtolower($skill);
        } elseif ($level) {
            $sql .= " AND UPPER(c.level) = :level";
            $params[':level'] = strtoupper($level);
        } elseif ($q !== '') {
            $sql .= " AND (
                l.title LIKE :q
                OR c.title LIKE :q2
                OR c.skill LIKE :q3
                OR c.level LIKE :q4
            )";
            $like = '%' . $q . '%';
            $params[':q'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        $sql .= " ORDER BY l.id DESC LIMIT {$limit}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Tìm bài học có phân trang (offset + limit)
     */
    public function searchLessonsPaged($q = '', $skill = null, $level = null, $limit = 12, $offset = 0) {
        $limit  = max(1, (int)$limit);
        $offset = max(0, (int)$offset);
        $q = trim((string)$q);

        $skillMap = [
            'ngu phap' => 'grammar', 'ngữ pháp' => 'grammar', 'grammar' => 'grammar',
            'doc' => 'reading', 'đọc' => 'reading', 'reading' => 'reading',
            'viet' => 'writing', 'viết' => 'writing', 'writing' => 'writing',
            'tu vung' => 'vocabulary', 'từ vựng' => 'vocabulary', 'vocabulary' => 'vocabulary', 'vocab' => 'vocabulary',
        ];
        $qLower = mb_strtolower($q);
        if ($skill === null && isset($skillMap[$qLower])) {
            $skill = $skillMap[$qLower];
        }
        if ($level === null && preg_match('/^(pre-)?a1|a2|b1|b2|c1|c2$/i', $q)) {
            $level = strtoupper($q);
        }

        $where = " WHERE c.is_active = 1";
        $params = [];
        if ($skill) {
            $where .= " AND LOWER(c.skill) = :skill";
            $params[':skill'] = strtolower($skill);
        } elseif ($level) {
            $where .= " AND UPPER(c.level) = :level";
            $params[':level'] = strtoupper($level);
        } elseif ($q !== '') {
            $where .= " AND (
                l.title LIKE :q
                OR c.title LIKE :q2
                OR c.skill LIKE :q3
                OR c.level LIKE :q4
            )";
            $like = '%' . $q . '%';
            $params[':q'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        $countSql = "SELECT COUNT(*) FROM lessons l JOIN courses c ON c.id = l.course_id" . $where;
        $countStmt = $this->conn->prepare($countSql);
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();

        $sql = "SELECT l.*, c.title AS course_title, c.level AS level_name, c.skill,
                       1 AS is_preview, 15 AS duration_minutes
                FROM lessons l
                JOIN courses c ON c.id = l.course_id
                {$where}
                ORDER BY l.id DESC
                LIMIT {$limit} OFFSET {$offset}";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return [
            'items' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
        ];
    }

    public function getRecentLessons($limit = 8, $offset = 0) {
        $limit  = max(1, (int)$limit);
        $offset = max(0, (int)$offset);
        $sql = "SELECT l.*, c.title AS course_title, c.level AS level_name, c.skill,
                       1 AS is_preview, 'mixed' AS content_type, 15 AS duration_minutes
                FROM lessons l
                JOIN courses c ON c.id = l.course_id
                WHERE c.is_active = 1
                ORDER BY l.id DESC
                LIMIT {$limit} OFFSET {$offset}";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countActiveLessons() {
        $sql = "SELECT COUNT(*) FROM lessons l
                JOIN courses c ON c.id = l.course_id
                WHERE c.is_active = 1";
        return (int)$this->conn->query($sql)->fetchColumn();
    }

    public function getLessonById($id) {
        $stmt = $this->conn->prepare(
            "SELECT l.*, c.title AS course_title, c.level, c.skill
             FROM lessons l
             JOIN courses c ON c.id = l.course_id
             WHERE l.id = :id LIMIT 1"
        );
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createLesson($data) {
        $sql = "INSERT INTO lessons (course_id, title, content, image, order_num, is_locked)
                VALUES (:course_id, :title, :content, :image, :order_num, :is_locked)";
        $stmt = $this->conn->prepare($sql);
        $ok = $stmt->execute([
            ':course_id' => (int)$data['course_id'],
            ':title'     => $data['title'],
            ':content'   => $data['content'] ?? null,
            ':image'     => ($data['image'] ?? '') !== '' ? $data['image'] : null,
            ':order_num' => (int)($data['order_num'] ?? 1),
            ':is_locked' => (int)($data['is_locked'] ?? 0),
        ]);
        return $ok ? (int)$this->conn->lastInsertId() : false;
    }

    public function updateLesson($id, $data) {
        $sql = "UPDATE lessons SET title = :title, content = :content, image = :image,
                    order_num = :order_num, is_locked = :is_locked
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':title'     => $data['title'],
            ':content'   => $data['content'] ?? null,
            ':image'     => ($data['image'] ?? '') !== '' ? $data['image'] : null,
            ':order_num' => (int)($data['order_num'] ?? 1),
            ':is_locked' => (int)($data['is_locked'] ?? 0),
            ':id'        => (int)$id,
        ]);
    }

    public function deleteLesson($id) {
        $stmt = $this->conn->prepare("DELETE FROM lessons WHERE id = :id");
        return $stmt->execute([':id' => (int)$id]);
    }

    public function getFlashcards($lessonId) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM flashcards WHERE lesson_id = :lid ORDER BY order_num ASC"
        );
        $stmt->execute([':lid' => (int)$lessonId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getEnrolledCourses($userId) {
        $sql = "SELECT c.*,
                       c.level AS level_name,
                       c.level AS level_code,
                       e.progress AS progress_pct,
                       e.status AS enroll_status,
                       e.enrolled_at,
                       (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS total_lessons,
                       (SELECT COUNT(*)
                          FROM lesson_progress lp
                          JOIN lessons l2 ON l2.id = lp.lesson_id
                         WHERE lp.user_id = e.user_id
                           AND l2.course_id = c.id
                           AND lp.status = 'completed') AS completed_lessons
                FROM enrollments e
                JOIN courses c ON c.id = e.course_id
                WHERE e.user_id = :uid AND e.status != 'cancelled'
                ORDER BY e.enrolled_at DESC";
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':uid' => (int)$userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    public function isEnrolled($userId, $courseId) {
        try {
            $stmt = $this->conn->prepare(
                "SELECT id FROM enrollments
                 WHERE user_id = :uid AND course_id = :cid AND status != 'cancelled'
                 LIMIT 1"
            );
            $stmt->execute([':uid' => (int)$userId, ':cid' => (int)$courseId]);
            return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return false;
        }
    }

    public function getEnrollmentProgress($userId, $courseId) {
        try {
            $stmt = $this->conn->prepare(
                "SELECT progress FROM enrollments
                 WHERE user_id = :uid AND course_id = :cid AND status != 'cancelled'
                 LIMIT 1"
            );
            $stmt->execute([':uid' => (int)$userId, ':cid' => (int)$courseId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row ? (float)$row['progress'] : 0.0;
        } catch (Exception $e) {
            return 0.0;
        }
    }

    public function enroll($userId, $courseId) {
        if ($this->isEnrolled($userId, $courseId)) {
            return true;
        }
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO enrollments (user_id, course_id, status, progress)
                 VALUES (:uid, :cid, 'active', 0)"
            );
            return $stmt->execute([':uid' => (int)$userId, ':cid' => (int)$courseId]);
        } catch (Exception $e) {
            return false;
        }
    }

    public function setLessonLock($id, $locked) {
        $stmt = $this->conn->prepare("UPDATE lessons SET is_locked = :lk WHERE id = :id");
        return $stmt->execute([':lk' => $locked ? 1 : 0, ':id' => (int)$id]);
    }

    /**
     * 4 nhóm kỹ năng (bucket) để gắn bài học — học viên không thấy “khóa học”.
     */
    public function ensureSkillBuckets() {
        $skills = [
            'grammar'    => ['Grammar Lessons', 'Bài học ngữ pháp'],
            'reading'    => ['Reading Lessons', 'Bài học đọc hiểu'],
            'writing'    => ['Writing Lessons', 'Bài học viết'],
            'vocabulary' => ['Vocabulary Lessons', 'Bài học từ vựng'],
        ];
        foreach ($skills as $skill => $meta) {
            try {
                $stmt = $this->conn->prepare(
                    "SELECT id FROM courses WHERE LOWER(skill) = :sk LIMIT 1"
                );
                $stmt->execute([':sk' => $skill]);
                $id = $stmt->fetchColumn();
                if (!$id) {
                    $this->create([
                        'title'       => $meta[0],
                        'description' => $meta[1],
                        'objective'   => $meta[1],
                        'duration'    => null,
                        'skill'       => $skill,
                        'level'       => 'A1',
                        'image'       => 'course_default.jpg',
                        'is_active'   => 1,
                        'created_by'  => 1,
                    ]);
                }
            } catch (Exception $e) {
                // ignore
            }
        }
        return true;
    }

    public function getCourseIdBySkill($skill) {
        $skill = strtolower(trim((string)$skill));
        try {
            $stmt = $this->conn->prepare(
                "SELECT id FROM courses WHERE LOWER(skill) = :sk ORDER BY id ASC LIMIT 1"
            );
            $stmt->execute([':sk' => $skill]);
            return (int)$stmt->fetchColumn();
        } catch (Exception $e) {
            return 0;
        }
    }

    public function createFlashcard($data) {
        $sql = "INSERT INTO flashcards (lesson_id, front_text, phonetic, back_text, image, order_num)
                VALUES (:lesson_id, :front_text, :phonetic, :back_text, :image, :order_num)";
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([
                ':lesson_id'  => (int)$data['lesson_id'],
                ':front_text' => $data['front_text'],
                ':phonetic'   => $data['phonetic'] ?? null,
                ':back_text'  => $data['back_text'],
                ':image'      => $data['image'] ?? null,
                ':order_num'  => (int)($data['order_num'] ?? 1),
            ]) ? (int)$this->conn->lastInsertId() : false;
        } catch (Exception $e) {
            // fallback without phonetic/image
            $stmt = $this->conn->prepare(
                "INSERT INTO flashcards (lesson_id, front_text, back_text, order_num)
                 VALUES (:lesson_id, :front_text, :back_text, :order_num)"
            );
            return $stmt->execute([
                ':lesson_id'  => (int)$data['lesson_id'],
                ':front_text' => $data['front_text'],
                ':back_text'  => $data['back_text'],
                ':order_num'  => (int)($data['order_num'] ?? 1),
            ]) ? (int)$this->conn->lastInsertId() : false;
        }
    }

    public function deleteFlashcard($id) {
        $stmt = $this->conn->prepare("DELETE FROM flashcards WHERE id = :id");
        return $stmt->execute([':id' => (int)$id]);
    }

    public function getRecommendedCourses($level, $limit = 6) {
        $limit = max(1, (int)$limit);
        $level = strtoupper(trim((string)$level));

        $stmt = $this->conn->prepare(
            "SELECT c.*,
                    c.level AS level_code,
                    c.level AS level_name,
                    c.description AS subtitle,
                    1 AS is_free,
                    0 AS duration_hours,
                    (SELECT COUNT(*) FROM lessons l WHERE l.course_id = c.id) AS total_lessons
             FROM courses c
             WHERE c.is_active = 1
               AND UPPER(c.level) = :level
             ORDER BY c.skill ASC, c.id DESC
             LIMIT {$limit}"
        );
        $stmt->execute([':level' => $level]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Nếu level hiện tại chưa có khóa, dùng danh sách active để dashboard không trống.
        if (empty($rows)) {
            return $this->getPublishedCourses($limit);
        }
        return $rows;
    }

    public function getRecommendedLessons($level, $limit = 8) {
        $limit = max(1, (int)$limit);
        $stmt = $this->conn->prepare(
            "SELECT l.*, c.title AS course_title, c.level AS level_name, c.skill,
                    15 AS duration_minutes, 'mixed' AS content_type
             FROM lessons l
             JOIN courses c ON c.id = l.course_id
             WHERE c.is_active = 1
               AND UPPER(c.level) = :level
             ORDER BY l.id DESC
             LIMIT {$limit}"
        );
        $stmt->execute([':level' => strtoupper(trim((string)$level))]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $rows ?: $this->getRecentLessons($limit);
    }

    public function markLessonCompleted($userId, $lessonId) {
        $lesson = $this->getLessonById($lessonId);
        if (!$lesson) return false;

        $userId   = (int)$userId;
        $lessonId = (int)$lessonId;
        $courseId = (int)$lesson['course_id'];
        $this->enroll($userId, $courseId);

        try {
            $check = $this->conn->prepare(
                "SELECT id FROM lesson_progress
                 WHERE user_id = :uid AND lesson_id = :lid
                 ORDER BY id ASC LIMIT 1"
            );
            $check->execute([':uid' => $userId, ':lid' => $lessonId]);
            $id = $check->fetchColumn();

            if ($id) {
                $stmt = $this->conn->prepare(
                    "UPDATE lesson_progress
                     SET status = 'completed', completed_at = NOW()
                     WHERE id = :id"
                );
                $stmt->execute([':id' => (int)$id]);
            } else {
                $stmt = $this->conn->prepare(
                    "INSERT INTO lesson_progress (user_id, lesson_id, status, completed_at)
                     VALUES (:uid, :lid, 'completed', NOW())"
                );
                $stmt->execute([':uid' => $userId, ':lid' => $lessonId]);
            }
        } catch (Exception $e) {
            return false;
        }

        return $this->recalculateCourseProgress($userId, $courseId);
    }

    public function isLessonCompleted($userId, $lessonId) {
        $stmt = $this->conn->prepare(
            "SELECT id FROM lesson_progress
             WHERE user_id = :uid
               AND lesson_id = :lid
               AND status = 'completed'
             LIMIT 1"
        );
        $stmt->execute([
            ':uid' => (int)$userId,
            ':lid' => (int)$lessonId
        ]);
        return (bool)$stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getLessonProgressMap($userId, $courseId) {
        $stmt = $this->conn->prepare(
            "SELECT lp.lesson_id, lp.status
             FROM lesson_progress lp
             JOIN lessons l ON l.id = lp.lesson_id
             WHERE lp.user_id = :uid
               AND l.course_id = :cid"
        );
        $stmt->execute([
            ':uid' => (int)$userId,
            ':cid' => (int)$courseId
        ]);

        $map = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $map[(int)$row['lesson_id']] = $row['status'];
        }
        return $map;
    }

    public function recalculateCourseProgress($userId, $courseId) {
        $userId = (int)$userId;
        $courseId = (int)$courseId;

        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM lessons WHERE course_id = :cid"
        );
        $stmt->execute([':cid' => $courseId]);
        $total = (int)$stmt->fetchColumn();

        $stmt = $this->conn->prepare(
            "SELECT COUNT(DISTINCT lp.lesson_id)
             FROM lesson_progress lp
             JOIN lessons l ON l.id = lp.lesson_id
             WHERE lp.user_id = :uid
               AND l.course_id = :cid
               AND lp.status = 'completed'"
        );
        $stmt->execute([
            ':uid' => $userId,
            ':cid' => $courseId
        ]);
        $completed = (int)$stmt->fetchColumn();

        $progress = $total > 0 ? round(($completed / $total) * 100, 2) : 0.0;
        $status = $progress >= 100 ? 'completed' : 'active';

        $this->enroll($userId, $courseId);
        $stmt = $this->conn->prepare(
            "UPDATE enrollments
             SET progress = :progress, status = :status
             WHERE user_id = :uid AND course_id = :cid"
        );
        $stmt->execute([
            ':progress' => $progress,
            ':status' => $status,
            ':uid' => $userId,
            ':cid' => $courseId
        ]);

        return [
            'progress' => $progress,
            'completed' => $completed,
            'total' => $total,
            'status' => $status
        ];
    }

    public function getCompletedLessonCount($userId) {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(DISTINCT lesson_id)
             FROM lesson_progress
             WHERE user_id = :uid AND status = 'completed'"
        );
        $stmt->execute([':uid' => (int)$userId]);
        return (int)$stmt->fetchColumn();
    }

    public function getLearningHistory($userId, $limit = 10) {
        $limit = max(1, (int)$limit);
        $stmt = $this->conn->prepare(
            "SELECT lp.lesson_id, lp.status, lp.completed_at,
                    l.title AS lesson_title, l.course_id,
                    c.title AS course_title, c.level, c.skill
             FROM lesson_progress lp
             JOIN lessons l ON l.id = lp.lesson_id
             JOIN courses c ON c.id = l.course_id
             WHERE lp.user_id = :uid
               AND lp.status = 'completed'
             ORDER BY lp.completed_at DESC
             LIMIT {$limit}"
        );
        $stmt->execute([':uid' => (int)$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

public function isFavorite($userId, $lessonId)
{
    try {
        $stmt = $this->conn->prepare(
            "SELECT id
             FROM favorites
             WHERE user_id = :user_id
               AND lesson_id = :lesson_id
             LIMIT 1"
        );

        $stmt->execute([
            ':user_id'   => (int)$userId,
            ':lesson_id' => (int)$lessonId
        ]);

        return (bool)$stmt->fetch(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        return false;
    }
}

public function toggleFavorite($userId, $lessonId)
{
    $userId   = (int)$userId;
    $lessonId = (int)$lessonId;

    try {

        if ($this->isFavorite($userId, $lessonId)) {

            $stmt = $this->conn->prepare(
                "DELETE FROM favorites
                 WHERE user_id = :user_id
                   AND lesson_id = :lesson_id"
            );

            $stmt->execute([
                ':user_id'   => $userId,
                ':lesson_id' => $lessonId
            ]);

            return false;
        }

        $stmt = $this->conn->prepare(
            "INSERT INTO favorites
                (user_id, lesson_id)
             VALUES
                (:user_id, :lesson_id)"
        );

        $stmt->execute([
            ':user_id'   => $userId,
            ':lesson_id' => $lessonId
        ]);

        return true;

    } catch (Exception $e) {
        return false;
    }
}

public function getFavoriteLessonIds($userId)
{
    try {

        $stmt = $this->conn->prepare(
            "SELECT lesson_id
             FROM favorites
             WHERE user_id = :user_id"
        );

        $stmt->execute([
            ':user_id' => (int)$userId
        ]);

        return array_map(
            'intval',
            $stmt->fetchAll(PDO::FETCH_COLUMN)
        );

    } catch (Exception $e) {
        return [];
    }
}

public function getFavoriteLessons($userId, $limit = 10)
{
    $limit = max(1, (int)$limit);

    try {

        $stmt = $this->conn->prepare(
            "SELECT
                f.id AS favorite_id,
                f.created_at AS favorited_at,

                l.id AS lesson_id,
                l.title AS lesson_title,
                l.course_id,

                c.title AS course_title,
                c.level,
                c.skill

             FROM favorites f

             INNER JOIN lessons l
                ON l.id = f.lesson_id

             INNER JOIN courses c
                ON c.id = l.course_id

             WHERE f.user_id = :user_id

             ORDER BY f.created_at DESC

             LIMIT {$limit}"
        );

        $stmt->execute([
            ':user_id' => (int)$userId
        ]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (Exception $e) {
        return [];
    }
}
}
