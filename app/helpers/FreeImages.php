<?php
/**
 * Ảnh flashcard — chỉ lấy từ cột flashcards.image
 * (URL đầy đủ hoặc tên file trong public/uploads/flashcards/)
 *
 * Không còn map emoji theo chủ đề — admin tự cập nhật ảnh trong DB.
 */
class FreeImages {

    /**
     * @param array $fc  row flashcards (cần key image, front_text)
     * @param string $urlroot
     * @return array{url:?string, has_image:bool}
     */
    public static function forFlashcard(array $fc, $urlroot = '', $lessonTitle = null) {
        $img = trim($fc['image'] ?? '');
        if ($img === '') {
            return ['url' => null, 'has_image' => false];
        }
        if (preg_match('#^https?://#i', $img)) {
            return ['url' => $img, 'has_image' => true];
        }
        $base = rtrim($urlroot, '/');
        return [
            'url' => $base . '/uploads/flashcards/' . basename($img),
            'has_image' => true,
        ];
    }
}
