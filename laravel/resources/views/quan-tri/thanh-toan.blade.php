@extends('layouts.quan-tri')

@section('title', 'Quản lý thanh toán | CampusBite')
@section('description', 'Theo dõi và đối chiếu giao dịch thanh toán trong hệ thống CampusBite.')
@section('body-class', 'admin-page admin-payment-page')

@section('content')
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
                            <p class="statistic-number" id="payment-stat-total">—</p>
                        </article>

                        <article class="statistic-card statistic-products">
                            <h3>Giao dịch thành công</h3>
                            <p class="statistic-number" id="payment-stat-success">—</p>
                        </article>

                        <article class="statistic-card statistic-processing">
                            <h3>Giao dịch đang chờ</h3>
                            <p class="statistic-number" id="payment-stat-pending">—</p>
                        </article>

                        <article class="statistic-card statistic-failed">
                            <h3>Đơn chưa thanh toán</h3>
                            <p class="statistic-number" id="payment-stat-unpaid">—</p>
                        </article>

                        <article class="statistic-card statistic-products">
                            <h3>Tổng tiền đã thu</h3>
                            <p class="statistic-number" id="payment-stat-amount">—</p>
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
                                <option value="tien_mat">Tiền mặt</option>
                                <option value="momo">MoMo (dữ liệu cũ)</option>

                            </select>

                        </div>

                        <div class="form-group">

                            <label for="transaction-status">
                                Trạng thái giao dịch
                            </label>

                            <select id="transaction-status" name="status">

                                <option value="">Tất cả trạng thái</option>
                                <option value="cho_thanh_toan">Đang chờ</option>
                                <option value="thanh_cong">Thành công</option>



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
        <p id="payment-message" role="status"></p>

                    <h2 class="section-title">
                        Danh sách giao dịch
                    </h2>

                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng danh sách giao dịch thanh toán"
                         tabindex="0">

                        <table class="admin-table payment-list-table">

                            <caption>
                                Danh sách giao dịch thanh toán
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
    <th scope="col">Chi tiết</th>
                                </tr>
                            </thead>

                            <tbody id="payment-table-body">
        <tr>
            <td colspan="8">Đang tải dữ liệu...</td>
        </tr>
    </tbody>

                        </table>
    <div id="payment-pagination"
         class="form-actions"></div>

                    </div>

                </section>

                <!-- Chi tiet giao dich -->
    <section class="admin-panel"
             id="payment-detail-section">

        <h2 class="section-title">
            Chi tiết giao dịch và đối chiếu
        </h2>

        <div id="payment-detail-content"
             aria-live="polite">
            <p>Chọn một giao dịch để xem chi tiết.</p>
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


                    </div>

                </section>

                <!-- Quy tắc nghiệp vụ -->
                <section class="payment-business-rules admin-notice">

                    <h2>Quy tắc nghiệp vụ thanh toán</h2>
                    <ul>
                        <li>Chỉ hỗ trợ tiền mặt khi nhận món.</li>
                        <li>Nhân viên xác nhận đã thu tiền trước khi giao món.</li>
                        <li>Trạng thái thanh toán được quản lý độc lập với trạng thái đơn.</li>
                        <li>Không ghi nhận thu tiền trùng hoặc thu tiền cho đơn đã hủy.</li>
                        <li>Mã QR nhận món không thực hiện chuyển tiền.</li>
                    </ul>

                </section>

            </div>
        </section>

@endsection


@push('scripts')
<script src="{{ asset('js/20-quan-tri-thanh-toan.js') }}" defer></script>
@endpush
