# CHƯƠNG 7 – BẢO MẬT WEBSITE CAMPUSBITE

## 1. Thông tin thực hiện

- Đề tài: LTW03 – CampusBite.
- Thành viên thực hiện: Lê Thị A Na.
- Nhiệm vụ: Bảo mật hệ thống website.
- Nhánh Git: chuong7-security.

## 2. Nội dung đã thực hiện

- Rà soát 41 API, 9 Service và 10 Form Request.
- Rà soát các biện pháp bảo mật đã triển khai trong C5 và C6.
- Kiểm tra bảo vệ file .env và thông tin cấu hình.
- Rà soát phòng chống SQL Injection bằng Eloquent và Query Builder.
- Cải thiện hàm mã hóa ký tự HTML.
- Sử dụng DOM an toàn khi hiển thị nhóm tùy chọn món ăn.
- Kiểm tra cơ chế bảo vệ CSRF.
- Kiểm tra xác thực, phân quyền và quyền sở hữu đơn hàng.
- Bổ sung mã hóa Session và cấu hình Cookie.
- Kiểm tra bảo mật upload hình ảnh.
- Kiểm tra tính toàn vẹn dữ liệu nghiệp vụ.
- Tắt APP_DEBUG để hạn chế tiết lộ thông tin lỗi.
- Xây dựng bộ kiểm thử bảo mật tự động.

## 3. Danh sách file thay đổi

- .env.example
- phpunit.xml
- public/js/01-tien-ich.js
- public/js/03-chi-tiet.js
- tests/Feature/SecurityTest.php
- README_C7.md

## 4. Kết quả kiểm thử

- Kiểm thử bảo mật C7: 19/19 PASS.
- Kiểm thử tổng hợp: 21/21 PASS.
- Tổng số assertions: 86.
- Thời gian kiểm thử tổng hợp: 3,10 giây.
- Composer audit: Không phát hiện cảnh báo lỗ hổng bảo mật đã biết.
- Kiểm thử CSRF: HTTP 419 khi thiếu token.
- Kiểm thử phân quyền: HTTP 403 khi khách hàng truy cập API quản trị.
- Kiểm thử XSS: Nội dung HTML trong ghi chú được hiển thị dưới dạng văn bản.
- Kiểm thử truy vấn: Xử lý đúng từ khóa chứa dấu nháy đơn.

## 5. Hướng dẫn thành viên C8

Sau khi tích hợp mã nguồn C7, cần cập nhật các cấu hình sau vào file .env hiện có:

```ini
APP_DEBUG=false
SESSION_ENCRYPT=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax
SESSION_SECURE_COOKIE=false
SESSION_EXPIRE_ON_CLOSE=false
```

Không ghi đè APP_KEY và thông tin kết nối cơ sở dữ liệu hiện tại.

Khi triển khai trên HTTPS, chuyển SESSION_SECURE_COOKIE thành true.

Sau khi cập nhật cấu hình, chạy:

```bash
php artisan config:clear
```

Người dùng có thể cần đăng nhập lại sau khi thay đổi cấu hình mã hóa Session.

## 6. Hướng dẫn chạy kiểm thử

Tạo cơ sở dữ liệu riêng có tên campusbite_c7_test.

Cấu hình phpunit.xml hiện sử dụng MySQL cục bộ, cổng 3306, tài khoản root với mật khẩu trống. Điều chỉnh thông tin kết nối kiểm thử phù hợp với máy cá nhân, không đưa mật khẩu thật lên GitHub.

Khởi tạo Migration và Seeder trên database kiểm thử sau khi xác nhận đúng tên database.

Chạy kiểm thử:

```bash
php artisan test
composer audit
```

Tuyệt đối không chạy các thao tác khởi tạo lại dữ liệu trên database chính đang sử dụng.

## 7. Lưu ý khi tích hợp

- Không đưa file .env thật, mật khẩu hoặc khóa bí mật lên GitHub.
- Không vô hiệu hóa CSRF Middleware.
- Không loại bỏ các Middleware phân quyền.
- Tiếp tục sử dụng Eloquent và Query Builder.
- Ưu tiên textContent và tạo phần tử DOM khi hiển thị dữ liệu động.
- Các chức năng mới của C8 cần được rà soát và kiểm thử bảo mật bổ sung.

## 8. Phạm vi và giới hạn

Kết quả kiểm thử xác nhận các trường hợp đã triển khai và kiểm tra trong môi trường localhost. Đây chưa phải cuộc kiểm toán bảo mật toàn diện.

Kiểm thử SQL Injection và XSS hiện ở mức cơ bản. Cần tiếp tục đánh giá bảo mật khi tích hợp các chức năng mới và triển khai trên môi trường thực tế.