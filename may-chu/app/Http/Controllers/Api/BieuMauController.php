<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BieuMauController extends Controller
{
    public function danhSach(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BieuMauController::danhSach dang duoc xay dung.',
        ], 501);
    }

    public function taoMoi(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BieuMauController::taoMoi dang duoc xay dung.',
        ], 501);
    }

    public function chiTiet(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BieuMauController::chiTiet dang duoc xay dung.',
        ], 501);
    }

    public function capNhat(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BieuMauController::capNhat dang duoc xay dung.',
        ], 501);
    }

    public function xuatBan(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BieuMauController::xuatBan dang duoc xay dung.',
        ], 501);
    }

    public function capNhatMaTran(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BieuMauController::capNhatMaTran dang duoc xay dung.',
        ], 501);
    }

    public function capNhatCauHinhDiem(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BieuMauController::capNhatCauHinhDiem dang duoc xay dung.',
        ], 501);
    }
}
