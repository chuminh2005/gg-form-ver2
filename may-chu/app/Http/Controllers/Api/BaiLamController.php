<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BaiLamController extends Controller
{
    public function batDau(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BaiLamController::batDau dang duoc xay dung.',
        ], 501);
    }

    public function luuCauTraLoi(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BaiLamController::luuCauTraLoi dang duoc xay dung.',
        ], 501);
    }

    public function nopBai(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BaiLamController::nopBai dang duoc xay dung.',
        ], 501);
    }

    public function xemKetQua(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BaiLamController::xemKetQua dang duoc xay dung.',
        ], 501);
    }

    public function chamTay(Request $request): JsonResponse
    {
        return response()->json([
            'thong_bao' => 'Chuc nang BaiLamController::chamTay dang duoc xay dung.',
        ], 501);
    }
}
