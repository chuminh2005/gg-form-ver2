<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NguoiDungController extends Controller
{
    public function danhSach(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang NguoiDungController::danhSach dang duoc xay dung.',
        ], 501);
    }

    public function chiTiet(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang NguoiDungController::chiTiet dang duoc xay dung.',
        ], 501);
    }

    public function capNhatVaiTro(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang NguoiDungController::capNhatVaiTro dang duoc xay dung.',
        ], 501);
    }
}
