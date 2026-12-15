<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NganHangCauHoiController extends Controller
{
    public function danhSach(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang NganHangCauHoiController::danhSach dang duoc xay dung.',
        ], 501);
    }

    public function taoMoi(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang NganHangCauHoiController::taoMoi dang duoc xay dung.',
        ], 501);
    }

    public function chiTiet(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang NganHangCauHoiController::chiTiet dang duoc xay dung.',
        ], 501);
    }

    public function capNhat(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang NganHangCauHoiController::capNhat dang duoc xay dung.',
        ], 501);
    }

    public function xoa(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang NganHangCauHoiController::xoa dang duoc xay dung.',
        ], 501);
    }
}
