@extends('layouts.app')

@section('title', 'Thực đơn | CampusBite - Đặt món trực tuyến')

@section('description', 'Tìm kiếm và khám phá thực đơn CampusBite.')

@section('body-class', 'menu-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.css') }}">
@endpush

@section('content')
<!-- Banner -->
        <section class="menu-introduction">
            <div class="container">
                <p class="section-label">
                    Khám phá món ngon mỗi ngày
                </p>

                <h1>Thực đơn CampusBite</h1>

                <p>
                    Lựa chọn món ăn phù hợp với khẩu vị,
                    ngân sách và lịch học của bạn.
                </p>
            </div>
        </section>

        <!-- Danh mục -->
        <section class="menu-categories">
            <div class="container">
                <h2 class="section-title">
                    Danh mục món ăn
                </h2>

                <ul class="category-list"
                    id="c6-danh-muc-nhanh">
                </ul>
            </div>
        </section>

        <!-- C6: Tìm kiếm và lọc -->
        <section class="c6-menu-filter">
            <div class="container">

                <h2 class="section-title">
                    Tìm kiếm món ăn
                </h2>

                <form id="c6-form-tim-kiem"
                      class="c6-filter-form"
                      method="get">

                    <div class="c6-filter-field c6-filter-keyword">
                        <label for="c6-tu-khoa">
                            Từ khóa
                        </label>

                        <input type="search"
                               id="c6-tu-khoa"
                               name="tu_khoa"
                               maxlength="150"
                               placeholder="Nhập tên món, mã món...">
                    </div>

                    <div class="c6-filter-field">
                        <label for="c6-danh-muc">
                            Danh mục
                        </label>

                        <select id="c6-danh-muc"
                                name="danh_muc_id">
                            <option value="">
                                Tất cả danh mục
                            </option>
                        </select>
                    </div>

                    <div class="c6-filter-field">
                        <label for="c6-sap-xep">
                            Sắp xếp
                        </label>

                        <select id="c6-sap-xep"
                                name="sap_xep">
                            <option value="mac_dinh">
                                Mặc định
                            </option>
                            <option value="gia_tang">
                                Giá tăng dần
                            </option>
                            <option value="gia_giam">
                                Giá giảm dần
                            </option>
                            <option value="ten_az">
                                Tên A - Z
                            </option>
                            <option value="moi_nhat">
                                Mới nhất
                            </option>
                        </select>
                    </div>

                    <div class="c6-filter-field">
                        <label for="c6-gia-min">
                            Giá tối thiểu (đồng)
                        </label>

                        <input type="number"
                               id="c6-gia-min"
                               name="gia_min"
                               min="0"
                               step="1"
                               placeholder="Không giới hạn">
                    </div>

                    <div class="c6-filter-field">
                        <label for="c6-gia-max">
                            Giá tối đa (đồng)
                        </label>

                        <input type="number"
                               id="c6-gia-max"
                               name="gia_max"
                               min="0"
                               step="1"
                               placeholder="Không giới hạn">
                    </div>

                    <div class="c6-filter-field">
                        <label for="c6-so-dong">
                            Số món mỗi trang
                        </label>

                        <select id="c6-so-dong"
                                name="so_dong">
                            <option value="5">5 món</option>
                            <option value="10" selected>
                                10 món
                            </option>
                            <option value="20">20 món</option>
                            <option value="30">30 món</option>
                        </select>
                    </div>

                    <div class="c6-filter-actions">
                        <button type="submit"
                                class="button button-primary">
                            Tìm kiếm
                        </button>

                        <button type="reset"
                                class="c6-reset-button">
                            Đặt lại
                        </button>
                    </div>

                </form>

                <p id="c6-loi-tim-kiem"
                   class="c6-filter-error"
                   role="alert"
                   hidden>
                </p>

            </div>
        </section>

        <!-- Bảng thực đơn -->
        <section class="menu-table-section">
            <div class="container">

                <h2 class="section-title">
                    Thực đơn và giá hiện tại
                </h2>

                <p id="c6-thong-ke"
                   class="c6-result-summary"
                   aria-live="polite">
                    Đang tải thực đơn...
                </p>

                <noscript>
                    <p>
                        Vui lòng bật JavaScript để tải dữ liệu
                        thực đơn từ hệ thống.
                    </p>
                </noscript>

                <div class="menu-table-scroll"
                     tabindex="0"
                     role="region"
                     aria-label="Bảng danh sách món ăn">

                    <table>
                        <caption>
                            Danh sách món đang kinh doanh
                        </caption>

                        <thead>
                            <tr>
                                <th scope="col">Mã món</th>
                                <th scope="col">Tên món</th>
                                <th scope="col">Danh mục</th>
                                <th scope="col">Giá bán</th>
                                <th scope="col">Tình trạng</th>
                                <th scope="col">Chi tiết</th>
                            </tr>
                        </thead>

                        <tbody id="c6-bang-mon-an">
                        </tbody>
                    </table>

                </div>

                <!-- C6: Phân trang -->
                <nav id="c6-phan-trang"
                     class="c6-pagination"
                     aria-label="Phân trang thực đơn">
                </nav>

            </div>
        </section>

        <!-- Lưu ý đặt món -->
        <section class="ordering-note">
            <div class="container">

                <h2 class="section-title">
                    Lưu ý khi đặt món
                </h2>

                <ul>
                    <li>
                        Khách chưa đăng nhập vẫn có thể xem
                        thực đơn và chi tiết món ăn.
                    </li>

                    <li>
                        Khách cần đăng nhập để thực hiện
                        đặt hàng.
                    </li>

                    <li>
                        Một số món có nhóm tùy chọn bắt buộc.
                    </li>

                    <li>
                        Món hết hàng không được phép đặt.
                    </li>

                    <li>
                        Khung giờ nhận món được chia thành
                        từng khoảng 15 phút.
                    </li>
                </ul>

            </div>
        </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/10-thuc-don-c5.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush
