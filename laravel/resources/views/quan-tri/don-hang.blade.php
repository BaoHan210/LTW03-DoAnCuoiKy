<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Quản lý và theo dõi đơn hàng trong hệ thống đặt món CampusBite.">
    <title>Quản lý đơn hàng | CampusBite</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
</head>

<body class="admin-page admin-order-page">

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

                <li>
                    <a href="don-hang.html" aria-current="page">
                        Đơn hàng
                    </a>
                </li>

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
        <section class="order-management">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">
                    <p class="section-label">Quản lý hoạt động</p>

                    <h1>Quản lý đơn hàng</h1>

                    <p class="section-description">
                        Theo dõi, tra cứu và kiểm soát quá trình xử lý
                        đơn đặt món của khách hàng.
                    </p>
                </div>

                <!-- Tổng quan đơn hàng -->
                <section class="order-overview">

                    <h2 class="section-title">Tổng quan đơn hàng</h2>

                    <div class="statistics-grid">

                        <article class="statistic-card statistic-total">
                            <h3>Tổng đơn hàng</h3>
                            <p class="statistic-number">120</p>
                        </article>

                        <article class="statistic-card statistic-orders">
                            <h3>Đơn mới</h3>
                            <p class="statistic-number">15</p>
                        </article>

                        <article class="statistic-card statistic-processing">
                            <h3>Đang thực hiện</h3>
                            <p class="statistic-number">20</p>
                        </article>

                        <article class="statistic-card statistic-products">
                            <h3>Đã hoàn thành</h3>
                            <p class="statistic-number">75</p>
                        </article>

                        <article class="statistic-card statistic-cancelled">
                            <h3>Đã hủy</h3>
                            <p class="statistic-number">10</p>
                        </article>

                    </div>
                </section>

                <!-- Tìm kiếm và lọc đơn hàng -->
                <section class="order-search-section admin-panel">

                    <h2 class="section-title">
                        Tìm kiếm và lọc đơn hàng
                    </h2>

                    <form action="#"
                          method="get"
                          class="search-form admin-filter-form">

                        <div class="form-group">
                            <label for="order-keyword">
                                Mã đơn hoặc tên khách hàng
                            </label>

                            <input
                                type="search"
                                id="order-keyword"
                                name="keyword"
                                placeholder="Nhập mã đơn hoặc tên khách hàng"
                            >
                        </div>

                        <div class="form-group">
                            <label for="order-status">
                                Trạng thái đơn hàng
                            </label>

                            <select id="order-status" name="order_status">
                                <option value="">Tất cả trạng thái</option>
                                <option value="moi">Mới</option>
                                <option value="dang_lam">Đang làm</option>
                                <option value="san_sang">Sẵn sàng</option>
                                <option value="da_nhan">Đã nhận</option>
                                <option value="da_huy">Đã hủy</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="payment-status">
                                Trạng thái thanh toán
                            </label>

                            <select id="payment-status" name="payment_status">
                                <option value="">Tất cả trạng thái</option>
                                <option value="pending">Chờ thanh toán</option>
                                <option value="paid">Đã thanh toán</option>
                                <option value="failed">Thanh toán thất bại</option>
                                <option value="refunded">Đã hoàn tiền</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="fulfillment-type">
                                Hình thức nhận món
                            </label>

                            <select id="fulfillment-type"
                                    name="fulfillment_type">

                                <option value="">Tất cả hình thức</option>
                                <option value="pickup">Nhận tại quầy</option>
                                <option value="delivery">Giao trong khuôn viên</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="order-date">
                                Ngày đặt hàng
                            </label>

                            <input
                                type="date"
                                id="order-date"
                                name="order_date"
                            >
                        </div>

                        <button type="submit"
                                class="button button-primary">
                            Tìm kiếm
                        </button>

                    </form>
                </section>

                <!-- Danh sách đơn hàng -->
                <section class="order-list-section admin-panel">

                    <h2 class="section-title">
                        Danh sách đơn hàng
                    </h2>

                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng danh sách đơn hàng"
                         tabindex="0">

                        <table class="admin-table order-list-table">

                            <caption>Danh sách đơn hàng minh họa</caption>

                            <thead>
                                <tr>
                                    <th scope="col">Mã đơn</th>
                                    <th scope="col">Khách hàng</th>
                                    <th scope="col">Thời gian nhận</th>
                                    <th scope="col">Hình thức</th>
                                    <th scope="col">Tổng tiền</th>
                                    <th scope="col">Trạng thái đơn</th>
                                    <th scope="col">Thanh toán</th>
                                    <th scope="col">Chi tiết</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td class="admin-order-code">UM001</td>
                                    <td>Nguyễn Văn A</td>
                                    <td class="admin-order-time">07:30 - 07:45</td>
                                    <td>Nhận tại quầy</td>
                                    <td class="admin-price">53.000đ</td>

                                    <td>
                                        <span class="status status-new">
                                            Mới
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-preparing">
                                            Chờ thanh toán
                                        </span>
                                    </td>

                                    <td>
                                        <a href="#order-detail-1"
                                           class="button button-secondary admin-small-button">
                                            Xem chi tiết
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="admin-order-code">UM002</td>
                                    <td>Trần Thị B</td>
                                    <td class="admin-order-time">08:00 - 08:15</td>
                                    <td>Giao trong khuôn viên</td>
                                    <td class="admin-price">75.000đ</td>

                                    <td>
                                        <span class="status status-preparing">
                                            Đang làm
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đã thanh toán
                                        </span>
                                    </td>

                                    <td>
                                        <a href="#order-detail-2"
                                           class="button button-secondary admin-small-button">
                                            Xem chi tiết
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="admin-order-code">UM003</td>
                                    <td>Lê Văn C</td>
                                    <td class="admin-order-time">08:15 - 08:30</td>
                                    <td>Nhận tại quầy</td>
                                    <td class="admin-price">45.000đ</td>

                                    <td>
                                        <span class="status status-ready">
                                            Sẵn sàng
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đã thanh toán
                                        </span>
                                    </td>

                                    <td>
                                        <a href="#order-detail-3"
                                           class="button button-secondary admin-small-button">
                                            Xem chi tiết
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="admin-order-code">UM004</td>
                                    <td>Phạm Thị D</td>
                                    <td class="admin-order-time">09:00 - 09:15</td>
                                    <td>Giao trong khuôn viên</td>
                                    <td class="admin-price">62.000đ</td>

                                    <td>
                                        <span class="status status-cancelled">
                                            Đã hủy
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-completed">
                                            Đã hoàn tiền
                                        </span>
                                    </td>

                                    <td>
                                        <a href="#order-detail-4"
                                           class="button button-secondary admin-small-button">
                                            Xem chi tiết
                                        </a>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Chi tiết đơn hàng -->
                <section class="order-detail-section">

                    <h2 class="section-title">
                        Thông tin chi tiết đơn hàng minh họa
                    </h2>

                    <div class="admin-order-detail-grid">

                        <!-- Đơn hàng 01 -->
                        <article class="order-detail-card detail-new"
                                 id="order-detail-1">

                            <header class="admin-order-detail-header">
                                <h3>Đơn hàng UM001</h3>

                                <span class="status status-new">
                                    Mới
                                </span>
                            </header>

                            <dl class="admin-order-information">

                                <div>
                                    <dt>Khách hàng</dt>
                                    <dd>Nguyễn Văn A</dd>
                                </div>

                                <div>
                                    <dt>Số điện thoại</dt>
                                    <dd>0900000001</dd>
                                </div>

                                <div>
                                    <dt>Hình thức nhận</dt>
                                    <dd>Nhận tại quầy</dd>
                                </div>

                                <div>
                                    <dt>Khung giờ nhận</dt>
                                    <dd>07:30 - 07:45</dd>
                                </div>

                                <div>
                                    <dt>Trạng thái đơn hàng</dt>
                                    <dd>
                                        <span class="status status-new">
                                            Mới
                                        </span>
                                    </dd>
                                </div>

                                <div>
                                    <dt>Trạng thái thanh toán</dt>
                                    <dd>
                                        <span class="status status-preparing">
                                            Chờ thanh toán
                                        </span>
                                    </dd>
                                </div>

                            </dl>

                            <h4>Món ăn trong đơn</h4>

                            <div class="admin-table-scroll"
                                 role="region"
                                 aria-label="Chi tiết món ăn đơn UM001"
                                 tabindex="0">

                                <table class="admin-table order-items-table">

                                    <caption>
                                        Chi tiết món ăn của đơn UM001
                                    </caption>

                                    <thead>
                                        <tr>
                                            <th scope="col">Tên món</th>
                                            <th scope="col">Số lượng</th>
                                            <th scope="col">Đơn giá</th>
                                            <th scope="col">Thành tiền</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>Cơm gà</td>
                                            <td>1</td>
                                            <td>45.000đ</td>
                                            <td class="admin-price">45.000đ</td>
                                        </tr>

                                        <tr>
                                            <td>Trà đào</td>
                                            <td>1</td>
                                            <td>8.000đ</td>
                                            <td class="admin-price">8.000đ</td>
                                        </tr>
                                    </tbody>

                                </table>

                            </div>

                            <p class="admin-order-total">
                                <span>Tổng thanh toán:</span>
                                <strong>53.000đ</strong>
                            </p>

                        </article>

                        <!-- Đơn hàng 02 -->
                        <article class="order-detail-card detail-preparing"
                                 id="order-detail-2">

                            <header class="admin-order-detail-header">
                                <h3>Đơn hàng UM002</h3>

                                <span class="status status-preparing">
                                    Đang làm
                                </span>
                            </header>

                            <p>
                                Khách hàng: Trần Thị B. Đơn hàng đang được
                                nhân viên nhà bếp chuẩn bị.
                            </p>

                            <p>
                                <strong>Hình thức nhận:</strong>
                                Giao trong khuôn viên.
                            </p>

                            <p class="admin-payment-information">
                                <strong>Trạng thái thanh toán:</strong>

                                <span class="status status-ready">
                                    Đã thanh toán
                                </span>
                            </p>

                        </article>

                        <!-- Đơn hàng 03 -->
                        <article class="order-detail-card detail-ready"
                                 id="order-detail-3">

                            <header class="admin-order-detail-header">
                                <h3>Đơn hàng UM003</h3>

                                <span class="status status-ready">
                                    Sẵn sàng
                                </span>
                            </header>

                            <p>
                                Khách hàng: Lê Văn C. Đơn hàng đã sẵn sàng
                                để khách hàng đến nhận.
                            </p>

                            <p>
                                <strong>Hình thức nhận:</strong>
                                Nhận tại quầy.
                            </p>

                            <p class="admin-payment-information">
                                <strong>Trạng thái thanh toán:</strong>

                                <span class="status status-ready">
                                    Đã thanh toán
                                </span>
                            </p>

                        </article>

                        <!-- Đơn hàng 04 -->
                        <article class="order-detail-card detail-cancelled"
                                 id="order-detail-4">

                            <header class="admin-order-detail-header">
                                <h3>Đơn hàng UM004</h3>

                                <span class="status status-cancelled">
                                    Đã hủy
                                </span>
                            </header>

                            <p>
                                Khách hàng: Phạm Thị D. Đơn hàng đã bị hủy
                                và giao dịch đã được hoàn tiền.
                            </p>

                            <p class="admin-payment-information">
                                <strong>Trạng thái thanh toán:</strong>

                                <span class="status status-completed">
                                    Đã hoàn tiền
                                </span>
                            </p>

                        </article>

                    </div>
                </section>

                <!-- Quy trình xử lý đơn hàng -->
                <section class="order-status-rules admin-panel">

                    <h2 class="section-title">
                        Quy trình và quy tắc xử lý đơn hàng
                    </h2>

                    <ol class="admin-order-workflow">

                        <li class="workflow-new">
                            Đơn hàng mới được ghi nhận với trạng thái
                            <strong>Mới</strong>.
                        </li>

                        <li class="workflow-preparing">
                            Nhân viên nhà bếp tiếp nhận và chuyển sang
                            trạng thái <strong>Đang làm</strong>.
                        </li>

                        <li class="workflow-ready">
                            Sau khi chuẩn bị xong, nhân viên chuyển sang
                            trạng thái <strong>Sẵn sàng</strong>.
                        </li>

                        <li class="workflow-completed">
                            Khi khách hàng nhận món, đơn hàng chuyển
                            sang trạng thái <strong>Đã nhận</strong>.
                        </li>

                        <li class="workflow-cancelled">
                            Đơn hàng chỉ được hủy hợp lệ khi đang
                            ở trạng thái <strong>Mới</strong>.
                        </li>

                    </ol>

                    <div class="admin-notice order-rule-note">

                        <h3>Lưu ý nghiệp vụ</h3>

                        <ul>
                            <li>
                                Trạng thái thanh toán được quản lý độc lập
                                với trạng thái đơn hàng.
                            </li>

                            <li>
                                Mọi lần thay đổi trạng thái đơn hàng
                                phải được lưu vào lịch sử.
                            </li>

                            <li>
                                Khi hủy đơn hợp lệ, hệ thống hoàn lại đúng
                                một lượt sức chứa của khung giờ.
                            </li>

                            <li>
                                Đơn đã hủy không được tiếp tục chuyển
                                sang quy trình chuẩn bị món.
                            </li>

                            <li>
                                Việc thay đổi trạng thái phải được kiểm tra
                                quyền của người thực hiện.
                            </li>
                        </ul>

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