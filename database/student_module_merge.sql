-- =============================================================
-- EnglishHub - Merge module Học viên vào database gốc của nhóm
-- Chạy SAU KHI import english_learning_group_base.sql
-- =============================================================

USE english_learning;

-- 1) Quên mật khẩu
CREATE TABLE IF NOT EXISTS password_resets (
    id INT NOT NULL AUTO_INCREMENT,
    user_id INT NOT NULL,
    token_hash VARCHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_password_reset_token (token_hash),
    KEY idx_password_reset_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2) test_attempts.lesson_id (lịch sử quiz theo bài học)
SET @sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME = 'test_attempts'
       AND COLUMN_NAME = 'lesson_id') = 0,
    'ALTER TABLE test_attempts ADD COLUMN lesson_id INT NULL AFTER course_id',
    'SELECT ''lesson_id already exists'''
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 3) test_attempts.started_at (timer/lịch sử làm bài)
SET @sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME = 'test_attempts'
       AND COLUMN_NAME = 'started_at') = 0,
    'ALTER TABLE test_attempts ADD COLUMN started_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP AFTER status',
    'SELECT ''started_at already exists'''
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- 4) Index hỗ trợ truy vấn lịch sử học viên
SET @sql = IF(
    (SELECT COUNT(*) FROM information_schema.STATISTICS
     WHERE TABLE_SCHEMA = DATABASE()
       AND TABLE_NAME = 'test_attempts'
       AND INDEX_NAME = 'idx_test_attempts_user') = 0,
    'ALTER TABLE test_attempts ADD INDEX idx_test_attempts_user (user_id)',
    'SELECT ''idx_test_attempts_user already exists'''
);
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

-- Không xóa/ghi đè dữ liệu Admin, khóa học, quiz, questions của nhóm.
-- favorites và lesson_progress đã có trong DB gốc nên chỉ tái sử dụng.
