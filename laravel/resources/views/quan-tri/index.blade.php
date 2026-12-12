@extends('layouts.quan-tri')

@section('can-bieu-do', '1')

@section('title', 'Tổng quan quản trị | CampusBite')

@section('description', 'Bảng điều khiển quản trị CampusBite, tổng hợp đơn hàng, doanh thu và tình hình hoạt động.')

@section('body-class', 'admin-page admin-dashboard-page')

@section('content')

        <section class="admin-dashboard">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">

                    <p class="section-label">
                        Khu vực quản trị
                    </p>

                    <h1>Tổng quan hệ thống</h1>
                    <p><a class="button button-secondary" href="{{ route('qt.thu-cong',['muc'=>'thong-ke']) }}">Chế độ thủ công (không cần JavaScript)</a></p>

                    <p class="section-description">
                        Theo dõi hoạt động kinh doanh và quản lý
                        các chức năng của hệ thống CampusBite.
                    </p>

                </div>

                <!-- Thống kê tổng quan -->
                <section class="dashboard-statistics">

                    <h2 class="section-title">
                        Tình hình hoạt động
                    </h2>

                    <div class="statistics-grid">
    <article class="statistic-card statistic-orders">
        <h3>Tổng đơn hàng</h3>
        <p class="statistic-number" id="dash-total-orders">—</p>
        <p>Toàn bộ đơn hàng</p>
    </article>

    <article class="statistic-card statistic-processing">
        <h3>Đơn đang xử lý</h3>
        <p class="statistic-number" id="dash-processing">—</p>
        <p>Mới, đang làm và sẵn sàng</p>
    </article>

    <article class="statistic-card statistic-revenue">
        <h3>Tổng doanh thu</h3>
        <p class="statistic-number" id="dash-revenue">—</p>
        <p>Giao dịch thành công</p>
    </article>

    <article class="statistic-card statistic-products">
        <h3>Món ăn đang bán</h3>
        <p class="statistic-number" id="dash-active-dishes">—</p>
        <p>Đang kinh doanh</p>
    </article>

    <article class="statistic-card statistic-total">
        <h3>Tổng tài khoản</h3>
        <p class="statistic-number" id="dash-users">—</p>
        <p>Tất cả vai trò</p>
    </article>

    <article class="statistic-card statistic-products">
        <h3>Tổng danh mục</h3>
        <p class="statistic-number" id="dash-categories">—</p>
        <p>Danh mục món ăn</p>
    </article>

    <article class="statistic-card statistic-products">
        <h3>Đơn hoàn thành</h3>
        <p class="statistic-number" id="dash-completed">—</p>
        <p>Đơn đã nhận</p>
    </article>

    <article class="statistic-card statistic-orders">
        <h3>Tổng món ăn</h3>
        <p class="statistic-number" id="dash-total-dishes">—</p>
        <p>Tất cả tình trạng</p>
    </article>
    </div>

                </section>


<section class="admin-panel">
    <h2 class="section-title">Hoạt động trong ngày</h2>
    <div class="statistics-grid">
        <article class="statistic-card statistic-orders">
            <h3>Đơn hàng hôm nay</h3>
            <p class="statistic-number" id="dash-today-orders">—</p>
        </article>
        <article class="statistic-card statistic-revenue">
            <h3>Doanh thu hôm nay</h3>
            <p class="statistic-number" id="dash-today-revenue">—</p>
        </article>
    </div>
</section>

<div class="reports-grid">
    <section class="admin-panel">
        <h2 class="section-title">Trạng thái đơn hàng</h2>
        <div id="dash-order-chart"></div>
    </section>

    <section class="admin-panel">
        <h2 class="section-title">Tài khoản theo vai trò</h2>
        <div id="dash-role-chart"></div>
    </section>
</div>

<section class="admin-panel">
    <h2 class="section-title">Doanh thu 7 ngày gần nhất</h2>
    <div id="dash-revenue-chart"></div>
</section>
<!-- Đơn hàng gần đây -->
                <section class="dashboard-orders admin-panel">

                    <h2 class="section-title">
                        Đơn hàng gần đây
                    </h2>

                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng đơn hàng gần đây"
                         tabindex="0">

                        <table class="admin-table">

                            <caption>
                                Danh sách đơn hàng gần đây
                            </caption>

                            <thead>
                                <tr>
                                    <th scope="col">Mã đơn</th>
                                    <th scope="col">Khách hàng</th>
                                    <th scope="col">Thời gian nhận</th>
                                    <th scope="col">Tổng tiền</th>
                                    <th scope="col">Trạng thái</th>
                                    <th scope="col">Chi tiết</th>
                                </tr>
                            </thead>

                            <tbody id="dash-order-body">
        <tr><td colspan="6">Đang tải dữ liệu...</td></tr>
    </tbody>

                        </table>

                    </div>

                </section>

                <!-- Quản lý hệ thống -->
                <section class="dashboard-management">

                    <h2 class="section-title">
                        Quản lý hệ thống
                    </h2>

                    <div class="management-grid">

                        <article class="management-card">

                            <h3>Danh mục món ăn</h3>

                            <p>
                                Quản lý và phân loại các nhóm món ăn.
                            </p>

                            <a href="danh-muc.html"
                               class="button button-secondary">
                                Quản lý danh mục
                            </a>

                        </article>

                        <article class="management-card">

                            <h3>Món ăn</h3>

                            <p>
                                Thêm, chỉnh sửa và quản lý thông tin món ăn.
                            </p>

                            <a href="mon-an.html"
                               class="button button-secondary">
                                Quản lý món ăn
                            </a>

                        </article>

                        <article class="management-card">

                            <h3>Tùy chọn món</h3>

                            <p>
                                Thiết lập nhóm tùy chọn và các lựa chọn đi kèm.
                            </p>

                            <a href="tuy-chon.html"
                               class="button button-secondary">
                                Quản lý tùy chọn
                            </a>

                        </article>

                        <article class="management-card">

                            <h3>Tài khoản</h3>

                            <p>
                                Quản lý người dùng và phân quyền hệ thống.
                            </p>

                            <a href="tai-khoan.html"
                               class="button button-secondary">
                                Quản lý tài khoản
                            </a>

                        </article>

                        <article class="management-card">

                            <h3>Khung giờ nhận món</h3>

                            <p>
                                Thiết lập thời gian và sức chứa nhận đơn.
                            </p>

                            <a href="khung-gio.html"
                               class="button button-secondary">
                                Quản lý khung giờ
                            </a>

                        </article>

                        <article class="management-card">

                            <h3>Đơn hàng</h3>

                            <p>
                                Theo dõi và quản lý toàn bộ đơn hàng.
                            </p>

                            <a href="don-hang.html"
                               class="button button-secondary">
                                Quản lý đơn hàng
                            </a>

                        </article>

                        <article class="management-card">

                            <h3>Thanh toán</h3>

                            <p>
                                Theo dõi giao dịch và trạng thái thanh toán.
                            </p>

                            <a href="thanh-toan.html"
                               class="button button-secondary">
                                Quản lý thanh toán
                            </a>

                        </article>

                        <article class="management-card">

                            <h3>Thống kê</h3>

                            <p>
                                Tổng hợp doanh thu và hiệu quả hoạt động.
                            </p>

                            <a href="thong-ke.html"
                               class="button button-secondary">
                                Xem thống kê
                            </a>

                        </article>

                    </div>

                </section>

                <!-- Lưu ý dữ liệu -->
                <section class="dashboard-notice admin-notice">
        <h2>Thông tin dữ liệu</h2>
        <p>Dữ liệu được tổng hợp từ cơ sở dữ liệu CampusBite.</p>
        <p id="dash-updated">Đang tải dữ liệu...</p>
        <p id="dash-message" role="status"></p>
    </section>

            </div>
        </section>

    @endsection

@push('scripts')
<script src="{{ asset('js/21-quan-tri-dashboard.js') }}" defer></script>
@endpush
