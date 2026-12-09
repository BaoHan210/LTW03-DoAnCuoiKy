<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="asset('images/logo.svg')">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bảng điều khiển quản trị CampusBite, tổng hợp đơn hàng, doanh thu và tình hình hoạt động.">
    <title>Tổng quan quản trị | CampusBite</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
</head>

<body class="admin-page admin-dashboard-page">

    <!-- Header quản trị -->
    <header class="admin-header">
        <div class="container">

            <a class="logo"
               href="index.html"
               aria-label="CampusBite - Quản trị">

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
                <li>
                    <a href="index.html" aria-current="page">
                        Tổng quan
                    </a>
                </li>

                <li><a href="danh-muc.html">Danh mục</a></li>

                <li><a href="mon-an.html">Món ăn</a></li>

                <li><a href="tuy-chon.html">Tùy chọn món</a></li>

                <li><a href="tai-khoan.html">Tài khoản</a></li>

                <li><a href="khung-gio.html">Khung giờ</a></li>

                <li><a href="don-hang.html">Đơn hàng</a></li>

                <li><a href="thanh-toan.html">Thanh toán</a></li>

                <li><a href="thong-ke.html">Thống kê</a></li>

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

        <section class="admin-dashboard">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">

                    <p class="section-label">
                        Khu vực quản trị
                    </p>

                    <h1>Tổng quan hệ thống</h1>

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

                            <p class="statistic-number">125</p>

                            <p>Đơn hàng trong ngày</p>

                        </article>

                        <article class="statistic-card statistic-processing">

                            <h3>Đơn đang xử lý</h3>

                            <p class="statistic-number">18</p>

                            <p>Đang chờ hoàn tất</p>

                        </article>

                        <article class="statistic-card statistic-revenue">

                            <h3>Doanh thu</h3>

                            <p class="statistic-number">
                                5.250.000 đồng
                            </p>

                            <p>Doanh thu minh họa trong ngày</p>

                        </article>

                        <article class="statistic-card statistic-products">

                            <h3>Món ăn đang bán</h3>

                            <p class="statistic-number">45</p>

                            <p>Món đang được hiển thị</p>

                        </article>

                    </div>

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
                                Danh sách đơn hàng minh họa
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

                            <tbody>

                                <tr>
                                    <td>UM-2026-0001</td>
                                    <td>Nguyễn Văn A</td>
                                    <td>10:00 - 10:15</td>
                                    <td class="admin-price">53.000 đồng</td>

                                    <td>
                                        <span class="status status-preparing">
                                            Đang làm
                                        </span>
                                    </td>

                                    <td>
                                        <a href="don-hang.html"
                                           class="button button-secondary admin-small-button">
                                            Xem đơn
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td>UM-2026-0002</td>
                                    <td>Trần Thị B</td>
                                    <td>10:15 - 10:30</td>
                                    <td class="admin-price">65.000 đồng</td>

                                    <td>
                                        <span class="status status-new">
                                            Mới
                                        </span>
                                    </td>

                                    <td>
                                        <a href="don-hang.html"
                                           class="button button-secondary admin-small-button">
                                            Xem đơn
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td>UM-2026-0003</td>
                                    <td>Lê Văn C</td>
                                    <td>10:30 - 10:45</td>
                                    <td class="admin-price">42.000 đồng</td>

                                    <td>
                                        <span class="status status-ready">
                                            Sẵn sàng
                                        </span>
                                    </td>

                                    <td>
                                        <a href="don-hang.html"
                                           class="button button-secondary admin-small-button">
                                            Xem đơn
                                        </a>
                                    </td>
                                </tr>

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

                    <h2>Lưu ý dữ liệu</h2>

                    <p>
                        Các số liệu trên bảng điều khiển chỉ nhằm minh họa
                        cấu trúc giao diện. Dữ liệu thực tế sẽ được lấy từ
                        cơ sở dữ liệu khi triển khai PHP và MySQL.
                    </p>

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

    <script src="asset('js/01-tien-ich.js')"></script>
    <script src="asset('js/02-api.js')"></script>
    <script src="asset('js/15-quan-tri-c7.js')"></script>
</body>
</html>