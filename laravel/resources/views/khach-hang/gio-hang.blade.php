@extends('layouts.app')

@section('title', 'Giỏ hàng | CampusBite')

@section('description', 'Kiểm tra các món ăn đã chọn, tùy chỉnh số lượng và xem tổng tiền trước khi đặt hàng tại CampusBite.')

@section('body-class', 'cart-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">

    <style>
        #nut-dat-hang[aria-disabled="true"] {
            opacity: 0.5;
            cursor: not-allowed;
        }
    </style>

    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.css') }}">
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
                    <p>Đang tải giỏ hàng...</p>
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
                                <dd id="tam-tinh-gio">0 đồng</dd>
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
                                    <strong id="tong-cong" aria-live="polite">0 đồng</strong>
                                </dd>
                            </div>

                        </dl>

                        <p class="cart-summary-note">
                             Tổng tiền được cập nhật theo số lượng và tùy chọn.
                             Giá chính thức sẽ được máy chủ kiểm tra khi đặt hàng.
                        </p>

                        <a href="dat-hang.html"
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
                        Giỏ hàng được dự kiến lưu trong Session
                        khi triển khai chức năng phía máy chủ.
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