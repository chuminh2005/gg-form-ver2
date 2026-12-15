<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChiaSeBieuMauController extends Controller
{
    public function danhSach(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang ChiaSeBieuMauController::danhSach dang duoc xay dung.',
        ], 501);
    }

    public function moiChiaSe(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang ChiaSeBieuMauController::moiChiaSe dang duoc xay dung.',
        ], 501);
    }

    public function capNhatTrangThai(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang ChiaSeBieuMauController::capNhatTrangThai dang duoc xay dung.',
        ], 501);
    }

    public function thuHoi(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang ChiaSeBieuMauController::thuHoi dang duoc xay dung.',
        ], 501);
    }
}
