@extends('layouts.app')
@section('title', 'Xác nhận xóa món | CampusBite')
@section('body-class', 'cart-page')
@push('styles')
    @foreach(['01-bien', '02-chuan-hoa', '03-bo-cuc', '04-thanh-phan', '05-tien-ich'] as $css)
        <link rel="stylesheet" href="{{ asset('css/' . $css . '.css') }}">
    @endforeach
@endpush
@section('content')
<section class="cart-section"><div class="container">
    <h1>Xác nhận xóa món</h1>
    <p>Bạn có muốn xóa {{ $dong['ten'] }} ({{ $dong['so_luong'] }} phần) khỏi giỏ hàng không?</p>
    <form method="post" action="{{ route('ht04.gio.xoa', ['id' => $dong['id']]) }}">
        @include('partials.csrf-field')
        @method('DELETE')
        <div class="form-actions">
            <button type="submit" class="button button-primary">Xác nhận xóa</button>
            <a href="{{ route('ht04.gio.xem') }}" class="button button-secondary">Quay lại giỏ hàng</a>
        </div>
    </form>
</div></section>
@endsection
