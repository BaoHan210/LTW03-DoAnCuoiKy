@extends('layouts.app')

@section('title', 'Đăng nhập | CampusBite')

@section('description', 'Đăng nhập tài khoản CampusBite để đặt món, thanh toán và theo dõi đơn hàng trực tuyến.')

@section('body-class', 'auth-page login-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.min.css') }}">
@endpush

    @section('content')

        <!-- Khu vực đăng nhập -->
        <section class="authentication-section">
            <div class="container">

                <div class="authentication-content">

                    <p class="section-label">
                        Chào mừng trở lại
                    </p>

                    <h1>Đăng nhập CampusBite</h1>

                    <p class="authentication-description">
                        Đăng nhập để tiếp tục đặt món và quản lý đơn hàng
                        của bạn.
                    </p>

                    <!-- Biểu mẫu đăng nhập -->
                    <form action="{{ route('ht04.auth.dang-nhap') }}"
                          method="post"
                          class="authentication-form">
                        @include('partials.csrf-field')

                        <fieldset>

                            <legend>Thông tin tài khoản</legend>

                            <!-- Email -->
                            <div class="form-group">

                                <label for="login-email">
                                    Địa chỉ email *
                                </label>

                                <input
                                    type="email"
                                    id="login-email"
                                    name="email"
                                    value="{{ is_string(old('email')) ? old('email') : '' }}"
                                    placeholder="Nhập email của bạn"
                                    autocomplete="email"
                                    required
                                >

                            </div>

                            <!-- Mật khẩu -->
                            <div class="form-group">

                                <label for="login-password">
                                    Mật khẩu *
                                </label>

                                <input
                                    type="password"
                                    id="login-password"
                                    name="password"
                                    placeholder="Nhập mật khẩu"
                                    minlength="8"
                                    maxlength="72"
                                    autocomplete="current-password"
                                    required
                                >

                            </div>


                        </fieldset>

                        <!-- Nút đăng nhập -->
                        <div class="form-actions">

                            <button
                                type="submit"
                                class="button button-primary"
                            >
                                Đăng nhập
                            </button>

                        </div>

                    </form>

                    <!-- Liên kết đăng ký -->
                    <div class="authentication-links">

                        <p>
                            Chưa có tài khoản?
                            <a href="dang-ky.html">
                                Đăng ký ngay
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
