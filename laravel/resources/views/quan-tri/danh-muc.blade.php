@extends('layouts.quan-tri')

@section('title', 'Quản lý danh mục | CampusBite')

@section('description', 'Quản lý danh mục và phân loại món ăn trong hệ thống CampusBite.')

@section('body-class', 'admin-page admin-category-page')

@section('content')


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

@endsection

@push('scripts')
    <script src="{{ asset('js/12-quan-tri-danh-muc-c6.js') }}" defer></script>
@endpush