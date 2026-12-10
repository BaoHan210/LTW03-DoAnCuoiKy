<?php

namespace Tests\Feature;

use App\Services\ThucDonService;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ThucDonBladeTest extends TestCase
{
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
    }

    private function layMon(): array
    {
        $id = DB::table('mon')
            ->where('ma_mon', 'MA001')
            ->value('id');

        $this->assertNotNull($id);

        $mon = app(ThucDonService::class)
            ->chiTiet((int) $id);

        $this->assertNotEmpty($mon);

        return $mon;
    }

    private function payload(): array
    {
        $mon = $this->layMon();

        $tuyChon = [];

        foreach ($mon['nhom_tuy_chon'] as $nhom) {
            $toiThieu = max(
                (int) $nhom['so_luong_toi_thieu'],
                $nhom['bat_buoc'] ? 1 : 0
            );

            $luaChon = array_values(
                $nhom['lua_chon']
            );

            for ($i = 0; $i < $toiThieu; $i++) {
                $tuyChon[] = (int) $luaChon[$i]['id'];
            }
        }

        return [
            'mon_id' => $mon['id'],
            'so_luong' => 1,
            'tuy_chon' => $tuyChon,
            'ghi_chu' => ''
        ];
    }

    // BL01 - Render HTML thuc don
    public function test_thuc_don_render_blade(): void
    {
        $this->get('/danh-sach.html')
            ->assertOk()
            ->assertSee('Cơm gà');
    }

    // BL02 - Tim kiem khong dau bang GET
    public function test_tim_kiem_khong_dau(): void
    {
        $this->get('/danh-sach.html?tu_khoa=tra+dao')
            ->assertOk()
            ->assertSee('Trà đào');
    }

    // BL03 - Tim kiem chu hoa
    public function test_tim_kiem_chu_hoa(): void
    {
        $this->get('/danh-sach.html?tu_khoa=TRA+DAO')
            ->assertOk()
            ->assertSee('Trà đào');
    }

    // BL04 - Loc danh muc va gia
    public function test_loc_thuc_don(): void
    {
        $mon = $this->layMon();

        $query = http_build_query([
            'danh_muc_id' => $mon['danh_muc_id'],
            'gia_min' => 25000,
            'gia_max' => 45000,
            'sap_xep' => 'gia_tang'
        ]);

        $this->get('/danh-sach.html?' . $query)
            ->assertOk()
            ->assertSee('Cơm gà');
    }

    // BL05 - Phan trang HTML
    public function test_phan_trang_html(): void
    {
        $this->get(
            '/danh-sach.html?so_dong=5&trang=2'
        )->assertOk();
    }

    // BL06 - Chi tiet mon render tu CSDL
    public function test_chi_tiet_mon(): void
    {
        $mon = $this->layMon();

        $this->get(
            '/chi-tiet.html?id=' . $mon['id']
        )
            ->assertOk()
            ->assertSee($mon['ten'])
            ->assertSee($mon['ma_mon']);
    }

    // BL07 - Hien thi nhom tuy chon
    public function test_hien_thi_nhom_tuy_chon(): void
    {
        $mon = $this->layMon();

        $response = $this->get(
            '/chi-tiet.html?id=' . $mon['id']
        );

        $response->assertOk();

        foreach ($mon['nhom_tuy_chon'] as $nhom) {
            $response->assertSee($nhom['ten']);

            foreach ($nhom['lua_chon'] as $lc) {
                $response->assertSee($lc['ten']);
            }
        }
    }

    // BL08 - Mon khong ton tai
    public function test_mon_khong_ton_tai(): void
    {
        $this->get('/chi-tiet.html?id=999999')
            ->assertNotFound();
    }

    // BL09 - Bieu mau co CSRF
    public function test_form_co_csrf(): void
    {
        $mon = $this->layMon();

        $this->get(
            '/chi-tiet.html?id=' . $mon['id']
        )
            ->assertOk()
            ->assertSee('name="_token"', false);
    }

    // BL10 - Them gio hang bang HTML POST
    public function test_them_gio_hang_bang_form(): void
    {
        $this->post(
            '/web/gio-hang/them',
            $this->payload()
        )
            ->assertRedirect()
            ->assertSessionHas('gio_hang');
    }

    // BL11 - Tu choi so luong khong hop le
    public function test_form_tu_choi_so_luong_sai(): void
    {
        $payload = $this->payload();

        $payload['so_luong'] = 21;

        $this->from(
            '/chi-tiet.html?id=' . $payload['mon_id']
        )->post(
            '/web/gio-hang/them',
            $payload
        )
            ->assertRedirect()
            ->assertSessionHasErrors('so_luong');
    }

    // BL12 - GET khong tu them mon lan nua
    public function test_prg_khong_them_trung_khi_tai_lai(): void
    {
        $payload = $this->payload();

        $this->post(
            '/web/gio-hang/them',
            $payload
        )->assertRedirect();

        $truoc = session()->get('gio_hang');

        $this->assertNotEmpty($truoc);

        $this->get(
            '/chi-tiet.html?id=' . $payload['mon_id']
        )->assertOk();

        $this->assertSame(
            $truoc,
            session()->get('gio_hang')
        );
    }
}
