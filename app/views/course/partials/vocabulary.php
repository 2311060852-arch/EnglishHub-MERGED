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
/** Template: Vocabulary — hero + word list + flashcards + content */
$bodyText = function_exists('eh_strip_wordlist') ? eh_strip_wordlist($bodyText) : $bodyText;
$heroUrl = function_exists('eh_lesson_hero') ? eh_lesson_hero($lesson) : null;
if (!$heroUrl) {
    $t = mb_strtolower($lesson['title'] ?? '');
    $map = [
        'family' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/72x72/1f468-200d-1f469-200d-1f467-200d-1f466.png',
        'food' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/72x72/1f35a.png',
        'job' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/72x72/1f4bc.png',
        'home' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/72x72/1f3e0.png',
        'routine' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/72x72/1f550.png',
        'travel' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/72x72/2708.png',
        'shop' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/72x72/1f6d2.png',
        'weather' => 'https://cdn.jsdelivr.net/gh/twitter/twemoji@14.0.2/assets/72x72/2600.png',
    ];
    foreach ($map as $k => $url) {
        if (mb_strpos($t, $k) !== false) { $heroUrl = $url; break; }
    }
}
?>
<?php if (!empty($heroUrl)): ?>
<div class="hero-illust">
  <img src="<?= htmlspecialchars($heroUrl) ?>" alt="<?= htmlspecialchars($lesson['title'] ?? '') ?>"
       loading="lazy" onerror="this.parentElement.style.display='none'">
</div>
<?php endif; ?>

<?php if (!empty($flashcards)): ?>
<div class="section-title"><i class="bi bi-list-ul me-1"></i> Word list</div>
<div class="table-responsive">
  <table class="word-list-table">
    <thead>
      <tr>
        <th style="width:33%">Word</th>
        <th style="width:33%">Phonetic</th>
        <th style="width:34%">Meaning</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($flashcards as $fc): ?>
      <tr>
        <td class="wl-word"><?= htmlspecialchars($fc['front_text'] ?? '') ?></td>
        <td class="wl-ipa"><?= !empty($fc['phonetic']) ? htmlspecialchars($fc['phonetic']) : '—' ?></td>
        <td class="wl-mean"><?= htmlspecialchars($fc['back_text'] ?? '') ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="section-title"><i class="bi bi-card-heading me-1"></i> Flashcards</div>
<p class="text-muted small mb-3">Bấm thẻ để xem nghĩa · <?= count($flashcards) ?> từ</p>
<div class="row g-3 mb-4">
  <?php foreach ($flashcards as $fc): ?>
  <div class="col-6 col-md-4">
    <div class="fc-card" onclick="this.classList.toggle('is-flipped')" role="button" tabindex="0">
      <span class="fc-hint">tap</span>
      <div class="fc-front"><?= htmlspecialchars($fc['front_text'] ?? '') ?></div>
      <div class="fc-back"><?= htmlspecialchars($fc['back_text'] ?? '') ?></div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<hr class="my-4">
<?php endif; ?>

<?php if (trim(strip_tags(eh_render_content($bodyText, false))) !== ''): ?>
<div class="lesson-body mb-3">
  <?= eh_render_content($bodyText, false) ?>
</div>
<?php endif; ?>

<?= eh_render_answers_box($answerLabel, $answerText, $answerId, false) ?>
