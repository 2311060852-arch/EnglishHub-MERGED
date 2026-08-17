<?php
class Question {
    private $conn;

    public function __construct() {
        $db = new Database('learning');
        $this->conn = $db->getConnection();
    }

    public function getAll($limit = 200) {
        $limit = (int)$limit;
        $sql = "SELECT q.*, l.title AS lesson_title, c.title AS course_title
                FROM questions q
                LEFT JOIN lessons l ON l.id = q.lesson_id
                LEFT JOIN courses c ON c.id = q.course_id
                ORDER BY q.id DESC
                LIMIT {$limit}";
        try {
            return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM questions WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getPlacementQuestions() {
        try {
            // Ưu tiên thứ tự skill: grammar → reading → writing → speaking
            $stmt = $this->conn->query(
                "SELECT * FROM questions
                 WHERE type = 'placement'
                 ORDER BY
                   FIELD(LOWER(IFNULL(skill,'')), 'grammar','vocabulary','reading','writing','speaking') ASC,
                   id ASC"
            );
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (Exception $e) {
            $stmt = $this->conn->query(
                "SELECT * FROM questions WHERE type = 'placement' ORDER BY id ASC"
            );
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        }
    }

    public function countByType($type = 'placement') {
        try {
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM questions WHERE type = :t");
            $stmt->execute([':t' => $type]);
            return (int)$stmt->fetchColumn();
        } catch (Exception $e) {
            return 0;
        }
    }

    public function getByLesson($lessonId) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM questions WHERE lesson_id = :lid AND type = 'lesson' ORDER BY id ASC"
        );
        $stmt->execute([':lid' => (int)$lessonId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCourse($courseId) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM questions WHERE course_id = :cid ORDER BY id ASC"
        );
        $stmt->execute([':cid' => (int)$courseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $hasSkill = $this->hasSkillColumn();
        if ($hasSkill) {
            $sql = "INSERT INTO questions
                    (lesson_id, course_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, type, skill)
                    VALUES
                    (:lesson_id, :course_id, :question_text, :option_a, :option_b, :option_c, :option_d, :correct_option, :explanation, :type, :skill)";
        } else {
            $sql = "INSERT INTO questions
                    (lesson_id, course_id, question_text, option_a, option_b, option_c, option_d, correct_option, explanation, type)
                    VALUES
                    (:lesson_id, :course_id, :question_text, :option_a, :option_b, :option_c, :option_d, :correct_option, :explanation, :type)";
        }
        $stmt = $this->conn->prepare($sql);
        $params = [
            ':lesson_id'      => !empty($data['lesson_id']) ? (int)$data['lesson_id'] : null,
            ':course_id'      => !empty($data['course_id']) ? (int)$data['course_id'] : null,
            ':question_text'  => $data['question_text'],
            ':option_a'       => $data['option_a'] ?? null,
            ':option_b'       => $data['option_b'] ?? null,
            ':option_c'       => $data['option_c'] ?? null,
            ':option_d'       => $data['option_d'] ?? null,
            ':correct_option' => strtoupper($data['correct_option'] ?? 'A'),
            ':explanation'    => $data['explanation'] ?? null,
            ':type'           => $data['type'] ?? 'lesson',
        ];
        if ($hasSkill) {
            $params[':skill'] = $data['skill'] ?? null;
        }
        $ok = $stmt->execute($params);
        return $ok ? (int)$this->conn->lastInsertId() : false;
    }

    public function update($id, $data) {
        $hasSkill = $this->hasSkillColumn();
        if ($hasSkill) {
            $sql = "UPDATE questions SET
                        lesson_id = :lesson_id, course_id = :course_id,
                        question_text = :question_text,
                        option_a = :option_a, option_b = :option_b, option_c = :option_c, option_d = :option_d,
                        correct_option = :correct_option, explanation = :explanation, type = :type, skill = :skill
                    WHERE id = :id";
        } else {
            $sql = "UPDATE questions SET
                        lesson_id = :lesson_id, course_id = :course_id,
                        question_text = :question_text,
                        option_a = :option_a, option_b = :option_b, option_c = :option_c, option_d = :option_d,
                        correct_option = :correct_option, explanation = :explanation, type = :type
                    WHERE id = :id";
        }
        $stmt = $this->conn->prepare($sql);
        $params = [
            ':id'             => (int)$id,
            ':lesson_id'      => !empty($data['lesson_id']) ? (int)$data['lesson_id'] : null,
            ':course_id'      => !empty($data['course_id']) ? (int)$data['course_id'] : null,
            ':question_text'  => $data['question_text'],
            ':option_a'       => $data['option_a'] ?? null,
            ':option_b'       => $data['option_b'] ?? null,
            ':option_c'       => $data['option_c'] ?? null,
            ':option_d'       => $data['option_d'] ?? null,
            ':correct_option' => strtoupper($data['correct_option'] ?? 'A'),
            ':explanation'    => $data['explanation'] ?? null,
            ':type'           => $data['type'] ?? 'lesson',
        ];
        if ($hasSkill) {
            $params[':skill'] = $data['skill'] ?? null;
        }
        return $stmt->execute($params);
    }

    private function hasSkillColumn() {
        static $cached = null;
        if ($cached !== null) return $cached;
        try {
            $this->conn->query("SELECT skill FROM questions LIMIT 1");
            $cached = true;
        } catch (Exception $e) {
            $cached = false;
        }
        return $cached;
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM questions WHERE id = :id");
        return $stmt->execute([':id' => (int)$id]);
    }

    public static function suggestLevel($percent) {
        $p = (float)$percent;
        if ($p >= 90) return 'C1';
        if ($p >= 75) return 'B2';
        if ($p >= 60) return 'B1';
        if ($p >= 40) return 'A2';
        return 'A1';
    }

    public function getQuizQuestions($limit = 20) {
        $limit = max(1, (int)$limit);
        try {
            $sql = "SELECT * FROM questions WHERE type = 'quiz' ORDER BY id ASC LIMIT {$limit}";
            return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            return [];
        }
    }
}
