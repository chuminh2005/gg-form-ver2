<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DanhMucController extends Controller
{
    public function danhSachChuDe(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang DanhMucController::danhSachChuDe dang duoc xay dung.',
        ], 501);
    }

    public function taoChuDe(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang DanhMucController::taoChuDe dang duoc xay dung.',
        ], 501);
    }

    public function danhSachDoKho(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang DanhMucController::danhSachDoKho dang duoc xay dung.',
        ], 501);
    }

    public function danhSachLoaiCauHoi(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang DanhMucController::danhSachLoaiCauHoi dang duoc xay dung.',
        ], 501);
    }
}
