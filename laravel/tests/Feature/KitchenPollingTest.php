<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\NguoiDung;
use App\Models\VaiTro;
use App\Models\DonHang;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class KitchenPollingTest extends TestCase
{
    private bool $transactionStarted = false;

    private const URL = '/api/bep/don-hang/polling';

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

    private function taoTaiKhoan(string $role): NguoiDung
    {
        $user = new NguoiDung();

        $user->ho_ten = 'Polling Test';
        $user->email = Str::uuid().'@campusbite.test';
        $user->so_dien_thoai = '090'.random_int(1000000, 9999999);
        $user->mat_khau = Hash::make('PollingTest2026!');
        $user->vai_tro_id = VaiTro::where(
            'ma_vai_tro', $role
        )->firstOrFail()->id;
        $user->trang_thai = 'hoat_dong';

        $user->save();

        return $user->refresh();
    }

    private function taoDon(
        string $trangThai = 'moi',
        string $phuongThuc = 'tien_mat',
        string $thanhToan = 'chua_thanh_toan'
    ): DonHang {
        $khach = $this->taoTaiKhoan('customer');

        $suat = DB::table('suat_nhan')
            ->orderBy('id')
            ->first();

        $this->assertNotNull($suat);

        return DonHang::create([
            'ma_don' => 'POL-'.Str::uuid(),
            'nguoi_dung_id' => $khach->id,
            'suat_nhan_id' => $suat->id,
            'hinh_thuc_nhan' => 'tai_quay',
            'tong_tien' => 35000,
            'phuong_thuc_thanh_toan' => $phuongThuc,
            'trang_thai_thanh_toan' => $thanhToan,
            'trang_thai' => $trangThai,
            'ghi_chu' => 'Polling fixture'
        ]);
    }

    private function dangNhapBep(): void
    {
        $this->actingAs(
            $this->taoTaiKhoan('kitchen')
        );
    }

    private function polling(array $versions = []): array
    {
        return $this->postJson(self::URL, [
            'phien_ban' => $versions
        ])->assertOk()
          ->assertJsonPath('success', true)
          ->json();
    }

    private function versions(array $response): array
    {
        return collect($response['data'])
            ->map(fn ($don) => [
                'id' => $don['id'],
                'ma' => $don['phien_ban']
            ])->values()->all();
    }

    private function ids(array $response): array
    {
        return array_column(
            $response['data'], 'id'
        );
    }

    public function test_pol01_tai_lan_dau(): void
    {
        $don = $this->taoDon();

        $this->dangNhapBep();

        $k = $this->polling();

        $this->assertContains(
            $don->id, $this->ids($k)
        );

        $this->assertSame(
            count($k['data']), $k['tong_don']
        );

        $this->assertSame([], $k['id_can_xoa']);

        foreach ($k['data'] as $item) {
            $this->assertMatchesRegularExpression(
                '/^[a-f0-9]{64}$/',
                $item['phien_ban']
            );
        }
    }

    public function test_pol02_khong_thay_doi(): void
    {
        $this->taoDon();
        $this->dangNhapBep();

        $cu = $this->polling();
        $moi = $this->polling(
            $this->versions($cu)
        );

        $this->assertSame([], $moi['data']);
        $this->assertSame([], $moi['id_can_xoa']);
        $this->assertSame(
            $cu['tong_don'], $moi['tong_don']
        );
    }

    public function test_pol03_chi_tra_don_moi(): void
    {
        $this->dangNhapBep();

        $cu = $this->polling();

        $don = $this->taoDon();

        $moi = $this->polling(
            $this->versions($cu)
        );

        $this->assertSame(
            [$don->id], $this->ids($moi)
        );
    }

    public function test_pol04_chi_tra_don_doi_trang_thai(): void
    {
        $don = $this->taoDon();
        $this->taoDon();

        $this->dangNhapBep();

        $cu = $this->polling();

        $this->patchJson(
            '/api/bep/don-hang/'.$don->id.'/trang-thai',
            ['trang_thai' => 'dang_lam']
        )->assertOk();

        $moi = $this->polling(
            $this->versions($cu)
        );

        $this->assertSame(
            [$don->id], $this->ids($moi)
        );

        $this->assertSame(
            'dang_lam', $moi['data'][0]['trang_thai']
        );
    }

    public function test_pol05_loai_don_da_huy(): void
    {
        $don = $this->taoDon();

        $this->dangNhapBep();

        $cu = $this->polling();

        $don->update(['trang_thai' => 'da_huy']);

        $moi = $this->polling(
            $this->versions($cu)
        );

        $this->assertSame(
            [$don->id], $moi['id_can_xoa']
        );

        $this->assertNotContains(
            $don->id, $this->ids($moi)
        );
    }

    public function test_pol06_loai_don_da_nhan(): void
    {
        $don = $this->taoDon(
            'san_sang', 'tien_mat', 'da_thanh_toan'
        );

        $this->dangNhapBep();

        $cu = $this->polling();

        $this->patchJson(
            '/api/bep/don-hang/'.$don->id.'/trang-thai',
            ['trang_thai' => 'da_nhan']
        )->assertOk();

        $moi = $this->polling(
            $this->versions($cu)
        );

        $this->assertSame(
            [$don->id], $moi['id_can_xoa']
        );
    }

    public function test_pol07_thay_doi_cung_moc_thoi_gian(): void
    {
        $don = $this->taoDon();

        $this->dangNhapBep();

        $cu = $this->polling();

        DB::table('don_hang')
            ->where('id', $don->id)
            ->update(['ghi_chu' => 'Updated fixture']);

        $moi = $this->polling(
            $this->versions($cu)
        );

        $this->assertSame(
            [$don->id], $this->ids($moi)
        );

        $this->assertSame(
            'Updated fixture', $moi['data'][0]['ghi_chu']
        );
    }

    public function test_pol08_an_don_momo_chua_thanh_toan(): void
    {
        $don = $this->taoDon(
            'moi', 'momo', 'chua_thanh_toan'
        );

        $this->dangNhapBep();

        $k = $this->polling();

        $this->assertNotContains(
            $don->id, $this->ids($k)
        );
    }

    public function test_pol09_tu_choi_phien_ban_sai(): void
    {
        $this->dangNhapBep();

        $this->postJson(self::URL, [
            'phien_ban' => [
                ['id' => 1, 'ma' => 'invalid']
            ]
        ])->assertUnprocessable();

        $this->postJson(self::URL, [])
            ->assertUnprocessable();
    }

    public function test_pol10_guest_bi_chan(): void
    {
        $this->postJson(self::URL, [
            'phien_ban' => []
        ])->assertUnauthorized();
    }

    public function test_pol11_customer_admin_bi_chan(): void
    {
        foreach (['customer', 'admin'] as $role) {
            $this->actingAs(
                $this->taoTaiKhoan($role)
            );

            $this->postJson(self::URL, [
                'phien_ban' => []
            ])->assertForbidden();
        }
    }

    public function test_rs02_don_gio_nhan_som_hien_truoc(): void
    {
        $suat = DB::table('suat_nhan')->orderBy('ngay_nhan')->orderBy('gio_bat_dau')->limit(2)->get();
        $this->assertCount(2, $suat);
        $muon = $this->taoDon();
        $som = $this->taoDon();
        $muon->update(['suat_nhan_id' => $suat[1]->id]);
        $som->update(['suat_nhan_id' => $suat[0]->id]);
        $this->dangNhapBep();
        $ids = $this->ids($this->polling());
        $this->assertContains($som->id, $ids);
        $this->assertContains($muon->id, $ids);
        $this->assertLessThan(array_search($muon->id, $ids), array_search($som->id, $ids));
    }

    public function test_rs03_nha_bep_xu_ly_bang_form(): void
    {
        $don = $this->taoDon();
        $this->dangNhapBep();
        $this->get('/bep-thu-cong.html')->assertOk()->assertSee($don->ma_don);
        $url = '/web/bep/'.$don->id;
        foreach (['dang_lam', 'san_sang'] as $tt) {
            $this->post($url.'/trang-thai', ['trang_thai' => $tt])->assertStatus(303);
            $this->assertSame($tt, $don->fresh()->trang_thai);
        }
        $this->post($url.'/trang-thai', ['trang_thai' => 'da_nhan'])->assertStatus(303)->assertSessionHasErrors('don_hang');
        $this->assertSame('san_sang', $don->fresh()->trang_thai);
        $this->post($url.'/thu-tien', ['xac_nhan' => '1'])->assertStatus(303);
        $this->assertSame('da_thanh_toan', $don->fresh()->trang_thai_thanh_toan);
        $this->post($url.'/trang-thai', ['trang_thai' => 'da_nhan'])->assertStatus(303);
        $this->assertSame('da_nhan', $don->fresh()->trang_thai);
    }

    public function test_rs03_form_chan_sai_vai_tro(): void
    {
        $don = $this->taoDon();
        $this->get('/bep-thu-cong.html')->assertRedirect('/dang-nhap.html');
        $this->actingAs($this->taoTaiKhoan('customer'));
        $this->get('/bep-thu-cong.html')->assertForbidden();
        $this->post('/web/bep/'.$don->id.'/trang-thai', ['trang_thai' => 'dang_lam'])->assertForbidden();
        $this->assertSame('moi', $don->fresh()->trang_thai);
    }

    public function test_rs04_camera_chi_trang_bep(): void
    {
        $this->get('/index.html')->assertOk()->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $this->dangNhapBep();
        $this->get('/bep.html')->assertOk()->assertHeader('Permissions-Policy', 'camera=(self), microphone=(), geolocation=()');
        $this->get('/bep-thu-cong.html')->assertOk()->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }
}
