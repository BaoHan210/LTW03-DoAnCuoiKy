<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Màn hình nhà bếp CampusBite giúp nhân viên theo dõi và xử lý các đơn hàng.">
    <title>Màn hình nhà bếp | CampusBite</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
<link rel="stylesheet" href="{{ asset('css/07-nha-bep-c4.css') }}">
</head>

<body class="kitchen-page">

    <!-- Header nhà bếp -->
    <header class="site-header kitchen-header">
        <div class="container">
            <a class="logo" href="index.html" aria-label="CampusBite - Trang chủ">
                <span class="logo-text">Campus<span class="logo-accent">Bite</span></span>
            </a>

            <p class="site-slogan">
                Màn hình quản lý đơn hàng nhà bếp
            </p>
        </div>
    </header>

    <!-- Thanh điều hướng -->
    <nav class="main-navigation kitchen-navigation"
         aria-label="Điều hướng nhà bếp">

        <div class="container">
            <ul>
                <li><a href="index.html">Trang chủ</a></li>
                <li><a href="danh-sach.html">Thực đơn</a></li>
                <li><a href="chi-tiet.html">Chi tiết món ăn</a></li>
                <li><a href="gioi-thieu.html">Giới thiệu</a></li>
                <li><a href="lien-he.html">Liên hệ</a></li>

                <li>
                    <a href="bep.html" aria-current="page">
                        Màn hình nhà bếp
                    </a>
                </li>

                <li>
                    <a href="theo-doi-don.html">
                        Theo dõi đơn hàng
                    </a>
                </li>

                <li>
                    <a class="nav-login" href="dang-nhap.html">
                        Đăng xuất
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <main>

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
    sau mỗi 4 giây thông qua Fetch API.
</p>

<p id="lan-cap-nhat" role="status">
    Chưa cập nhật dữ liệu.
</p>

<p id="loi-bep" role="alert" hidden></p>

<p id="thong-bao-bep" role="status" hidden></p>

                </section>

            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">

            <p>
                <strong>CampusBite</strong> -
                Hệ thống quản lý đặt món.
            </p>

            <p>Giao diện dành cho nhân viên nhà bếp.</p>

            <p>
                &copy; 2026 CampusBite.
                Sản phẩm phục vụ mục đích học tập.
            </p>

        </div>
    </footer>

<script src="{{ asset('js/01-tien-ich.js') }}"></script>
<script src="{{ asset('js/02-api.js') }}"></script>
<script src="{{ asset('js/05-bep.js') }}"></script>
<script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
</body>
</html>
