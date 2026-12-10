@extends('layouts.quan-tri')

@section('title', 'Quản lý tùy chọn món | CampusBite')
@section('description', 'Quản lý nhóm tùy chọn, lựa chọn và quy tắc chọn món trong hệ thống CampusBite.')
@section('body-class', 'admin-page admin-option-page')

@section('content')
        <section class="option-management">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">

                    <p class="section-label">Quản lý thực đơn</p>

                    <h1>Quản lý nhóm tùy chọn món ăn</h1>

                    <p class="section-description">
                        Thiết lập các nhóm tùy chọn và quy định cách khách hàng
                        lựa chọn khi đặt món.
                    </p>

                </div>

                <!-- Khu vực biểu mẫu -->
                <div class="option-forms-grid">

                    <!-- Tạo nhóm tùy chọn -->
                    <section class="option-group-form admin-panel">

                        <h2 class="section-title">
                            Tạo nhóm tùy chọn mới
                        </h2>

                        <form action="#" method="post" class="admin-form">

                            <fieldset>
                                <legend>Thông tin nhóm tùy chọn</legend>

                                <div class="form-group">

                                    <label for="group-name">
                                        Tên nhóm tùy chọn *
                                    </label>

                                    <input
                                        type="text"
                                        id="group-name"
                                        name="group_name"
                                        placeholder="Ví dụ: Mức độ cay"
                                        maxlength="100"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label for="group-description">
                                        Mô tả
                                    </label>

                                    <textarea
                                        id="group-description"
                                        name="description"
                                        rows="3"
                                        maxlength="500"
                                        placeholder="Mô tả mục đích của nhóm tùy chọn"
                                    ></textarea>

                                </div>

                                <div class="form-group">

                                    <label for="selection-type">
                                        Kiểu lựa chọn *
                                    </label>

                                    <select id="selection-type"
                                            name="selection_type"
                                            required>

                                        <option value="">
                                            -- Chọn kiểu lựa chọn --
                                        </option>

                                        <option value="single">
                                            Chọn một
                                        </option>

                                        <option value="multiple">
                                            Chọn nhiều
                                        </option>

                                    </select>

                                </div>

                                <!-- Số lượng lựa chọn -->
                                <div class="selection-limit-grid">

                                    <div class="form-group">

                                        <label for="minimum-selection">
                                            Số lựa chọn tối thiểu *
                                        </label>

                                        <input
                                            type="number"
                                            id="minimum-selection"
                                            name="min_selection"
                                            min="0"
                                            value="0"
                                            required
                                        >

                                    </div>

                                    <div class="form-group">

                                        <label for="maximum-selection">
                                            Số lựa chọn tối đa *
                                        </label>

                                        <input
                                            type="number"
                                            id="maximum-selection"
                                            name="max_selection"
                                            min="1"
                                            value="1"
                                            required
                                        >

                                    </div>

                                </div>

                                <div class="form-group">

                                    <label for="group-required">
                                        Bắt buộc lựa chọn
                                    </label>

                                    <select id="group-required"
                                            name="is_required">

                                        <option value="1">
                                            Bắt buộc
                                        </option>

                                        <option value="0">
                                            Không bắt buộc
                                        </option>

                                    </select>

                                </div>

                                <div class="form-group">

                                    <label for="group-status">
                                        Trạng thái
                                    </label>

                                    <select id="group-status" name="status">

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

                                        Tạo nhóm tùy chọn

                                    </button>

                                </div>

                            </fieldset>

                        </form>

                    </section>

                    <!-- Thêm lựa chọn vào nhóm -->
                    <section class="option-list-form admin-panel">

                        <h2 class="section-title">
                            Thêm lựa chọn vào nhóm
                        </h2>

                        <form action="#" method="post" class="admin-form">

                            <fieldset>

                                <legend>Thông tin lựa chọn</legend>

                                <div class="form-group">

                                    <label for="option-group">
                                        Nhóm tùy chọn *
                                    </label>

                                    <select id="option-group"
                                            name="group_id"
                                            required>

                                        <option value="">-- Chọn nhóm --</option>
                                        <option value="1">Mức độ cay</option>
                                        <option value="2">Khẩu phần</option>
                                        <option value="3">Mức đường</option>
                                        <option value="4">Mức đá</option>
                                        <option value="5">Topping</option>

                                    </select>

                                </div>

                                <div class="form-group">

                                    <label for="option-name">
                                        Tên lựa chọn *
                                    </label>

                                    <input
                                        type="text"
                                        id="option-name"
                                        name="option_name"
                                        placeholder="Ví dụ: Ít cay"
                                        maxlength="100"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label for="option-price">
                                        Giá cộng thêm (đồng)
                                    </label>

                                    <input
                                        type="number"
                                        id="option-price"
                                        name="additional_price"
                                        min="0"
                                        step="1000"
                                        value="0"
                                        required
                                    >

                                </div>

                                <div class="form-group">

                                    <label for="option-status">
                                        Trạng thái lựa chọn
                                    </label>

                                    <select id="option-status" name="status">

                                        <option value="active">
                                            Đang sử dụng
                                        </option>

                                        <option value="inactive">
                                            Ngừng sử dụng
                                        </option>

                                    </select>

                                </div>

                                <div class="form-actions">

                                    <button type="submit"
                                            class="button button-primary">

                                        Thêm lựa chọn

                                    </button>

                                </div>

                            </fieldset>

                        </form>

                    </section>

                </div>

                <!-- Danh sách nhóm tùy chọn -->
                <section class="option-group-list admin-panel">

                    <h2 class="section-title">
                        Danh sách nhóm tùy chọn
                    </h2>

                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng danh sách nhóm tùy chọn"
                         tabindex="0">

                        <table class="admin-table">

                            <caption>Nhóm tùy chọn minh họa</caption>

                            <thead>
                                <tr>
                                    <th scope="col">Mã nhóm</th>
                                    <th scope="col">Tên nhóm</th>
                                    <th scope="col">Kiểu chọn</th>
                                    <th scope="col">Tối thiểu</th>
                                    <th scope="col">Tối đa</th>
                                    <th scope="col">Bắt buộc</th>
                                    <th scope="col">Trạng thái</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td>NT01</td>
                                    <td class="option-group-name">Mức độ cay</td>

                                    <td>
                                        <span class="option-type option-single">
                                            Chọn một
                                        </span>
                                    </td>

                                    <td class="option-count">1</td>
                                    <td class="option-count">1</td>

                                    <td>
                                        <span class="option-required">
                                            Có
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>NT02</td>
                                    <td class="option-group-name">Khẩu phần</td>

                                    <td>
                                        <span class="option-type option-single">
                                            Chọn một
                                        </span>
                                    </td>

                                    <td class="option-count">1</td>
                                    <td class="option-count">1</td>

                                    <td>
                                        <span class="option-required">
                                            Có
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>NT03</td>
                                    <td class="option-group-name">Topping</td>

                                    <td>
                                        <span class="option-type option-multiple">
                                            Chọn nhiều
                                        </span>
                                    </td>

                                    <td class="option-count">0</td>
                                    <td class="option-count">3</td>

                                    <td>
                                        <span class="option-not-required">
                                            Không
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>NT04</td>
                                    <td class="option-group-name">Mức đường</td>

                                    <td>
                                        <span class="option-type option-single">
                                            Chọn một
                                        </span>
                                    </td>

                                    <td class="option-count">1</td>
                                    <td class="option-count">1</td>

                                    <td>
                                        <span class="option-required">
                                            Có
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>NT05</td>
                                    <td class="option-group-name">Mức đá</td>

                                    <td>
                                        <span class="option-type option-single">
                                            Chọn một
                                        </span>
                                    </td>

                                    <td class="option-count">1</td>
                                    <td class="option-count">1</td>

                                    <td>
                                        <span class="option-required">
                                            Có
                                        </span>
                                    </td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang hoạt động
                                        </span>
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                    </div>

                </section>

                <!-- Các lựa chọn thuộc nhóm -->
                <section class="option-detail-list">

                    <h2 class="section-title">
                        Các lựa chọn thuộc nhóm
                    </h2>

                    <div class="option-detail-grid">

                        <!-- Mức độ cay -->
                        <article class="option-detail-card">

                            <h3>Nhóm: Mức độ cay</h3>

                            <ul>
                                <li>
                                    <span>Không cay</span>
                                    <span class="option-free">
                                        Không cộng thêm tiền
                                    </span>
                                </li>

                                <li>
                                    <span>Ít cay</span>
                                    <span class="option-free">
                                        Không cộng thêm tiền
                                    </span>
                                </li>

                                <li>
                                    <span>Cay vừa</span>
                                    <span class="option-free">
                                        Không cộng thêm tiền
                                    </span>
                                </li>

                                <li>
                                    <span>Cay nhiều</span>
                                    <span class="option-free">
                                        Không cộng thêm tiền
                                    </span>
                                </li>
                            </ul>

                        </article>

                        <!-- Khẩu phần -->
                        <article class="option-detail-card">

                            <h3>Nhóm: Khẩu phần</h3>

                            <ul>
                                <li>
                                    <span>Phần thường</span>
                                    <span class="option-free">
                                        Không cộng thêm tiền
                                    </span>
                                </li>

                                <li>
                                    <span>Phần lớn</span>
                                    <strong class="option-extra-price">
                                        +10.000 đồng
                                    </strong>
                                </li>
                            </ul>

                        </article>

                        <!-- Mức đường -->
                        <article class="option-detail-card">

                            <h3>Nhóm: Mức đường</h3>

                            <ul>
                                <li>Không đường</li>
                                <li>30% đường</li>
                                <li>50% đường</li>
                                <li>70% đường</li>
                                <li>100% đường</li>
                            </ul>

                        </article>

                        <!-- Mức đá -->
                        <article class="option-detail-card">

                            <h3>Nhóm: Mức đá</h3>

                            <ul>
                                <li>Không đá</li>
                                <li>Ít đá</li>
                                <li>Bình thường</li>
                                <li>Nhiều đá</li>
                            </ul>

                        </article>

                        <!-- Topping -->
                        <article class="option-detail-card">

                            <h3>Nhóm: Topping</h3>

                            <ul>
                                <li>
                                    <span>Trân châu</span>
                                    <strong class="option-extra-price">
                                        +5.000 đồng
                                    </strong>
                                </li>

                                <li>
                                    <span>Thạch</span>
                                    <strong class="option-extra-price">
                                        +5.000 đồng
                                    </strong>
                                </li>

                                <li>
                                    <span>Đào thêm</span>
                                    <strong class="option-extra-price">
                                        +8.000 đồng
                                    </strong>
                                </li>
                            </ul>

                        </article>

                    </div>

                </section>

                <!-- Quy tắc nghiệp vụ -->
                <section class="option-management-rules admin-notice">

                    <h2>Quy tắc nghiệp vụ</h2>

                    <ul>
                        <li>
                            Mỗi nhóm tùy chọn phải xác định số lượng
                            lựa chọn tối thiểu và tối đa.
                        </li>

                        <li>
                            Nhóm bắt buộc phải có số lựa chọn tối thiểu
                            lớn hơn hoặc bằng 1.
                        </li>

                        <li>
                            Số lựa chọn tối đa không được nhỏ hơn
                            số lựa chọn tối thiểu.
                        </li>

                        <li>
                            Nhóm chọn một chỉ cho phép khách hàng
                            chọn tối đa một lựa chọn.
                        </li>

                        <li>
                            Giá cộng thêm của từng lựa chọn phải được
                            tính vào giá món ăn.
                        </li>

                        <li>
                            Một món ăn có thể liên kết với nhiều nhóm tùy chọn.
                        </li>

                        <li>
                            Không áp dụng nhóm tùy chọn đã ngừng hoạt động
                            cho đơn hàng mới.
                        </li>
                    </ul>

                </section>

            </div>
        </section>

@endsection

@push('scripts')
<script src="{{ asset('js/14-quan-tri-tuy-chon-c6.js') }}" defer></script>
@endpush
