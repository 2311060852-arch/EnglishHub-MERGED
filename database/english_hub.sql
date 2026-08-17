-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Aug 17, 2026 at 08:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `english_hub`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `object_type` varchar(50) DEFAULT NULL,
  `object_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assignments`
--

CREATE TABLE `assignments` (
  `id` int(10) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `instruction` text DEFAULT NULL,
  `skill_id` int(10) UNSIGNED DEFAULT NULL,
  `due_days` smallint(5) UNSIGNED DEFAULT NULL,
  `max_score` decimal(5,2) DEFAULT 10.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assignment_submissions`
--

CREATE TABLE `assignment_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `assignment_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `content` longtext DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `audio_url` varchar(255) DEFAULT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `graded_by` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('submitted','graded','returned') DEFAULT 'submitted',
  `submitted_at` datetime DEFAULT current_timestamp(),
  `graded_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attempt_answers`
--

CREATE TABLE `attempt_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `attempt_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `option_id` int(10) UNSIGNED DEFAULT NULL,
  `answer_text` text DEFAULT NULL,
  `audio_answer` varchar(255) DEFAULT NULL,
  `is_correct` tinyint(1) DEFAULT NULL,
  `score` decimal(5,2) DEFAULT 0.00,
  `teacher_feedback` text DEFAULT NULL,
  `graded_by` int(10) UNSIGNED DEFAULT NULL,
  `answered_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `badges`
--

CREATE TABLE `badges` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(40) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `condition_type` enum('streak','lesson','course','quiz','vocab') NOT NULL,
  `condition_value` int(10) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `code` varchar(40) NOT NULL,
  `final_score` decimal(5,2) DEFAULT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `issued_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `status` enum('open','pending','closed') DEFAULT 'open',
  `last_message_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

CREATE TABLE `coupons` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(40) NOT NULL,
  `discount_type` enum('percent','fixed') DEFAULT 'percent',
  `discount_value` decimal(10,2) NOT NULL,
  `max_discount` decimal(12,2) DEFAULT NULL,
  `min_order` decimal(12,2) DEFAULT 0.00,
  `usage_limit` int(10) UNSIGNED DEFAULT NULL,
  `used_count` int(10) UNSIGNED DEFAULT 0,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
  `start_at` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `level_id` int(10) UNSIGNED NOT NULL,
  `main_skill_id` int(10) UNSIGNED DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `objectives` text DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `promo_video` varchar(255) DEFAULT NULL,
  `duration_hours` decimal(5,1) DEFAULT 0.0,
  `total_lessons` smallint(5) UNSIGNED DEFAULT 0,
  `price` decimal(12,2) DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `is_free` tinyint(1) DEFAULT 0,
  `is_featured` tinyint(1) DEFAULT 0,
  `rating_avg` decimal(3,2) DEFAULT 0.00,
  `student_count` int(10) UNSIGNED DEFAULT 0,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `category_id`, `level_id`, `main_skill_id`, `created_by`, `title`, `slug`, `subtitle`, `description`, `objectives`, `requirements`, `thumbnail`, `promo_video`, `duration_hours`, `total_lessons`, `price`, `sale_price`, `is_free`, `is_featured`, `rating_avg`, `student_count`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, 6, 1, 'Grammar A1 – Present & Past', 'grammar-a1-present-past', 'Present Simple/Continuous, Past & Future', 'Theo giáo trình Buổi 1–4: thì hiện tại, quá khứ, tương lai cơ bản.', 'Nắm Present Simple/Continuous, Past Simple, Future will/going to', NULL, NULL, NULL, 12.0, 5, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(2, NULL, 1, 3, 1, 'Reading A1 – Textbook Readings', 'reading-a1-textbook', 'Reading 01–03', 'Đọc hiểu đoạn ngắn theo giáo trình Buổi 1, 3, 5.', 'Cải thiện đọc hiểu A1', NULL, NULL, NULL, 8.0, 3, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(3, NULL, 1, 1, 1, 'Listening A1 – Textbook', 'listening-a1-textbook', 'Listening 01–02', 'Luyện nghe theo giáo trình Buổi 2 & 4.', 'Nghe hiểu cơ bản A1', NULL, NULL, NULL, 6.0, 2, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(4, NULL, 1, 5, 1, 'Vocabulary A1 – Textbook Units', 'vocabulary-a1-textbook', 'Numbers, classroom, body, clothes, food', 'Từ vựng theo unit giáo trình.', 'Mở rộng vốn từ A1', NULL, NULL, NULL, 10.0, 5, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(5, NULL, 2, 6, 1, 'Grammar A2 – Agreement & Nouns', 'grammar-a2-agreement-nouns', 'S-V agreement, Nouns', 'Buổi 5+ giáo trình: hòa hợp chủ vị, danh từ.', 'Nắm S-V agreement cơ bản', NULL, NULL, NULL, 6.0, 1, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(6, NULL, 1, 5, 1, 'Vocabulary by Topics A1', 'vocabulary-by-topics-a1', 'Family, Food, Shopping, Weather', 'Học từ vựng theo chủ đề A1', 'Nắm từ vựng chủ đề cơ bản', NULL, NULL, NULL, 10.0, 8, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(7, NULL, 1, 4, 1, 'Writing Basics A1', 'writing-basics-a1', 'Email, introduce, photo', 'Viết cơ bản A1', 'Viết đoạn ngắn A1', NULL, NULL, NULL, 6.0, 3, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:21'),
(8, NULL, 1, 3, 1, 'Short Stories A1', 'short-stories-a1', 'Easy English stories', 'Truyện ngắn A1', 'Đọc hiểu qua truyện', NULL, NULL, NULL, 6.0, 3, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:21'),
(9, NULL, 3, 3, 1, 'Short Stories B1', 'short-stories-b1', 'Intermediate stories', 'Truyện ngắn B1', 'Đọc hiểu B1', NULL, NULL, NULL, 6.0, 2, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:21'),
(10, NULL, 1, 6, 1, 'Grammar Fundamentals', 'grammar-fundamentals-a1', 'Present, Past, Comparative', 'Ngữ pháp nền tảng A1', 'Present / Past / Comparative', NULL, NULL, NULL, 8.0, 5, 0.00, NULL, 1, 0, 0.00, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20', '2026-08-11 04:50:21');

-- --------------------------------------------------------

--
-- Table structure for table `course_reviews`
--

CREATE TABLE `course_reviews` (
  `id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `course_reviews`
--
DELIMITER $$
CREATE TRIGGER `trg_review_rating` AFTER INSERT ON `course_reviews` FOR EACH ROW BEGIN
  UPDATE courses c
  SET c.rating_avg = (
    SELECT ROUND(AVG(r.rating), 2) FROM course_reviews r
    WHERE r.course_id = NEW.course_id AND r.is_approved = 1
  )
  WHERE c.id = NEW.course_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `course_sections`
--

CREATE TABLE `course_sections` (
  `id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `summary` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_skills`
--

CREATE TABLE `course_skills` (
  `course_id` int(10) UNSIGNED NOT NULL,
  `skill_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_skills`
--

INSERT INTO `course_skills` (`course_id`, `skill_id`) VALUES
(1, 6),
(2, 3),
(3, 1),
(4, 5),
(5, 6);

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `source` enum('free','purchase','coupon','admin') DEFAULT 'free',
  `progress_pct` decimal(5,2) DEFAULT 0.00,
  `current_lesson_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('active','completed','expired','cancelled') DEFAULT 'active',
  `enrolled_at` datetime DEFAULT current_timestamp(),
  `expired_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `last_access_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Triggers `enrollments`
--
DELIMITER $$
CREATE TRIGGER `trg_enroll_count` AFTER INSERT ON `enrollments` FOR EACH ROW BEGIN
  UPDATE courses SET student_count = student_count + 1
  WHERE id = NEW.course_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `flashcards`
--

CREATE TABLE `flashcards` (
  `id` int(10) UNSIGNED NOT NULL,
  `deck_id` int(10) UNSIGNED NOT NULL,
  `term` varchar(150) NOT NULL,
  `ipa` varchar(120) DEFAULT NULL,
  `word_type` varchar(30) DEFAULT NULL,
  `meaning` varchar(255) NOT NULL,
  `example` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `audio` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flashcard_decks`
--

CREATE TABLE `flashcard_decks` (
  `id` int(10) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED DEFAULT NULL,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
  `level_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flashcard_progress`
--

CREATE TABLE `flashcard_progress` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `flashcard_id` int(10) UNSIGNED NOT NULL,
  `box_level` tinyint(3) UNSIGNED DEFAULT 1,
  `ease_factor` decimal(4,2) DEFAULT 2.50,
  `correct_count` smallint(5) UNSIGNED DEFAULT 0,
  `wrong_count` smallint(5) UNSIGNED DEFAULT 0,
  `is_mastered` tinyint(1) DEFAULT 0,
  `last_review_at` datetime DEFAULT NULL,
  `next_review_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `section_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `summary` varchar(500) DEFAULT NULL,
  `content_type` enum('video','text','flashcard','quiz','mixed') DEFAULT 'mixed',
  `duration_minutes` smallint(5) UNSIGNED DEFAULT 0,
  `sort_order` smallint(5) UNSIGNED DEFAULT 0,
  `is_preview` tinyint(1) DEFAULT 0,
  `is_locked` tinyint(1) DEFAULT 1,
  `unlock_after_id` int(10) UNSIGNED DEFAULT NULL,
  `is_complete_content` tinyint(1) DEFAULT 0,
  `status` enum('draft','published') DEFAULT 'draft',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `course_id`, `section_id`, `title`, `slug`, `summary`, `content_type`, `duration_minutes`, `sort_order`, `is_preview`, `is_locked`, `unlock_after_id`, `is_complete_content`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Buổi 1: Present Simple', 'buoi-1-present-simple', 'Form, khẳng định/phủ định/hỏi, dấu hiệu Present Simple', 'text', 20, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(2, 1, NULL, 'Buổi 1: Present Continuous', 'buoi-1-present-continuous', 'Form và cách dùng Present Continuous', 'text', 20, 2, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(3, 1, NULL, 'Buổi 2: Present and Past tenses', 'buoi-2-present-past', 'Ôn Present + giới thiệu Past', 'text', 20, 3, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(4, 1, NULL, 'Buổi 3: Past tenses', 'buoi-3-past-tenses', 'Past Simple form & practice', 'text', 20, 4, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(5, 1, NULL, 'Buổi 4: Future tenses', 'buoi-4-future-tenses', 'will / be going to', 'text', 20, 5, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(6, 3, NULL, 'Buổi 2: Listening 01', 'buoi-2-listening-01', 'Listening Present/Past', 'mixed', 15, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(7, 3, NULL, 'Buổi 4: Listening 02', 'buoi-4-listening-02', 'Listening Future', 'mixed', 15, 2, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(8, 2, NULL, 'Buổi 1: Reading 01', 'buoi-1-reading-01', 'Reading Present tenses', 'text', 15, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(9, 2, NULL, 'Buổi 3: Reading 02', 'buoi-3-reading-02', 'Reading Past tenses', 'text', 15, 2, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(10, 2, NULL, 'Buổi 5: Reading 03', 'buoi-5-reading-03', 'Reading Buổi 5', 'text', 15, 3, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(11, 5, NULL, 'Buổi 5: Subject-Verb agreement', 'buoi-5-sv-agreement', 'Hòa hợp chủ ngữ – động từ', 'text', 20, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(12, 4, NULL, 'Unit 1: Numbers', 'unit-1-numbers', 'eleven, twelve, twenty-one…', 'text', 10, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(13, 4, NULL, 'Unit 5: Classroom vocabulary', 'unit-5-classroom', 'desk, board, pen…', 'text', 10, 2, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(14, 4, NULL, 'Unit 12: Body parts', 'unit-12-body', 'head, eye, hand…', 'text', 10, 3, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(15, 4, NULL, 'Unit 18: Clothes', 'unit-18-clothes', 'shirt, dress, shoes…', 'text', 10, 4, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(16, 4, NULL, 'Unit 24: Food', 'unit-24-food', 'rice, bread, meat…', 'text', 10, 5, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(17, 6, NULL, 'Topic 1: Family (Gia đình)', 'topic-1-family', 'Family vocabulary', 'text', 15, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(18, 6, NULL, 'Topic 2: Food & Drink', 'topic-2-food', 'Food & drink words', 'text', 15, 2, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(19, 6, NULL, 'Topic 3: Jobs', 'topic-3-jobs', 'Jobs vocabulary', 'text', 15, 3, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(20, 6, NULL, 'Topic 4: Home & Rooms', 'topic-4-home', 'Home vocabulary', 'text', 15, 4, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(21, 6, NULL, 'Topic 5: Daily Routine', 'topic-5-routine', 'Daily routine', 'text', 15, 5, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(22, 6, NULL, 'Topic 6: Travel & Transport', 'topic-6-travel', 'Travel words', 'text', 15, 6, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(23, 6, NULL, 'Topic 7: Shopping', 'topic-7-shopping', 'Shopping words', 'text', 15, 7, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(24, 6, NULL, 'Topic 8: Weather', 'topic-8-weather', 'Weather words', 'text', 15, 8, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:20', '2026-08-11 04:50:20'),
(32, 7, NULL, 'Introduce Yourself', 'writing-introduce', 'Self introduction', 'text', 20, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(33, 7, NULL, 'Write a Short Email', 'writing-email', 'Short email', 'text', 20, 2, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(34, 7, NULL, 'Describe a Photo', 'writing-photo', 'Describe a photo', 'text', 20, 3, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(35, 8, NULL, 'The Cat and the Fish', 'story-cat-fish', 'A1 story', 'text', 15, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(36, 8, NULL, 'A Day at School', 'story-day-school', 'A1 story', 'text', 15, 2, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(37, 8, NULL, 'Short Story: A New Day', 'story-new-day', 'A1 story', 'text', 15, 3, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(38, 9, NULL, 'The Lost Key', 'story-lost-key', 'B1 story', 'text', 20, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(39, 9, NULL, 'A Trip to the Beach', 'story-beach', 'B1 story', 'text', 20, 2, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(41, 10, NULL, 'Present Simple', 'gf-present-simple', 'Present Simple form & use', 'text', 20, 1, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(42, 10, NULL, 'Present Continuous', 'gf-present-continuous', 'Present Continuous', 'text', 20, 2, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(43, 10, NULL, 'Past Simple', 'gf-past-simple', 'Past Simple', 'text', 20, 3, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(44, 10, NULL, 'Comparatives & Superlatives', 'gf-comparatives', 'Comparatives', 'text', 20, 4, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21'),
(45, 10, NULL, 'Articles a/an/the', 'gf-articles', 'Articles', 'text', 20, 5, 1, 0, NULL, 0, 'published', '2026-08-11 04:50:21', '2026-08-11 04:50:21');

--
-- Triggers `lessons`
--
DELIMITER $$
CREATE TRIGGER `trg_lesson_count_ad` AFTER DELETE ON `lessons` FOR EACH ROW BEGIN
  UPDATE courses SET total_lessons = GREATEST(total_lessons - 1, 0)
  WHERE id = OLD.course_id;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_lesson_count_ai` AFTER INSERT ON `lessons` FOR EACH ROW BEGIN
  UPDATE courses SET total_lessons = total_lessons + 1
  WHERE id = NEW.course_id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `lesson_comments`
--

CREATE TABLE `lesson_comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `content` text NOT NULL,
  `is_question` tinyint(1) DEFAULT 0,
  `is_resolved` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lesson_contents`
--

CREATE TABLE `lesson_contents` (
  `id` int(10) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED NOT NULL,
  `content_type` enum('video','text','audio','file','embed') NOT NULL,
  `title` varchar(200) DEFAULT NULL,
  `body` longtext DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `video_provider` enum('youtube','vimeo','local') DEFAULT 'youtube',
  `audio_url` varchar(255) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `duration_seconds` int(10) UNSIGNED DEFAULT 0,
  `sort_order` smallint(5) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lesson_contents`
--

INSERT INTO `lesson_contents` (`id`, `lesson_id`, `content_type`, `title`, `body`, `video_url`, `video_provider`, `audio_url`, `attachment`, `duration_seconds`, `sort_order`) VALUES
(1, 1, 'text', 'Buổi 1: Present Simple', '**Khái niệm**\nDiễn tả sự thật hiển nhiên; thói quen, lịch trình.\n\n**Form – to be**\n(+) S + am/is/are + …\n(-) S + am/is/are + not + …\n(?) Am/Is/Are + S + …?\n\n**Form – động từ thường**\n(+) S + V(s/es) · (-) do/does not + V · (?) Do/Does + S + V?\n\n**Affirmative**\n• She is a strong woman. · He plays the guitar well.\n\n**Negative**\n• They don\'t drink coffee. · He doesn\'t play football.\n\n**Questions**\n• Does he play the guitar? · Where do you live?\n\n**Signal words**\nalways, usually, often, sometimes, never, once a week\n\n**Examples**\n1. They drink coffee in the morning.\n2. We usually go to the gym in the evenings.\n\n**Practice A**\n1. They (play) ________ football every weekend.\n2. The train (arrive) ________ at 6 p.m.\n3. We (not eat) ________ meat.\n\n**Answers**\n1. play  2. arrives  3. don\'t eat', NULL, 'youtube', NULL, NULL, 0, 1),
(2, 2, 'text', 'Buổi 1: Present Continuous', '**Form** am/is/are + V-ing\n\n**Affirmative** He is working on a project. · They are hiking.\n\n**Negative** He isn\'t studying right now.\n\n**Questions** Are you reading at the moment?\n\n**Signal words** now, right now, at the moment, Look!, Listen!\n\n**Examples**\n1. She is watching a movie at the moment.\n2. The children are playing in the park.\n\n**Practice A**\n1. She (watch) ________ a movie at the moment.\n2. He (not study) ________ right now.\n3. I (read) ________ a book at the moment.\n\n**Answers**\n1. is watching  2. isn\'t studying  3. am reading', NULL, 'youtube', NULL, NULL, 0, 1),
(3, 3, 'text', 'Buổi 2: Present and Past tenses', '**Past Simple**\n(+) V2/V-ed · (-) did not + V1 · (?) Did + S + V1?\n\n**Examples**\n1. Yesterday I watched a film.\n2. She didn\'t go to school last Monday.\n\n**Practice A**\n1. I (go) ________ to the market yesterday.\n2. ___ you ___ (see) him yesterday?\n\n**Answers** 1. went  2. Did / see', NULL, 'youtube', NULL, NULL, 0, 1),
(4, 4, 'text', 'Buổi 3: Past tenses', '**Past Simple** Regular V+ed · Irregular go→went, have→had\n\n**Affirmative** I visited my grandparents yesterday.\n**Negative** She didn\'t finish the homework.\n**Questions** Did you see the movie last night?\n\n**Signal words** yesterday, last week, ago\n\n**Practice A**\n1. walk → ______\n2. Yesterday she (buy) ________ a book.\n\n**Answers** 1. walked  2. bought', NULL, 'youtube', NULL, NULL, 0, 1),
(5, 5, 'text', 'Buổi 4: Future tenses', '**will** S + will + V1 · **going to** am/is/are + going to + V1\n\n**Use** will = quyết định tức thì / dự đoán · going to = kế hoạch\n\n**Examples**\n1. I will call you tomorrow.\n2. She is going to study abroad next year.\n\n**Practice A**\n1. I (call) ________ you later. (will)\n2. They (visit) ________ Hanoi next month. (going to)\n\n**Answers** 1. will call  2. are going to visit', NULL, 'youtube', NULL, NULL, 0, 1),
(6, 11, 'text', 'Buổi 5: Subject-Verb agreement', '**S-V agreement**\nHe/She/It + V-s/es · I/You/We/They + V1 · There is / There are\n\n**Examples**\n1. The list of items is on the table.\n2. My friends are at school.\n\n**Practice A**\n1. She (work) ________ in a bank.\n2. There (be) ________ two books on the desk.\n\n**Answers** 1. works  2. are', NULL, 'youtube', NULL, NULL, 0, 1),
(7, 12, 'text', 'Unit 1: Numbers', '**Word list**\n11 eleven · 12 twelve · 21 twenty-one · 22 twenty-two\n101 one hundred and one · 140 one hundred and forty\n\n**Practice A** Viết bằng chữ: 11, 22, 101, 140.\n**Answers** eleven; twenty-two; one hundred and one; one hundred and forty', NULL, 'youtube', NULL, NULL, 0, 1),
(8, 41, 'text', 'Present Simple', '**Form** I/you/we/they + V1 · he/she/it + V-s/es\n**Affirmative** I work every day. · She works in a hospital.\n**Negative** I don\'t like coffee.\n**Questions** Does she work here?\n**Signal words** always, usually, every day\n**Examples** 1. The sun rises in the east. 2. She usually gets up at 6.\n**Practice A** 1. He (work) ___ in an office. 2. ___ she ___ (speak) English?\n**Answers** 1. works  2. Does / speak', NULL, 'youtube', NULL, NULL, 0, 1),
(9, 42, 'text', 'Present Continuous', '**Form** am/is/are + V-ing\n**Affirmative** I am studying now.\n**Negative** He isn\'t working today.\n**Questions** Are you studying now?\n**Signal words** now, at the moment, Look!\n**Practice A** 1. She (read) ___ a book now. 2. ___ you ___ (work) today?\n**Answers** 1. is reading  2. Are / working', NULL, 'youtube', NULL, NULL, 0, 1),
(10, 17, 'text', 'Topic 1: Family (Gia đình)', '**Word list** father–bố · mother–mẹ · brother–anh/em trai · sister–chị/em gái · parents–bố mẹ · uncle–chú · aunt–cô\n**Examples** 1. My father is a teacher. 2. I have one brother.\n**Practice A** 1. ___ is the brother of your father. (uncle)\n**Answers** 1. uncle', NULL, 'youtube', NULL, NULL, 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `lesson_notes`
--

CREATE TABLE `lesson_notes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED NOT NULL,
  `timestamp_sec` int(10) UNSIGNED DEFAULT 0,
  `content` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lesson_progress`
--

CREATE TABLE `lesson_progress` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED NOT NULL,
  `enrollment_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('not_started','in_progress','completed') DEFAULT 'not_started',
  `watched_seconds` int(10) UNSIGNED DEFAULT 0,
  `last_position` int(10) UNSIGNED DEFAULT 0,
  `attempts` smallint(5) UNSIGNED DEFAULT 0,
  `score` decimal(5,2) DEFAULT NULL,
  `started_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(5) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`id`, `code`, `name`, `description`, `sort_order`) VALUES
(1, 'A1', 'Elementary', 'Beginner / CEFR A1', 1),
(2, 'A2', 'Pre-Intermediate', 'CEFR A2', 2),
(3, 'B1', 'Intermediate', 'CEFR B1', 3),
(4, 'B2', 'Upper-Intermediate', 'CEFR B2', 4),
(5, 'C1', 'Advanced', 'CEFR C1', 5),
(6, 'C2', 'Proficiency', 'CEFR C2', 6);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `conversation_id` int(10) UNSIGNED NOT NULL,
  `sender_id` int(10) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `type` varchar(50) NOT NULL,
  `title` varchar(200) NOT NULL,
  `message` varchar(500) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_code` varchar(30) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `coupon_id` int(10) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(12,2) DEFAULT 0.00,
  `discount` decimal(12,2) DEFAULT 0.00,
  `total` decimal(12,2) DEFAULT 0.00,
  `payment_method` enum('momo','vnpay','banking','card','cash') DEFAULT NULL,
  `status` enum('pending','paid','failed','refunded','cancelled') DEFAULT 'pending',
  `note` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `paid_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `quantity` tinyint(3) UNSIGNED DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `gateway` varchar(30) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `currency` char(3) DEFAULT 'VND',
  `status` enum('pending','success','failed','refund') DEFAULT 'pending',
  `raw_response` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(80) NOT NULL,
  `name` varchar(150) NOT NULL,
  `module` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `question_type` enum('single','multiple','true_false','fill_blank','matching','speaking','writing') DEFAULT 'single',
  `content` text NOT NULL,
  `audio_url` varchar(255) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `passage` text DEFAULT NULL,
  `explanation` text DEFAULT NULL,
  `score` decimal(5,2) DEFAULT 1.00,
  `difficulty` enum('easy','medium','hard') DEFAULT 'medium',
  `sort_order` smallint(5) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `question_options`
--

CREATE TABLE `question_options` (
  `id` int(10) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `content` varchar(500) NOT NULL,
  `is_correct` tinyint(1) DEFAULT 0,
  `match_key` varchar(100) DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(10) UNSIGNED NOT NULL,
  `lesson_id` int(10) UNSIGNED DEFAULT NULL,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
  `level_id` int(10) UNSIGNED DEFAULT NULL,
  `skill_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(200) NOT NULL,
  `description` varchar(500) DEFAULT NULL,
  `quiz_type` enum('practice','lesson_test','final_test','placement') DEFAULT 'practice',
  `time_limit_min` smallint(5) UNSIGNED DEFAULT 0,
  `pass_score` decimal(5,2) DEFAULT 70.00,
  `max_attempts` tinyint(3) UNSIGNED DEFAULT 0,
  `shuffle_questions` tinyint(1) DEFAULT 1,
  `show_answer` tinyint(1) DEFAULT 1,
  `total_questions` smallint(5) UNSIGNED DEFAULT 0,
  `status` enum('draft','published') DEFAULT 'draft',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `quiz_attempts`
--

CREATE TABLE `quiz_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `quiz_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `attempt_no` tinyint(3) UNSIGNED DEFAULT 1,
  `total_score` decimal(6,2) DEFAULT 0.00,
  `max_score` decimal(6,2) DEFAULT 0.00,
  `percent` decimal(5,2) DEFAULT 0.00,
  `correct_count` smallint(5) UNSIGNED DEFAULT 0,
  `wrong_count` smallint(5) UNSIGNED DEFAULT 0,
  `is_passed` tinyint(1) DEFAULT 0,
  `duration_seconds` int(10) UNSIGNED DEFAULT 0,
  `status` enum('in_progress','submitted','graded','expired') DEFAULT 'in_progress',
  `started_at` datetime DEFAULT current_timestamp(),
  `submitted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `code`, `name`, `description`, `created_at`) VALUES
(1, 'admin', 'Quản trị viên', NULL, '2026-08-06 14:29:23'),
(2, 'teacher', 'Giáo viên', NULL, '2026-08-06 14:29:23'),
(3, 'student', 'Học viên', NULL, '2026-08-06 14:29:23');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `setting_key` varchar(80) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `group_name` varchar(40) DEFAULT 'general',
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `sort_order` tinyint(3) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `code`, `name`, `icon`, `sort_order`) VALUES
(1, 'listening', 'Nghe', 'headphones', 1),
(2, 'speaking', 'Nói', 'mic', 2),
(3, 'reading', 'Đọc', 'book', 3),
(4, 'writing', 'Viết', 'pen', 4),
(5, 'vocabulary', 'Từ vựng', 'cards', 5),
(6, 'grammar', 'Ngữ pháp', 'check', 6),
(7, 'pronunciation', 'Phát âm', 'wave', 7);

-- --------------------------------------------------------

--
-- Table structure for table `study_logs`
--

CREATE TABLE `study_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `study_date` date NOT NULL,
  `minutes` smallint(5) UNSIGNED DEFAULT 0,
  `lessons_done` smallint(5) UNSIGNED DEFAULT 0,
  `words_learned` smallint(5) UNSIGNED DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL DEFAULT 2,
  `level_id` int(10) UNSIGNED DEFAULT NULL,
  `full_name` varchar(150) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'default.png',
  `status` enum('pending','active','locked') DEFAULT 'pending',
  `is_verified` tinyint(1) DEFAULT 0,
  `verify_token` varchar(100) DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expires_at` datetime DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `level_id`, `full_name`, `username`, `email`, `password_hash`, `phone`, `avatar`, `status`, `is_verified`, `verify_token`, `reset_token`, `reset_expires_at`, `remember_token`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Quản trị viên', 'admin', 'admin@englishhub.com', '$2y$10$L1EU7OhxE7rDmMXeZaGFy.HeFwqf.NerVKVQoWuV2bZB.Bb7g6uBa', NULL, 'default.png', 'active', 1, NULL, NULL, NULL, NULL, NULL, '2026-08-06 15:03:12', '2026-08-06 15:03:12'),
(2, 2, NULL, 'Nguyễn Giáo Viên', 'teacher1', 'teacher@englishhub.com', '$2y$10$L1EU7OhxE7rDmMXeZaGFy.HeFwqf.NerVKVQoWuV2bZB.Bb7g6uBa', NULL, 'default.png', 'active', 1, NULL, NULL, NULL, NULL, NULL, '2026-08-06 15:03:12', '2026-08-06 15:03:12'),
(3, 3, NULL, 'Trần Học Viên', 'student1', 'student@englishhub.com', '$2y$10$L1EU7OhxE7rDmMXeZaGFy.HeFwqf.NerVKVQoWuV2bZB.Bb7g6uBa', NULL, 'default.png', 'active', 1, NULL, NULL, NULL, NULL, NULL, '2026-08-06 15:03:12', '2026-08-06 15:03:12');

-- --------------------------------------------------------

--
-- Table structure for table `user_badges`
--

CREATE TABLE `user_badges` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `badge_id` int(10) UNSIGNED NOT NULL,
  `earned_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_profiles`
--

CREATE TABLE `user_profiles` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `school` varchar(150) DEFAULT NULL,
  `target_score` varchar(50) DEFAULT NULL,
  `learning_goal` varchar(255) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_streaks`
--

CREATE TABLE `user_streaks` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `current_streak` smallint(5) UNSIGNED DEFAULT 0,
  `longest_streak` smallint(5) UNSIGNED DEFAULT 0,
  `total_days` smallint(5) UNSIGNED DEFAULT 0,
  `total_minutes` int(10) UNSIGNED DEFAULT 0,
  `last_study_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log` (`user_id`,`created_at`);

--
-- Indexes for table `assignments`
--
ALTER TABLE `assignments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_asg_lesson` (`lesson_id`),
  ADD KEY `fk_asg_skill` (`skill_id`);

--
-- Indexes for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_submission` (`assignment_id`,`user_id`),
  ADD KEY `fk_sub_user` (`user_id`),
  ADD KEY `fk_sub_teacher` (`graded_by`);

--
-- Indexes for table `attempt_answers`
--
ALTER TABLE `attempt_answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ans_attempt` (`attempt_id`),
  ADD KEY `fk_ans_question` (`question_id`),
  ADD KEY `fk_ans_option` (`option_id`),
  ADD KEY `fk_ans_teacher` (`graded_by`);

--
-- Indexes for table `badges`
--
ALTER TABLE `badges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_cat_parent` (`parent_id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD UNIQUE KEY `uq_cert` (`user_id`,`course_id`),
  ADD KEY `fk_cert_course` (`course_id`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_conv_student` (`student_id`),
  ADD KEY `fk_conv_admin` (`admin_id`);

--
-- Indexes for table `coupons`
--
ALTER TABLE `coupons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `fk_coupon_course` (`course_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_course_filter` (`level_id`,`main_skill_id`,`status`),
  ADD KEY `fk_course_cat` (`category_id`),
  ADD KEY `fk_course_skill` (`main_skill_id`),
  ADD KEY `fk_course_user` (`created_by`);
ALTER TABLE `courses` ADD FULLTEXT KEY `ft_course` (`title`,`subtitle`,`description`);

--
-- Indexes for table `course_reviews`
--
ALTER TABLE `course_reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_review` (`course_id`,`user_id`),
  ADD KEY `fk_review_user` (`user_id`);

--
-- Indexes for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_section_course` (`course_id`);

--
-- Indexes for table `course_skills`
--
ALTER TABLE `course_skills`
  ADD PRIMARY KEY (`course_id`,`skill_id`),
  ADD KEY `fk_cs_skill` (`skill_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_enroll` (`user_id`,`course_id`),
  ADD KEY `idx_enroll_status` (`status`,`course_id`),
  ADD KEY `fk_enroll_course` (`course_id`),
  ADD KEY `fk_enroll_lesson` (`current_lesson_id`);

--
-- Indexes for table `flashcards`
--
ALTER TABLE `flashcards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_card_deck` (`deck_id`);

--
-- Indexes for table `flashcard_decks`
--
ALTER TABLE `flashcard_decks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_deck_lesson` (`lesson_id`),
  ADD KEY `fk_deck_course` (`course_id`),
  ADD KEY `fk_deck_level` (`level_id`),
  ADD KEY `fk_deck_user` (`created_by`);

--
-- Indexes for table `flashcard_progress`
--
ALTER TABLE `flashcard_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_fc_progress` (`user_id`,`flashcard_id`),
  ADD KEY `idx_fc_due` (`user_id`,`next_review_at`),
  ADD KEY `fk_fcp_card` (`flashcard_id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_lesson_slug` (`course_id`,`slug`),
  ADD KEY `idx_lesson_order` (`course_id`,`sort_order`),
  ADD KEY `fk_lesson_section` (`section_id`),
  ADD KEY `fk_lesson_unlock` (`unlock_after_id`);

--
-- Indexes for table `lesson_comments`
--
ALTER TABLE `lesson_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cmt_lesson` (`lesson_id`,`created_at`),
  ADD KEY `fk_cmt_user` (`user_id`),
  ADD KEY `fk_cmt_parent` (`parent_id`);

--
-- Indexes for table `lesson_contents`
--
ALTER TABLE `lesson_contents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_content_lesson` (`lesson_id`);

--
-- Indexes for table `lesson_notes`
--
ALTER TABLE `lesson_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_note_user` (`user_id`,`lesson_id`),
  ADD KEY `fk_note_lesson` (`lesson_id`);

--
-- Indexes for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_progress` (`user_id`,`lesson_id`),
  ADD KEY `idx_progress_status` (`user_id`,`status`),
  ADD KEY `fk_prog_lesson` (`lesson_id`),
  ADD KEY `fk_prog_enroll` (`enrollment_id`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_msg_conv` (`conversation_id`,`created_at`),
  ADD KEY `fk_msg_sender` (`sender_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notify` (`user_id`,`is_read`,`created_at`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `idx_order_user` (`user_id`,`status`),
  ADD KEY `fk_order_coupon` (`coupon_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_item_order` (`order_id`),
  ADD KEY `fk_item_course` (`course_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pay_order` (`order_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_q_quiz` (`quiz_id`);

--
-- Indexes for table `question_options`
--
ALTER TABLE `question_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_opt_question` (`question_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_quiz_lesson` (`lesson_id`),
  ADD KEY `fk_quiz_course` (`course_id`),
  ADD KEY `fk_quiz_level` (`level_id`),
  ADD KEY `fk_quiz_skill` (`skill_id`);

--
-- Indexes for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attempt` (`user_id`,`quiz_id`,`attempt_no`),
  ADD KEY `fk_att_quiz` (`quiz_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `fk_rp_perm` (`permission_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `study_logs`
--
ALTER TABLE `study_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_log` (`user_id`,`study_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role_id`),
  ADD KEY `idx_users_level` (`level_id`);

--
-- Indexes for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD PRIMARY KEY (`user_id`,`badge_id`),
  ADD KEY `fk_ub_badge` (`badge_id`);

--
-- Indexes for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `user_streaks`
--
ALTER TABLE `user_streaks`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`user_id`,`course_id`),
  ADD KEY `fk_wish_course` (`course_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assignments`
--
ALTER TABLE `assignments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attempt_answers`
--
ALTER TABLE `attempt_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `badges`
--
ALTER TABLE `badges`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `coupons`
--
ALTER TABLE `coupons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `course_reviews`
--
ALTER TABLE `course_reviews`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_sections`
--
ALTER TABLE `course_sections`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flashcards`
--
ALTER TABLE `flashcards`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flashcard_decks`
--
ALTER TABLE `flashcard_decks`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flashcard_progress`
--
ALTER TABLE `flashcard_progress`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `lesson_comments`
--
ALTER TABLE `lesson_comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lesson_contents`
--
ALTER TABLE `lesson_contents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `lesson_notes`
--
ALTER TABLE `lesson_notes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `question_options`
--
ALTER TABLE `question_options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `study_logs`
--
ALTER TABLE `study_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `fk_log_actor` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `assignments`
--
ALTER TABLE `assignments`
  ADD CONSTRAINT `fk_asg_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asg_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `assignment_submissions`
--
ALTER TABLE `assignment_submissions`
  ADD CONSTRAINT `fk_sub_asg` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sub_teacher` FOREIGN KEY (`graded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sub_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `attempt_answers`
--
ALTER TABLE `attempt_answers`
  ADD CONSTRAINT `fk_ans_attempt` FOREIGN KEY (`attempt_id`) REFERENCES `quiz_attempts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ans_option` FOREIGN KEY (`option_id`) REFERENCES `question_options` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ans_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ans_teacher` FOREIGN KEY (`graded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_cat_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `certificates`
--
ALTER TABLE `certificates`
  ADD CONSTRAINT `fk_cert_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cert_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `fk_conv_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conv_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `coupons`
--
ALTER TABLE `coupons`
  ADD CONSTRAINT `fk_coupon_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_course_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_course_level` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_course_skill` FOREIGN KEY (`main_skill_id`) REFERENCES `skills` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_course_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `course_reviews`
--
ALTER TABLE `course_reviews`
  ADD CONSTRAINT `fk_review_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `course_sections`
--
ALTER TABLE `course_sections`
  ADD CONSTRAINT `fk_section_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `course_skills`
--
ALTER TABLE `course_skills`
  ADD CONSTRAINT `fk_cs_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cs_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `fk_enroll_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_enroll_lesson` FOREIGN KEY (`current_lesson_id`) REFERENCES `lessons` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_enroll_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `flashcards`
--
ALTER TABLE `flashcards`
  ADD CONSTRAINT `fk_card_deck` FOREIGN KEY (`deck_id`) REFERENCES `flashcard_decks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `flashcard_decks`
--
ALTER TABLE `flashcard_decks`
  ADD CONSTRAINT `fk_deck_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_deck_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_deck_level` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_deck_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `flashcard_progress`
--
ALTER TABLE `flashcard_progress`
  ADD CONSTRAINT `fk_fcp_card` FOREIGN KEY (`flashcard_id`) REFERENCES `flashcards` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_fcp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lessons`
--
ALTER TABLE `lessons`
  ADD CONSTRAINT `fk_lesson_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lesson_section` FOREIGN KEY (`section_id`) REFERENCES `course_sections` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lesson_unlock` FOREIGN KEY (`unlock_after_id`) REFERENCES `lessons` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `lesson_comments`
--
ALTER TABLE `lesson_comments`
  ADD CONSTRAINT `fk_cmt_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cmt_parent` FOREIGN KEY (`parent_id`) REFERENCES `lesson_comments` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cmt_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lesson_contents`
--
ALTER TABLE `lesson_contents`
  ADD CONSTRAINT `fk_content_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lesson_notes`
--
ALTER TABLE `lesson_notes`
  ADD CONSTRAINT `fk_note_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_note_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD CONSTRAINT `fk_prog_enroll` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prog_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_prog_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_msg_conv` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_msg_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notify_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_coupon` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_item_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_pay_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `fk_q_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `question_options`
--
ALTER TABLE `question_options`
  ADD CONSTRAINT `fk_opt_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `fk_quiz_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_quiz_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_quiz_level` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_quiz_skill` FOREIGN KEY (`skill_id`) REFERENCES `skills` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `quiz_attempts`
--
ALTER TABLE `quiz_attempts`
  ADD CONSTRAINT `fk_att_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_att_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `fk_rp_perm` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rp_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `study_logs`
--
ALTER TABLE `study_logs`
  ADD CONSTRAINT `fk_log_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_users_level` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `user_badges`
--
ALTER TABLE `user_badges`
  ADD CONSTRAINT `fk_ub_badge` FOREIGN KEY (`badge_id`) REFERENCES `badges` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ub_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `fk_profile_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_streaks`
--
ALTER TABLE `user_streaks`
  ADD CONSTRAINT `fk_streak_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `fk_wish_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_wish_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
