@extends('layouts.quan-tri')

@section('title', 'Quản lý món ăn | CampusBite')
@section('description', 'Quản lý thông tin, giá bán, hình ảnh và trạng thái món ăn trong hệ thống CampusBite.')
@section('body-class', 'admin-page admin-food-page')

@section('content')
        <section class="food-management">
            <div class="container">

                <!-- Tiêu đề trang -->
                <div class="page-heading">
                    <p class="section-label">Quản lý thực đơn</p>

                    <h1>Quản lý món ăn</h1>

                    <p class="section-description">
                        Quản lý thông tin món ăn, giá bán, hình ảnh,
                        danh mục và trạng thái kinh doanh.
                    </p>
                </div>

                <!-- Biểu mẫu thêm món ăn -->
                <section class="food-form-section admin-panel"
                         id="food-form">

                    <h2 class="section-title">Thêm món ăn mới</h2>

                    <form action="#"
                          method="post"
                          enctype="multipart/form-data"
                          class="admin-form">

                        <!-- Thông tin cơ bản -->
                        <fieldset>
                            <legend>Thông tin cơ bản</legend>

                            <div class="form-group">
                                <label for="food-name">
                                    Tên món ăn *
                                </label>

                                <input
                                    type="text"
                                    id="food-name"
                                    name="food_name"
                                    placeholder="Nhập tên món ăn"
                                    maxlength="150"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="food-category">
                                    Danh mục *
                                </label>

                                <select id="food-category"
                                        name="category_id"
                                        required>

                                    <option value="">-- Chọn danh mục --</option>
                                    <option value="1">Cơm</option>
                                    <option value="2">Bún</option>
                                    <option value="3">Mì</option>
                                    <option value="4">Đồ uống</option>
                                    <option value="5">Bánh mì</option>

                                </select>
                            </div>

                            <div class="form-group">
                                <label for="food-price">
                                    Giá bán (đồng) *
                                </label>

                                <input
                                    type="number"
                                    id="food-price"
                                    name="price"
                                    min="1000"
                                    step="1000"
                                    placeholder="Ví dụ: 35000"
                                    required
                                >
                            </div>

                            <div class="form-group">
                                <label for="food-description">
                                    Mô tả món ăn
                                </label>

                                <textarea
                                    id="food-description"
                                    name="description"
                                    rows="4"
                                    maxlength="1000"
                                    placeholder="Mô tả thành phần và đặc điểm món ăn"
                                ></textarea>
                            </div>

                            <div class="form-group">
                                <label for="food-image">
                                    Hình ảnh món ăn
                                </label>

                                <input
                                    type="file"
                                    id="food-image"
                                    name="food_image"
                                    accept="image/png, image/jpeg, image/webp"
                                >
                            </div>
                        </fieldset>

                        <!-- Thiết lập kinh doanh -->
                        <fieldset>
                            <legend>Thiết lập kinh doanh</legend>

                            <div class="form-group">
                                <label for="food-status">
                                    Trạng thái món ăn
                                </label>

                                <select id="food-status" name="status">
                                    <option value="available">
                                        Đang kinh doanh
                                    </option>

                                    <option value="unavailable">
                                        Tạm hết món
                                    </option>

                                    <option value="inactive">
                                        Ngừng kinh doanh
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="food-featured">
                                    Món nổi bật
                                </label>

                                <select id="food-featured"
                                        name="is_featured">

                                    <option value="0">Không</option>
                                    <option value="1">Có</option>

                                </select>
                            </div>

                            <div class="form-group">
                                <label for="food-options">
                                    Nhóm tùy chọn áp dụng
                                </label>

                                <select id="food-options"
                                        name="option_groups"
                                        multiple>

                                    <option value="portion">
                                        Chọn khẩu phần
                                    </option>

                                    <option value="spicy">
                                        Mức độ cay
                                    </option>

                                    <option value="topping">
                                        Topping
                                    </option>

                                    <option value="sugar">
                                        Mức đường
                                    </option>

                                    <option value="ice">
                                        Mức đá
                                    </option>
                                </select>

                                <p class="form-note">
                                    Có thể chọn nhiều nhóm tùy chọn.
                                    Cấu hình chi tiết được quản lý tại trang
                                    Quản lý tùy chọn món.
                                </p>
                            </div>
                        </fieldset>

                        <!-- Nút thao tác -->
                        <div class="form-actions">
                            <button type="submit"
                                    class="button button-primary">

                                Lưu món ăn

                            </button>

                            <button type="reset"
                                    class="button button-secondary">

                                Nhập lại

                            </button>
                        </div>

                    </form>
                </section>

                <!-- Danh sách món ăn -->
                <section class="food-list-section admin-panel"
                         id="food-list">

                    <h2 class="section-title">Danh sách món ăn</h2>

                    <!-- Bộ lọc và tìm kiếm -->
                    <form action="#"
                          method="get"
                          class="search-form admin-filter-form">

                        <div class="form-group">
                            <label for="food-search">
                                Tìm kiếm món ăn
                            </label>

                            <input
                                type="search"
                                id="food-search"
                                name="keyword"
                                placeholder="Nhập tên món ăn"
                            >
                        </div>

                        <div class="form-group">
                            <label for="filter-category">
                                Lọc theo danh mục
                            </label>

                            <select id="filter-category"
                                    name="category">

                                <option value="">Tất cả danh mục</option>
                                <option value="rice">Cơm</option>
                                <option value="noodle">Bún</option>
                                <option value="noodle-dish">Mì</option>
                                <option value="drink">Đồ uống</option>
                                <option value="bread">Bánh mì</option>

                            </select>
                        </div>

                        <button type="submit"
                                class="button button-secondary">

                            Tìm kiếm

                        </button>

                    </form>

                    <!-- Bảng món ăn -->
                    <div class="admin-table-scroll"
                         role="region"
                         aria-label="Bảng danh sách món ăn"
                         tabindex="0">

                        <table class="admin-table">

                            <caption>
                                Danh sách món ăn minh họa
                            </caption>

                            <thead>
                                <tr>
                                    <th scope="col">Mã món</th>
                                    <th scope="col">Tên món</th>
                                    <th scope="col">Danh mục</th>
                                    <th scope="col">Giá bán</th>
                                    <th scope="col">Trạng thái</th>
                                    <th scope="col">Thao tác</th>
                                </tr>
                            </thead>

                            <tbody>

                                <!-- Món 01 -->
                                <tr>
                                    <td>MA001</td>
                                    <td class="admin-food-name">Cơm gà</td>
                                    <td>Cơm</td>
                                    <td class="admin-price">35.000 đồng</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang kinh doanh
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">
                                            <a href="#food-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#food-list"
                                               class="button button-secondary admin-small-button">
                                                Xem
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Món 02 -->
                                <tr>
                                    <td>MA002</td>
                                    <td class="admin-food-name">Cơm sườn</td>
                                    <td>Cơm</td>
                                    <td class="admin-price">40.000 đồng</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang kinh doanh
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">
                                            <a href="#food-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#food-list"
                                               class="button button-secondary admin-small-button">
                                                Xem
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Món 03 -->
                                <tr>
                                    <td>MA003</td>
                                    <td class="admin-food-name">Bún bò</td>
                                    <td>Bún</td>
                                    <td class="admin-price">38.000 đồng</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang kinh doanh
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">
                                            <a href="#food-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#food-list"
                                               class="button button-secondary admin-small-button">
                                                Xem
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Món 04 -->
                                <tr>
                                    <td>MA004</td>
                                    <td class="admin-food-name">Mì xào</td>
                                    <td>Mì</td>
                                    <td class="admin-price">32.000 đồng</td>

                                    <td>
                                        <span class="status status-preparing">
                                            Tạm hết món
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">
                                            <a href="#food-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#food-list"
                                               class="button button-secondary admin-small-button">
                                                Xem
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Món 05 -->
                                <tr>
                                    <td>MA005</td>
                                    <td class="admin-food-name">Trà đào</td>
                                    <td>Đồ uống</td>
                                    <td class="admin-price">18.000 đồng</td>

                                    <td>
                                        <span class="status status-ready">
                                            Đang kinh doanh
                                        </span>
                                    </td>

                                    <td>
                                        <div class="admin-actions">
                                            <a href="#food-form"
                                               class="button button-primary admin-small-button">
                                                Chỉnh sửa
                                            </a>

                                            <a href="#food-list"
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
                <section class="food-management-rules admin-notice">

                    <h2>Nguyên tắc quản lý món ăn</h2>

                    <ul>
                        <li>
                            Tên món ăn, danh mục và giá bán là thông tin bắt buộc.
                        </li>

                        <li>
                            Giá bán phải là số dương và được kiểm tra lại
                            ở phía máy chủ.
                        </li>

                        <li>
                            Món tạm hết không được tiếp tục đặt hàng.
                        </li>

                        <li>
                            Món ăn có thể liên kết với nhiều nhóm tùy chọn.
                        </li>

                        <li>
                            Không xóa dữ liệu món ăn đang được tham chiếu
                            trong đơn hàng cũ.
                        </li>

                        <li>
                            Hình ảnh tải lên cần được kiểm tra định dạng,
                            dung lượng và nội dung tệp.
                        </li>
                    </ul>

                </section>

            </div>
        </section>

@endsection

@push('scripts')
<script src="{{ asset('js/13-quan-tri-mon-an-c6.js') }}" defer></script>
@endpush
