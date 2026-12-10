# CampusBite – Hướng dẫn kỹ thuật

## 1. Yêu cầu môi trường

- PHP 8.2 trở lên, ưu tiên bản vá bảo mật hiện hành.
- Composer 2.
- MySQL hoặc MariaDB.
- Git.
- Node.js và NPM nếu cần xây dựng lại tài nguyên frontend.
- Các PHP Extension tương thích Laravel.

Môi trường đã kiểm thử:

- Laravel 12.75.0.
- PHP 8.2.12 trên máy phát triển.
- PHPUnit 11.5.58.
- Chart.js 4.6.3.

## 2. Tải mã nguồn

```bash
git clone https://github.com/BaoHan210/LTW03-DoAnCuoiKy.git
cd LTW03-DoAnCuoiKy/laravel
composer install
```

Chọn nhánh phù hợp với phạm vi cần kiểm tra.

Không coi nhánh thanh toán đang phát triển là phiên bản Production đã nghiệm thu.

## 3. Cấu hình ứng dụng

Chỉ đối với lần cài đặt mới:

```bash
cp .env.example .env
php artisan key:generate
```

Không ghi đè .env hoặc tạo lại APP_KEY của hệ thống đang sử dụng.

Tạo cơ sở dữ liệu MySQL/MariaDB mới.

Cấu hình các biến trong .env:

```dotenv
APP_NAME=CampusBite
APP_ENV=local
APP_DEBUG=false
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=campusbite_local
DB_USERNAME=
DB_PASSWORD=
```

Điền tên người dùng và mật khẩu cơ sở dữ liệu phù hợp với môi trường.

Không đưa thông tin kết nối thực tế lên GitHub.

## 4. Migration và Seeder

Trên cơ sở dữ liệu mới:

```bash
php artisan config:clear
php artisan migrate
php artisan db:seed
```

Seeder mặc định khởi tạo vai trò, thực đơn và khung giờ nhận món.

Không chạy migrate:fresh trên cơ sở dữ liệu đang chứa dữ liệu cần bảo toàn.

Migration và Seeder là phương án cài đặt được ưu tiên.

## 5. Tài khoản mẫu

Để tạo tài khoản và đơn hàng mẫu trong môi trường phát triển hoặc kiểm thử, cấu hình:

```dotenv
C6_SEED_TAI_KHOAN=true
C6_ADMIN_BINH_PASSWORD=
C6_ADMIN_HAN_PASSWORD=
C6_ADMIN_TRINH_PASSWORD=
C6_ADMIN_NA_PASSWORD=
C6_CUSTOMER_1_PASSWORD=
C6_CUSTOMER_2_PASSWORD=
C6_KITCHEN_PASSWORD=
```

Sử dụng mật khẩu riêng cho từng tài khoản, tối thiểu 12 ký tự và phù hợp với giới hạn của cơ chế băm mật khẩu.

Không lưu mật khẩu thật trong README.

Sau khi hoàn tất cấu hình, trên database thử nghiệm:

```bash
php artisan config:clear
php artisan db:seed
```

| Email mẫu | Vai trò |
|---|---|
| binh@campusbite.test | Admin |
| han@campusbite.test | Admin |
| trinh@campusbite.test | Admin |
| na@campusbite.test | Admin |
| khach1@campusbite.test | Customer |
| khach2@campusbite.test | Customer |
| bep@campusbite.test | Kitchen |

Seeder không ghi đè tài khoản đã tồn tại.

Không công khai mật khẩu quản trị trên website hoặc GitHub.

## 6. Khởi động ứng dụng

```bash
php artisan serve
```

Trang chủ:

http://127.0.0.1:8000/index.html

Đây là URL phát triển cục bộ, không phải địa chỉ triển khai trực tuyến.

## 7. Danh sách giao diện

| Giao diện | Đường dẫn |
|---|---|
| Trang chủ | /index.html |
| Thực đơn | /danh-sach.html |
| Chi tiết món | /chi-tiet.html?id=ID |
| Giỏ hàng | /gio-hang.html |
| Đặt hàng | /dat-hang.html |
| Theo dõi đơn | /theo-doi-don.html |
| Đăng nhập | /dang-nhap.html |
| Đăng ký | /dang-ky.html |
| Đổi mật khẩu | /doi-mat-khau.html |
| Giới thiệu | /gioi-thieu.html |
| Liên hệ | /lien-he.html |
| Nhà bếp | /bep.html |
| Chi tiết đơn bếp | /chi-tiet-don-bep.html |
| Dashboard quản trị | /quan-tri/index.html |
| Danh mục | /quan-tri/danh-muc.html |
| Món ăn | /quan-tri/mon-an.html |
| Tùy chọn | /quan-tri/tuy-chon.html |
| Tài khoản | /quan-tri/tai-khoan.html |
| Khung giờ | /quan-tri/khung-gio.html |
| Đơn hàng | /quan-tri/don-hang.html |
| Thanh toán | /quan-tri/thanh-toan.html |
| Thống kê | /quan-tri/thong-ke.html |

## 8. Hướng dẫn nghiệp vụ

### Customer

1. Đăng nhập hoặc đăng ký tài khoản.
2. Tìm kiếm và chọn món ăn.
3. Chọn tùy chọn và số lượng.
4. Thêm vào giỏ hàng.
5. Kiểm tra giỏ hàng.
6. Chọn khung giờ và hình thức nhận món.
7. Đặt hàng bằng phương thức đang được hỗ trợ.
8. Theo dõi đơn hàng.
9. Nhận món khi đơn đã sẵn sàng.

### Kitchen

1. Đăng nhập tài khoản Kitchen.
2. Mở khu vực nhà bếp.
3. Kiểm tra thông tin đơn.
4. Chuyển trạng thái sang Đang làm.
5. Chuyển sang Sẵn sàng khi chế biến xong.
6. Xác nhận thu tiền mặt nếu phù hợp.
7. Hoàn tất giao món.

### Admin

1. Đăng nhập tài khoản Admin.
2. Xem Dashboard.
3. Quản lý thực đơn và tùy chọn.
4. Quản lý tài khoản.
5. Tạo và quản lý khung giờ.
6. Theo dõi đơn hàng và giao dịch.
7. Xem báo cáo thống kê.

## 9. Quy tắc nghiệp vụ

### Giỏ hàng

- Gộp các dòng có cùng món và tập tùy chọn phù hợp.
- Kiểm tra số lượng và giới hạn tùy chọn.
- Tính giá từ dữ liệu phía máy chủ.
- Lưu giỏ hàng trong Session.

### Khung giờ

- Khung giờ nhận món kéo dài 15 phút.
- Không cho phép đặt khung giờ đã qua hoặc hết sức chứa.
- Sử dụng Transaction và khóa dòng để kiểm soát sức chứa.
- Hoàn trả sức chứa khi hủy đơn hợp lệ.

### Trạng thái đơn hàng

```text
moi -> dang_lam -> san_sang -> da_nhan
  |
  +-> da_huy (khi đáp ứng điều kiện)
```

Không cho phép chuyển trạng thái tùy ý.

Đơn thanh toán trực tuyến chỉ được nhà bếp tiếp nhận khi đã xác nhận thanh toán.

## 10. API chính

### Xác thực

| Method | Endpoint |
|---|---|
| POST | /api/dang-ky |
| POST | /api/dang-nhap |
| POST | /api/dang-xuat |
| POST | /api/doi-mat-khau |
| GET | /api/nguoi-dung |

### Thực đơn và giỏ hàng

| Method | Endpoint |
|---|---|
| GET | /api/danh-muc |
| GET | /api/mon-an |
| GET | /api/mon-an/tim-kiem |
| GET | /api/mon-an/{id} |
| GET | /api/gio-hang |
| POST | /api/gio-hang |
| PUT | /api/gio-hang/{id} |
| DELETE | /api/gio-hang/{id} |
| GET | /api/suat-nhan |

### Đơn hàng

| Method | Endpoint |
|---|---|
| POST | /api/don-hang |
| GET | /api/don-hang-cua-toi |
| GET | /api/don-hang/{id} |
| POST | /api/don-hang/{id}/huy |
| GET | /api/don-hang/{id}/thanh-toan |

### Nhà bếp

| Method | Endpoint |
|---|---|
| GET | /api/bep/don-hang |
| GET | /api/bep/don-hang/{id} |
| PATCH | /api/bep/don-hang/{id}/trang-thai |
| POST | /api/bep/don-hang/{id}/xac-nhan-thanh-toan |

### Quản trị

Các nhóm API dưới tiền tố /api/admin:

- danh-muc
- mon-an
- nhom-tuy-chon
- tuy-chon
- tai-khoan
- suat-nhan
- don-hang
- thanh-toan
- dashboard
- thong-ke

Xem request chi tiết tại [api.http](api.http).

Xem danh sách route hiện hành:

```bash
php artisan route:list --except-vendor
```

Nhánh Hosting được rà soát có 102 routes ứng dụng.

API sử dụng xác thực, phân quyền và bảo vệ CSRF theo Middleware tương ứng.

## 11. Kiểm thử

Cài đặt thư viện kiểm thử:

```bash
composer install
```

Chuẩn bị database riêng có tên campusbite_c7_test và tài khoản kiểm thử chỉ được cấp quyền trên database đó.

Cấu hình thông tin kết nối kiểm thử phù hợp với máy thực hiện, không lưu mật khẩu thật trong Git.

Khởi tạo schema và dữ liệu mẫu trong database kiểm thử mới sau khi xác nhận chính xác kết nối.

Kiểm tra cách ly database trước:

```bash
php artisan test --filter=test_database_kiem_thu_duoc_tach_rieng
```

Chỉ chạy bộ kiểm thử đầy đủ khi bước trên đạt:

```bash
php artisan test
composer audit
npm audit
```

Cài NPM dependencies bằng npm ci trước khi cần kiểm tra hoặc xây dựng lại frontend.

Kết quả tham chiếu:

- HT07: 233 tests, 1713 assertions.
- HT09 tại commit 835b4aa: 233 tests, 1713 assertions.
- HT08 tại commit 23ee466: 296 tests, 1911 assertions.

HT08 là nhánh riêng chưa nghiệm thu kết nối thanh toán thực tế.

## 12. Bảo mật

Cấu hình khuyến nghị:

```dotenv
APP_DEBUG=false
SESSION_LIFETIME=30
SESSION_ENCRYPT=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
```

Với HTTP cục bộ:

```dotenv
SESSION_SECURE_COOKIE=false
```

Với HTTPS triển khai:

```dotenv
SESSION_SECURE_COOKIE=true
```

Không vô hiệu hóa CSRF hoặc Middleware phân quyền.

Document Root phải trỏ đến thư mục public của Laravel.

Không đặt .env, database, storage hoặc mã nguồn ứng dụng trong thư mục có thể truy cập trực tiếp qua HTTP.

Tài khoản database vận hành cần được giới hạn quyền phù hợp.

## 13. Chuẩn bị Production

Sau khi có Hosting tương thích:

- Cấu hình PHP và các extension cần thiết.
- Tạo database riêng.
- Upload mã nguồn đã xác minh.
- Cấu hình Document Root vào public.
- Cấu hình .env trực tiếp trên Hosting.
- Sử dụng APP_ENV=production và APP_DEBUG=false.
- Bật HTTPS và Secure Cookie.
- Cài thư viện Production theo composer.lock.
- Kiểm tra quyền ghi storage và bootstrap/cache.
- Chạy Migration và Seeder phù hợp trên database đã xác nhận.
- Kiểm thử ứng dụng trước khi nghiệm thu.

Lệnh cài thư viện Production:

```bash
composer install --no-dev --prefer-dist --optimize-autoloader
composer check-platform-reqs --no-dev
composer audit --no-dev
```

Nếu chuyển từ bộ thư viện phát triển sang Production và gặp lỗi tham chiếu Service Provider đã bị gỡ bỏ, cần xử lý cache danh sách package rồi chạy lại package discovery.

Không sao chép .env cục bộ hoặc cấu hình PHPUnit lên Hosting.

Thông tin triển khai hiện tại:

- Hosting dự kiến: Serv00.
- Tài khoản: Đang chờ xét duyệt.
- URL chính thức: Chưa xác nhận.
- HTTPS và webhook: Chưa nghiệm thu.

## 14. Giới hạn thanh toán

Thanh toán tiền mặt đã có nghiệp vụ xử lý.

Nhánh HT08 đã xây dựng nền tảng giao dịch, xác minh chữ ký nội bộ, kiểm thử kết quả thanh toán, chống ghi nhận trùng và xử lý hết hạn trong môi trường kiểm thử.

Chưa hoàn thành nghiệm thu API Sandbox bên ngoài, QR thực tế, IPN thực tế và kiểm thử toàn trình.

Không sử dụng dữ liệu giả lập để xác nhận giao dịch thật.

## 15. Tài liệu bổ sung

- [README chính](../README.md).
- [Chương 5](README-C5.md).
- [Frontend chương 5](README-C5-FRONTEND.md).
- [Chương 6](README_C6.md).
- [Chương 7](README_C7.md).
- [Checklist bảo mật](SECURITY_CHECKLIST_C7.md).
- [API HTTP](api.http).

Các tài liệu theo chương phản ánh quá trình phát triển tại từng thời điểm. Khi có khác biệt, đối chiếu mã nguồn và kết quả kiểm thử của commit đang sử dụng.
