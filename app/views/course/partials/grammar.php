<?php
/** Biến từ lesson.php — fallback nếu thiếu */
$lesson      = $lesson ?? [];
$flashcards  = $flashcards ?? [];
$bodyText    = $bodyText ?? '';
$answerLabel = $answerLabel ?? 'Answer';
$answerText  = $answerText ?? '';
$answerId    = $answerId ?? ('ans-' . (int)($lesson['id'] ?? 0));
if (!function_exists('eh_render_content')) {
    $h = dirname(__DIR__, 2) . '/helpers/lesson_content.php';
    if (!is_file($h)) $h = dirname(__DIR__, 3) . '/helpers/lesson_content.php';
    if (is_file($h)) require_once $h;
}
?>
<div class="skill-banner skill-grammar mb-3">
  <i class="bi bi-check2-square me-1"></i> Ngữ pháp · Form · Ví dụ · Practice
</div>
<?php if (trim(strip_tags(eh_render_content($bodyText, true))) !== ''): ?>
<div class="lesson-body mb-3">
  <?= eh_render_content($bodyText, true) ?>
</div>
<?php endif; ?>
<?= eh_render_answers_box($answerLabel, $answerText, $answerId, true) ?>
