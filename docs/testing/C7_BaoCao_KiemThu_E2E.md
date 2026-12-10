# BÁO CÁO KIỂM THỬ END-TO-END CAMPUSBITE

## 1. Thông tin chung

- Dự án: CampusBite - LTW03.
- Chương 7: Tích hợp và triển khai hệ thống.
- Nhiệm vụ 5: Kiểm thử end-to-end, phân quyền
  và sửa lỗi tích hợp.
- Ngày nghiệm thu: 10/12/2026.
- Commit nghiệp vụ được kiểm thử: db1ff59.
- Framework: Laravel 12.75.0.
- PHP: 8.2.12.
- Hệ quản trị CSDL: MariaDB.

## 2. Môi trường kiểm thử

| Môi trường | Database | Port |
|---|---|---|
| Dự án chính | campusbite_c5 | 8000 |
| Bản Review GitHub | campusbite_c7_review | 8001 |
| PHPUnit | campusbite_c7_test | DB 3306 |

Bản Review được clone trực tiếp từ GitHub,
cài đặt thư viện bằng Composer, tạo APP_KEY,
chạy 7 migration và khởi tạo dữ liệu cơ bản.

Database PHPUnit được tách riêng với cơ chế
transaction và rollback sau mỗi bài kiểm thử.

## 3. Kết quả kiểm thử tự động

| Bộ kiểm thử | Số bài | Assertions |
|---|---:|---:|
| Bộ kiểm thử ban đầu | 38 | 182 |
| QuanTriIntegrationTest | 38 | 284 |
| Tổng cộng | 76 | 466 |

- Dự án chính: 76/76 PASS, 10.60 giây.
- Bản Review: 76/76 PASS, 11.72 giây.
- Không có bài kiểm thử thất bại.

## 4. Kiểm thử phân quyền

| API | Admin | Customer | Kitchen | Guest |
|---|---:|---:|---:|---:|
| Tài khoản | 200 | 403 | 403 | 401 |
| Khung giờ | 200 | 403 | 403 | 401 |
| Đơn hàng | 200 | 403 | 403 | 401 |
| Thanh toán | 200 | 403 | 403 | 401 |
| Dashboard | 200 | 403 | 403 | 401 |
| Thống kê | 200 | 403 | 403 | 401 |

Kết quả: 24/24 trường hợp kiểm tra API đạt.

Bộ PHPUnit còn kiểm tra tài khoản Admin bị khóa,
quyền ghi dữ liệu và quyền truy cập trang quản trị.

## 5. Kiểm thử trường hợp ngoại lệ

| Nội dung | Kết quả |
|---|---|
| Tài nguyên không tồn tại | PASS |
| Khoảng ngày báo cáo không hợp lệ | PASS |
| Báo cáo không có dữ liệu | PASS |
| Tìm kiếm không có kết quả | PASS |
| Phân trang API | PASS |
| Tài khoản thiếu dữ liệu | PASS |
| Email không hợp lệ hoặc trùng | PASS |
| Mật khẩu quá ngắn | PASS |
| Vai trò không hợp lệ | PASS |
| Admin tự khóa tài khoản | PASS |
| Admin tự hạ quyền | PASS |
| Khung giờ không đủ 15 phút | PASS |
| Khung giờ trùng hoặc chồng lấn | PASS |
| Khung giờ trong quá khứ | PASS |
| Sức chứa không hợp lệ | PASS |
| Sức chứa nhỏ hơn số đơn đã đặt | PASS |

Kiểm tra trực tiếp API GET: 15/15 PASS.
Các ngoại lệ ghi dữ liệu được kiểm tra bằng PHPUnit.

## 6. Kiểm thử end-to-end

### E2E01 - Đặt hàng và nhận món

Customer chọn món, tùy chọn, giỏ hàng,
khung giờ và thanh toán tiền mặt.

Kitchen tiếp nhận và xử lý đơn hàng theo quy trình:

Mới -> Đang làm -> Sẵn sàng -> Đã nhận.

Hệ thống yêu cầu xác nhận thanh toán trước
khi hoàn thành giao món.

Admin theo dõi đơn hàng, giao dịch, Dashboard
và thống kê doanh thu.

Kết quả: Đạt luồng nghiệp vụ chính.

### E2E02 - Hủy đơn hàng

Customer tạo đơn hàng mới và hủy đơn
trước khi nhà bếp tiếp nhận.

Đơn hàng chuyển sang da_huy.
Sức chứa khung giờ được hoàn trả.
Không phát sinh giao dịch thành công.

Kết quả: PASS.

## 7. Đối chiếu dữ liệu thực tế

### Dự án chính

| Chỉ số | Giá trị |
|---|---:|
| Tài khoản | 9 |
| Món ăn | 30 |
| Khung giờ | 177 |
| Đơn hàng | 5 |
| Đơn đã nhận | 4 |
| Đơn đã hủy | 1 |
| Giao dịch | 4 |
| Doanh thu | 200000 VND |
| Lịch sử trạng thái | 18 |

Các chỉ số nghiệp vụ giữ nguyên sau PHPUnit.

### Bản Review

| Chỉ số | Giá trị |
|---|---:|
| Tài khoản | 4 |
| Đơn hàng | 2 |
| Đơn đã nhận | 1 |
| Đơn đã hủy | 1 |
| Giao dịch | 1 |
| Doanh thu | 92000 VND |
| Lịch sử trạng thái | 6 |

## 8. Kiểm tra tính toàn vẹn CSDL

| Tiêu chí | Số vi phạm |
|---|---:|
| Khung giờ vượt sức chứa | 0 |
| Khung giờ sai số lượng | 0 |
| Giao dịch sai số tiền | 0 |
| Giao dịch thành công trùng | 0 |
| Đơn đã thanh toán thiếu giao dịch | 0 |
| Đơn hoàn thành chưa thanh toán | 0 |
| Đơn hủy có giao dịch thành công | 0 |

Kết quả: 7/7 tiêu chí đạt trên bản Review.

## 9. Rà soát lỗi tích hợp

- Port MariaDB khác nhau giữa các máy:
  điều chỉnh phpunit.xml cục bộ từ 3307 sang 3306.

- Không đăng nhập được bản Review:
  nguyên nhân do nhập nhầm mật khẩu kiểm thử.

- Câu truy vấn kiểm tra GROUP BY:
  bổ sung select('don_hang_id') để tương thích
  với ONLY_FULL_GROUP_BY của MariaDB.

- TaiKhoanSeeder chưa khởi tạo Kitchen:
  tạo tài khoản Kitchen riêng trên database Review.

Không phát hiện lỗi nghiệp vụ cần thay đổi
mã nguồn trong các kịch bản đã thực hiện.

## 10. Phạm vi và hạn chế

- Kiểm thử triển khai trên localhost.
- Thanh toán tiền mặt đã được kiểm thử.
- MoMo và hoàn tiền chưa được triển khai đầy đủ.
- Bản Review sử dụng dữ liệu nghiệp vụ riêng,
  nhưng dùng chung database PHPUnit với bản chính.
- Bản Review có điều chỉnh port kiểm thử và sao chép
  file QuanTriIntegrationTest.php từ dự án chính.
- Chưa nghiệm thu HTTPS hoặc hosting production.
- 100% bài kiểm thử đạt không đồng nghĩa với
  độ bao phủ mã nguồn 100%.
- Ảnh minh chứng cần được bổ sung từ các lần
  kiểm thử thực tế.

## 11. Kết luận

Hệ thống CampusBite đạt các kịch bản kiểm thử
đã thực hiện trong phạm vi nghiệp vụ hiện tại.

76/76 bài PHPUnit với 466 assertions đạt.
24/24 trường hợp phân quyền API đạt.
15/15 trường hợp ngoại lệ API GET đạt.
7/7 tiêu chí toàn vẹn database Review đạt.

Mã nguồn nghiệp vụ được kiểm chứng trên
một bản clone độc lập từ GitHub.
