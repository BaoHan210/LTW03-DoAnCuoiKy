<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\NguoiDung;
use App\Models\VaiTro;
use App\Services\TaiKhoanService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SessionLifecycleTest extends TestCase
{
    private bool $transactionStarted = false;

    protected function setUp(): void
    {
        parent::setUp();

        if (
            !app()->environment('testing')
            || DB::connection()->getDatabaseName() !== 'campusbite_c7_test'
            || DB::selectOne('SELECT DATABASE() AS db')->db !== 'campusbite_c7_test'
        ) {
            throw new \RuntimeException('Sai database kiem thu.');
        }

        DB::beginTransaction();
        $this->transactionStarted = true;
    }

    protected function tearDown(): void
    {
        if ($this->transactionStarted) {
            while (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
        }

        parent::tearDown();
    }

    private function taoTaiKhoan(string $role = 'customer'): NguoiDung
    {
        $user = new NguoiDung();
        $user->ho_ten = 'HT07 Session Test';
        $user->email = Str::uuid().'@campusbite.test';
        $user->so_dien_thoai = '090'.random_int(1000000, 9999999);
        $user->mat_khau = Hash::make('TestSession2026!');
        $user->vai_tro_id = VaiTro::where('ma_vai_tro', $role)->firstOrFail()->id;
        $user->trang_thai = 'hoat_dong';
        $user->save();

        return $user->refresh();
    }

    public function test_dang_nhap_tao_lai_session(): void
    {
        $user = $this->taoTaiKhoan();

        $this->withSession(['kiem_thu' => true]);

        $oldId = session()->getId();

        $this->postJson('/api/dang-nhap', [
            'email' => $user->email,
            'password' => 'TestSession2026!'
        ])->assertOk()
          ->assertSessionHas('phien_ban_phien', $user->phien_ban_phien);

        $this->assertNotSame($oldId, session()->getId());
    }

    public function test_dang_xuat_huy_session_va_csrf(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user);
        session()->regenerateToken();

        $oldId = session()->getId();
        $oldToken = session()->token();

        $this->postJson('/api/dang-xuat')
            ->assertOk()
            ->assertSessionMissing('phien_ban_phien');

        $this->assertGuest();
        $this->assertNotSame($oldId, session()->getId());
        $this->assertNotSame($oldToken, session()->token());
    }

    public function test_phien_thieu_phien_ban_bi_tu_choi(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user);
        session()->forget('phien_ban_phien');

        $this->getJson('/api/nguoi-dung')
            ->assertUnauthorized();

        $this->assertGuest();
    }

    public function test_doi_mat_khau_thu_hoi_phien_cu(): void
    {
        $user = $this->taoTaiKhoan();
        $oldVersion = $user->phien_ban_phien;

        $this->actingAs($user)
            ->postJson('/api/doi-mat-khau', [
                'current_password' => 'TestSession2026!',
                'password' => 'NewSession2026!',
                'password_confirmation' => 'NewSession2026!'
            ])->assertOk();

        $this->assertGuest();

        $user->refresh();

        $this->assertNotSame($oldVersion, $user->phien_ban_phien);

        $this->actingAs($user)
            ->withSession(['phien_ban_phien' => $oldVersion])
            ->getJson('/api/nguoi-dung')
            ->assertUnauthorized();

        $this->assertGuest();
    }

    public function test_khoa_mo_khoa_khong_khoi_phuc_phien_cu(): void
    {
        $user = $this->taoTaiKhoan();
        $admin = $this->taoTaiKhoan('admin');
        $oldVersion = $user->phien_ban_phien;

        $service = app(TaiKhoanService::class);

        $service->capNhatTrangThai($user->id, 'bi_khoa', $admin->id);
        $lockedVersion = $user->fresh()->phien_ban_phien;

        $this->assertNotSame($oldVersion, $lockedVersion);

        $service->capNhatTrangThai($user->id, 'hoat_dong', $admin->id);

        $user->refresh();

        $this->assertNotSame($lockedVersion, $user->phien_ban_phien);

        $this->actingAs($user)
            ->withSession(['phien_ban_phien' => $oldVersion])
            ->getJson('/api/nguoi-dung')
            ->assertUnauthorized();

        $this->assertGuest();
    }

    public function test_phien_hop_le_duoc_truy_cap(): void
    {
        $user = $this->taoTaiKhoan();

        $this->actingAs($user)
            ->getJson('/api/nguoi-dung')
            ->assertOk()
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonMissingPath('data.phien_ban_phien');
    }

    public function test_admin_doi_mat_khau_thu_hoi_phien(): void
    {
        $user = $this->taoTaiKhoan();
        $admin = $this->taoTaiKhoan('admin');
        $oldVersion = $user->phien_ban_phien;

        $this->actingAs($admin)
            ->putJson('/api/admin/tai-khoan/'.$user->id, [
                'ho_ten' => $user->ho_ten,
                'email' => $user->email,
                'so_dien_thoai' => $user->so_dien_thoai,
                'vai_tro' => 'customer',
                'trang_thai' => 'hoat_dong',
                'mat_khau' => 'NewSession2026!'
            ])->assertOk();

        $user->refresh();

        $this->assertNotSame($oldVersion, $user->phien_ban_phien);
        $this->assertTrue(Hash::check(
            'NewSession2026!', $user->mat_khau
        ));

        $this->actingAs($user)
            ->withSession(['phien_ban_phien' => $oldVersion])
            ->getJson('/api/nguoi-dung')
            ->assertUnauthorized();

        $this->assertGuest();
    }

    public function test_admin_doi_vai_tro_thu_hoi_phien(): void
    {
        $user = $this->taoTaiKhoan();
        $admin = $this->taoTaiKhoan('admin');
        $oldVersion = $user->phien_ban_phien;

        $this->actingAs($admin)
            ->putJson('/api/admin/tai-khoan/'.$user->id, [
                'ho_ten' => $user->ho_ten,
                'email' => $user->email,
                'so_dien_thoai' => $user->so_dien_thoai,
                'vai_tro' => 'kitchen',
                'trang_thai' => 'hoat_dong'
            ])->assertOk();

        $user->refresh();

        $this->assertSame('kitchen', $user->vaiTro->ma_vai_tro);
        $this->assertNotSame($oldVersion, $user->phien_ban_phien);

        $this->actingAs($user)
            ->withSession(['phien_ban_phien' => $oldVersion])
            ->getJson('/api/bep/don-hang')
            ->assertUnauthorized();

        $this->assertGuest();
    }

    public function test_guest_khong_duoc_truy_cap_bep(): void
    {
        $this->getJson('/api/bep/don-hang')
            ->assertUnauthorized();

        $this->get('/bep.html')
            ->assertRedirect('/dang-nhap.html');
    }

    public function test_customer_va_admin_khong_co_quyen_bep(): void
    {
        foreach (['customer', 'admin'] as $role) {
            $user = $this->taoTaiKhoan($role);

            $this->actingAs($user)
                ->getJson('/api/bep/don-hang')
                ->assertForbidden();

            $this->get('/bep.html')
                ->assertForbidden();
        }
    }

    public function test_kitchen_duoc_truy_cap_bep(): void
    {
        $user = $this->taoTaiKhoan('kitchen');

        $this->actingAs($user)
            ->getJson('/api/bep/don-hang')
            ->assertOk();

        $this->get('/bep.html')
            ->assertOk();
    }

}
