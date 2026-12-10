<?php

namespace Tests\Feature;

use App\Services\GioHangService;
use App\Services\ThucDonService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class GioHangNghiepVuTest extends TestCase
{
    private GioHangService $service;

    private Request $request;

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
                'Sai moi truong database kiem thu.'
            );
        }

        $this->service = app(GioHangService::class);

        $this->request = Request::create(
            '/api/gio-hang',
            'POST'
        );

        $this->request->setLaravelSession(
            app('session')->driver()
        );

        $this->request->session()->start();

        $this->request->session()->forget(
            'gio_hang'
        );
    }

    // Tim mon va tao tap tuy chon hop le
    private function payload(
        string $maMon = 'MA001',
        int $soLuong = 1,
        string $ghiChu = ''
    ): array {
        $id = DB::table('mon')
            ->where('ma_mon', $maMon)
            ->value('id');

        $this->assertNotNull($id);

        $mon = app(ThucDonService::class)
            ->chiTiet((int) $id);

        $this->assertNotEmpty($mon);

        $tuyChon = [];

        foreach ($mon['nhom_tuy_chon'] as $nhom) {
            $toiThieu = max(
                (int) $nhom['so_luong_toi_thieu'],
                $nhom['bat_buoc'] ? 1 : 0
            );

            $luaChon = array_values(
                $nhom['lua_chon']
            );

            $this->assertGreaterThanOrEqual(
                $toiThieu,
                count($luaChon)
            );

            for ($i = 0; $i < $toiThieu; $i++) {
                $tuyChon[] = (int) $luaChon[$i]['id'];
            }
        }

        return [
            'mon_id' => (int) $id,
            'so_luong' => $soLuong,
            'tuy_chon' => $tuyChon,
            'ghi_chu' => $ghiChu
        ];
    }

    private function them(array $payload): array
    {
        return $this->service->them(
            $this->request,
            $payload
        );
    }

    private function xem(): array
    {
        return $this->service->xem(
            $this->request
        );
    }

    // GH01 - Gop cung mon va tuy chon
    public function test_gop_cung_mon(): void
    {
        $p = $this->payload();

        $this->them($p);

        $p['so_luong'] = 2;

        $k = $this->them($p);

        $this->assertCount(1, $k['items']);

        $this->assertSame(
            3,
            $k['items'][0]['so_luong']
        );

        $this->assertSame(
            3,
            $k['tong_so_luong']
        );
    }

    // GH02 - Gop tuy chon khac thu tu
    public function test_gop_tuy_chon_khac_thu_tu(): void
    {
        $p = $this->payload();

        // Chon it nhat hai tuy chon hop le
        $mon = app(ThucDonService::class)
            ->chiTiet($p['mon_id']);

        foreach ($mon['nhom_tuy_chon'] as $nhom) {
            $chon = array_column(
                $nhom['lua_chon'],
                'id'
            );

            $daChon = array_intersect(
                $p['tuy_chon'],
                $chon
            );

            if (
                count($daChon)
                < (int) $nhom['so_luong_toi_da']
            ) {
                foreach ($chon as $id) {
                    if (!in_array($id, $p['tuy_chon'])) {
                        $p['tuy_chon'][] = (int) $id;
                        break;
                    }
                }
            }
        }

        $this->assertGreaterThanOrEqual(
            2,
            count($p['tuy_chon'])
        );

        $this->them($p);

        $p['tuy_chon'] = array_reverse(
            $p['tuy_chon']
        );

        $k = $this->them($p);

        $this->assertCount(1, $k['items']);

        $this->assertSame(
            2,
            $k['items'][0]['so_luong']
        );
    }

    // GH03 - Hai mon khac nhau
    public function test_khac_mon_tao_dong_rieng(): void
    {
        $this->them(
            $this->payload('MA001')
        );

        $k = $this->them(
            $this->payload('MA003')
        );

        $this->assertCount(2, $k['items']);
    }

    // GH04 - Khong vuot qua 20 phan
    public function test_tu_choi_gop_vuot_20(): void
    {
        $this->them(
            $this->payload('MA001', 19)
        );

        try {
            $this->them(
                $this->payload('MA001', 2)
            );

            $this->fail(
                'Phai tu choi so luong vuot 20.'
            );

        } catch (ValidationException $e) {
            $this->assertArrayHasKey(
                'so_luong',
                $e->errors()
            );
        }

        $k = $this->xem();

        $this->assertCount(1, $k['items']);

        $this->assertSame(
            19,
            $k['items'][0]['so_luong']
        );
    }

    // GH05 - Cho phep gop dung 20 phan
    public function test_gop_dung_20_phan(): void
    {
        $this->them(
            $this->payload('MA001', 19)
        );

        $k = $this->them(
            $this->payload('MA001', 1)
        );

        $this->assertCount(1, $k['items']);

        $this->assertSame(
            20,
            $k['tong_so_luong']
        );
    }

    // GH06 - Gop nhung giu UUID
    public function test_giu_uuid_khi_gop(): void
    {
        $p = $this->payload();

        $a = $this->them($p);

        $b = $this->them($p);

        $this->assertSame(
            $a['items'][0]['id'],
            $b['items'][0]['id']
        );
    }

    // GH07 - Tinh lai thanh tien
    public function test_tinh_tien_sau_khi_gop(): void
    {
        $p = $this->payload();

        $a = $this->them($p);

        $p['so_luong'] = 2;

        $b = $this->them($p);

        $this->assertSame(
            $a['items'][0]['don_gia'] * 3,
            $b['tong_tien']
        );
    }

    // GH08 - Cap nhat so luong
    public function test_cap_nhat_so_luong(): void
    {
        $a = $this->them(
            $this->payload()
        );

        $k = $this->service->capNhat(
            $this->request,
            $a['items'][0]['id'],
            ['so_luong' => 5]
        );

        $this->assertSame(
            5,
            $k['tong_so_luong']
        );

        $this->assertSame(
            $k['items'][0]['don_gia'] * 5,
            $k['tong_tien']
        );
    }

    // GH09 - Xoa dung dong mon
    public function test_xoa_dong_mon(): void
    {
        $a = $this->them(
            $this->payload('MA001')
        );

        $this->them(
            $this->payload('MA003')
        );

        $k = $this->service->xoa(
            $this->request,
            $a['items'][0]['id']
        );

        $this->assertCount(1, $k['items']);

        $this->assertSame(
            'MA003',
            $k['items'][0]['ma_mon']
        );
    }

    // GH10 - Giu ghi chu khong rong
    public function test_giu_ghi_chu_khi_gop(): void
    {
        $this->them(
            $this->payload(
                'MA001',
                1,
                'Khong lay hanh'
            )
        );

        $k = $this->them(
            $this->payload('MA001')
        );

        $this->assertCount(1, $k['items']);

        $this->assertSame(
            'Khong lay hanh',
            $k['items'][0]['ghi_chu']
        );
    }

    // GH11 - Tu choi hai ghi chu xung dot
    public function test_tu_choi_ghi_chu_xung_dot(): void
    {
        $this->them(
            $this->payload(
                'MA001',
                1,
                'Khong lay hanh'
            )
        );

        try {
            $this->them(
                $this->payload(
                    'MA001',
                    1,
                    'Them hanh'
                )
            );

            $this->fail(
                'Phai tu choi ghi chu xung dot.'
            );

        } catch (ValidationException $e) {
            $this->assertArrayHasKey(
                'ghi_chu',
                $e->errors()
            );
        }

        $k = $this->xem();

        $this->assertCount(1, $k['items']);

        $this->assertSame(
            1,
            $k['tong_so_luong']
        );

        $this->assertSame(
            'Khong lay hanh',
            $k['items'][0]['ghi_chu']
        );
    }

    // GH12 - Luu gio hang trong Session
    public function test_luu_gio_hang_session(): void
    {
        $this->them(
            $this->payload()
        );

        $gioHang = $this->request
            ->session()
            ->get('gio_hang');

        $this->assertCount(1, $gioHang);

        $this->assertCount(
            1,
            $this->xem()['items']
        );
    }

    // GH13 - Khong chap nhan tuy chon trung
    public function test_tu_choi_tuy_chon_trung(): void
    {
        $p = $this->payload();

        $this->assertNotEmpty(
            $p['tuy_chon']
        );

        $p['tuy_chon'][] =
            $p['tuy_chon'][0];

        try {
            $this->them($p);

            $this->fail(
                'Phai tu choi tuy chon trung.'
            );

        } catch (ValidationException $e) {
            $this->assertArrayHasKey(
                'tuy_chon',
                $e->errors()
            );
        }

        $this->assertCount(
            0,
            $this->xem()['items']
        );
    }

    // GH14 - Khong chap nhan so luong bang 0
    public function test_tu_choi_so_luong_bang_khong(): void
    {
        $this->expectException(
            ValidationException::class
        );

        $this->them(
            $this->payload('MA001', 0)
        );
    }

    // GH15 - Gio hang du 50 dong van duoc gop
    public function test_gio_day_van_duoc_gop(): void
    {
        $p = $this->payload();

        $gioHang = [];

        for ($i = 0; $i < 50; $i++) {
            $id = (string) Str::uuid();

            $gioHang[$id] = array_merge(
                $p,
                ['id' => $id]
            );
        }

        $this->request->session()->put(
            'gio_hang',
            $gioHang
        );

        $k = $this->them($p);

        $this->assertCount(
            50,
            $k['items']
        );

        $this->assertSame(
            51,
            $k['tong_so_luong']
        );
    }
}
