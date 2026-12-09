<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Quản lý khung giờ nhận món và sức chứa đơn hàng của hệ thống CampusBite.">
    <title>Quản lý khung giờ | CampusBite</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
</head>

<body class="admin-page admin-slot-page">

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

                <li>
                    <a href="khung-gio.html" aria-current="page">
                        Khung giờ
                    </a>
                </li>

                <li><a href="don-hang.html">Đơn hàng</a></li>
                <li><a href="thanh-toan.html">Thanh toán</a></li>
                <li><a href="thong-ke.html">Thống kê</a></li>

                <li class="admin-nav-separator">
                    <a href="../index.html">
                        Về trang khách hàng
                    </a>
                </li>

                <li><a href="../danh-sach.html">Thực đơn</a></li>
                <li><a href="../chi-tiet.html">Chi tiết món ăn</a></li>
                <li><a href="../gioi-thieu.html">Giới thiệu</a></li>
                <li><a href="../lien-he.html">Liên hệ</a></li>
            </ul>
        </div>
    </nav>

    <main>
        <section class="time-slot-management">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">

                    <p class="section-label">
                        Quản lý nhận món
                    </p>

                    <h1>Quản lý khung giờ nhận món</h1>

                    <p class="section-description">
                        Thiết lập thời gian phục vụ, sức chứa và tình trạng
                        tiếp nhận đơn hàng theo từng khung giờ.
                    </p>

                </div>

                <!-- Thống kê sức chứa -->
                <section class="slot-overview">

                    <h2 class="section-title">
                        Tổng quan sức chứa
                    </h2>

                    <div class="statistics-grid">

                        <article class="statistic-card statistic-orders">

                            <h3>Tổng khung giờ</h3>

                            <p class="statistic-number">40</p>

                        </article>

                        <article class="statistic-card statistic-products">

                            <h3>Khung giờ đang mở</h3>

                            <p class="statistic-number">32</p>

                        </article>

                        <article class="statistic-card statistic-processing">

                            <h3>Khung giờ đã đầy</h3>

                            <p class="statistic-number">5</p>

                        </article>

                        <article class="statistic-card statistic-closed">

                            <h3>Khung giờ tạm đóng</h3>

                            <p class="statistic-number">3</p>

                        </article>

                    </div>

                </section>

                <!-- Biểu mẫu tạo khung giờ -->
                <section class="slot-form-section admin-panel">

                    <h2 class="section-title">
                        Tạo khung giờ mới
                    </h2>

                    <form action="#" method="post" class="admin-form">

                        <fieldset>

                            <legend>Thông tin khung giờ</legend>

                            <div class="slot-fields-grid">

                                <div class="form-group">

                                    <label for="slot-date">
                                        Ngày phục vụ *
                                    </label>

                                    <input
                                        type="date"
                                        id="slot-date"
                                        name="service_date"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label for="slot-start">
                                        Giờ bắt đầu *
                                    </label>

                                    <input
                                        type="time"
                                        id="slot-start"
                                        name="start_time"
                                        step="900"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label for="slot-end">
                                        Giờ kết thúc *
                                    </label>

                                    <input
                                        type="time"
                                        id="slot-end"
                                        name="end_time"
                                        step="900"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label for="slot-capacity">
                                        Sức chứa tối đa *
                                    </label>

                                    <input
                                        type="number"
                                        id="slot-capacity"
                                        name="capacity"
                                        min="1"
                                        max="500"
                                        value="20"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label for="slot-status">
                                        Trạng thái *
                                    </label>

                                    <select id="slot-status"
                                            name="status"
                                            required>

                                        <option value="" selected disabled>
                                            -- Chọn trạng thái --
                                        </option>

                                        <option value="open">
                                            Đang mở
                                        </option>

                                        <option value="closed">
                                            Tạm đóng
                                        </option>

                                    </select>

                                </div>

                                <div class="form-group slot-note-group">

                                    <label for="slot-note">
                                        Ghi chú
                                    </label>

                                    <textarea
                                        id="slot-note"
                                        name="note"
                                        rows="3"
                                        maxlength="500"
                                        placeholder="Nhập ghi chú nếu có"
                                    ></textarea>

                                </div>

                            </div>

                            <p class="form-note">
                                Mỗi khung giờ nhận món có thời lượng 15 phút.
                                Nhận tại quầy và giao trong khuôn viên sử dụng
                                chung một sức chứa.
                            </p>

                            <div class="form-actions">

                                <button type="submit"
                                        class="button button-primary">

                                    Tạo khung giờ

                                </button>

                            </div>

                        </fieldset>

                    </form>

                </section>

                <!-- Danh sách khung giờ -->
                <section class="slot-list-section admin-panel">

                    <h2 class="section-title">
                        Danh sách khung giờ
                    </h2>

                    <!-- Bộ lọc -->
                    <form action="#"
                          method="get"
                          class="search-form admin-filter-form">

                        <div class="form-group">

                            <label for="filter-date">
                                Lọc theo ngày
                            </label>

                            <input
                                type="date"
                                id="filter-date"
                                name="service_date"
                            >

                        </div>

                        <div class="form-group">

                            <label for="filter-status">
                                Trạng thái
                            </label>

                            <select id="filter-status" name="status">

                                <option value="">
                                    Tất cả trạng thái
                                </option>

                                <option value="open">
                                    Đang mở
                                </option>

                                <option value="full">
                                    Đã đầy
                                </option>

                                <option value="closed">
                                    Tạm đóng
                                </option>

                            </select>

                        </div>

                        <button type="submit"
                                class="button button-secondary">

                            Lọc khung giờ

                        </button>

                    </form>

                    <!-- Bảng danh sách -->
                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng danh sách khung giờ"
                         tabindex="0">

                        <table class="admin-table">

                            <caption>
                                Khung giờ phục vụ minh họa ngày 30/11/2026
                            </caption>

                            <thead>
                                <tr>
                                    <th scope="col">Mã khung giờ</th>
                                    <th scope="col">Thời gian</th>
                                    <th scope="col">Sức chứa</th>
                                    <th scope="col">Đã đặt</th>
                                    <th scope="col">Còn lại</th>
                                    <th scope="col">Trạng thái</th>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Khung giờ 01 -->
                                <tr>
                                    <td>KG001</td>

                                    <td class="slot-time">
                                        07:00 - 07:15
                                    </td>

                                    <td class="slot-count">20</td>

                                    <td>
                                        <div class="slot-usage">

                                            <span>12/20</span>

                                            <progress
                                                class="capacity-progress capacity-open"
                                                value="12"
                                                max="20"
                                                aria-label="Đã đặt 12 trên 20 chỗ"
                                            >
                                                12/20
                                            </progress>

                                        </div>
                                    </td>

                                    <td class="slot-remaining">8</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang mở
                                        </span>
                                    </td>
                                </tr>

                                <!-- Khung giờ 02 -->
                                <tr>
                                    <td>KG002</td>

                                    <td class="slot-time">
                                        07:15 - 07:30
                                    </td>

                                    <td class="slot-count">20</td>

                                    <td>
                                        <div class="slot-usage">

                                            <span>20/20</span>

                                            <progress
                                                class="capacity-progress capacity-full"
                                                value="20"
                                                max="20"
                                                aria-label="Đã đặt 20 trên 20 chỗ"
                                            >
                                                20/20
                                            </progress>

                                        </div>
                                    </td>

                                    <td class="slot-remaining slot-zero">
                                        0
                                    </td>

                                    <td>
                                        <span class="status status-preparing">
                                            Đã đầy
                                        </span>
                                    </td>
                                </tr>

                                <!-- Khung giờ 03 -->
                                <tr>
                                    <td>KG003</td>

                                    <td class="slot-time">
                                        07:30 - 07:45
                                    </td>

                                    <td class="slot-count">25</td>

                                    <td>
                                        <div class="slot-usage">

                                            <span>15/25</span>

                                            <progress
                                                class="capacity-progress capacity-open"
                                                value="15"
                                                max="25"
                                                aria-label="Đã đặt 15 trên 25 chỗ"
                                            >
                                                15/25
                                            </progress>

                                        </div>
                                    </td>

                                    <td class="slot-remaining">10</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang mở
                                        </span>
                                    </td>
                                </tr>

                                <!-- Khung giờ 04 -->
                                <tr>
                                    <td>KG004</td>

                                    <td class="slot-time">
                                        07:45 - 08:00
                                    </td>

                                    <td class="slot-count">20</td>

                                    <td>
                                        <div class="slot-usage">

                                            <span>0/20</span>

                                            <progress
                                                class="capacity-progress capacity-open"
                                                value="0"
                                                max="20"
                                                aria-label="Đã đặt 0 trên 20 chỗ"
                                            >
                                                0/20
                                            </progress>

                                        </div>
                                    </td>

                                    <td class="slot-remaining">20</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang mở
                                        </span>
                                    </td>
                                </tr>

                                <!-- Khung giờ 05 -->
                                <tr>
                                    <td>KG005</td>

                                    <td class="slot-time">
                                        08:00 - 08:15
                                    </td>

                                    <td class="slot-count">20</td>

                                    <td>
                                        <div class="slot-usage">

                                            <span>0/20</span>

                                            <progress
                                                class="capacity-progress capacity-closed"
                                                value="0"
                                                max="20"
                                                aria-label="Đã đặt 0 trên 20 chỗ"
                                            >
                                                0/20
                                            </progress>

                                        </div>
                                    </td>

                                    <td class="slot-remaining slot-zero">
                                        0
                                    </td>

                                    <td>
                                        <span class="status status-cancelled">
                                            Tạm đóng
                                        </span>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </section>

                <!-- Quy tắc nghiệp vụ -->
                <section class="slot-business-rules admin-notice">

                    <h2>Quy tắc quản lý khung giờ</h2>

                    <ul>
                        <li>
                            Mỗi khung giờ có thời lượng 15 phút.
                        </li>

                        <li>
                            Thời điểm bắt đầu phải sớm hơn thời điểm kết thúc.
                        </li>

                        <li>
                            Sức chứa phải là số nguyên dương.
                        </li>

                        <li>
                            Lượt nhận tại quầy và giao trong khuôn viên
                            sử dụng chung một sức chứa.
                        </li>

                        <li>
                            Không cho phép đặt thêm đơn khi khung giờ
                            đã đạt sức chứa tối đa.
                        </li>

                        <li>
                            Đơn hàng bị hủy hợp lệ khi còn ở trạng thái mới
                            sẽ hoàn lại đúng một lượt đặt.
                        </li>

                        <li>
                            Không cho phép giảm sức chứa xuống thấp hơn
                            số lượt đã được đặt.
                        </li>

                        <li>
                            Khung giờ đã có đơn hàng cần được kiểm tra
                            trước khi thay đổi hoặc tạm đóng.
                        </li>

                        <li>
                            Máy chủ phải kiểm tra sức chứa và cập nhật
                            lượt đặt trong giao dịch cơ sở dữ liệu
                            để tránh đặt vượt giới hạn.
                        </li>
                    </ul>

                </section>

                <!-- Ví dụ tính sức chứa -->
                <section class="slot-capacity-example admin-panel">

                    <h2 class="section-title">
                        Ví dụ tính sức chứa
                    </h2>

                    <p>
                        Một khung giờ có sức chứa tối đa 20 đơn. Nếu đã có
                        12 đơn nhận tại quầy và 8 đơn giao trong khuôn viên,
                        khung giờ đó đã đầy và không thể nhận thêm đơn.
                    </p>

                    <div class="capacity-example-grid">

                        <div class="capacity-example-card">
                            <p>Nhận tại quầy</p>
                            <strong>12 đơn</strong>
                        </div>

                        <div class="capacity-example-card">
                            <p>Giao trong khuôn viên</p>
                            <strong>8 đơn</strong>
                        </div>

                        <div class="capacity-example-card">
                            <p>Tổng đã đặt</p>
                            <strong>20/20 đơn</strong>
                        </div>

                        <div class="capacity-example-card capacity-result">
                            <p>Còn lại</p>
                            <strong>0 đơn</strong>
                        </div>

                    </div>

                    <div class="capacity-example-result">

                        <p>
                            <strong>Mức sử dụng sức chứa: 100%</strong>
                        </p>

                        <progress
                            class="capacity-progress capacity-full"
                            value="20"
                            max="20"
                            aria-label="Sức chứa đã sử dụng 100 phần trăm"
                        >
                            100%
                        </progress>

                        <p class="status status-preparing">
                            Khung giờ đã đầy
                        </p>

                    </div>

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