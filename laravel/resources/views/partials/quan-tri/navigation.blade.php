<nav class="admin-navigation" aria-label="Điều hướng quản trị">
    <div class="container">

        <ul>
            @foreach ([
                'index' => 'Tổng quan',
                'danh-muc' => 'Danh mục',
                'mon-an' => 'Món ăn',
                'tuy-chon' => 'Tùy chọn món',
                'tai-khoan' => 'Tài khoản',
                'khung-gio' => 'Khung giờ',
                'don-hang' => 'Đơn hàng',
                'thanh-toan' => 'Thanh toán',
                'thong-ke' => 'Thống kê',
            ] as $trang => $tenTrang)

                <li>
                    <a href="{{ url('/quan-tri/' . $trang . '.html') }}"
                       @if(request()->is('quan-tri/' . $trang . '.html'))
                           aria-current="page"
                       @endif>
                        {{ $tenTrang }}
                    </a>
                </li>

            @endforeach

            <li class="admin-nav-separator">
                <a href="{{ url('/index.html') }}">Về trang khách hàng</a>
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
                @auth
                    <form method="post" action="{{ route('ht04.auth.dang-xuat') }}">
                        @include('partials.csrf-field')
                        <button type="submit" class="button button-secondary">Đăng xuất</button>
                    </form>
                @else
                    <a href="{{ url('/dang-nhap.html') }}">Đăng nhập</a>
                @endauth
            </li>
        </ul>

    </div>
</nav>
