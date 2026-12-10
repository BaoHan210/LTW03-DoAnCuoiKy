<?php

namespace Tests\Feature;

use App\Models\DonHang;
use App\Models\ThanhToan;
use App\Models\NguoiDung;
use App\Models\SuatNhan;
use App\Services\ThanhToanSandboxService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ThanhToanSandboxTest extends TestCase
{
    private int $level;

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

        $this->level = DB::transactionLevel();

        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (isset($this->level)) {
            while (DB::transactionLevel() > $this->level) {
                DB::rollBack();
            }
        }

        parent::tearDown();
    }

    private function taoDon(array $thayDoi = []): DonHang
    {
        $khach = NguoiDung::whereHas(
            'vaiTro',
            fn ($q) => $q->where('ma_vai_tro', 'customer')
        )->firstOrFail();

        $suat = SuatNhan::firstOrFail();

        return DonHang::create(array_merge([
            'ma_don' => 'HT08-' . Str::uuid(),
            'nguoi_dung_id' => $khach->id,
            'suat_nhan_id' => $suat->id,
            'hinh_thuc_nhan' => 'tai_quay',
            'tong_tien' => 60000,
            'phuong_thuc_thanh_toan' => 'momo',
            'trang_thai_thanh_toan' => 'chua_thanh_toan',
            'han_thanh_toan' => now()->addMinutes(10),
            'trang_thai' => 'moi'
        ], $thayDoi));
    }

    private function service(): ThanhToanSandboxService
    {
        return app(ThanhToanSandboxService::class);
    }

    public function test_tao_yeu_cau_noi_bo(): void
    {
        $don = $this->taoDon();

        $gd = $this->service()->taoYeuCauNoiBo($don->id);

        $this->assertSame($don->id, $gd->don_hang_id);
        $this->assertSame(60000, $gd->so_tien);
        $this->assertSame('momo', $gd->cong_thanh_toan);
        $this->assertSame('cho_thanh_toan', $gd->trang_thai);
        $this->assertNotEmpty($gd->ma_yeu_cau);
        $this->assertSame(
            'chua_thanh_toan',
            $don->fresh()->trang_thai_thanh_toan
        );
    }

    public function test_khong_tao_giao_dich_trung(): void
    {
        $don = $this->taoDon();

        $a = $this->service()->taoYeuCauNoiBo($don->id);
        $b = $this->service()->taoYeuCauNoiBo($don->id);

        $this->assertSame($a->id, $b->id);

        $this->assertSame(
            1,
            ThanhToan::where('don_hang_id', $don->id)->count()
        );
    }

    public function test_tu_choi_don_tien_mat(): void
    {
        $don = $this->taoDon([
            'phuong_thuc_thanh_toan' => 'tien_mat'
        ]);

        $this->expectException(ValidationException::class);

        $this->service()->taoYeuCauNoiBo($don->id);
    }

    public function test_tu_choi_don_da_thanh_toan(): void
    {
        $don = $this->taoDon([
            'trang_thai_thanh_toan' => 'da_thanh_toan'
        ]);

        $this->expectException(ValidationException::class);

        $this->service()->taoYeuCauNoiBo($don->id);
    }

    public function test_tu_choi_don_da_huy(): void
    {
        $don = $this->taoDon([
            'trang_thai' => 'da_huy'
        ]);

        $this->expectException(ValidationException::class);

        $this->service()->taoYeuCauNoiBo($don->id);
    }

    public function test_tu_choi_don_het_han(): void
    {
        $don = $this->taoDon([
            'han_thanh_toan' => now()->subMinute()
        ]);

        $this->expectException(ValidationException::class);

        $this->service()->taoYeuCauNoiBo($don->id);
    }

    public function test_tu_choi_so_tien_bang_khong(): void
    {
        $don = $this->taoDon([
            'tong_tien' => 0
        ]);

        $this->expectException(ValidationException::class);

        $this->service()->taoYeuCauNoiBo($don->id);
    }

    public function test_tu_choi_giao_dich_sai_so_tien(): void
    {
        $don = $this->taoDon();

        $gd = $this->service()->taoYeuCauNoiBo($don->id);

        $gd->update(['so_tien' => 1000]);

        $this->expectException(ValidationException::class);

        $this->service()->taoYeuCauNoiBo($don->id);
    }

    private function kiemTraDoiSoat(
        array $thayDoi = []
    ): bool {
        $don = $this->taoDon();
        $gd = $this->service()->taoYeuCauNoiBo($don->id);

        $data = array_merge([
            'orderId' => $gd->ma_don_momo,
            'requestId' => $gd->ma_yeu_cau,
            'amount' => $gd->so_tien
        ], $thayDoi);

        $class = str_replace(
            '@', chr(92),
            'App@Services@XacMinhThanhToanService'
        );

        return app($class)->khopGiaoDich(
            $don, $gd, $data
        );
    }

    public function test_ht08_doi_soat_hop_le(): void
    {
        $this->assertTrue($this->kiemTraDoiSoat());
    }

    public function test_ht08_doi_soat_sai_tien(): void
    {
        $this->assertFalse(
            $this->kiemTraDoiSoat(['amount' => 1000])
        );
    }

    public function test_ht08_doi_soat_sai_ma_don(): void
    {
        $this->assertFalse(
            $this->kiemTraDoiSoat(['orderId' => 'SAI-MA'])
        );
    }

    public function test_ht08_doi_soat_sai_request(): void
    {
        $this->assertFalse(
            $this->kiemTraDoiSoat(['requestId' => 'SAI-REQ'])
        );
    }

    public function test_ht08_doi_soat_sai_kieu_tien(): void
    {
        $this->assertFalse(
            $this->kiemTraDoiSoat(['amount' => '60000'])
        );
    }
}
