CREATE DATABASE IF NOT EXISTS english_learning CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE english_learning;

-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Aug 17, 2026 at 08:01 AM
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
-- Database: `english_learning`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `objective` text DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `skill` enum('listening','speaking','reading','writing','grammar','vocabulary') DEFAULT 'vocabulary',
  `level` enum('A1','A2','B1','B2','C1','C2') DEFAULT 'A1',
  `image` varchar(255) DEFAULT 'course_default.jpg',
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `objective`, `duration`, `skill`, `level`, `image`, `is_active`, `created_by`, `created_at`) VALUES
(1, 'Basic Vocabulary A1', 'Essential English words for beginners', 'Master 100 common words', '2 weeks', 'vocabulary', 'A1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(2, 'Grammar Fundamentals', 'Basic English grammar rules', 'Present simple, continuous, past, future', '4 weeks', 'grammar', 'A1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(3, 'Reading Comprehension A2', 'Practice reading short texts', 'Improve reading speed', '2 weeks', 'reading', 'A2', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(4, 'Grammar A1 – Present & Past', 'Present/Past/Future theo giáo trình', 'Nắm thì hiện tại và quá khứ', '4 weeks', 'grammar', 'A1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(5, 'Reading A1 – Textbook Readings', 'Reading 01–03 từ giáo trình', 'Đọc hiểu đoạn ngắn A1', '4 weeks', 'reading', 'A1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(6, 'Listening A1 – Textbook', 'Listening 01–02 từ giáo trình', 'Nghe hiểu cơ bản', '3 weeks', 'listening', 'A1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(7, 'Vocabulary A1 – Textbook Units', 'Numbers, classroom, body, clothes, food', 'Từ vựng unit giáo trình', '6 weeks', 'vocabulary', 'A1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(8, 'Grammar A2 – Agreement & Nouns', 'S-V agreement, Nouns', 'Hòa hợp chủ vị', '3 weeks', 'grammar', 'A2', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(9, 'Vocabulary by Topics A1', 'Học từ vựng theo chủ đề', 'Family, Food, Shopping, Weather…', '8 weeks', 'vocabulary', 'A1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(10, 'Writing Basics A1', 'Email, introduce yourself, describe photo', 'Viết cơ bản A1', '3 weeks', 'writing', 'A1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(11, 'Short Stories A1', 'Truyện ngắn Easy English A1', 'Đọc hiểu qua truyện', '4 weeks', 'reading', 'A1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48'),
(12, 'Short Stories B1', 'Truyện ngắn B1', 'Đọc hiểu B1', '4 weeks', 'reading', 'B1', 'course_default.jpg', 1, 1, '2026-08-11 04:50:48');

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrolled_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(30) DEFAULT 'active',
  `progress` decimal(5,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`id`, `user_id`, `course_id`, `enrolled_at`, `status`, `progress`) VALUES
(1, 2, 1, '2026-08-11 04:50:48', 'active', 10.00),
(2, 2, 2, '2026-08-11 04:50:48', 'active', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `flashcards`
--

CREATE TABLE `flashcards` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `front_text` varchar(255) NOT NULL,
  `phonetic` varchar(100) DEFAULT NULL,
  `back_text` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `order_num` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `flashcards`
--

INSERT INTO `flashcards` (`id`, `lesson_id`, `front_text`, `phonetic`, `back_text`, `image`, `order_num`) VALUES
(1, 26, 'father', '/ˈfɑːðə(r)/', 'bố', NULL, 1),
(2, 26, 'mother', '/ˈmʌðə(r)/', 'mẹ', NULL, 2),
(3, 26, 'brother', '/ˈbrʌðə(r)/', 'anh / em trai', NULL, 3),
(4, 26, 'sister', '/ˈsɪstə(r)/', 'chị / em gái', NULL, 4),
(5, 26, 'parents', '/ˈpeərənts/', 'bố mẹ', NULL, 5),
(6, 26, 'grandparents', '/ˈɡrænpeərənts/', 'ông bà', NULL, 6),
(7, 26, 'uncle', '/ˈʌŋkl/', 'chú / bác / cậu', NULL, 7),
(8, 26, 'aunt', '/ɑːnt/', 'cô / dì / bác', NULL, 8),
(9, 26, 'cousin', '/ˈkʌzn/', 'anh chị em họ', NULL, 9),
(10, 26, 'husband / wife', '/ˈhʌzbənd/ /waɪf/', 'chồng / vợ', NULL, 10),
(16, 27, 'rice', '/raɪs/', 'cơm / gạo', NULL, 1),
(17, 27, 'bread', '/bred/', 'bánh mì', NULL, 2),
(18, 27, 'meat', '/miːt/', 'thịt', NULL, 3),
(19, 27, 'fish', '/fɪʃ/', 'cá', NULL, 4),
(20, 27, 'water', '/ˈwɔːtə(r)/', 'nước', NULL, 5),
(21, 27, 'tea', '/tiː/', 'trà', NULL, 6),
(22, 27, 'coffee', '/ˈkɒfi/', 'cà phê', NULL, 7),
(23, 27, 'milk', '/mɪlk/', 'sữa', NULL, 8),
(31, 1, 'Hello', '/həˈləʊ/', 'Xin chào', NULL, 1),
(32, 1, 'Good morning', '/ɡʊd ˈmɔːnɪŋ/', 'Chào buổi sáng', NULL, 2),
(33, 1, 'How are you?', '/haʊ ɑː juː/', 'Bạn khỏe không?', NULL, 3),
(34, 1, 'Goodbye', '/ɡʊdˈbaɪ/', 'Tạm biệt', NULL, 4);

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `order_num` int(11) DEFAULT 1,
  `is_locked` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lessons`
--

INSERT INTO `lessons` (`id`, `course_id`, `title`, `content`, `image`, `order_num`, `is_locked`, `created_at`) VALUES
(1, 1, 'Common Greetings', '**Word list**\nHello – Xin chào · Good morning – Chào buổi sáng · How are you? – Bạn khỏe không?\nNice to meet you – Rất vui được gặp bạn · Goodbye – Tạm biệt\n\n**Examples**\n1. Hello! How are you?\n2. Nice to meet you.\n\n**Practice A**\n1. ___ means Xin chào. (Hello)\n2. ___ means Tạm biệt. (Goodbye)\n\n**Answers**\nA: 1. Hello  2. Goodbye', NULL, 1, 0, '2026-08-11 04:50:48'),
(2, 1, 'Numbers and Colors', '**Word list**\nOne – Một · Two – Hai · Three – Ba · Red – Đỏ · Blue – Xanh dương · Green – Xanh lá\n\n**Practice A**\n1. What is the English for Một? (One)\n2. Which color is Red? (Đỏ)\n\n**Answers**\nA: 1. One  2. Đỏ', NULL, 2, 0, '2026-08-11 04:50:48'),
(3, 1, 'Family Members', '**Word list**\nFather – Bố · Mother – Mẹ · Brother – Anh/Em trai · Sister – Chị/Em gái\n\n**Practice A**\n1. Who is Father? (Bố)\n2. Who is Mother? (Mẹ)\n\n**Answers**\nA: 1. Bố  2. Mẹ', NULL, 3, 0, '2026-08-11 04:50:48'),
(4, 2, 'Present Simple', '**Form**\nI/you/we/they + V1 · he/she/it + V-s/es\n\n**Affirmative (Câu khẳng định)**\n• I work every day.\n• She works in a hospital.\n\n**Negative (Câu phủ định)**\nS + do/does not + V1 · I don\'t like coffee. · He doesn\'t speak French.\n\n**Questions (Câu hỏi)**\nDo/Does + S + V1? · Does she work here?\n\n**Signal words (Dấu hiệu)**\nalways, usually, often, sometimes, never, every day, on Mondays\n\n**Use (Cách dùng)**\nThói quen, sự thật hiển nhiên, lịch trình cố định.\n\n**Examples**\n1. The sun rises in the east.\n2. She usually gets up at 6.\n\n**Practice A**\n1. He (work) ________ in an office.\n2. They (not / like) ________ spicy food.\n3. ___ she ___ (speak) English?\n\n**Answers**\nA: 1. works  2. don\'t like  3. Does / speak', NULL, 1, 0, '2026-08-11 04:50:48'),
(5, 2, 'Present Continuous', '**Form**\nam/is/are + V-ing\n\n**Affirmative (Câu khẳng định)**\n• I am studying English now.\n• She is cooking dinner.\n\n**Negative (Câu phủ định)**\n• I am not sleeping.\n• He isn\'t working today.\n\n**Questions (Câu hỏi)**\n• Are you studying now?\n• What are they doing?\n\n**Signal words (Dấu hiệu)**\nnow, at the moment, right now, Look!, Listen!\n\n**Use (Cách dùng)**\nHành động đang xảy ra lúc nói; tình huống tạm thời.\n\n**Examples**\n1. Look! The baby is crying.\n2. They aren\'t listening to the teacher.\n\n**Practice A**\n1. She (read) ________ a book now.\n2. We (not / play) ________ football at the moment.\n3. ___ you ___ (work) today?\n\n**Answers**\nA: 1. is reading  2. are not playing  3. Are / working', NULL, 2, 0, '2026-08-11 04:50:48'),
(6, 2, 'Past Simple', '**Form**\nRegular: V + ed · Irregular: go→went, have→had, see→saw\n\n**Affirmative (Câu khẳng định)**\nS + V2/V-ed · I played football yesterday. · She went to school.\n\n**Negative (Câu phủ định)**\nS + did not + V1 · I didn\'t play football. · She didn\'t go to the market.\n\n**Questions (Câu hỏi)**\nDid + S + V1? · Did you play football yesterday?\n\n**Signal words (Dấu hiệu)**\nyesterday, last night/week/year, ago, in 2020\n\n**Use (Cách dùng)**\nHành động đã kết thúc trong quá khứ.\n\n**Examples**\n1. I visited my grandparents last Sunday.\n2. Did you see the movie yesterday?\n\n**Practice A**\n1. walk → ______\n2. Yesterday I (go) ________ to the market.\n3. ___ you ___ (see) the movie last night?\n\n**Answers**\nA: 1. walked  2. went  3. Did / see', NULL, 3, 0, '2026-08-11 04:50:48'),
(7, 2, 'Comparatives & Superlatives', '**Form**\nshort adj: tall → taller / the tallest\nlong adj: more beautiful / the most beautiful\nirregular: good → better / best\n\n**Affirmative**\n• This book is cheaper than that one.\n• She is the tallest student in the class.\n\n**Use (Cách dùng)**\nSo sánh 2 người/vật; chọn nhất trong nhóm.\n\n**Examples**\n1. My car is faster than yours.\n2. This is the best film I have ever seen.\n\n**Practice A**\n1. My car is ___ (fast) than yours.\n2. He is ___ (good) student in the class.\n\n**Answers**\nA: 1. faster  2. the best', NULL, 4, 0, '2026-08-11 04:50:48'),
(8, 2, 'Articles a/an/the', '**Form**\na + consonant sound · an + vowel sound · the = xác định\n\n**Examples**\n1. I have a book.\n2. She is an engineer.\n3. The sun is bright.\n\n**Practice A**\n1. ___ apple a day…\n2. Open ___ door, please.\n\n**Answers**\nA: 1. An  2. the', NULL, 5, 0, '2026-08-11 04:50:48'),
(9, 4, 'Buổi 1: Present Simple', '**Khái niệm**\nSự thật hiển nhiên; thói quen, lịch trình.\n\n**Form – to be**\n(+) S + am/is/are · (-) am/is/are + not · (?) Am/Is/Are + S?\n\n**Form – động từ thường**\n(+) S + V(s/es) · (-) do/does not + V · (?) Do/Does + S + V?\n\n**Affirmative**\n• She is a strong woman. · He plays the guitar well.\n\n**Negative**\n• They don\'t drink coffee. · He doesn\'t play football.\n\n**Questions**\n• Does he play the guitar? · Where do you live?\n\n**Signal words**\nalways, usually, often, sometimes, never, daily, once a week\n\n**Examples**\n1. They drink coffee in the morning.\n2. We usually go to the gym in the evenings.\n\n**Practice A**\n1. They (play) ________ football every weekend.\n2. The train (arrive) ________ at 6 p.m.\n3. We (not eat) ________ meat.\n\n**Answers**\nA: 1. play  2. arrives  3. don\'t eat', NULL, 1, 0, '2026-08-11 04:50:48'),
(10, 4, 'Buổi 1: Present Continuous', '**Form** am/is/are + V-ing\n\n**Affirmative** He is working on a project. · They are hiking.\n\n**Negative** He isn\'t studying right now.\n\n**Questions** Are you reading at the moment?\n\n**Signal words** now, right now, at the moment, Look!, Listen!\n\n**Examples**\n1. She is watching a movie at the moment.\n2. The children are playing in the park.\n\n**Practice A**\n1. She (watch) ________ a movie at the moment.\n2. I (read) ________ a book at the moment.\n\n**Answers**\nA: 1. is watching  2. am reading', NULL, 2, 0, '2026-08-11 04:50:48'),
(11, 4, 'Buổi 2: Present and Past tenses', '**Past Simple**\n(+) V2/V-ed · (-) did not + V1 · (?) Did + S + V1?\n\n**Examples**\n1. Yesterday I watched a film.\n2. She didn\'t go to school last Monday.\n\n**Practice A**\n1. I (go) ________ to the market yesterday.\n2. ___ you ___ (see) him yesterday?\n\n**Answers**\nA: 1. went  2. Did / see', NULL, 3, 0, '2026-08-11 04:50:48'),
(12, 4, 'Buổi 3: Past tenses', '**Form** Regular V+ed · Irregular go→went, have→had, see→saw\n\n**Affirmative** I visited my grandparents yesterday.\n**Negative** She didn\'t finish the homework.\n**Questions** Did you see the movie last night?\n\n**Signal words** yesterday, last week, ago, in 2019\n\n**Practice A**\n1. walk → ______\n2. Yesterday she (buy) ________ a book.\n\n**Answers**\nA: 1. walked  2. bought', NULL, 4, 0, '2026-08-11 04:50:48'),
(13, 4, 'Buổi 4: Future tenses', '**will** S + will + V1\n**be going to** am/is/are + going to + V1\n\n**Use** will = quyết định tức thì/dự đoán · going to = kế hoạch\n\n**Examples**\n1. I will call you tomorrow.\n2. She is going to study abroad next year.\n\n**Practice A**\n1. I (call) ________ you later. (will)\n2. They (visit) ________ Hanoi next month. (going to)\n\n**Answers**\nA: 1. will call  2. are going to visit', NULL, 5, 0, '2026-08-11 04:50:48'),
(14, 8, 'Buổi 5: Subject-Verb agreement', '**Form**\nHe/She/It + V-s/es · I/You/We/They + V1\nThere is + singular · There are + plural\n\n**Examples**\n1. The list of items is on the table.\n2. My friends are at school.\n\n**Practice A**\n1. She (work) ________ in a bank.\n2. There (be) ________ two books on the desk.\n\n**Answers**\nA: 1. works  2. are', NULL, 1, 0, '2026-08-11 04:50:48'),
(15, 5, 'Buổi 1: Reading 01', '**Reading 01** Present tenses.\n**Practice A** Find 2 signal words of Present Simple.\n**Answers** Theo textbook.', NULL, 1, 0, '2026-08-11 04:50:48'),
(16, 5, 'Buổi 3: Reading 02', '**Reading 02** Past tenses.\n**Practice A** True/False theo đoạn textbook.\n**Answers** Theo textbook.', NULL, 2, 0, '2026-08-11 04:50:48'),
(17, 5, 'Buổi 5: Reading 03', '**Reading 03** Routine / agreement.\n**Practice A** Answer comprehension questions.\n**Answers** Theo textbook.', NULL, 3, 0, '2026-08-11 04:50:48'),
(18, 3, 'Short Story Reading', '**Story**\nAnna lives in a small town. Every morning she walks to school. She likes English and Music.\n\n**Comprehension**\n1. Where does Anna live?\n2. What subjects does she like?\n\n**Answers**\n1. a small town  2. English and Music', NULL, 1, 0, '2026-08-11 04:50:48'),
(19, 6, 'Buổi 2: Listening 01', '**Listening 01** Present/Past.\n**Practice A** Nghe và chọn đáp án.\n**Note** Dùng audio/script textbook.', NULL, 1, 0, '2026-08-11 04:50:48'),
(20, 6, 'Buổi 4: Listening 02', '**Listening 02** Future tenses.\n**Practice A** Chọn will / going to.\n**Note** Audio/script textbook.', NULL, 2, 0, '2026-08-11 04:50:48'),
(21, 7, 'Unit 1: Numbers', '**Word list**\n11 eleven · 12 twelve · 21 twenty-one · 22 twenty-two\r\n101 one hundred and one · 140 one hundred and forty', NULL, 1, 0, '2026-08-11 04:50:48'),
(22, 7, 'Unit 5: Classroom vocabulary', '**Word list** desk, board, pen, notebook, teacher, student…\n**Practice A** Điền từ mô tả lớp học.\n**Answers** Theo textbook.', NULL, 2, 0, '2026-08-11 04:50:48'),
(23, 7, 'Unit 12: Body parts', '**Word list** head, eye, ear, nose, mouth, hand, arm, leg, foot…\n**Practice A** Nối từ / điền chỗ trống.\n**Answers** Theo textbook.', NULL, 3, 0, '2026-08-11 04:50:48'),
(24, 7, 'Unit 18: Clothes', '**Word list** shirt, trousers, dress, shoes, jacket, hat, skirt…\n**Practice A** Mô tả trang phục (5 câu Present Simple).\n**Answers** (open)', NULL, 4, 0, '2026-08-11 04:50:48'),
(25, 7, 'Unit 24: Food', '**Word list** rice, bread, meat, fish, soup, salad…\n**Practice A** I like / I don\'t like + food.\n**Answers** (open)', NULL, 5, 0, '2026-08-11 04:50:48'),
(26, 9, 'Topic 1: Family (Gia đình)', '**Word list**\nfather – bố · mother – mẹ · brother – anh/em trai · sister – chị/em gái\nparents – bố mẹ · grandparents – ông bà · uncle – chú/bác · aunt – cô/dì\ncousin – anh chị em họ · husband / wife – chồng / vợ\n\n**Example sentences**\n1. My father is a teacher.\n2. I have one brother and one sister.\n\n**Practice A**\n1. ___ is the brother of your father. (uncle)\n2. Your mother\'s mother is your ___. (grandmother)\n\n**Answers**\nA: 1. uncle  2. grandmother', 'family.png', 1, 0, '2026-08-11 04:50:48'),
(27, 9, 'Topic 2: Food & Drink', '**Word list**\nrice – cơm · bread – bánh mì · meat – thịt · fish – cá · soup – súp\nwater – nước · tea – trà · coffee – cà phê · milk – sữa · juice – nước ép\n\n**Example sentences**\n1. I like rice and fish.\n2. She drinks coffee every morning.\n\n**Practice A**\n1. I ___ (like) spicy food.\n2. We ___ (not / eat) meat.\n\n**Answers**\nA: 1. like  2. don\'t eat', 'food.jpg', 2, 0, '2026-08-11 04:50:48'),
(28, 9, 'Topic 3: Jobs (Nghề nghiệp)', '**Word list**\nteacher – giáo viên · doctor – bác sĩ · nurse – y tá · student – học sinh\nengineer – kỹ sư · driver – tài xế · chef – đầu bếp · farmer – nông dân\n\n**Practice A**\n1. A ___ works in a hospital. (doctor/nurse)\n2. A ___ drives a car or bus. (driver)\n\n**Answers**\nA: 1. doctor/nurse  2. driver', 'job.jpg', 3, 0, '2026-08-11 04:50:48'),
(29, 9, 'Topic 4: Home & Rooms', '**Word list**\nhouse – nhà · room – phòng · kitchen – bếp · bedroom – phòng ngủ\nbathroom – phòng tắm · living room – phòng khách · garden – vườn\n\n**Practice A**\n1. We cook in the ___. (kitchen)\n2. I sleep in the ___. (bedroom)\n\n**Answers**\nA: 1. kitchen  2. bedroom', 'home.jpg', 4, 0, '2026-08-11 04:50:48'),
(30, 9, 'Topic 5: Daily Routine', '**Word list**\nwake up – thức dậy · get up – dậy · have breakfast – ăn sáng\ngo to school – đi học · do homework – làm bài tập · go to bed – đi ngủ\n\n**Practice A**\nWrite 5 sentences about your daily routine (Present Simple).\n\n**Answers**\n(open)', 'daily.jpeg', 5, 0, '2026-08-11 04:50:48'),
(31, 9, 'Topic 6: Travel & Transport', '**Word list**\nbus – xe buýt · train – tàu · plane – máy bay · bike – xe đạp\nticket – vé · station – nhà ga · airport – sân bay\n\n**Practice A**\n1. I go to school by ___. (bus/bike)\n2. We buy a ___ at the station. (ticket)\n\n**Answers**\nA: 1. bus/bike  2. ticket', 'travel.jpg', 6, 0, '2026-08-11 04:50:48'),
(32, 9, 'Topic 7: Shopping (Mua sắm)', '**Word list**\nshop – cửa hàng · supermarket – siêu thị · price – giá\ncheap – rẻ · expensive – đắt · buy – mua · sell – bán · money – tiền\n\n**Practice A**\n1. This shirt is too ___. (expensive)\n2. I want to ___ a new bag. (buy)\n\n**Answers**\nA: 1. expensive  2. buy', 'shopping.png', 7, 0, '2026-08-11 04:50:48'),
(33, 9, 'Topic 8: Weather (Thời tiết)', '**Word list**\nsunny – nắng · rainy – mưa · cloudy – mây · windy – gió\ncold – lạnh · hot – nóng · snow – tuyết · storm – bão\n\n**Practice A**\n1. It is ___ today. Take an umbrella. (rainy)\n2. In summer it is very ___. (hot)\n\n**Answers**\nA: 1. rainy  2. hot', 'weather.jpg', 8, 0, '2026-08-11 04:50:48'),
(34, 10, 'Introduce Yourself', '**Form**\nMy name is… · I am from… · I am … years old. · I like…\n\n**Examples**\n1. My name is Lan. I am from Ha Noi.\n2. I am 18 years old. I like English.\n\n**Practice A**\nWrite 5 sentences about yourself.\n\n**Answers**\n(open)', NULL, 1, 0, '2026-08-11 04:50:48'),
(35, 10, 'Write a Short Email', '**Form**\nHi / Hello…\nI am writing to…\nBest regards,\n\n**Examples**\nHi Mai,\nI am writing to invite you to my birthday party on Sunday.\nBest regards,\nLan\n\n**Practice A**\nWrite a short email to a friend (40–60 words).\n\n**Answers**\n(open)', NULL, 2, 0, '2026-08-11 04:50:48'),
(36, 10, 'Describe a Photo', '**Useful phrases**\nIn the photo I can see…\nThere is / There are…\nOn the left / On the right…\n\n**Examples**\n1. In the photo I can see a family in the park.\n2. There are two children playing football.\n\n**Practice A**\nDescribe a photo of your family (5 sentences).\n\n**Answers**\n(open)', NULL, 3, 0, '2026-08-11 04:50:48'),
(37, 11, 'The Cat and the Fish', '**Story**\nTom has a small cat. The cat likes fish. One day Tom gives the cat a fish. The cat is happy.\n\n**Comprehension**\n1. What does Tom have?\n2. What does the cat like?\n\n**Answers**\n1. a small cat  2. fish', NULL, 1, 0, '2026-08-11 04:50:48'),
(38, 11, 'A Day at School', '**Story**\nMai goes to school every day. She studies English and Math. At break she plays with friends. She likes school.\n\n**Comprehension**\n1. What does Mai study?\n2. Does she like school?\n\n**Answers**\n1. English and Math  2. Yes', NULL, 2, 0, '2026-08-11 04:50:48'),
(39, 11, 'Short Story: A New Day', '**Story**\nLinh wakes up early. She has breakfast with her family. Then she goes to school by bus. After school she does her homework.\n\n**Comprehension**\n1. How does Linh go to school?\n2. What does she do after school?\n\n**Answers**\n1. by bus  2. homework', NULL, 3, 0, '2026-08-11 04:50:48'),
(40, 12, 'The Lost Key', '**Story**\nYesterday Mark couldn\'t find his house key. He looked in his bag and under the table. Finally he found it in his jacket pocket.\n\n**Comprehension**\n1. What did Mark lose?\n2. Where did he find it?\n\n**Answers**\n1. his house key  2. in his jacket pocket', NULL, 1, 0, '2026-08-11 04:50:48'),
(41, 12, 'A Trip to the Beach', '**Story**\nLast summer our family went to the beach. We swam in the sea and built sandcastles. It was a wonderful day.\n\n**Comprehension**\n1. When did they go to the beach?\n2. What did they do there?\n\n**Answers**\n1. last summer  2. swam / built sandcastles', NULL, 2, 0, '2026-08-11 04:50:48');

-- --------------------------------------------------------

--
-- Table structure for table `lesson_progress`
--

CREATE TABLE `lesson_progress` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `status` varchar(30) DEFAULT 'not_started',
  `completed_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `amount` decimal(12,2) DEFAULT 0.00,
  `status` varchar(30) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `quiz_id` int(11) DEFAULT NULL,
  `question_text` text NOT NULL,
  `option_a` varchar(255) DEFAULT NULL,
  `option_b` varchar(255) DEFAULT NULL,
  `option_c` varchar(255) DEFAULT NULL,
  `option_d` varchar(255) DEFAULT NULL,
  `correct_option` char(1) NOT NULL,
  `explanation` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `type` enum('lesson','placement','quiz') DEFAULT 'lesson',
  `skill` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `lesson_id`, `course_id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `explanation`, `image`, `type`, `skill`) VALUES
(29, NULL, NULL, NULL, 'She ___ to school every day.', 'go', 'goes', 'going', 'went', 'B', 'Present simple + he/she/it → goes. [Grammar · A1]', NULL, 'placement', 'grammar'),
(30, NULL, NULL, NULL, 'I ___ to the cinema yesterday.', 'go', 'goes', 'went', 'going', 'C', 'Past simple of go is went. [Grammar · A1]', NULL, 'placement', 'grammar'),
(31, NULL, NULL, NULL, 'Look! The baby ___.', 'cry', 'cries', 'is crying', 'cried', 'C', 'Present continuous for actions happening now. [Grammar · A2]', NULL, 'placement', 'grammar'),
(32, NULL, NULL, NULL, 'This book is ___ than that one.', 'cheap', 'cheaper', 'cheapest', 'more cheap', 'B', 'Comparative of short adjectives: adj + -er. [Grammar · A2]', NULL, 'placement', 'grammar'),
(33, NULL, NULL, NULL, 'If it ___ tomorrow, we will stay at home.', 'rain', 'rains', 'rained', 'will rain', 'B', 'First conditional: If + present simple, will + V. [Grammar · B1]', NULL, 'placement', 'grammar'),
(34, NULL, NULL, NULL, 'The report ___ by the manager yesterday.', 'wrote', 'was written', 'has written', 'is writing', 'B', 'Past passive: was/were + past participle. [Grammar · B1]', NULL, 'placement', 'grammar'),
(35, NULL, NULL, NULL, 'Choose the synonym of \"happy\":', 'sad', 'angry', 'glad', 'tired', 'C', 'glad ≈ happy. [Vocabulary · A1]', NULL, 'placement', 'vocabulary'),
(36, NULL, NULL, NULL, 'I need to ___ the meeting until next week.', 'cancel', 'postpone', 'attend', 'start', 'B', 'postpone = delay to a later time. [Vocabulary · B1]', NULL, 'placement', 'vocabulary'),
(37, NULL, NULL, NULL, 'The company decided to ___ the project due to lack of funding.', 'launch', 'abandon', 'celebrate', 'expand', 'B', 'abandon = stop/give up. [Vocabulary · B1]', NULL, 'placement', 'vocabulary'),
(38, NULL, NULL, NULL, 'Her argument was so ___ that nobody could disagree.', 'vague', 'persuasive', 'random', 'silent', 'B', 'persuasive = convincing. [Vocabulary · B2]', NULL, 'placement', 'vocabulary'),
(39, NULL, NULL, NULL, 'Read: \"Tom works in a bank. He starts at 9 a.m. and finishes at 5 p.m.\" — What time does Tom finish work?', '9 a.m.', '5 p.m.', 'In a bank', 'He does not work', 'B', 'Detail: finishes at 5 p.m. [Reading · A1]', NULL, 'placement', 'reading'),
(40, NULL, NULL, NULL, 'Read: \"Sarah is looking for a flat near the city centre because she does not like long journeys to work.\" — Why does Sarah want a flat near the centre?', 'It is cheaper', 'She dislikes long commuting', 'She works from home', 'The centre is quiet', 'B', 'Inference from \"does not like long journeys to work\". [Reading · A2]', NULL, 'placement', 'reading'),
(41, NULL, NULL, NULL, 'Read: \"Although the restaurant was expensive, the food was excellent and the service was friendly.\" — What is the writer\'s overall attitude?', 'Completely negative', 'Mostly positive despite the price', 'Neutral and factual only', 'Angry about the service', 'B', 'Although + positive comments → mostly positive. [Reading · B1]', NULL, 'placement', 'reading'),
(42, NULL, NULL, NULL, 'Read: \"Scientists warn that without urgent action, coastal cities may face more frequent flooding due to rising sea levels.\" — The main idea is that…', 'Coastal cities are already underwater', 'Urgent action is needed to reduce flood risk', 'Scientists caused rising seas', 'Flooding only happens inland', 'B', 'Main idea: warning + need for urgent action. [Reading · B1]', NULL, 'placement', 'reading'),
(43, NULL, NULL, NULL, 'Read: \"While some argue that remote work reduces productivity, recent studies suggest that many employees perform better when given flexible schedules.\" — The author…', 'Fully rejects remote work', 'Presents a counterpoint supported by studies', 'Claims all workers are less productive at home', 'Ignores research', 'B', 'While X, studies suggest Y. [Reading · B2]', NULL, 'placement', 'reading'),
(44, NULL, NULL, NULL, 'Read: \"The committee\'s reluctance to endorse the proposal stemmed not from a lack of data, but from concerns about long-term sustainability.\" — Reluctance was mainly due to…', 'Insufficient data', 'Worries about sustainability over time', 'Personal conflicts', 'Budget surplus', 'B', 'not from X, but from Y. [Reading · C1]', NULL, 'placement', 'reading'),
(45, NULL, NULL, NULL, 'Which sentence is the most appropriate opening for a formal email to a company?', 'Hey! I want a job.', 'Dear Sir or Madam, I am writing to enquire about…', 'Yo, got any vacancies?', 'I need work ASAP!!!', 'B', 'Formal register. [Writing · A2/B1]', NULL, 'placement', 'writing'),
(46, NULL, NULL, NULL, 'Choose the best topic sentence for a paragraph about the benefits of reading.', 'Books are paper.', 'Reading regularly improves vocabulary and critical thinking.', 'I have a bookshelf.', 'Television is popular.', 'B', 'Topic sentence states the main idea. [Writing · B1]', NULL, 'placement', 'writing'),
(47, NULL, NULL, NULL, 'Which linker best completes: \"The train was delayed; ___, many passengers missed their connections.\"', 'for example', 'as a result', 'in contrast', 'in addition', 'B', 'Cause → effect: as a result. [Writing · B1]', NULL, 'placement', 'writing'),
(48, NULL, NULL, NULL, 'For an opinion essay conclusion, the most suitable line is:', 'That is all. Bye.', 'In conclusion, while there are drawbacks, the advantages outweigh them.', 'I forgot my point.', 'See the introduction again.', 'B', 'Formal summary of stance. [Writing · B2]', NULL, 'placement', 'writing'),
(49, NULL, NULL, NULL, 'Which option is the most coherent rewrite of: \"People use phones. Phones are useful. People waste time.\"?', 'Phones useful waste time people.', 'Although smartphones are useful, people often waste time on them.', 'People use phones useful waste.', 'Waste time phones people useful.', 'B', 'Cohesion + concession. [Writing · B2]', NULL, 'placement', 'writing'),
(50, NULL, NULL, NULL, 'Listen (script): \"A: What time does the train leave? B: It leaves at half past three.\" — What time does the train leave?', '2:30', '3:30', '3:00', '4:30', 'B', 'half past three = 3:30. [Listening · A1]', NULL, 'placement', 'listening'),
(51, NULL, NULL, NULL, 'Listen (script): \"A: Would you like tea or coffee? B: Coffee, please, with milk but no sugar.\" — What does B want?', 'Tea with sugar', 'Black coffee', 'Coffee with milk, no sugar', 'Only milk', 'C', 'Coffee + milk, no sugar. [Listening · A2]', NULL, 'placement', 'listening'),
(52, NULL, NULL, NULL, 'Listen (script): \"A: I\'m afraid the meeting has been moved to Friday. B: That\'s fine. I\'m free after lunch.\" — When is the meeting now?', 'Today after lunch', 'Friday', 'Monday morning', 'It was cancelled', 'B', 'Moved to Friday. [Listening · A2/B1]', NULL, 'placement', 'listening'),
(53, NULL, NULL, NULL, 'Listen (script): \"A: Why did you miss the class? B: My bus broke down, so I had to walk the rest of the way.\" — Why was B late?', 'Forgot the class', 'Bus problem then walked', 'Overslept', 'Went to another city', 'B', 'Bus broke down → walked. [Listening · B1]', NULL, 'placement', 'listening'),
(54, NULL, NULL, NULL, 'Listen (script): \"Speaker: Before we start, please switch off your phones and take a seat near the front if you can hear me clearly.\" — What are listeners asked to do?', 'Leave the room', 'Turn off phones and sit near the front if needed', 'Record the talk', 'Share phones', 'B', 'Two instructions: phones off + sit near front. [Listening · B1/B2]', NULL, 'placement', 'listening'),
(55, NULL, NULL, 1, 'She ___ to school every day.', 'go', 'goes', 'going', 'gone', 'B', 'He/She/It + V-s/es (Present Simple).', NULL, 'quiz', 'grammar'),
(56, NULL, NULL, 1, 'They ___ playing football now.', 'is', 'are', 'am', 'be', 'B', 'Present Continuous: they + are + V-ing.', NULL, 'quiz', 'grammar'),
(57, NULL, NULL, 1, 'I ___ my homework yesterday.', 'do', 'did', 'done', 'does', 'B', 'Past Simple of do = did.', NULL, 'quiz', 'grammar'),
(58, NULL, NULL, 1, 'There ___ many books on the table.', 'is', 'are', 'be', 'was', 'B', 'There are + plural noun.', NULL, 'quiz', 'grammar'),
(59, NULL, NULL, 1, 'This is ___ interesting book.', 'a', 'an', 'the', '—', 'B', 'an + vowel sound (interesting).', NULL, 'quiz', 'grammar'),
(60, NULL, NULL, 1, 'He is taller ___ his brother.', 'as', 'than', 'then', 'from', 'B', 'Comparative: taller than.', NULL, 'quiz', 'grammar'),
(61, NULL, NULL, 1, 'If it rains, we ___ at home.', 'stay', 'will stay', 'stayed', 'staying', 'B', 'First conditional: If + present, will + V.', NULL, 'quiz', 'grammar'),
(62, NULL, NULL, 1, 'The letter was ___ by Tom.', 'write', 'wrote', 'written', 'writing', 'C', 'Passive: be + past participle.', NULL, 'quiz', 'grammar'),
(63, NULL, NULL, 1, 'A person who teaches students is a ___.', 'doctor', 'teacher', 'driver', 'farmer', 'B', 'teacher = giáo viên.', NULL, 'quiz', 'vocabulary'),
(64, NULL, NULL, 1, 'You wear this on your feet: ___.', 'hat', 'gloves', 'shoes', 'scarf', 'C', 'shoes = giày.', NULL, 'quiz', 'vocabulary'),
(65, NULL, NULL, 1, 'The opposite of “cheap” is ___.', 'small', 'expensive', 'easy', 'short', 'B', 'expensive = đắt.', NULL, 'quiz', 'vocabulary'),
(66, NULL, NULL, 1, 'I am very ___ because I didn’t sleep well.', 'hungry', 'tired', 'angry', 'busy', 'B', 'tired = mệt.', NULL, 'quiz', 'vocabulary'),
(67, NULL, NULL, 1, 'A place where you buy food is a ___.', 'library', 'hospital', 'supermarket', 'cinema', 'C', 'supermarket = siêu thị.', NULL, 'quiz', 'vocabulary'),
(68, NULL, NULL, 1, '“Beautiful” means ___.', 'xấu', 'đẹp', 'nhanh', 'chậm', 'B', 'beautiful = đẹp.', NULL, 'quiz', 'vocabulary'),
(69, NULL, NULL, 1, 'Reading: “Anna works in a bank. She starts at 8 a.m.” — Where does Anna work?', 'A school', 'A bank', 'A hospital', 'A shop', 'B', 'She works in a bank.', NULL, 'quiz', 'reading'),
(70, NULL, NULL, 1, 'Reading: “Tom is 12 years old. He likes football.” — How old is Tom?', '10', '11', '12', '13', 'C', 'Tom is 12 years old.', NULL, 'quiz', 'reading'),
(71, NULL, NULL, 1, 'Reading: “The museum opens at 9 and closes at 5.” — When does it close?', '9 a.m.', '5 p.m.', '12 p.m.', '8 p.m.', 'B', 'Closes at 5.', NULL, 'quiz', 'reading'),
(72, NULL, NULL, 1, 'Reading: “My sister is a nurse. She helps sick people.” — What is her job?', 'Teacher', 'Nurse', 'Pilot', 'Chef', 'B', 'She is a nurse.', NULL, 'quiz', 'reading'),
(73, NULL, NULL, 1, 'Reading: “We went to the beach last Sunday. The weather was sunny.” — When did they go?', 'Yesterday', 'Last Sunday', 'Last Monday', 'Tomorrow', 'B', 'Last Sunday.', NULL, 'quiz', 'reading'),
(74, NULL, NULL, 1, 'Reading: “Please turn off your phones during the exam.” — What should students do?', 'Call friends', 'Turn off phones', 'Play games', 'Leave early', 'B', 'Turn off phones.', NULL, 'quiz', 'reading'),
(75, NULL, NULL, 1, 'Choose the correct email greeting for a formal letter:', 'Hey!', 'Hi mate', 'Dear Sir or Madam,', 'What’s up?', 'C', 'Formal greeting: Dear Sir or Madam.', NULL, 'quiz', 'writing'),
(76, NULL, NULL, 1, 'Choose the best closing for a formal email:', 'See ya', 'Bye', 'Yours sincerely,', 'Later', 'C', 'Yours sincerely is formal.', NULL, 'quiz', 'writing'),
(77, NULL, NULL, 1, 'Which sentence is correct?', 'I am write a letter.', 'I writing a letter.', 'I am writing a letter.', 'I writes a letter.', 'C', 'Present Continuous: am writing.', NULL, 'quiz', 'writing'),
(78, NULL, NULL, 1, 'Put the words in order: “library / to / go / I / the”', 'I go to the library.', 'Go I to the library.', 'The library I go to.', 'To the library go I.', 'A', 'S + V + place.', NULL, 'quiz', 'writing'),
(79, NULL, NULL, 1, 'Choose the best topic sentence for a paragraph about healthy food:', 'I have a dog.', 'Eating vegetables is good for your health.', 'My school is big.', 'Yesterday was Monday.', 'B', 'Topic sentence introduces the main idea.', NULL, 'quiz', 'writing');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `time_limit_min` int(11) DEFAULT 15,
  `pass_score` int(11) DEFAULT 60,
  `quiz_type` varchar(30) DEFAULT 'practice',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `title`, `description`, `time_limit_min`, `pass_score`, `quiz_type`, `is_active`, `created_at`) VALUES
(1, 'Sample Practice Test – Mixed Skills (A2–B1)', 'Đề mẫu 25 câu: Grammar · Vocabulary · Reading · Writing. Học viên làm bài và xem điểm.', 25, 60, 'practice', 1, '2026-08-12 08:07:28');

-- --------------------------------------------------------

--
-- Table structure for table `test_attempts`
--

CREATE TABLE `test_attempts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `type` varchar(30) DEFAULT 'placement',
  `course_id` int(11) DEFAULT NULL,
  `score` decimal(5,2) DEFAULT NULL,
  `total_questions` int(11) DEFAULT NULL,
  `level_result` varchar(10) DEFAULT NULL,
  `status` varchar(30) DEFAULT 'submitted',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `percent` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'default.png',
  `role` enum('admin','student') DEFAULT 'student',
  `level` enum('A1','A2','B1','B2','C1','C2') DEFAULT 'A1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `avatar`, `role`, `level`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@english.com', '$2y$10$L1EU7OhxE7rDmMXeZaGFy.HeFwqf.NerVKVQoWuV2bZB.Bb7g6uBa', 'Administrator', 'default.png', 'admin', 'C2', '2026-08-11 04:50:48', '2026-08-11 04:50:48'),
(2, 'student1', 'student@example.com', '$2y$10$L1EU7OhxE7rDmMXeZaGFy.HeFwqf.NerVKVQoWuV2bZB.Bb7g6uBa', 'Nguyen Van A', 'default.png', 'student', 'A2', '2026-08-11 04:50:48', '2026-08-11 04:50:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `flashcards`
--
ALTER TABLE `flashcards`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_id` (`lesson_id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_id` (`lesson_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `quiz_id` (`quiz_id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_attempts`
--
ALTER TABLE `test_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `flashcards`
--
ALTER TABLE `flashcards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `lesson_progress`
--
ALTER TABLE `lesson_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=80;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `test_attempts`
--
ALTER TABLE `test_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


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
