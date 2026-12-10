@extends('layouts.app')

@section('title', 'Liên hệ | CampusBite')

@section('description', 'Liên hệ với CampusBite để gửi câu hỏi, góp ý hoặc yêu cầu hỗ trợ về dịch vụ đặt món trực tuyến.')

@section('body-class', 'contact-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.min.css') }}">
@endpush

@section('content')
        <!-- Banner liên hệ -->
        <section class="contact-hero">
            <div class="container">

                <p class="section-label">Chúng tôi luôn lắng nghe</p>

                <h1>Liên hệ với CampusBite</h1>

                <p class="contact-description">
                    Nếu có câu hỏi, góp ý hoặc cần hỗ trợ trong quá trình
                    sử dụng website, hãy gửi thông tin qua biểu mẫu bên dưới.
                </p>

            </div>
        </section>

        <!-- Thông tin liên hệ -->
        <section class="contact-information-section">
            <div class="container">

                <h2 class="section-title">Thông tin liên hệ</h2>

                <div class="contact-information">

                    <article class="contact-item">
                        <h3>Đơn vị thực hiện</h3>

                        <p>
                            Nhóm sinh viên thực hiện đồ án LTW03.
                        </p>
                    </article>

                    <article class="contact-item">
                        <h3>Địa điểm phục vụ</h3>

                        <p>
                            Khuôn viên trường học
                            (phạm vi minh họa của đồ án).
                        </p>
                    </article>

                    <article class="contact-item">
                        <h3>Hỗ trợ trực tuyến</h3>

                        <p>
                            Gửi câu hỏi và góp ý thông qua biểu mẫu liên hệ.
                        </p>
                    </article>

                </div>
            </div>
        </section>

        <!-- Biểu mẫu liên hệ -->
        <section class="contact-form-section">
            <div class="container">

                <h2 class="section-title">
                    Gửi thông tin cho chúng tôi
                </h2>

                <p class="section-description">
                    Các trường có dấu * là thông tin bắt buộc.
                    Vui lòng cung cấp thông tin chính xác
                    để thuận tiện hỗ trợ.
                </p>

                <form action="lien-he.html" method="post" class="contact-form">

                    <!-- Thông tin cá nhân -->
                    <fieldset>
                        <legend>Thông tin người liên hệ</legend>

                        <div class="form-group">
                            <label for="full-name">Họ và tên *</label>

                            <input
                                type="text"
                                id="full-name"
                                name="full_name"
                                placeholder="Nhập họ và tên"
                                minlength="2"
                                maxlength="100"
                                pattern=".*\S.*"
                                title="Họ và tên không được để trống hoặc chỉ chứa khoảng trắng."
                                autocomplete="name"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="email">Địa chỉ email *</label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="example@email.com"
                                maxlength="150"
                                autocomplete="email"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="phone">Số điện thoại *</label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                placeholder="Nhập số điện thoại"
                                pattern="0[0-9]{9}"
                                title="Số điện thoại gồm 10 chữ số và bắt đầu bằng số 0."
                                minlength="10"
                                maxlength="10"
                                autocomplete="tel"
                                required
                            >
                        </div>

                    </fieldset>

                    <!-- Nội dung liên hệ -->
                    <fieldset>
                        <legend>Nội dung liên hệ</legend>

                        <div class="form-group">
                            <label for="subject">Chủ đề liên hệ *</label>

                            <select id="subject" name="subject" required>
                                <option value="">-- Chọn chủ đề --</option>
                                <option value="gop-y">Góp ý về website</option>
                                <option value="mon-an">Thông tin món ăn</option>
                                <option value="don-hang">Hỗ trợ đơn hàng</option>
                                <option value="thanh-toan">Vấn đề thanh toán</option>
                                <option value="khac">Nội dung khác</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="contact-content">
                                Nội dung chi tiết *
                            </label>

                            <textarea
                                id="contact-content"
                                name="content"
                                rows="6"
                                minlength="10"
                                maxlength="1000"
                                placeholder="Nhập nội dung cần liên hệ..."
                                required
                            ></textarea>
                        </div>

                        <div class="form-group">
                            <label for="attachment">
                                Tệp đính kèm (nếu có)
                            </label>

                            <input
                                type="file"
                                id="attachment"
                                name="attachment"
                                accept=".jpg,.jpeg,.png,.pdf"
                            >
                        </div>

                        <div class="form-group privacy-group">

                            <input
                                type="checkbox"
                                id="privacy-agreement"
                                name="privacy_agreement"
                                value="agree"
                                required
                            >

                            <label for="privacy-agreement">
                                Tôi đồng ý cung cấp thông tin để nhóm tiếp nhận
                                và xử lý yêu cầu liên hệ. *
                            </label>

                        </div>

                    </fieldset>

                    <!-- Nút thao tác -->
                    <div class="form-actions">

                        <button type="submit" class="button button-primary">
                            Gửi liên hệ
                        </button>

                        <button type="reset" class="button button-secondary">
                            Nhập lại
                        </button>

                    </div>

                </form><noscript><p id="c4-noscript-lien-he">Vui lòng bật JavaScript để sử dụng chức năng gửi liên hệ thử nghiệm. Chức năng tiếp nhận thực tế chưa được triển khai.</p></noscript>
            </div>
        </section>

        <!-- Lưu ý -->
        <section class="contact-note-section">
            <div class="container">

                <h2 class="section-title">Lưu ý</h2>

                <p class="contact-note">Biểu mẫu phục vụ kiểm thử JavaScript và Fetch API. Hệ thống gửi dữ liệu minh họa đến API giả lập, không chuyển thông tin cá nhân hoặc tệp đính kèm ra bên ngoài.</p>

            </div>
        </section>

@endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush