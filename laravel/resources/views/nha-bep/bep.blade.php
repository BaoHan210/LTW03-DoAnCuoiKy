
@extends('layouts.nha-bep')

@section('title', 'Màn hình nhà bếp | CampusBite')

@section('description', 'Màn hình nhà bếp CampusBite giúp nhân viên theo dõi và xử lý các đơn hàng.')

@section('body-class', 'kitchen-page')

@section('content')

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
@endpush
