@extends('layouts.app')

@section('title', ($mon['ten'] ?? 'Không tìm thấy món ăn').' | CampusBite')

@section('description', 'Xem thông tin và tùy chọn món ăn tại CampusBite.')

@section('body-class', 'detail-page')

@section('preload')
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.min.css') }}">
@endpush

@section('trang-hien-tai')
    @php($trangHienTai = 'chi-tiet')
@endsection

@section('content')
@if(!$mon)
    <section class="container"><h1>Không tìm thấy món ăn</h1><p>Món ăn không tồn tại hoặc không còn khả dụng.</p><a href="{{ route('ht04.thuc-don') }}">Quay lại thực đơn</a></section>
@else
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
                                @if($anhMon) src="{{ $anhMon }}" @endif
                                alt="{{ $mon['ten'] }}"
                                width="600"
                                height="450"
                            >
                            <figcaption>
                                {{ $mon['ten'] }}
                            </figcaption>
                        </figure>
                    </div>

                    <div class="product-information">

                        <p class="product-category" id="chi-tiet-danh-muc">
                            {{ $mon['danh_muc'] }}
                        </p>

                        <h2>{{ $mon['ten'] }}</h2>

                        <p class="product-code">
                            Mã món: {{ $mon['ma_mon'] }}
                        </p>

                        <p class="product-price">
                            Giá tham khảo:
                            <strong>{{ number_format($mon['gia'], 0, ',', '.') }} đồng</strong>
                        </p>

                        <p class="product-description" id="chi-tiet-mo-ta">
                            {{ $mon['mo_ta'] ?? 'Chưa có mô tả.' }}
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
                                    <td id="chi-tiet-ma-mon">{{ $mon['ma_mon'] }}</td>
                                </tr>

                                <tr>
                                    <th scope="row">Danh mục</th>
                                    <td id="chi-tiet-danh-muc-bang">{{ $mon['danh_muc'] }}</td>
                                </tr>

                                <tr>
                                    <th scope="row">Thành phần</th>
                                    <td id="chi-tiet-thanh-phan">{{ $mon['mo_ta'] ?? 'Chưa có thông tin.' }}</td>
                                </tr>

                                <tr>
                                    <th scope="row">Giá tham khảo</th>
                                    <td id="chi-tiet-gia-bang">{{ number_format($mon['gia'], 0, ',', '.') }} đồng</td>
                                </tr>

                                <tr>
                                    <th scope="row">Tình trạng</th>
                                    <td class="product-availability" id="chi-tiet-tinh-trang">
                                        Đang kinh doanh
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

                @if(session('ht04_thanh_cong'))
                    <p role="status">{{ session('ht04_thanh_cong') }} <a href="{{ url('/gio-hang.html') }}">Xem giỏ hàng</a></p>
                @endif
                @if($errors->any())
                    <ul role="alert">@foreach($errors->all() as $loi)<li>{{ $loi }}</li>@endforeach</ul>
                @endif
                <form action="{{ route('ht04.gio.them') }}" method="post" class="product-options-form" data-mon-id="{{ $mon['id'] }}">
                    @include('partials.csrf-field')
                    <input type="hidden" name="mon_id" value="{{ $mon['id'] }}">

                    <div id="vung-tuy-chon">
                       @forelse($mon['nhom_tuy_chon'] as $nhom)
                            <fieldset data-nhom-id="{{ $nhom['id'] }}">
                                <legend>{{ $nhom['ten'] }} (chọn từ {{ max((int)$nhom['so_luong_toi_thieu'], $nhom['bat_buoc'] ? 1 : 0) }} đến {{ $nhom['so_luong_toi_da'] }})</legend>
                                @foreach($nhom['lua_chon'] as $lc)
                                    <p><label><input type="checkbox" name="tuy_chon[]" value="{{ $lc['id'] }}" data-gia="{{ $lc['gia_cong_them'] }}" @checked(in_array((string)$lc['id'], array_map('strval', (array) old('tuy_chon', []))))> {{ $lc['ten'] }} (+{{ number_format($lc['gia_cong_them'], 0, ',', '.') }} đồng)</label></p>
                                @endforeach
                            </fieldset>
                        @empty
                            <p>Món ăn không có tùy chọn bổ sung.</p>
                        @endforelse
                    </div>

                    <fieldset class="product-note">
                        <legend>Ghi chú cho nhà bếp</legend>

                        <label for="order-note">Yêu cầu thêm</label>

                        <textarea
                            id="order-note"
                            name="ghi_chu"
                            rows="4"
                            maxlength="300"
                            placeholder="Ví dụ: Không lấy hành, ít cay..."
                        >{{ old('ghi_chu') }}</textarea>
                    </fieldset>


        <!-- Số lượng món ăn -->
        <fieldset>
            <legend>Số lượng</legend>

            <label for="so-luong">Số lượng món:</label>

            <input
              type="number"
              id="so-luong"
              name="so_luong"
              min="1"
              max="20"
              step="1"
              value="{{ old('so_luong', 1) }}"
              required
        >
         </fieldset>

         <!-- Giá tạm tính -->
         <p class="product-price">
             Tạm tính (giá cơ bản khi tắt JavaScript):
             <strong id="tam-tinh" aria-live="polite">
                 {{ number_format($mon['gia'], 0, ',', '.') }} đồng
             </strong>
         </p>

         <!-- Thông báo lỗi -->
         <p id="loi-tuy-chon" role="alert" hidden></p>

         <!-- Thông báo thành công -->
         <p id="thong-bao-ok" role="status" hidden></p>

         <!-- Nút thêm vào giỏ hàng -->
         <div class="product-actions">
             <button
                 type="submit"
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

<div id="campusbite-video-player"
     class="campusbite-video-player">

    <button type="button"
            id="campusbite-video-play"
            class="campusbite-video-play">

        <span class="campusbite-play-icon"
              aria-hidden="true">▶</span>

        <strong>Xem video giới thiệu</strong>

        <span>Video chỉ tải khi bạn nhấn xem</span>
    </button>

</div>

<p>
    <a href="https://www.youtube.com/watch?v=zDxW95100Hg"
       target="_blank"
       rel="noopener noreferrer">
        Mở video trên YouTube
    </a>
</p>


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
                            src="{{ asset('images/MonAn/com-suon.webp') }}"
                            alt="Phần cơm sườn nướng ăn kèm rau"
                            width="300"
                            height="220"
                            loading="lazy"
                        >
                        <figcaption>Cơm sườn</figcaption>
                    </figure>

                    <p class="food-price">
                        Xem giá hiện tại trong thực đơn.
                    </p>

                    <a class="button button-primary" href="{{ url('/danh-sach.html') }}">
                        Xem trong thực đơn
                    </a>

                </article>

                <article class="related-product food-card">

                    <h3>Bún bò</h3>

                    <figure>
                        <img
                            src="{{ asset('images/MonAn/bun-bo.webp') }}"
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
@endif
@endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/03-chi-tiet.js') }}"></script>
    <script src="{{ asset('js/25-video-lazy.js') }}" defer></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush
