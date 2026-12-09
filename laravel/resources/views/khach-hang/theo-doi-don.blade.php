@extends('layouts.app')

@section('title', 'Theo dõi đơn hàng | CampusBite')

@section('description', 'Theo dõi trạng thái xử lý đơn hàng và lịch sử đặt món tại CampusBite.')

@section('body-class', 'tracking-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/01-bien.css') }}">
    <link rel="stylesheet" href="{{ asset('css/02-chuan-hoa.css') }}">
    <link rel="stylesheet" href="{{ asset('css/03-bo-cuc.css') }}">
    <link rel="stylesheet" href="{{ asset('css/04-thanh-phan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/05-tien-ich.css') }}">
    <link rel="stylesheet" href="{{ asset('css/06-tuong-tac-c4.css') }}">
    <link rel="stylesheet" href="{{ asset('css/07-nha-bep-c4.css') }}">
@endpush

    @section('content')

        <section class="order-tracking-section">
            <div class="container">

                <p class="section-label">Đơn hàng của bạn</p>

                <h1 class="section-title">Theo dõi đơn hàng</h1>

                <p class="section-description">
                    Kiểm tra tiến độ chuẩn bị món ăn và thông tin nhận hàng
                    của đơn hàng tại CampusBite.
                </p>

                <!-- Tra cứu đơn hàng -->
                <section class="order-search">
                    <h2>Đơn hàng của tôi</h2>

                    <p id="loi-tra-cuu" role="alert" hidden></p>
                    <p id="thong-bao-tra-cuu" role="status" hidden></p>

                    <div id="danh-sach-don-hang" aria-live="polite">
                        <p>Đang tải danh sách đơn hàng...</p>
                    </div>
                </section>

                <!-- Thẻ đơn hàng -->
                <article class="order-card" id="the-don-hang" hidden>

                    <!-- Thông tin đầu đơn hàng -->
                    <header class="order-card-header">

                        <div>
                             <h2 id="ma-don-hang">Đơn hàng</h2>
                             <p class="order-date" id="ngay-dat">
                               Ngày đặt: --
                             </p>
                        </div>

                        <p class="order-status status"
                        id="trang-thai-don" role="status">
                              Chưa có dữ liệu
                        </p>

                    </header>

                    <!-- Tiến trình đơn hàng -->
                    <section class="order-progress">

                        <h3>Tiến trình xử lý đơn hàng</h3>

                        <ol class="progress-list" id="tien-trinh-don">

                            <li class="progress-item">
                                <strong>Đã tiếp nhận</strong>

                                <p>
                                    Đơn hàng đã được hệ thống ghi nhận.
                                </p>
                            </li>

                            <li class="progress-item">

                                <strong>Đang chuẩn bị</strong>

                                <p>
                                    Nhà bếp đang thực hiện món ăn.
                                </p>
                            </li>

                            <li class="progress-item">

                                <strong>Sẵn sàng nhận món</strong>

                                <p>
                                    Đơn hàng đã hoàn tất và chờ khách nhận.
                                </p>
                            </li>

                            <li class="progress-item">

                                <strong>Đã nhận món</strong>

                                <p>
                                    Khách hàng đã nhận được đơn hàng.
                                </p>
                            </li>

                        </ol>
                    </section>

                    <!-- Thông tin nhận món -->
                    <section class="order-detail">

                        <h3>Thông tin nhận món</h3>

                        <dl>

                            <div>
                                <dt>Người nhận</dt>
                                <dd id="nguoi-nhan">--</dd>
                            </div>

                            <div>
                                <dt>Hình thức nhận</dt>
                                <dd id="hinh-thuc-nhan">--</dd>
                            </div>

                            <div>
                                <dt>Địa điểm</dt>
                                <dd id="dia-diem-nhan">--</dd>
                            </div>

                            <div>
                                <dt>Khung giờ dự kiến</dt>
                                <dd class="pickup-time" id="gio-nhan">--</dd>
                            </div>

                        </dl>

                    </section>

                    <!-- Chi tiết món ăn -->
                    <section class="order-items">

                        <h3>Chi tiết món ăn</h3>

                        <div class="tracking-table-scroll"
                             role="region"
                             aria-label="Bảng chi tiết món ăn"
                             tabindex="0">

                            <table class="tracking-table">

                                <caption>
                                    Danh sách món ăn trong đơn hàng
                                </caption>

                                <thead>
                                    <tr>
                                        <th scope="col">Tên món</th>
                                        <th scope="col">Số lượng</th>
                                        <th scope="col">Thành tiền</th>
                                    </tr>
                                </thead>

                                <tbody id="ds-mon-don">
                                     <tr>
                                     <td colspan="3">Chưa có dữ liệu.</td>
                                     </tr>
                                </tbody>

                                <tfoot>

                                    <tr>
                                        <th scope="row" colspan="2">
                                            Tổng cộng
                                        </th>

                                        <td>
                                            <strong id="tong-tien-don">--</strong>
                                        </td>
                                    </tr>

                                </tfoot>

                            </table>
                        </div>

                    </section>

                    <!-- Thông tin thanh toán -->
                    <section class="payment-information">

                        <h3>Thông tin thanh toán</h3>

                        <dl>

                            <div>
                                <dt>Phương thức</dt>
                                <dd id="phuong-thuc-thanh-toan">--</dd>
                            </div>

                            <div>
                                <dt>Trạng thái thanh toán</dt>

                                <dd>
                                    <span class="status" id="trang-thai-thanh-toan">
                                       Chưa có dữ liệu
                                    </span>
                                </dd>
                            </div>

                            <div>
                                <dt>Số tiền</dt>

                                <dd class="tracking-payment-price"
                                  id="so-tien-thanh-toan">--</dd>
                            </div>

                        </dl>

                        <p class="form-note">
                            Trạng thái thanh toán và trạng thái xử lý đơn hàng
                            được theo dõi riêng biệt.
                        </p>

                    </section>

                    <section class="order-polling">

    <h3>Cập nhật trạng thái tự động</h3>

    <p>
        Hệ thống kiểm tra trạng thái đơn hàng
        sau mỗi 4 giây thông qua Fetch API.
    </p>

    <p id="lan-cap-nhat-don" role="status">
        Chưa cập nhật dữ liệu.
    </p>

</section>

                    <!-- Hỗ trợ đơn hàng -->
                    <footer class="order-card-footer">

                        <p>
                            Nếu cần hỗ trợ về đơn hàng, vui lòng liên hệ
                            với CampusBite.
                        </p>

                        <a href="lien-he.html"
                           class="button button-secondary">

                            Liên hệ hỗ trợ

                        </a>

                    </footer>

                </article>

                <!-- Quy định hủy đơn -->
                <section class="order-cancellation">

                    <h2>Quy định hủy đơn hàng</h2>

                    <p>
                        Khách hàng chỉ có thể hủy đơn khi đơn hàng còn ở
                        trạng thái mới và chưa được nhà bếp tiếp nhận
                        để chuẩn bị.
                    </p>

                    <p>
                        Khi hủy đơn thành công, hệ thống hoàn trả đúng một
                        chỗ trong khung giờ đã đặt. Những đơn đã bắt đầu
                        được chuẩn bị không áp dụng thao tác hủy thông thường.
                    </p>

                    <p>
                        Chức năng hủy đơn và cập nhật trạng thái sẽ được
                        triển khai ở các chương lập trình phía sau.
                    </p>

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
