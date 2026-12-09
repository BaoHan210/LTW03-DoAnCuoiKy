<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Quản lý danh mục và phân loại món ăn trong hệ thống CampusBite.">
    <title>Quản lý danh mục | CampusBite</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
</head>

<body class="admin-page admin-category-page">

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

                <li>
                    <a href="danh-muc.html" aria-current="page">
                        Danh mục
                    </a>
                </li>

                <li><a href="mon-an.html">Món ăn</a></li>
                <li><a href="tuy-chon.html">Tùy chọn món</a></li>
                <li><a href="tai-khoan.html">Tài khoản</a></li>
                <li><a href="khung-gio.html">Khung giờ</a></li>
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

        <section class="category-management">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">

                    <p class="section-label">
                        Quản lý thực đơn
                    </p>

                    <h1>Quản lý danh mục món ăn</h1>

                    <p class="section-description">
                        Tạo và quản lý các nhóm món ăn để tổ chức
                        thực đơn CampusBite một cách khoa học.
                    </p>

                </div>

                <!-- Thêm danh mục -->
                <section class="category-form-section admin-panel"
                         id="category-form">

                    <h2 class="section-title">
                        Thêm danh mục mới
                    </h2>

                    <form action="#" method="post" class="admin-form">

                        <fieldset>

                            <legend>Thông tin danh mục</legend>

                            <div class="form-group">

                                <label for="category-name">
                                    Tên danh mục *
                                </label>

                                <input
                                    type="text"
                                    id="category-name"
                                    name="category_name"
                                    placeholder="Ví dụ: Cơm, Bún, Đồ uống"
                                    maxlength="100"
                                    required
                                >

                            </div>

                            <div class="form-group">

                                <label for="category-description">
                                    Mô tả
                                </label>

                                <textarea
                                    id="category-description"
                                    name="description"
                                    rows="3"
                                    maxlength="500"
                                    placeholder="Nhập mô tả danh mục"
                                ></textarea>

                            </div>

                            <div class="form-group">

                                <label for="category-status">
                                    Trạng thái
                                </label>

                                <select id="category-status" name="status">
                                    <option value="active">
                                        Đang hoạt động
                                    </option>

                                    <option value="inactive">
                                        Ngừng hoạt động
                                    </option>
                                </select>

                            </div>

                            <div class="form-actions">

                                <button type="submit"
                                        class="button button-primary">

                                    Thêm danh mục

                                </button>

                            </div>

                        </fieldset>
                    </form>

                </section>

                <!-- Danh sách danh mục -->
                <section class="category-list-section admin-panel"
                         id="category-list">

                    <h2 class="section-title">
                        Danh sách danh mục
                    </h2>

                    <!-- Tìm kiếm danh mục -->
                    <form action="#"
                          method="get"
                          class="search-form admin-filter-form">

                        <div class="form-group">

                            <label for="category-search">
                                Tìm kiếm danh mục
                            </label>

                            <input
                                type="search"
                                id="category-search"
                                name="keyword"
                                placeholder="Nhập tên danh mục"
                            >

                        </div>

                        <button type="submit"
                                class="button button-secondary">

                            Tìm kiếm

                        </button>

                    </form>

                    <!-- Bảng danh mục -->
                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng danh mục món ăn"
                         tabindex="0">

                        <table class="admin-table">

                            <caption>
                                Danh sách danh mục món ăn minh họa
                            </caption>

                            <thead>
                                <tr>
                                    <th scope="col">Mã danh mục</th>
                                    <th scope="col">Tên danh mục</th>
                                    <th scope="col">Mô tả</th>
                                    <th scope="col">Số món ăn</th>
                                    <th scope="col">Trạng thái</th>
                                    <th scope="col">Thao tác</th>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Danh mục 01 -->
                                <tr>
                                    <td>DM01</td>

                                    <td class="category-name">
                                        Cơm
                                    </td>

                                    <td>Các món cơm phần</td>

                                    <td class="category-count">12</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">

                                            <a href="#category-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#category-list"
                                               class="button button-secondary admin-small-button">
                                                Xem
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                                <!-- Danh mục 02 -->
                                <tr>
                                    <td>DM02</td>

                                    <td class="category-name">
                                        Bún
                                    </td>

                                    <td>
                                        Các món bún nước và bún trộn
                                    </td>

                                    <td class="category-count">8</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">

                                            <a href="#category-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#category-list"
                                               class="button button-secondary admin-small-button">
                                                Xem
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                                <!-- Danh mục 03 -->
                                <tr>
                                    <td>DM03</td>

                                    <td class="category-name">
                                        Mì
                                    </td>

                                    <td>Các món mì chế biến</td>

                                    <td class="category-count">6</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">

                                            <a href="#category-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#category-list"
                                               class="button button-secondary admin-small-button">
                                                Xem
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                                <!-- Danh mục 04 -->
                                <tr>
                                    <td>DM04</td>

                                    <td class="category-name">
                                        Đồ uống
                                    </td>

                                    <td>Nước giải khát và trà</td>

                                    <td class="category-count">10</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">

                                            <a href="#category-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#category-list"
                                               class="button button-secondary admin-small-button">
                                                Xem
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                                <!-- Danh mục 05 -->
                                <tr>
                                    <td>DM05</td>

                                    <td class="category-name">
                                        Bánh mì
                                    </td>

                                    <td>
                                        Các loại bánh mì và món ăn nhanh
                                    </td>

                                    <td class="category-count">5</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">

                                            <a href="#category-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#category-list"
                                               class="button button-secondary admin-small-button">
                                                Xem
                                            </a>

                                        </div>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </section>

                <!-- Nguyên tắc quản lý -->
                <section class="category-rules admin-notice">

                    <h2>Nguyên tắc quản lý danh mục</h2>

                    <ul>
                        <li>
                            Mỗi món ăn thuộc một danh mục phù hợp.
                        </li>

                        <li>
                            Tên danh mục không được để trống.
                        </li>

                        <li>
                            Danh mục ngừng hoạt động không hiển thị
                            trong thực đơn dành cho khách hàng.
                        </li>

                        <li>
                            Không xóa danh mục khi vẫn còn món ăn
                            đang tham chiếu đến danh mục đó.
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

    <!-- JavaScript quan tri C6 -->
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/12-quan-tri-danh-muc-c6.js') }}"></script>

    <script src="{{ asset('js/15-quan-tri-c7.js') }}"></script>
</body>
</html>