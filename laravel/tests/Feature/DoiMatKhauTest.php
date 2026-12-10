<?php

namespace Tests\Feature;

use App\Models\NguoiDung;
use App\Models\VaiTro;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class DoiMatKhauTest extends TestCase
{
    private bool $daMoGiaoDich = false;

    private const API = '/api/doi-mat-khau';

    private const MAT_KHAU_CU = 'CampusOld2026!';

    private const MAT_KHAU_MOI = 'CampusNew2026!';

    protected function setUp(): void
    {
        parent::setUp();

        // Bao ve database nghiep vu
        if (
            !app()->environment('testing')
            || DB::connection()->getDatabaseName()
                !== 'campusbite_c7_test'
            || DB::selectOne('SELECT DATABASE() as db')->db
                !== 'campusbite_c7_test'
        ) {
            throw new \RuntimeException(
                'Chi duoc kiem thu tren campusbite_c7_test.'
            );
        }

        DB::beginTransaction();

        $this->daMoGiaoDich = true;
    }

    protected function tearDown(): void
    {
        if ($this->daMoGiaoDich) {
            while (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
        }

        parent::tearDown();
    }

    // Tao tai khoan gia lap rieng cho moi bai test
    private function taoTaiKhoan(
        string $vaiTro = 'customer',
        string $trangThai = 'hoat_dong'
    ): NguoiDung {
        $role = VaiTro::where(
            'ma_vai_tro',
            $vaiTro
        )->firstOrFail();

        $user = new NguoiDung();

        $user->ho_ten = 'Test HT03 ' . $vaiTro;

        $user->email =
            Str::uuid() . '@example.test';

        $user->so_dien_thoai =
            '09' . random_int(10000000, 99999999);

        $user->mat_khau = Hash::make(
            self::MAT_KHAU_CU
        );

        $user->vai_tro_id = $role->id;

        $user->trang_thai = $trangThai;

        $user->save();

        return $user;
    }

    private function payload(
        array $thayDoi = []
    ): array {
        return array_merge([
            'current_password' => self::MAT_KHAU_CU,

            'password' => self::MAT_KHAU_MOI,

            'password_confirmation' =>
                self::MAT_KHAU_MOI
        ], $thayDoi);
    }

    private function kiemTraMatKhauCu(
        NguoiDung $user
    ): void {
        $this->assertTrue(
            Hash::check(
                self::MAT_KHAU_CU,
                $user->fresh()->mat_khau
            )
        );
    }

    private function doiMatKhauTheoVaiTro(
        string $vaiTro
    ): void {
        $user = $this->taoTaiKhoan($vaiTro);

        $this->actingAs($user, 'web');

        $this->postJson(
            self::API,
            $this->payload()
        )->assertOk()
         ->assertJsonPath('success', true);

        $hash = $user->fresh()->mat_khau;

        $this->assertTrue(
            Hash::check(
                self::MAT_KHAU_MOI,
                $hash
            )
        );

        $this->assertFalse(
            Hash::check(
                self::MAT_KHAU_CU,
                $hash
            )
        );

        $this->assertNotSame(
            self::MAT_KHAU_MOI,
            $hash
        );

        $this->assertGuest('web');
    }

    // MK01 - Customer doi mat khau
    public function test_customer_doi_mat_khau(): void
    {
        $this->doiMatKhauTheoVaiTro('customer');
    }

    // MK02 - Kitchen doi mat khau
    public function test_kitchen_doi_mat_khau(): void
    {
        $this->doiMatKhauTheoVaiTro('kitchen');
    }

    // MK03 - Admin doi mat khau
    public function test_admin_doi_mat_khau(): void
    {
        $this->doiMatKhauTheoVaiTro('admin');
    }

    // MK04 - Sai mat khau hien tai
    public function test_sai_mat_khau_hien_tai(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user, 'web');

        $this->postJson(
            self::API,
            $this->payload([
                'current_password' => 'WrongPassword2026!'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'current_password'
         ]);

        $this->kiemTraMatKhauCu($user);
    }

    // MK05 - Mat khau moi qua ngan
    public function test_mat_khau_moi_qua_ngan(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user, 'web');

        $this->postJson(
            self::API,
            $this->payload([
                'password' => '123',

                'password_confirmation' => '123'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'password'
         ]);

        $this->kiemTraMatKhauCu($user);
    }

    // MK06 - Xac nhan khong khop
    public function test_xac_nhan_khong_khop(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user, 'web');

        $this->postJson(
            self::API,
            $this->payload([
                'password_confirmation' =>
                    'DifferentPassword2026!'
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'password'
         ]);

        $this->kiemTraMatKhauCu($user);
    }

    // MK07 - Mat khau moi trung mat khau cu
    public function test_mat_khau_moi_trung_mat_khau_cu(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user, 'web');

        $this->postJson(
            self::API,
            $this->payload([
                'password' => self::MAT_KHAU_CU,

                'password_confirmation' =>
                    self::MAT_KHAU_CU
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'password'
         ]);

        $this->kiemTraMatKhauCu($user);
    }

    // MK08 - Guest khong duoc doi mat khau
    public function test_guest_khong_duoc_doi_mat_khau(): void
    {
        $this->postJson(
            self::API,
            $this->payload()
        )->assertUnauthorized();
    }

    // MK09 - Tai khoan bi khoa
    public function test_tai_khoan_bi_khoa(): void
    {
        $user = $this->taoTaiKhoan(
            'customer',
            'bi_khoa'
        );

        $this->actingAs($user, 'web');

        $this->postJson(
            self::API,
            $this->payload()
        )->assertUnauthorized();

        $this->assertGuest('web');

        $this->kiemTraMatKhauCu($user);
    }

    // MK10 - Mat khau vuot qua 72 byte
    public function test_mat_khau_vuot_72_byte(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user, 'web');

        $matKhau = str_repeat('á', 40);

        $this->postJson(
            self::API,
            $this->payload([
                'password' => $matKhau,

                'password_confirmation' =>
                    $matKhau
            ])
        )->assertStatus(422)
         ->assertJsonValidationErrors([
             'password'
         ]);

        $this->kiemTraMatKhauCu($user);
    }

    // MK11 - Khong duoc sua mat khau nguoi khac
    public function test_khong_duoc_doi_mat_khau_nguoi_khac(): void
    {
        $user = $this->taoTaiKhoan();

        $nguoiKhac = $this->taoTaiKhoan();

        $hashBanDau = $nguoiKhac->mat_khau;

        $this->actingAs($user, 'web');

        $this->postJson(
            self::API,
            $this->payload([
                'id' => $nguoiKhac->id,

                'nguoi_dung_id' =>
                    $nguoiKhac->id
            ])
        )->assertOk();

        $this->assertSame(
            $hashBanDau,
            $nguoiKhac->fresh()->mat_khau
        );

        $this->assertTrue(
            Hash::check(
                self::MAT_KHAU_MOI,
                $user->fresh()->mat_khau
            )
        );
    }

    // MK12 - Dang nhap sau khi doi mat khau
    public function test_dang_nhap_sau_khi_doi_mat_khau(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user, 'web');

        $this->postJson(
            self::API,
            $this->payload()
        )->assertOk();

        $this->assertGuest('web');

        // Mat khau cu bi tu choi
        $this->postJson('/api/dang-nhap', [
            'email' => $user->email,

            'password' => self::MAT_KHAU_CU
        ])->assertUnauthorized();

        // Mat khau moi dang nhap thanh cong
        $this->postJson('/api/dang-nhap', [
            'email' => $user->email,

            'password' => self::MAT_KHAU_MOI
        ])->assertOk()
          ->assertJsonPath('success', true);

        $this->assertAuthenticatedAs(
            $user->fresh(),
            'web'
        );
    }

    // MK13 - Guest khong duoc vao trang doi mat khau
    public function test_guest_bi_chuyen_ve_dang_nhap(): void
    {
        $this->get('/doi-mat-khau.html')
            ->assertRedirect('/dang-nhap.html');
    }

    // MK14 - Nguoi dung duoc mo trang doi mat khau
    public function test_nguoi_dung_duoc_mo_trang_doi_mat_khau(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user, 'web');

        $this->get('/doi-mat-khau.html')
            ->assertOk()
            ->assertSee('Đổi mật khẩu')
            ->assertSee('current_password')
            ->assertSee('password_confirmation');
    }

    // MK15 - Tai khoan bi khoa khong duoc mo trang
    public function test_tai_khoan_bi_khoa_khong_duoc_mo_trang(): void
    {
        $user = $this->taoTaiKhoan(
            'customer',
            'bi_khoa'
        );

        $this->actingAs($user, 'web');

        $this->get('/doi-mat-khau.html')
            ->assertStatus(303)
            ->assertRedirect('/dang-nhap.html');

        $this->assertGuest('web');
    }
}
