<?php

namespace Tests\Feature;

use App\Models\DonHang;
use App\Models\NguoiDung;
use App\Models\SuatNhan;
use App\Models\VaiTro;
use App\Services\ThucDonService;
use App\Services\GioHangService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class GioHangDatHangWebTest extends TestCase
{
    private int $level;

    protected function setUp(): void
    {
        parent::setUp();
        if (!app()->environment('testing')
            || DB::connection()->getDatabaseName() !== 'campusbite_c7_test'
            || DB::selectOne('SELECT DATABASE() as db')->db !== 'campusbite_c7_test') {
            throw new \RuntimeException('Sai database kiem thu.');
        }
        $this->level = DB::transactionLevel();
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        if (isset($this->level)) {
            while (DB::transactionLevel() > $this->level) DB::rollBack();
        }
        parent::tearDown();
    }

    private function khach(string $role = 'customer', string $state = 'hoat_dong'): NguoiDung
    {
        $u = new NguoiDung();
        $u->ho_ten = 'HT04 E Test';
        $u->email = Str::uuid().'@campusbite.test';
        $u->so_dien_thoai = '0901234567';
        $u->mat_khau = Hash::make('TestOnly2026!');
        $u->vai_tro_id = VaiTro::where('ma_vai_tro', $role)->firstOrFail()->id;
        $u->trang_thai = $state;
        $u->save();
        return $u;
    }

    private function dong(): array
    {
        $id = DB::table('mon')->where('ma_mon', 'MA001')->value('id');
        $this->assertNotNull($id);
        $mon = app(ThucDonService::class)->chiTiet((int) $id);
        $this->assertNotEmpty($mon);
        $options = [];
        foreach ($mon['nhom_tuy_chon'] as $nhom) {
            $min = max((int) $nhom['so_luong_toi_thieu'], $nhom['bat_buoc'] ? 1 : 0);
            $this->assertGreaterThanOrEqual($min, count($nhom['lua_chon']));
            foreach (array_slice(array_values($nhom['lua_chon']), 0, $min) as $tc) $options[] = (int) $tc['id'];
        }
        return ['id'=>(string) Str::uuid(), 'mon_id'=>(int) $id, 'so_luong'=>2, 'tuy_chon'=>$options, 'ghi_chu'=>'HT04 E note'];
    }

    private function gio(): array
    {
        $d = $this->dong();
        $this->withSession(['gio_hang'=>[$d['id']=>$d]]);
        return $d;
    }

    private function suat(string $state = 'mo', int $capacity = 2): SuatNhan
    {
        $day = now('Asia/Ho_Chi_Minh')->addDays(90);
        while (SuatNhan::whereDate('ngay_nhan', $day->toDateString())->exists()) $day->addDay();
        return SuatNhan::create(['ngay_nhan'=>$day->toDateString(), 'gio_bat_dau'=>'10:00:00', 'gio_ket_thuc'=>'10:15:00', 'so_don_toi_da'=>$capacity, 'so_don_da_dat'=>0, 'trang_thai'=>$state]);
    }

    private function payload(SuatNhan $s): array
    {
        return ['suat_nhan_id'=>$s->id, 'hinh_thuc_nhan'=>'tai_quay', 'phuong_thuc_thanh_toan'=>'tien_mat', 'ghi_chu'=>'HT04 E order'];
    }

    public function test_gio_trong(): void
    {
        $this->get('/gio-hang.html')->assertOk()->assertSee('Giỏ hàng của bạn đang trống.');
    }

    public function test_gio_render_du_lieu(): void
    {
        $d = $this->gio();
        $item = app(GioHangService::class)->tinhDong($d);
        $this->get('/gio-hang.html')->assertOk()->assertSee($item['ten'])->assertSee($d['ghi_chu'])->assertSee(number_format($item['thanh_tien'],0,',','.'))->assertSee('name="_token"', false);
    }

    public function test_cap_nhat_so_luong(): void
    {
        $d = $this->gio();
        $this->post('/web/gio-hang/'.$d['id'], ['_method'=>'PUT','so_luong'=>3])->assertStatus(303)->assertRedirect('/gio-hang.html')->assertSessionHas('thong_bao')->assertSessionHas('gio_hang.'.$d['id'].'.so_luong',3);
    }

    public function test_so_luong_sai(): void
    {
        $d = $this->gio();
        $this->put('/web/gio-hang/'.$d['id'], ['so_luong'=>21])->assertStatus(303)->assertSessionHasErrors('so_luong')->assertSessionHas('gio_hang.'.$d['id'].'.so_luong',2);
    }

    public function test_xac_nhan_xoa_khong_thay_doi_gio(): void
    {
        $d = $this->gio();
        $this->get('/web/gio-hang/'.$d['id'].'/xac-nhan-xoa')->assertOk()->assertSee('name="_token"',false)->assertSessionHas('gio_hang.'.$d['id']);
    }

    public function test_xoa_mon(): void
    {
        $d = $this->gio();
        $this->post('/web/gio-hang/'.$d['id'], ['_method'=>'DELETE'])->assertStatus(303)->assertRedirect('/gio-hang.html')->assertSessionHas('thong_bao')->assertSessionHas('gio_hang', []);
    }

    public function test_khong_xoa_dong_ngoai_gio(): void
    {
        $d = $this->gio();
        $this->delete('/web/gio-hang/'.Str::uuid())->assertNotFound()->assertSessionHas('gio_hang.'.$d['id']);
    }

    public function test_guest_khong_duoc_dat_hang(): void
    {
        $this->get('/dat-hang.html')->assertStatus(303)->assertRedirect('/dang-nhap.html');
        $this->post('/web/dat-hang', [])->assertStatus(303)->assertRedirect('/dang-nhap.html');
    }

    public function test_admin_khong_duoc_dat_hang(): void
    {
        $this->actingAs($this->khach('admin'))->post('/web/dat-hang', [])->assertForbidden();
    }

    public function test_kitchen_khong_duoc_dat_hang(): void
    {
        $this->actingAs($this->khach('kitchen'))->post('/web/dat-hang', [])->assertForbidden();
    }

    public function test_tai_khoan_khoa(): void
    {
        $this->actingAs($this->khach('customer','bi_khoa'))->post('/web/dat-hang', [])->assertStatus(303)->assertRedirect('/dang-nhap.html');
    }

    public function test_checkout_render(): void
    {
        $u = $this->khach(); $s = $this->suat(); $d = $this->gio();
        $this->actingAs($u)->get('/dat-hang.html')->assertOk()->assertSee($u->ho_ten)->assertSee($u->email)->assertSee('name="suat_nhan_id"',false)->assertSee('value="'.$s->id.'"',false)->assertSee('name="_token"',false);
    }

    public function test_dat_hang_va_prg(): void
    {
        $u = $this->khach(); $s = $this->suat(); $d = $this->gio();
        $item = app(GioHangService::class)->tinhDong($d);
        $data = $this->payload($s); $data['tong_tien'] = 1;
        $this->actingAs($u)->post('/web/dat-hang', $data)->assertStatus(303)->assertSessionHas('thong_bao')->assertSessionMissing('gio_hang');
        $don = DonHang::where('nguoi_dung_id',$u->id)->sole();
        $this->assertSame((int)$item['thanh_tien'],(int)$don->tong_tien);
        $this->assertSame('moi',$don->trang_thai);
        $this->assertSame(1,$s->fresh()->so_don_da_dat);
        $this->assertSame(1,$don->chiTietDon()->count());
        $this->assertSame(2,(int)$don->chiTietDon()->first()->so_luong);
        $this->assertSame(count($d['tuy_chon']),$don->chiTietDon()->first()->chiTietTuyChon()->count());
        $this->assertSame(1,$don->lichSuTrangThai()->count());
        $this->get('/theo-doi-don.html?ma_don='.$don->ma_don)->assertOk();
        $this->get('/theo-doi-don.html?ma_don='.$don->ma_don)->assertOk();
        $this->assertSame(1,DonHang::where('nguoi_dung_id',$u->id)->count());
        $this->post('/web/dat-hang',$data)->assertStatus(303)->assertSessionHasErrors('gio_hang');
        $this->assertSame(1,$s->fresh()->so_don_da_dat);
    }

    public function test_gio_trong_khong_tao_don(): void
    {
        $u = $this->khach(); $s = $this->suat();
        $this->actingAs($u)->post('/web/dat-hang',$this->payload($s))->assertStatus(303)->assertSessionHasErrors('gio_hang');
        $this->assertSame(0,$s->fresh()->so_don_da_dat);
        $this->assertDatabaseMissing('don_hang',['nguoi_dung_id'=>$u->id]);
    }

    public function test_khung_gio_dong(): void
    {
        $u = $this->khach(); $s = $this->suat('dong'); $d = $this->gio();
        $this->actingAs($u)->post('/web/dat-hang',$this->payload($s))->assertStatus(303)->assertSessionHasErrors('suat_nhan_id')->assertSessionHas('gio_hang.'.$d['id']);
        $this->assertSame(0,$s->fresh()->so_don_da_dat);
        $this->assertDatabaseMissing('don_hang',['nguoi_dung_id'=>$u->id]);
    }

    public function test_giao_tan_noi_thieu_dia_diem(): void
    {
        $u = $this->khach(); $s = $this->suat(); $this->gio();
        $data = $this->payload($s); $data['hinh_thuc_nhan']='giao_tan_noi';
        $this->actingAs($u)->post('/web/dat-hang',$data)->assertStatus(303)->assertSessionHasErrors('vi_tri_giao');
        $this->assertDatabaseMissing('don_hang',['nguoi_dung_id'=>$u->id]);
    }

    public function test_momo_chua_kich_hoat(): void
    {
        $u = $this->khach(); $s = $this->suat(); $d = $this->gio();
        $data = $this->payload($s); $data['phuong_thuc_thanh_toan']='momo';
        $this->actingAs($u)->post('/web/dat-hang',$data)->assertStatus(303)->assertSessionHasErrors('phuong_thuc_thanh_toan')->assertSessionHas('gio_hang.'.$d['id']);
        $this->assertDatabaseMissing('don_hang',['nguoi_dung_id'=>$u->id]);
    }

    public function test_khung_gio_day_sau_don_dau(): void
    {
        $u = $this->khach(); $s = $this->suat('mo',1); $this->gio();
        $this->actingAs($u)->post('/web/dat-hang',$this->payload($s))->assertStatus(303)->assertSessionHas('thong_bao');
        $u2 = $this->khach(); $d = $this->gio();
        $this->actingAs($u2)->post('/web/dat-hang',$this->payload($s))->assertStatus(303)->assertSessionHasErrors('suat_nhan_id')->assertSessionHas('gio_hang.'.$d['id']);
        $this->assertSame(1,$s->fresh()->so_don_da_dat);
        $this->assertDatabaseMissing('don_hang',['nguoi_dung_id'=>$u2->id]);
    }

    public function test_ht08_tao_don_momo_noi_bo(): void
    {
        config(['services.momo.enabled' => true]);

        $u = $this->khach();
        $s = $this->suat();
        $d = $this->gio();

        $item = app(GioHangService::class)->tinhDong($d);

        $data = $this->payload($s);
        $data['phuong_thuc_thanh_toan'] = 'momo';
        $data['tong_tien'] = 1;

        $this->actingAs($u)
            ->postJson('/api/don-hang', $data)
            ->assertCreated();

        $don = DonHang::where(
            'nguoi_dung_id', $u->id
        )->sole();

        $this->assertSame(
            'momo',
            $don->phuong_thuc_thanh_toan
        );

        $this->assertSame(
            'chua_thanh_toan',
            $don->trang_thai_thanh_toan
        );

        $this->assertSame(
            (int) $item['thanh_tien'],
            $don->tong_tien
        );

        $this->assertNotNull($don->han_thanh_toan);

        $this->assertSame(
            1,
            $s->fresh()->so_don_da_dat
        );

        $gd = $don->thanhToan()->sole();

        $this->assertSame(
            $don->tong_tien,
            $gd->so_tien
        );

        $this->assertSame(
            'cho_thanh_toan',
            $gd->trang_thai
        );

        $this->assertSame(
            1,
            $don->thanhToan()->count()
        );
    }

    public function test_ht08_hien_thi_sandbox(): void
    {
        config(['services.momo.enabled' => true]);

        $u = $this->khach();
        $slot = $this->suat();
        $this->gio();

        $this->actingAs($u)
            ->get('/dat-hang.html')
            ->assertOk()
            ->assertSee('id="pay-momo"', false);
    }

    public function test_ht08_an_sandbox_khi_tat(): void
    {
        config(['services.momo.enabled' => false]);

        $u = $this->khach();
        $this->gio();

        $this->actingAs($u)
            ->get('/dat-hang.html')
            ->assertOk()
            ->assertDontSee('id="pay-momo"', false);
    }

    public function test_ht08_theo_doi_thanh_toan_va_quyen_so_huu(): void
    {
        config(['services.momo.enabled' => true]);

        $u = $this->khach();
        $slot = $this->suat();
        $this->gio();

        $data = $this->payload($slot);
        $data['phuong_thuc_thanh_toan'] = 'momo';

        $this->actingAs($u)
            ->postJson('/api/don-hang', $data)
            ->assertCreated();

        $don = DonHang::where('nguoi_dung_id', $u->id)
            ->sole();

        $this->get('/theo-doi-don.html?id='.$don->id)
            ->assertOk()
            ->assertSee('MoMo Sandbox')
            ->assertSee('Hạn thanh toán')
            ->assertSee('Đơn đang chờ xác nhận thanh toán');

        $this->getJson('/api/don-hang/'.$don->id.'/thanh-toan')
            ->assertOk()
            ->assertJsonPath(
                'data.trang_thai_thanh_toan',
                'chua_thanh_toan'
            );

        $nguoiKhac = $this->khach();

        $this->actingAs($nguoiKhac)
            ->getJson('/api/don-hang/'.$don->id.'/thanh-toan')
            ->assertNotFound();
    }

    public function test_ht08_rollback_khi_tao_giao_dich_loi(): void
    {
        config(['services.momo.enabled' => true]);

        $u = $this->khach();
        $slot = $this->suat();
        $d = $this->gio();

        $class = 'App@Services@ThanhToanSandboxService';
        $class = str_replace('@', chr(92), $class);

        $errorClass = 'Illuminate@Validation@ValidationException';
        $errorClass = str_replace('@', chr(92), $errorClass);

        $this->mock($class, function ($mock) use ($errorClass) {
            $mock->shouldReceive('taoYeuCauNoiBo')
                ->once()
                ->andThrow($errorClass::withMessages([
                    'thanh_toan' => ['Test rollback']
                ]));
        });

        $data = $this->payload($slot);
        $data['phuong_thuc_thanh_toan'] = 'momo';

        $this->actingAs($u)
            ->postJson('/api/don-hang', $data)
            ->assertUnprocessable();

        $this->assertDatabaseMissing('don_hang', [
            'nguoi_dung_id' => $u->id
        ]);

        $this->assertSame(
            0,
            $slot->fresh()->so_don_da_dat
        );

        $this->assertNotNull(
            session('gio_hang.'.$d['id'])
        );
    }

    private function taoDonSandboxHT08(): DonHang
    {
        config(['services.momo.enabled' => true]);

        $u = $this->khach();
        $slot = $this->suat();
        $this->gio();

        $data = $this->payload($slot);
        $data['phuong_thuc_thanh_toan'] = 'momo';

        $this->actingAs($u)
            ->postJson('/api/don-hang', $data)
            ->assertCreated();

        return DonHang::where(
            'nguoi_dung_id', $u->id
        )->sole();
    }

    public function test_ht08_bep_khong_nhan_don_chua_thanh_toan(): void
    {
        $don = $this->taoDonSandboxHT08();

        $bep = $this->khach('kitchen');

        $this->actingAs($bep)
            ->getJson('/api/bep/don-hang')
            ->assertOk()
            ->assertDontSee($don->ma_don);

        $this->assertSame(
            'chua_thanh_toan',
            $don->fresh()->trang_thai_thanh_toan
        );
    }

    public function test_ht08_bep_khong_xac_nhan_tien_mat_cho_momo(): void
    {
        $don = $this->taoDonSandboxHT08();

        $bep = $this->khach('kitchen');

        $response = $this->actingAs($bep)
            ->postJson(
                '/api/bep/don-hang/'.$don->id.'/xac-nhan-thanh-toan'
            );

        $this->assertContains(
            $response->status(),
            [403, 404, 409, 422]
        );

        $this->assertSame(
            'chua_thanh_toan',
            $don->fresh()->trang_thai_thanh_toan
        );

        $this->assertSame(
            1,
            $don->thanhToan()->count()
        );
    }

    public function test_ht08_admin_xem_duoc_giao_dich_cho(): void
    {
        $don = $this->taoDonSandboxHT08();

        $gd = $don->thanhToan()->sole();

        $admin = $this->khach('admin');

        $this->actingAs($admin)
            ->getJson('/api/admin/thanh-toan/'.$gd->id)
            ->assertOk()
            ->assertSee('cho_thanh_toan');
    }

    public function test_ht08_khach_khong_xem_api_thanh_toan_admin(): void
    {
        $don = $this->taoDonSandboxHT08();

        $gd = $don->thanhToan()->sole();

        $this->getJson('/api/admin/thanh-toan/'.$gd->id)
            ->assertForbidden();
    }

    public function test_ht08_khong_huy_don_momo_tuy_tien(): void
    {
        $don = $this->taoDonSandboxHT08();

        $this->postJson('/api/don-hang/'.$don->id.'/huy')
            ->assertUnprocessable();

        $this->assertSame(
            'moi',
            $don->fresh()->trang_thai
        );

        $this->assertSame(
            'chua_thanh_toan',
            $don->fresh()->trang_thai_thanh_toan
        );

        $this->assertSame(
            1,
            $don->suatNhan()->first()->so_don_da_dat
        );
    }
}
