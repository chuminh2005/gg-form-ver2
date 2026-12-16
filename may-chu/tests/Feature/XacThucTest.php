<?php

namespace Tests\Feature;

use App\Models\NguoiDung;
use App\Models\VaiTro;
use Database\Seeders\DuLieuMacDinhSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class XacThucTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DuLieuMacDinhSeeder::class);
    }

    public function test_dang_ky_gan_vai_tro_mac_dinh_va_bam_mat_khau(): void
    {
        $res = $this->postJson('/api/xac-thuc/dang-ky', [
            'username' => 'minhtest',
            'email' => 'minh@example.com',
            'password' => '123456',
            'full_name' => 'Chu Minh',
            'id_role' => 1, // co tinh gui quyen admin -> phai bi bo qua
        ]);

        $res->assertCreated()
            ->assertJsonStructure(['thong_bao', 'token', 'nguoi_dung' => ['id_user', 'username', 'email', 'vai_tro']])
            ->assertJsonPath('nguoi_dung.vai_tro.code', 'respondent')
            ->assertJsonMissingPath('nguoi_dung.password_hash');

        $user = NguoiDung::where('email', 'minh@example.com')->firstOrFail();
        $this->assertNotSame('123456', $user->password_hash);
        $this->assertTrue(Hash::check('123456', $user->password_hash));
    }

    public function test_dang_nhap_lay_thong_tin_va_dang_xuat(): void
    {
        $role = VaiTro::where('code', 'creator')->firstOrFail();
        NguoiDung::create([
            'username' => 'creator1',
            'email' => 'creator@example.com',
            'password_hash' => Hash::make('matkhau123'),
            'full_name' => 'Nguoi Tao',
            'id_role' => $role->id_role,
            'is_active' => true,
        ]);

        // Sai mat khau -> 401
        $this->postJson('/api/xac-thuc/dang-nhap', [
            'email' => 'creator@example.com',
            'password' => 'sairoi',
        ])->assertUnauthorized();

        // Dung mat khau -> 200 + token
        $login = $this->postJson('/api/xac-thuc/dang-nhap', [
            'email' => 'creator@example.com',
            'password' => 'matkhau123',
        ])->assertOk();

        $token = $login->json('token');

        // Goi /api/xac-thuc/toi voi token
        $this->withToken($token)
            ->getJson('/api/xac-thuc/toi')
            ->assertOk()
            ->assertJsonPath('nguoi_dung.username', 'creator1');

        // Goi mau GET & POST o DanhMucController
        $this->withToken($token)
            ->getJson('/api/danh-muc/do-kho')
            ->assertOk()
            ->assertJsonCount(3, 'du_lieu');

        $this->withToken($token)
            ->postJson('/api/danh-muc/chu-de', [
                'name' => 'Lap trinh Web',
                'description' => 'Cau hoi PHP, Laravel, Angular',
            ])
            ->assertCreated()
            ->assertJsonPath('du_lieu.name', 'Lap trinh Web');

        // Dang xuat -> xoa token
        $this->withToken($token)
            ->postJson('/api/xac-thuc/dang-xuat')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
