# LTW03 – CampusBite

Đồ án cuối kỳ học phần Thiết kế và Lập trình Web, HK1 2026–2027.
CampusBite hỗ trợ đặt món trực tuyến cho căng tin/quán ăn trong khuôn viên trường, lựa chọn khung giờ và theo dõi đơn hàng; nhân viên bếp xử lý đơn và quản trị viên quản lý dữ liệu.

**Thông điệp:** Đặt món dễ dàng - Nhận món đúng giờ.

- Website HTTPS: https://campusbite.alwaysdata.net/
- Repository: https://github.com/BaoHan210/LTW03-DoAnCuoiKy
- Mã nguồn triển khai ghi nhận ngày 12/12/2026: `557184f`.
- Mốc đối chiếu tài liệu HS02: `93775b5` (PR #19, bổ sung minh chứng hosting).
- Commit hồ sơ sẽ xác định sau khi merge PR tài liệu; commit nộp cuối và URL video YouTube sẽ cập nhật khi hoàn tất hồ sơ.

## Thành viên nhóm

| STT | Họ và tên | Vai trò |
|---|---|---|
| 1 | Phan Thị Bảo Hân | Nhóm trưởng |
| 2 | Nguyễn Thị Ngọc Bình | Thành viên |
| 3 | Lê Thị A Na | Thành viên |
| 4 | Nguyễn Thị Trinh | Thành viên |

Bảng phân công đầy đủ, tỷ lệ đóng góp và chữ ký xác nhận sẽ được nhóm thống nhất trong báo cáo cuối kỳ.

## Chức năng

- Khách truy cập: xem thực đơn, tìm kiếm, lọc, chi tiết món, giỏ hàng, đăng ký và đăng nhập.
- Khách hàng: chọn tùy chọn món, số lượng, ghi chú, đặt hàng theo khung giờ, theo dõi và hủy đơn đủ điều kiện, nhận QR cho đơn nhận tại quầy.
- Nhà bếp: hàng đợi cập nhật mỗi 4 giây, cập nhật trạng thái, xác nhận thu tiền mặt, tra cứu QR và giao món. Có chế độ xử lý thủ công không cần JavaScript.
- Quản trị: danh mục, món ăn, tùy chọn, tài khoản, khung giờ, tra cứu đơn và thanh toán, thống kê.
- Bản triển khai chỉ thanh toán tiền mặt; QR là mã nhận món, không phải mã thanh toán. MoMo chưa kích hoạt.

## Công nghệ và cấu trúc

PHP, Laravel 12.77.0, Blade/MVC, MySQL/MariaDB, HTML5, CSS3, Bootstrap Grid, JavaScript, Fetch API, Chart.js, Endroid QR Code và html5-qrcode. Hosting Alwaysdata Free, PHP 8.5, MariaDB 11.8 theo tài liệu triển khai.

| Đường dẫn | Nội dung |
|---|---|
| `laravel/` | Ứng dụng Laravel hiện hành, backend và giao diện Blade |
| `laravel/public/` | DocumentRoot trên hosting |
| `laravel/database/` | Migration, Seeder, schema và ERD |
| `laravel/docs/wireframes/` | 12 wireframe tái dựng |
| `laravel/docs/design/` | Use Case, Sitemap đối chiếu mã nguồn cuối |
| `docs/testing/` | Báo cáo kiểm thử C7 và tổng hợp kết quả bản cuối |
| `evidence/` | Minh chứng triển khai, kiểm thử hosting |
| `kiemtra/` | Minh chứng kiểm thử các giai đoạn trước |
| Các file HTML ở gốc | Bản giao diện tĩnh từ giai đoạn học trước; không thay thế ứng dụng Laravel |

## Hướng dẫn chạy và tài liệu

- Truy cập website HTTPS để dùng bản triển khai (không cần bật XAMPP trên máy người xem).
- Chạy cục bộ bằng hướng dẫn trong [README Laravel](laravel/README.md), dùng database demo riêng và `.env` riêng; không mở `index.html` ở gốc để kiểm thử nghiệp vụ bản cuối.
- [Thiết kế hệ thống](laravel/docs/design/README.md) · [Tổng hợp kiểm thử](docs/testing/Final_KetQua.md) · [Triển khai hosting](evidence/hosting-trinh/README.md) · [Kiểm thử C8](evidence/c8-ana/README.md).
- Không công khai mật khẩu, APP_KEY, thông tin kết nối, cookie hoặc mã QR còn hiệu lực. Tài khoản demo cung cấp riêng cho giảng viên.

## Tiến độ và nghiệm thu

| Giai đoạn | Kết quả ghi nhận |
|---|---|
| C2–C4 | Cấu trúc HTML, CSS, tương tác JavaScript và Fetch đã thực hiện |
| C5–C6 | Backend Laravel và cơ sở dữ liệu đã tích hợp |
| C7 | Bảo mật, phân quyền và kiểm thử đã thực hiện |
| C8 | Triển khai Alwaysdata; A Na báo cáo 11/11 mục kiểm thử hosting đạt ngày 12/12/2026 |
| HS01 | Đã tập hợp tài liệu và minh chứng hiện có; giới hạn nguồn ghi trong tài liệu |
| HS02 trở đi | Hoàn thiện GitHub, báo cáo Word/PDF, slide, video và vấn đáp |

Regression cuối: 263/263 tests, 1.885 assertions, 18,630 giây, exit code 0. W3C bản rà soát cuối: 11 HTML, 0 lỗi. C8: 11/11 theo báo cáo của thành viên; 15 ảnh minh họa, không thay thế checklist gốc. Các kết quả là số liệu tại thời điểm kiểm thử, không khẳng định hệ thống không còn bất kỳ lỗi hay lỗ hổng nào.
