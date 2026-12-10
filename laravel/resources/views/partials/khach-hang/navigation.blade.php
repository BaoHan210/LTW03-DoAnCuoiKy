<nav class="main-navigation" aria-label="Điều hướng chính">
    <div class="container">
        <ul>
            <li>
                <a href="{{ url('/index.html') }}"
                   @if(($trangHienTai ?? '') === 'index') aria-current="page" @endif>
                    Trang chủ
                </a>
            </li>

            <li>
                <a href="{{ url('/danh-sach.html') }}"
                   @if(($trangHienTai ?? '') === 'danh-sach') aria-current="page" @endif>
                    Thực đơn
                </a>
            </li>

            <li>
                <a href="{{ url('/chi-tiet.html') }}"
                   @if(($trangHienTai ?? '') === 'chi-tiet') aria-current="page" @endif>
                    Chi tiết món ăn
                </a>
            </li>

            <li>
                <a href="{{ url('/gioi-thieu.html') }}"
                   @if(($trangHienTai ?? '') === 'gioi-thieu') aria-current="page" @endif>
                    Giới thiệu
                </a>
            </li>

            <li>
                <a href="{{ url('/lien-he.html') }}"
                   @if(($trangHienTai ?? '') === 'lien-he') aria-current="page" @endif>
                    Liên hệ
                </a>
            </li>

            <li>
                @auth
                    <form method="post" action="{{ route('ht04.auth.dang-xuat') }}">
                        @include('partials.csrf-field')
                        <button type="submit" class="button button-secondary">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ url('/dang-nhap.html') }}">Đăng nhập</a>
                @endauth
            </li>
        <li><a href="{{ url('/gio-hang.html') }}">Giỏ hàng</a></li>
            <li><a href="{{ url('/theo-doi-don.html') }}">Đơn của tôi</a></li>
        </ul>
    </div>
</nav>
