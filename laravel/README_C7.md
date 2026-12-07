
# CHƯƠNG 7 – BẢO MẬT WEBSITE CAMPUSBITE

## 1. Thông tin thực hiện

- Đề tài: LTW03 – CampusBite.
- Thành viên thực hiện: Lê Thị A Na.
- Nhiệm vụ: Bảo mật hệ thống website.
- Nhánh thực hiện ban đầu: chuong7-security.
- Nhánh bổ sung: chuong7-bo-sung.
- Ngày hoàn thành kiểm thử: 06/12/2026.

## 2. Mục tiêu

Chương 7 tập trung xây dựng và hoàn thiện các cơ chế bảo mật cho website CampusBite, bảo vệ thông tin người dùng, kiểm soát quyền truy cập, bảo đảm tính toàn vẹn dữ liệu và hạn chế các lỗ hổng bảo mật phổ biến trong ứng dụng web.

Các nội dung được triển khai trên cơ sở kế thừa chức năng của những chương trước, đồng thời kiểm thử hồi quy sau khi tích hợp các chức năng bổ sung của chương 6.

## 3. Nội dung bảo mật đã thực hiện

### 3.1. Rà soát mã nguồn

- Rà soát 41 API, 9 Service và 10 Form Request trong phạm vi C7 ban đầu.
- Rà soát các cơ chế bảo mật đã triển khai trong C5 và C6.
- Kiểm tra xác thực và phân quyền người dùng.
- Kiểm tra dữ liệu đầu vào.
- Kiểm tra quyền sở hữu đơn hàng.
- Kiểm tra tính toàn vẹn dữ liệu nghiệp vụ.
- Kiểm tra cấu hình và thông tin nhạy cảm.

### 3.2. Phòng chống SQL Injection

- Sử dụng Eloquent ORM và Query Builder.
- Sử dụng tham số ràng buộc trong các truy vấn SQL.
- Kiểm tra và chuẩn hóa dữ liệu đầu vào.
- Không ghép trực tiếp dữ liệu người dùng vào câu lệnh SQL.
- Giới hạn danh sách kiểu sắp xếp được phép sử dụng.

### 3.3. Phòng chống XSS

- Hoàn thiện hàm thoát ký tự HTML.
- Sử dụng textContent khi hiển thị dữ liệu động phù hợp.
- Sử dụng các phương thức tạo phần tử DOM an toàn.
- Kiểm tra nội dung ghi chú chứa thẻ HTML.
- Bổ sung Content Security Policy.

### 3.4. Bảo vệ trang quản trị

Di chuyển các trang HTML quản trị ra khỏi thư mục public và cung cấp thông qua route có Middleware kiểm soát quyền truy cập.

Danh sách 9 trang được bảo vệ:

1. /quan-tri/index.html
2. /quan-tri/danh-muc.html
3. /quan-tri/mon-an.html
4. /quan-tri/tuy-chon.html
5. /quan-tri/tai-khoan.html
6. /quan-tri/khung-gio.html
7. /quan-tri/don-hang.html
8. /quan-tri/thanh-toan.html
9. /quan-tri/thong-ke.html

Quy tắc truy cập:

| Đối tượng | Kết quả |
|---|---|
| Chưa đăng nhập | Chuyển hướng đến trang đăng nhập |
| Customer | HTTP 403 |
| Kitchen | HTTP 403 |
| Admin đang hoạt động | Được phép truy cập |

Middleware QuanTriTrangMiddleware thực hiện kiểm tra xác thực và quyền quản trị từ phía máy chủ.

### 3.5. Đăng nhập và đăng xuất

- Admin đăng nhập thành công được chuyển đến trang quản trị.
- Customer đăng nhập thành công được chuyển đến trang danh sách món ăn.
- Bổ sung chức năng đăng xuất tại khu vực quản trị.
- Tạo lại mã phiên sau khi đăng nhập.
- Hủy phiên xác thực khi đăng xuất.
- Tạo lại CSRF Token khi đăng xuất.
- Ngăn truy cập lại trang quản trị sau khi đăng xuất.
- Hạn chế lưu trang quản trị trong bộ nhớ đệm.

### 3.6. Bảo mật Session và Cookie

Các cấu hình áp dụng:

    APP_DEBUG=false
    SESSION_LIFETIME=30
    SESSION_ENCRYPT=true
    SESSION_HTTP_ONLY=true
    SESSION_SAME_SITE=lax
    SESSION_SECURE_COOKIE=false
    SESSION_EXPIRE_ON_CLOSE=false

Thời gian không hoạt động của phiên được giới hạn theo cấu hình Session.

Không sử dụng chức năng ghi nhớ đăng nhập lâu dài.

SESSION_SECURE_COOKIE=false chỉ phù hợp với môi trường HTTP kiểm thử nội bộ. Khi triển khai HTTPS phải chuyển thành true.

### 3.7. Bảo vệ CSRF

- Sử dụng Middleware bảo vệ CSRF của Laravel.
- Gửi CSRF Token trong các yêu cầu thay đổi dữ liệu.
- Hỗ trợ gửi CSRF Token khi upload hình ảnh.
- Từ chối yêu cầu thiếu CSRF Token.
- Không sử dụng phương thức GET cho chức năng đăng xuất.

Kết quả kiểm thử thủ công:

- Yêu cầu POST đăng xuất thiếu CSRF Token: HTTP 419.
- Yêu cầu GET đăng xuất: HTTP 405.

### 3.8. HTTP Security Headers

Triển khai BaoMatHeaderMiddleware để bổ sung các HTTP Header bảo mật:

- X-Content-Type-Options: nosniff.
- X-Frame-Options: DENY.
- Referrer-Policy: strict-origin-when-cross-origin.
- Permissions-Policy.
- Content-Security-Policy.
- Strict-Transport-Security đối với yêu cầu HTTPS.

Chính sách CSP giới hạn nguồn tài nguyên được phép tải, ngăn nhúng website vào iframe trái phép và hạn chế các nguồn thực thi không được cho phép.

### 3.9. Chính sách CORS

- Không cho phép tùy ý các nguồn bên ngoài truy cập API thông qua trình duyệt.
- Giới hạn phương thức và Header được cấu hình.
- Không bật chia sẻ thông tin xác thực qua CORS.
- Kiểm thử yêu cầu từ nguồn bên ngoài không được cấp Access-Control-Allow-Origin.

CORS không thay thế cơ chế xác thực và phân quyền API.

### 3.10. Giới hạn đăng nhập sai

- Giới hạn 5 lần đăng nhập sai theo địa chỉ email.
- Thời gian giới hạn: 15 phút.
- Trả về HTTP 429 khi vượt giới hạn.
- Cung cấp thông tin thời gian chờ thông qua Retry-After.
- Xóa bộ đếm thất bại sau khi đăng nhập thành công.
- Áp dụng thêm giới hạn yêu cầu trên route đăng nhập.

### 3.11. Nhật ký bảo mật

Nhật ký bảo mật được lưu tại:

    storage/logs/bao-mat.log

Các sự kiện được ghi nhận:

- Đăng nhập thất bại.
- Vượt giới hạn đăng nhập.
- Truy cập trái phép.
- Yêu cầu không có quyền xác thực.
- Yêu cầu CSRF không hợp lệ.

Không chủ động ghi mật khẩu, Session Cookie hoặc CSRF Token vào nhật ký bảo mật.

### 3.12. Bảo vệ tệp nội bộ

- Cấu hình DocumentRoot của Apache trỏ đến thư mục public.
- Tắt chức năng liệt kê thư mục.
- Bảo vệ các tệp cấu hình và dữ liệu nội bộ.
- Bổ sung quy tắc bảo vệ trong public/.htaccess.
- Không cung cấp trực tiếp mã nguồn quản trị qua thư mục public.

Các nhóm tệp cần bảo vệ:

- .env
- .git
- composer.json
- composer.lock
- artisan
- phpunit.xml
- Các tệp SQL, LOG, BAK và INI.
- Mã nguồn ứng dụng và thư mục cấu hình.

Đã kiểm tra 13 đường dẫn nhạy cảm trên Laravel Development Server và 16 trường hợp truy cập trên Apache, bao gồm cả đường dẫn hợp lệ.

## 4. Bảo mật cơ sở dữ liệu

### 4.1. Phân quyền tài khoản

Tách biệt tài khoản quản trị, tài khoản ứng dụng và tài khoản kiểm thử.

| Tài khoản | Phạm vi sử dụng |
|---|---|
| root | Quản trị MariaDB |
| campusbite_app | Kết nối cơ sở dữ liệu ứng dụng |
| campusbite_test | Kết nối cơ sở dữ liệu kiểm thử |

Tài khoản ứng dụng chỉ được cấp các quyền:

- SELECT.
- INSERT.
- UPDATE.
- DELETE.

Không cấp quyền quản trị hoặc thay đổi cấu trúc cơ sở dữ liệu cho tài khoản ứng dụng trong quá trình vận hành thông thường.

Tài khoản kiểm thử được cấp quyền trên riêng database campusbite_c7_test để thực hiện Migration, Seeder và kiểm thử.

### 4.2. Tách biệt dữ liệu kiểm thử

Môi trường thực hiện C7 bổ sung:

- Database ứng dụng: campusbite_c7_bo_sung.
- Database kiểm thử: campusbite_c7_test.
- Máy chủ: 127.0.0.1.
- Cổng MariaDB: 3307.

Các thông tin trên là cấu hình của máy thực hiện C7. Thành viên khác có thể sử dụng cấu hình phù hợp với môi trường của mình.

SecurityTest kiểm tra tên database trước khi thực hiện các thao tác kiểm thử.

Các bài kiểm thử sử dụng Transaction để hoàn tác dữ liệu được tạo trong quá trình thực thi.

### 4.3. Sự cố môi trường cơ sở dữ liệu

Trong quá trình thực hiện C7 bổ sung, môi trường MariaDB cũ phát sinh lỗi lưu trữ và không thể sử dụng ổn định.

Dữ liệu cũ đã được sao lưu trước các thao tác phục hồi. Một môi trường MariaDB riêng được khởi tạo cho CampusBite trên cổng 3307.

Cơ sở dữ liệu CampusBite được xây dựng lại bằng Migration và Seeder từ mã nguồn hiện tại, không phải phục hồi toàn bộ dữ liệu cũ.

Bản sao lưu cũ chưa được xác nhận phục hồi đầy đủ.

## 5. Bảo mật chức năng tìm kiếm C6

Rà soát API:

    GET /api/mon-an/tim-kiem

Các nội dung được kiểm tra:

- Tìm kiếm từ khóa có dấu tiếng Việt.
- Tìm kiếm từ khóa không dấu.
- Tìm kiếm từ khóa chứa dấu nháy đơn.
- Xử lý ký tự phần trăm.
- Xử lý ký tự gạch dưới.
- Chuẩn hóa kiểu dữ liệu từ khóa.
- Kiểm tra khoảng giá.
- Kiểm tra kiểu sắp xếp.
- Chuẩn hóa số trang.
- Giới hạn tối đa 50 dòng trên mỗi trang.

Giữ nguyên chức năng và giao diện tìm kiếm C6 đã tích hợp.

## 6. Bảo mật upload hình ảnh

- Giới hạn quyền upload cho đối tượng được phép.
- Kiểm tra định dạng hình ảnh.
- Kiểm tra kích thước tệp.
- Giới hạn dung lượng tối đa 2 MB.
- Giới hạn kích thước ảnh theo cấu hình ứng dụng.
- Sử dụng tên tệp được tạo tự động.
- Lưu tệp ngoài thư mục public và cung cấp qua route phù hợp.

Kiểm thử thành công việc từ chối tệp văn bản và hình ảnh vượt giới hạn dung lượng.

## 7. Bảo mật nghiệp vụ

- Kiểm tra quyền sở hữu đơn hàng.
- Không cho người dùng xem đơn hàng của người khác.
- Danh sách đơn hàng chỉ chứa dữ liệu thuộc người dùng hiện tại.
- Kiểm tra số lượng món ăn hợp lệ.
- Tính giá dựa trên dữ liệu từ cơ sở dữ liệu.
- Không tin tưởng giá tiền do phía trình duyệt cung cấp.
- Kế thừa cơ chế Transaction và kiểm soát dữ liệu nghiệp vụ từ các chương trước.

## 8. Bảo mật GitHub

- Không đưa file .env thực tế lên GitHub.
- Không đưa mật khẩu cơ sở dữ liệu lên GitHub.
- Không đưa APP_KEY hoặc thông tin bí mật lên GitHub.
- Không đưa nhật ký bảo mật hoặc bản sao lưu cơ sở dữ liệu lên GitHub.
- Chỉ cung cấp cấu hình mẫu trong .env.example.
- Kiểm tra git status và git diff trước khi commit.
- Kiểm tra nội dung được theo dõi bởi Git.

Không lưu mật khẩu thật trong README hoặc phpunit.xml.

## 9. Danh sách mã nguồn liên quan

### Cấu hình

- .env.example
- phpunit.xml
- bootstrap/app.php
- config/session.php
- config/logging.php
- config/cors.php
- routes/web.php
- public/.htaccess

### Middleware

- app/Http/Middleware/QuanTriTrangMiddleware.php
- app/Http/Middleware/BaoMatHeaderMiddleware.php

### Service

- app/Services/AuthService.php

### JavaScript và CSS

- public/js/01-tien-ich.js
- public/js/03-chi-tiet.js
- public/js/09-tai-khoan-c5.js
- public/js/12-quan-tri-danh-muc-c6.js
- public/js/15-quan-tri-c7.js
- public/css/03-bo-cuc.css

### Giao diện

- resources/quan-tri/
- resources/khach-hang/
- resources/thanhvien/

### Kiểm thử và tài liệu

- tests/Feature/ExampleTest.php
- tests/Feature/SecurityTest.php
- README_C7.md
- SECURITY_CHECKLIST_C7.md

## 10. Kết quả kiểm thử tự động

### 10.1. Kết quả tổng hợp

Ngày thực hiện: 06/12/2026.

| Nhóm kiểm thử | Số lượng | Kết quả |
|---|---:|---|
| Unit Test | 1 | PASS |
| Feature Test cơ bản | 2 | PASS |
| Security Test ban đầu | 19 | PASS |
| Security Test phân quyền và HTTP | 8 | PASS |
| Security Test tìm kiếm C6 | 8 | PASS |
| Tổng cộng | 38 | PASS |

Kết quả thực thi:

    Tests: 38 passed (182 assertions)
    Duration: 12.77s

Tỷ lệ thành công: 100% trên bộ kiểm thử đã xây dựng.

Composer Audit: Không phát hiện cảnh báo lỗ hổng bảo mật tại thời điểm kiểm tra.

Kiểm tra cú pháp PHP: Không phát hiện lỗi.

### 10.2. Dữ liệu kiểm thử

- Migration: 7/7 thành công.
- Seeder: 5/5 thành công.
- Khung giờ nhận món mẫu: 112.
- Tài khoản mẫu: 6.
- Đơn hàng mẫu: 2.

### 10.3. Nội dung kiểm thử bảo mật

35 bài kiểm thử bảo mật bao gồm:

- Tách biệt cơ sở dữ liệu kiểm thử.
- Xác thực người dùng.
- Phân quyền Admin, Customer và Kitchen.
- Bảo vệ API và trang quản trị.
- Băm mật khẩu.
- Không trả về thông tin mật khẩu qua API.
- Hủy phiên đăng nhập.
- Kiểm tra dữ liệu đầu vào.
- Bảo vệ quyền sở hữu đơn hàng.
- Bảo mật upload.
- Kiểm tra giá tiền từ cơ sở dữ liệu.
- Giới hạn đăng nhập thất bại.
- HTTP Security Headers.
- Chính sách CORS.
- Bảo mật tìm kiếm, lọc, sắp xếp và phân trang.

## 11. Kết quả thực hiện yêu cầu C7 bổ sung

| STT | Yêu cầu | Kết quả |
|---|---|---|
| 1 | Bảo vệ toàn bộ trang quản trị từ phía máy chủ | Đạt |
| 2 | Chuyển khách chưa đăng nhập đến trang đăng nhập | Đạt |
| 3 | Từ chối Customer truy cập trang quản trị | Đạt |
| 4 | Kiểm soát quyền Admin bằng Middleware | Đạt |
| 5 | Chuyển Admin đến trang quản trị sau đăng nhập | Đạt |
| 6 | Ngăn truy cập trang quản trị sau đăng xuất | Đạt |
| 7 | Kiểm thử lại C7 sau khi tích hợp C6 | Đạt |

Hoàn thành 7/7 yêu cầu bổ sung.

## 12. Hướng dẫn tích hợp dành cho nhóm trưởng và C8

### 12.1. Cập nhật mã nguồn

Sau khi Pull Request của C7 bổ sung được merge vào main:

    git switch main
    git pull origin main
    cd laravel
    composer install

Không ghi đè file .env hiện tại nếu hệ thống đã được cấu hình.

Không tạo lại APP_KEY của hệ thống đang sử dụng nếu không có kế hoạch chuyển đổi phù hợp.

### 12.2. Cập nhật cấu hình bảo mật

Bổ sung hoặc điều chỉnh các giá trị sau trong file .env:

    APP_DEBUG=false
    SESSION_LIFETIME=30
    SESSION_ENCRYPT=true
    SESSION_HTTP_ONLY=true
    SESSION_SAME_SITE=lax
    SESSION_SECURE_COOKIE=false
    SESSION_EXPIRE_ON_CLOSE=false

Khi triển khai HTTPS:

    SESSION_SECURE_COOKIE=true

Sau khi cập nhật cấu hình:

    php artisan config:clear

Kiểm tra thông tin kết nối cơ sở dữ liệu theo môi trường thực tế.

### 12.3. Khởi động ứng dụng

Đối với môi trường phát triển:

    php artisan serve

Truy cập:

    http://127.0.0.1:8000/index.html

Đối với Apache, phải cấu hình DocumentRoot trỏ đến thư mục laravel/public.

### 12.4. Chuẩn bị cơ sở dữ liệu kiểm thử

Sử dụng cơ sở dữ liệu riêng có tên:

    campusbite_c7_test

Tạo tài khoản kiểm thử riêng, chỉ cấp quyền trên database kiểm thử.

Kiểm tra các thông số DB_HOST, DB_PORT, DB_DATABASE và DB_USERNAME trong phpunit.xml.

Nếu sử dụng cổng MariaDB hoặc tên tài khoản khác, điều chỉnh cấu hình kiểm thử phù hợp với môi trường cá nhân.

Không ghi mật khẩu thật vào phpunit.xml.

### 12.5. Thiết lập môi trường kiểm thử trên PowerShell

Ví dụ cấu hình trên máy thực hiện C7:

    $env:APP_ENV = "testing"
    $env:DB_CONNECTION = "mysql"
    $env:DB_HOST = "127.0.0.1"
    $env:DB_PORT = "3307"
    $env:DB_DATABASE = "campusbite_c7_test"
    $env:DB_USERNAME = "campusbite_test"
    $env:DB_URL = ""

Nhập mật khẩu kiểm thử:

    $env:DB_PASSWORD = [System.Net.NetworkCredential]::new("", (Read-Host "Nhap mat khau kiem thu" -AsSecureString)).Password

Xóa cache cấu hình:

    php artisan config:clear

Kiểm tra kết nối:

    php artisan tinker --env=testing --execute="dump(app()->environment()); dump(\Illuminate\Support\Facades\DB::selectOne('SELECT DATABASE() AS db_name, CURRENT_USER() AS db_user, @@port AS db_port'));"

Chỉ tiếp tục khi xác nhận đúng môi trường testing, đúng tài khoản và đúng database kiểm thử.

### 12.6. Migration và Seeder

Đối với cơ sở dữ liệu kiểm thử mới:

    php artisan migrate --env=testing
    php artisan db:seed --env=testing

Không thực hiện các thao tác xóa hoặc khởi tạo lại dữ liệu trên database ứng dụng đang sử dụng.

### 12.7. Chạy kiểm thử

    php artisan test
    composer audit

Kết quả tham chiếu của C7:

    38 passed (182 assertions)

### 12.8. Thoát môi trường kiểm thử

Sau khi kiểm thử hoàn thành, xóa các biến môi trường tạm thời:

    $bienKiemThu = @(
        "APP_ENV",
        "DB_CONNECTION",
        "DB_HOST",
        "DB_PORT",
        "DB_DATABASE",
        "DB_USERNAME",
        "DB_PASSWORD",
        "DB_URL"
    )

    foreach ($bien in $bienKiemThu) {
        Remove-Item "Env:$bien" -ErrorAction SilentlyContinue
    }

    php artisan config:clear

Kiểm tra lại cơ sở dữ liệu ứng dụng trước khi tiếp tục phát triển.

## 13. Checklist và đánh giá rủi ro

Tài liệu đánh giá rủi ro và danh sách kiểm tra bảo mật được trình bày tại:

    SECURITY_CHECKLIST_C7.md

Tài liệu này được sử dụng để theo dõi các biện pháp đã triển khai, kết quả kiểm thử và những nội dung cần tiếp tục hoàn thiện.

## 14. Lưu ý khi triển khai

- Không vô hiệu hóa Middleware CSRF.
- Không loại bỏ Middleware xác thực và phân quyền.
- Không đưa mã nguồn quản trị trở lại thư mục public.
- Không sử dụng tài khoản root để vận hành website.
- Không sử dụng chung cơ sở dữ liệu ứng dụng và kiểm thử.
- Thay các mật khẩu đã bị tiết lộ trước khi bàn giao hoặc triển khai.
- Sử dụng HTTPS trong môi trường triển khai thực tế.
- Kiểm tra quyền truy cập tệp và nhật ký.
- Kiểm tra bảo mật khi bổ sung chức năng mới.
- Tiếp tục cập nhật các thư viện khi có cảnh báo bảo mật.

## 15. Phạm vi và giới hạn

Kết quả 38/38 bài kiểm thử thành công xác nhận các trường hợp được xây dựng trong bộ kiểm thử đều đạt yêu cầu tại thời điểm thực hiện.

Kết quả này không đồng nghĩa hệ thống hoàn toàn không có lỗ hổng bảo mật.

Kiểm thử SQL Injection và XSS được thực hiện trong phạm vi cơ bản của đồ án.

Kiểm thử CSRF và bảo vệ tệp trên Apache được thực hiện riêng bằng kiểm thử thủ công.

Môi trường hiện tại sử dụng HTTP nội bộ. Việc kiểm thử HTTPS, chứng chỉ TLS và HSTS trên môi trường triển khai thực tế cần được thực hiện bổ sung.

Các thông tin xác thực đã bị tiết lộ trong quá trình cấu hình cần được thay đổi trước khi bàn giao.

Cần tiếp tục đánh giá bảo mật khi tích hợp các chức năng mới của C8 và triển khai hệ thống.

## 16. Kết luận

Chương 7 đã triển khai các biện pháp bảo mật theo phạm vi đồ án CampusBite, bao gồm bảo vệ dữ liệu, xác thực, phân quyền, Session, Cookie, CSRF, XSS, SQL Injection, HTTP Security Headers, CORS, giới hạn đăng nhập, nhật ký bảo mật và bảo vệ tệp nội bộ.

Các yêu cầu bổ sung về bảo vệ trang quản trị đã được thực hiện và kiểm thử thành công.

Sau khi tích hợp C6, hệ thống vượt qua toàn bộ 38 bài kiểm thử tự động với 182 assertions.

Kết quả là cơ sở để nhóm tiếp tục tích hợp, hoàn thiện và triển khai hệ thống CampusBite trong các giai đoạn tiếp theo.
