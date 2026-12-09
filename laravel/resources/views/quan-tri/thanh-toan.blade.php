<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Quản lý giao dịch thanh toán tiền mặt và MoMo Sandbox trong hệ thống CampusBite.">
    <title>Quản lý thanh toán | CampusBite</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
</head>

<body class="admin-page admin-payment-page">

    <!-- Header quản trị -->
    <header class="admin-header">
        <div class="container">
            <a class="logo" href="index.html">
                <span class="logo-text">Campus<span class="logo-accent">Bite</span> Admin</span>
            </a>

            <p class="admin-user">Xin chào, Quản trị viên</p>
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

                <li>
                    <a href="thanh-toan.html" aria-current="page">
                        Thanh toán
                    </a>
                </li>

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
        <section class="payment-management">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">

                    <p class="section-label">Quản lý giao dịch</p>

                    <h1>Quản lý thanh toán</h1>

                    <p class="section-description">
                        Theo dõi phương thức thanh toán, trạng thái giao dịch
                        và quá trình xử lý các khoản thanh toán của đơn hàng.
                    </p>

                </div>

                <!-- Tổng quan thanh toán -->
                <section class="payment-overview">

                    <h2 class="section-title">Tổng quan thanh toán</h2>

                    <div class="statistics-grid">

                        <article class="statistic-card statistic-total">
                            <h3>Tổng giao dịch</h3>
                            <p class="statistic-number">120</p>
                        </article>

                        <article class="statistic-card statistic-products">
                            <h3>Đã thanh toán</h3>
                            <p class="statistic-number">85</p>
                        </article>

                        <article class="statistic-card statistic-processing">
                            <h3>Đang chờ</h3>
                            <p class="statistic-number">15</p>
                        </article>

                        <article class="statistic-card statistic-failed">
                            <h3>Thất bại</h3>
                            <p class="statistic-number">12</p>
                        </article>

                        <article class="statistic-card statistic-refunded">
                            <h3>Đã hoàn tiền</h3>
                            <p class="statistic-number">8</p>
                        </article>

                    </div>

                </section>

                <!-- Phương thức thanh toán -->
                <section class="payment-method-section">

                    <h2 class="section-title">
                        Phương thức thanh toán
                    </h2>

                    <div class="admin-payment-method-grid">

                        <div class="payment-method-card method-cash">

                            <p class="payment-method-label">
                                Tiền mặt
                            </p>

                            <h3>Tiền mặt khi nhận món</h3>

                            <p>
                                Khách hàng thanh toán trực tiếp khi nhận món
                                tại quầy hoặc khi nhận đơn giao trong khuôn viên.
                            </p>

                        </div>

                        <div class="payment-method-card method-momo">

                            <p class="payment-method-label">
                                MoMo Sandbox
                            </p>

                            <h3>Ví điện tử MoMo Sandbox</h3>

                            <p>
                                Khách hàng thực hiện thanh toán thông qua môi trường
                                thử nghiệm của MoMo. Hệ thống kiểm tra kết quả giao dịch
                                trước khi ghi nhận thanh toán thành công.
                            </p>

                        </div>

                    </div>

                </section>

                <!-- Tìm kiếm giao dịch -->
                <section class="payment-search-section admin-panel">

                    <h2 class="section-title">
                        Tìm kiếm giao dịch
                    </h2>

                    <form action="#"
                          method="get"
                          class="search-form admin-filter-form">

                        <div class="form-group">

                            <label for="payment-keyword">
                                Mã giao dịch hoặc mã đơn
                            </label>

                            <input
                                type="search"
                                id="payment-keyword"
                                name="keyword"
                                placeholder="Nhập mã giao dịch hoặc mã đơn"
                            >

                        </div>

                        <div class="form-group">

                            <label for="payment-method">
                                Phương thức thanh toán
                            </label>

                            <select id="payment-method" name="method">

                                <option value="">Tất cả phương thức</option>
                                <option value="cash">Tiền mặt</option>
                                <option value="momo">MoMo Sandbox</option>

                            </select>

                        </div>

                        <div class="form-group">

                            <label for="transaction-status">
                                Trạng thái giao dịch
                            </label>

                            <select id="transaction-status" name="status">

                                <option value="">Tất cả trạng thái</option>
                                <option value="pending">Đang chờ</option>
                                <option value="success">Thành công</option>
                                <option value="failed">Thất bại</option>
                                <option value="refunded">Đã hoàn tiền</option>

                            </select>

                        </div>

                        <div class="form-group">

                            <label for="transaction-date">
                                Ngày giao dịch
                            </label>

                            <input
                                type="date"
                                id="transaction-date"
                                name="transaction_date"
                            >

                        </div>

                        <button type="submit"
                                class="button button-primary">

                            Tìm kiếm

                        </button>

                    </form>

                </section>

                <!-- Danh sách giao dịch -->
                <section class="payment-list-section admin-panel">

                    <h2 class="section-title">
                        Danh sách giao dịch
                    </h2>

                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng danh sách giao dịch thanh toán"
                         tabindex="0">

                        <table class="admin-table payment-list-table">

                            <caption>
                                Danh sách giao dịch thanh toán minh họa
                            </caption>

                            <thead>
                                <tr>
                                    <th scope="col">Mã giao dịch</th>
                                    <th scope="col">Mã đơn hàng</th>
                                    <th scope="col">Khách hàng</th>
                                    <th scope="col">Phương thức</th>
                                    <th scope="col">Số tiền</th>
                                    <th scope="col">Trạng thái</th>
                                    <th scope="col">Thời gian</th>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Giao dịch 01 -->
                                <tr>
                                    <td class="transaction-code">GD001</td>
                                    <td>UM001</td>
                                    <td>Nguyễn Văn A</td>

                                    <td>
                                        <span class="payment-method-tag tag-cash">
                                            Tiền mặt
                                        </span>
                                    </td>

                                    <td class="admin-price">53.000đ</td>

                                    <td>
                                        <span class="status status-preparing">
                                            Đang chờ
                                        </span>
                                    </td>

                                    <td class="transaction-time">
                                        30/11/2026 07:00
                                    </td>
                                </tr>

                                <!-- Giao dịch 02 -->
                                <tr>
                                    <td class="transaction-code">GD002</td>
                                    <td>UM002</td>
                                    <td>Trần Thị B</td>

                                    <td>
                                        <span class="payment-method-tag tag-momo">
                                            MoMo Sandbox
                                        </span>
                                    </td>

                                    <td class="admin-price">75.000đ</td>

                                    <td>
                                        <span class="status status-ready">
                                            Thành công
                                        </span>
                                    </td>

                                    <td class="transaction-time">
                                        30/11/2026 07:10
                                    </td>
                                </tr>

                                <!-- Giao dịch 03 -->
                                <tr>
                                    <td class="transaction-code">GD003</td>
                                    <td>UM003</td>
                                    <td>Lê Văn C</td>

                                    <td>
                                        <span class="payment-method-tag tag-momo">
                                            MoMo Sandbox
                                        </span>
                                    </td>

                                    <td class="admin-price">45.000đ</td>

                                    <td>
                                        <span class="status status-cancelled">
                                            Thất bại
                                        </span>
                                    </td>

                                    <td class="transaction-time">
                                        30/11/2026 07:15
                                    </td>
                                </tr>

                                <!-- Giao dịch 04 -->
                                <tr>
                                    <td class="transaction-code">GD004</td>
                                    <td>UM004</td>
                                    <td>Phạm Thị D</td>

                                    <td>
                                        <span class="payment-method-tag tag-momo">
                                            MoMo Sandbox
                                        </span>
                                    </td>

                                    <td class="admin-price">62.000đ</td>

                                    <td>
                                        <span class="status status-completed">
                                            Đã hoàn tiền
                                        </span>
                                    </td>

                                    <td class="transaction-time">
                                        30/11/2026 07:20
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </section>

                <!-- Quy trình xử lý thanh toán -->
                <section class="payment-detail-section">

                    <h2 class="section-title">
                        Quy trình xử lý thanh toán
                    </h2>

                    <div class="admin-payment-process-grid">

                        <!-- Quy trình tiền mặt -->
                        <article class="payment-process-card process-cash">

                            <h3>1. Thanh toán bằng tiền mặt</h3>

                            <ol class="payment-process-list">

                                <li>
                                    Khách hàng chọn phương thức tiền mặt
                                    khi đặt món.
                                </li>

                                <li>
                                    Hệ thống ghi nhận phương thức thanh toán
                                    của đơn hàng.
                                </li>

                                <li>
                                    Khách hàng thanh toán khi nhận món.
                                </li>

                                <li>
                                    Giao dịch được cập nhật sau khi xác nhận
                                    đã thu tiền.
                                </li>

                            </ol>

                        </article>

                        <!-- Quy trình MoMo -->
                        <article class="payment-process-card process-momo">

                            <h3>2. Thanh toán bằng MoMo Sandbox</h3>

                            <ol class="payment-process-list">

                                <li>
                                    Khách hàng chọn thanh toán bằng MoMo.
                                </li>

                                <li>
                                    Hệ thống tạo yêu cầu thanh toán và chuyển
                                    khách hàng đến môi trường MoMo Sandbox.
                                </li>

                                <li>
                                    Hệ thống tiếp nhận kết quả giao dịch
                                    và kiểm tra tính hợp lệ.
                                </li>

                                <li>
                                    Nếu thanh toán thất bại, khách hàng
                                    được phép thử lại trong thời hạn thanh toán.
                                </li>

                                <li>
                                    Nếu thanh toán thành công, hệ thống ghi nhận
                                    kết quả và cập nhật trạng thái giao dịch.
                                </li>

                            </ol>

                        </article>

                    </div>

                </section>

                <!-- Quy tắc nghiệp vụ -->
                <section class="payment-business-rules admin-notice">

                    <h2>Quy tắc nghiệp vụ thanh toán</h2>

                    <ul>

                        <li>
                            Trạng thái thanh toán được quản lý độc lập
                            với trạng thái đơn hàng.
                        </li>

                        <li>
                            Thời hạn thanh toán trực tuyến mặc định là 10 phút.
                        </li>

                        <li>
                            Khách hàng được thử lại khi giao dịch thất bại
                            và đơn hàng vẫn còn thời hạn thanh toán.
                        </li>

                        <li>
                            Không được tự động hủy đơn khi chưa xác định
                            kết quả của giao dịch đang xử lý hoặc chưa rõ kết quả.
                        </li>

                        <li>
                            Khi hết thời hạn, hệ thống cần kiểm tra lại
                            giao dịch trước khi thực hiện hủy đơn.
                        </li>

                        <li>
                            Giao dịch thanh toán thành công đến muộn sau khi
                            đơn đã bị hủy phải được ghi nhận để đối soát
                            và xử lý hoàn tiền.
                        </li>

                        <li>
                            Đơn hàng đã hủy không được chuyển sang quy trình
                            chuẩn bị món chỉ vì nhận được thông báo
                            thanh toán thành công muộn.
                        </li>

                        <li>
                            Thông tin xác thực và khóa bí mật của MoMo
                            không được lưu trực tiếp trong mã nguồn công khai.
                        </li>

                        <li>
                            Thông báo kết quả từ MoMo phải được kiểm tra
                            chữ ký ở phía máy chủ.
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