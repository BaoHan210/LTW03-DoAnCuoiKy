<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Thống kê doanh thu, đơn hàng và hoạt động kinh doanh của hệ thống CampusBite.">
    <title>Thống kê và báo cáo | CampusBite</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
</head>

<body class="admin-page admin-statistics-page">

    <!-- Header quản trị -->
    <header class="admin-header">
        <div class="container">
            <a class="logo" href="index.html">
                <span class="logo-text">Campus<span class="logo-accent">Bite</span> Admin</span>
            </a>

            <p class="admin-user">
                Xin chào, Quản trị viên
            </p>
        </div>
    </header>

    <!-- Sidebar quản trị -->
    <nav class="admin-navigation" aria-label="Điều hướng quản trị">
        <div class="container">
            <ul>
                <li><a href="index.html">Tổng quan</a></li>
                <li><a href="danh-muc.html">Danh mục</a></li>
                <li><a href="mon-an.html">Món ăn</a></li>
                <li><a href="tuy-chon.html">Tùy chọn món</a></li>
                <li><a href="tai-khoan.html">Tài khoản</a></li>
                <li><a href="khung-gio.html">Khung giờ</a></li>
                <li><a href="don-hang.html">Đơn hàng</a></li>
                <li><a href="thanh-toan.html">Thanh toán</a></li>

                <li>
                    <a href="thong-ke.html" aria-current="page">
                        Thống kê
                    </a>
                </li>

                <li class="admin-nav-separator">
                    <a href="../index.html">Về trang khách hàng</a>
                </li>

                <li><a href="../danh-sach.html">Thực đơn</a></li>
                <li><a href="../chi-tiet.html">Chi tiết món ăn</a></li>
                <li><a href="../gioi-thieu.html">Giới thiệu</a></li>
                <li><a href="../lien-he.html">Liên hệ</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <section class="statistics-page">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">

                    <p class="section-label">Báo cáo hoạt động</p>

                    <h1>Thống kê và báo cáo</h1>

                    <p class="section-description">
                        Tổng hợp các chỉ số về doanh thu, đơn hàng,
                        món ăn và tình hình thanh toán của hệ thống.
                    </p>

                </div>

                <!-- Bộ lọc thời gian -->
                <section class="statistics-filter admin-panel">

                    <h2 class="section-title">
                        Chọn khoảng thời gian thống kê
                    </h2>

                    <form action="#"
                          method="get"
                          class="filter-form admin-filter-form">

                        <div class="form-group">

                            <label for="report-from">Từ ngày</label>

                            <input
                                type="date"
                                id="report-from"
                                name="from_date"
                            >

                        </div>

                        <div class="form-group">

                            <label for="report-to">Đến ngày</label>

                            <input
                                type="date"
                                id="report-to"
                                name="to_date"
                            >

                        </div>

                        <div class="form-group">

                            <label for="report-type">Loại báo cáo</label>

                            <select id="report-type" name="report_type">

                                <option value="overview">Tổng quan</option>
                                <option value="revenue">Doanh thu</option>
                                <option value="orders">Đơn hàng</option>
                                <option value="dishes">Món ăn</option>
                                <option value="payments">Thanh toán</option>

                            </select>

                        </div>

                        <button type="submit"
                                class="button button-primary">

                            Xem báo cáo

                        </button>

                    </form>
                </section>

                <!-- Các chỉ số tổng quan -->
                <section class="statistics-overview">

                    <h2 class="section-title">Các chỉ số tổng quan</h2>

                    <div class="statistics-grid">

                        <article class="statistic-card statistic-revenue">

                            <h3>Tổng doanh thu</h3>

                            <p class="statistic-number">25.500.000đ</p>

                            <p>Giá trị minh họa</p>

                        </article>

                        <article class="statistic-card statistic-orders">

                            <h3>Tổng đơn hàng</h3>

                            <p class="statistic-number">520</p>

                            <p>Giá trị minh họa</p>

                        </article>

                        <article class="statistic-card statistic-products">

                            <h3>Đơn hoàn thành</h3>

                            <p class="statistic-number">450</p>

                            <p>Giá trị minh họa</p>

                        </article>

                        <article class="statistic-card statistic-cancelled">

                            <h3>Đơn đã hủy</h3>

                            <p class="statistic-number">35</p>

                            <p>Giá trị minh họa</p>

                        </article>

                        <article class="statistic-card statistic-average">

                            <h3>Giá trị đơn trung bình</h3>

                            <p class="statistic-number">56.667đ</p>

                            <p>Giá trị minh họa</p>

                        </article>

                    </div>

                </section>

                <!-- Thống kê doanh thu -->
                <section class="revenue-report admin-panel">

                    <h2 class="section-title">Thống kê doanh thu</h2>

                    <p class="report-description">
                        Bảng doanh thu minh họa theo từng ngày.
                        Doanh thu thực tế cần được tổng hợp từ các giao dịch
                        đã xác nhận thành công theo quy tắc của hệ thống.
                    </p>

                    <!-- Biểu đồ doanh thu bằng CSS -->
                    <figure class="revenue-chart">

                        <figcaption>
                            Biểu đồ doanh thu từ 24/11 đến 28/11/2026
                        </figcaption>

                        <p class="chart-unit">
                            Đơn vị: triệu đồng
                        </p>

                        <div class="revenue-chart-layout">

                            <div class="chart-axis" aria-hidden="true">
                                <span>6</span>
                                <span>4</span>
                                <span>2</span>
                                <span>0</span>
                            </div>

                            <div class="chart-main">

                                <div class="revenue-chart-bars">

                                    <div class="chart-column">
                                        <div class="chart-bar revenue-day-1">
                                            <span>4,20</span>
                                        </div>
                                    </div>

                                    <div class="chart-column">
                                        <div class="chart-bar revenue-day-2">
                                            <span>5,10</span>
                                        </div>
                                    </div>

                                    <div class="chart-column">
                                        <div class="chart-bar revenue-day-3">
                                            <span>4,65</span>
                                        </div>
                                    </div>

                                    <div class="chart-column">
                                        <div class="chart-bar revenue-day-4">
                                            <span>5,00</span>
                                        </div>
                                    </div>

                                    <div class="chart-column">
                                        <div class="chart-bar revenue-day-5">
                                            <span>5,25</span>
                                        </div>
                                    </div>

                                </div>

                                <div class="chart-dates">
                                    <span>24/11</span>
                                    <span>25/11</span>
                                    <span>26/11</span>
                                    <span>27/11</span>
                                    <span>28/11</span>
                                </div>

                            </div>

                        </div>

                    </figure>

                    <!-- Bảng doanh thu -->
                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng thống kê doanh thu"
                         tabindex="0">

                        <table class="admin-table revenue-table">

                            <caption>
                                Doanh thu minh họa từ ngày
                                24/11 đến 28/11/2026
                            </caption>

                            <thead>
                                <tr>
                                    <th scope="col">Ngày</th>
                                    <th scope="col">Số đơn hoàn thành</th>
                                    <th scope="col">Doanh thu</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>24/11/2026</td>
                                    <td>80</td>
                                    <td class="admin-price">4.200.000đ</td>
                                </tr>

                                <tr>
                                    <td>25/11/2026</td>
                                    <td>95</td>
                                    <td class="admin-price">5.100.000đ</td>
                                </tr>

                                <tr>
                                    <td>26/11/2026</td>
                                    <td>88</td>
                                    <td class="admin-price">4.650.000đ</td>
                                </tr>

                                <tr>
                                    <td>27/11/2026</td>
                                    <td>92</td>
                                    <td class="admin-price">5.000.000đ</td>
                                </tr>

                                <tr>
                                    <td>28/11/2026</td>
                                    <td>95</td>
                                    <td class="admin-price">5.250.000đ</td>
                                </tr>
                            </tbody>

                        </table>

                    </div>

                </section>

                <!-- Thống kê đơn hàng và thanh toán -->
                <div class="reports-grid">

                    <!-- Trạng thái đơn hàng -->
                    <section class="order-report admin-panel">

                        <h2 class="section-title">
                            Thống kê trạng thái đơn hàng
                        </h2>

                        <!-- Biểu đồ thanh ngang -->
                        <div class="order-status-chart">

                            <div class="report-progress-row">

                                <div class="report-progress-label">
                                    <span>Mới</span>
                                    <strong>15 đơn - 2,88%</strong>
                                </div>

                                <progress
                                    class="report-progress progress-new"
                                    value="15"
                                    max="520"
                                    aria-label="Đơn mới: 15 trên 520 đơn"
                                >2,88%</progress>

                            </div>

                            <div class="report-progress-row">

                                <div class="report-progress-label">
                                    <span>Đang làm</span>
                                    <strong>20 đơn - 3,85%</strong>
                                </div>

                                <progress
                                    class="report-progress progress-preparing"
                                    value="20"
                                    max="520"
                                    aria-label="Đang làm: 20 trên 520 đơn"
                                >3,85%</progress>

                            </div>

                            <div class="report-progress-row">

                                <div class="report-progress-label">
                                    <span>Sẵn sàng</span>
                                    <strong>25 đơn - 4,81%</strong>
                                </div>

                                <progress
                                    class="report-progress progress-ready"
                                    value="25"
                                    max="520"
                                    aria-label="Sẵn sàng: 25 trên 520 đơn"
                                >4,81%</progress>

                            </div>

                            <div class="report-progress-row">

                                <div class="report-progress-label">
                                    <span>Đã nhận</span>
                                    <strong>450 đơn - 86,54%</strong>
                                </div>

                                <progress
                                    class="report-progress progress-completed"
                                    value="450"
                                    max="520"
                                    aria-label="Đã nhận: 450 trên 520 đơn"
                                >86,54%</progress>

                            </div>

                            <div class="report-progress-row">

                                <div class="report-progress-label">
                                    <span>Đã hủy</span>
                                    <strong>10 đơn - 1,92%</strong>
                                </div>

                                <progress
                                    class="report-progress progress-cancelled"
                                    value="10"
                                    max="520"
                                    aria-label="Đã hủy: 10 trên 520 đơn"
                                >1,92%</progress>

                            </div>

                        </div>

                        <!-- Bảng trạng thái đơn hàng -->
                        <div class="admin-table-scroll"
                             role="region"
                             aria-label="Bảng trạng thái đơn hàng"
                             tabindex="0">

                            <table class="admin-table order-report-table">

                                <caption>
                                    Số lượng đơn hàng theo trạng thái minh họa
                                </caption>

                                <thead>
                                    <tr>
                                        <th scope="col">Trạng thái</th>
                                        <th scope="col">Số lượng</th>
                                        <th scope="col">Tỷ lệ</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <tr>
                                        <td>
                                            <span class="status status-new">
                                                Mới
                                            </span>
                                        </td>
                                        <td>15</td>
                                        <td>2,88%</td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <span class="status status-preparing">
                                                Đang làm
                                            </span>
                                        </td>
                                        <td>20</td>
                                        <td>3,85%</td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <span class="status status-ready">
                                                Sẵn sàng
                                            </span>
                                        </td>
                                        <td>25</td>
                                        <td>4,81%</td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <span class="status status-completed">
                                                Đã nhận
                                            </span>
                                        </td>
                                        <td>450</td>
                                        <td>86,54%</td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <span class="status status-cancelled">
                                                Đã hủy
                                            </span>
                                        </td>
                                        <td>10</td>
                                        <td>1,92%</td>
                                    </tr>

                                </tbody>

                            </table>

                        </div>

                    </section>

                    <!-- Phương thức thanh toán -->
                    <section class="payment-report admin-panel">

                        <h2 class="section-title">
                            Thống kê phương thức thanh toán
                        </h2>

                        <!-- Biểu đồ tròn bằng CSS -->
                        <figure class="payment-chart">

                            <div class="payment-donut"
                                 role="img"
                                 aria-label="Tiền mặt 60 phần trăm, MoMo Sandbox 40 phần trăm">

                                <div class="payment-donut-center">
                                    <strong>500</strong>
                                    <span>Giao dịch</span>
                                </div>

                            </div>

                            <figcaption class="payment-chart-legend">

                                <div class="payment-legend-item">

                                    <span class="legend-dot legend-cash"
                                          aria-hidden="true"></span>

                                    <span>Tiền mặt</span>

                                    <strong>60%</strong>

                                </div>

                                <div class="payment-legend-item">

                                    <span class="legend-dot legend-momo"
                                          aria-hidden="true"></span>

                                    <span>MoMo Sandbox</span>

                                    <strong>40%</strong>

                                </div>

                            </figcaption>

                        </figure>

                        <!-- Bảng phương thức thanh toán -->
                        <div class="admin-table-scroll"
                             role="region"
                             aria-label="Bảng phương thức thanh toán"
                             tabindex="0">

                            <table class="admin-table payment-report-table">

                                <caption>
                                    Số lượng giao dịch theo phương thức minh họa
                                </caption>

                                <thead>
                                    <tr>
                                        <th scope="col">Phương thức</th>
                                        <th scope="col">Số giao dịch</th>
                                        <th scope="col">Tỷ lệ</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr>
                                        <td class="report-cash">Tiền mặt</td>
                                        <td>300</td>
                                        <td>60%</td>
                                    </tr>

                                    <tr>
                                        <td class="report-momo">MoMo Sandbox</td>
                                        <td>200</td>
                                        <td>40%</td>
                                    </tr>
                                </tbody>

                            </table>

                        </div>

                    </section>

                </div>

                <!-- Thống kê món ăn -->
                <section class="dish-report admin-panel">

                    <h2 class="section-title">
                        Thống kê món ăn được đặt nhiều
                    </h2>

                    <div class="dish-report-grid">

                        <article class="dish-ranking-card">

                            <span class="dish-rank rank-first">01</span>

                            <h3>Cơm gà</h3>

                            <p class="dish-order-number">180 lượt đặt</p>

                            <p class="admin-price">8.100.000đ</p>

                        </article>

                        <article class="dish-ranking-card">

                            <span class="dish-rank">02</span>

                            <h3>Bún bò</h3>

                            <p class="dish-order-number">145 lượt đặt</p>

                            <p class="admin-price">7.250.000đ</p>

                        </article>

                        <article class="dish-ranking-card">

                            <span class="dish-rank">03</span>

                            <h3>Cơm sườn</h3>

                            <p class="dish-order-number">120 lượt đặt</p>

                            <p class="admin-price">6.000.000đ</p>

                        </article>

                        <article class="dish-ranking-card">

                            <span class="dish-rank">04</span>

                            <h3>Mì xào</h3>

                            <p class="dish-order-number">75 lượt đặt</p>

                            <p class="admin-price">3.000.000đ</p>

                        </article>

                    </div>

                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng thống kê món ăn được đặt nhiều"
                         tabindex="0">

                        <table class="admin-table dish-report-table">

                            <caption>
                                Danh sách món ăn minh họa theo số lượt đặt
                            </caption>

                            <thead>
                                <tr>
                                    <th scope="col">Thứ hạng</th>
                                    <th scope="col">Tên món</th>
                                    <th scope="col">Số lượt đặt</th>
                                    <th scope="col">Doanh thu</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Cơm gà</td>
                                    <td>180</td>
                                    <td class="admin-price">8.100.000đ</td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>Bún bò</td>
                                    <td>145</td>
                                    <td class="admin-price">7.250.000đ</td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>Cơm sườn</td>
                                    <td>120</td>
                                    <td class="admin-price">6.000.000đ</td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td>Mì xào</td>
                                    <td>75</td>
                                    <td class="admin-price">3.000.000đ</td>
                                </tr>
                            </tbody>

                        </table>

                    </div>

                </section>

                <!-- Nguyên tắc tổng hợp báo cáo -->
                <section class="statistics-notes admin-notice">

                    <h2>Nguyên tắc tổng hợp báo cáo</h2>

                    <ul>
                        <li>
                            Doanh thu cần được tính dựa trên các giao dịch
                            đã xác nhận thành công.
                        </li>

                        <li>
                            Không tính đơn hàng đã hủy vào số đơn hoàn thành.
                        </li>

                        <li>
                            Giao dịch hoàn tiền cần được ghi nhận riêng
                            và xử lý trong báo cáo doanh thu.
                        </li>

                        <li>
                            Thống kê món ăn dựa trên số lượng thực tế
                            được đặt trong các đơn hàng.
                        </li>

                        <li>
                            Các bộ lọc thời gian phải áp dụng thống nhất
                            cho những dữ liệu thuộc cùng báo cáo.
                        </li>

                        <li>
                            Chỉ quản trị viên được phép truy cập chức năng
                            thống kê và báo cáo.
                        </li>
                    </ul>

                </section>

            </div>
        </section>
    </main>

    <!-- Footer quản trị -->
    <footer class="admin-footer">
        <div class="container">

            <p>
                <strong>CampusBite Admin</strong> -
                Hệ thống quản trị.
            </p>

            <p>
                &copy; 2026 CampusBite.
                Sản phẩm phục vụ mục đích học tập.
            </p>

        </div>
    </footer>

    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/15-quan-tri-c7.js') }}"></script>
</body>
</html>