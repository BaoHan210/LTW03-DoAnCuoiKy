<!DOCTYPE html>
<html lang="vi">
<head>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Thông tin thành viên Phan Thị Bảo Hân trong dự án CampusBite.">
    <title>Thành viên Phan Thị Bảo Hân | CampusBite</title>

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

                    <h1>Phan Thị Bảo Hân</h1>

                    <p class="member-subtitle">
                        Trưởng nhóm dự án CampusBite
                    </p>

                </header>

                <!-- Thông tin thành viên -->
                <section class="member-introduction">

                    <h2 class="section-title">
                        Thông tin cá nhân
                    </h2>

                    <figure class="member-portrait">

                        <img
                            src="{{ asset('images/ThanhVien/thanh-vien-han.jpg') }}"
                            alt="Ảnh đại diện thành viên Phan Thị Bảo Hân"
                            width="300"
                            height="300"
                        >

                        <figcaption>
                            Thành viên Phan Thị Bảo Hân
                        </figcaption>

                    </figure>

                    <dl class="member-information">

                        <div>
                            <dt>Họ và tên</dt>
                            <dd>Phan Thị Bảo Hân</dd>
                        </div>

                        <div>
                            <dt>Vai trò trong nhóm</dt>

                            <dd>
                                <span class="member-role member-role-leader">
                                    Trưởng nhóm
                                </span>
                            </dd>
                        </div>

                        <div>
                            <dt>Trách nhiệm chính</dt>

                            <dd>
                                Phụ trách chương HTML5 và tích hợp,
                                kiểm thử, triển khai ở giai đoạn cuối.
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
                                Điều phối công việc và theo dõi
                                tiến độ chung của nhóm.
                            </li>

                            <li>
                                Xây dựng cấu trúc giao diện HTML5
                                cho hệ thống.
                            </li>

                            <li>
                                Phụ trách tích hợp các thành phần
                                và kiểm thử hệ thống ở giai đoạn cuối.
                            </li>

                            <li>
                                Hỗ trợ tổng hợp tài liệu và chuẩn bị
                                sản phẩm báo cáo.
                            </li>

                        </ul>

                    </section>

                    <!-- Đóng góp -->
                    <section class="member-contribution">

                        <h2 class="section-title">
                            Đóng góp cho CampusBite
                        </h2>

                        <p>
                            Tham gia xây dựng nền tảng giao diện
                            và phối hợp các thành viên để hoàn thiện
                            hệ thống đặt món trực tuyến phục vụ
                            môi trường học đường.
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