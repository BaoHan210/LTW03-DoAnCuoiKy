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

class TheoDoiDonWebTest extends TestCase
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
        $u->ho_ten = 'HT04 F Test';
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
        return ['id'=>(string) Str::uuid(), 'mon_id'=>(int) $id, 'so_luong'=>2, 'tuy_chon'=>$options, 'ghi_chu'=>'HT04 F note'];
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
        return ['suat_nhan_id'=>$s->id, 'hinh_thuc_nhan'=>'tai_quay', 'phuong_thuc_thanh_toan'=>'tien_mat', 'ghi_chu'=>'HT04 F order'];
    }

    private function taoDon(NguoiDung $u, SuatNhan $s): DonHang
    {
        $this->gio();
        $this->actingAs($u)->post('/web/dat-hang', $this->payload($s))->assertStatus(303)->assertSessionHas('thong_bao');
        return DonHang::where('nguoi_dung_id',$u->id)->sole();
    }
    public function test_guest(): void
    {
        $this->get('/theo-doi-don.html')->assertStatus(303)->assertRedirect('/dang-nhap.html');
        $this->post('/web/don-hang/1/huy')->assertStatus(303)->assertRedirect('/dang-nhap.html');
    }
    public function test_admin(): void
    {
        $this->actingAs($this->khach('admin'))->get('/theo-doi-don.html')->assertForbidden();
        $this->post('/web/don-hang/1/huy')->assertForbidden();
    }
    public function test_kitchen(): void
    {
        $this->actingAs($this->khach('kitchen'))->get('/theo-doi-don.html')->assertForbidden();
        $this->post('/web/don-hang/1/huy')->assertForbidden();
    }
    public function test_tai_khoan_khoa(): void
    {
        $this->actingAs($this->khach('customer','bi_khoa'))->get('/theo-doi-don.html')->assertStatus(303)->assertRedirect('/dang-nhap.html');
        $this->post('/web/don-hang/1/huy')->assertStatus(303)->assertRedirect('/dang-nhap.html');
    }
    public function test_danh_sach_trong(): void
    {
        $this->actingAs($this->khach())->get('/theo-doi-don.html')->assertOk()->assertSee('Bạn chưa có đơn hàng nào.');
    }
    public function test_render_chi_tiet_va_ma_don(): void
    {
        $u=$this->khach(); $s=$this->suat(); $d=$this->taoDon($u,$s);
        $this->get('/theo-doi-don.html?ma_don='.$d->ma_don)->assertOk()->assertSee($d->ma_don)->assertSee($d->chiTietDon()->first()->ten_mon)->assertSee('Lịch sử trạng thái đơn hàng')->assertSee('Khách hàng tạo đơn mới.')->assertSee('Chưa thanh toán')->assertSee('HT04 F order');
    }

    public function test_khong_xem_don_nguoi_khac(): void
    {
        $d = $this->taoDon(
            $this->khach(),
            $this->suat()
        );

        // Co lap Session khi chuyen sang tai khoan khac
        $this->flushSession();

        $this->actingAs($this->khach())
            ->get('/theo-doi-don.html')
            ->assertOk()
            ->assertDontSee($d->ma_don);

        $this->get('/theo-doi-don.html?id='.$d->id)
            ->assertNotFound();

        $this->get('/theo-doi-don.html?ma_don='.$d->ma_don)
            ->assertNotFound();
    }
    public function test_khong_huy_don_nguoi_khac(): void
    {
        $s=$this->suat(); $d=$this->taoDon($this->khach(),$s);
        $this->actingAs($this->khach())->get('/web/don-hang/'.$d->id.'/xac-nhan-huy')->assertNotFound();
        $this->post('/web/don-hang/'.$d->id.'/huy')->assertNotFound();
        $this->assertSame('moi',$d->fresh()->trang_thai);
        $this->assertSame(1,$s->fresh()->so_don_da_dat);
    }
    public function test_xac_nhan_khong_mutation(): void
    {
        $s=$this->suat(); $d=$this->taoDon($this->khach(),$s);
        $this->get('/web/don-hang/'.$d->id.'/xac-nhan-huy')->assertOk()->assertSee($d->ma_don)->assertSee('name="_token"',false);
        $this->get('/web/don-hang/'.$d->id.'/huy')->assertStatus(405);
        $this->assertSame('moi',$d->fresh()->trang_thai);
        $this->assertSame(1,$s->fresh()->so_don_da_dat);
    }
    public function test_huy_va_prg(): void
    {
        $s=$this->suat(); $d=$this->taoDon($this->khach(),$s);
        $this->post('/web/don-hang/'.$d->id.'/huy')->assertStatus(303)->assertRedirect(route('ht04.don.xem',['id'=>$d->id]))->assertSessionHas('thong_bao');
        $this->assertSame('da_huy',$d->fresh()->trang_thai);
        $this->assertSame(0,$s->fresh()->so_don_da_dat);
        $this->assertSame(1,$d->lichSuTrangThai()->where('trang_thai_moi','da_huy')->count());
        $this->get('/theo-doi-don.html?id='.$d->id)->assertOk()->assertSee('Đã hủy đơn');
        $this->get('/theo-doi-don.html?id='.$d->id)->assertOk();
        $this->post('/web/don-hang/'.$d->id.'/huy')->assertStatus(303)->assertSessionHasErrors('trang_thai');
        $this->assertSame(0,$s->fresh()->so_don_da_dat);
        $this->assertSame(1,$d->lichSuTrangThai()->where('trang_thai_moi','da_huy')->count());
    }
    public function test_khong_huy_dang_lam(): void
    {
        $s=$this->suat(); $d=$this->taoDon($this->khach(),$s);
        $d->trang_thai='dang_lam'; $d->save();
        $this->get('/web/don-hang/'.$d->id.'/xac-nhan-huy')->assertStatus(303)->assertSessionHasErrors('trang_thai');
        $this->post('/web/don-hang/'.$d->id.'/huy')->assertStatus(303)->assertSessionHasErrors('trang_thai');
        $this->assertSame('dang_lam',$d->fresh()->trang_thai);
        $this->assertSame(1,$s->fresh()->so_don_da_dat);
    }
    public function test_id_sai(): void
    {
        $this->actingAs($this->khach())->get('/theo-doi-don.html?id[]=1')->assertNotFound();
        $this->get('/theo-doi-don.html?ma_don[]=1')->assertNotFound();
        $this->get('/theo-doi-don.html?ma_don=KHONG-TON-TAI')->assertNotFound();
    }
}
