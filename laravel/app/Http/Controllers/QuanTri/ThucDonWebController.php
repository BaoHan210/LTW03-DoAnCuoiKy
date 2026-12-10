<?php
namespace App\Http\Controllers\QuanTri;
use App\Http\Controllers\Controller;
use App\Http\Requests\{LuuDanhMucWebRequest,LuuMonWebRequest,UploadAnhWebRequest};
use App\Services\{DanhMucService,MonService,UploadAnhService};
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
class ThucDonWebController extends Controller
{
    public function __construct(private DanhMucService $dm, private MonService $mon, private UploadAnhService $anh) {}
    private function service(string $loai) { return $loai === 'danh-muc' ? $this->dm : $this->mon; }
    private function base(string $loai): string { return '/quan-tri/'.$loai.'.html'; }
    private function edit(string $loai,int $id): string { return '/quan-tri/'.$loai.'/'.$id.'/sua'; }
    private function detail(string $loai,int $id): array {
        try { return $this->service($loai)->chiTiet($id); }
        catch (HttpResponseException $e) { if ($e->getResponse()->getStatusCode()===404) abort(404); throw $e; }
    }
    public function danhSach(Request $r,string $loai) {
        $rules=['tu_khoa'=>'nullable|string|max:'.($loai==='danh-muc'?100:150),'huong'=>'nullable|in:asc,desc','moi_trang'=>'nullable|integer|min:1|max:100','page'=>'nullable|integer|min:1|max:100000'];
        $rules += $loai==='danh-muc' ? ['hoat_dong'=>'nullable|boolean','sap_xep'=>'nullable|in:id,ten,thu_tu,created_at,mon_count'] : ['danh_muc_id'=>'nullable|integer|exists:danh_muc,id','tinh_trang'=>'nullable|in:dang_kinh_doanh,tam_het,ngung_kinh_doanh','gia_tu'=>'nullable|integer|min:0|max:100000000','gia_den'=>'nullable|integer|min:0|max:100000000','sap_xep'=>'nullable|in:id,ma_mon,ten,gia,created_at'];
        $v=Validator::make($r->query(),$rules);
        if ($v->fails()) return redirect($this->base($loai),303)->withErrors($v);
        $loc=$v->validated();
        if(isset($loc['gia_tu'],$loc['gia_den']) && $loc['gia_tu']>$loc['gia_den']) return redirect($this->base($loai),303)->withErrors(['gia_den'=>'Giá tối đa phải lớn hơn hoặc bằng giá tối thiểu.']);
        $ds=$this->service($loai)->danhSach($loc);
        if ($ds['current_page']>$ds['last_page']) return redirect($this->base($loai).'?'.http_build_query(array_merge($loc,['page'=>$ds['last_page']])),303);
        return view('quan-tri.ht04-crud-list',['loai'=>$loai,'ds'=>$ds,'loc'=>$loc,'form'=>$this->mon->duLieuBieuMau()]);
    }
    public function bieuMau(string $loai,?int $id=null) {
        return view('quan-tri.ht04-crud-form',['loai'=>$loai,'item'=>$id===null?[]:$this->detail($loai,$id),'form'=>$this->mon->duLieuBieuMau()]);
    }
    private function save(Request $r,string $loai,?int $id=null) {
        $back=$id===null?'/quan-tri/'.$loai.'/them':$this->edit($loai,$id);
        try { $s=$this->service($loai); if($id===null) $s->them($r->validated()); else $s->capNhat($id,$r->validated()); }
        catch(ValidationException $e){return redirect($back,303)->withErrors($e->errors())->withInput($r->validated());}
        catch(HttpResponseException $e){if($e->getResponse()->getStatusCode()===404) abort(404);throw $e;}
        return redirect($this->base($loai),303)->with('thong_bao','Lưu thành công.');
    }
    public function luuDanhMuc(LuuDanhMucWebRequest $r,?int $id=null){return $this->save($r,'danh-muc',$id);}
    public function luuMon(LuuMonWebRequest $r,?int $id=null){return $this->save($r,'mon-an',$id);}
    public function xacNhan(string $loai,int $id){return view('quan-tri.ht04-crud-delete',['loai'=>$loai,'item'=>$this->detail($loai,$id)]);}
    public function xoa(string $loai,int $id){
        try {$this->service($loai)->xoa($id);}
        catch(ValidationException $e){return redirect($this->base($loai),303)->withErrors($e->errors());}
        catch(HttpResponseException $e){if($e->getResponse()->getStatusCode()===404) abort(404);throw $e;}
        return redirect($this->base($loai),303)->with('thong_bao','Xóa thành công.');
    }
    public function upload(UploadAnhWebRequest $r,int $id){
        $this->detail('mon-an',$id);
        try {$this->anh->capNhatAnh($id,$r->file('hinh_anh'));}
        catch(ValidationException $e){return redirect($this->edit('mon-an',$id),303)->withErrors($e->errors());}
        return redirect($this->edit('mon-an',$id),303)->with('thong_bao','Cập nhật hình ảnh thành công.');
    }
}
