<?php

namespace Tests\Feature;

use App\Services\QuanTriThongKeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ThongKeNghiepVuTest extends TestCase
{
    private QuanTriThongKeService $service;

    protected function setUp(): void
    {
        parent::setUp();

        if (
            !app()->environment('testing') ||
            DB::connection()->getDatabaseName()
                !== 'campusbite_c7_test' ||
            DB::selectOne('SELECT DATABASE() as db')->db
                !== 'campusbite_c7_test'
        ) {
            throw new \RuntimeException(
                'Chi duoc chay tren database campusbite_c7_test.'
            );
        }

        $this->service = app(
            QuanTriThongKeService::class
        );
    }

    private function baoCao(): array
    {
        return $this->service->baoCao(
            '2026-12-01',
            '2026-12-31'
        );
    }

    // TK01
    public function test_doanh_thu_khung_gio_khop_tong_doanh_thu(): void
    {
        $bc = $this->baoCao();

        $tong = array_sum(array_column(
            $bc['doanh_thu_theo_khung_gio'],
            'doanh_thu'
        ));

        $this->assertSame(
            $bc['tong_quan']['tong_doanh_thu'],
            $tong
        );
    }

    // TK02
    public function test_khung_gio_cao_diem_chinh_xac(): void
    {
        $bc = $this->baoCao();

        $ds = $bc['doanh_thu_theo_khung_gio'];

        if (empty($ds)) {
            $this->assertNull(
                $bc['khung_gio_cao_diem']
            );

            return;
        }

        $this->assertSame(
            max(array_column($ds, 'doanh_thu')),
            $bc['khung_gio_cao_diem']['doanh_thu']
        );
    }

    // TK03
    public function test_thoi_gian_cho_trung_binh_dung(): void
    {
        $bc = $this->baoCao();

        $cho = $bc['thoi_gian_cho'];

        $mongDoi = $cho['so_don'] > 0
            ? round(
                $cho['tong_giay'] /
                $cho['so_don'] / 60,
                2
            )
            : null;

        $this->assertSame(
            $mongDoi,
            $cho['trung_binh_phut']
        );
    }

    // TK04
    public function test_thong_ke_thoi_gian_cho_theo_ngay(): void
    {
        $bc = $this->baoCao();

        $cho = $bc['thoi_gian_cho'];

        $this->assertCount(31, $cho['theo_ngay']);

        $this->assertSame(
            $cho['so_don'],
            array_sum(array_column(
                $cho['theo_ngay'],
                'so_don'
            ))
        );
    }

    // TK05
    public function test_bao_cao_khong_co_du_lieu(): void
    {
        $bc = $this->service->baoCao(
            '2000-01-01',
            '2000-01-03'
        );

        $this->assertSame(
            0,
            $bc['tong_quan']['tong_doanh_thu']
        );

        $this->assertSame(
            [],
            $bc['doanh_thu_theo_khung_gio']
        );

        $this->assertNull(
            $bc['khung_gio_cao_diem']
        );

        $this->assertSame(
            0,
            $bc['thoi_gian_cho']['so_don']
        );

        $this->assertSame(
            0,
            $bc['thoi_gian_cho']['tong_giay']
        );

        $this->assertNull(
            $bc['thoi_gian_cho']['trung_binh_phut']
        );
    }

    // TK06
    public function test_ngay_khong_co_don_tra_ve_null(): void
    {
        $bc = $this->service->baoCao(
            '2000-01-01',
            '2000-01-03'
        );

        $ds = $bc['thoi_gian_cho']['theo_ngay'];

        $this->assertCount(3, $ds);

        foreach ($ds as $item) {
            $this->assertSame(
                0,
                $item['so_don']
            );

            $this->assertNull(
                $item['trung_binh_phut']
            );
        }
    }

    // TK07 - TK09: Doi chieu doc lap voi CSDL
    private function duLieuChoDocLap(): array
    {
        $donHang = DB::table('don_hang')
            ->where(
                'created_at',
                '>=',
                '2026-11-30 17:00:00'
            )
            ->where(
                'created_at',
                '<',
                '2026-12-31 17:00:00'
            )
            ->get();

        $ketQua = [];

        foreach ($donHang as $don) {
            if ($don->trang_thai === 'da_huy') {
                continue;
            }

            $sanSang = DB::table('lich_su_trang_thai')
                ->where('don_hang_id', $don->id)
                ->where('trang_thai_moi', 'san_sang')
                ->min('created_at');

            if (!$sanSang) {
                continue;
            }

            $batDau = Carbon::parse(
                $don->created_at,
                'UTC'
            );

            $ketThuc = Carbon::parse(
                $sanSang,
                'UTC'
            );

            if ($ketThuc->lt($batDau)) {
                continue;
            }

            $ketQua[$don->id] = (int)
                $batDau->diffInSeconds($ketThuc);
        }

        return $ketQua;
    }

    // TK07
    public function test_khong_tinh_don_da_huy(): void
    {
        $bc = $this->baoCao();

        $idsDaHuy = DB::table('don_hang')
            ->where('trang_thai', 'da_huy')
            ->pluck('id')
            ->all();

        $duLieu = $this->duLieuChoDocLap();

        foreach ($idsDaHuy as $id) {
            $this->assertArrayNotHasKey(
                $id,
                $duLieu
            );
        }

        $this->assertSame(
            count($duLieu),
            $bc['thoi_gian_cho']['so_don']
        );
    }

    // TK08
    public function test_khong_tinh_don_chua_san_sang(): void
    {
        $bc = $this->baoCao();

        $duLieu = $this->duLieuChoDocLap();

        $this->assertSame(
            count($duLieu),
            $bc['thoi_gian_cho']['so_don']
        );

        $this->assertSame(
            array_sum($duLieu),
            $bc['thoi_gian_cho']['tong_giay']
        );
    }

    // TK09
    public function test_moi_don_chi_tinh_mot_lan(): void
    {
        $bc = $this->baoCao();

        $duLieu = $this->duLieuChoDocLap();

        $this->assertSame(
            count($duLieu),
            $bc['thoi_gian_cho']['so_don']
        );

        $this->assertSame(
            array_sum($duLieu),
            $bc['thoi_gian_cho']['tong_giay']
        );

        $this->assertSame(
            count($duLieu) > 0
                ? round(
                    array_sum($duLieu) /
                    count($duLieu) / 60,
                    2
                )
                : null,
            $bc['thoi_gian_cho']['trung_binh_phut']
        );
    }

    // TK10
    public function test_khoang_ngay_theo_gio_viet_nam(): void
    {
        $bc = $this->service->baoCao(
            '2026-12-08',
            '2026-12-08'
        );

        $tongMongDoi = (int) DB::table('thanh_toan')
            ->where('trang_thai', 'thanh_cong')
            ->where(
                'thoi_gian_thanh_toan',
                '>=',
                '2026-12-07 17:00:00'
            )
            ->where(
                'thoi_gian_thanh_toan',
                '<',
                '2026-12-08 17:00:00'
            )
            ->sum('so_tien');

        $this->assertSame(
            $tongMongDoi,
            $bc['tong_quan']['tong_doanh_thu']
        );

        $this->assertSame(
            'Asia/Ho_Chi_Minh',
            $bc['mui_gio']
        );

        $this->assertCount(
            1,
            $bc['doanh_thu_theo_ngay']
        );

        $this->assertSame(
            '2026-12-08',
            $bc['doanh_thu_theo_ngay'][0]['ngay']
        );
    }
}
