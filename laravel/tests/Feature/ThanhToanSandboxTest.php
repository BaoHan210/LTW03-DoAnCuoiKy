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

    private function xuLyKetQuaHT08(
        ThanhToan $gd,
        array $changes = [],
        bool $saiChuKy = false
    ): ThanhToan {
        $data = array_merge([
            'orderId' => $gd->ma_don_momo,
            'requestId' => $gd->ma_yeu_cau,
            'amount' => $gd->so_tien,
            'transId' => 'TEST-'.Str::uuid(),
            'resultCode' => 0
        ], $changes);

        $payload = json_encode($data, JSON_THROW_ON_ERROR);
        $key = 'internal-test-only';

        $signature = $saiChuKy
            ? str_repeat('0', 64)
            : hash_hmac('sha256', $payload, $key);

        $class = str_replace(
            '@', chr(92),
            'App@Services@KetQuaThanhToanSandboxService'
        );

        return app($class)->xuLyKiemThu(
            $payload, $signature, $key
        );
    }

    public function test_ht08_xac_nhan_thanh_cong(): void
    {
        $don = $this->taoDon();
        $gd = $this->service()->taoYeuCauNoiBo($don->id);

        $kq = $this->xuLyKetQuaHT08($gd);

        $this->assertSame('thanh_cong', $kq->trang_thai);
        $this->assertNotEmpty($kq->ma_giao_dich_momo);
        $this->assertNotNull($kq->thoi_gian_thanh_toan);

        $this->assertSame(
            'da_thanh_toan',
            $don->fresh()->trang_thai_thanh_toan
        );
    }

    public function test_ht08_ket_qua_lap_lai_khong_ghi_trung(): void
    {
        $don = $this->taoDon();
        $gd = $this->service()->taoYeuCauNoiBo($don->id);

        $data = ['transId' => 'TEST-'.Str::uuid()];

        $a = $this->xuLyKetQuaHT08($gd, $data);
        $b = $this->xuLyKetQuaHT08($gd, $data);

        $this->assertSame($a->id, $b->id);
        $this->assertSame(
            1, $don->thanhToan()->count()
        );

        $this->assertSame(
            $a->thoi_gian_thanh_toan->timestamp,
            $b->thoi_gian_thanh_toan->timestamp
        );
    }

    private function kiemTraTuChoiHT08(
        array $changes = [],
        bool $saiChuKy = false,
        bool $hetHan = false
    ): void {
        $don = $this->taoDon();
        $gd = $this->service()->taoYeuCauNoiBo($don->id);

        if ($hetHan) {
            $don->update([
                'han_thanh_toan' => now()->subMinute()
            ]);
        }

        try {
            $this->xuLyKetQuaHT08($gd, $changes, $saiChuKy);
            $this->fail('Phai tu choi giao dich.');
        } catch (ValidationException $e) {
            $this->assertSame(
                'chua_thanh_toan',
                $don->fresh()->trang_thai_thanh_toan
            );

            $this->assertSame(
                'cho_thanh_toan',
                $gd->fresh()->trang_thai
            );

            $this->assertNull(
                $gd->fresh()->ma_giao_dich_momo
            );
        }
    }

    public function test_ht08_ket_qua_sai_chu_ky(): void
    {
        $this->kiemTraTuChoiHT08([], true);
    }

    public function test_ht08_ket_qua_sai_so_tien(): void
    {
        $this->kiemTraTuChoiHT08(['amount' => 1000]);
    }

    public function test_ht08_ket_qua_sai_request(): void
    {
        $this->kiemTraTuChoiHT08(['requestId' => 'INVALID']);
    }

    public function test_ht08_ket_qua_that_bai(): void
    {
        $this->kiemTraTuChoiHT08(['resultCode' => 1]);
    }

    public function test_ht08_ket_qua_sau_khi_het_han(): void
    {
        $this->kiemTraTuChoiHT08([], false, true);
    }

    public function test_ht08_khong_dung_trung_ma_giao_dich(): void
    {
        $don1 = $this->taoDon();
        $gd1 = $this->service()->taoYeuCauNoiBo($don1->id);

        $data = ['transId' => 'TEST-'.Str::uuid()];

        $this->xuLyKetQuaHT08($gd1, $data);

        $don2 = $this->taoDon();
        $gd2 = $this->service()->taoYeuCauNoiBo($don2->id);

        try {
            $this->xuLyKetQuaHT08($gd2, $data);
            $this->fail('Khong duoc dung trung ma giao dich.');
        } catch (ValidationException $e) {
            $this->assertSame(
                'cho_thanh_toan', $gd2->fresh()->trang_thai
            );

            $this->assertSame(
                'chua_thanh_toan',
                $don2->fresh()->trang_thai_thanh_toan
            );
        }
    }

    private function serviceHetHanHT08()
    {
        $class = str_replace(
            '@', chr(92),
            'App@Services@HetHanThanhToanSandboxService'
        );

        return app($class);
    }

    private function taoDonChoHetHanHT08(): array
    {
        $don = $this->taoDon();
        $gd = $this->service()->taoYeuCauNoiBo($don->id);

        $slot = $don->suatNhan()->firstOrFail();

        $slot->update([
            'so_don_toi_da' => max(2, $slot->so_don_toi_da),
            'so_don_da_dat' => 1
        ]);

        return [$don, $gd, $slot];
    }

    public function test_ht08_het_han_hoan_tra_suc_chua(): void
    {
        [$don, $gd, $slot] = $this->taoDonChoHetHanHT08();

        $don->update([
            'han_thanh_toan' => now()->subMinute()
        ]);

        $this->assertTrue(
            $this->serviceHetHanHT08()->xuLyKiemThu($don->id)
        );

        $this->assertSame(
            'da_huy', $don->fresh()->trang_thai
        );

        $this->assertSame(
            'het_han', $gd->fresh()->trang_thai
        );

        $this->assertSame(
            0, $slot->fresh()->so_don_da_dat
        );

        $this->assertSame(
            1, $don->lichSuTrangThai()
                ->where('trang_thai_moi', 'da_huy')->count()
        );
    }

    public function test_ht08_khong_hoan_tra_suc_chua_hai_lan(): void
    {
        [$don, $gd, $slot] = $this->taoDonChoHetHanHT08();

        $don->update([
            'han_thanh_toan' => now()->subMinute()
        ]);

        $service = $this->serviceHetHanHT08();

        $this->assertTrue($service->xuLyKiemThu($don->id));
        $this->assertFalse($service->xuLyKiemThu($don->id));

        $this->assertSame(
            0, $slot->fresh()->so_don_da_dat
        );

        $this->assertSame(
            1, $don->lichSuTrangThai()
                ->where('trang_thai_moi', 'da_huy')->count()
        );
    }

    public function test_ht08_khong_huy_don_chua_het_han(): void
    {
        [$don, $gd, $slot] = $this->taoDonChoHetHanHT08();

        $this->assertFalse(
            $this->serviceHetHanHT08()->xuLyKiemThu($don->id)
        );

        $this->assertSame('moi', $don->fresh()->trang_thai);
        $this->assertSame(1, $slot->fresh()->so_don_da_dat);
    }

    public function test_ht08_khong_huy_don_da_thanh_toan(): void
    {
        [$don, $gd, $slot] = $this->taoDonChoHetHanHT08();

        $this->xuLyKetQuaHT08($gd);

        $don->update([
            'han_thanh_toan' => now()->subMinute()
        ]);

        $this->assertFalse(
            $this->serviceHetHanHT08()->xuLyKiemThu($don->id)
        );

        $this->assertSame(
            'da_thanh_toan',
            $don->fresh()->trang_thai_thanh_toan
        );

        $this->assertSame(1, $slot->fresh()->so_don_da_dat);
    }

    public function test_ht08_khong_huy_don_tien_mat(): void
    {
        $don = $this->taoDon([
            'phuong_thuc_thanh_toan' => 'tien_mat',
            'han_thanh_toan' => now()->subMinute()
        ]);

        $this->assertFalse(
            $this->serviceHetHanHT08()->xuLyKiemThu($don->id)
        );

        $this->assertSame('moi', $don->fresh()->trang_thai);
    }
}
