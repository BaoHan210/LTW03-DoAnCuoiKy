@extends('layouts.quan-tri')

@section('title', 'Quản lý đơn hàng | CampusBite')
@section('description', 'Quản lý và theo dõi đơn hàng trong hệ thống đặt món CampusBite.')
@section('body-class', 'admin-page admin-order-page')

@section('content')
        <section class="order-management">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">
                    <p class="section-label">Quản lý hoạt động</p>

                    <h1>Quản lý đơn hàng</h1>
                    <p><a class="button button-secondary" href="{{ route('qt.thu-cong',['muc'=>'don-hang']) }}">Chế độ thủ công (không cần JavaScript)</a></p>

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
                            <p class="statistic-number" id="order-stat-total">—</p>
                        </article>

                        <article class="statistic-card statistic-orders">
                            <h3>Đơn mới</h3>
                            <p class="statistic-number" id="order-stat-new">—</p>
                        </article>

                        <article class="statistic-card statistic-processing">
                            <h3>Đang thực hiện</h3>
                            <p class="statistic-number" id="order-stat-processing">—</p>
                        </article>

                        <article class="statistic-card statistic-products">
                            <h3>Đã hoàn thành</h3>
                            <p class="statistic-number" id="order-stat-completed">—</p>
                        </article>

                        <article class="statistic-card statistic-cancelled">
                            <h3>Đã hủy</h3>
                            <p class="statistic-number" id="order-stat-cancelled">—</p>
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
                                <option value="chua_thanh_toan">Chưa thanh toán</option>
                                <option value="da_thanh_toan">Đã thanh toán</option>


                            </select>
                        </div>

                        <div class="form-group">
                            <label for="fulfillment-type">
                                Hình thức nhận món
                            </label>

                            <select id="fulfillment-type"
                                    name="fulfillment_type">

                                <option value="">Tất cả hình thức</option>
                                <option value="tai_quay">Nhận tại quầy</option>
                                <option value="giao_tan_noi">Giao trong khuôn viên</option>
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

        <p id="order-message" role="status"></p>

                    <h2 class="section-title">
                        Danh sách đơn hàng
                    </h2>

                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng danh sách đơn hàng"
                         tabindex="0">

                        <table class="admin-table order-list-table">

                            <caption>Danh sách đơn hàng</caption>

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

                            <tbody id="order-table-body">
        <tr>
            <td colspan="8">Đang tải dữ liệu...</td>
        </tr>
    </tbody>
                        </table>
    <div id="order-pagination" class="form-actions"></div>
                    </div>
                </section>

                <!-- Chi tiết đơn hàng -->
                <section class="order-detail-section"
             id="order-detail-section">

        <h2 class="section-title">
            Thông tin chi tiết đơn hàng
        </h2>

        <div id="order-detail-content"
             class="admin-order-detail-grid"
             aria-live="polite">

            <p>Chọn một đơn hàng để xem chi tiết.</p>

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

@endsection


@push('scripts')
<script src="{{ asset('js/19-quan-tri-don-hang.js') }}" defer></script>
@endpush
