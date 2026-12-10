@extends('layouts.quan-tri')

@section('title', 'Quản lý khung giờ | CampusBite')
@section('description', 'Quản lý khung giờ nhận món và sức chứa đơn hàng của hệ thống CampusBite.')
@section('body-class', 'admin-page admin-slot-page')

@section('content')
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

                            <p class="statistic-number" id="slot-stat-total">—</p>

                        </article>

                        <article class="statistic-card statistic-products">

                            <h3>Khung giờ đang mở</h3>

                            <p class="statistic-number" id="slot-stat-open">—</p>

                        </article>

                        <article class="statistic-card statistic-processing">

                            <h3>Khung giờ đã đầy</h3>

                            <p class="statistic-number" id="slot-stat-full">—</p>

                        </article>

                        <article class="statistic-card statistic-closed">

                            <h3>Khung giờ tạm đóng</h3>

                            <p class="statistic-number" id="slot-stat-closed">—</p>

                        </article>

    <article class="statistic-card statistic-closed">
        <h3>Khung giờ đã qua</h3>
        <p class="statistic-number" id="slot-stat-past">—</p>
    </article>

                    </div>

                </section>

                <!-- Biểu mẫu tạo khung giờ -->
                <section class="slot-form-section admin-panel">

                    <h2 class="section-title" id="slot-form-title">Tạo khung giờ mới</h2>

                    <form action="#" method="post" class="admin-form" id="slot-create-form">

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



                            </div>

                            <p class="form-note">
                                Mỗi khung giờ nhận món có thời lượng 15 phút.
                                Nhận tại quầy và giao trong khuôn viên sử dụng
                                chung một sức chứa.
                            </p>

                            <div id="slot-message" role="status"></div>
    <div class="form-actions">

                                <button type="submit" id="slot-submit" class="button button-primary">

                                    Tạo khung giờ

                                </button>

                            </div>

                        <button type="button"
        id="slot-cancel"
        class="button button-secondary"
        hidden>Hủy chỉnh sửa</button>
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

                                <option value="past">Đã qua</option>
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
                                Danh sách khung giờ nhận món
                            </caption>

                            <thead>
                                <tr>
                                    <th scope="col">Mã khung giờ</th>
                                    <th scope="col">Thời gian</th>
                                    <th scope="col">Sức chứa</th>
                                    <th scope="col">Đã đặt</th>
                                    <th scope="col">Còn lại</th>
                                    <th scope="col">Trạng thái</th>
    <th scope="col">Thao tác</th>
                                </tr>
                            </thead>

                            <tbody id="slot-table-body">
        <tr>
            <td colspan="7">Đang tải dữ liệu...</td>
        </tr>
    </tbody>

                        </table>
    <div id="slot-pagination" class="form-actions"></div>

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

@endsection


@push('scripts')
<script src="{{ asset('js/18-quan-tri-khung-gio.js') }}" defer></script>
@endpush
