<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Quản lý tài khoản người dùng và phân quyền trong hệ thống CampusBite.">
    <title>Quản lý tài khoản | CampusBite</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
</head>

<body class="admin-page admin-account-page">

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

                <li>
                    <a href="tai-khoan.html" aria-current="page">
                        Tài khoản
                    </a>
                </li>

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
        <section class="account-management">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">

                    <p class="section-label">Quản lý người dùng</p>

                    <h1>Quản lý tài khoản</h1>

                    <p class="section-description">
                        Theo dõi thông tin tài khoản, trạng thái hoạt động
                        và vai trò của người dùng trong hệ thống.
                    </p>

                </div>

                <!-- Thống kê tài khoản -->
                <section class="account-overview">

                    <h2 class="section-title">Thống kê tài khoản</h2>

                    <div class="statistics-grid">

                        <article class="statistic-card statistic-orders">
                            <h3>Tổng tài khoản</h3>
                            <p class="statistic-number">250</p>
                        </article>

                        <article class="statistic-card statistic-products">
                            <h3>Khách hàng</h3>
                            <p class="statistic-number">230</p>
                        </article>

                        <article class="statistic-card statistic-processing">
                            <h3>Nhân viên nhà bếp</h3>
                            <p class="statistic-number">18</p>
                        </article>

                        <article class="statistic-card statistic-admin">
                            <h3>Quản trị viên</h3>
                            <p class="statistic-number">2</p>
                        </article>

                    </div>

                </section>

                <!-- Biểu mẫu tạo tài khoản -->
                <section class="account-form-section admin-panel"
                         id="account-form">

                    <h2 class="section-title">Tạo tài khoản mới</h2>

                    <form action="#" method="post" class="admin-form">

                        <fieldset>

                            <legend>Thông tin tài khoản</legend>

                            <div class="account-fields-grid">

                                <div class="form-group">
                                    <label for="account-name">
                                        Họ và tên *
                                    </label>

                                    <input
                                        type="text"
                                        id="account-name"
                                        name="full_name"
                                        placeholder="Nhập họ và tên"
                                        maxlength="150"
                                        autocomplete="name"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="account-email">
                                        Địa chỉ email *
                                    </label>

                                    <input
                                        type="email"
                                        id="account-email"
                                        name="email"
                                        placeholder="example@email.com"
                                        autocomplete="email"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="account-phone">
                                        Số điện thoại
                                    </label>

                                    <input
                                        type="tel"
                                        id="account-phone"
                                        name="phone"
                                        placeholder="Nhập số điện thoại"
                                        pattern="0[0-9]{9}"
                                        maxlength="10"
                                        autocomplete="tel"
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="account-password">
                                        Mật khẩu tạm thời *
                                    </label>

                                    <input
                                        type="password"
                                        id="account-password"
                                        name="password"
                                        minlength="8"
                                        placeholder="Tối thiểu 8 ký tự"
                                        autocomplete="new-password"
                                        required
                                    >
                                </div>

                                <div class="form-group">
                                    <label for="account-role">
                                        Vai trò *
                                    </label>

                                    <select id="account-role"
                                            name="role_id"
                                            required>

                                        <option value="">
                                            -- Chọn vai trò --
                                        </option>

                                        <option value="customer">
                                            Khách hàng
                                        </option>

                                        <option value="kitchen">
                                            Nhân viên nhà bếp
                                        </option>

                                        <option value="admin">
                                            Quản trị viên
                                        </option>

                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="account-status">
                                        Trạng thái tài khoản
                                    </label>

                                    <select id="account-status"
                                            name="status">

                                        <option value="active">
                                            Đang hoạt động
                                        </option>

                                        <option value="locked">
                                            Bị khóa
                                        </option>

                                    </select>
                                </div>

                            </div>

                            <div class="form-actions">

                                <button type="submit"
                                        class="button button-primary">

                                    Tạo tài khoản

                                </button>

                            </div>

                        </fieldset>

                    </form>

                </section>

                <!-- Danh sách tài khoản -->
                <section class="account-list-section admin-panel">

                    <h2 class="section-title">Danh sách tài khoản</h2>

                    <!-- Tìm kiếm và lọc -->
                    <form action="#"
                          method="get"
                          class="search-form admin-filter-form">

                        <div class="form-group">

                            <label for="account-search">
                                Tìm kiếm tài khoản
                            </label>

                            <input
                                type="search"
                                id="account-search"
                                name="keyword"
                                placeholder="Nhập tên hoặc email"
                            >

                        </div>

                        <div class="form-group">

                            <label for="role-filter">
                                Lọc theo vai trò
                            </label>

                            <select id="role-filter" name="role">

                                <option value="">Tất cả vai trò</option>
                                <option value="customer">Khách hàng</option>
                                <option value="kitchen">Nhân viên nhà bếp</option>
                                <option value="admin">Quản trị viên</option>

                            </select>

                        </div>

                        <div class="form-group">

                            <label for="status-filter">
                                Lọc theo trạng thái
                            </label>

                            <select id="status-filter" name="status">

                                <option value="">Tất cả trạng thái</option>
                                <option value="active">Đang hoạt động</option>
                                <option value="locked">Bị khóa</option>

                            </select>

                        </div>

                        <button type="submit"
                                class="button button-secondary">

                            Tìm kiếm

                        </button>

                    </form>

                    <!-- Bảng danh sách tài khoản -->
                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng danh sách tài khoản"
                         tabindex="0">

                        <table class="admin-table">

                            <caption>
                                Danh sách tài khoản minh họa
                            </caption>

                            <thead>
                                <tr>
                                    <th scope="col">Mã tài khoản</th>
                                    <th scope="col">Họ và tên</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Số điện thoại</th>
                                    <th scope="col">Vai trò</th>
                                    <th scope="col">Trạng thái</th>
                                    <th scope="col">Thao tác</th>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Tài khoản 01 -->
                                <tr>
                                    <td>TK001</td>

                                    <td class="account-name">
                                        Nguyễn Văn A
                                    </td>

                                    <td class="account-email">
                                        nguyenvana@example.com
                                    </td>

                                    <td>0900000001</td>

                                    <td>
                                        <span class="role-label role-customer">
                                            Khách hàng
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>

                                    <td>
                                        <a href="#account-form"
                                           class="button button-primary admin-small-button">

                                            Chỉnh sửa

                                        </a>
                                    </td>
                                </tr>

                                <!-- Tài khoản 02 -->
                                <tr>
                                    <td>TK002</td>

                                    <td class="account-name">
                                        Trần Thị B
                                    </td>

                                    <td class="account-email">
                                        tranthib@example.com
                                    </td>

                                    <td>0900000002</td>

                                    <td>
                                        <span class="role-label role-kitchen">
                                            Nhân viên nhà bếp
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>

                                    <td>
                                        <a href="#account-form"
                                           class="button button-primary admin-small-button">

                                            Chỉnh sửa

                                        </a>
                                    </td>
                                </tr>

                                <!-- Tài khoản 03 -->
                                <tr>
                                    <td>TK003</td>

                                    <td class="account-name">
                                        Lê Văn C
                                    </td>

                                    <td class="account-email">
                                        levanc@example.com
                                    </td>

                                    <td>0900000003</td>

                                    <td>
                                        <span class="role-label role-admin">
                                            Quản trị viên
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>

                                    <td>
                                        <a href="#account-form"
                                           class="button button-primary admin-small-button">

                                            Chỉnh sửa

                                        </a>
                                    </td>
                                </tr>

                                <!-- Tài khoản 04 -->
                                <tr>
                                    <td>TK004</td>

                                    <td class="account-name">
                                        Phạm Thị D
                                    </td>

                                    <td class="account-email">
                                        phamthid@example.com
                                    </td>

                                    <td>0900000004</td>

                                    <td>
                                        <span class="role-label role-customer">
                                            Khách hàng
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-cancelled">
                                            Bị khóa
                                        </span>
                                    </td>

                                    <td>
                                        <a href="#account-form"
                                           class="button button-primary admin-small-button">

                                            Chỉnh sửa

                                        </a>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </section>

                <!-- Quyền hạn theo vai trò -->
                <section class="account-role-rules">

                    <h2 class="section-title">
                        Quyền hạn theo vai trò
                    </h2>

                    <div class="account-role-grid">

                        <!-- Khách hàng -->
                        <div class="role-card role-card-customer">

                            <h3>Khách hàng</h3>

                            <ul>
                                <li>
                                    Xem thực đơn và thông tin món ăn.
                                </li>

                                <li>
                                    Quản lý thông tin cá nhân.
                                </li>

                                <li>
                                    Đặt món và theo dõi đơn hàng của mình.
                                </li>

                                <li>
                                    Thực hiện thanh toán và xem lịch sử
                                    giao dịch của mình.
                                </li>
                            </ul>

                        </div>

                        <!-- Nhân viên nhà bếp -->
                        <div class="role-card role-card-kitchen">

                            <h3>Nhân viên nhà bếp</h3>

                            <ul>
                                <li>
                                    Xem các đơn hàng cần chuẩn bị.
                                </li>

                                <li>
                                    Xem chi tiết món ăn và ghi chú
                                    của khách hàng.
                                </li>

                                <li>
                                    Cập nhật trạng thái xử lý đơn hàng
                                    theo quy trình.
                                </li>
                            </ul>

                        </div>

                        <!-- Quản trị viên -->
                        <div class="role-card role-card-admin">

                            <h3>Quản trị viên</h3>

                            <ul>
                                <li>
                                    Quản lý tài khoản và phân quyền
                                    người dùng.
                                </li>

                                <li>
                                    Quản lý danh mục, món ăn
                                    và nhóm tùy chọn.
                                </li>

                                <li>
                                    Quản lý khung giờ, đơn hàng
                                    và thanh toán.
                                </li>

                                <li>
                                    Xem thống kê và báo cáo
                                    hoạt động hệ thống.
                                </li>
                            </ul>

                        </div>

                    </div>

                </section>

                <!-- Nguyên tắc bảo mật -->
                <section class="account-security-rules admin-notice">

                    <h2>Nguyên tắc bảo mật tài khoản</h2>

                    <ul>
                        <li>
                            Email đăng ký phải là duy nhất trong hệ thống.
                        </li>

                        <li>
                            Mật khẩu phải được băm trước khi lưu
                            vào cơ sở dữ liệu.
                        </li>

                        <li>
                            Người dùng chỉ được truy cập chức năng
                            phù hợp với vai trò.
                        </li>

                        <li>
                            Không cho phép người dùng tự nâng quyền
                            thành quản trị viên.
                        </li>

                        <li>
                            Tài khoản bị khóa không được phép đăng nhập.
                        </li>

                        <li>
                            Các thao tác thay đổi vai trò và trạng thái
                            tài khoản cần được kiểm soát quyền truy cập.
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