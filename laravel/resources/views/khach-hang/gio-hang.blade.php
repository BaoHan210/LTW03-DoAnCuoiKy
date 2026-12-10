@extends('layouts.app')

@section('title', 'Giỏ hàng | CampusBite')

@section('description', 'Kiểm tra các món ăn đã chọn, tùy chỉnh số lượng và xem tổng tiền trước khi đặt hàng tại CampusBite.')

@section('body-class', 'cart-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">


    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.min.css') }}">
@endpush

    @section('content')

        <!-- Giỏ hàng -->
        <section class="cart-section">
            <div class="container">

                <p class="section-label">
                    Kiểm tra lựa chọn của bạn
                </p>

                <h1 class="section-title">Giỏ hàng của tôi</h1>

                <p class="section-description">
                    Xem lại món ăn và số lượng đã chọn trước khi chuyển
                    sang bước đặt hàng.
                </p>

                <div class="cart-content">

                    <!-- Danh sách món ăn -->
                    <section class="cart-items-section">

                        <h2>Món ăn đã chọn</h2>


                    <!-- Danh sách món ăn được tải bằng JavaScript -->
                    <div id="danh-sach-gio">
                    @forelse($gioHang['items'] as $item)
        <article class="cart-item">
            @if($item['hop_le'])
                @php
                    $anh = $item['hinh_anh'] ?? '';
                    $anhHopLe = is_string($anh) && preg_match('~^(?:/?images/|/api/anh-mon/)[a-zA-Z0-9_./%-]+$~D', $anh) && !str_contains($anh, '..');
                @endphp
                @if($anhHopLe)
                    <figure><img src="{{ url('/' . ltrim($anh, '/')) }}" alt="{{ $item['ten'] }}" width="180" height="140"><figcaption>{{ $item['ten'] }}</figcaption></figure>
                @endif
                <div class="cart-item-information">
                    <h3>{{ $item['ten'] }}</h3>
                    <p class="cart-item-code">Mã món: {{ $item['ma_mon'] }}</p>
                    <p class="cart-item-price">Đơn giá: {{ number_format($item['don_gia'], 0, ',', '.') }} đ</p>
                    <p>Tùy chọn: {{ implode(', ', array_column($item['tuy_chon'], 'ten')) ?: 'Không có' }}</p>
                    <p>Ghi chú: {{ $item['ghi_chu'] ?: 'Không có' }}</p>
                    <form method="post" action="{{ route('ht04.gio.cap-nhat', ['id' => $item['id']]) }}" class="quantity-control">
                        @include('partials.csrf-field')
                        @method('PUT')
                        <label>Số lượng <input name="so_luong" type="number" min="1" max="20" step="1" value="{{ $item['so_luong'] }}" required></label>
                        <button type="submit" class="button button-secondary">Cập nhật</button>
                    </form>
                    <p class="cart-item-total">Thành tiền: <strong>{{ number_format($item['thanh_tien'], 0, ',', '.') }} đ</strong></p>
                </div>
            @else
                <div class="cart-item-information"><h3>{{ $item['ten'] }}</h3>
                    @foreach($item['errors'] as $dsLoi)
                        @foreach($dsLoi as $loi)<p>{{ $loi }}</p>@endforeach
                    @endforeach
                </div>
            @endif
            <a class="button button-secondary cart-remove" href="{{ route('ht04.gio.xac-nhan-xoa', ['id' => $item['id']]) }}">Xóa món</a>
        </article>
    @empty
        <p>Giỏ hàng của bạn đang trống.</p>
    @endforelse
    @if(!$gioHang['hop_le'])<p role="alert">Có món không còn hợp lệ. Vui lòng xóa và chọn lại.</p>@endif
                    </div>

                    <!-- Thông báo lỗi -->
                    <p id="loi-gio-hang" role="alert" hidden></p>

                    <!-- Thông báo thành công -->
                    <p id="thong-bao-gio-hang" role="status" hidden></p>


                    </section>

                    <!-- Tổng quan đơn hàng -->
                    <aside class="cart-summary">

                        <h2>Tổng quan đơn hàng</h2>

                        <dl>

                            <div class="summary-row">
                                <dt>Tạm tính</dt>
                                <dd id="tam-tinh-gio">{{ number_format($gioHang['tong_tien'], 0, ',', '.') }} đ</dd>
                            </div>

                            <div class="summary-row">
                                <dt>Phí giao hàng</dt>
                                <dd>0 đồng</dd>
                            </div>

                            <div class="summary-row">
                                <dt>Giảm giá</dt>
                                <dd>0 đồng</dd>
                            </div>

                            <div class="summary-total">
                                <dt>Tổng cộng</dt>
                                <dd>
                                    <strong id="tong-cong" aria-live="polite">{{ number_format($gioHang['tong_tien'], 0, ',', '.') }} đ</strong>
                                </dd>
                            </div>

                        </dl>

                        <p class="cart-summary-note">
                             Tổng tiền được cập nhật theo số lượng và tùy chọn.
                             Giá chính thức sẽ được máy chủ kiểm tra khi đặt hàng.
                        </p>

                        <a @if($gioHang['hop_le'] && count($gioHang['items'])) href="{{ route('ht04.dat-hang') }}" @else aria-disabled="true" @endif
   class="button button-primary"
   id="nut-dat-hang">
    Tiến hành đặt hàng
</a>

                        <p class="continue-shopping">
                            <a href="danh-sach.html">
                                Tiếp tục chọn món
                            </a>
                        </p>

                    </aside>

                </div>
            </div>
        </section>

        <!-- Lưu ý về giỏ hàng -->
        <section class="cart-policy-section">
            <div class="container">

                <h2 class="section-title">Lưu ý về giỏ hàng</h2>

                <ul>
                    <li>
                        Khách hàng cần đăng nhập để tiến hành đặt hàng.
                    </li>

                    <li>
                        Số lượng mỗi món không vượt quá 20 phần
                        trong một lựa chọn.
                    </li>

                    <li>
                        Giá và tình trạng món ăn sẽ được kiểm tra lại
                        khi gửi đơn hàng.
                    </li>

                    <li>
                        Giỏ hàng được lưu trong Session của bạn.
                    </li>
                </ul>

            </div>
        </section>

    @endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/04-gio-hang.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush
