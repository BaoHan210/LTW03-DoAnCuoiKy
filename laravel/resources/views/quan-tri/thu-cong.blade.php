@extends('layouts.quan-tri')
@section('title', 'Quản trị thủ công | CampusBite')
@section('content')
@php
    $tien = fn($v) => number_format((int) $v, 0, ',', '.') . ' đ';
    $tt = ['moi'=>'Mới','dang_lam'=>'Đang làm','san_sang'=>'Sẵn sàng','da_nhan'=>'Đã nhận','da_huy'=>'Đã hủy','mo'=>'Mở','dong'=>'Đóng','da_day'=>'Đã đầy','da_qua'=>'Đã qua'];
@endphp
<section class="container">
    <h1>Quản trị thủ công</h1>
    <p>Gửi biểu mẫu trực tiếp tới máy chủ, không cần JavaScript.</p>
    <nav aria-label="Chức năng quản trị thủ công">
        <a class="button button-secondary" href="{{ route('qt.thu-cong',['muc'=>'khung-gio']) }}">Khung giờ</a>
        <a class="button button-secondary" href="{{ route('qt.thu-cong',['muc'=>'don-hang']) }}">Đơn hàng</a>
        <a class="button button-secondary" href="{{ route('qt.thu-cong',['muc'=>'thong-ke']) }}">Thống kê</a>
    </nav>
    @if($muc === 'khung-gio')
        <section class="admin-panel">
            <h2>{{ isset($sua) ? 'Sửa khung giờ' : 'Tạo khung giờ' }}</h2>
            <form class="admin-form" method="post" action="{{ isset($sua) ? route('qt.thu-cong.sua',['id'=>$sua['id']]) : route('qt.thu-cong.them') }}">
                @csrf
                <label for="tc-ngay">Ngày nhận</label>
                <input id="tc-ngay" name="ngay_nhan" type="date" required value="{{ $sua['ngay_nhan'] ?? old('ngay_nhan', now('Asia/Ho_Chi_Minh')->addDay()->toDateString()) }}">
                <label for="tc-bd">Giờ bắt đầu</label><input id="tc-bd" name="gio_bat_dau" type="time" required value="{{ substr($sua['gio_bat_dau'] ?? '10:00',0,5) }}">
                <label for="tc-kt">Giờ kết thúc</label><input id="tc-kt" name="gio_ket_thuc" type="time" required value="{{ substr($sua['gio_ket_thuc'] ?? '10:15',0,5) }}">
                <label for="tc-max">Sức chứa</label><input id="tc-max" name="so_don_toi_da" type="number" min="1" max="500" required value="{{ $sua['so_don_toi_da'] ?? 10 }}">
                <label for="tc-tt">Trạng thái</label><select id="tc-tt" name="trang_thai"><option value="mo" @selected(($sua['trang_thai'] ?? 'mo')==='mo')>Mở</option><option value="dong" @selected(($sua['trang_thai'] ?? '')==='dong')>Đóng</option></select>
                <button class="button button-primary" type="submit">Lưu khung giờ</button>
            </form>
        </section>
        <section class="admin-panel">
            <h2>Tạo khung giờ cho 7 ngày tới</h2>
            <form class="admin-form" method="post" action="{{ route('qt.thu-cong.hang-loat') }}">
                @csrf
                <label for="hl-bd">Giờ bắt đầu</label><input id="hl-bd" name="gio_bat_dau" type="time" value="10:00" required>
                <label for="hl-kt">Giờ kết thúc</label><input id="hl-kt" name="gio_ket_thuc" type="time" value="14:00" required>
                <label for="hl-max">Sức chứa mỗi khung</label><input id="hl-max" name="so_don_toi_da" type="number" min="1" max="500" value="10" required>
                <label for="hl-tt">Trạng thái</label><select id="hl-tt" name="trang_thai"><option value="mo">Mở</option><option value="dong">Đóng</option></select>
                <button class="button button-primary" type="submit">Tạo hàng loạt</button>
            </form>
        </section>
        <section class="admin-panel">
            <h2>Danh sách khung giờ</h2>
            <form method="get" class="admin-form" action="{{ route('qt.thu-cong',['muc'=>'khung-gio']) }}">
                <label for="loc-ngay">Ngày nhận</label><input id="loc-ngay" name="ngay_nhan" type="date" value="{{ request('ngay_nhan') }}">
                <button class="button button-secondary">Lọc</button>
            </form>
            @forelse($ds['data'] as $s)
                <article class="admin-panel">
                    <h3>{{ $s['ngay_nhan'] }} · {{ substr($s['gio_bat_dau'],0,5) }} – {{ substr($s['gio_ket_thuc'],0,5) }}</h3>
                    <p>{{ $s['so_don_da_dat'] }}/{{ $s['so_don_toi_da'] }} đơn · {{ $tt[$s['trang_thai_hien_thi']] ?? $s['trang_thai_hien_thi'] }}</p>
                    <a class="button button-secondary" href="{{ route('qt.thu-cong',['muc'=>'khung-gio','sua'=>$s['id']]) }}">Sửa</a>
                    @if($s['trang_thai_hien_thi'] !== 'da_qua')
                        <form method="post" action="{{ route('qt.thu-cong.trang-thai',['id'=>$s['id']]) }}">
                            @csrf
                            <input type="hidden" name="trang_thai" value="{{ $s['trang_thai']==='mo'?'dong':'mo' }}">
                            <button type="submit" class="button button-secondary">{{ $s['trang_thai']==='mo'?'Đóng':'Mở' }} khung giờ</button>
                        </form>
                    @endif
                </article>
            @empty <p>Không có khung giờ.</p> @endforelse
        </section>
    @elseif($muc === 'don-hang')
        <h2>Tra cứu đơn hàng</h2>
        <form class="admin-form" method="get" action="{{ route('qt.thu-cong',['muc'=>'don-hang']) }}">
            <label for="tc-tk">Mã đơn hoặc tên khách</label><input id="tc-tk" name="tu_khoa" value="{{ request('tu_khoa') }}" maxlength="150">
            <button class="button button-secondary">Tìm kiếm</button>
        </form>
        @isset($don)
            <section class="admin-panel">
                <h3>Chi tiết {{ $don['ma_don'] }}</h3>
                <p>{{ $don['khach_hang']['ho_ten'] }} · {{ $tien($don['tong_tien']) }}</p>
                <p>{{ $tt[$don['trang_thai']] ?? $don['trang_thai'] }} · {{ $don['trang_thai_thanh_toan']==='da_thanh_toan'?'Đã thanh toán':'Chưa thanh toán' }}</p>
                <ul>@foreach($don['mon_an'] as $mon)<li>{{ $mon['ten_mon'] }} × {{ $mon['so_luong'] }} – {{ $tien($mon['thanh_tien']) }} @foreach($mon['tuy_chon'] as $tc) · {{ $tc['ten_tuy_chon'] }} @endforeach</li>@endforeach</ul>
                <h4>Lịch sử</h4><ul>@foreach($don['lich_su'] as $ls)<li>{{ $tt[$ls['trang_thai_moi']] ?? $ls['trang_thai_moi'] }} · {{ $ls['ghi_chu'] }}</li>@endforeach</ul>
            </section>
        @endisset
        @forelse($ds['data'] as $d)
            <article class="admin-panel">
                <h3>{{ $d['ma_don'] }}</h3><p>{{ $d['khach_hang']['ho_ten'] }} · {{ $tien($d['tong_tien']) }} · {{ $tt[$d['trang_thai']] ?? $d['trang_thai'] }}</p>
                <a href="{{ route('qt.thu-cong',['muc'=>'don-hang','id'=>$d['id']]) }}">Xem chi tiết</a>
            </article>
        @empty <p>Không có đơn hàng.</p> @endforelse
    @else
        <h2>Báo cáo theo khoảng ngày</h2>
        <form class="admin-form" method="get" action="{{ route('qt.thu-cong',['muc'=>'thong-ke']) }}">
            <label for="tc-tu">Từ ngày</label><input id="tc-tu" type="date" name="tu_ngay" required value="{{ $baoCao['tu_ngay'] }}">
            <label for="tc-den">Đến ngày</label><input id="tc-den" type="date" name="den_ngay" required value="{{ $baoCao['den_ngay'] }}">
            <button class="button button-secondary">Xem báo cáo</button>
        </form>
        <p>Doanh thu: {{ $tien($baoCao['tong_quan']['tong_doanh_thu']) }}</p>
        <p>Tổng đơn: {{ $baoCao['tong_quan']['tong_don_hang'] }}</p>
        <p>Đơn hoàn thành: {{ $baoCao['tong_quan']['don_hoan_thanh'] }}</p>
        <p>Thời gian chờ trung bình: {{ $baoCao['thoi_gian_cho']['trung_binh_phut'] ?? 'Chưa có dữ liệu' }} phút</p>
        <h3>Món bán chạy</h3><ul>@forelse($baoCao['mon_ban_chay'] as $mon)<li>{{ $mon['ten_mon'] }} – {{ $mon['so_luong'] }} món</li>@empty<li>Chưa có dữ liệu.</li>@endforelse</ul>
        <h3>Doanh thu theo khung giờ</h3><ul>@forelse($baoCao['doanh_thu_theo_khung_gio'] as $s)<li>{{ $s['gio_bat_dau'] }} – {{ $s['gio_ket_thuc'] }}: {{ $tien($s['doanh_thu']) }}</li>@empty<li>Chưa có dữ liệu.</li>@endforelse</ul>
    @endif
    @isset($ds)
        <nav aria-label="Phân trang">
            @if($ds['current_page'] > 1)<a href="{{ route('qt.thu-cong',array_merge(request()->only('ngay_nhan','tu_khoa'),['muc'=>$muc,'page'=>$ds['current_page']-1])) }}">Trang trước</a>@endif
            <span>Trang {{ $ds['current_page'] }}/{{ $ds['last_page'] }}</span>
            @if($ds['current_page'] < $ds['last_page'])<a href="{{ route('qt.thu-cong',array_merge(request()->only('ngay_nhan','tu_khoa'),['muc'=>$muc,'page'=>$ds['current_page']+1])) }}">Trang sau</a>@endif
        </nav>
    @endisset
    <p><a href="{{ url('/quan-tri/'.$muc.'.html') }}">Về giao diện đầy đủ</a></p>
</section>
@endsection
