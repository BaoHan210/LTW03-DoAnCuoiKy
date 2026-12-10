<?php

namespace Tests\Feature;

use App\Models\NguoiDung;
use App\Models\VaiTro;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthWebTest extends TestCase
{
    private int $transactionLevel;

    private const MAT_KHAU = 'CampusBiteTest2026!';
    private const MAT_KHAU_MOI = 'CampusBiteNew2026!';

    protected function setUp(): void
    {
        parent::setUp();

        if (
            !app()->environment('testing')
            || DB::connection()->getDatabaseName()
                !== 'campusbite_c7_test'
            || DB::selectOne('SELECT DATABASE() as db')->db
                !== 'campusbite_c7_test'
        ) {
            throw new \RuntimeException(
                'Sai database kiem thu.'
            );
        }

        $this->transactionLevel = DB::transactionLevel();

        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (isset($this->transactionLevel)) {
            while (
                DB::transactionLevel()
                > $this->transactionLevel
            ) {
                DB::rollBack();
            }
        }

        parent::tearDown();
    }

    private function taoNguoiDung(
        string $vaiTro = 'customer',
        string $trangThai = 'hoat_dong'
    ): NguoiDung {
        $role = VaiTro::where(
            'ma_vai_tro',
            $vaiTro
        )->firstOrFail();

        $user = new NguoiDung();

        $user->ho_ten = 'HT04 Auth Test';

        $user->email =
            Str::uuid() . '@campusbite.test';

        $user->so_dien_thoai =
            '090' . random_int(1000000, 9999999);

        $user->mat_khau = Hash::make(
            self::MAT_KHAU
        );

        $user->vai_tro_id = $role->id;

        $user->trang_thai = $trangThai;

        $user->save();

        return $user;
    }

    private function duLieuDangKy(): array
    {
        return [
            'full_name' => 'HT04 Register Test',

            'email' =>
                Str::uuid() . '@campusbite.test',

            'phone' =>
                '090' . random_int(1000000, 9999999),

            'password' => self::MAT_KHAU,

            'confirm_password' => self::MAT_KHAU,

            'terms' => 'agree'
        ];
    }

    // AW01 - Trang dang nhap co form HTML
    public function test_form_dang_nhap(): void
    {
        $this->get('/dang-nhap.html')
            ->assertOk()
            ->assertSee('/web/dang-nhap', false)
            ->assertSee('name="_token"', false);
    }

    // AW02 - Trang dang ky co form HTML
    public function test_form_dang_ky(): void
    {
        $this->get('/dang-ky.html')
            ->assertOk()
            ->assertSee('/web/dang-ky', false)
            ->assertSee('name="_token"', false);
    }

    // AW03 - Dang ky thanh cong
    public function test_dang_ky_thanh_cong(): void
    {
        $data = $this->duLieuDangKy();

        $this->post('/web/dang-ky', $data)
            ->assertStatus(303)
            ->assertRedirect('/dang-nhap.html')
            ->assertSessionHas('thong_bao');

        $user = NguoiDung::where(
            'email',
            $data['email']
        )->firstOrFail();

        $this->assertSame(
            'customer',
            $user->vaiTro->ma_vai_tro
        );

        $this->assertTrue(
            Hash::check(
                self::MAT_KHAU,
                $user->mat_khau
            )
        );

        $this->assertNotSame(
            self::MAT_KHAU,
            $user->mat_khau
        );
    }

    // AW04 - Dang ky sai du lieu
    public function test_dang_ky_sai_du_lieu(): void
    {
        $data = $this->duLieuDangKy();

        $data['confirm_password'] = 'KhongKhop123!';

        $this->post('/web/dang-ky', $data)
            ->assertStatus(303)
            ->assertRedirect('/dang-ky.html')
            ->assertSessionHasErrors(
                'confirm_password'
            );

        $this->assertSame(
            $data['email'],
            session()->get('_old_input.email')
        );

        $this->assertArrayNotHasKey(
            'password',
            session()->get('_old_input', [])
        );

        $this->assertArrayNotHasKey(
            'confirm_password',
            session()->get('_old_input', [])
        );

        $this->assertDatabaseMissing(
            'nguoi_dung',
            ['email' => $data['email']]
        );
    }

    // AW05 - Email da ton tai
    public function test_email_da_ton_tai(): void
    {
        $user = $this->taoNguoiDung();

        $data = $this->duLieuDangKy();

        $data['email'] = $user->email;

        $this->post('/web/dang-ky', $data)
            ->assertStatus(303)
            ->assertSessionHasErrors('email');

        $this->assertSame(
            1,
            NguoiDung::where(
                'email',
                $user->email
            )->count()
        );
    }

    // AW06 - Customer dang nhap
    public function test_customer_dang_nhap(): void
    {
        $user = $this->taoNguoiDung();

        $this->post('/web/dang-nhap', [
            'email' => $user->email,
            'password' => self::MAT_KHAU
        ])
            ->assertStatus(303)
            ->assertRedirect('/danh-sach.html')
            ->assertSessionHas('thong_bao');

        $this->assertAuthenticatedAs($user);
    }

    // AW07 - Kitchen dang nhap
    public function test_kitchen_dang_nhap(): void
    {
        $user = $this->taoNguoiDung('kitchen');

        $this->post('/web/dang-nhap', [
            'email' => $user->email,
            'password' => self::MAT_KHAU
        ])
            ->assertStatus(303)
            ->assertRedirect('/bep.html');

        $this->assertAuthenticatedAs($user);
    }

    // AW08 - Admin dang nhap
    public function test_admin_dang_nhap(): void
    {
        $user = $this->taoNguoiDung('admin');

        $this->post('/web/dang-nhap', [
            'email' => $user->email,
            'password' => self::MAT_KHAU
        ])
            ->assertStatus(303)
            ->assertRedirect('/quan-tri/index.html');

        $this->assertAuthenticatedAs($user);
    }

    // AW09 - Mat khau sai
    public function test_dang_nhap_sai_mat_khau(): void
    {
        $user = $this->taoNguoiDung();

        $this->post('/web/dang-nhap', [
            'email' => $user->email,
            'password' => 'SaiMatKhau2026!'
        ])
            ->assertStatus(303)
            ->assertRedirect('/dang-nhap.html')
            ->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->assertArrayNotHasKey(
            'password',
            session()->get('_old_input', [])
        );
    }

    // AW10 - Tai khoan bi khoa
    public function test_tai_khoan_bi_khoa(): void
    {
        $user = $this->taoNguoiDung(
            'customer',
            'bi_khoa'
        );

        $this->post('/web/dang-nhap', [
            'email' => $user->email,
            'password' => self::MAT_KHAU
        ])
            ->assertStatus(303)
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    // AW11 - Dang xuat bang POST
    public function test_dang_xuat(): void
    {
        $user = $this->taoNguoiDung();

        $this->actingAs($user)
            ->post('/web/dang-xuat')
            ->assertStatus(303)
            ->assertRedirect('/dang-nhap.html')
            ->assertSessionHas('thong_bao');

        $this->assertGuest();
    }

    // AW12 - Khong dang xuat bang GET
    public function test_khong_dang_xuat_bang_get(): void
    {
        $user = $this->taoNguoiDung();

        $this->actingAs($user)
            ->get('/web/dang-xuat')
            ->assertStatus(405);

        $this->assertAuthenticatedAs($user);
    }

    // AW13 - Guest khong duoc doi mat khau
    public function test_guest_khong_duoc_doi_mat_khau(): void
    {
        $this->post('/web/doi-mat-khau', [
            'current_password' => self::MAT_KHAU,
            'password' => self::MAT_KHAU_MOI,
            'password_confirmation' => self::MAT_KHAU_MOI
        ])
            ->assertStatus(303)
            ->assertRedirect('/dang-nhap.html');
    }

    // AW14 - Doi mat khau thanh cong
    public function test_doi_mat_khau_thanh_cong(): void
    {
        $user = $this->taoNguoiDung();

        $this->actingAs($user)
            ->post('/web/doi-mat-khau', [
                'current_password' => self::MAT_KHAU,
                'password' => self::MAT_KHAU_MOI,
                'password_confirmation' =>
                    self::MAT_KHAU_MOI
            ])
            ->assertStatus(303)
            ->assertRedirect('/dang-nhap.html')
            ->assertSessionHas('thong_bao');

        $this->assertGuest();

        $this->assertTrue(
            Hash::check(
                self::MAT_KHAU_MOI,
                $user->fresh()->mat_khau
            )
        );

        $this->assertFalse(
            Hash::check(
                self::MAT_KHAU,
                $user->fresh()->mat_khau
            )
        );
    }

    // AW15 - Doi mat khau sai mat khau hien tai
    public function test_doi_mat_khau_sai_mat_khau_cu(): void
    {
        $user = $this->taoNguoiDung();

        $this->actingAs($user)
            ->post('/web/doi-mat-khau', [
                'current_password' => 'SaiMatKhau123!',
                'password' => self::MAT_KHAU_MOI,
                'password_confirmation' =>
                    self::MAT_KHAU_MOI
            ])
            ->assertStatus(303)
            ->assertRedirect('/doi-mat-khau.html')
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(
            Hash::check(
                self::MAT_KHAU,
                $user->fresh()->mat_khau
            )
        );

        $this->assertAuthenticatedAs($user);
    }

    // AW16 - Hien thi Flash Message
    public function test_hien_thi_flash_message(): void
    {
        $this->withSession([
            'thong_bao' => 'HT04 Flash Test'
        ])
            ->get('/dang-nhap.html')
            ->assertOk()
            ->assertSee('HT04 Flash Test');
    }

    // AW17 - Khong tao lai tai khoan khi F5
    public function test_prg_khong_tao_trung_tai_khoan(): void
    {
        $data = $this->duLieuDangKy();

        $this->post('/web/dang-ky', $data)
            ->assertStatus(303)
            ->assertRedirect('/dang-nhap.html');

        $this->get('/dang-nhap.html')
            ->assertOk();

        $this->get('/dang-nhap.html')
            ->assertOk();

        $this->assertSame(
            1,
            NguoiDung::where(
                'email',
                $data['email']
            )->count()
        );
    }
}
