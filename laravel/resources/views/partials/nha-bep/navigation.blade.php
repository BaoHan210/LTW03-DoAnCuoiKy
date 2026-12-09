<nav class="main-navigation kitchen-navigation"
     aria-label="Điều hướng nhà bếp">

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

            <li>
                <a href="{{ url('/bep.html') }}"
                   @if(request()->is('bep.html'))
                       aria-current="page"
                   @endif>
                    Màn hình nhà bếp
                </a>
            </li>

            <li>
                <a href="{{ url('/theo-doi-don.html') }}">
                    Theo dõi đơn hàng
                </a>
            </li>

            <li>
                <a class="nav-login"
                   href="{{ url('/dang-nhap.html') }}">
                    Đăng xuất
                </a>
            </li>

        </ul>
    </div>
</nav>