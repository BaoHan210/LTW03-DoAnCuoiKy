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
}
