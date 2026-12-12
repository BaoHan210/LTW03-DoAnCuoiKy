@extends('layouts.nha-bep')

@section('title', 'Chi tiết đơn hàng nhà bếp | CampusBite')

@section('description', 'Xem chi tiết món ăn, tùy chọn và thông tin xử lý đơn hàng dành cho nhân viên nhà bếp CampusBite.')

@section('body-class', 'kitchen-page kitchen-detail-page')

@section('content')
    <div class="container">
        <p><a href="{{ route('bep.thu-cong') }}">Xử lý đơn thủ công (không cần JavaScript)</a></p>
        <noscript><p>JavaScript đang tắt. Vui lòng sử dụng chế độ xử lý đơn thủ công ở trên.</p></noscript>
    </div>

        <section class="kitchen-order-detail-section">
            <div class="container">

                <p class="section-label">Khu vực nhân viên</p>

                <h1 class="section-title">
                    Chi tiết đơn hàng
                </h1>

                <!-- Điều hướng phân cấp -->
                <nav class="breadcrumb" aria-label="Đường dẫn trang">
                    <ol>
                        <li>
                            <a href="bep.html">
                                Màn hình nhà bếp
                            </a>
                        </li>

                        <li aria-current="page">
                            Chi tiết đơn hàng
                        </li>
                    </ol>
                </nav>

                <!-- Chi tiết đơn hàng -->
                <p id="loi-tai-don-bep" role="alert" hidden></p>

<article class="order-detail-card"
         id="the-chi-tiet-bep" hidden>


<header class="order-detail-header">

    <div>
        <h2 id="bep-ma-don">Chi tiết đơn hàng</h2>

        <p class="kitchen-order-date" id="bep-ngay-dat">
            Ngày đặt: --
        </p>
    </div>

    <p class="order-status status"
       id="bep-trang-thai-don"
       role="status">
        Chưa có dữ liệu
    </p>

</header>



<!-- Thông tin khách hàng -->
<section class="customer-information">

    <h2>Thông tin khách hàng</h2>

    <dl>
        <div>
            <dt>Họ và tên</dt>
            <dd id="bep-nguoi-nhan">--</dd>
        </div>

        <div>
            <dt>Số điện thoại</dt>
            <dd id="bep-so-dien-thoai">--</dd>
        </div>

        <div>
            <dt>Hình thức nhận món</dt>
            <dd id="bep-hinh-thuc-nhan">--</dd>
        </div>

        <div>
            <dt>Địa điểm nhận</dt>
            <dd id="bep-dia-diem">--</dd>
        </div>

        <div>
            <dt>Khung giờ nhận</dt>
            <dd class="kitchen-detail-time"
                id="bep-gio-nhan">--</dd>
        </div>
    </dl>

</section>



<!-- Danh sách món ăn -->
<section class="ordered-items">

    <h2>Danh sách món ăn</h2>

    <div id="bep-ds-mon">
        <p>Đang tải danh sách món ăn...</p>
    </div>

</section>


                    <!-- Ghi chú khách hàng -->
                    <section class="kitchen-notes">

                        <h2>Ghi chú của khách hàng</h2>

                        <p id="bep-ghi-chu">--</p>

                    </section>


<!-- Tổng kết đơn hàng -->
<section class="order-total">

    <h2>Tổng kết đơn hàng</h2>

    <dl>
        <div>
            <dt>Tổng tiền món ăn</dt>
            <dd id="bep-tong-tien-mon">--</dd>
        </div>

        <div>
            <dt>Phí giao hàng</dt>
            <dd id="bep-phi-giao-hang">--</dd>
        </div>

        <div class="kitchen-total-row">
            <dt>Tổng thanh toán</dt>
            <dd>
                <strong id="bep-tong-thanh-toan">--</strong>
            </dd>
        </div>
    </dl>

</section>


                    <!-- Trạng thái thanh toán -->
                    <section class="order-payment-status">

                        <h2>Trạng thái thanh toán</h2>

                        <dl>
                            <div>
                                <dt>Phương thức</dt>
                                <dd id="bep-phuong-thuc-tt">Chưa có dữ liệu</dd>
                            </div>

                            <div>
                                <dt>Trạng thái</dt>
                                <dd>
                                    <span class="status" id="bep-trang-thai-tt">
                                        Chưa có dữ liệu
                                    </span>
                                </dd>
                            </div>
                        </dl>

</section>


                    <!-- Cập nhật tiến độ -->
                    <section class="kitchen-processing">

                        <h2>Cập nhật tiến độ chuẩn bị</h2>

                        <form action="#"
      method="post"
      class="kitchen-status-form"
      id="form-cap-nhat-bep">

                            <fieldset>

                                <legend>Trạng thái đơn hàng</legend>

                                <div class="form-group kitchen-status-option option-new">

                                    <input
                                        type="radio"
                                        id="status-new"
                                        name="order_status"
                                        value="moi"
                                    >

                                    <label for="status-new">
                                        Mới tiếp nhận
                                    </label>

                                </div>

                                <div class="form-group kitchen-status-option option-preparing">

                                    <input
    type="radio"
    id="status-preparing"
    name="order_status"
    value="dang_lam"
>

                                    <label for="status-preparing">
                                        Đang chuẩn bị
                                    </label>

                                </div>

                                <div class="form-group kitchen-status-option option-ready">

                                    <input
                                        type="radio"
                                        id="status-ready"
                                        name="order_status"
                                        value="san_sang"
                                    >

                                    <label for="status-ready">
                                        Sẵn sàng nhận món
                                    </label>

                                </div>

                                <div class="form-group kitchen-status-option option-completed">

                                    <input
                                        type="radio"
                                        id="status-completed"
                                        name="order_status"
                                        value="da_nhan"
                                    >

                                    <label for="status-completed">
                                        Đã nhận món
                                    </label>

                                </div>

                            </fieldset>

                            <button type="submit"
        class="button button-primary"
        id="nut-cap-nhat-bep"
        disabled>
    Cập nhật trạng thái
</button>

                        </form>

                        <p id="loi-chi-tiet-bep" role="alert" hidden></p>

<p id="thong-bao-chi-tiet-bep" role="status" hidden></p>

                        <p class="form-note">
                            Trạng thái chỉ được chuyển theo đúng quy trình:
                            mới tiếp nhận, đang chuẩn bị, sẵn sàng nhận món
                            và đã nhận món. Mỗi lần chuyển trạng thái cần
                            được lưu vào lịch sử xử lý đơn hàng.
                        </p>

                    </section>

<!-- Lịch sử thay đổi trạng thái đơn hàng -->
<section class="order-history" id="lich-su-don-bep">

    <h2>Lịch sử thay đổi trạng thái</h2>

    <p class="form-note">
        Ghi nhận các lần cập nhật trạng thái
        xử lý đơn hàng của nhà bếp.
    </p>

    <div id="bep-ds-lich-su">
        <p>Chưa có lịch sử thay đổi trạng thái.</p>
    </div>

</section>

                </article>

                <!-- Nút quay lại -->
                <div class="page-actions">

                    <a href="bep.html"
                       class="button button-secondary">

                        Quay lại màn hình nhà bếp

                    </a>

                </div>

            </div>
        </section>

@endsection

@push('scripts')
    <script src="{{ asset('js/08-chi-tiet-don-bep.js') }}"></script>
@endpush

@push('after-navigation-scripts')
    <script src="{{ asset('js/16-thanh-toan-bep.js') }}"></script>
@endpush
