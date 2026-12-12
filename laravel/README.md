# CampusBite – LTW03

Đồ án Thiết kế và Lập trình web, HK1 2026–2027: đặt món trực tuyến cho căng tin/quán ăn với màn hình bếp tự cập nhật (mức trung bình). Khách chọn món, tùy chọn và giờ nhận; nhân viên bếp xử lý đơn; quản trị viên quản lý thực đơn, sức chứa và thống kê.

Kho mã nguồn: https://github.com/BaoHan210/LTW03-DoAnCuoiKy

URL triển khai HTTPS: https://campusbite.alwaysdata.net/ (Alwaysdata Free).

- Commit triển khai ghi nhận trong minh chứng Trinh: `557184f` (12/12/2026).
- Commit đối chiếu tài liệu HS02: `93775b5` (PR #19). Bản rà soát ban đầu xuất phát từ `805cff4` (PR #17).
- Commit hồ sơ sau merge và commit nộp cuối sẽ xác định riêng; không coi commit tài liệu là commit đã triển khai lên hosting.

## Công nghệ và kiến trúc

- PHP 8.2 trở lên, tương thích các yêu cầu trong `composer.lock`; Laravel 12.77.0, Composer, MySQL/MariaDB (hỗ trợ InnoDB và CHECK).
- MVC: routes, controllers, models Eloquent, services, Form Requests, middleware, views Blade; HTML5/CSS3, Bootstrap Grid 5.3.8 (bố cục món nổi bật), JavaScript thuần, Fetch/JSON, Chart.js.
- Endroid QR Code 5.1.0 và html5-qrcode 2.3.8. Polling nhà bếp mỗi 4 giây, đồng bộ tăng dần theo phiên bản SHA-256; âm báo và Notification API khi có đơn mới.
- 13 bảng nghiệp vụ, 30 món mẫu, 112 khung giờ mẫu cho 7 ngày; tạo lại bằng migration/seeder. Không sử dụng dữ liệu khách thật trong demo.

## Chạy cục bộ

Từ thư mục gốc repository, vào `laravel/` (nếu đang đứng trong thư mục này thì bỏ qua `cd`). Bật MySQL/MariaDB và tạo một database demo rỗng, ví dụ `campusbite_rs_demo`. Không sử dụng database production hoặc database đang có dữ liệu quan trọng.

```bash
cd laravel
composer install --no-interaction --prefer-dist
test -f .env || cp .env.example .env
```

Sửa `.env` theo máy: `APP_ENV=local`, `APP_DEBUG=false`, `APP_URL=http://127.0.0.1:8001`, `DB_CONNECTION=mysql` (hoặc `mariadb`), `DB_HOST=127.0.0.1`, `DB_PORT=3306` (điều chỉnh nếu khác), `DB_DATABASE=campusbite_rs_demo`, tài khoản/mật khẩu CSDL riêng; `C6_SEED_TAI_KHOAN=false`, `SESSION_SECURE_COOKIE=false` cho HTTP cục bộ. Không commit `.env`.

Chỉ sinh APP_KEY nếu chưa có. Sau khi xác nhận tên database đúng:

```bash
grep -q '^APP_KEY=$' .env && php artisan key:generate
php artisan config:clear
php artisan migrate --seed
php artisan storage:link
```

### Tài khoản thử

Seeder `TaiKhoanSeeder` nhận mật khẩu từ các biến môi trường bên dưới, tối thiểu 12 ký tự. Dùng mật khẩu mạnh, riêng cho từng tài khoản; đặt trong `.env` cục bộ (không commit), hoặc cung cấp qua môi trường tiến trình. Không dùng mật khẩu đã công khai. Sau đó chạy `php artisan db:seed --class=TaiKhoanSeeder`. Seeder không ghi đè tài khoản hiện hữu.

| Vai trò | Email thử | Biến mật khẩu |
| --- | --- | --- |
| Admin | binh@campusbite.test | C6_ADMIN_BINH_PASSWORD |
| Admin | han@campusbite.test | C6_ADMIN_HAN_PASSWORD |
| Admin | trinh@campusbite.test | C6_ADMIN_TRINH_PASSWORD |
| Admin | na@campusbite.test | C6_ADMIN_NA_PASSWORD |
| Customer | khach1@campusbite.test | C6_CUSTOMER_1_PASSWORD |
| Customer | khach2@campusbite.test | C6_CUSTOMER_2_PASSWORD |
| Kitchen | bep@campusbite.test | C6_KITCHEN_PASSWORD |

Gửi thông tin tài khoản demo trên hosting cho giảng viên qua kênh nộp bài riêng; không công khai mật khẩu quản trị. Khách chưa đăng nhập có thể xem thực đơn.

```bash
php artisan serve --host=127.0.0.1 --port=8001
```

Mở http://127.0.0.1:8001. Nếu khung giờ đã hết hạn, dùng quản trị tạo khung giờ mới.

## Bảng chức năng – URL

| Chức năng | URL giao diện | Vai trò |
| --- | --- | --- |
| Trang chủ | `/index.html` hoặc `/` | Khách |
| Tìm, lọc, sắp xếp thực đơn | `/danh-sach.html` | Khách |
| Chi tiết món | `/chi-tiet.html?id=12` (ID ví dụ) | Khách |
| Đăng ký, đăng nhập | `/dang-ky.html`, `/dang-nhap.html` | Khách |
| Đổi mật khẩu | `/doi-mat-khau.html` | Đã đăng nhập |
| Giỏ hàng | `/gio-hang.html` | Khách/Customer |
| Đặt món và chọn khung giờ | `/dat-hang.html` | Customer |
| Đơn của tôi, theo dõi, hủy, QR | `/theo-doi-don.html?id=ID` | Chủ đơn |
| Hàng đợi, polling, thu tiền, quét QR | `/bep.html` | Kitchen |
| Chi tiết đơn bếp | `/chi-tiet-don-bep.html` (mở từ hàng đợi) | Kitchen |
| Xử lý bếp không JavaScript | `/bep-thu-cong.html` | Kitchen |
| Tổng quan | `/quan-tri/index.html` | Admin |
| Danh mục, món, tùy chọn | `/quan-tri/danh-muc.html`, `/quan-tri/mon-an.html`, `/quan-tri/tuy-chon.html` | Admin |
| Tài khoản, khung giờ, đơn, thanh toán, thống kê | `/quan-tri/tai-khoan.html`, `/quan-tri/khung-gio.html`, `/quan-tri/don-hang.html`, `/quan-tri/thanh-toan.html`, `/quan-tri/thong-ke.html` | Admin |
| Quản trị không JavaScript | `/quan-tri/thu-cong/khung-gio`, `/quan-tri/thu-cong/don-hang`, `/quan-tri/thu-cong/thong-ke` | Admin |

## Nghiệp vụ và API

- Một dòng giỏ hàng phân biệt theo món và tập tùy chọn; giá được tính lại từ CSDL khi đặt. Khung giờ 15 phút, giới hạn sức chứa trong transaction, chống tranh suất cuối; hủy khi đơn còn mới.
- Luồng chính: `moi` → `dang_lam` → `san_sang` → `da_nhan`. Lịch sử trạng thái phục vụ thống kê thời gian chờ. Hàng đợi ưu tiên ngày/giờ nhận, ID dùng để phân định khi bằng nhau.
- Chỉ thanh toán tiền mặt khi nhận món. Không tích hợp cổng thanh toán trực tuyến. QR nhận món có chữ ký HMAC-SHA256, không phải QR chuyển khoản; chỉ dùng cho đơn tại quầy sẵn sàng, phải thu tiền trước khi xác nhận giao. Khóa dòng chống giao trùng.
- `GET /api/mon-an`, `GET /api/mon-an/{id}`, `POST /api/don-hang`, `GET /api/don-hang-cua-toi` và các API quản trị có trong `api.http`.
- `POST /api/bep/don-hang/polling`, `POST /api/bep/qr-nhan-mon/tra-cuu`, `POST /api/bep/qr-nhan-mon/xac-nhan`: yêu cầu phiên Kitchen và CSRF. Xem ví dụ mới trong `api.http` và thiết kế ở [README_POLLING.md](README_POLLING.md).
- Camera cần localhost hoặc HTTPS, quyền trình duyệt và Permissions-Policy phù hợp. Âm báo/thông báo cần người dùng bật; phụ thuộc hỗ trợ trình duyệt và quyền thông báo. Không yêu cầu các chức năng mở rộng này chạy khi tắt JavaScript.

## Kiểm thử

Chỉ dùng database riêng `campusbite_c7_test`. Tạo database này, cấp tài khoản kiểm thử quyền trên riêng database, chạy migration/seeder với cấu hình kết nối đúng. Sao chép `phpunit.xml` thành `phpunit.rs.local.xml`, điều chỉnh cổng/tài khoản/mật khẩu nếu cần; giữ nguyên tên database kiểm thử và APP_ENV=testing. Xác nhận kết nối trước khi chạy. Không commit cấu hình cục bộ.

```bash
php artisan config:clear
php vendor/bin/phpunit --configuration=phpunit.rs.local.xml --testdox
```

| Đợt kiểm thử | Kết quả ghi nhận |
| --- | --- |
| Regression sau hai bản vá RS02–RS04 | 263 tests, 1.885 assertions, exit 0 |
| RS05 tranh suất cuối | 1 đơn thành công, 1 bị từ chối, sức chứa 1/1 |
| RS05 giao QR đồng thời | 1 giao thành công, 1 bị từ chối; 1 lịch sử giao, 1 thanh toán |
| RS06 nhà bếp / quản trị không JavaScript | 6/6 và 10/10 |
| RS06 QR và tiền mặt | 10/10 theo kiểm thử thủ công |
| RS06 giao diện | Responsive 360px đạt; 11 HTML W3C 0 lỗi; Lighthouse đạt ngưỡng 90 theo xác nhận |

Regression cuối sau chỉnh sửa HTML/Bootstrap: 263/263 tests PASS, 1.885 assertions, 18,630 giây, exit code 0. Composer Audit: 0 cảnh báo lỗ hổng. Kiểm thử C8 trên HTTPS ngày 12/12/2026: A Na báo cáo 11/11 mục đạt. Xem [minh chứng C8](../evidence/c8-ana/README.md) và [tổng hợp kết quả](../docs/testing/Final_KetQua.md); ảnh header xác nhận HSTS, Secure, HttpOnly (session) và SameSite=Lax tại trang đăng nhập. Chưa có checklist gốc từng mục độc lập. RS05 thực hiện ở tầng nghiệp vụ/controller với các kết nối MySQL độc lập, không phải kiểm thử toàn bộ HTTP đồng thời. Không đưa log thô, cookie, CSRF, mã QR hoặc dữ liệu tài khoản thật vào GitHub.

## Triển khai (RS08–RS10)

Theo [minh chứng triển khai Trinh](../evidence/hosting-trinh/README.md), ngày 12/12/2026 website đã hoạt động trên Alwaysdata Free với PHP 8.5, MariaDB 11.8, Laravel 12.77.0, 8 migration, 7 tài khoản mẫu, 112 khung giờ và 2 đơn mẫu tại thời điểm khởi tạo. DocumentRoot trỏ `laravel/public`. Đây không phải số liệu hiện hành của database.

Sau triển khai, A Na báo cáo 11/11 mục C8 đạt; nghiệp vụ, phân quyền, QR, thanh toán tiền mặt, giao món và HTTPS hoạt động; website hoạt động khi không bật XAMPP. Kết quả theo báo cáo thành viên và ảnh minh họa, không phải đợt kiểm thử mới của HS02.

Các yêu cầu cấu hình dưới đây được giữ làm hướng dẫn tái triển khai, không cần chạy lại để cập nhật tài liệu:

- Hosting có PHP/Composer tương thích, MySQL/MariaDB, HTTPS và DocumentRoot trỏ đúng `laravel/public`. Không dùng `artisan serve` làm máy chủ production.
- Tạo `.env` riêng: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` là URL HTTPS thật, APP_KEY riêng, `SESSION_SECURE_COOKIE=true`, HttpOnly, SameSite; tài khoản CSDL quyền tối thiểu. Giữ nguyên CSP, CSRF và phân quyền; kiểm tra quyền camera trên máy chủ thật.
- Cài `composer install --no-dev --optimize-autoloader` từ lockfile. Dùng tài khoản triển khai có quyền migration, sau đó sử dụng tài khoản chạy ứng dụng quyền tối thiểu. Chỉ migration/seed sau khi xác minh database và sao lưu nếu có dữ liệu. Cho phép ghi `storage/`, `bootstrap/cache/` và thiết lập storage link phù hợp.
- Tạo tài khoản demo riêng, kiểm tra ảnh, CSS/JS, khung giờ hiện hành, chức năng và HTTPS. Không đưa `.env`, `vendor` hoặc file kiểm thử nhạy cảm lên Git. Chạy `composer audit` trước triển khai và giữ website hoạt động đến khi công bố điểm.

## Thành viên và tài liệu phân công

Các phần việc có căn cứ trong tài liệu từng chương: Nguyễn Thị Trinh – Chương 5 (Laravel, tài khoản, giỏ hàng, đặt hàng); Nguyễn Thị Ngọc Bình – Chương 6 (CSDL, truy xuất); Lê Thị A Na – Chương 7 (bảo mật). Phan Thị Bảo Hân – nhóm trưởng. Nhóm cần xác nhận bảng phân công chức năng trọn vẹn và tỷ lệ đóng góp cuối, đối chiếu với commit từng người; không tự suy ra tỷ lệ hoặc phần việc chưa xác nhận.

- [Chương 5](README-C5.md), [Chương 6](README_C6.md), [Chương 7](README_C7.md), [Polling](README_POLLING.md).
- [Thiết kế hệ thống](docs/design/README.md), [Wireframe](docs/wireframes/README.md), [Use Case](docs/design/use-case/README.md), [Sitemap](docs/design/sitemap/README.md); hồ sơ thiết kế và kiểm thử từng giai đoạn giữ nguyên. Các số liệu lịch sử trong tài liệu chương có thể khác bản cuối.
- Báo cáo PDF nộp cuối có GitHub, commit cuối, URL HTTPS, video YouTube, tỷ lệ đóng góp tổng 100% và ảnh chữ ký xác nhận, phụ lục khai báo sử dụng AI. Các liên kết chưa có sẽ bổ sung khi hoàn thành.
