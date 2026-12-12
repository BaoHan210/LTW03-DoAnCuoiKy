<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\NguoiDung;
use App\Models\VaiTro;
use App\Models\SuatNhan;
use App\Models\DonHang;
use App\Models\ThanhToan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class QuanTriIntegrationTest extends TestCase
{
    private bool $transactionStarted = false;

    private const APIS = [
        'tai-khoan',
        'suat-nhan',
        'don-hang',
        'thanh-toan',
        'dashboard',
        'thong-ke'
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertTrue(
            app()->environment('testing')
        );

        $this->assertSame(
            'campusbite_c7_test',
            DB::connection()->getDatabaseName()
        );

        $this->assertSame(
            'campusbite_c7_test',
            DB::selectOne(
                'SELECT DATABASE() AS db_name'
            )->db_name
        );

        DB::beginTransaction();

        $this->transactionStarted = true;
    }

    protected function tearDown(): void
    {
        try {
            if ($this->transactionStarted) {
                while (DB::transactionLevel() > 0) {
                    DB::rollBack();
                }
            }
        } finally {
            parent::tearDown();
        }
    }

    private function taoTaiKhoan(
        string $vaiTro = 'customer',
        string $trangThai = 'hoat_dong'
    ): NguoiDung {
        $role = VaiTro::where(
            'ma_vai_tro',
            $vaiTro
        )->firstOrFail();

        $user = new NguoiDung();

        $user->ho_ten = 'Tai khoan PHPUnit C7';
        $user->email = Str::uuid() . '@example.test';
        $user->so_dien_thoai = '0900000009';
        $user->mat_khau = Hash::make('CampusTest2026!');
        $user->vai_tro_id = $role->id;
        $user->trang_thai = $trangThai;

        $user->save();

        return $user;
    }

    private function dangNhapAdmin(): NguoiDung
    {
        $admin = $this->taoTaiKhoan('admin');

        $this->actingAs($admin);

        return $admin;
    }

    private function duLieuTaiKhoan(
        array $thayDoi = []
    ): array {
        return array_replace([
            'ho_ten' => 'Tai khoan TEST C7',
            'email' => Str::uuid() . '@example.test',
            'so_dien_thoai' => '0901234567',
            'mat_khau' => 'CampusTest2026!',
            'vai_tro' => 'customer',
            'trang_thai' => 'hoat_dong'
        ], $thayDoi);
    }

    private function duLieuKhungGio(
        array $thayDoi = []
    ): array {
        $ngay = now('Asia/Ho_Chi_Minh')
            ->addDays(90);

        while (
            SuatNhan::where(
                'ngay_nhan',
                $ngay->toDateString()
            )->exists()
        ) {
            $ngay->addDay();
        }

        return array_replace([
            'ngay_nhan' => $ngay->toDateString(),
            'gio_bat_dau' => '10:00',
            'gio_ket_thuc' => '10:15',
            'so_don_toi_da' => 5,
            'trang_thai' => 'mo'
        ], $thayDoi);
    }

    private function taoKhungGio(
        array $thayDoi = []
    ): SuatNhan {
        return SuatNhan::create(
            array_replace(
                $this->duLieuKhungGio(),
                ['so_don_da_dat' => 0],
                $thayDoi
            )
        );
    }

    // ======================================
    // NHOM A - PHAN QUYEN API
    // ======================================

    public function test_admin_duoc_truy_cap_sau_api(): void
    {
        $this->dangNhapAdmin();

        foreach (self::APIS as $api) {
            $this->getJson('/api/admin/' . $api)
                ->assertOk()
                ->assertJsonPath('success', true);
        }
    }

    public function test_customer_bi_chan_sau_api(): void
    {
        $this->actingAs(
            $this->taoTaiKhoan('customer')
        );

        foreach (self::APIS as $api) {
            $this->getJson('/api/admin/' . $api)
                ->assertForbidden();
        }
    }

    public function test_kitchen_bi_chan_sau_api(): void
    {
        $this->actingAs(
            $this->taoTaiKhoan('kitchen')
        );

        foreach (self::APIS as $api) {
            $this->getJson('/api/admin/' . $api)
                ->assertForbidden();
        }
    }

    public function test_guest_bi_chan_sau_api(): void
    {
        foreach (self::APIS as $api) {
            $this->getJson('/api/admin/' . $api)
                ->assertStatus(401);
        }
    }

    public function test_admin_bi_khoa_khong_duoc_truy_cap(): void
    {
        $this->actingAs(
            $this->taoTaiKhoan(
                'admin',
                'bi_khoa'
            )
        );

        foreach (self::APIS as $api) {
            $this->getJson('/api/admin/' . $api)
                ->assertUnauthorized();
        }
    }

    public function test_customer_khong_duoc_ghi_du_lieu_admin(): void
    {
        $this->actingAs(
            $this->taoTaiKhoan('customer')
        );

        $this->postJson(
            '/api/admin/tai-khoan',
            $this->duLieuTaiKhoan()
        )->assertForbidden();

        $this->postJson(
            '/api/admin/suat-nhan',
            $this->duLieuKhungGio()
        )->assertForbidden();
    }

    public function test_kitchen_khong_duoc_ghi_du_lieu_admin(): void
    {
        $this->actingAs(
            $this->taoTaiKhoan('kitchen')
        );

        $this->postJson(
            '/api/admin/tai-khoan',
            $this->duLieuTaiKhoan()
        )->assertForbidden();

        $this->postJson(
            '/api/admin/suat-nhan',
            $this->duLieuKhungGio()
        )->assertForbidden();
    }

    public function test_guest_khong_duoc_ghi_du_lieu_admin(): void
    {
        $this->postJson(
            '/api/admin/tai-khoan',
            $this->duLieuTaiKhoan()
        )->assertStatus(401);

        $this->postJson(
            '/api/admin/suat-nhan',
            $this->duLieuKhungGio()
        )->assertStatus(401);
    }

    // ======================================
    // NHOM B - NGOAI LE TAI KHOAN
    // ======================================

    public function test_tao_tai_khoan_thieu_du_lieu(): void
    {
        $this->dangNhapAdmin();

        $this->postJson('/api/admin/tai-khoan', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'ho_ten',
                'email',
                'so_dien_thoai',
                'mat_khau',
                'vai_tro',
                'trang_thai'
            ]);
    }

    public function test_tao_tai_khoan_sai_email(): void
    {
        $this->dangNhapAdmin();

        $this->postJson(
            '/api/admin/tai-khoan',
            $this->duLieuTaiKhoan([
                'email' => 'email-khong-hop-le'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('email');
    }

    public function test_tao_tai_khoan_trung_email(): void
    {
        $this->dangNhapAdmin();

        $user = $this->taoTaiKhoan();

        $this->postJson(
            '/api/admin/tai-khoan',
            $this->duLieuTaiKhoan([
                'email' => $user->email
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('email');
    }

    public function test_mat_khau_qua_ngan(): void
    {
        $this->dangNhapAdmin();

        $this->postJson(
            '/api/admin/tai-khoan',
            $this->duLieuTaiKhoan([
                'mat_khau' => '123'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('mat_khau');
    }

    public function test_vai_tro_khong_hop_le(): void
    {
        $this->dangNhapAdmin();

        $this->postJson(
            '/api/admin/tai-khoan',
            $this->duLieuTaiKhoan([
                'vai_tro' => 'invalid-role'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('vai_tro');
    }

    public function test_admin_khong_duoc_tu_khoa(): void
    {
        $admin = $this->dangNhapAdmin();

        $this->patchJson(
            '/api/admin/tai-khoan/' .
            $admin->id . '/trang-thai',
            ['trang_thai' => 'bi_khoa']
        )->assertStatus(422)
         ->assertJsonValidationErrors('trang_thai');

        $this->assertDatabaseHas('nguoi_dung', [
            'id' => $admin->id,
            'trang_thai' => 'hoat_dong'
        ]);
    }

    public function test_admin_khong_duoc_tu_ha_quyen(): void
    {
        $admin = $this->dangNhapAdmin();

        $duLieu = $this->duLieuTaiKhoan([
            'ho_ten' => $admin->ho_ten,
            'email' => $admin->email,
            'so_dien_thoai' => $admin->so_dien_thoai,
            'mat_khau' => null,
            'vai_tro' => 'customer'
        ]);

        $this->putJson(
            '/api/admin/tai-khoan/' . $admin->id,
            $duLieu
        )->assertStatus(422)
         ->assertJsonValidationErrors('vai_tro');

        $this->assertSame(
            'admin',
            $admin->fresh()->vaiTro->ma_vai_tro
        );
    }

    // ======================================
    // NHOM C - NGOAI LE KHUNG GIO
    // ======================================

    public function test_tao_khung_gio_thieu_du_lieu(): void
    {
        $this->dangNhapAdmin();

        $this->postJson('/api/admin/suat-nhan', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'ngay_nhan',
                'gio_bat_dau',
                'gio_ket_thuc',
                'so_don_toi_da',
                'trang_thai'
            ]);
    }

    public function test_khung_gio_khong_du_15_phut(): void
    {
        $this->dangNhapAdmin();

        $this->postJson(
            '/api/admin/suat-nhan',
            $this->duLieuKhungGio([
                'gio_ket_thuc' => '10:10'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('gio_ket_thuc');
    }

    public function test_suc_chua_bang_khong(): void
    {
        $this->dangNhapAdmin();

        $this->postJson(
            '/api/admin/suat-nhan',
            $this->duLieuKhungGio([
                'so_don_toi_da' => 0
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('so_don_toi_da');
    }

    public function test_suc_chua_am(): void
    {
        $this->dangNhapAdmin();

        $this->postJson(
            '/api/admin/suat-nhan',
            $this->duLieuKhungGio([
                'so_don_toi_da' => -1
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('so_don_toi_da');
    }

    public function test_khung_gio_trong_qua_khu(): void
    {
        $this->dangNhapAdmin();

        $this->postJson(
            '/api/admin/suat-nhan',
            $this->duLieuKhungGio([
                'ngay_nhan' =>
                    now('Asia/Ho_Chi_Minh')
                        ->subDay()->toDateString()
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('ngay_nhan');
    }

    public function test_khung_gio_trung(): void
    {
        $this->dangNhapAdmin();

        $suat = $this->taoKhungGio();

        $this->postJson(
            '/api/admin/suat-nhan',
            $this->duLieuKhungGio([
                'ngay_nhan' =>
                    $suat->ngay_nhan->format('Y-m-d'),
                'gio_bat_dau' => '10:00',
                'gio_ket_thuc' => '10:15'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('gio_bat_dau');
    }

    public function test_khung_gio_chong_lan(): void
    {
        $this->dangNhapAdmin();

        $suat = $this->taoKhungGio();

        $this->postJson(
            '/api/admin/suat-nhan',
            $this->duLieuKhungGio([
                'ngay_nhan' =>
                    $suat->ngay_nhan->format('Y-m-d'),
                'gio_bat_dau' => '10:05',
                'gio_ket_thuc' => '10:20'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('gio_bat_dau');
    }

    public function test_trang_thai_khung_gio_khong_hop_le(): void
    {
        $this->dangNhapAdmin();

        $suat = $this->taoKhungGio();

        $this->patchJson(
            '/api/admin/suat-nhan/' .
            $suat->id . '/trang-thai',
            ['trang_thai' => 'invalid']
        )->assertStatus(422)
         ->assertJsonValidationErrors('trang_thai');
    }

    public function test_khong_duoc_giam_suc_chua_duoi_so_don(): void
    {
        $this->dangNhapAdmin();

        $suat = $this->taoKhungGio([
            'so_don_toi_da' => 5,
            'so_don_da_dat' => 3
        ]);

        $this->putJson(
            '/api/admin/suat-nhan/' . $suat->id,
            $this->duLieuKhungGio([
                'ngay_nhan' =>
                    $suat->ngay_nhan->format('Y-m-d'),
                'so_don_toi_da' => 2
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors('so_don_toi_da');

        $this->assertDatabaseHas('suat_nhan', [
            'id' => $suat->id,
            'so_don_toi_da' => 5,
            'so_don_da_dat' => 3
        ]);
    }

    // ======================================
    // NHOM D - KIEM THU DU LIEU GET
    // ======================================

    public function test_tai_nguyen_khong_ton_tai(): void
    {
        $this->dangNhapAdmin();

        foreach ([
            'tai-khoan',
            'suat-nhan',
            'don-hang',
            'thanh-toan'
        ] as $api) {
            $this->getJson(
                '/api/admin/' . $api . '/999999999'
            )->assertNotFound();
        }
    }

    public function test_bao_cao_khoang_ngay_dao_nguoc(): void
    {
        $this->dangNhapAdmin();

        $this->getJson(
            '/api/admin/thong-ke?' .
            'tu_ngay=2026-12-10&den_ngay=2026-12-01'
        )->assertStatus(422);
    }

    public function test_bao_cao_vuot_366_ngay(): void
    {
        $this->dangNhapAdmin();

        $this->getJson(
            '/api/admin/thong-ke?' .
            'tu_ngay=2025-01-01&den_ngay=2026-12-31'
        )->assertStatus(422);
    }

    public function test_bao_cao_ngay_sai_dinh_dang(): void
    {
        $this->dangNhapAdmin();

        $this->getJson(
            '/api/admin/thong-ke?' .
            'tu_ngay=abc&den_ngay=2026-12-10'
        )->assertStatus(422);
    }

    public function test_bao_cao_thieu_ngay_ket_thuc(): void
    {
        $this->dangNhapAdmin();

        $this->getJson(
            '/api/admin/thong-ke?tu_ngay=2026-12-01'
        )->assertStatus(422);
    }

    public function test_bao_cao_khong_co_du_lieu(): void
    {
        $this->dangNhapAdmin();

        $this->getJson(
            '/api/admin/thong-ke?' .
            'tu_ngay=2000-01-01&den_ngay=2000-01-01'
        )->assertOk()
         ->assertJsonPath(
            'data.tong_quan.tong_doanh_thu',
            0
         )
         ->assertJsonPath(
            'data.tong_quan.tong_don_hang',
            0
         );
    }

    public function test_tim_kiem_khong_co_ket_qua(): void
    {
        $this->dangNhapAdmin();

        $tuKhoa = (string) Str::uuid();

        foreach (['don-hang', 'thanh-toan'] as $api) {
            $this->getJson(
                '/api/admin/' . $api .
                '?tu_khoa=' . $tuKhoa
            )->assertOk()
             ->assertJsonCount(0, 'data.data');
        }
    }

    public function test_phan_trang_api_quan_tri(): void
    {
        $this->dangNhapAdmin();

        foreach ([
            'tai-khoan',
            'suat-nhan',
            'don-hang',
            'thanh-toan'
        ] as $api) {
            $response = $this->getJson(
                '/api/admin/' . $api .
                '?moi_trang=1&page=1'
            );

            $response->assertOk()
                ->assertJsonPath('data.per_page', 1)
                ->assertJsonPath('data.current_page', 1);

            $rows = $response->json('data.data');

            $this->assertIsArray($rows);
            $this->assertLessThanOrEqual(
                1,
                count($rows)
            );
        }
    }

    // ======================================
    // NHOM E - NGHIEP VU HOP LE
    // ======================================

    public function test_tao_tai_khoan_hop_le(): void
    {
        $this->dangNhapAdmin();

        $duLieu = $this->duLieuTaiKhoan();

        $response = $this->postJson(
            '/api/admin/tai-khoan',
            $duLieu
        );

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath(
                'data.email',
                $duLieu['email']
            );

        $user = NguoiDung::where(
            'email',
            $duLieu['email']
        )->firstOrFail();

        $this->assertTrue(
            Hash::check(
                $duLieu['mat_khau'],
                $user->mat_khau
            )
        );

        $this->assertArrayNotHasKey(
            'mat_khau',
            $response->json('data')
        );
    }

    public function test_khoa_va_mo_khoa_tai_khoan(): void
    {
        $this->dangNhapAdmin();

        $user = $this->taoTaiKhoan();

        $url = '/api/admin/tai-khoan/' .
            $user->id . '/trang-thai';

        $this->patchJson($url, [
            'trang_thai' => 'bi_khoa'
        ])->assertOk()
          ->assertJsonPath(
              'data.trang_thai',
              'bi_khoa'
          );

        $this->assertDatabaseHas('nguoi_dung', [
            'id' => $user->id,
            'trang_thai' => 'bi_khoa'
        ]);

        $this->patchJson($url, [
            'trang_thai' => 'hoat_dong'
        ])->assertOk();

        $this->assertDatabaseHas('nguoi_dung', [
            'id' => $user->id,
            'trang_thai' => 'hoat_dong'
        ]);
    }

    public function test_tao_khung_gio_hop_le(): void
    {
        $this->dangNhapAdmin();

        $duLieu = $this->duLieuKhungGio();

        $response = $this->postJson(
            '/api/admin/suat-nhan',
            $duLieu
        );

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.so_don_da_dat', 0)
            ->assertJsonPath('data.so_don_toi_da', 5)
            ->assertJsonPath('data.co_the_dat', true);

        $this->assertDatabaseHas('suat_nhan', [
            'id' => $response->json('data.id'),
            'ngay_nhan' => $duLieu['ngay_nhan'],
            'so_don_toi_da' => 5
        ]);
    }

    public function test_dong_va_mo_khung_gio(): void
    {
        $this->dangNhapAdmin();

        $suat = $this->taoKhungGio();

        $url = '/api/admin/suat-nhan/' .
            $suat->id . '/trang-thai';

        $this->patchJson($url, [
            'trang_thai' => 'dong'
        ])->assertOk()
          ->assertJsonPath('data.co_the_dat', false);

        $this->assertDatabaseHas('suat_nhan', [
            'id' => $suat->id,
            'trang_thai' => 'dong'
        ]);

        $this->patchJson($url, [
            'trang_thai' => 'mo'
        ])->assertOk()
          ->assertJsonPath('data.co_the_dat', true);
    }

    public function test_dashboard_khop_du_lieu_database(): void
    {
        $this->dangNhapAdmin();

        $this->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonPath(
                'data.tong_don_hang',
                DonHang::count()
            )
            ->assertJsonPath(
                'data.tong_tai_khoan',
                NguoiDung::count()
            )
            ->assertJsonPath(
                'data.tong_doanh_thu',
                (int) ThanhToan::where(
                    'trang_thai',
                    'thanh_cong'
                )->sum('so_tien')
            );
    }

    public function test_api_tai_khoan_khong_lo_mat_khau(): void
    {
        $this->dangNhapAdmin();

        $user = $this->taoTaiKhoan();

        $response = $this->getJson(
            '/api/admin/tai-khoan/' . $user->id
        )->assertOk();

        $data = $response->json('data');

        $this->assertArrayNotHasKey('mat_khau', $data);
        $this->assertArrayNotHasKey('password', $data);
        $this->assertArrayNotHasKey('remember_token', $data);
    }
    public function test_rs_admin_thu_cong_phan_quyen(): void
    {
        $url = '/quan-tri/thu-cong/khung-gio';
        $this->get($url)->assertRedirect('/dang-nhap.html');
        $this->actingAs($this->taoTaiKhoan('customer'));
        $this->get($url)->assertForbidden();
        $this->post($url.'/them', [])->assertForbidden();
    }

    public function test_rs_admin_thu_cong_hien_thi(): void
    {
        $this->dangNhapAdmin();
        foreach (['khung-gio', 'don-hang', 'thong-ke'] as $muc) {
            $this->get('/quan-tri/thu-cong/'.$muc)->assertOk()
                ->assertSee('Quản trị thủ công');
        }
    }

    public function test_rs_admin_thu_cong_tao_khung_gio(): void
    {
        $this->dangNhapAdmin();
        $duLieu = $this->duLieuKhungGio();
        $this->post('/quan-tri/thu-cong/khung-gio/them', $duLieu)
            ->assertStatus(303)->assertSessionHas('thong_bao');
        $this->assertDatabaseHas('suat_nhan', [
            'ngay_nhan' => $duLieu['ngay_nhan'],
            'so_don_toi_da' => 5,
        ]);
    }
}