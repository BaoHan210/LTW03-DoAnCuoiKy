<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Thông tin thành viên Nguyễn Thị Trinh trong dự án CampusBite.">
    <title>Thành viên Nguyễn Thị Trinh | CampusBite</title>

    <!-- CSS dùng chung -->
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
</head>

<body class="member-page">

    <!-- Header -->
    <header class="site-header">
        <div class="container">

            <a class="logo"
               href="{{ url('/index.html') }}"
               aria-label="CampusBite - Trang chủ">

                <span class="logo-text">Campus<span class="logo-accent">Bite</span></span>

            </a>

            <p class="site-slogan">
                Đặt món dễ dàng - Nhận món đúng giờ
            </p>

        </div>
    </header>

    <!-- Thanh điều hướng -->
    <nav class="main-navigation" aria-label="Điều hướng chính">
        <div class="container">
            <ul>
                <li>
                    <a href="{{ url('/index.html') }}">Trang chủ</a>
                </li>

                <li>
                    <a href="{{ url('/danh-sach.html') }}">Thực đơn</a>
                </li>

                <li>
                    <a href="{{ url('/chi-tiet.html') }}">Chi tiết món ăn</a>
                </li>

                <li>
                    <a href="{{ url('/gioi-thieu.html') }}">Giới thiệu</a>
                </li>

                <li>
                    <a href="{{ url('/lien-he.html') }}">Liên hệ</a>
                </li>
            </ul>
        </div>
    </nav>

    <main>

        <article class="member-profile">
            <div class="container">

                <!-- Tiêu đề trang cá nhân -->
                <header class="member-profile-header">

                    <p class="section-label">
                        Đội ngũ phát triển
                    </p>

                    <h1>Nguyễn Thị Trinh</h1>

                    <p class="member-subtitle">
                        Thành viên dự án CampusBite
                    </p>

                </header>

                <!-- Thông tin thành viên -->
                <section class="member-introduction">

                    <h2 class="section-title">
                        Thông tin thành viên
                    </h2>

                    <figure class="member-portrait">

                        <img
                            src="{{ asset('images/ThanhVien/thanh-vien-trinh.jpg') }}"
                            alt="Ảnh đại diện thành viên Nguyễn Thị Trinh"
                            width="300"
                            height="300"
                        >

                        <figcaption>
                            Thành viên Nguyễn Thị Trinh
                        </figcaption>

                    </figure>

                    <dl class="member-information">

                        <div>
                            <dt>Họ và tên</dt>
                            <dd>Nguyễn Thị Trinh</dd>
                        </div>

                        <div>
                            <dt>Vai trò trong nhóm</dt>

                            <dd>
                                <span class="member-role">
                                    Thành viên
                                </span>
                            </dd>
                        </div>

                        <div>
                            <dt>Trách nhiệm chính</dt>

                            <dd>
                                Phụ trách xây dựng các chức năng
                                xử lý phía máy chủ bằng PHP 8.
                            </dd>
                        </div>

                        <div>
                            <dt>Dự án</dt>

                            <dd>
                                Ứng dụng đặt món trực tuyến CampusBite
                            </dd>
                        </div>

                    </dl>

                </section>

                <!-- Nhiệm vụ và đóng góp -->
                <div class="member-details-grid">

                    <!-- Nhiệm vụ trong dự án -->
                    <section class="member-responsibilities">

                        <h2 class="section-title">
                            Nhiệm vụ trong dự án
                        </h2>

                        <ul class="member-task-list">

                            <li>
                                Xây dựng cấu trúc xử lý phía
                                máy chủ bằng PHP 8.
                            </li>

                            <li>
                                Phát triển các chức năng xử lý
                                yêu cầu từ giao diện người dùng.
                            </li>

                            <li>
                                Thực hiện kiểm tra dữ liệu đầu vào
                                và xử lý kết quả trả về.
                            </li>

                            <li>
                                Phối hợp kết nối chức năng PHP
                                với cơ sở dữ liệu ở giai đoạn
                                tiếp theo.
                            </li>

                        </ul>

                    </section>

                    <!-- Đóng góp -->
                    <section class="member-contribution">

                        <h2 class="section-title">
                            Đóng góp cho CampusBite
                        </h2>

                        <p>
                            Tham gia xây dựng nền tảng xử lý
                            phía máy chủ, góp phần kết nối
                            giao diện người dùng với các chức năng
                            nghiệp vụ của hệ thống đặt món.
                        </p>

                    </section>

                </div>

                <!-- Điều hướng trang thành viên -->
                <nav class="member-navigation"
                     aria-label="Điều hướng trang thành viên">

                    <a href="{{ url('/gioi-thieu.html') }}"
                       class="button button-secondary">

                        Quay lại trang giới thiệu nhóm

                    </a>

                    <a href="https://github.com/BaoHan210/LTW03-DoAnCuoiKy"
                       class="button button-primary"
                       target="_blank"
                       rel="noopener noreferrer">

                        Repository dự án trên GitHub

                    </a>

                </nav>

            </div>
        </article>

    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">

            <p>
                <strong>CampusBite</strong> -
                Đặt món dễ dàng, nhận món đúng giờ.
            </p>

            <p>
                &copy; 2026 CampusBite.
                Sản phẩm phục vụ mục đích học tập.
            </p>

        </div>
    </footer>

</body>
</html>