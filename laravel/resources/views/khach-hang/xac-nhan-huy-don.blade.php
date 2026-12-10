@extends('layouts.app')
@section('title', 'Xác nhận hủy đơn | CampusBite')
@section('body-class', 'tracking-page')
@push('styles')
    @foreach(['01-bien','02-chuan-hoa','03-bo-cuc','04-thanh-phan','05-tien-ich','06-tuong-tac-c4'] as $css)
        <link rel="stylesheet" href="{{ asset('css/'.$css.'.css') }}">
    @endforeach
@endpush
@section('content')
<section class="order-tracking-section">
    <div class="container">
        <h1>Xác nhận hủy đơn hàng</h1>
        <p>Mã đơn: <strong>{{ $don['ma_don'] }}</strong></p>
        <p>Tổng tiền: {{ number_format((int)$don['tong_tien'],0,',','.') }} đ</p>
        <p>Bạn có chắc muốn hủy đơn hàng này? Thao tác sẽ hoàn trả một chỗ nhận món nếu đơn vẫn đủ điều kiện hủy.</p>
        <form method="post" action="{{ route('ht04.don.huy',['id'=>$don['id']]) }}">
            @include('partials.csrf-field')
            <div class="form-actions">
                <button type="submit" class="button button-primary">Xác nhận hủy đơn</button>
                <a href="{{ route('ht04.don.xem',['id'=>$don['id']]) }}" class="button button-secondary">Quay lại</a>
            </div>
        </form>
    </div>
</section>
@endsection
