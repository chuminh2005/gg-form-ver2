<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NguoiDung;
use App\Models\VaiTro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class XacThucController extends Controller
{
    /**
     * Mau POST cong khai: dang ky tai khoan moi va tra ve Sanctum token.
     */
    public function dangKy(Request $request): JsonResponse
    {
        // 1. Validate du lieu dau vao (neu sai, Laravel tu dong tra ve 422 JSON)
        $duLieu = $request->validate([
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'full_name' => ['required', 'string', 'max:255'],
        ]);

        // 2. Luon gan vai tro mac dinh 'respondent' (khong tin id_role tu client gui len)
        $vaiTroMacDinh = VaiTro::where('code', 'respondent')->firstOrFail();

        // 3. Tao ban ghi nguoi dung (bam mat khau bang Hash::make thay vi luu plaintext)
        $nguoiDung = NguoiDung::create([
            'username' => $duLieu['username'],
            'email' => $duLieu['email'],
            'password_hash' => Hash::make($duLieu['password']),
            'full_name' => $duLieu['full_name'],
            'id_role' => $vaiTroMacDinh->id_role,
            'is_active' => true,
        ]);

        // 4. Tao token Sanctum de Angular gui kem trong header: Authorization: Bearer <token>
        $token = $nguoiDung->createToken('web')->plainTextToken;

        return response()->json([
            'thong_bao' => 'Dang ky thanh cong.',
            'token' => $token,
            'nguoi_dung' => $nguoiDung->load('vaiTro'),
        ], 201);
    }

    /**
     * Mau POST cong khai: kiem tra email/mat khau va cap token.
     */
    public function dangNhap(Request $request): JsonResponse
    {
        $duLieu = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $nguoiDung = NguoiDung::where('email', $duLieu['email'])->first();

        // Tra cung 1 thong bao chung de khong lo email nao da ton tai trong he thong
        if (! $nguoiDung || ! Hash::check($duLieu['password'], $nguoiDung->password_hash)) {
            return response()->json([
                'thong_bao' => 'Email hoac mat khau khong dung.',
            ], 401);
        }

        if (! $nguoiDung->is_active) {
            return response()->json([
                'thong_bao' => 'Tai khoan da bi khoa.',
            ], 403);
        }

        $token = $nguoiDung->createToken('web')->plainTextToken;

        return response()->json([
            'thong_bao' => 'Dang nhap thanh cong.',
            'token' => $token,
            'nguoi_dung' => $nguoiDung->load('vaiTro'),
        ]);
    }

    /**
     * Mau POST can token: thu hoi token hien tai cua nguoi dung.
     */
    public function dangXuat(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json([
            'thong_bao' => 'Da dang xuat.',
        ]);
    }

    /**
     * Mau GET can token: tra ve thong tin nguoi dung dang dang nhap.
     */
    public function thongTinToi(Request $request): JsonResponse
    {
        return response()->json([
            'nguoi_dung' => $request->user()->load('vaiTro'),
        ]);
    }
}
