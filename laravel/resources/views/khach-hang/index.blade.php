@extends('layouts.app')

@section('title', 'Trang chủ | CampusBite - Đặt món trực tuyến')

@section('description', 'CampusBite - Website đặt món trực tuyến dành cho sinh viên và nhân viên trong khuôn viên trường. Xem thực đơn, chọn món và nhận món đúng giờ.')

@section('body-class', 'home-page')

@section('preload')
    <link rel="preload"
          as="image"
          href="{{ asset('images/MonAn/mon-an-noi-bat.webp') }}"
          fetchpriority="high">
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/vendor/bootstrap-grid.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-trang-chu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.min.css') }}">
@endpush

@section('content')


        <!-- Banner trang chủ -->
        <section class="hero-section">
            <div class="container">

                <div class="hero-content">

                    <p class="section-label">
                        Ẩm thực trong khuôn viên trường
                    </p>

                    <h1>CampusBite - Bữa ngon trong tầm tay</h1>

                    <p>
                        Khám phá thực đơn phong phú, đặt món trực tuyến
                        và lựa chọn thời gian nhận món phù hợp với lịch học.
                        CampusBite giúp việc ăn uống tại trường trở nên thuận tiện hơn.
                    </p>

                    <a class="button button-primary"
                       href="{{ url('/danh-sach.html') }}">
                        Khám phá thực đơn
                    </a>

                </div>

                <figure class="hero-image">

                    <img
                        src="{{ asset('images/MonAn/mon-an-noi-bat.webp') }}"
                        alt="Phần cơm với thịt và rau ăn kèm"
                        width="600"
                        height="400"
                        loading="eager"
                        fetchpriority="high"
                    >

                    <figcaption>
                        Món ngon mỗi ngày tại CampusBite
                    </figcaption>

                </figure>

            </div>
        </section>

        <!-- Món ăn nổi bật -->
        <section class="featured-section">
            <div class="container">

                <h2 class="section-title">
                    Món ăn được yêu thích
                </h2>

                <p class="section-description">
                    Tham khảo một số món ăn nổi bật trong thực đơn CampusBite.
                </p>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">

                    <!-- Cơm gà -->
                    <div class="col d-flex">
                    <article class="food-card flex-fill">

                        <figure>
                            <img
                                src="{{ asset('images/MonAn/com-ga.webp') }}"
                                alt="Cơm gà với thịt gà và rau ăn kèm"
                                width="400"
                                height="300"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                            >

                            <figcaption>Món ăn no bụng</figcaption>
                        </figure>

                        <h3>Cơm gà</h3>

                        <p>
                            Cơm nóng dùng kèm thịt gà và rau ăn kèm.
                        </p>

                        <p class="food-price">
                            Giá tham khảo: 35.000 đồng
                        </p>

                        <a class="button button-primary"
                        href="{{ url('/chi-tiet.html?id=1') }}">
                            Xem chi tiết
                        </a>

                    </article>
                    </div>

                    <!-- Bún bò -->
                    <div class="col d-flex">
                    <article class="food-card flex-fill">

                        <figure>
                            <img
                                src="{{ asset('images/MonAn/bun-bo.webp') }}"
                                alt="Tô bún bò với thịt bò, rau và nước dùng"
                                width="400"
                                height="300"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                            >

                            <figcaption>Món nước</figcaption>
                        </figure>

                        <h3>Bún bò</h3>

                        <p>
                            Bún, thịt bò, rau ăn kèm và nước dùng đậm đà.
                        </p>

                        <p class="food-price">
                            Giá tham khảo: 30.000 đồng
                        </p>

                        <a class="button button-primary"
                        href="{{ url('/chi-tiet.html?id=6') }}">
                            Xem chi tiết
                        </a>

                    </article>
                    </div>

                    <!-- Bánh mì -->
                    <div class="col d-flex">
                    <article class="food-card flex-fill">

                        <figure>
                            <img
                                src="{{ asset('images/MonAn/banh-mi.webp') }}"
                                alt="Ổ bánh mì nhân thịt và rau tươi"
                                width="400"
                                height="300"
                                loading="lazy"
                                decoding="async"
                                fetchpriority="low"
                            >

                            <figcaption>Món ăn nhanh</figcaption>
                        </figure>

                        <h3>Bánh mì thịt</h3>

                        <p>
                            Bánh mì giòn với nhân thịt và rau tươi.
                        </p>

                        <p class="food-price">
                            Giá tham khảo: 20.000 đồng
                        </p>

                        <a class="button button-primary"
                        href="{{ url('/chi-tiet.html?id=11') }}">
                            Xem chi tiết
                        </a>

                    </article>
                    </div>

                </div>

                <p class="view-all">
                    <a class="button button-secondary"
                       href="{{ url('/danh-sach.html') }}">
                        Xem toàn bộ thực đơn
                    </a>
                </p>

            </div>
        </section>

        <!-- Dịch vụ CampusBite -->
        <section class="service-section">
            <div class="container">

                <h2 class="section-title">
                    Đặt món thuận tiện với CampusBite
                </h2>

                <div class="service-list">

                    <article class="service-card">

                        <h3>Chọn món trực tuyến</h3>

                        <p>
                            Xem danh mục, giá bán, thông tin món ăn
                            và lựa chọn các tùy chọn phù hợp.
                        </p>

                    </article>

                    <article class="service-card">

                        <h3>Chọn thời gian nhận món</h3>

                        <p>
                            Lựa chọn khung giờ nhận món theo từng khoảng
                            15 phút, tùy thuộc vào sức chứa còn lại.
                        </p>

                    </article>

                    <article class="service-card">

                        <h3>Linh hoạt hình thức nhận</h3>

                        <p>
                            Nhận món trực tiếp tại quầy hoặc đăng ký
                            giao hàng trong khuôn viên trường.
                        </p>

                    </article>

                    <article class="service-card">

                        <h3>Theo dõi đơn hàng</h3>

                        <p>
                            Theo dõi trạng thái đơn từ khi tiếp nhận,
                            chế biến đến khi món ăn sẵn sàng.
                        </p>

                    </article>

                </div>

            </div>
        </section>

        <!-- Quy trình đặt món -->
        <section class="ordering-section">
            <div class="container">

                <h2 class="section-title">
                    Quy trình đặt món
                </h2>

                <ol class="ordering-steps">

                    <li>
                        Truy cập thực đơn và chọn món yêu thích.
                    </li>

                    <li>
                        Điều chỉnh số lượng và lựa chọn tùy chọn món ăn.
                    </li>

                    <li>
                        Đăng nhập và xác nhận thông tin đặt hàng.
                    </li>

                    <li>
                        Chọn hình thức nhận món và khung giờ phù hợp.
                    </li>

                    <li>
                        Thanh toán và theo dõi tình trạng đơn hàng.
                    </li>

                    <li>
                        Nhận món tại quầy hoặc tại vị trí giao đã đăng ký.
                    </li>

                </ol>

            </div>
        </section>

        <!-- Hình thức thanh toán -->
        <section class="payment-section">
            <div class="container">

                <h2 class="section-title">
                    Hình thức thanh toán
                </h2>

                <ul class="payment-list">

                    <li>
                        Thanh toán bằng tiền mặt khi nhận món.
                    </li>


                </ul>

                <p class="payment-note">
                    Nhân viên xác nhận đã thu tiền mặt trước khi giao món.
                    Mã QR dùng để nhận món, không phải mã thanh toán.
                </p>

            </div>
        </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush