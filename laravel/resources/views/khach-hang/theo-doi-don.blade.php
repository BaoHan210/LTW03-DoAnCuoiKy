@extends('layouts.app')
@section('title', 'Theo dõi đơn hàng | CampusBite')
@section('description', 'Theo dõi trạng thái xử lý đơn hàng và lịch sử đặt món tại CampusBite.')
@section('body-class', 'tracking-page')
@push('styles')
    @foreach(['01-bien','02-chuan-hoa','03-bo-cuc','04-thanh-phan','05-tien-ich','06-tuong-tac-c4','07-nha-bep-c4'] as $css)
        <link rel="stylesheet" href="{{ asset('css/'.$css.'.css') }}">
    @endforeach
@endpush
@section('content')
@php
    $tenTT = ['moi'=>'Đã tiếp nhận','dang_lam'=>'Đang chuẩn bị','san_sang'=>'Sẵn sàng nhận món','da_nhan'=>'Đã nhận món','da_huy'=>'Đã hủy đơn'];
    $lopTT = ['moi'=>'status-new','dang_lam'=>'status-preparing','san_sang'=>'status-ready','da_nhan'=>'status-ready','da_huy'=>'status-cancelled'];
    $tien = fn($v) => number_format((int)$v,0,',','.').' đ';
    $ngay = fn($v) => $v ? \Illuminate\Support\Carbon::parse($v)->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i:s') : '—';
@endphp
<section class="order-tracking-section">
    <div class="container">
        <p class="section-label">Đơn hàng của bạn</p>
        <h1 class="section-title">Theo dõi đơn hàng</h1>
        <p class="section-description">Kiểm tra tiến độ chuẩn bị món ăn và thông tin nhận hàng.</p>
        <section class="order-search">
            <h2>Đơn hàng của tôi</h2>
            <p id="loi-tra-cuu" role="alert" hidden></p>
            <div id="danh-sach-don-hang">
                @forelse($dsDon as $d)
                    <p><a class="order-list-button" href="{{ route('ht04.don.xem',['id'=>$d['id']]) }}" @if(($don['id'] ?? null)===$d['id']) aria-current="page" @endif>
                        <strong>Đơn hàng {{ $d['ma_don'] }}</strong>
                        <span>Ngày đặt: {{ $ngay($d['created_at']) }}</span>
                        <span>Tổng tiền: {{ $tien($d['tong_tien']) }}</span>
                        <span data-trang-thai-id="{{ $d['id'] }}">Trạng thái: {{ $tenTT[$d['trang_thai']] ?? $d['trang_thai'] }}</span>
                    </a></p>
                @empty
                    <p>Bạn chưa có đơn hàng nào.</p>
                    <a href="{{ url('/danh-sach.html') }}">Xem thực đơn</a>
                @endforelse
            </div>
        </section>
        @if($don)
        <article class="order-card" id="the-don-hang" data-don-id="{{ $don['id'] }}" data-api="{{ url('/api/don-hang/'.$don['id']) }}" data-trang-thai="{{ $don['trang_thai'] }}">
            <header class="order-card-header">
                <div><h2 id="ma-don-hang">Đơn hàng {{ $don['ma_don'] }}</h2><p class="order-date">Ngày đặt: {{ $ngay($don['created_at']) }}</p></div>
                <p class="order-status status {{ $lopTT[$don['trang_thai']] ?? '' }}" id="trang-thai-don" role="status">{{ $tenTT[$don['trang_thai']] ?? $don['trang_thai'] }}</p>
            </header>
            <section class="order-progress">
                <h3>Tiến trình xử lý đơn hàng</h3>
                @php($viTri = array_search($don['trang_thai'], ['moi','dang_lam','san_sang','da_nhan'], true))
                <ol class="progress-list" id="tien-trinh-don">
                    @foreach(['moi','dang_lam','san_sang','da_nhan'] as $tt)
                        <li class="progress-item {{ $viTri !== false && ($loop->index < $viTri || $don['trang_thai']==='da_nhan') ? 'completed' : ($viTri === $loop->index ? 'current' : '') }}" @if($viTri === $loop->index && $don['trang_thai']!=='da_nhan') aria-current="step" @endif><strong>{{ $tenTT[$tt] }}</strong></li>
                    @endforeach
                </ol>
            </section>
            <section class="order-detail">
                <h3>Thông tin nhận món</h3>
                <dl>
                    <div><dt>Người nhận</dt><dd>{{ $khach->ho_ten }}</dd></div>
                    <div><dt>Hình thức nhận</dt><dd>{{ $don['hinh_thuc_nhan']==='tai_quay' ? 'Nhận tại quầy' : 'Giao trong khuôn viên' }}</dd></div>
                    <div><dt>Địa điểm</dt><dd>{{ $don['vi_tri_giao'] ?? 'Quầy nhận món' }}</dd></div>
                    <div><dt>Khung giờ dự kiến</dt><dd class="pickup-time">{{ $don['suat_nhan']['ngay_nhan'] ?? '' }} {{ substr($don['suat_nhan']['gio_bat_dau'] ?? '',0,5) }} – {{ substr($don['suat_nhan']['gio_ket_thuc'] ?? '',0,5) }}</dd></div>
                    <div><dt>Ghi chú</dt><dd>{{ $don['ghi_chu'] ?? 'Không có' }}</dd></div>
                </dl>
            </section>
            <section class="order-items">
                <h3>Chi tiết món ăn</h3>
                <div class="tracking-table-scroll" role="region" aria-label="Bảng chi tiết món ăn" tabindex="0">
                    <table class="tracking-table">
                        <caption>Danh sách món ăn trong đơn hàng</caption>
                        <thead><tr><th scope="col">Tên món</th><th scope="col">Số lượng</th><th scope="col">Thành tiền</th></tr></thead>
                        <tbody>
                            @foreach($don['chi_tiet_don'] as $m)
                                <tr><td>{{ $m['ten_mon'] }}<p>{{ implode(', ', array_column($m['chi_tiet_tuy_chon'] ?? [],'ten_tuy_chon')) }}</p>@if(!empty($m['ghi_chu']))<p>Ghi chú: {{ $m['ghi_chu'] }}</p>@endif</td><td>{{ $m['so_luong'] }}</td><td>{{ $tien($m['thanh_tien']) }}</td></tr>
                            @endforeach
                        </tbody>
                        <tfoot><tr><th scope="row" colspan="2">Tổng cộng</th><td><strong>{{ $tien($don['tong_tien']) }}</strong></td></tr></tfoot>
                    </table>
                </div>
            </section>
            <section class="payment-information">
                <h3>Thông tin thanh toán</h3>

                @if($don['phuong_thuc_thanh_toan'] === 'momo')
                    <div id="khu-vuc-thanh-toan-sandbox">
                        <p><strong>MoMo Sandbox</strong></p>

                        <p>Hạn thanh toán:
                            {{ $ngay($don['han_thanh_toan']) }}
                        </p>

                        <p id="ghi-chu-sandbox">
                            Đây là giao dịch thử nghiệm.
                            Không sử dụng tiền thật.
                        </p>

                        <p id="cho-thanh-toan-sandbox"
                           role="status"
                           @if($don['trang_thai_thanh_toan'] !== 'chua_thanh_toan' || $don['trang_thai'] === 'da_huy') hidden @endif>
                            Đơn đang chờ xác nhận thanh toán.
                            Cổng thanh toán chưa được kết nối.
                        </p>
                    </div>
                @endif
                <dl>
                    <div><dt>Phương thức</dt><dd>{{ $don['phuong_thuc_thanh_toan']==='tien_mat' ? 'Tiền mặt' : 'MoMo' }}</dd></div>
                    <div><dt>Trạng thái thanh toán</dt><dd><span class="status {{ $don['trang_thai_thanh_toan']==='da_thanh_toan' ? 'status-ready' : 'status-new' }}" id="trang-thai-thanh-toan" data-value="{{ $don['trang_thai_thanh_toan'] }}">{{ ['da_thanh_toan'=>'Đã thanh toán','chua_thanh_toan'=>'Chưa thanh toán'][$don['trang_thai_thanh_toan']] ?? $don['trang_thai_thanh_toan'] }}</span></dd></div>
                    <div><dt>Số tiền đơn hàng</dt><dd>{{ $tien($don['tong_tien']) }}</dd></div>
                </dl>
            </section>
            <section class="order-progress">
                <h3>Lịch sử trạng thái đơn hàng</h3>
                <ol id="lich-su-don">
                    @foreach(collect($don['lich_su_trang_thai'])->sortBy('id') as $ls)
                        <li data-history-id="{{ $ls['id'] }}"><strong>{{ $tenTT[$ls['trang_thai_moi']] ?? $ls['trang_thai_moi'] }}</strong> — {{ $ngay($ls['created_at']) }}<p>{{ $ls['ghi_chu'] ?? '' }}</p></li>
                    @endforeach
                </ol>
            </section>
            <section class="order-polling">
                <h3>Cập nhật trạng thái</h3>
                <p id="lan-cap-nhat-don" role="status">Dữ liệu tại thời điểm tải trang.</p>
                <a href="{{ route('ht04.don.xem',['id'=>$don['id']]) }}" class="button button-secondary">Cập nhật ngay</a>
                <noscript><p>Nhấn Cập nhật ngay để xem trạng thái mới nhất.</p></noscript>
            </section>
            <footer class="order-card-footer">
                <a id="nut-huy-c5" class="button button-secondary" href="{{ route('ht04.don.xac-nhan-huy',['id'=>$don['id']]) }}" @if(!$coTheHuy) hidden @endif>Hủy đơn</a>
                <a href="{{ url('/lien-he.html') }}" class="button button-secondary">Liên hệ hỗ trợ</a>
            </footer>
        </article>
        @endif
        <section class="order-cancellation">
            <h2>Quy định hủy đơn hàng</h2>
            <p>Chỉ được hủy đơn mới, thanh toán tiền mặt và chưa thanh toán. Khi hủy thành công, hệ thống hoàn trả đúng một chỗ nhận món.</p>
        </section>
    </div>
</section>
@endsection
@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/06-theo-doi-don.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush
