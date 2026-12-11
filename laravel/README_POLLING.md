# CampusBite - Polling gia tăng nhà bếp

## 1. Mục tiêu

Hoàn thiện yêu cầu Polling của đề tài LTW03.
Màn hình nhà bếp tự động kiểm tra dữ liệu sau mỗi 4 giây
và chỉ nhận nội dung đơn hàng mới hoặc đã thay đổi.

## 2. Thiết kế

- Backend: Laravel NhaBepController.
- Frontend: public/js/05-bep.js.
- API: POST /api/bep/don-hang/polling.
- Phiên bản dữ liệu: SHA-256.
- Bộ nhớ phía trình duyệt: JavaScript Map.
- Không yêu cầu migration mới.
- Giữ nguyên API GET danh sách đơn hàng.

## 3. Quy trình hoạt động

1. Trình duyệt gửi danh sách phiên bản đang lưu.
2. Máy chủ truy vấn các đơn đang hoạt động.
3. Máy chủ chuẩn hóa dữ liệu và tính SHA-256.
4. So sánh phiên bản hiện tại với phiên bản phía trình duyệt.
5. Trả về đơn mới, đơn thay đổi và ID cần loại bỏ.
6. Trình duyệt hợp nhất dữ liệu vào Map.
7. Cập nhật giao diện khi cần thiết.

## 4. Cấu trúc phản hồi

- success: kết quả yêu cầu.
- data: danh sách đơn mới hoặc thay đổi.
- id_can_xoa: danh sách ID cần loại khỏi bảng.
- tong_don: tổng số đơn đang hoạt động.
- phien_ban: mã SHA-256 của từng đơn trả về.

## 5. Bảo mật

- Giữ nguyên NhaBepMiddleware.
- Chỉ tài khoản Kitchen được phép truy cập.
- Kiểm tra CSRF đối với yêu cầu POST.
- Kiểm tra cấu trúc dữ liệu phiên bản.
- Không hiển thị đơn trực tuyến chưa thanh toán.
- Phản hồi Polling sử dụng Cache-Control: no-store.

## 6. Kết quả kiểm thử

| Nội dung | Kết quả |
| --- | --- |
| Database isolation | PASS |
| Polling Feature Tests | 11/11 PASS |
| Polling assertions | 62 |
| Full Regression | 244/244 PASS |
| Full Regression assertions | 1775 |
| Full Regression duration | 46.29 giây |
| Kiểm thử trình duyệt thủ công | 7/7 PASS |
| PHP Syntax | PASS |
| JavaScript Syntax | PASS |
| Git Diff Check | PASS |

## 7. Kiểm thử trình duyệt

- Không thay đổi: API trả danh sách rỗng.
- Đơn mới tự xuất hiện.
- Tiếp nhận đơn thành công.
- Hoàn thành món thành công.
- Đơn đã giao tự rời bảng.
- Đơn bị hủy tự rời bảng.
- Tự đồng bộ sau khi kết nối phục hồi.

Các kết quả trên được xác nhận trên môi trường cục bộ.

## 8. Giới hạn

- Máy chủ vẫn phải đọc các đơn đang hoạt động để so sánh.
- Tối ưu chủ yếu lượng dữ liệu phản hồi và việc vẽ giao diện.
- Giới hạn hiện tại là 2000 phiên bản mỗi yêu cầu.
- Chưa nghiệm thu trên Hosting.
- Cần tích hợp bản vá thư viện HT09 trước triển khai.

## 9. GitHub

- Commit: d0fcea4.
- Merge commit: 4e59a81.
- Pull Request: 13.
- Nhánh: feature/ltw03-kitchen-polling.
- Đã tích hợp mã nguồn Polling vào main.
