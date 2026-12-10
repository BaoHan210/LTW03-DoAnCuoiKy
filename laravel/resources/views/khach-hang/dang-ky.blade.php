@extends('layouts.app')

@section('title', 'Đăng ký tài khoản | CampusBite')

@section('description', 'Tạo tài khoản CampusBite để trải nghiệm dịch vụ đặt món trực tuyến và theo dõi đơn hàng dành cho sinh viên.')

@section('body-class', 'auth-page register-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.min.css') }}">
@endpush

    @section('content')

        <!-- Khu vực đăng ký -->
        <section class="authentication-section registration-section">
            <div class="container">

                <div class="authentication-content">

                    <p class="section-label">
                        Tham gia cùng CampusBite
                    </p>

                    <h1>Tạo tài khoản mới</h1>

                    <p class="authentication-description">
                        Đăng ký tài khoản để đặt món, lựa chọn thời gian nhận
                        và theo dõi đơn hàng thuận tiện hơn.
                    </p>

                    <!-- Biểu mẫu đăng ký -->
                    <form action="{{ route('ht04.auth.dang-ky') }}"
                          method="post"
                          class="authentication-form">
                        @include('partials.csrf-field')

                        <!-- Thông tin cá nhân -->
                        <fieldset class="register-personal">

                            <legend>Thông tin cá nhân</legend>

                            <div class="form-group">

                                <label for="full-name">
                                    Họ và tên *
                                </label>

                                <input
                                    type="text"
                                    id="full-name"
                                    name="full_name"
                                    value="{{ is_string(old('full_name')) ? old('full_name') : '' }}"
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

                                <label for="email">
                                    Địa chỉ email *
                                </label>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ is_string(old('email')) ? old('email') : '' }}"
                                    placeholder="example@email.com"
                                    maxlength="150"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                            <div class="form-group">

                                <label for="phone">
                                    Số điện thoại *
                                </label>

                                <input
                                    type="tel"
                                    id="phone"
                                    name="phone"
                                    value="{{ is_string(old('phone')) ? old('phone') : '' }}"
                                    placeholder="Nhập số điện thoại"
                                    pattern="0[0-9]{9}"
                                    title="Số điện thoại gồm 10 chữ số và bắt đầu bằng số 0."
                                    maxlength="10"
                                    autocomplete="tel"
                                    required
                                >

                            </div>

                        </fieldset>

                        <!-- Thông tin bảo mật -->
                        <fieldset class="register-security">

                            <legend>Thông tin bảo mật</legend>

                            <div class="form-group">

                                <label for="password">
                                    Mật khẩu *
                                </label>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    placeholder="Tối thiểu 8 ký tự"
                                    minlength="8"
                                    maxlength="72"
                                    autocomplete="new-password"
                                    required
                                >

                            </div>

                            <div class="form-group">

                                <label for="confirm-password">
                                    Xác nhận mật khẩu *
                                </label>

                                <input
                                    type="password"
                                    id="confirm-password"
                                    name="confirm_password"
                                    placeholder="Nhập lại mật khẩu"
                                    minlength="8"
                                    maxlength="72"
                                    autocomplete="new-password"
                                    required
                                >

                            </div>

                        </fieldset>

                        <!-- Điều khoản sử dụng -->
                        <fieldset class="register-terms">

                            <legend>Điều khoản sử dụng</legend>

                            <div class="form-group auth-checkbox">

                                <input
                                    type="checkbox"
                                    id="terms"
                                    name="terms"
                                    value="agree"
                                    @checked(in_array(old('terms'), [true, 1, '1', 'agree', 'on'], true))
                                    required
                                >

                                <label for="terms">
                                    Tôi đã đọc và đồng ý với các điều khoản
                                    sử dụng của CampusBite. *
                                </label>

                            </div>

                        </fieldset>

                        <!-- Nút thao tác -->
                        <div class="form-actions">

                            <button
                                type="submit"
                                class="button button-primary"
                            >
                                Đăng ký
                            </button>

                            <button
                                type="reset"
                                class="button button-secondary"
                            >
                                Nhập lại
                            </button>

                        </div>

                    </form>

                    <!-- Liên kết đăng nhập -->
                    <div class="authentication-links">

                        <p>
                            Đã có tài khoản?
                            <a href="dang-nhap.html">
                                Đăng nhập
                            </a>
                        </p>

                        <p>
                            <a class="back-home" href="index.html">
                                Quay lại trang chủ
                            </a>
                        </p>

                    </div>

                </div>
            </div>
        </section>

    @endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/09-tai-khoan-c5.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush
