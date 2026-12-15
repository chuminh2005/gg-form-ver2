# GG Form Ver2

Hệ thống tạo biểu mẫu, ngân hàng câu hỏi (có versioning), sinh đề theo ma trận chủ đề × độ khó và chấm điểm linh hoạt (`absolute` / `relative`).

- **Backend**: Laravel 13 REST API (`may-chu/`) — PHP 8.4 + Sanctum + MariaDB/MySQL
- **Frontend**: Angular 22 (`giao-dien/`) — TypeScript + Standalone Components
- **Tài liệu & ERD**: `tai-lieu/`

> Các thư mục hệ thống bắt buộc của Laravel (`app/`, `routes/`, `config/`, `database/`...) và Angular (`src/`, `angular.json`, `package.json`...) được giữ nguyên tên chuẩn để framework hoạt động. Toàn bộ file code tự viết đều đặt bằng **tiếng Việt không dấu**.

## Cấu trúc thư mục

```text
gg-form-ver2/
├── tai-lieu/
│   ├── so-do-csdl-v2.drawio          # Page-1 (gốc) & Page-2 (ERD v2 — 30 bảng)
│   └── luong-logic.md                # Tài liệu chốt luồng logic & quy ước PK ghép
├── may-chu/                          # Laravel 13 REST API
│   ├── app/
│   │   ├── Http/Controllers/Api/
│   │   │   ├── XacThucController.php         # Đăng ký, đăng nhập, đăng xuất
│   │   │   ├── NguoiDungController.php       # Người dùng, vai trò
│   │   │   ├── DanhMucController.php         # Chủ đề, độ khó, loại câu hỏi
│   │   │   ├── NganHangCauHoiController.php  # Câu hỏi + phiên bản + option
│   │   │   ├── BieuMauController.php         # Biểu mẫu + ma trận + cấu hình điểm
│   │   │   ├── ChiaSeBieuMauController.php   # Chia sẻ biểu mẫu
│   │   │   └── BaiLamController.php          # Bắt đầu, lưu bài, nộp, chấm điểm
│   │   ├── Models/                           # 19 bảng PK đơn (Eloquent)
│   │   ├── Repositories/                     # 11 bảng PK ghép (Query Builder DB::table)
│   │   └── Services/                         # PhienBanService, SinhDeMaTranService, TinhDiemService
│   ├── database/
│   │   ├── migrations/                       # 6 file migration cho đủ 30 bảng ERD v2
│   │   └── seeders/DuLieuMacDinhSeeder.php   # Seed roles, permissions, quiz_types, difficulty_levels
│   └── routes/api.php
└── giao-dien/                        # Angular 22 SPA
    └── src/app/
        ├── loi/                      # cau-hinh-api, dich-vu-api, dich-vu-xac-thuc, guard, interceptor
        ├── dung-chung/               # kieu-du-lieu.model.ts
        └── trang/                    # trang-chu, dang-nhap, dang-ky, danh-sach-bieu-mau,
                                      # tao-sua-bieu-mau, ngan-hang-cau-hoi, lam-bai, ket-qua-va-cham-diem
```

## Cách chạy local

### 1. Bật MariaDB/MySQL
Mở **XAMPP Control Panel** và bấm **Start** ở dòng **MySQL** *(không cần bật Apache vì Laravel chạy qua PHP 8.4)*.

### 2. Chạy Backend (`may-chu/`)
```powershell
cd may-chu
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
API chạy tại: `http://localhost:8000/api` (kiểm tra nhanh: `GET http://localhost:8000/api/kiem-tra`).

### 3. Chạy Frontend (`giao-dien/`)
```powershell
cd giao-dien
npm install
ng serve
```
Giao diện chạy tại: `http://localhost:4200`.
