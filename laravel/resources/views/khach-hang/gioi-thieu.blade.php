@extends('layouts.app')

@section('title', 'Giới thiệu | CampusBite')

@section('description', 'Tìm hiểu về CampusBite, hệ thống đặt món trực tuyến dành cho sinh viên, cùng mục tiêu và đội ngũ thực hiện đồ án.')

@section('body-class', 'about-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-gioi-thieu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.min.css') }}">
@endpush

    @section('content')

        <!-- Banner giới thiệu -->
        <section class="about-hero">
            <div class="container">

                <p class="section-label">Về chúng tôi</p>

                <h1>Giới thiệu CampusBite</h1>

                <p class="about-description">
                    CampusBite là ý tưởng hệ thống đặt món trực tuyến hướng đến
                    cộng đồng sinh viên, giúp việc lựa chọn món ăn và nhận món
                    tại khuôn viên trường trở nên thuận tiện hơn.
                </p>

            </div>
        </section>

        <!-- Bố cục tổng quan và mục tiêu -->
        <div class="about-overview-grid">

            <!-- Tổng quan đề tài -->
            <section class="about-project-section">
                <div class="container">

                    <h2 class="section-title">
                        Tổng quan đề tài
                    </h2>

                    <p>
                        Đề tài xây dựng website đặt món ăn trực tuyến dành cho
                        sinh viên. Hệ thống cho phép người dùng xem thực đơn,
                        tìm hiểu thông tin món ăn, lựa chọn tùy chọn và đặt món
                        theo khung giờ nhận phù hợp.
                    </p>

                    <p>
                        Bên cạnh giao diện dành cho khách hàng, hệ thống còn có
                        khu vực dành cho nhân viên nhà bếp để theo dõi đơn hàng,
                        cập nhật trạng thái chế biến và chuẩn bị món. Khu vực
                        quản trị hỗ trợ quản lý thực đơn, tài khoản, đơn hàng
                        và các hoạt động liên quan.
                    </p>

                </div>
            </section>

            <!-- Mục tiêu xây dựng -->
            <section class="about-purpose-section">
                <div class="container">

                    <h2 class="section-title">
                        Mục tiêu xây dựng
                    </h2>

                    <ul class="purpose-list">

                        <li>
                            Đơn giản hóa quá trình xem thực đơn và đặt món.
                        </li>

                        <li>
                            Hỗ trợ khách hàng lựa chọn khung giờ nhận món phù hợp.
                        </li>

                        <li>
                            Giúp nhân viên nhà bếp theo dõi và xử lý đơn hàng thuận tiện.
                        </li>

                        <li>
                            Hỗ trợ quản trị viên quản lý món ăn, tài khoản và đơn hàng.
                        </li>

                        <li>
                            Vận dụng kiến thức HTML5, CSS3, JavaScript, PHP,
                            MySQL và Laravel vào xây dựng website.
                        </li>

                    </ul>

                </div>
            </section>

        </div>

        <!-- Các chức năng chính -->
        <section class="about-features-section">
            <div class="container">

                <h2 class="section-title">
                    Các chức năng chính
                </h2>

                <article class="feature-item">

                    <h3>Dành cho khách hàng</h3>

                    <p>
                        Xem thực đơn, tìm kiếm món ăn, xem chi tiết món,
                        lựa chọn tùy chọn, đặt hàng, thanh toán và theo dõi
                        trạng thái đơn hàng.
                    </p>

                </article>

                <article class="feature-item">

                    <h3>Dành cho nhân viên nhà bếp</h3>

                    <p>
                        Theo dõi các đơn hàng mới, xem thông tin món ăn,
                        cập nhật trạng thái đang chế biến và sẵn sàng nhận.
                    </p>

                </article>

                <article class="feature-item">

                    <h3>Dành cho quản trị viên</h3>

                    <p>
                        Quản lý tài khoản, danh mục, món ăn, nhóm tùy chọn,
                        khung giờ nhận món, đơn hàng, thanh toán và thống kê.
                    </p>

                </article>

            </div>
        </section>

        <!-- Đội ngũ thực hiện -->
        <section class="about-team-section">
            <div class="container">

                <h2 class="section-title">
                    Đội ngũ thực hiện
                </h2>

                <p class="section-description">
                    Đề tài được thực hiện bởi nhóm sinh viên gồm bốn thành viên.
                    Mỗi thành viên phụ trách những nội dung được phân công
                    trong quá trình xây dựng và hoàn thiện hệ thống.
                </p>

                <div class="team-list">

                    <!-- Thành viên 1 -->
                    <article class="team-member">

                        <h3>Phan Thị Bảo Hân</h3>

                        <figure>

                            <img
                                src="{{ asset('images/ThanhVien/thanh-vien-han.jpg') }}"
                                alt="Ảnh đại diện thành viên Phan Thị Bảo Hân"
                                width="250"
                                height="250"
                                loading="lazy"
                                decoding="async"
                            >

                            <figcaption>
                                Phan Thị Bảo Hân
                            </figcaption>

                        </figure>

                        <p class="team-role team-leader">
                            Vai trò: Trưởng nhóm
                        </p>

                        <a class="button button-primary"
                           href="thanhvien/han/gioithieu.html">
                            Xem trang cá nhân
                        </a>

                    </article>

                    <!-- Thành viên 2 -->
                    <article class="team-member">

                        <h3>Nguyễn Thị Ngọc Bình</h3>

                        <figure>

                            <img
                                src="{{ asset('images/ThanhVien/thanh-vien-binh.jpg') }}"
                                alt="Ảnh đại diện thành viên Nguyễn Thị Ngọc Bình"
                                width="250"
                                height="250"
                                loading="lazy"
                                decoding="async"
                            >

                            <figcaption>
                                Nguyễn Thị Ngọc Bình
                            </figcaption>

                        </figure>

                        <p class="team-role">
                            Thành viên
                        </p>

                        <a class="button button-primary"
                           href="thanhvien/binh/gioithieu.html">
                            Xem trang cá nhân
                        </a>

                    </article>

                    <!-- Thành viên 3 -->
                    <article class="team-member">

                        <h3>Lê Thị A Na</h3>

                        <figure>

                            <img
                                src="{{ asset('images/ThanhVien/thanh-vien-ana.jpg') }}"
                                alt="Ảnh đại diện thành viên Lê Thị A Na"
                                width="250"
                                height="250"
                                loading="lazy"
                                decoding="async"
                            >

                            <figcaption>
                                Lê Thị A Na
                            </figcaption>

                        </figure>

                        <p class="team-role">
                            Thành viên
                        </p>

                        <a class="button button-primary"
                           href="thanhvien/ana/gioithieu.html">
                            Xem trang cá nhân
                        </a>

                    </article>

                    <!-- Thành viên 4 -->
                    <article class="team-member">

                        <h3>Nguyễn Thị Trinh</h3>

                        <figure>

                            <img
                                src="{{ asset('images/ThanhVien/thanh-vien-trinh.jpg') }}"
                                alt="Ảnh đại diện thành viên Nguyễn Thị Trinh"
                                width="250"
                                height="250"
                                loading="lazy"
                                decoding="async"
                            >

                            <figcaption>
                                Nguyễn Thị Trinh
                            </figcaption>

                        </figure>

                        <p class="team-role">
                            Thành viên
                        </p>

                        <a class="button button-primary"
                           href="thanhvien/trinh/gioithieu.html">
                            Xem trang cá nhân
                        </a>

                    </article>

                </div>
            </div>
        </section>

        <!-- Công nghệ sử dụng -->
        <section class="about-technology-section">
            <div class="container">

                <h2 class="section-title">
                    Công nghệ dự kiến sử dụng
                </h2>

                <ul class="technology-list">

                    <li>
                        HTML5: Xây dựng cấu trúc và nội dung trang web.
                    </li>

                    <li>
                        CSS3: Thiết kế giao diện và bố cục website.
                    </li>

                    <li>
                        JavaScript: Xử lý tương tác và cập nhật dữ liệu giao diện.
                    </li>

                    <li>
                        PHP 8: Xây dựng chức năng xử lý phía máy chủ.
                    </li>

                    <li>
                        MySQL: Lưu trữ và quản lý dữ liệu hệ thống.
                    </li>

                    <li>
                        Laravel: Tích hợp và hoàn thiện ứng dụng ở giai đoạn cuối.
                    </li>

                </ul>

            </div>
        </section>

    @endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush