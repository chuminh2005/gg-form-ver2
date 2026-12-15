# Luồng logic hệ thống (ERD v2 — 30 bảng / 6 nhóm)

> Sơ đồ gốc nằm tại `tai-lieu/so-do-csdl-v2.drawio` (`Page-1` là bản thiết kế gốc, `Page-2 (ERD v2)` là bản chuẩn hóa dùng cho dự án này).

## 1. Quy ước khóa chính ghép (không dùng `id` riêng cho nhóm Option)

- **Option 1–1** (`option_text_config`, `option_scales`): `PK = id_quiz_version` (kiêm FK sang `quiz_versions`).
- **Option 1–N** (`text_conditions`, `text_keywords`, `option_choices`, `grid_rows`, `grid_columns`): `PK = (id_quiz_version, <ma_co_dinh>)`.
  - Mã cố định (`option_no`, `index_row`, `index_column`, `condition_no`, `keyword_no`) chỉ tăng (`MAX + 1`), không tái sử dụng khi xóa.
  - Thứ tự hiển thị khi kéo-thả dùng cột riêng `order_index` để không bao giờ phải `UPDATE` khóa chính.
- **Ô lưới** (`option_choice_grid`): `PK = (id_quiz_version, index_row, index_column)` với FK ghép sang `grid_rows` và `grid_columns`.
- **Câu trả lời & lựa chọn**:
  - `response_answers` có `UNIQUE(id_submission, id_quiz_version)` và `UNIQUE(id_answer, id_quiz_version)`.
  - `response_answer_choices`: `PK = (id_answer, id_quiz_version, option_no)` với FK ghép sang `response_answers` và `option_choices`.
  - `response_answer_grid`: `PK = (id_answer, id_quiz_version, index_row, index_column)` với FK ghép sang `response_answers`, `grid_rows`, `grid_columns`.

> **Lưu ý khi dùng Laravel**: 19 bảng PK đơn dùng Eloquent Model (`may-chu/app/Models/`); 11 bảng PK ghép (`role_permissions`, 8 bảng option và 2 bảng `response_answer_*`) dùng Query Builder `DB::table()` trong `may-chu/app/Repositories/`.

## 2. Sáu luồng nghiệp vụ chính

1. **Tài khoản, phân quyền & chia sẻ biểu mẫu**
   - Quyền hệ thống: `roles` → `users`; `roles` ↔ `role_permissions` ↔ `permissions`.
   - Quyền theo từng biểu mẫu: `form_shared` gắn với `form_bank_entries` (`id_permission`: `view | edit | share | owner`; `status_share`: `pending | active | revoked`).
2. **Danh mục & Ngân hàng câu hỏi (Versioning)**
   - Danh mục: `topics`, `difficulty_levels`, `quiz_types` (`text | choice | scale | grid`).
   - Tạo câu hỏi mới: 1 dòng `quiz_bank_entries` + 1 dòng `quiz_versions` (`version_number = 1`), cập nhật `current_version_id`.
   - Đã phát hành / có bài nộp thì không sửa đè mà nhân bản sang `quiz_versions` mới kèm toàn bộ option.
3. **Tạo biểu mẫu, ma trận đề & cấu hình chấm điểm**
   - `form_bank_entries` → `form_versions` → `form_sections` (tùy chọn).
   - Chế độ đề cố định (`survey` / `quiz`): gắn câu hỏi vào `form_quizzes` (ghim đúng `id_quiz_version`).
   - Chế độ ma trận (`exam_matrix`): khai báo `topic_difficult_proportion` theo từng `(id_topic, id_difficult)`.
   - Nếu `is_scored = true`: cấu hình `form_scoring_config` (`absolute | relative`) và `difficult_point_mapping`.
4. **Bắt đầu làm bài & khóa đề (Snapshot)**
   - Kiểm tra `is_published`, `open_at..close_at`, quyền truy cập / `allow_anonymous`, và `max_attempts`.
   - Tạo `form_submissions` (`status = in_progress`), khóa danh sách câu hỏi riêng vào `submission_quiz_snapshots` kèm `allocated_points`:
     - `absolute`: ưu tiên `points_override`, nếu `NULL` lấy `weight` theo `id_difficult`.
     - `relative`: `total_max_score * (weight_cau / tong_weight_ca_de)`.
5. **Làm bài & nộp bài**
   - Ghi tối đa 1 dòng `response_answers` cho mỗi câu trong snapshot:
     - `text` → `answer_text` (validate bằng `text_conditions`).
     - `scale` → `scale_value`.
     - `choice` → `response_answer_choices`.
     - `grid` → `response_answer_grid`.
   - Khi nộp bài / hết giờ: ghi `submitted_at`, chuyển `status = submitted`.
6. **Chấm điểm & trả kết quả**
   - Chấm tự động theo `allocated_points` → ghi `auto_score`, `is_correct`.
   - Chấm tay / phúc khảo → ghi `manual_score`, `graded_by`, `graded_at`, `grader_feedback`.
   - Điểm cuối mỗi câu: `COALESCE(manual_score, auto_score)`. Tổng hợp vào `form_submissions.total_score`, chuyển `status = graded`, hiển thị theo `show_result_mode` (`immediate | close | manual`).
