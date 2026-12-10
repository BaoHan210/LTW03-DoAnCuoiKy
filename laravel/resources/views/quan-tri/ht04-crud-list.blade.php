@extends('layouts.quan-tri')
@section('title', 'Quản lý thực đơn | CampusBite')
@section('content')
@php($dm = $loai === 'danh-muc')
@php($ten = $dm ? 'danh mục' : 'món ăn')
@php($states = ['dang_kinh_doanh'=>'Đang kinh doanh','tam_het'=>'Tạm hết món','ngung_kinh_doanh'=>'Ngừng kinh doanh'])
<section class="container">
<h1>Quản lý {{ $ten }}</h1>
<a class="button button-primary" href="{{ route('ht04.crud.create',['loai'=>$loai]) }}">Thêm {{ $ten }}</a>
<section class="admin-panel">
<h2>Danh sách {{ $ten }}</h2>
<form method="get" action="{{ route('ht04.crud.list',['loai'=>$loai]) }}" class="admin-filter-form">
<div class="form-group"><label for="tu_khoa">Tìm kiếm</label><input id="tu_khoa" name="tu_khoa" value="{{ $loc['tu_khoa'] ?? '' }}" maxlength="{{ $dm?100:150 }}"></div>
@if($dm)
<div class="form-group"><label for="hoat_dong">Trạng thái</label><select id="hoat_dong" name="hoat_dong"><option value="">Tất cả</option>@foreach(['1'=>'Đang hoạt động','0'=>'Ngừng hoạt động'] as $k=>$v)<option value="{{ $k }}" @selected((string)($loc['hoat_dong']??'')===(string)$k)>{{ $v }}</option>@endforeach</select></div>
@else
<div class="form-group"><label for="danh_muc_id">Danh mục</label><select id="danh_muc_id" name="danh_muc_id"><option value="">Tất cả</option>@foreach($form['danh_muc'] as $d)<option value="{{ $d['id'] }}" @selected(($loc['danh_muc_id']??null)==$d['id'])>{{ $d['ten'] }}</option>@endforeach</select></div>
<div class="form-group"><label for="tinh_trang">Trạng thái</label><select id="tinh_trang" name="tinh_trang"><option value="">Tất cả</option>@foreach($states as $k=>$v)<option value="{{ $k }}" @selected(($loc['tinh_trang']??'')===$k)>{{ $v }}</option>@endforeach</select></div>
@foreach(['gia_tu'=>'Giá từ','gia_den'=>'Giá đến'] as $k=>$v)<div class="form-group"><label for="{{ $k }}">{{ $v }}</label><input type="number" id="{{ $k }}" name="{{ $k }}" min="0" max="100000000" value="{{ $loc[$k]??'' }}"></div>@endforeach
@endif
<div class="form-group"><label for="sap_xep">Sắp xếp</label><select id="sap_xep" name="sap_xep">@foreach(($dm?['thu_tu'=>'Thứ tự','ten'=>'Tên','id'=>'ID','mon_count'=>'Số món']:['id'=>'ID','ten'=>'Tên','ma_mon'=>'Mã món','gia'=>'Giá']) as $k=>$v)<option value="{{ $k }}" @selected(($loc['sap_xep']??($dm?'thu_tu':'id'))===$k)>{{ $v }}</option>@endforeach</select></div>
<div class="form-group"><label for="huong">Chiều sắp xếp</label><select id="huong" name="huong"><option value="asc">Tăng dần</option><option value="desc" @selected(($loc['huong']??'')==='desc')>Giảm dần</option></select></div>
<div class="form-group"><label for="moi_trang">Số dòng</label><input id="moi_trang" type="number" name="moi_trang" min="1" max="100" value="{{ $loc['moi_trang']??10 }}"></div>
<button class="button button-primary">Tìm kiếm</button> <a href="{{ route('ht04.crud.list',['loai'=>$loai]) }}">Đặt lại</a>
</form>
<div class="admin-table-scroll" role="region" aria-label="Danh sách {{ $ten }}" tabindex="0"><table class="admin-table"><caption>Danh sách {{ $ten }} từ cơ sở dữ liệu</caption><thead><tr><th scope="col">Mã</th><th scope="col">Tên</th><th scope="col">{{ $dm?'Số món':'Danh mục' }}</th><th scope="col">{{ $dm?'Thứ tự':'Giá' }}</th><th scope="col">Trạng thái</th><th scope="col">Thao tác</th></tr></thead><tbody>
@forelse($ds['data'] as $d)
<tr><td>{{ $dm?'DM'.$d['id']:$d['ma_mon'] }}</td><td>{{ $d['ten'] }}</td><td>{{ $dm?$d['mon_count']:($d['danh_muc']['ten']??'') }}</td><td>{{ $dm?$d['thu_tu']:number_format($d['gia'],0,',','.').' đ' }}</td><td>{{ $dm?($d['hoat_dong']?'Đang hoạt động':'Ngừng hoạt động'):($states[$d['tinh_trang']]??$d['tinh_trang']) }}</td><td><div class="admin-actions"><a class="button button-primary admin-small-button" href="{{ route('ht04.crud.edit',['loai'=>$loai,'id'=>$d['id']]) }}">Xem / Chỉnh sửa</a><a class="button button-secondary admin-small-button" href="{{ route('ht04.crud.confirm',['loai'=>$loai,'id'=>$d['id']]) }}">Xóa</a></div></td></tr>
@empty<tr><td colspan="6">Không tìm thấy dữ liệu phù hợp.</td></tr>@endforelse
</tbody></table></div>
<nav aria-label="Phân trang"><p>Trang {{ $ds['current_page'] }}/{{ $ds['last_page'] }} — Tổng: {{ $ds['total'] }}</p>
@if($ds['current_page']>1)<a class="button button-secondary" href="{{ route('ht04.crud.list',array_merge($loc,['loai'=>$loai,'page'=>$ds['current_page']-1])) }}">Trang trước</a>@endif
@if($ds['current_page']<$ds['last_page'])<a class="button button-secondary" href="{{ route('ht04.crud.list',array_merge($loc,['loai'=>$loai,'page'=>$ds['current_page']+1])) }}">Trang sau</a>@endif
</nav></section></section>
@endsection
