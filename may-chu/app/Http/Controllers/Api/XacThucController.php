<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class XacThucController extends Controller
{
    public function dangKy(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang XacThucController::dangKy dang duoc xay dung.',
        ], 501);
    }

    public function dangNhap(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang XacThucController::dangNhap dang duoc xay dung.',
        ], 501);
    }

    public function dangXuat(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang XacThucController::dangXuat dang duoc xay dung.',
        ], 501);
    }

    public function thongTinToi(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang XacThucController::thongTinToi dang duoc xay dung.',
        ], 501);
    }
}
