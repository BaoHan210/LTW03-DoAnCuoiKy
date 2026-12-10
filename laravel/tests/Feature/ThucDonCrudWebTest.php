<?php
namespace Tests\Feature;
use App\Models\{NguoiDung,VaiTro,DanhMuc,Mon,NhomTuyChon};
use Illuminate\Support\Facades\{DB,Hash,Storage};
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;
class ThucDonCrudWebTest extends TestCase
{
    private int $level;
    protected function setUp():void {
        parent::setUp();
        if(!app()->environment('testing') || DB::connection()->getDatabaseName()!=='campusbite_c7_test' || DB::selectOne('SELECT DATABASE() as db')->db!=='campusbite_c7_test') throw new \RuntimeException('Sai database kiem thu.');
        $this->level=DB::transactionLevel(); DB::beginTransaction();
    }
    protected function tearDown():void { if(isset($this->level)) while(DB::transactionLevel()>$this->level) DB::rollBack(); parent::tearDown(); }
    private function user(string $role='admin',string $state='hoat_dong'):NguoiDung {
        $u=new NguoiDung(); $u->ho_ten='HT04 G Test';$u->email=Str::uuid().'@campusbite.test';$u->so_dien_thoai='0901234567';$u->mat_khau=Hash::make('TestOnly2026!');$u->vai_tro_id=VaiTro::where('ma_vai_tro',$role)->firstOrFail()->id;$u->trang_thai=$state;$u->save();return $u;
    }
    private function dmData():array {return ['ten'=>'HT04 G '.Str::uuid(),'mo_ta'=>'HT04 G','thu_tu'=>3,'hoat_dong'=>1];}
    private function dm():DanhMuc{return DanhMuc::create($this->dmData());}
    private function monData(DanhMuc $d):array{return ['ma_mon'=>'G'.strtoupper(Str::random(16)),'ten'=>'HT04 G Mon','danh_muc_id'=>$d->id,'gia'=>35000,'mo_ta'=>'Test','tinh_trang'=>'dang_kinh_doanh','nhom_tuy_chon'=>[]];}
    private function mon(DanhMuc $d):Mon{$p=$this->monData($d);unset($p['nhom_tuy_chon']);return Mon::create($p);}
    public function test_guest():void{$this->get('/quan-tri/danh-muc.html')->assertRedirect('/dang-nhap.html');$this->post('/quan-tri/mon-an')->assertRedirect('/dang-nhap.html');}
    public function test_customer():void{$this->actingAs($this->user('customer'))->get('/quan-tri/mon-an.html')->assertForbidden();$this->delete('/quan-tri/danh-muc/1')->assertForbidden();}
    public function test_kitchen():void{$this->actingAs($this->user('kitchen'))->post('/quan-tri/danh-muc')->assertForbidden();}
    public function test_locked_admin():void{$this->actingAs($this->user('admin','bi_khoa'))->get('/quan-tri/danh-muc.html')->assertStatus(303)->assertRedirect('/dang-nhap.html');}
    public function test_list():void{$d=$this->dm();$m=$this->mon($d);$this->actingAs($this->user())->get('/quan-tri/danh-muc.html?tu_khoa='.urlencode($d->ten))->assertOk()->assertSee($d->ten);$this->get('/quan-tri/mon-an.html?tu_khoa='.$m->ma_mon)->assertOk()->assertSee($m->ma_mon);}
    public function test_form():void{$this->actingAs($this->user())->get('/quan-tri/danh-muc/them')->assertOk()->assertSee('name="_token"',false);$this->get('/quan-tri/mon-an/them')->assertOk()->assertSee('name="ma_mon"',false);}
    public function test_create_category():void{$p=$this->dmData();$this->actingAs($this->user())->post('/quan-tri/danh-muc',$p)->assertStatus(303)->assertSessionHas('thong_bao');$this->assertDatabaseHas('danh_muc',['ten'=>$p['ten']]);$this->get('/quan-tri/danh-muc.html')->assertOk();$this->assertSame(1,DanhMuc::where('ten',$p['ten'])->count());}
    public function test_duplicate_category():void{$d=$this->dm();$p=$this->dmData();$p['ten']=$d->ten;$this->actingAs($this->user())->post('/quan-tri/danh-muc',$p)->assertStatus(303)->assertSessionHasErrors('ten');}
    public function test_update_category():void{$d=$this->dm();$p=$this->dmData();$this->actingAs($this->user())->put('/quan-tri/danh-muc/'.$d->id,$p)->assertStatus(303)->assertSessionHas('thong_bao');$this->assertSame($p['ten'],$d->fresh()->ten);}
    public function test_delete_category():void{$d=$this->dm();$this->actingAs($this->user())->get('/quan-tri/danh-muc/'.$d->id.'/xac-nhan-xoa')->assertOk()->assertSee($d->ten);$this->assertNotNull($d->fresh());$this->delete('/quan-tri/danh-muc/'.$d->id)->assertStatus(303)->assertSessionHas('thong_bao');$this->assertNull($d->fresh());}
    public function test_category_with_food():void{$d=$this->dm();$this->mon($d);$this->actingAs($this->user())->delete('/quan-tri/danh-muc/'.$d->id)->assertStatus(303)->assertSessionHasErrors('danh_muc');$this->assertNotNull($d->fresh());}
    public function test_create_food():void{$p=$this->monData($this->dm());$this->actingAs($this->user())->post('/quan-tri/mon-an',$p)->assertStatus(303)->assertSessionHas('thong_bao');$this->assertDatabaseHas('mon',['ma_mon'=>$p['ma_mon'],'gia'=>35000]);}
    public function test_food_duplicate():void{$d=$this->dm();$m=$this->mon($d);$p=$this->monData($d);$p['ma_mon']=$m->ma_mon;$this->actingAs($this->user())->post('/quan-tri/mon-an',$p)->assertStatus(303)->assertSessionHasErrors('ma_mon');}
    public function test_food_price():void{$p=$this->monData($this->dm());$p['gia']=0;$this->actingAs($this->user())->post('/quan-tri/mon-an',$p)->assertStatus(303)->assertSessionHasErrors('gia');$this->assertDatabaseMissing('mon',['ma_mon'=>$p['ma_mon']]);}
    public function test_food_group():void{$d=$this->dm();$m=$this->mon($d);$n=NhomTuyChon::create(['ten'=>'HT04 G '.Str::uuid(),'hoat_dong'=>true]);$p=$this->monData($d);$p['ma_mon']=$m->ma_mon;$p['nhom_tuy_chon']=[['chon'=>'1','id'=>$n->id,'bat_buoc'=>0,'so_luong_toi_thieu'=>0,'so_luong_toi_da'=>1,'thu_tu'=>2]];$this->actingAs($this->user())->put('/quan-tri/mon-an/'.$m->id,$p)->assertStatus(303)->assertSessionHas('thong_bao');$this->assertSame(1,$m->nhomTuyChon()->count());$this->get('/quan-tri/mon-an/'.$m->id.'/sua')->assertOk()->assertSee($n->ten);$p['nhom_tuy_chon']=[];$this->put('/quan-tri/mon-an/'.$m->id,$p)->assertStatus(303)->assertSessionHas('thong_bao');$this->assertSame(0,$m->nhomTuyChon()->count());}
    public function test_delete_food():void{$m=$this->mon($this->dm());$this->actingAs($this->user())->get('/quan-tri/mon-an/'.$m->id.'/xac-nhan-xoa')->assertOk();$this->assertNotNull($m->fresh());$this->delete('/quan-tri/mon-an/'.$m->id)->assertStatus(303)->assertSessionHas('thong_bao');$this->assertNull($m->fresh());}
    public function test_upload_invalid():void{$m=$this->mon($this->dm());Storage::fake('local');$this->actingAs($this->user())->post('/quan-tri/mon-an/'.$m->id.'/hinh-anh',['hinh_anh'=>UploadedFile::fake()->create('test.txt',1,'text/plain')])->assertStatus(303)->assertSessionHasErrors('hinh_anh');$this->assertSame($m->hinh_anh,$m->fresh()->hinh_anh);}
    public function test_upload_valid():void{$m=$this->mon($this->dm());Storage::fake('local');$file=UploadedFile::fake()->createWithContent('test.png',base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jRZkAAAAASUVORK5CYII='));$this->actingAs($this->user())->post('/quan-tri/mon-an/'.$m->id.'/hinh-anh',['hinh_anh'=>$file])->assertStatus(303)->assertSessionHas('thong_bao');$path=$m->fresh()->hinh_anh;$this->assertStringStartsWith('/api/anh-mon/',$path);Storage::disk('local')->assertExists('mon-an/'.basename($path));}
}
