<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\NguoiDung;
use App\Models\VaiTro;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Models\DonHang;
use App\Models\SuatNhan;
use Illuminate\Http\UploadedFile;
use App\Services\GioHangService;

class SecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->assertTrue(app()->environment('testing'));

        $this->assertSame(
            'campusbite_c7_test',
            DB::connection()->getDatabaseName()
        );

        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }

        parent::tearDown();
    }

    private function taoTaiKhoan(
        string $vaiTro = 'customer',
        string $trangThai = 'hoat_dong'
    ): NguoiDung
    {
        $role = VaiTro::where(
            'ma_vai_tro',
            $vaiTro
        )->firstOrFail();

        $user = new NguoiDung();

        $user->ho_ten = 'Tai khoan kiem thu C7';
        $user->email = Str::uuid() . '@example.com';
        $user->so_dien_thoai = '0900000009';
        $user->mat_khau = Hash::make('CampusTest2026!');
        $user->vai_tro_id = $role->id;
        $user->trang_thai = $trangThai;

        $user->save();

        return $user;
    }

    // 01. Kiem tra database rieng
    public function test_database_kiem_thu_duoc_tach_rieng(): void
    {
        $this->assertSame(
            'campusbite_c7_test',
            DB::selectOne('SELECT DATABASE() AS db_name')->db_name
        );
    }

    // 02. Dang nhap sai mat khau
    public function test_dang_nhap_sai_mat_khau(): void
    {
        $user = $this->taoTaiKhoan();

        $this->postJson('/api/dang-nhap', [
            'email' => $user->email,
            'password' => 'MatKhauSai2026!'
        ])->assertStatus(401)
          ->assertJson(['success' => false]);

        $this->assertGuest();
    }

    // 03. Khach chua dang nhap
    public function test_guest_khong_duoc_quan_tri(): void
    {
        $this->getJson('/api/admin/danh-muc')
            ->assertStatus(401)
            ->assertJson(['success' => false]);
    }

    // 04. Customer khong co quyen admin
    public function test_customer_khong_duoc_quan_tri(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user)
            ->getJson('/api/admin/danh-muc')
            ->assertStatus(403)
            ->assertJson(['success' => false]);
    }

    // 05. Admin co quyen quan tri
    public function test_admin_duoc_quan_tri(): void
    {
        $user = $this->taoTaiKhoan('admin');

        $this->actingAs($user)
            ->getJson('/api/admin/danh-muc')
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    // 06. Nhan vien bep khong co quyen admin
    public function test_kitchen_khong_duoc_quan_tri(): void
    {
        $user = $this->taoTaiKhoan('kitchen');

        $this->actingAs($user)
            ->getJson('/api/admin/danh-muc')
            ->assertStatus(403);
    }

    // 07. Khach chua dang nhap khong duoc dat hang
    public function test_guest_khong_duoc_dat_hang(): void
    {
        $this->postJson('/api/don-hang', [])
            ->assertStatus(401);
    }

    // 08. Admin khong duoc dat hang voi vai tro customer
    public function test_admin_khong_duoc_dat_hang(): void
    {
        $user = $this->taoTaiKhoan('admin');

        $this->actingAs($user)
            ->postJson('/api/don-hang', [])
            ->assertStatus(403);
    }

    // 09. Mat khau duoc bam
    public function test_mat_khau_duoc_bam(): void
    {
        $user = $this->taoTaiKhoan();

        $this->assertNotSame(
            'CampusTest2026!',
            $user->mat_khau
        );

        $this->assertTrue(
            Hash::check(
                'CampusTest2026!',
                $user->mat_khau
            )
        );
    }

    // 10. API khong tra ve thong tin mat khau
    public function test_api_khong_lo_mat_khau(): void
    {
        $user = $this->taoTaiKhoan();

        $response = $this->actingAs($user)
            ->getJson('/api/nguoi-dung');

        $response->assertOk();

        $data = $response->json('data');

        $this->assertArrayNotHasKey('mat_khau', $data);
        $this->assertArrayNotHasKey('password', $data);
        $this->assertArrayNotHasKey('remember_token', $data);
    }

    // 11. Dang xuat huy phien xac thuc
    public function test_dang_xuat_huy_phien(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user)
            ->postJson('/api/dang-xuat')
            ->assertOk();

        $this->assertGuest();

        $this->getJson('/api/nguoi-dung')
            ->assertStatus(401);
    }

    // 12. Tu choi so luong mon khong hop le
    public function test_tu_choi_so_luong_khong_hop_le(): void
    {
        $monId = DB::table('mon')->value('id');

        $this->assertNotNull($monId);

        $this->postJson('/api/gio-hang', [
            'mon_id' => $monId,
            'so_luong' => 0
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['so_luong']);
    }

    // 13. Tu choi email sai dinh dang
    public function test_tu_choi_email_khong_hop_le(): void
    {
        $this->postJson('/api/dang-nhap', [
            'email' => 'email-khong-hop-le',
            'password' => 'CampusTest2026!'
        ])->assertStatus(422)
          ->assertJsonValidationErrors(['email']);
    }
        // Tao don hang mau trong database kiem thu
    private function taoDonMau(NguoiDung $user): DonHang
    {
        $suat = SuatNhan::firstOrFail();

        return DonHang::create([
            'ma_don' => 'CB-TEST-' . Str::upper(Str::random(12)),
            'nguoi_dung_id' => $user->id,
            'suat_nhan_id' => $suat->id,
            'hinh_thuc_nhan' => 'tai_quay',
            'vi_tri_giao' => null,
            'ghi_chu' => 'Don hang kiem thu C7',
            'tong_tien' => 35000,
            'phuong_thuc_thanh_toan' => 'tien_mat',
            'trang_thai_thanh_toan' => 'chua_thanh_toan',
            'han_thanh_toan' => null,
            'trang_thai' => 'moi'
        ]);
    }

    // 14. Chu so huu duoc xem don hang
    public function test_chu_so_huu_duoc_xem_don(): void
    {
        $user = $this->taoTaiKhoan();
        $don = $this->taoDonMau($user);

        $this->actingAs($user)
            ->getJson('/api/don-hang/' . $don->id)
            ->assertOk()
            ->assertJsonPath('data.id', $don->id);
    }

    // 15. Kiem tra cach ly du lieu don hang
    public function test_cach_ly_du_lieu_don_hang(): void
    {
        $chuSoHuu = $this->taoTaiKhoan();
        $khachKhac = $this->taoTaiKhoan();
        $don = $this->taoDonMau($chuSoHuu);

        $this->actingAs($khachKhac)
            ->getJson('/api/don-hang/' . $don->id)
            ->assertNotFound();
    }

    // 16. Danh sach chi chua don cua minh
    public function test_danh_sach_don_cua_toi(): void
    {
        $user = $this->taoTaiKhoan();
        $khachKhac = $this->taoTaiKhoan();

        $donCuaToi = $this->taoDonMau($user);
        $this->taoDonMau($khachKhac);

        $this->actingAs($user)
            ->getJson('/api/don-hang-cua-toi')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $donCuaToi->id);
    }

    // 17. Tu choi upload tep van ban
    public function test_tu_choi_upload_tep_van_ban(): void
    {
        $admin = $this->taoTaiKhoan('admin');
        $monId = DB::table('mon')->value('id');

        $this->assertNotNull($monId);

        $tep = UploadedFile::fake()->create(
            'kiem-thu.txt',
            10,
            'text/plain'
        );

        $this->actingAs($admin)
            ->postJson(
                '/api/admin/mon-an/' . $monId . '/hinh-anh',
                ['hinh_anh' => $tep]
            )
            ->assertStatus(422)
            ->assertJsonValidationErrors('hinh_anh');
    }

    // 18. Tu choi anh vuot qua 2 MB
    public function test_tu_choi_anh_qua_dung_luong(): void
    {
        $admin = $this->taoTaiKhoan('admin');
        $monId = DB::table('mon')->value('id');

        $this->assertNotNull($monId);

        $anh = UploadedFile::fake()->create(
            'kiem-thu.jpg',
            3072,
            'image/jpeg'
        );

        $this->actingAs($admin)
            ->postJson(
                '/api/admin/mon-an/' . $monId . '/hinh-anh',
                ['hinh_anh' => $anh]
            )
            ->assertStatus(422)
            ->assertJsonValidationErrors('hinh_anh');
    }

    // 19. Gia tien duoc tinh tu CSDL
    public function test_gia_tien_tinh_tu_csdl(): void
    {
        $mon = \App\Models\Mon::where(
            'tinh_trang',
            'dang_kinh_doanh'
        )->whereHas('danhMuc', function ($query) {
            $query->where('hoat_dong', true);
        })->doesntHave('nhomTuyChon')->first();

        $this->assertNotNull(
            $mon,
            'Can mon mau khong co nhom tuy chon.'
        );

        $service = app(GioHangService::class);

        $ketQua = $service->tinhDong([
            'id' => (string) Str::uuid(),
            'mon_id' => $mon->id,
            'so_luong' => 2,
            'tuy_chon' => [],
            'ghi_chu' => '',
            'gia' => 1
        ]);

        $this->assertSame(
            (int) $mon->gia,
            $ketQua['don_gia']
        );

        $this->assertSame(
            (int) $mon->gia * 2,
            $ketQua['thanh_tien']
        );
    }
}