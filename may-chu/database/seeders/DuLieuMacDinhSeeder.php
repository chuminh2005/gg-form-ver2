<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DuLieuMacDinhSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['code' => 'admin', 'name' => 'Quan tri vien', 'description' => 'Toan quyen quan tri he thong'],
            ['code' => 'creator', 'name' => 'Nguoi tao bieu mau', 'description' => 'Tao ngan hang cau hoi, bieu mau va cham bai'],
            ['code' => 'respondent', 'name' => 'Nguoi lam bai', 'description' => 'Tham gia dien bieu mau hoac lam bai kiem tra'],
        ];
        foreach ($roles as $r) {
            DB::table('roles')->updateOrInsert(['code' => $r['code']], $r);
        }

        $permissions = [
            ['code' => 'view', 'name' => 'Xem', 'description' => 'Xem bieu mau / ket qua'],
            ['code' => 'edit', 'name' => 'Chinh sua', 'description' => 'Chinh sua noi dung bieu mau'],
            ['code' => 'share', 'name' => 'Chia se', 'description' => 'Moi va quan ly nguoi duoc chia se'],
            ['code' => 'owner', 'name' => 'Chu so huu', 'description' => 'Toan quyen tren bieu mau'],
        ];
        foreach ($permissions as $p) {
            DB::table('permissions')->updateOrInsert(['code' => $p['code']], $p);
        }

        $roleIds = DB::table('roles')->pluck('id_role', 'code');
        $permIds = DB::table('permissions')->pluck('id_permission', 'code');

        $mapping = [
            'admin' => ['view', 'edit', 'share', 'owner'],
            'creator' => ['view', 'edit', 'share'],
            'respondent' => ['view'],
        ];
        foreach ($mapping as $roleCode => $permCodes) {
            foreach ($permCodes as $permCode) {
                DB::table('role_permissions')->updateOrInsert(
                    ['id_role' => $roleIds[$roleCode], 'id_permission' => $permIds[$permCode]],
                    ['updated_at' => now(), 'details_update' => 'Khoi tao mac dinh']
                );
            }
        }

        $quizTypes = [
            ['code' => 'text', 'name' => 'Tu luan / Tra loi ngan', 'description' => 'Nhap van ban, ho tro validate va tu khoa cham diem'],
            ['code' => 'choice', 'name' => 'Trac nghiem', 'description' => 'Chon mot hoac nhieu dap an'],
            ['code' => 'scale', 'name' => 'Thang do', 'description' => 'Chon gia tri trong khoang min - max'],
            ['code' => 'grid', 'name' => 'Luoi ma tran', 'description' => 'Chon theo hang va cot'],
        ];
        foreach ($quizTypes as $qt) {
            DB::table('quiz_types')->updateOrInsert(['code' => $qt['code']], $qt);
        }

        $levels = [
            ['name' => 'De', 'level_rank' => 1, 'description' => 'Muc do co ban'],
            ['name' => 'Trung binh', 'level_rank' => 2, 'description' => 'Muc do thong hieu'],
            ['name' => 'Kho', 'level_rank' => 3, 'description' => 'Muc do van dung'],
        ];
        foreach ($levels as $lv) {
            DB::table('difficulty_levels')->updateOrInsert(['name' => $lv['name']], $lv);
        }
    }
}
