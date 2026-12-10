@extends('layouts.app')

@section('title', 'Đặt hàng | CampusBite')

@section('description', 'Xác nhận thông tin đặt món, chọn hình thức nhận hàng và khung giờ nhận món tại CampusBite.')

@section('body-class', 'checkout-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.min.css') }}">
@endpush

    @section('content')

        <!-- Khu vực đặt hàng -->
        <section class="checkout-section">
            <div class="container">

                <p class="section-label">Hoàn tất lựa chọn</p>

                <h1 class="section-title">Thông tin đặt hàng</h1>

                <p class="section-description">
                    Vui lòng kiểm tra thông tin người nhận, lựa chọn hình thức
                    nhận món và khung giờ phù hợp.
                </p>

                <form action="{{ route('ht04.dat-hang.tao') }}" method="post"
      class="checkout-form" id="form-dat-hang">
                    @include('partials.csrf-field')

                    <!-- 1. Thông tin người đặt hàng -->
                    <fieldset class="checkout-customer">
                        <legend>1. Thông tin người đặt hàng</legend>

                        <div class="form-group">
                            <label for="customer-name">
                                Họ và tên *
                            </label>

                            <input
                                type="text"
                                id="customer-name"
                                value="{{ $khach->ho_ten }}" readonly
                                placeholder="Nhập họ và tên"
                                autocomplete="name"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="customer-phone">
                                Số điện thoại *
                            </label>

                            <input
                                type="tel"
                                id="customer-phone"
                                value="{{ $khach->so_dien_thoai }}" readonly
                                placeholder="Nhập số điện thoại"
                                pattern="0[0-9]{9}"
                                title="Số điện thoại gồm 10 chữ số và bắt đầu bằng số 0."
                                maxlength="10"
                                autocomplete="tel"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label for="customer-email">Email</label>

                            <input
                                type="email"
                                id="customer-email"
                                value="{{ $khach->email }}" readonly
                                placeholder="example@email.com"
                                autocomplete="email"
                            >
                        </div>

                    </fieldset>

                    <!-- 2. Hình thức nhận món -->
                    <fieldset class="checkout-method">
                        <legend>2. Hình thức nhận món</legend>

                        <div class="form-group receiving-option">

                            <input
                                type="radio"
                                id="pickup"
                                name="hinh_thuc_nhan"
                                value="tai_quay" @checked(old('hinh_thuc_nhan', 'tai_quay') === 'tai_quay')
                                required
                            >

                            <label for="pickup">
                                Nhận món tại quầy
                            </label>

                        </div>

                        <div class="form-group receiving-option">

                            <input
                                type="radio"
                                id="delivery"
                                name="hinh_thuc_nhan"
                                value="giao_tan_noi" @checked(old('hinh_thuc_nhan') === 'giao_tan_noi')
                            >

                            <label for="delivery">
                                Giao hàng trong khuôn viên trường
                            </label>

                        </div>

                        <div class="form-group">
                            <label for="receiving-location">
                                Địa điểm giao món (nếu giao tận nơi)
                            </label>

                            <input type="text" id="receiving-location" name="vi_tri_giao" maxlength="255"
                                   value="{{ is_string(old('vi_tri_giao')) ? old('vi_tri_giao') : '' }}"
                                   placeholder="Ví dụ: Tòa A, phòng 101">
                            <p class="form-note">Bắt buộc nếu chọn giao tận nơi; bỏ trống nếu nhận tại quầy.</p>

                        </div>

                        <p class="form-note">
                            Địa điểm giao hàng chỉ áp dụng trong khuôn viên trường.
                            Nếu nhận tại quầy, khách hàng vui lòng đến quầy nhận món.
                        </p>

                    </fieldset>

                    <!-- 3. Ngày và khung giờ nhận món -->
                    <fieldset class="checkout-time">
                        <legend>3. Ngày và khung giờ nhận món</legend>

                        <div class="form-group">
                            <label for="receiving-time">Ngày và khung giờ nhận món *</label>
                            <select id="receiving-time" name="suat_nhan_id" required>
                                <option value="">-- Chọn khung giờ --</option>
                                @foreach(collect($dsSuat)->groupBy('ngay_nhan') as $ngay => $ds)
                                    <optgroup label="{{ $ngay }}">
                                        @foreach($ds as $suat)
                                            <option value="{{ $suat['id'] }}" @selected(is_scalar(old('suat_nhan_id')) && (string) old('suat_nhan_id') === (string) $suat['id'])>
                                                {{ $ngay }} | {{ substr($suat['gio_bat_dau'], 0, 5) }} – {{ substr($suat['gio_ket_thuc'], 0, 5) }} ({{ $suat['so_cho_con_lai'] }} chỗ)
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                        </div>
                        @if(!count($dsSuat))<p role="alert">Hiện không còn khung giờ khả dụng.</p>@endif

                        <p class="form-note">
                            Các khung giờ được chia thành từng khoảng 15 phút.
                            Sức chứa được sử dụng chung cho cả nhận tại quầy
                            và giao hàng. Khung giờ thực tế phụ thuộc vào số
                            lượng chỗ còn lại tại thời điểm đặt hàng.
                        </p>

                    </fieldset>

                    <!-- 4. Ghi chú đơn hàng -->
                    <fieldset class="checkout-note">
                        <legend>4. Ghi chú đơn hàng</legend>

                        <div class="form-group">
                            <label for="order-note">
                                Ghi chú cho nhà bếp
                            </label>

                            <textarea
                                id="order-note"
                                name="ghi_chu"
                                rows="4"
                                maxlength="500"
                                placeholder="Ví dụ: Ít cay, không lấy hành..."
                            >{{ is_string(old('ghi_chu')) ? old('ghi_chu') : '' }}</textarea>

                        </div>

                    </fieldset>

                    <fieldset class="checkout-method">
    <legend>5. Thanh toán</legend>

    <div class="form-group receiving-option">
        <input type="radio"
               id="pay-cash"
               name="phuong_thuc_thanh_toan"
               value="tien_mat"
               checked required>
        <label for="pay-cash">
            Tiền mặt khi nhận món
        </label>
    </div>

    @if(config('services.momo.enabled') && app()->environment('testing'))
        <div class="form-group receiving-option">
            <input type="radio"
                   id="pay-momo"
                   name="phuong_thuc_thanh_toan"
                   value="momo">
            <label for="pay-momo">
                MoMo Sandbox - Kiểm thử nội bộ
            </label>
        </div>
        <p class="form-note">
            Không phát sinh giao dịch tiền thật.
        </p>
    @else
        <p class="form-note">
            MoMo Sandbox chưa được kích hoạt.
        </p>
    @endif
</fieldset>
<!-- 6. Tóm tắt đơn hàng -->
                    <section class="checkout-summary">

                        <h2>6. Tóm tắt đơn hàng</h2>

<div class="checkout-table-scroll"
     role="region"
     aria-label="Bảng tóm tắt đơn hàng"
     tabindex="0">

    <table class="checkout-table">

        <caption>
            Danh sách món ăn đã chọn trong giỏ hàng
        </caption>

                                <thead>
                                    <tr>
                                        <th scope="col">Tên món</th>
                                        <th scope="col">Số lượng</th>
                                        <th scope="col">Đơn giá</th>
                                        <th scope="col">Thành tiền</th>
                                    </tr>
                                </thead>

                                <tbody id="ds-mon-dat-hang">
    @forelse($gioHang['items'] as $item)
        <tr><td>{{ $item['ten'] }}
            @if($item['hop_le'])<p>{{ implode(', ', array_column($item['tuy_chon'], 'ten')) }}</p>@else<p>Món không còn hợp lệ</p>@endif
            </td><td>{{ $item['so_luong'] }}</td>
            <td>{{ $item['hop_le'] ? number_format($item['don_gia'], 0, ',', '.') . ' đ' : '—' }}</td>
            <td>{{ $item['hop_le'] ? number_format($item['thanh_tien'], 0, ',', '.') . ' đ' : '—' }}</td></tr>
    @empty<tr><td colspan="4">Giỏ hàng đang trống.</td></tr>@endforelse
</tbody>

                                <tfoot>
                                    <tr>
                                        <th scope="row" colspan="3">
                                            Tổng cộng
                                        </th>

                                        <td>
                                            <strong id="tong-tien-dat-hang">{{ $gioHang['hop_le'] ? number_format($gioHang['tong_tien'], 0, ',', '.') . ' đ' : '—' }}</strong>
                                        </td>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>

                        <p class="form-note">
    Thông tin món ăn và tổng tiền được lấy từ giỏ hàng.
    Hệ thống thực tế sẽ kiểm tra lại giá, số lượng
    và sức chứa khung giờ ở phía máy chủ.
</p>

<p id="loi-dat-hang" role="alert" hidden></p>

<p id="thong-bao-dat-hang" role="status" hidden></p>

                    </section>

                    @if(!$gioHang['hop_le'] || !count($gioHang['items']))<p role="alert">Vui lòng kiểm tra lại giỏ hàng trước khi đặt món.</p>@endif
                    <!-- Nút thao tác -->
                    <div class="form-actions checkout-actions">

                        <button type="submit"
        class="button button-primary"
        id="nut-xac-nhan-dat-hang"
        @disabled(!$gioHang['hop_le'] || !count($gioHang['items']) || !count($dsSuat))>
    Xác nhận đặt hàng
</button>

                        <a href="gio-hang.html" class="button button-secondary">
                            Quay lại giỏ hàng
                        </a>

                    </div>

                </form>
            </div>
        </section>

    @endsection

@push('scripts')
    <script src="{{ asset('js/01-tien-ich.js') }}"></script>
    <script src="{{ asset('js/02-api.js') }}"></script>
    <script src="{{ asset('js/07-dat-hang.js') }}"></script>
    <script src="{{ asset('js/11-dieu-huong-c5.js') }}"></script>
    <script type="module" src="{{ asset('js/modules/main.js') }}"></script>
@endpush
