<?php

namespace Tests\Feature;

use App\Services\ThucDonService;
use App\Services\MonService;
use App\Services\DanhMucService;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TimKiemTiengVietTest extends TestCase
{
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
    }

    private function timMonKhach(
        string $tuKhoa
    ): array {
        $k = app(ThucDonService::class)
            ->timKiem([
                'tu_khoa' => $tuKhoa,
                'so_dong' => 50
            ]);

        $ids = array_column(
            $k['danh_sach'],
            'id'
        );

        sort($ids);

        return $ids;
    }

    private function timMonAdmin(
        string $tuKhoa
    ): array {
        $k = app(MonService::class)
            ->danhSach([
                'tu_khoa' => $tuKhoa,
                'moi_trang' => 100
            ]);

        $ids = array_column(
            $k['data'],
            'id'
        );

        sort($ids);

        return $ids;
    }

    private function timDanhMuc(
        string $tuKhoa
    ): array {
        $k = app(DanhMucService::class)
            ->danhSach([
                'tu_khoa' => $tuKhoa,
                'moi_trang' => 100
            ]);

        $ids = array_column(
            $k['data'],
            'id'
        );

        sort($ids);

        return $ids;
    }

    // TK01 - Tim kiem co dau va khong dau
    public function test_tim_kiem_com_ga(): void
    {
        $goc = $this->timMonKhach('Cơm gà');

        $this->assertNotEmpty($goc);

        $this->assertSame(
            $goc,
            $this->timMonKhach('com ga')
        );
    }

    // TK02 - Khong phan biet chu hoa
    public function test_khong_phan_biet_chu_hoa(): void
    {
        $goc = $this->timMonKhach('Cơm gà');

        $this->assertNotEmpty($goc);

        foreach ([
            'CƠM GÀ',
            'COM GA',
            'Com Ga'
        ] as $tuKhoa) {
            $this->assertSame(
                $goc,
                $this->timMonKhach($tuKhoa)
            );
        }
    }

    // TK03 - Tim kiem bun bo
    public function test_tim_kiem_bun_bo(): void
    {
        $goc = $this->timMonKhach('Bún bò');

        $this->assertNotEmpty($goc);

        $this->assertSame(
            $goc,
            $this->timMonKhach('bun bo')
        );
    }

    // TK04 - Chuan hoa ky tu d
    public function test_tim_kiem_tra_dao(): void
    {
        $goc = $this->timMonKhach('Trà đào');

        $this->assertNotEmpty($goc);

        $this->assertSame(
            $goc,
            $this->timMonKhach('tra dao')
        );

        $this->assertSame(
            $goc,
            $this->timMonKhach('TRA DAO')
        );
    }

    // TK05 - Tim kiem mi xao dac biet
    public function test_tim_kiem_mi_xao_dac_biet(): void
    {
        $goc = $this->timMonKhach(
            'Mì xào đặc biệt'
        );

        $this->assertNotEmpty($goc);

        $this->assertSame(
            $goc,
            $this->timMonKhach(
                'mi xao dac biet'
            )
        );
    }

    // TK06 - Admin tim kiem mon an
    public function test_admin_tim_kiem_tra_dao(): void
    {
        $goc = $this->timMonAdmin('Trà đào');

        $this->assertNotEmpty($goc);

        $this->assertSame(
            $goc,
            $this->timMonAdmin('tra dao')
        );

        $this->assertSame(
            $goc,
            $this->timMonAdmin('TRA DAO')
        );
    }

    // TK07 - Admin tim kiem mon dac biet
    public function test_admin_tim_kiem_mon_dac_biet(): void
    {
        $goc = $this->timMonAdmin(
            'Mì xào đặc biệt'
        );

        $this->assertNotEmpty($goc);

        $this->assertSame(
            $goc,
            $this->timMonAdmin(
                'mi xao dac biet'
            )
        );
    }

    // TK08 - Tim kiem danh muc do uong
    public function test_tim_kiem_danh_muc_do_uong(): void
    {
        $goc = $this->timDanhMuc('Đồ uống');

        $this->assertNotEmpty($goc);

        $this->assertSame(
            $goc,
            $this->timDanhMuc('do uong')
        );

        $this->assertSame(
            $goc,
            $this->timDanhMuc('DO UONG')
        );
    }

    // TK09 - Customer chi thay mon dang kinh doanh
    public function test_customer_khong_thay_mon_ngung_ban(): void
    {
        $k = app(ThucDonService::class)
            ->timKiem([
                'tu_khoa' => 'tra dao',
                'so_dong' => 50
            ]);

        $this->assertNotEmpty(
            $k['danh_sach']
        );

        foreach ($k['danh_sach'] as $mon) {
            $this->assertSame(
                'dang_kinh_doanh',
                $mon['tinh_trang']
            );
        }
    }

    // TK10 - Tu khoa khong ton tai
    public function test_tu_khoa_khong_ton_tai(): void
    {
        $this->assertSame(
            [],
            $this->timMonKhach(
                'zzzzkhongtontai'
            )
        );
    }

    // TK11 - Ket hop danh muc va khoang gia
    public function test_ket_hop_bo_loc(): void
    {
        $danhMucId = DB::table('mon')
            ->where('ma_mon', 'MA001')
            ->value('danh_muc_id');

        $this->assertNotNull($danhMucId);

        $k = app(ThucDonService::class)
            ->timKiem([
                'danh_muc_id' => $danhMucId,
                'gia_min' => 25000,
                'gia_max' => 45000,
                'sap_xep' => 'gia_tang',
                'so_dong' => 50
            ]);

        $this->assertNotEmpty(
            $k['danh_sach']
        );

        $gia = [];

        foreach ($k['danh_sach'] as $mon) {
            $this->assertEquals(
                $danhMucId,
                $mon['danh_muc_id']
            );

            $this->assertGreaterThanOrEqual(
                25000,
                $mon['gia']
            );

            $this->assertLessThanOrEqual(
                45000,
                $mon['gia']
            );

            $gia[] = $mon['gia'];
        }

        $giaSapXep = $gia;

        sort($giaSapXep);

        $this->assertSame(
            $giaSapXep,
            $gia
        );
    }

    // TK12 - Phan trang khong lap mon
    public function test_phan_trang_khong_lap_mon(): void
    {
        $service = app(
            ThucDonService::class
        );

        $boLoc = [
            'tu_khoa' => 'com ga',
            'sap_xep' => 'gia_tang',
            'so_dong' => 2
        ];

        $trang1 = $service->timKiem(
            array_merge(
                $boLoc,
                ['trang' => 1]
            )
        );

        $trang2 = $service->timKiem(
            array_merge(
                $boLoc,
                ['trang' => 2]
            )
        );

        $this->assertNotEmpty(
            $trang1['danh_sach']
        );

        $this->assertNotEmpty(
            $trang2['danh_sach']
        );

        $ids1 = array_column(
            $trang1['danh_sach'],
            'id'
        );

        $ids2 = array_column(
            $trang2['danh_sach'],
            'id'
        );

        $this->assertSame(
            [],
            array_values(
                array_intersect($ids1, $ids2)
            )
        );

        $this->assertSame(
            $trang1['tong_so'],
            $trang2['tong_so']
        );

        $this->assertSame(
            2,
            (int) $trang2['trang_hien_tai']
        );
    }
}