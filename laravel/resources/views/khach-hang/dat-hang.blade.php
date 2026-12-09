@extends('layouts.app')

@section('title', 'Đặt hàng | CampusBite')

@section('description', 'Xác nhận thông tin đặt món, chọn hình thức nhận hàng và khung giờ nhận món tại CampusBite.')

@section('body-class', 'checkout-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.css') }}">
@endpush

    @section('content')

        <!-- Khu vực đặt hàng -->
        <section class="checkout-section">
            <div class="container">

                <p class="section-label">Hoàn tất lựa chọn</p>

                <h1 class="section-title">Thông tin đặt hàng</h1>

                <p class="section-description">
                    Vui lòng kiểm tra thông tin người nhận, lựa chọn hình thức
                    nhận món và khung giờ phù hợp.
                </p>

                <form action="#" method="post"
      class="checkout-form" id="form-dat-hang">

                    <!-- 1. Thông tin người đặt hàng -->
                    <fieldset class="checkout-customer">
                        <legend>1. Thông tin người đặt hàng</legend>

                        <div class="form-group">
                            <label for="customer-name">
                                Họ và tên *
                            </label>

                            <input
                                type="text"
                                id="customer-name"
                                name="customer_name"
                                placeholder="Nhập họ và tên"
                                autocomplete="name"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="customer-phone">
                                Số điện thoại *
                            </label>

                            <input
                                type="tel"
                                id="customer-phone"
                                name="customer_phone"
                                placeholder="Nhập số điện thoại"
                                pattern="0[0-9]{9}"
                                title="Số điện thoại gồm 10 chữ số và bắt đầu bằng số 0."
                                maxlength="10"
                                autocomplete="tel"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="customer-email">Email</label>

                            <input
                                type="email"
                                id="customer-email"
                                name="customer_email"
                                placeholder="example@email.com"
                                autocomplete="email"
                            >
                        </div>

                    </fieldset>

                    <!-- 2. Hình thức nhận món -->
                    <fieldset class="checkout-method">
                        <legend>2. Hình thức nhận món</legend>

                        <div class="form-group receiving-option">

                            <input
                                type="radio"
                                id="pickup"
                                name="receiving_method"
                                value="pickup"
                                required
                            >

                            <label for="pickup">
                                Nhận món tại quầy
                            </label>

                        </div>

                        <div class="form-group receiving-option">

                            <input
                                type="radio"
                                id="delivery"
                                name="receiving_method"
                                value="delivery"
                            >

                            <label for="delivery">
                                Giao hàng trong khuôn viên trường
                            </label>

                        </div>

                        <div class="form-group">
                            <label for="receiving-location">
                                Địa điểm nhận món *
                            </label>

                            <select
                                id="receiving-location"
                                name="receiving_location"
                                required
                            >
                                <option value="">-- Chọn địa điểm --</option>
                                <option value="counter">Quầy nhận món</option>
                                <option value="building-a">Tòa nhà A</option>
                                <option value="building-b">Tòa nhà B</option>
                                <option value="library">Thư viện</option>
                                <option value="other">Địa điểm khác trong trường</option>
                            </select>

                        </div>

                        <p class="form-note">
                            Địa điểm giao hàng chỉ áp dụng trong khuôn viên trường.
                            Nếu nhận tại quầy, khách hàng vui lòng đến quầy nhận món.
                        </p>

                    </fieldset>

                    <!-- 3. Ngày và khung giờ nhận món -->
                    <fieldset class="checkout-time">
                        <legend>3. Ngày và khung giờ nhận món</legend>

                        <div class="form-group">
                            <label for="receiving-date">
                                Ngày nhận món *
                            </label>

                            <input
                                type="date"
                                id="receiving-date"
                                name="receiving_date"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="receiving-time">
                                Khung giờ nhận món *
                            </label>

                            <select
                                id="receiving-time"
                                name="receiving_time"
                                required
                            ><option value="">-- Chọn khung giờ --</option></select>

                        </div>

                        <p class="form-note">
                            Các khung giờ được chia thành từng khoảng 15 phút.
                            Sức chứa được sử dụng chung cho cả nhận tại quầy
                            và giao hàng. Khung giờ thực tế phụ thuộc vào số
                            lượng chỗ còn lại tại thời điểm đặt hàng.
                        </p>

                    </fieldset>

                    <!-- 4. Ghi chú đơn hàng -->
                    <fieldset class="checkout-note">
                        <legend>4. Ghi chú đơn hàng</legend>

                        <div class="form-group">
                            <label for="order-note">
                                Ghi chú cho nhà bếp
                            </label>

                            <textarea
                                id="order-note"
                                name="order_note"
                                rows="4"
                                maxlength="500"
                                placeholder="Ví dụ: Ít cay, không lấy hành..."
                            ></textarea>

                        </div>

                    </fieldset>

                    <fieldset><legend>5. Thanh toán</legend><p>Tiền mặt khi nhận món. MoMo chưa được kích hoạt.</p></fieldset>
<!-- 6. Tóm tắt đơn hàng -->
                    <section class="checkout-summary">

                        <h2>6. Tóm tắt đơn hàng</h2>

<div class="checkout-table-scroll"
     role="region"
     aria-label="Bảng tóm tắt đơn hàng"
     tabindex="0">

    <table class="checkout-table">

        <caption>
            Danh sách món ăn đã chọn trong giỏ hàng
        </caption>

                                <thead>
                                    <tr>
                                        <th scope="col">Tên món</th>
                                        <th scope="col">Số lượng</th>
                                        <th scope="col">Đơn giá</th>
                                        <th scope="col">Thành tiền</th>
                                    </tr>
                                </thead>

                                <tbody id="ds-mon-dat-hang">
    <tr>
        <td colspan="4">Đang tải giỏ hàng...</td>
    </tr>
</tbody>

                                <tfoot>
                                    <tr>
                                        <th scope="row" colspan="3">
                                            Tổng cộng
                                        </th>

                                        <td>
                                            <strong id="tong-tien-dat-hang">0 đồng</strong>
                                        </td>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>

                        <p class="form-note">
    Thông tin món ăn và tổng tiền được lấy từ giỏ hàng.
    Hệ thống thực tế sẽ kiểm tra lại giá, số lượng
    và sức chứa khung giờ ở phía máy chủ.
</p>

<p id="loi-dat-hang" role="alert" hidden></p>

<p id="thong-bao-dat-hang" role="status" hidden></p>

                    </section>

                    <!-- Nút thao tác -->
                    <div class="form-actions checkout-actions">

                        <button type="submit"
        class="button button-primary"
        id="nut-xac-nhan-dat-hang"
        disabled>
    Xác nhận đặt hàng
</button>

                        <a href="gio-hang.html" class="button button-secondary">
                            Quay lại giỏ hàng
                        </a>

                    </div>

                </form>
            </div>
        </section>

    @endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/07-dat-hang.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush