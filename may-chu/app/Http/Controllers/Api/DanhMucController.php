<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChuDe;
use App\Models\MucDoKho;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DanhMucController extends Controller
{
    public function danhSachChuDe(Request $request): JsonResponse
    {
        
        $dsChuDe = ChuDe::orderBy('name')->get();
        return response()->json([
            'du_lieu' => $dsChuDe,
        ]);
        
    }

    
    public function taoChuDe(Request $request): JsonResponse
    {
        $duLieu = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:topics,name'],
            'description' => ['nullable', 'string'],
        ]);

        $chuDe = ChuDe::create([
            'name' => $duLieu['name'],
            'description' => $duLieu['description'] ?? null,
            'created_by' => $request->user()->id_user,
        ]);

        return response()->json([
            'thong_bao' => 'Tao chu de thanh cong.',
            'du_lieu' => $chuDe,
        ], 201);
    }

   
    public function danhSachDoKho(): JsonResponse
    {
        $dsDoKho = MucDoKho::orderBy('level_rank')->get();

        return response()->json([
            'du_lieu' => $dsDoKho,
        ]);
    }

    public function danhSachLoaiCauHoi(Request $request): JsonResponse
    {
       
        $dsLoaiCauHoi = \App\Models\LoaiCauHoi::orderBy('id_quiz_type')->get();
        return response()->json([
            'du_lieu' => $dsLoaiCauHoi,
        ]);
    }
}
