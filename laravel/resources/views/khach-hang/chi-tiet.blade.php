@extends('layouts.app')

@section('title', 'Chi tiết món ăn | CampusBite')

@section('description', 'Xem thông tin chi tiết món cơm gà tại CampusBite, thành phần, giá tham khảo và các tùy chọn khi đặt món.')

@section('body-class', 'detail-page')

@section('preload')
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.css') }}">
@endpush

@section('trang-hien-tai')
    @php($trangHienTai = 'chi-tiet')
@endsection

@section('content')
<!-- Điều hướng phân cấp -->
        <nav class="breadcrumb" aria-label="Điều hướng phân cấp">
            <div class="container">
                <ol>
                    <li><a href="{{ url('/index.html') }}">Trang chủ</a></li>
                    <li><a href="{{ url('/danh-sach.html') }}">Thực đơn</a></li>
                    <li aria-current="page">Chi tiết món ăn</li>
                </ol>
            </div>
        </nav>

        <!-- Thông tin chi tiết món ăn -->
        <section class="product-detail-section">
            <div class="container">
                <p class="section-label">Khám phá món ngon</p>

                <h1 class="section-title">Chi tiết món ăn</h1>

                <article class="product-detail">

                    <div class="product-gallery">
                        <figure>
                            <img
                                src="{{ asset('images/MonAn/com-ga.jpg') }}"
                                alt="Phần cơm gà gồm cơm trắng, thịt gà và rau ăn kèm"
                                width="600"
                                height="450"
                            >
                            <figcaption>
                                Cơm gà - Món ăn minh họa tại CampusBite
                            </figcaption>
                        </figure>
                    </div>

                    <div class="product-information">

                        <p class="product-category" id="chi-tiet-danh-muc">
                            Cơm và món chính
                        </p>

                        <h2>Cơm gà</h2>

                        <p class="product-code">
                            Mã món: MA001
                        </p>

                        <p class="product-price">
                            Giá tham khảo:
                            <strong>35.000 đồng</strong>
                        </p>

                        <p class="product-description" id="chi-tiet-mo-ta">
                            Cơm gà là món ăn gồm cơm trắng dùng kèm thịt gà
                            được chế biến vừa ăn và rau ăn kèm. Đây là lựa chọn
                            phù hợp cho bữa trưa hoặc bữa tối của sinh viên.
                        </p>

                        <h3>Thông tin món ăn</h3>

                        <table class="product-specifications">
                            <caption id="chi-tiet-tieu-de-bang">Thông tin món ăn</caption>

                            <thead>
                                <tr>
                                    <th scope="col">Thông tin</th>
                                    <th scope="col">Chi tiết</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr>
                                    <th scope="row">Mã món</th>
                                    <td id="chi-tiet-ma-mon">MA001</td>
                                </tr>

                                <tr>
                                    <th scope="row">Danh mục</th>
                                    <td id="chi-tiet-danh-muc-bang">Cơm và món chính</td>
                                </tr>

                                <tr>
                                    <th scope="row">Thành phần</th>
                                    <td id="chi-tiet-thanh-phan">Cơm, thịt gà, rau ăn kèm</td>
                                </tr>

                                <tr>
                                    <th scope="row">Giá tham khảo</th>
                                    <td id="chi-tiet-gia-bang">35.000 đồng</td>
                                </tr>

                                <tr>
                                    <th scope="row">Tình trạng</th>
                                    <td class="product-availability" id="chi-tiet-tinh-trang">
                                        Đang kinh doanh (dữ liệu minh họa)
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                    </div>

                </article>
            </div>
        </section>

        <!-- Tùy chọn món ăn -->
        <section class="product-options-section">
            <div class="container">

                <h2 class="section-title">Tùy chọn món ăn</h2>

                <p class="section-description">
                    Khi đặt món, khách hàng có thể lựa chọn kích cỡ,
                    đồ ăn kèm và số lượng phù hợp. Giá tạm tính sẽ
                    được tự động cập nhật theo các tùy chọn đã chọn.
                </p>

                <form action="#" method="get" class="product-options-form" data-mon-id="12">

                    <div id="vung-tuy-chon">
                       <p>Đang tải tùy chọn...</p>
                    </div>

                    <fieldset class="product-note">
                        <legend>Ghi chú cho nhà bếp</legend>

                        <label for="order-note">Yêu cầu thêm</label>

                        <textarea
                            id="order-note"
                            name="order-note"
                            rows="4"
                            maxlength="300"
                            placeholder="Ví dụ: Không lấy hành, ít cay..."
                        ></textarea>
                    </fieldset>


        <!-- Số lượng món ăn -->
        <fieldset>
            <legend>Số lượng</legend>

            <label for="so-luong">Số lượng món:</label>

            <input
              type="number"
              id="so-luong"
              name="so-luong"
              min="1"
              max="20"
              step="1"
              value="1"
              required
        >
         </fieldset>

         <!-- Giá tạm tính -->
         <p class="product-price">
             Tạm tính:
             <strong id="tam-tinh" aria-live="polite">
                 35.000 đồng
             </strong>
         </p>

         <!-- Thông báo lỗi -->
         <p id="loi-tuy-chon" role="alert" hidden></p>

         <!-- Thông báo thành công -->
         <p id="thong-bao-ok" role="status" hidden></p>

         <!-- Nút thêm vào giỏ hàng -->
         <div class="product-actions">
             <button
                 type="button"
                 id="nut-them-gio"
                 class="button button-primary">
                Thêm vào giỏ hàng
             </button>
         </div>

                </form>
            </div>
        </section>

        <!-- Video giới thiệu -->
        <section class="product-video-section">
            <div class="container">

                <h2 class="section-title">
                    Video giới thiệu món ăn
                </h2>

                <p class="section-description">
                    Video dưới đây là vị trí minh họa cho nội dung giới thiệu
                    món ăn. Nhóm sẽ bổ sung video phù hợp trong giai đoạn hoàn thiện.
                </p>
                <iframe
    class="product-video"
    src="https://www.youtube.com/embed/zDxW95100Hg"
    title="Video giới thiệu món cơm gà"
    width="560"
    height="315"
    loading="lazy"
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
    referrerpolicy="strict-origin-when-cross-origin"
    allowfullscreen
></iframe>

                <p class="product-actions">
                    <a href="{{ url('/dang-nhap.html') }}" class="button button-primary">
                        Đăng nhập để đặt món
                    </a>
                </p>

            </div>
        </section>

        <!-- Món ăn liên quan -->
        <section class="related-products-section">
            <div class="container">

                <h2 class="section-title">Có thể bạn cũng thích</h2>

                <article class="related-product food-card">

                    <h3>Cơm sườn</h3>

                    <figure>
                        <img
                            src="{{ asset('images/MonAn/com-suon.jpg') }}"
                            alt="Phần cơm sườn nướng ăn kèm rau"
                            width="300"
                            height="220"
                            loading="lazy"
                        >
                        <figcaption>Cơm sườn</figcaption>
                    </figure>

                    <p class="food-price">
                        Giá tham khảo: 35.000 đồng
                    </p>

                    <a class="button button-primary" href="{{ url('/danh-sach.html') }}">
                        Xem trong thực đơn
                    </a>

                </article>

                <article class="related-product food-card">

                    <h3>Bún bò</h3>

                    <figure>
                        <img
                            src="{{ asset('images/MonAn/bun-bo.jpg') }}"
                            alt="Tô bún bò với thịt bò và rau"
                            width="300"
                            height="220"
                            loading="lazy"
                        >
                        <figcaption>Bún bò</figcaption>
                    </figure>

                    <p class="food-price">
                        Giá tham khảo: 30.000 đồng
                    </p>

                    <a class="button button-primary" href="{{ url('/danh-sach.html') }}">
                        Xem trong thực đơn
                    </a>

                </article>

            </div>
        </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/03-chi-tiet.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush
