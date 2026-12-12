@extends('layouts.nha-bep')
@section('title', 'Xử lý đơn thủ công | CampusBite')
@section('body-class', 'kitchen-page')
@section('content')
<section class="kitchen-dashboard">
    <div class="container">
        <h1>Xử lý đơn hàng thủ công</h1>
        <p>Đơn được xếp theo giờ nhận. Tải lại trang để cập nhật dữ liệu.</p>
        <p><a href="{{ route('bep.thu-cong') }}">Cập nhật danh sách</a> · <a href="{{ url('/bep.html') }}">Màn hình nhà bếp</a></p>
        @php
            $ten = ['moi' => 'Đơn mới', 'dang_lam' => 'Đang chuẩn bị', 'san_sang' => 'Sẵn sàng nhận món'];
            $tiep = ['moi' => 'dang_lam', 'dang_lam' => 'san_sang', 'san_sang' => 'da_nhan'];
            $nut = ['moi' => 'Tiếp nhận đơn', 'dang_lam' => 'Hoàn thành món', 'san_sang' => 'Xác nhận đã nhận'];
        @endphp
        <div class="order-columns">
            @foreach($ten as $tt => $nhan)
                <section class="order-column">
                    <h2>{{ $nhan }}</h2>
                    @forelse($dsDon->where('trang_thai', $tt) as $don)
                        <article class="kitchen-order-card">
                            <h3>Đơn {{ $don['ma_don'] }}</h3>
                            <p>Giờ nhận: {{ $don['gio_nhan'] }}</p>
                            <p>Khách: {{ $don['nguoi_nhan'] }}</p>
                            <p>{{ $don['hinh_thuc_nhan'] }} – {{ $don['dia_diem'] }}</p>
                            @if($don['so_dien_thoai'])<p>Liên hệ: {{ $don['so_dien_thoai'] }}</p>@endif
                            <ul class="kitchen-item-list">
                                @foreach($don['mon_an'] as $mon)
                                    <li>{{ $mon['ten'] }} × {{ $mon['so_luong'] }}
                                        <p>{{ implode(', ', $mon['tuy_chon']) }}</p>
                                        <p>{{ $mon['ghi_chu'] }}</p>
                                    </li>
                                @endforeach
                            </ul>
                            <p>Ghi chú: {{ $don['ghi_chu'] ?: 'Không có' }}</p>
                            <p>Tổng tiền: {{ number_format($don['tong_tien'], 0, ',', '.') }} đ</p>
                            <p>Thanh toán: {{ $don['thanh_toan']['trang_thai'] === 'da_thanh_toan' ? 'Đã thanh toán' : 'Chưa thanh toán' }}</p>
                            @if($tt === 'san_sang' && $don['thanh_toan']['trang_thai'] !== 'da_thanh_toan')
                                @if($don['thanh_toan']['phuong_thuc'] === 'Tiền mặt' && $don['thanh_toan']['trang_thai'] === 'chua_thanh_toan')
                                    <form method="post" action="{{ route('bep.thu-cong.thu-tien', ['id' => $don['id']]) }}">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <label><input type="checkbox" name="xac_nhan" value="1" required> Đã thu đủ tiền mặt</label>
                                        <button class="button button-primary" type="submit">Xác nhận thu tiền</button>
                                    </form>
                                @else
                                    <p>Chưa đủ điều kiện giao món.</p>
                                @endif
                            @else
                                <form method="post" action="{{ route('bep.thu-cong.trang-thai', ['id' => $don['id']]) }}">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                    <input type="hidden" name="trang_thai" value="{{ $tiep[$tt] }}">
                                    <button type="submit" class="button button-primary">{{ $nut[$tt] }}</button>
                                </form>
                            @endif
                            <details><summary>Lịch sử xử lý</summary>
                                <ul>@foreach($don['lich_su'] as $muc)<li>{{ $muc['trang_thai_moi'] }} – {{ $muc['thoi_gian'] }}</li>@endforeach</ul>
                            </details>
                        </article>
                    @empty
                        <p>Không có đơn hàng.</p>
                    @endforelse
                </section>
            @endforeach
        </div>
    </div>
</section>
@endsection
