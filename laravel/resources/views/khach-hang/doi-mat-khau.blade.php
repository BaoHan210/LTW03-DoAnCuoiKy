@extends(
    $vaiTro === 'admin'
        ? 'layouts.quan-tri'
        : ($vaiTro === 'kitchen'
            ? 'layouts.nha-bep'
            : 'layouts.app')
)

@section('title', 'Đổi mật khẩu | CampusBite')
@section('description', 'Thay đổi mật khẩu tài khoản CampusBite.')

@section('body-class',
    $vaiTro === 'admin'
        ? 'admin-page'
        : ($vaiTro === 'kitchen'
            ? 'kitchen-page'
            : 'authentication-page')
)

@if($vaiTro === 'customer')
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
    @endpush
@endif

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/08-doi-mat-khau.min.css') }}">
@endpush

@section('content')

<div class="password-change-section">

    <div class="container">

        <div class="password-change-panel">

            <p class="section-label">
                Bảo mật tài khoản
            </p>

            <h1>Đổi mật khẩu</h1>

            <p>
                Cập nhật mật khẩu để bảo vệ
                tài khoản CampusBite của bạn.
            </p>

            <form
                id="change-password-form"
                action="{{ route('ht04.auth.doi-mat-khau') }}"
                method="post"
                class="password-change-form">

                @include('partials.csrf-field')

                <div class="form-group">

                    <label for="current-password">
                        Mật khẩu hiện tại *
                    </label>

                    <input
                        type="password"
                        id="current-password"
                        name="current_password"
                        autocomplete="current-password"
                        minlength="8"
                        maxlength="72"
                        required>

                </div>

                <div class="form-group">

                    <label for="new-password">
                        Mật khẩu mới *
                    </label>

                    <input
                        type="password"
                        id="new-password"
                        name="password"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        aria-describedby="password-note"
                        required>

                    <small id="password-note">
                        Tối thiểu 8 ký tự, tối đa 72 byte.
                        Không trùng mật khẩu hiện tại.
                    </small>

                </div>

                <div class="form-group">

                    <label for="confirm-new-password">
                        Xác nhận mật khẩu mới *
                    </label>

                    <input
                        type="password"
                        id="confirm-new-password"
                        name="password_confirmation"
                        autocomplete="new-password"
                        minlength="8"
                        maxlength="72"
                        required>

                </div>

                <label class="password-toggle">

                    <input
                        type="checkbox"
                        id="show-passwords">

                    Hiển thị mật khẩu

                </label>

                <p id="change-password-message"
                   role="status"
                   aria-live="polite"></p>

                <p class="form-note">
                    Sau khi đổi mật khẩu thành công,
                    bạn cần đăng nhập lại.
                </p>

                <div class="form-actions">

                    <button
                        id="change-password-submit"
                        type="submit"
                        class="button button-primary">

                        Đổi mật khẩu

                    </button>

                    <a
                        class="button button-secondary"
                        href="{{ $vaiTro === 'admin'
                            ? url('/quan-tri/index.html')
                            : ($vaiTro === 'kitchen'
                                ? url('/bep.html')
                                : url('/danh-sach.html')) }}">

                        Quay lại

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection

@push('scripts')

    @if($vaiTro === 'customer')
        <script src="{{ asset('js/01-tien-ich.js') }}"></script>
        <script src="{{ asset('js/02-api.js') }}"></script>
        <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    @endif

    <script src="{{ asset('js/23-doi-mat-khau.js') }}" defer></script>

@endpush
