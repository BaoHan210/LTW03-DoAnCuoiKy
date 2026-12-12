@extends('layouts.quan-tri')

@section('can-bieu-do', '1')

@section('title', 'Thống kê và báo cáo | CampusBite')
@section('description', 'Thống kê doanh thu, đơn hàng và hoạt động kinh doanh của hệ thống CampusBite.')
@section('body-class', 'admin-page admin-statistics-page')

@section('content')
        <section class="statistics-page">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">

                    <p class="section-label">Báo cáo hoạt động</p>

                    <h1>Thống kê và báo cáo</h1>
                    <p><a class="button button-secondary" href="{{ route('qt.thu-cong',['muc'=>'thong-ke']) }}">Chế độ thủ công (không cần JavaScript)</a></p>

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
                                id="report-from" required
                                name="from_date"
                            >

                        </div>

                        <div class="form-group">

                            <label for="report-to">Đến ngày</label>

                            <input
                                type="date"
                                id="report-to" required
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
                                <option value="slots">Doanh thu theo khung giờ</option>
                                <option value="waiting">Thời gian chờ</option>
                            </select>

                        </div>

                        <button type="submit"
                                class="button button-primary">

                            Xem báo cáo

                        </button>

                    </form>
        <p id="report-period"></p>
        <p id="report-message" role="status"></p>
                </section>

                <!-- Các chỉ số tổng quan -->
                <section class="statistics-overview">

                    <h2 class="section-title">Các chỉ số tổng quan</h2>

                    <div class="statistics-grid">
    <article class="statistic-card statistic-revenue">
        <h3>Tổng doanh thu</h3>
        <p class="statistic-number" id="report-revenue">—</p>
        <p>Giao dịch thành công trong kỳ</p>
    </article>

    <article class="statistic-card statistic-orders">
        <h3>Tổng đơn hàng</h3>
        <p class="statistic-number" id="report-orders">—</p>
        <p>Đơn được tạo trong kỳ</p>
    </article>

    <article class="statistic-card statistic-products">
        <h3>Đơn hoàn thành</h3>
        <p class="statistic-number" id="report-completed">—</p>
        <p>Đơn đã nhận</p>
    </article>

    <article class="statistic-card statistic-cancelled">
        <h3>Đơn đã hủy</h3>
        <p class="statistic-number" id="report-cancelled">—</p>
        <p>Đơn bị hủy</p>
    </article>

    <article class="statistic-card statistic-average">
        <h3>Giá trị đơn trung bình</h3>
        <p class="statistic-number" id="report-average">—</p>
        <p>Theo đơn hoàn thành</p>
    </article>
    </div>

                </section>

                <!-- Thống kê doanh thu -->

<section class="revenue-report admin-panel" id="report-section-revenue">
    <h2 class="section-title">Thống kê doanh thu</h2>
    <p>Doanh thu theo ngày thanh toán thành công,
       sử dụng giờ Việt Nam.</p>
    <div id="report-revenue-chart"></div>

    <div class="admin-table-scroll" tabindex="0"
         role="region" aria-label="Doanh thu theo ngày">
        <table class="admin-table">
            <caption>Doanh thu theo ngày</caption>
            <thead><tr><th scope="col">Ngày</th><th scope="col">Giao dịch thành công</th><th scope="col">Doanh thu</th></tr></thead>
            <tbody id="report-revenue-body">
                <tr>
                    <td colspan="3">Đang tải...</td>
                </tr>
            </tbody>
        </table>
    </div>
    </section>


<!-- HT02 - Doanh thu theo khung gio -->
<section class="admin-panel" id="report-section-slots">

    <h2 class="section-title">
        Doanh thu theo khung giờ nhận món
    </h2>

    <p>
        Tổng hợp giao dịch thành công trong kỳ
        theo khung giờ nhận món 15 phút.
    </p>

    <div class="statistics-grid">

        <article class="statistic-card">
            <h3>Khung giờ cao điểm</h3>
            <p class="statistic-number"
               id="report-peak-slot">—</p>
        </article>

        <article class="statistic-card">
            <h3>Doanh thu khung giờ cao điểm</h3>
            <p class="statistic-number"
               id="report-peak-revenue">—</p>
        </article>

    </div>

    <div id="report-slot-chart"></div>

    <div class="admin-table-scroll"
         tabindex="0"
         role="region"
         aria-label="Doanh thu theo khung giờ">

        <table class="admin-table">

            <caption>Doanh thu theo khung giờ</caption>

            <thead>
                <tr>
                    <th scope="col">Khung giờ</th>
                    <th scope="col">Giao dịch thành công</th>
                    <th scope="col">Doanh thu</th>
                </tr>
            </thead>

            <tbody id="report-slot-body">
                <tr>
                    <td colspan="3">Đang tải...</td>
                </tr>
            </tbody>

        </table>

    </div>

</section>

                <!-- HT02 - Thoi gian cho trung binh -->
                <section class="admin-panel" id="report-section-waiting">

                    <h2 class="section-title">
                        Thống kê thời gian chờ
                    </h2>

                    <p>
                        Thời gian từ lúc khách đặt hàng đến khi
                        món lần đầu chuyển sang trạng thái sẵn sàng.
                    </p>

                    <div class="statistics-grid">

                        <article class="statistic-card">
                            <h3>Thời gian chờ trung bình</h3>
                            <p class="statistic-number"
                            id="report-wait-average">—</p>
                        </article>

                        <article class="statistic-card">
                            <h3>Số đơn được thống kê</h3>
                            <p class="statistic-number"
                            id="report-wait-count">—</p>
                        </article>

                    </div>

                    <div id="report-wait-chart"></div>

                    <div class="admin-table-scroll"
                        tabindex="0"
                        role="region"
                        aria-label="Thời gian chờ theo ngày">

                        <table class="admin-table">

                            <caption>Thời gian chờ theo ngày đặt</caption>

                            <thead>
                                <tr>
                                    <th scope="col">Ngày đặt</th>
                                    <th scope="col">Số đơn</th>
                                    <th scope="col">Thời gian chờ trung bình</th>
                                </tr>
                            </thead>

                            <tbody id="report-wait-body">
                                <tr>
                                    <td colspan="3">Đang tải...</td>
                                </tr>
                            </tbody>

                        </table>

                    </div>

                    <p>
                        Không tính đơn đã hủy, đơn chưa sẵn sàng
                        hoặc đơn có thời gian không hợp lệ.
                    </p>

                </section>
                <!-- Thống kê đơn hàng và thanh toán -->
                <div class="reports-grid">

                    <!-- Trạng thái đơn hàng -->

<section class="order-report admin-panel" id="report-section-orders">
    <h2 class="section-title">Trạng thái đơn hàng</h2>
    <div id="report-order-chart"></div>

    <div class="admin-table-scroll" tabindex="0"
         role="region" aria-label="Đơn hàng theo trạng thái">
        <table class="admin-table">
            <caption>Đơn hàng theo trạng thái</caption>
            <thead><tr><th scope="col">Trạng thái</th><th scope="col">Số lượng</th><th scope="col">Tỷ lệ</th></tr></thead>
            <tbody id="report-order-body">
                <tr>
                    <td colspan="3">Đang tải...</td>
                </tr>
            </tbody>
        </table>
    </div>
    </section>

                    <!-- Phương thức thanh toán -->

<section class="payment-report admin-panel" id="report-section-payments">
    <h2 class="section-title">Phương thức thanh toán</h2>

    <figure class="payment-chart">
        <div class="payment-donut" id="report-payment-donut"
             role="img" aria-label="Đang tải dữ liệu">
            <div class="payment-donut-center">
                <strong id="report-payment-total">—</strong>
                <span>Giao dịch</span>
            </div>
        </div>

        <figcaption class="payment-chart-legend">
            <div class="payment-legend-item">
                <span class="legend-dot legend-cash"></span>
                <span>Tiền mặt</span>
                <strong id="report-cash-percent">—</strong>
            </div>
            <div class="payment-legend-item">
                <span class="legend-dot legend-momo"></span>
                <span>MoMo (dữ liệu cũ)</span>
                <strong id="report-momo-percent">—</strong>
            </div>
        </figcaption>
    </figure>

    <div class="admin-table-scroll" tabindex="0"
         role="region" aria-label="Giao dịch thành công theo phương thức">
        <table class="admin-table">
            <caption>Giao dịch thành công theo phương thức</caption>
            <thead><tr><th scope="col">Phương thức</th><th scope="col">Số giao dịch</th><th scope="col">Tỷ lệ</th><th scope="col">Số tiền</th></tr></thead>
            <tbody id="report-payment-body">
                <tr>
                    <td colspan="4">Đang tải...</td>
                </tr>
            </tbody>
        </table>
    </div>
    </section>

                </div>

                <!-- Thống kê món ăn -->

<section class="dish-report admin-panel" id="report-section-dishes">
    <h2 class="section-title">Món ăn bán chạy</h2>
    <p>Số lượng món trong các đơn hoàn thành được tạo trong kỳ.</p>
    <div class="dish-report-grid" id="report-dish-cards"></div>

    <div class="admin-table-scroll" tabindex="0"
         role="region" aria-label="Danh sách món ăn bán chạy">
        <table class="admin-table">
            <caption>Danh sách món ăn bán chạy</caption>
            <thead><tr><th scope="col">Thứ hạng</th><th scope="col">Tên món</th><th scope="col">Số lượng</th><th scope="col">Giá trị món</th></tr></thead>
            <tbody id="report-dish-body">
                <tr>
                    <td colspan="4">Đang tải...</td>
                </tr>
            </tbody>
        </table>
    </div>
    </section>


<section class="admin-panel" id="report-section-fulfillment">
    <h2 class="section-title">Hình thức nhận món</h2>
    <div id="report-fulfillment-chart"></div>

    <div class="admin-table-scroll" tabindex="0"
         role="region" aria-label="Đơn hàng theo hình thức nhận">
        <table class="admin-table">
            <caption>Đơn hàng theo hình thức nhận</caption>
            <thead><tr><th scope="col">Hình thức</th><th scope="col">Số đơn</th><th scope="col">Tỷ lệ</th></tr></thead>
            <tbody id="report-fulfillment-body">
                <tr>
                    <td colspan="3">Đang tải...</td>
                </tr>
            </tbody>
        </table>
    </div>
    </section><!-- Nguyên tắc tổng hợp báo cáo -->
                <section class="statistics-notes admin-notice">
        <h2>Nguyên tắc tổng hợp báo cáo</h2>
        <ul>
            <li>Doanh thu tính theo ngày thanh toán thành công.</li>
            <li>Đơn hàng tính theo ngày tạo và trạng thái hiện tại.</li>
            <li>Giá trị đơn trung bình tính theo đơn hoàn thành.</li>
            <li>Món bán chạy tính theo số lượng trong đơn hoàn thành.</li>
            <li>Báo cáo sử dụng múi giờ Việt Nam.</li>
            <li>Doanh thu theo khung giờ được tính từ các giao dịch thành công trong kỳ.</li>
            <li>Thời gian chờ được tính từ lúc đặt đến lúc món sẵn sàng lần đầu.</li>
            <li>Thời gian chờ được phân nhóm theo ngày tạo đơn.</li>
            <li>Không tính thời gian chờ của đơn đã hủy hoặc chưa sẵn sàng.</li>
            <li>Phiên bản hiện tại chỉ hỗ trợ tiền mặt khi nhận món.</li>
            <li>Chỉ quản trị viên được truy cập báo cáo.</li>
        </ul>
    </section>

            </div>
        </section>

@endsection


@push('scripts')
<script src="{{ asset('js/22-quan-tri-thong-ke.js') }}" defer></script>
@endpush
