@auth

    @if(
        auth()->user()->trang_thai === 'hoat_dong'
        && !request()->routeIs('doi-mat-khau')
    )

        <div class="container">

            <p class="password-change-shortcut">

                <a
                    href="{{ route('doi-mat-khau') }}"
                    class="button button-secondary">

                    Đổi mật khẩu

                </a>

            </p>

        </div>

    @endif

@endauth