<?php

use App\Http\Controllers\Api\BaiLamController;
use App\Http\Controllers\Api\BieuMauController;
use App\Http\Controllers\Api\ChiaSeBieuMauController;
use App\Http\Controllers\Api\DanhMucController;
use App\Http\Controllers\Api\NganHangCauHoiController;
use App\Http\Controllers\Api\NguoiDungController;
use App\Http\Controllers\Api\XacThucController;
use Illuminate\Support\Facades\Route;

// Kiem tra trang thai may chu API
Route::get('/kiem-tra', fn () => response()->json([
    'trang_thai' => 'ok',
    'ung_dung' => 'gg-form-ver2',
    'php' => PHP_VERSION,
    'thoi_gian' => now()->toIso8601String(),
]));

// Xac thuc cong khai
Route::prefix('xac-thuc')->group(function () {
    Route::post('/dang-ky', [XacThucController::class, 'dangKy']);
    Route::post('/dang-nhap', [XacThucController::class, 'dangNhap']);
});

// Nhom API can dang nhap bang Sanctum token
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/xac-thuc/dang-xuat', [XacThucController::class, 'dangXuat']);
    Route::get('/xac-thuc/toi', [XacThucController::class, 'thongTinToi']);

    Route::prefix('nguoi-dung')->group(function () {
        Route::get('/', [NguoiDungController::class, 'danhSach']);
        Route::get('/{id}', [NguoiDungController::class, 'chiTiet']);
        Route::patch('/{id}/vai-tro', [NguoiDungController::class, 'capNhatVaiTro']);
    });

    Route::prefix('danh-muc')->group(function () {
        Route::get('/chu-de', [DanhMucController::class, 'danhSachChuDe']);
        Route::post('/chu-de', [DanhMucController::class, 'taoChuDe']);
        Route::get('/do-kho', [DanhMucController::class, 'danhSachDoKho']);
        Route::get('/loai-cau-hoi', [DanhMucController::class, 'danhSachLoaiCauHoi']);
    });

    Route::prefix('cau-hoi')->group(function () {
        Route::get('/', [NganHangCauHoiController::class, 'danhSach']);
        Route::post('/', [NganHangCauHoiController::class, 'taoMoi']);
        Route::get('/{id}', [NganHangCauHoiController::class, 'chiTiet']);
        Route::put('/{id}', [NganHangCauHoiController::class, 'capNhat']);
        Route::delete('/{id}', [NganHangCauHoiController::class, 'xoa']);
    });

    Route::prefix('bieu-mau')->group(function () {
        Route::get('/', [BieuMauController::class, 'danhSach']);
        Route::post('/', [BieuMauController::class, 'taoMoi']);
        Route::get('/{id}', [BieuMauController::class, 'chiTiet']);
        Route::put('/{id}', [BieuMauController::class, 'capNhat']);
        Route::post('/{id}/xuat-ban', [BieuMauController::class, 'xuatBan']);
        Route::put('/{id}/ma-tran', [BieuMauController::class, 'capNhatMaTran']);
        Route::put('/{id}/cau-hinh-diem', [BieuMauController::class, 'capNhatCauHinhDiem']);

        Route::get('/{id}/chia-se', [ChiaSeBieuMauController::class, 'danhSach']);
        Route::post('/{id}/chia-se', [ChiaSeBieuMauController::class, 'moiChiaSe']);
    });

    Route::patch('/chia-se/{idShare}', [ChiaSeBieuMauController::class, 'capNhatTrangThai']);
    Route::delete('/chia-se/{idShare}', [ChiaSeBieuMauController::class, 'thuHoi']);

    Route::prefix('bai-lam')->group(function () {
        Route::post('/bat-dau/{idFormVersion}', [BaiLamController::class, 'batDau']);
        Route::put('/{idSubmission}/tra-loi', [BaiLamController::class, 'luuCauTraLoi']);
        Route::post('/{idSubmission}/nop-bai', [BaiLamController::class, 'nopBai']);
        Route::get('/{idSubmission}/ket-qua', [BaiLamController::class, 'xemKetQua']);
        Route::post('/{idSubmission}/cham-tay', [BaiLamController::class, 'chamTay']);
    });
});
