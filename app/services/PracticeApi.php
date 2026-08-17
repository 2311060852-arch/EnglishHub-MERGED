<?php
/**
 * Lấy đề thật từ API công khai
 * - Open Trivia DB: https://opentdb.com (MCQ, không cần API key)
 * - Answerbook: từ vựng IELTS (tùy chọn)
 */
class PracticeApi {

    const OPENTDB_BASE = 'https://opentdb.com/api.php';
    const OPENTDB_CATS = 'https://opentdb.com/api_category.php';
    const WORDS_IELTS  = 'https://answerbook.david888.com/words/ielts';

    /** Map level CEFR → OpenTDB difficulty */
    public static function mapDifficulty($level) {
        $level = strtoupper(trim($level));
        if (in_array($level, ['PRE-A1', 'A1', 'A2', 'EASY'], true)) return 'easy';
        if (in_array($level, ['B1', 'MEDIUM'], true)) return 'medium';
        if (in_array($level, ['B2', 'C1', 'C2', 'HARD'], true)) return 'hard';
        return 'medium';
    }

    /**
     * Lấy câu hỏi MCQ từ Open Trivia DB.
     * Nếu category+difficulty không đủ câu → tự fallback (bỏ category, rồi bỏ difficulty).
     */
    public static function fetchTriviaQuestions($amount = 10, $difficulty = 'medium', $categoryId = null) {
        $amount = max(1, min(50, (int)$amount));
        $difficulty = in_array($difficulty, ['easy', 'medium', 'hard'], true) ? $difficulty : 'medium';
        $categoryId = $categoryId ? (int)$categoryId : null;

        $attempts = [
            ['difficulty' => $difficulty, 'category' => $categoryId],
            ['difficulty' => $difficulty, 'category' => null],
            ['difficulty' => null, 'category' => $categoryId],
            ['difficulty' => null, 'category' => null],
        ];

        $lastMessage = 'API không trả về câu hỏi.';
        $lastCode = -1;

        foreach ($attempts as $try) {
            $params = [
                'amount' => $amount,
                'type'   => 'multiple',
                'encode' => 'urlencode',
            ];
            if (!empty($try['difficulty'])) {
                $params['difficulty'] = $try['difficulty'];
            }
            if (!empty($try['category'])) {
                $params['category'] = (int)$try['category'];
            }

            $url = self::OPENTDB_BASE . '?' . http_build_query($params);
            $raw = self::httpGet($url);

            if ($raw === null) {
                $lastMessage = 'Không kết nối được Open Trivia DB. Kiểm tra Internet / SSL trên XAMPP.';
                continue;
            }

            $data = json_decode($raw, true);
            if (!is_array($data)) {
                $lastMessage = 'Phản hồi API không hợp lệ (không phải JSON).';
                continue;
            }

            $code = (int)($data['response_code'] ?? -1);
            $lastCode = $code;

            if ($code === 0 && !empty($data['results'])) {
                return self::normalizeQuestions($data['results'], $difficulty ?: 'medium');
            }

            if ($code === 1) {
                $lastMessage = 'Không đủ câu hỏi cho bộ lọc này (OpenTDB code=1). Đang thử bộ lọc rộng hơn…';
                continue;
            }
            if ($code === 2) {
                $lastMessage = 'Tham số API không hợp lệ (response_code=2).';
                continue;
            }
            if ($code === 5) {
                $lastMessage = 'OpenTDB đang rate-limit. Đợi vài giây rồi thử lại.';
                break;
            }

            $lastMessage = 'API trả response_code=' . $code;
        }

        return [
            'ok'        => false,
            'message'   => $lastMessage . ($lastCode >= 0 ? " (code {$lastCode})" : ''),
            'questions' => [],
        ];
    }

    private static function normalizeQuestions(array $results, $difficulty) {
        $questions = [];
        foreach ($results as $i => $row) {
            $correct = html_entity_decode(urldecode($row['correct_answer'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $incorrect = array_map(function ($a) {
                return html_entity_decode(urldecode($a), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }, $row['incorrect_answers'] ?? []);

            $options = $incorrect;
            $options[] = $correct;
            shuffle($options);

            $questions[] = [
                'id'         => $i + 1,
                'category'   => html_entity_decode(urldecode($row['category'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'difficulty' => $row['difficulty'] ?? $difficulty,
                'question'   => html_entity_decode(urldecode($row['question'] ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                'options'    => $options,
                'correct'    => $correct,
            ];
        }

        return [
            'ok'        => true,
            'message'   => '',
            'questions' => $questions,
            'source'    => 'Open Trivia DB',
        ];
    }

    public static function fetchCategories() {
        $raw = self::httpGet(self::OPENTDB_CATS);
        if ($raw === null) return [];
        $data = json_decode($raw, true);
        return $data['trivia_categories'] ?? [];
    }

    public static function fetchIeltsWord() {
        $raw = self::httpGet(self::WORDS_IELTS);
        if ($raw === null) {
            return ['ok' => false, 'word' => null];
        }
        $data = json_decode($raw, true);
        if (empty($data['success']) || empty($data['data'])) {
            return ['ok' => false, 'word' => null];
        }
        $w = $data['data'];
        return [
            'ok'   => true,
            'word' => [
                'term'     => $w['word'] ?? '',
                'ipa'      => $w['pronunciation']['ipa'] ?? '',
                'meaning'  => $w['definitions'][0]['english'] ?? ($w['definitions'][0]['chinese'] ?? ''),
                'category' => $w['category'] ?? 'ielts',
            ],
        ];
    }

    /** HTTP GET — tối ưu XAMPP Windows (tắt SSL verify) */
    private static function httpGet($url, $timeout = 15) {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT        => $timeout,
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_USERAGENT      => 'EnglishHub/1.0 (XAMPP)',
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => 0,
                CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            ]);
            $body = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($body === false || $body === '' || $code >= 400) {
                return self::httpGetStream($url, $timeout);
            }
            return $body;
        }
        return self::httpGetStream($url, $timeout);
    }

    private static function httpGetStream($url, $timeout = 15) {
        $ctx = stream_context_create([
            'http' => [
                'timeout' => $timeout,
                'header'  => "User-Agent: EnglishHub/1.0\r\nAccept: application/json\r\n",
            ],
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        return ($body === false || $body === '') ? null : $body;
    }
}
