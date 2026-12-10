# LTW03 – CampusBite

## 1. Giới thiệu đề tài

CampusBite là hệ thống website đặt món ăn trực tuyến dành cho môi trường trường học, hỗ trợ khách hàng lựa chọn món ăn, đặt trước khung giờ nhận món và theo dõi tiến trình xử lý đơn hàng.

Hệ thống kết nối khách hàng, nhân viên nhà bếp và quản trị viên trên cùng một nền tảng nhằm hỗ trợ quản lý thực đơn, hạn chế tình trạng quá tải và nâng cao hiệu quả phục vụ.

**Thông điệp: Đặt món dễ dàng – Nhận món đúng giờ.**

- Học phần: Thiết kế và Lập trình Web.
- Mã đề tài: LTW03.
- Học kỳ I, năm học 2026–2027.
- Mục đích: Đồ án học tập.

## 2. Thành viên nhóm

| STT | Họ và tên | Nhiệm vụ chính |
|---|---|---|
| 1 | Phan Thị Bảo Hân | Nhóm trưởng, tích hợp, kiểm thử và triển khai |
| 2 | Nguyễn Thị Ngọc Bình | Cơ sở dữ liệu, CRUD và truy xuất dữ liệu C6 |
| 3 | Lê Thị A Na | Bảo mật và kiểm thử C7 |
| 4 | Nguyễn Thị Trinh | Xử lý phía máy chủ và nghiệp vụ C5 |

Phân công chi tiết và tỷ lệ đóng góp chính thức được trình bày trong báo cáo cuối kỳ sau khi các thành viên thống nhất.

## 3. Công nghệ sử dụng

| Thành phần | Công nghệ |
|---|---|
| Giao diện | HTML5, CSS3, Bootstrap 5 |
| Tương tác | JavaScript, DOM, Fetch API |
| Backend | PHP 8.2+, Laravel 12 |
| Template Engine | Blade |
| Cơ sở dữ liệu | MySQL/MariaDB |
| ORM | Eloquent ORM |
| Biểu đồ | Chart.js 4.6.3 |
| Quản lý thư viện | Composer, NPM |
| Kiểm thử | PHPUnit, Playwright |
| Đánh giá giao diện | W3C Nu HTML Checker, Lighthouse |
| Quản lý mã nguồn | Git, GitHub |

## 4. Chức năng hệ thống

### 4.1. Khách hàng

- Đăng ký, đăng nhập, đăng xuất và đổi mật khẩu.
- Xem thực đơn và chi tiết món ăn.
- Tìm kiếm tiếng Việt có dấu và không dấu.
- Lọc danh mục, khoảng giá, sắp xếp và phân trang.
- Lựa chọn các tùy chọn đi kèm món ăn.
- Thêm, cập nhật và xóa món trong giỏ hàng.
- Chọn khung giờ nhận món.
- Nhận tại quầy hoặc giao trong khuôn viên.
- Đặt hàng và thanh toán tiền mặt.
- Theo dõi trạng thái đơn hàng.
- Hủy đơn khi đáp ứng điều kiện nghiệp vụ.

### 4.2. Nhân viên nhà bếp

- Xem danh sách đơn hàng đủ điều kiện xử lý.
- Xem món ăn, số lượng, tùy chọn và ghi chú.
- Theo dõi khung giờ nhận món.
- Cập nhật trạng thái chế biến.
- Xác nhận thu tiền mặt.
- Hoàn tất giao món.
- Tự động cập nhật danh sách bằng Polling.

### 4.3. Quản trị viên

- Quản lý danh mục và món ăn.
- Quản lý nhóm tùy chọn và lựa chọn.
- Upload hình ảnh món ăn.
- Quản lý tài khoản và phân quyền.
- Khóa và mở khóa tài khoản.
- Quản lý khung giờ nhận món.
- Tạo khung giờ hàng loạt trong 7 ngày.
- Theo dõi đơn hàng và giao dịch.
- Xem Dashboard và báo cáo thống kê.
- Thống kê doanh thu, món bán chạy, khung giờ cao điểm và thời gian chờ.

## 5. Kiến trúc hệ thống

Ứng dụng sử dụng kiến trúc MVC kết hợp Service Layer.

```text
Browser
   |
Routes / Middleware
   |
Controller / Form Request
   |
Service Layer
   |
Eloquent Model / Query Builder
   |
MySQL / MariaDB
```

Blade đảm nhiệm kết xuất giao diện phía máy chủ.

JavaScript và Fetch API bổ sung các tương tác động.

Các nghiệp vụ chính được tổ chức trong Service để giảm phụ thuộc giữa giao diện, Controller và cơ sở dữ liệu.

## 6. Cơ sở dữ liệu

Hệ thống có 13 bảng nghiệp vụ:

1. vai_tro
2. nguoi_dung
3. danh_muc
4. mon
5. nhom_tuy_chon
6. tuy_chon
7. mon_nhom_tuy_chon
8. suat_nhan
9. don_hang
10. chi_tiet_don
11. chi_tiet_tuy_chon
12. lich_su_trang_thai
13. thanh_toan

Ngoài ra có các bảng hệ thống phục vụ Laravel.

Cơ sở dữ liệu sử dụng khóa chính, khóa ngoại, UNIQUE, CHECK, index và Transaction để bảo đảm tính toàn vẹn dữ liệu.

## 7. Cấu trúc mã nguồn

```text
LTW03/
├── README.md
├── images/
├── kiemtra/
├── laravel/
│   ├── app/
│   │   ├── Http/
│   │   ├── Models/
│   │   └── Services/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   │   ├── migrations/
│   │   └── seeders/
│   ├── public/
│   │   ├── css/
│   │   ├── js/
│   │   ├── images/
│   │   └── vendor/
│   ├── resources/
│   ├── routes/
│   ├── scripts/
│   ├── storage/
│   ├── tests/
│   ├── .env.example
│   ├── artisan
│   ├── composer.json
│   ├── composer.lock
│   └── api.http
└── Các tài nguyên của những chương trước
```

Thư mục laravel là ứng dụng tích hợp chính.

Các trang HTML tĩnh ở thư mục gốc là tài nguyên của giai đoạn phát triển trước, không phải bản ứng dụng hoàn chỉnh để vận hành nghiệp vụ.

## 8. Cài đặt và sử dụng

Xem hướng dẫn chi tiết tại:

- [Hướng dẫn kỹ thuật CampusBite](laravel/README.md).
- [Tài liệu cơ sở dữ liệu C6](laravel/README_C6.md).
- [Tài liệu bảo mật C7](laravel/README_C7.md).
- [Checklist bảo mật](laravel/SECURITY_CHECKLIST_C7.md).
- [Tài liệu API](laravel/api.http).

## 9. Bảo mật hệ thống

- Băm mật khẩu trước khi lưu.
- Phân quyền từ phía máy chủ.
- Kiểm tra quyền sở hữu đơn hàng.
- Bảo vệ CSRF.
- Hạn chế SQL Injection và XSS.
- Kiểm tra dữ liệu đầu vào.
- Kiểm tra định dạng và kích thước ảnh upload.
- Quản lý vòng đời Session.
- Thu hồi phiên khi mật khẩu, quyền hoặc trạng thái tài khoản thay đổi.
- Giới hạn yêu cầu đăng nhập.
- HTTP Security Headers và CSP.
- Tách biệt cơ sở dữ liệu ứng dụng và kiểm thử.
- Không lưu thông tin bí mật trong GitHub.

## 10. Kết quả kiểm thử

Kết quả tham chiếu ngày 10/12/2026:

| Phạm vi | Kết quả |
|---|---|
| Main sau HT07 | 233 tests, 1713 assertions |
| Nhánh Hosting, commit 835b4aa | 233 tests, 1713 assertions |
| Nhánh HT08, commit 23ee466 | 296 tests, 1911 assertions |
| W3C các trang HTML kết xuất và DOM | 52 lượt kiểm tra không lỗi |
| Responsive HT06 | 130/130 trường hợp chính đạt |
| Composer Audit trên nhánh Hosting sau cập nhật | Không phát hiện cảnh báo tại thời điểm kiểm tra |

Các kết quả thuộc những nhánh và phạm vi kiểm thử khác nhau, không cộng dồn thành một bộ kiểm thử đã nghiệm thu chung.

## 11. Tiến độ hoàn thiện

| Mã | Nội dung | Trạng thái |
|---|---|---|
| HT01 | Rà soát và tích hợp hệ thống | Hoàn thành |
| HT02 | Thống kê nghiệp vụ | Hoàn thành |
| HT03 | Đổi mật khẩu và khung giờ hàng loạt | Hoàn thành |
| HT04 | Blade, tìm kiếm, CRUD và PRG | Hoàn thành |
| HT05 | Seeder, API và Chart.js | Hoàn thành |
| HT06 | Responsive, W3C và Lighthouse | Hoàn thành |
| HT07 | Bảo mật và quản lý phiên | Hoàn thành |
| HT08 | Thanh toán QR Sandbox | Đã kiểm thử nền tảng nội bộ, chưa nghiệm thu kết nối bên ngoài |
| HT09 | Hosting HTTPS | Đã chuẩn bị mã nguồn, chờ cấp tài khoản Serv00 |
| HT10 | Kiểm thử trên Hosting | Chưa thực hiện |
| HT11 | README và tài liệu | Đang hoàn thiện |
| HT12 | Báo cáo, video và bảo vệ | Đang chuẩn bị |

## 12. Quản lý mã nguồn

Repository:

https://github.com/BaoHan210/LTW03-DoAnCuoiKy

Các nhánh chính:

- main: phiên bản tích hợp đã hợp nhất.
- feature/ltw03-payment-qr-sandbox: phát triển HT08.
- feature/ltw03-hosting-https: chuẩn bị triển khai HT09.

Các thay đổi được quản lý bằng commit và Pull Request.

Không commit .env, mật khẩu, APP_KEY, bản sao lưu dữ liệu, nhật ký hoặc thư viện Composer vendor.

## 13. Triển khai và bàn giao

- Hosting dự kiến: Serv00.
- Website trực tuyến: Chưa có URL chính thức.
- HTTPS: Chưa nghiệm thu.
- MoMo Sandbox: Chưa kiểm thử kết nối thực tế.
- Video giới thiệu: Chưa cập nhật.
- Báo cáo cuối kỳ: Chưa cập nhật.

Các liên kết được bổ sung sau khi hoàn thành và xác minh.

## 14. Sử dụng công cụ AI

Nhóm sử dụng ChatGPT để hỗ trợ rà soát yêu cầu, phân tích nghiệp vụ, đề xuất mã nguồn, xây dựng bài kiểm thử, giải thích lỗi và soạn thảo tài liệu.

Những nội dung được hỗ trợ bằng AI cần được thành viên kiểm tra, thực thi, đánh giá và xác nhận trước khi tích hợp.

Phạm vi sử dụng AI của từng thành viên và các minh chứng liên quan sẽ được bổ sung trong báo cáo cuối kỳ.

## 15. Phạm vi sử dụng

CampusBite được xây dựng phục vụ học tập và minh họa nghiệp vụ đặt món trong môi trường trường học.

Các chức năng thanh toán trực tuyến chưa được nghiệm thu và không được sử dụng để xử lý giao dịch tiền thật.
