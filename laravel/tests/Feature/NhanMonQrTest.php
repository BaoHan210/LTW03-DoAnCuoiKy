<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\NguoiDung;
use App\Models\VaiTro;
use App\Models\DonHang;
use App\Services\MaNhanMonService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class NhanMonQrTest extends TestCase
{
    private bool $transactionStarted = false;

    private const TRA_CUU =
        '/api/bep/qr-nhan-mon/tra-cuu';

    private const XAC_NHAN =
        '/api/bep/qr-nhan-mon/xac-nhan';

    protected function setUp(): void
    {
        parent::setUp();

        if (
            !app()->environment('testing')
            || DB::connection()->getDatabaseName()
                !== 'campusbite_c7_test'
            || DB::selectOne('SELECT DATABASE() AS db')->db
                !== 'campusbite_c7_test'
        ) {
            throw new \RuntimeException(
                'Sai database kiem thu.'
            );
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

    private function taoTaiKhoan(
        string $role
    ): NguoiDung {
        $user = new NguoiDung();

        $user->ho_ten = 'QR Test';
        $user->email = Str::uuid().'@campusbite.test';
        $user->so_dien_thoai =
            '090'.random_int(1000000, 9999999);
        $user->mat_khau = Hash::make('QRTest2026!');
        $user->vai_tro_id = VaiTro::where(
            'ma_vai_tro', $role
        )->firstOrFail()->id;
        $user->trang_thai = 'hoat_dong';

        $user->save();

        return $user->refresh();
    }

    private function taoDon(
        string $trangThai = 'san_sang',
        string $thanhToan = 'chua_thanh_toan',
        ?NguoiDung $khach = null
    ): DonHang {
        $khach ??= $this->taoTaiKhoan('customer');

        $suat = DB::table('suat_nhan')->first();

        $this->assertNotNull($suat);

        return DonHang::create([
            'ma_don' => 'QR-'.Str::uuid(),
            'nguoi_dung_id' => $khach->id,
            'suat_nhan_id' => $suat->id,
            'hinh_thuc_nhan' => 'tai_quay',
            'tong_tien' => 35000,
            'phuong_thuc_thanh_toan' => 'tien_mat',
            'trang_thai_thanh_toan' => $thanhToan,
            'trang_thai' => $trangThai,
            'ghi_chu' => 'QR fixture'
        ]);
    }

    private function ma(DonHang $don): string
    {
        return app(MaNhanMonService::class)
            ->taoMa($don);
    }

    private function dangNhapBep(): void
    {
        $this->actingAs(
            $this->taoTaiKhoan('kitchen')
        );
    }

    public function test_qr01_tao_va_xac_minh_ma(): void
    {
        $don = $this->taoDon();
        $service = app(MaNhanMonService::class);
        $ma = $service->taoMa($don);

        $this->assertMatchesRegularExpression(
            '/^CB1\.[0-9]+\.[a-f0-9]{64}$/',
            $ma
        );

        $this->assertTrue(
            $service->xacMinhMa($ma, $don)
        );

        $this->assertFalse(
            $service->xacMinhMa($ma.'sai', $don)
        );

        $this->assertStringContainsString(
            '<svg',
            $service->taoAnhQr($don)
        );
    }

    public function test_qr02_tra_cuu_hop_le(): void
    {
        $don = $this->taoDon();
        $this->dangNhapBep();

        $this->postJson(self::TRA_CUU, [
            'ma_qr' => $this->ma($don)
        ])->assertOk()
          ->assertJsonPath('success', true)
          ->assertJsonPath('data.id', $don->id)
          ->assertJsonPath('data.tong_tien', 35000);

        $this->assertSame(
            'san_sang', $don->fresh()->trang_thai
        );
    }

    public function test_qr03_tu_choi_chu_ky_sai(): void
    {
        $don = $this->taoDon();
        $this->dangNhapBep();

        $ma = $this->ma($don);
        $cuoi = substr($ma, -1);

        $maSai = substr($ma, 0, -1)
            . ($cuoi === 'a' ? 'b' : 'a');

        foreach ([self::TRA_CUU, self::XAC_NHAN] as $url) {
            $this->postJson($url, [
                'ma_qr' => $maSai
            ])->assertUnprocessable();
        }

        $this->assertSame(
            'san_sang', $don->fresh()->trang_thai
        );
    }

    public function test_qr04_tu_choi_ma_sai_dinh_dang(): void
    {
        $this->dangNhapBep();

        foreach ([self::TRA_CUU, self::XAC_NHAN] as $url) {
            $this->postJson($url, [
                'ma_qr' => 'INVALID-QR'
            ])->assertUnprocessable();
        }
    }

    public function test_qr05_don_chua_san_sang(): void
    {
        $don = $this->taoDon('moi');
        $this->dangNhapBep();

        foreach ([self::TRA_CUU, self::XAC_NHAN] as $url) {
            $this->postJson($url, [
                'ma_qr' => $this->ma($don)
            ])->assertUnprocessable();
        }
    }

    public function test_qr06_guest_bi_chan(): void
    {
        $don = $this->taoDon();

        foreach ([self::TRA_CUU, self::XAC_NHAN] as $url) {
            $this->postJson($url, [
                'ma_qr' => $this->ma($don)
            ])->assertUnauthorized();
        }
    }

    public function test_qr07_sai_vai_tro_bi_chan(): void
    {
        $don = $this->taoDon();

        foreach (['customer', 'admin'] as $role) {
            $this->actingAs(
                $this->taoTaiKhoan($role)
            );

            foreach ([self::TRA_CUU, self::XAC_NHAN] as $url) {
                $this->postJson($url, [
                    'ma_qr' => $this->ma($don)
                ])->assertForbidden();
            }
        }
    }

    public function test_qr08_chua_thu_tien_khong_giao_mon(): void
    {
        $don = $this->taoDon();
        $this->dangNhapBep();

        $this->postJson(self::XAC_NHAN, [
            'ma_qr' => $this->ma($don)
        ])->assertUnprocessable();

        $this->assertSame(
            'san_sang',
            $don->fresh()->trang_thai
        );

        $this->assertSame(
            0,
            $don->lichSuTrangThai()
                ->where('trang_thai_moi', 'da_nhan')
                ->count()
        );
    }

    public function test_qr09_thu_tien_giao_mon_chong_nhan_trung(): void
    {
        $don = $this->taoDon();
        $this->dangNhapBep();

        $ma = $this->ma($don);

        $this->postJson(
            '/api/bep/don-hang/'
            .$don->id
            .'/xac-nhan-thanh-toan'
        )->assertOk();

        $this->assertSame(
            'da_thanh_toan',
            $don->fresh()->trang_thai_thanh_toan
        );

        $this->postJson(self::XAC_NHAN, [
            'ma_qr' => $ma
        ])->assertOk()
          ->assertJsonPath(
              'data.trang_thai', 'da_nhan'
          );

        $this->assertSame(
            'da_nhan',
            $don->fresh()->trang_thai
        );

        $this->postJson(self::XAC_NHAN, [
            'ma_qr' => $ma
        ])->assertStatus(409);

        $this->postJson(self::TRA_CUU, [
            'ma_qr' => $ma
        ])->assertStatus(409);

        $this->assertSame(
            1,
            $don->lichSuTrangThai()
                ->where('trang_thai_moi', 'da_nhan')
                ->count()
        );

        $this->assertSame(
            1,
            $don->thanhToan()
                ->where('ma_yeu_cau', 'CASH-'.$don->id)
                ->count()
        );
    }

    public function test_qr10_chu_so_huu_duoc_xem_qr(): void
    {
        $khach = $this->taoTaiKhoan('customer');

        $don = $this->taoDon(
            'san_sang', 'chua_thanh_toan', $khach
        );

        $this->actingAs($khach)
            ->get(route('ht04.don.xem', [
                'id' => $don->id
            ]))
            ->assertOk()
            ->assertSee('id="ht08-qr-khach"', false);
    }

    public function test_qr11_khach_khac_khong_duoc_xem(): void
    {
        $don = $this->taoDon();

        $this->actingAs(
            $this->taoTaiKhoan('customer')
        )->get(route('ht04.don.xem', [
            'id' => $don->id
        ]))->assertNotFound();
    }

    public function test_qr12_da_nhan_khong_hien_qr(): void
    {
        $khach = $this->taoTaiKhoan('customer');

        $don = $this->taoDon(
            'da_nhan', 'da_thanh_toan', $khach
        );

        $this->actingAs($khach)
            ->get(route('ht04.don.xem', [
                'id' => $don->id
            ]))
            ->assertOk()
            ->assertDontSee(
                'id="ht08-qr-khach"', false
            );
    }
}

