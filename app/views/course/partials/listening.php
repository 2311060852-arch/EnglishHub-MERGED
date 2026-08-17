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
<div class="skill-banner skill-listening mb-3">
  <i class="bi bi-headphones me-1"></i> Nghe · Câu hỏi · Script
</div>
<div class="alert alert-light border small mb-3">
  <i class="bi bi-info-circle me-1"></i>
  Nghe audio (nếu giáo viên cung cấp) rồi trả lời câu hỏi. Script xem sau khi làm bài.
</div>
<?php if (trim(strip_tags(eh_render_content($bodyText, false))) !== ''): ?>
<div class="lesson-body lesson-listening mb-3">
  <?= eh_render_content($bodyText, false) ?>
</div>
<?php endif; ?>
<?= eh_render_answers_box($answerLabel, $answerText, $answerId, false) ?>
