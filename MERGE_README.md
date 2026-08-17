# EnglishHub MERGED – bản gốc nhóm + module Học viên

Bản này được ghép theo nguyên tắc **giữ module của nhóm làm gốc**, chỉ bổ sung phần Học viên đã hoàn thiện.

## Phần được giữ nguyên từ nhóm
- Toàn bộ `app/views/admin/`
- `AdminController.php`
- Core (`App.php`, `Controller.php`, `Database.php`)
- Các helper, assets, uploads và cấu trúc quản trị
- CRUD khóa học / bài học / câu hỏi / quiz của Admin trong models
- `config/config.php` của nhóm (port MySQL 3307, password rỗng)

## Phần Học viên đã ghép
- Đăng ký / đăng nhập
- Quên mật khẩu + đặt lại mật khẩu
- Góc học tập theo level
- Bài học dành cho học viên
- Hoàn thành bài học + tiến độ
- Lịch sử học tập
- Yêu thích bài học (☆ / ★) ở Trang chủ và Góc học tập
- Placement Test 20 phút, tự nộp khi hết giờ
- Luyện đề API 15 phút, tự nộp khi hết giờ
- Lịch sử làm bài
- Trang bài học có quiz + nút hoàn thành

## Database
Có 3 file chính:

1. `database/english_hub.sql`
   - Database gốc `english_hub` của nhóm.

2. `database/english_learning_merged.sql`
   - **Khuyên dùng khi cài mới.**
   - Chứa toàn bộ `english_learning` gốc của nhóm + thay đổi schema cho module Học viên.

3. `database/student_module_merge.sql`
   - Dùng khi máy đã có `english_learning` của nhóm.
   - Chỉ bổ sung `password_resets`, `test_attempts.lesson_id`, `test_attempts.started_at` và index.
   - Không xóa dữ liệu nhóm.

## Cách chạy nhanh trên máy mới
1. Copy folder project vào `laragon/www`.
2. Start Apache + MySQL.
3. Import `database/english_hub.sql`.
4. Import `database/english_learning_merged.sql`.
5. Kiểm tra `config/config.php`:
   - DB_PORT mặc định của bản nhóm là `3307`.
   - DB_USER = `root`.
   - DB_PASS = rỗng.
   - Nếu máy khác, sửa 3 giá trị này theo MySQL của máy đó.
6. Mở `http://localhost/<ten-thu-muc>/public/`.

## Nếu ghép vào database nhóm đang chạy
Chỉ chạy `database/student_module_merge.sql`, không import đè file full.

## Ghi chú
- Không có AI Grammar / AI Writing / OpenAI trong bản merge.
- `PracticeApi.php` là API luyện đề công khai, không phải OpenAI.
