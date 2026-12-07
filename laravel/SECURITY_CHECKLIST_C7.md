
# SECURITY CHECKLIST – CAMPUSBITE

## 1. Thông tin chung

- Đề tài: LTW03 – Website đặt món ăn CampusBite.
- Nội dung: Chương 7 – Bảo mật hệ thống.
- Thành viên thực hiện: Na.
- Nhánh phát triển: chuong7-bo-sung.
- Môi trường: PHP, Laravel, MariaDB, Apache.
- Phạm vi: Kiểm tra và bổ sung bảo mật sau khi tích hợp chương 5 và chương 6.

## 2. Mục tiêu bảo mật

- Bảo vệ thông tin tài khoản người dùng.
- Ngăn chặn truy cập trái phép vào khu vực quản trị.
- Hạn chế các rủi ro SQL Injection, XSS và CSRF.
- Bảo vệ phiên đăng nhập và Cookie.
- Giới hạn quyền truy cập cơ sở dữ liệu.
- Bảo vệ các tệp cấu hình và dữ liệu nội bộ.
- Kiểm tra tính an toàn của các chức năng sau khi tích hợp.

## 3. Bảng đánh giá rủi ro

| Mã | Rủi ro | Mức độ | Biện pháp bảo vệ | Trạng thái |
|---|---|---|---|---|
| RR01 | SQL Injection | Cao | Eloquent và tham số ràng buộc | Đạt trong phạm vi kiểm tra |
| RR02 | XSS | Cao | Mã hóa HTML và CSP | Đã kiểm thử |
| RR03 | CSRF | Cao | CSRF Token | Đã kiểm thử |
| RR04 | Truy cập trái phép trang quản trị | Cao | Middleware phân quyền | Đạt |
| RR05 | Dò mật khẩu | Cao | Giới hạn số lần đăng nhập | Đạt |
| RR06 | Đánh cắp phiên đăng nhập | Cao | HttpOnly, SameSite, mã hóa Session | Đã cấu hình |
| RR07 | Phiên đăng nhập tồn tại quá lâu | Trung bình | Giới hạn thời gian phiên | Đạt |
| RR08 | Truy cập sau đăng xuất | Cao | Hủy phiên đăng nhập | Đạt |
| RR09 | Lộ tệp cấu hình | Cao | Gitignore, DocumentRoot, htaccess | Đã kiểm thử |
| RR10 | Clickjacking | Trung bình | X-Frame-Options và CSP | Đã cấu hình |
| RR11 | Quyền CSDL quá mức | Cao | Tài khoản ứng dụng quyền tối thiểu | Đạt |
| RR12 | Lộ thông tin xác thực CSDL | Cao | Biến môi trường và thay đổi mật khẩu | Cần hoàn thiện |
| RR13 | Truy cập đơn hàng người khác | Cao | Kiểm tra quyền sở hữu | Đạt kiểm thử hồi quy |
| RR14 | Upload tệp không hợp lệ | Cao | Kiểm tra định dạng và kích thước | Đạt kiểm thử hồi quy |
| RR15 | Thay đổi giá từ phía khách hàng | Cao | Tính toán giá tại Server | Đạt kiểm thử hồi quy |

## 4. Checklist xác thực và phân quyền

- [x] Kiểm tra trạng thái đăng nhập.
- [x] Chuyển khách chưa đăng nhập về trang đăng nhập.
- [x] Từ chối khách hàng truy cập khu vực quản trị.
- [x] Chỉ cho phép Admin truy cập trang quản trị.
- [x] Bảo vệ toàn bộ 9 trang quản trị.
- [x] Chuyển Admin đến trang quản trị sau đăng nhập.
- [x] Chuyển khách hàng đến trang thực đơn sau đăng nhập.
- [x] Bổ sung chức năng đăng xuất trong khu vực quản trị.
- [x] Kiểm tra truy cập trang quản trị sau đăng xuất.
- [x] Giới hạn số lần đăng nhập thất bại.
- [x] Ghi nhật ký đăng nhập thất bại.

## 5. Checklist Session và Cookie

- [x] Thiết lập thời gian Session là 30 phút.
- [x] Mã hóa dữ liệu Session.
- [x] Bật thuộc tính HttpOnly.
- [x] Thiết lập SameSite=Lax.
- [x] Tạo lại Session ID sau khi đăng nhập.
- [x] Hủy Session khi đăng xuất.
- [x] Tạo lại CSRF Token sau đăng xuất.
- [x] Không sử dụng chức năng ghi nhớ đăng nhập.
- [x] Kiểm thử phiên đăng nhập hết hạn.
- [ ] Bật Secure Cookie khi triển khai HTTPS thực tế.

## 6. Checklist CSRF và bảo mật HTTP

- [x] Sử dụng cơ chế CSRF của Laravel.
- [x] Kiểm tra yêu cầu thiếu CSRF Token.
- [x] Từ chối phương thức HTTP không phù hợp.
- [x] Cấu hình Content-Security-Policy.
- [x] Cấu hình X-Frame-Options.
- [x] Cấu hình X-Content-Type-Options.
- [x] Cấu hình Referrer-Policy.
- [x] Cấu hình Permissions-Policy.
- [x] Giới hạn truy cập khác nguồn.
- [x] Kiểm tra hoạt động giao diện sau khi áp dụng CSP.
- [ ] Kiểm thử HTTPS và HSTS trên môi trường triển khai.

## 7. Checklist bảo mật cơ sở dữ liệu

- [x] Tách cơ sở dữ liệu ứng dụng và kiểm thử.
- [x] Tạo tài khoản campusbite_app riêng.
- [x] Cấp quyền SELECT, INSERT, UPDATE, DELETE.
- [x] Không cấp quyền CREATE cho tài khoản ứng dụng.
- [x] Không cấp quyền DROP cho tài khoản ứng dụng.
- [x] Không cấp quyền ALTER cho tài khoản ứng dụng.
- [x] Không cấp quyền GRANT cho tài khoản ứng dụng.
- [x] Kiểm thử truy vấn dữ liệu bằng tài khoản ứng dụng.
- [x] Kiểm thử từ chối quyền tạo bảng.
- [x] Kết nối Laravel bằng tài khoản ứng dụng.
- [x] Tạo tài khoản campusbite_test riêng.
- [x] Giới hạn tài khoản kiểm thử trong CSDL kiểm thử.
- [x] Cập nhật cấu hình kiểm thử sang cổng MariaDB mới.
- [x] Xác nhận lại mật khẩu tài khoản quản trị.
- [x] Xác nhận đăng nhập tài khoản kiểm thử.
- [x] Thay đổi mật khẩu ứng dụng đã bị lộ.
- [x] Đổi mật khẩu kiểm thử và sử dụng biến môi trường tạm thời.

## 8. Checklist bảo mật tệp và Git

- [x] Không đưa file .env vào Git.
- [x] Kiểm tra lịch sử Git hiện có đối với file .env.
- [x] Kiểm tra danh sách tệp nhạy cảm được Git theo dõi.
- [x] Sử dụng .env.example làm tệp cấu hình mẫu.
- [x] Tắt APP_DEBUG trong cấu hình mẫu.
- [x] Kiểm tra định dạng mã nguồn bằng Git.
- [x] Sử dụng thư mục public làm DocumentRoot.
- [x] Tắt liệt kê thư mục trên VirtualHost kiểm thử.
- [x] Kiểm tra truy cập trái phép tệp cấu hình.
- [x] Bảo vệ tệp nhật ký và mã nguồn nội bộ.
- [x] Rà soát lần cuối nội dung commit trước khi Push.

## 9. Checklist bảo mật chức năng tìm kiếm C6

- [x] Kiểm tra mã nguồn ThucDonService.
- [x] Kiểm tra mã nguồn ThucDonController.
- [x] Sử dụng tham số ràng buộc trong whereRaw.
- [x] Xử lý ký tự đặc biệt trong LIKE.
- [x] Giới hạn từ khóa tối đa 150 ký tự.
- [x] Kiểm tra kiểu dữ liệu đầu vào.
- [x] Chuẩn hóa tham số khoảng giá.
- [x] Kiểm tra khoảng giá không hợp lệ.
- [x] Giới hạn các kiểu sắp xếp được phép.
- [x] Giới hạn tối đa 50 món mỗi trang.
- [x] Kiểm tra cú pháp PHP.
- [x] Kiểm thử tìm kiếm tiếng Việt có dấu.
- [x] Kiểm thử tìm kiếm tiếng Việt không dấu.
- [x] Kiểm thử từ khóa viết hoa.
- [x] Kiểm thử từ khóa chứa dấu nháy đơn.
- [x] Kiểm thử ký tự phần trăm.
- [x] Kiểm thử ký tự gạch dưới.
- [x] Kiểm thử xóa từ khóa tìm kiếm.
- [x] Kiểm thử bộ lọc danh mục.
- [x] Kiểm thử sắp xếp theo giá.
- [x] Kiểm thử lọc theo khoảng giá.
- [x] Kiểm thử phân trang.
- [x] Kiểm thử chức năng đặt lại bộ lọc.

## 10. Checklist nhật ký bảo mật

- [x] Tạo kênh nhật ký bảo mật riêng.
- [x] Ghi nhận đăng nhập thất bại.
- [x] Ghi nhận vượt giới hạn đăng nhập.
- [x] Ghi nhận truy cập trái phép.
- [x] Ghi nhận yêu cầu CSRF không hợp lệ.
- [x] Không chủ động ghi mật khẩu vào nhật ký bảo mật.
- [x] Ngăn truy cập trực tiếp tệp nhật ký qua HTTP.
- [x] Rà soát sơ bộ nhật ký theo các từ khóa nhạy cảm.

## 11. Checklist kiểm thử hồi quy

- [x] Kiểm thử đăng ký tài khoản.
- [x] Kiểm thử đăng nhập và đăng xuất.
- [x] Kiểm thử phân quyền khách hàng.
- [x] Kiểm thử phân quyền quản trị viên.
- [x] Kiểm thử phân quyền nhân viên bếp.
- [x] Kiểm thử quyền sở hữu đơn hàng.
- [x] Kiểm thử giỏ hàng và đặt hàng.
- [x] Kiểm thử tính giá tại Server.
- [x] Kiểm thử dữ liệu đầu vào không hợp lệ.
- [x] Kiểm thử upload tệp.
- [x] Chạy toàn bộ kiểm thử tự động.
- [x] Kiểm tra thư viện bằng Composer Audit.
- [x] Tổng hợp kết quả sau khi tích hợp C6.

### 11.1. Kết quả kiểm thử ngày 06/12/2026

| Nhóm kiểm thử | Số lượng | Kết quả |
|---|---:|---|
| Unit Test | 1 | PASS |
| Feature Test cơ bản | 2 | PASS |
| Security Test ban đầu | 19 | PASS |
| Security Test phân quyền và HTTP | 8 | PASS |
| Security Test tìm kiếm C6 | 8 | PASS |
| Tổng cộng | 38 | PASS |

- Tổng số assertions: 182.
- Thời gian thực thi: 12,77 giây.
- Tỷ lệ thành công: 100% trên bộ kiểm thử.
- Số bài kiểm thử thất bại: 0.
- Composer Audit: Không phát hiện cảnh báo lỗ hổng.
- Kiểm tra cú pháp PHP: Không phát hiện lỗi.
- Migration: 7/7 thành công.
- Seeder: 5/5 thành công.
- Xác nhận sử dụng database campusbite_c7_test.
- Xác nhận sử dụng tài khoản campusbite_test.
- Đã xóa biến môi trường kiểm thử sau khi hoàn thành.
- Laravel đã trở về database ứng dụng.
- CSDL ứng dụng vẫn có 6 tài khoản.

## 12. Sự cố môi trường cơ sở dữ liệu

Trong quá trình thực hiện, MariaDB thuộc XAMPP gặp sự cố liên quan đến Aria và InnoDB.

Dữ liệu cũ đã được sao lưu. Môi trường MariaDB độc lập được khởi tạo trên cổng 3307 để tiếp tục phát triển và kiểm thử CampusBite.

Dữ liệu mẫu được tạo lại bằng Migration và Seeder:

- 7 Migration thực hiện thành công.
- 5 Seeder thực hiện thành công.
- 6 tài khoản mẫu.
- 30 món ăn.
- 29 món đang hiển thị trên thực đơn.
- 112 khung giờ nhận món.
- 2 đơn hàng mẫu.

Môi trường mới sử dụng dữ liệu kiểm thử được tái tạo, không phải dữ liệu cũ đã được phục hồi.

Việc phục hồi các cơ sở dữ liệu cũ cần được thực hiện riêng, không thuộc kết quả hoàn thành bảo mật C7.

## 13. Kết luận

Các biện pháp bảo mật chính đã được bổ sung và kiểm tra trên môi trường phát triển cục bộ.

Hệ thống đã áp dụng cơ chế xác thực, phân quyền, bảo vệ phiên đăng nhập, chống CSRF, hạn chế XSS, kiểm soát truy vấn cơ sở dữ liệu và bảo vệ các tệp nội bộ.

Chức năng tìm kiếm, lọc, sắp xếp và phân trang của chương 6 đã được kiểm tra mà không cần thay đổi mã nguồn.

Các mục chưa đánh dấu cần được hoàn thiện và kiểm thử trước khi bàn giao. Kết quả hiện tại không đồng nghĩa với việc hệ thống đã loại bỏ toàn bộ lỗ hổng bảo mật.
