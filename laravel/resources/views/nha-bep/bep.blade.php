
@extends('layouts.nha-bep')

@section('title', 'Màn hình nhà bếp | CampusBite')

@section('description', 'Màn hình nhà bếp CampusBite giúp nhân viên theo dõi và xử lý các đơn hàng.')

@section('body-class', 'kitchen-page')

@section('content')
    <div class="container">
        <p><a href="{{ route('bep.thu-cong') }}">Xử lý đơn thủ công (không cần JavaScript)</a></p>
        <noscript><p>JavaScript đang tắt. Vui lòng sử dụng chế độ xử lý đơn thủ công ở trên.</p></noscript>
    </div>

        <section class="kitchen-dashboard">
            <div class="container">

                <!-- Tiêu đề -->
                <div class="page-heading">

                    <p class="section-label">
                        Khu vực nhân viên
                    </p>

                    <h1>Quản lý đơn hàng nhà bếp</h1>

                    <p class="section-description">
                        Theo dõi các đơn hàng cần chuẩn bị và cập nhật
                        tiến độ thực hiện món ăn.
                    </p>

                </div>

                <!-- Tổng quan đơn hàng -->
                <section class="kitchen-overview">

                    <h2 class="section-title">Tổng quan đơn hàng</h2>

                    <div class="overview-list">

                        <article class="overview-card overview-new">
                            <h3>Đơn mới</h3>

                            <p class="overview-number" id="dem-moi">0</p>

                            <p>Đơn đang chờ tiếp nhận</p>
                        </article>

                        <article class="overview-card overview-preparing">
                            <h3>Đang chuẩn bị</h3>

                            <p class="overview-number" id="dem-dang-lam">0</p>

                            <p>Đơn đang được thực hiện</p>
                        </article>

                        <article class="overview-card overview-ready">
                            <h3>Sẵn sàng</h3>

                            <p class="overview-number" id="dem-san-sang">0</p>

                            <p>Đơn chờ khách nhận</p>
                        </article>

                    </div>

                </section>


<section class="kitchen-update">
    <h2>Cảnh báo đơn hàng mới</h2>

    <button type="button" id="ht08-am"
            class="button button-secondary">
        Bật âm báo
    </button>

    <button type="button" id="ht08-thong-bao"
            class="button button-secondary">
        Bật thông báo
    </button>

    <p id="ht08-tt-am" role="status"></p>
    <p id="ht08-tt-thong-bao" role="status"></p>
    <p id="ht08-don-moi" role="status"></p>
</section>

<!-- Bảng điều phối đơn hàng -->

                <section class="kitchen-order-board">

                    <h2 class="section-title">
                        Bảng điều phối đơn hàng
                    </h2>

                    <div class="order-columns">

                        <!-- CỘT 1: ĐƠN MỚI -->
                        <section class="order-column new-orders">

                            <h3>Đơn mới</h3>

                            <div id="ds-don-moi">
                             <p>Đang tải đơn hàng...</p>
                            </div>

                        </section>

                        <!-- CỘT 2: ĐANG CHUẨN BỊ -->
                        <section class="order-column preparing-orders">

                            <h3>Đang chuẩn bị</h3>

                            <div id="ds-don-dang-lam">
                             <p>Đang tải đơn hàng...</p>
                            </div>

                        </section>

                        <!-- CỘT 3: SẴN SÀNG -->
                        <section class="order-column ready-orders">

                            <h3>Sẵn sàng nhận món</h3>

                            <div id="ds-don-san-sang">
                             <p>Đang tải đơn hàng...</p>
                            </div>

                        </section>

                    </div>

                </section>

                <!-- Quy trình xử lý đơn hàng -->
                <section class="kitchen-workflow">

                    <h2 class="section-title">
                        Quy trình xử lý đơn hàng
                    </h2>

                    <ol class="kitchen-workflow-list">

                        <li>
                            <strong>Tiếp nhận:</strong>
                            Kiểm tra đơn hàng mới và thông tin thanh toán.
                        </li>

                        <li>
                            <strong>Chuẩn bị:</strong>
                            Thực hiện món ăn theo số lượng và tùy chọn của khách.
                        </li>

                        <li>
                            <strong>Sẵn sàng:</strong>
                            Cập nhật khi món ăn đã hoàn tất và chờ giao.
                        </li>

                        <li>
                            <strong>Hoàn tất:</strong>
                            Xác nhận khách đã nhận món.
                        </li>

                    </ol>

                    <p class="form-note">
                        Đơn đã hủy không được chuyển vào quy trình chuẩn bị.
                        Mỗi lần thay đổi trạng thái cần được ghi nhận trong
                        lịch sử xử lý đơn hàng.
                    </p>

                </section>

                <!-- Cập nhật dữ liệu -->

<section class="kitchen-update" id="khu-vuc-qr-nhan-mon">
    <h2>Quét QR nhận món</h2>

    <p>Quét mã QR của khách hàng để tra cứu đơn nhận tại quầy.</p>

    <div id="qr-reader"></div>

    <p>
        <button type="button" id="btn-mo-camera">
            Mở camera
        </button>

        <button type="button" id="btn-tat-camera" disabled>
            Tắt camera
        </button>
    </p>

    <p>
        <label for="anh-qr-nhan-mon">
            Hoặc chọn ảnh mã QR:
        </label>

        <input type="file"
               id="anh-qr-nhan-mon"
               accept="image/png,image/jpeg,image/webp">
    </p>

    <p id="thong-bao-qr" role="status"></p>

    <div id="ket-qua-qr" hidden>
        <h3>Thông tin đơn hàng</h3>

        <p>Mã đơn: <strong id="qr-ma-don"></strong></p>

        <p>Tổng tiền: <strong id="qr-tong-tien"></strong></p>

        <p>Thanh toán: <strong id="qr-thanh-toan"></strong></p>
<p>
    <button type="button" id="btn-qr-thu-tien" disabled>
        Xác nhận thu tiền mặt
    </button>

    <button type="button" id="btn-qr-giao-mon" disabled>
        Xác nhận giao món bằng QR
    </button>
</p>
        <a id="qr-chi-tiet-don">
            Xem chi tiết và xử lý đơn hàng
        </a>
    </div>
</section>

                <section class="kitchen-update">

                    <h2 class="section-title">
                        Cập nhật dữ liệu
                    </h2>

                    <p>
    Màn hình nhà bếp tự động kiểm tra đơn hàng
    sau mỗi 4 giây thông qua Fetch API. Hệ thống chỉ nhận dữ liệu đơn mới, đơn thay đổi và mã đơn không còn trên bảng.
</p>

<p id="lan-cap-nhat" role="status">
    Chưa cập nhật dữ liệu.
</p>

<p id="loi-bep" role="alert" hidden></p>

<p id="thong-bao-bep" role="status" hidden></p>

                </section>

            </div>
        </section>


@endsection

@push('scripts')
    <script src="{{ asset('js/05-bep.js') }}"></script>
    <script src="{{ asset('js/vendor/html5-qrcode.min.js') }}"></script>
    <script src="{{ asset('js/17-qr-nhan-mon.js') }}"></script>
@endpush
