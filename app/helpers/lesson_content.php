<?php
/**
 * Helper render nội dung bài học (dùng chung mọi skill)
 */
if (!function_exists('eh_split_answers')) {
function eh_split_answers($text) {
    $text = $text ?? '';
    $parts = preg_split(
        '/\*\*\s*(Answers?|Suggested answers?|Đáp án)\s*\*\*/iu',
        $text,
        2,
        PREG_SPLIT_DELIM_CAPTURE
    );
    return [$parts[0] ?? $text, $parts[1] ?? 'Answer', trim($parts[2] ?? '')];
}
}

if (!function_exists('eh_strip_wordlist')) {
function eh_strip_wordlist($text) {
    $text = $text ?? '';
    $text = preg_replace(
        '/\*\*\s*(Word lists?|Key vocabulary|Danh sách từ)[^*]*\*\*.*?(?=\*\*\s*(Example|Practice|Discussion|Comprehension|Useful|Questions|Phrases|Dialogue|Answers?|Passage|Task|Script|Situation)|$)/is',
        '',
        $text
    );
    $text = preg_replace('/^\*\*?\s*Word list\s*[–\-—:].*$/imu', '', $text);
    $text = preg_replace('/(?:^|\n)(?:[•\-\*]\s*[^\n]+(?:–|—|-)[^\n]+\n?){2,}/u', "\n", $text);
    return trim(preg_replace("/\n{3,}/", "\n\n", $text));
}
}

if (!function_exists('eh_render_content')) {
/**
 * @param string $text
 * @param bool $coloredBoxes grammar = true; skill khác có thể false
 */
function eh_render_content($text, $coloredBoxes = true) {
    $text = $text ?? '';
    $parts = preg_split('/\*\*\s*([^*]+?)\s*\*\*/', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
    if (count($parts) < 2) {
        $safe = htmlspecialchars($text);
        $safe = preg_replace('/^(\d+)\.\s/m', '<span class="ex-num">$1.</span> ', $safe);
        return nl2br($safe);
    }
    $html = '';
    $lead = trim($parts[0]);
    if ($lead !== '') {
        $html .= '<div class="content-lead">' . nl2br(htmlspecialchars($lead)) . '</div>';
    }
    $boxTypes = [
        'form' => 'box-form',
        'affirmative' => 'box-form',
        'positive' => 'box-form',
        'khẳng định' => 'box-form',
        'negative' => 'box-neg',
        'phủ định' => 'box-neg',
        'question' => 'box-q',
        'câu hỏi' => 'box-q',
        'signal' => 'box-signal',
        'dấu hiệu' => 'box-signal',
        'time expression' => 'box-signal',
        'use' => 'box-use',
        'usage' => 'box-use',
        'cách dùng' => 'box-use',
        'example' => 'box-ex',
        'ví dụ' => 'box-ex',
        'practice' => 'box-practice',
        'luyện tập' => 'box-practice',
        'passage' => 'box-passage',
        'story' => 'box-passage',
        'reading' => 'box-passage',
        'comprehension' => 'box-q',
        'task' => 'box-form',
        'model' => 'box-ex',
        'script' => 'box-note',
        'situation' => 'box-form',
        'useful' => 'box-signal',
        'phrase' => 'box-signal',
        'dialogue' => 'box-ex',
        'note' => 'box-note',
        'tip' => 'box-note',
    ];
    for ($i = 1; $i < count($parts); $i += 2) {
        $title = trim($parts[$i] ?? '');
        $body  = trim($parts[$i + 1] ?? '');
        if ($title === '') continue;
        $tl = mb_strtolower($title);
        $cls = 'box-default';
        if ($coloredBoxes) {
            foreach ($boxTypes as $key => $c) {
                if (mb_strpos($tl, $key) !== false) { $cls = $c; break; }
            }
        } else {
            // Skill không phải grammar: khung trung tính + vài loại nhẹ
            foreach (['passage' => 'box-passage', 'story' => 'box-passage', 'task' => 'box-form',
                      'practice' => 'box-practice', 'comprehension' => 'box-q',
                      'script' => 'box-note', 'model' => 'box-ex'] as $key => $c) {
                if (mb_strpos($tl, $key) !== false) { $cls = $c; break; }
            }
        }
        $bodyHtml = htmlspecialchars($body);
        $bodyHtml = preg_replace('/^(\d+)\.\s/m', '<span class="ex-num">$1.</span> ', $bodyHtml);
        $bodyHtml = nl2br($bodyHtml);
        $html .= '<div class="content-box ' . $cls . '">';
        $html .= '<div class="content-box-title">' . htmlspecialchars($title) . '</div>';
        $html .= '<div class="content-box-body">' . $bodyHtml . '</div>';
        $html .= '</div>';
    }
    return $html;
}
}

if (!function_exists('eh_lesson_hero')) {
function eh_lesson_hero($lesson) {
    $img = trim($lesson['image'] ?? '');
    if ($img === '') return null;
    if (preg_match('#^https?://#i', $img)) return $img;
    $base = rtrim(URLROOT, '/');
    if (preg_match('#^(lesson|lessons|flashcards)/#i', $img)) {
        return $base . '/uploads/' . ltrim($img, '/');
    }
    if (strpos($img, 'uploads/') === 0) {
        return $base . '/' . ltrim($img, '/');
    }
    return $base . '/uploads/lesson/' . basename($img);
}
}

if (!function_exists('eh_lesson_skill')) {
function eh_lesson_skill($lesson) {
    $s = strtolower(trim($lesson['skill'] ?? ''));
    $allowed = ['grammar', 'vocabulary', 'reading', 'writing', 'listening', 'speaking'];
    return in_array($s, $allowed, true) ? $s : 'default';
}
}

if (!function_exists('eh_render_answers_box')) {
function eh_render_answers_box($answerLabel, $answerText, $answerId, $colored = true) {
    if (trim($answerText) === '') return '';
    ob_start();
    ?>
    <div class="answer-box mt-4">
      <button class="answer-toggle" type="button"
              data-bs-toggle="collapse" data-bs-target="#<?= htmlspecialchars($answerId) ?>"
              aria-expanded="false">
        <span><i class="bi bi-lightbulb me-2"></i><?= htmlspecialchars(ucfirst($answerLabel)) ?></span>
        <i class="bi bi-chevron-down chev"></i>
      </button>
      <div class="collapse" id="<?= htmlspecialchars($answerId) ?>">
        <div class="answer-body"><?= eh_render_content($answerText, $colored) ?></div>
      </div>
    </div>
    <?php
    return ob_get_clean();
}
}
