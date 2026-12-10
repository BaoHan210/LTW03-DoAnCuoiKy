@extends('layouts.quan-tri')
@section('title', 'Biểu mẫu thực đơn | CampusBite')
@section('content')
@php($dm=$loai==='danh-muc')
@php($id=$item['id']??null)
@php($base=$dm?'ht04.crud.dm.':'ht04.crud.mon.')
<section class="container"><h1>{{ $id?'Chỉnh sửa':'Thêm' }} {{ $dm?'danh mục':'món ăn' }}</h1>
<a href="{{ route('ht04.crud.list',['loai'=>$loai]) }}">Quay lại danh sách</a>
<section class="admin-panel"><form method="post" class="admin-form" action="{{ $id?route($base.'update',['id'=>$id]):route($base.'create') }}">
@include('partials.csrf-field')
@if($id) @method('PUT') @endif
@if(!$dm)<div class="form-group"><label for="ma_mon">Mã món</label><input id="ma_mon" name="ma_mon" required maxlength="50" value="{{ old('ma_mon',$item['ma_mon']??'') }}"></div>@endif
<div class="form-group"><label for="ten">Tên</label><input id="ten" name="ten" required maxlength="{{ $dm?100:150 }}" value="{{ old('ten',$item['ten']??'') }}"></div>
<div class="form-group"><label for="mo_ta">Mô tả</label><textarea id="mo_ta" name="mo_ta" maxlength="{{ $dm?500:1000 }}">{{ old('mo_ta',$item['mo_ta']??'') }}</textarea></div>
@if($dm)
<div class="form-group"><label for="thu_tu">Thứ tự</label><input id="thu_tu" name="thu_tu" type="number" min="0" max="100000" required value="{{ old('thu_tu',$item['thu_tu']??0) }}"></div>
<div class="form-group"><label for="hoat_dong">Trạng thái</label><select id="hoat_dong" name="hoat_dong"><option value="1" @selected((bool)old('hoat_dong',$item['hoat_dong']??true))>Đang hoạt động</option><option value="0" @selected(!(bool)old('hoat_dong',$item['hoat_dong']??true))>Ngừng hoạt động</option></select></div>
@else
<div class="form-group"><label for="danh_muc_id">Danh mục</label><select id="danh_muc_id" name="danh_muc_id" required><option value="">Chọn danh mục</option>@foreach($form['danh_muc'] as $d)<option value="{{ $d['id'] }}" @selected(old('danh_muc_id',$item['danh_muc_id']??null)==$d['id'])>{{ $d['ten'] }}</option>@endforeach</select></div>
<div class="form-group"><label for="gia">Giá (đồng)</label><input id="gia" name="gia" type="number" min="1000" max="100000000" required value="{{ old('gia',$item['gia']??'') }}"></div>
<div class="form-group"><label for="tinh_trang">Trạng thái</label><select id="tinh_trang" name="tinh_trang">@foreach(['dang_kinh_doanh'=>'Đang kinh doanh','tam_het'=>'Tạm hết món','ngung_kinh_doanh'=>'Ngừng kinh doanh'] as $k=>$v)<option value="{{ $k }}" @selected(old('tinh_trang',$item['tinh_trang']??'dang_kinh_doanh')===$k)>{{ $v }}</option>@endforeach</select></div>
<fieldset><legend>Nhóm tùy chọn</legend><p>Đánh dấu nhóm muốn áp dụng. Các nhóm không đánh dấu sẽ không được lưu.</p>
@php($selected=collect(old('nhom_tuy_chon',array_map(fn($n)=>array_merge($n['pivot'],['id'=>$n['id']]),$item['nhom_tuy_chon']??[])))->filter(fn($n)=>is_array($n)&&isset($n['id']))->keyBy('id'))
@foreach($form['nhom_tuy_chon'] as $n)
@php($p=$selected->get($n['id'],[]))
<fieldset><legend>{{ $n['ten'] }} ({{ $n['tuy_chon_hoat_dong_count'] }} lựa chọn hoạt động)</legend>
<input type="hidden" name="nhom_tuy_chon[{{ $n['id'] }}][id]" value="{{ $n['id'] }}">
<label><input type="checkbox" name="nhom_tuy_chon[{{ $n['id'] }}][chon]" value="1" @checked(!empty($p))> Áp dụng</label>
<label>Bắt buộc <select name="nhom_tuy_chon[{{ $n['id'] }}][bat_buoc]"><option value="0">Không</option><option value="1" @selected(!empty($p['bat_buoc']))>Có</option></select></label>
@foreach(['so_luong_toi_thieu'=>['Tối thiểu',0,100],'so_luong_toi_da'=>['Tối đa',1,100],'thu_tu'=>['Thứ tự',0,100000]] as $k=>$v)<label>{{ $v[0] }} <input type="number" min="0" max="{{ $v[2] }}" name="nhom_tuy_chon[{{ $n['id'] }}][{{ $k }}]" value="{{ $p[$k]??$v[1] }}"></label>@endforeach
</fieldset>@endforeach</fieldset>
@endif
<button type="submit" class="button button-primary">Lưu {{ $dm?'danh mục':'món ăn' }}</button></form></section>
@if(!$dm && $id)
<section class="admin-panel"><h2>Hình ảnh món ăn</h2>
@php($img=$item['hinh_anh']??'')
@if(preg_match('~^/?(?:images/|api/anh-mon/)[A-Za-z0-9_./-]+$~',$img)&&!str_contains($img,'..'))<img width="160" src="{{ url($img) }}" alt="{{ $item['ten'] }}">@endif
<form method="post" enctype="multipart/form-data" action="{{ route('ht04.crud.upload',['id'=>$id]) }}">@include('partials.csrf-field')<label for="hinh_anh">Ảnh JPG, PNG, WebP (tối đa 2 MB)</label><input type="file" id="hinh_anh" name="hinh_anh" accept="image/jpeg,image/png,image/webp" required><button class="button button-primary">Cập nhật ảnh</button></form></section>
@endif
</section>
@endsection
