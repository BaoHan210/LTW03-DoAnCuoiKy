# Kiểm thử thực tế C8 – A Na

Ngày 12/12/2026. URL: https://campusbite.alwaysdata.net/.

**Kết quả do A Na báo cáo:** hoàn thành 11/11 mục checklist C8; nghiệp vụ, QR, thanh toán, giao món, phân quyền, HTTPS, HSTS và Secure Cookie đạt; website hoạt động khi không bật XAMPP, chưa phát hiện lỗi cần sửa. Bộ 15 ảnh minh họa dưới đây không thay thế checklist gốc từng mục (chưa có file checklist ký/xác nhận riêng).

| Ảnh | Nội dung |
|---|---|
| [C8-01-QR-TraCuu.png](C8-01-QR-TraCuu.png) | Quét QR hợp lệ, tìm được đơn 92.000 đồng, chưa thanh toán. |
| [C8-02-XacNhanThuTien.png](C8-02-XacNhanThuTien.png) | Xác nhận thu tiền mặt, đã thanh toán; nút giao món được bật. |
| [C8-03-GiaoMon-QRHetHieuLuc.png](C8-03-GiaoMon-QRHetHieuLuc.png) | Thông báo giao món thành công; QR hết hiệu lực. |
| [C8-04-PhanQuyen-403-A.png](C8-04-PhanQuyen-403-A.png) | Từ chối truy cập quản trị (403); ảnh không thể hiện vai trò đang đăng nhập. |
| [C8-05-PhanQuyen-403-B.png](C8-05-PhanQuyen-403-B.png) | Ảnh 403 thứ hai gần trùng ảnh 04; không tự suy ra hai vai trò khác nhau. |
| [C8-06-HTTPS-HSTS-Cookie.png](C8-06-HTTPS-HSTS-Cookie.png) | HTTP 200 qua HTTPS; HSTS max-age 31536000, CSP, Secure, HttpOnly (session), SameSite=Lax. Giá trị cookie đã che. |
| [C8-07-Mobile-ThucDon.png](C8-07-Mobile-ThucDon.png) | Thực đơn hiển thị trên điện thoại kết nối 4G. |
| [C8-08-Mobile-ChiTietMon.png](C8-08-Mobile-ChiTietMon.png) | Chi tiết cơm sườn, 35.000 đồng. |
| [C8-09-Mobile-TuyChon-GioHang.png](C8-09-Mobile-TuyChon-GioHang.png) | Hai phần, trứng và canh; ghi chú; 92.000 đồng; thêm giỏ hàng thành công. |
| [C8-10-Mobile-TheoDoiDon.png](C8-10-Mobile-TheoDoiDon.png) | Đơn được tiếp nhận ngày 12/12/2026, 92.000 đồng. |
| [C8-11-Mobile-ChuaThanhToan.png](C8-11-Mobile-ChuaThanhToan.png) | Tiền mặt, chưa thanh toán; lịch sử tiếp nhận. |
| [C8-12-Mobile-QRNhanMon.png](C8-12-Mobile-QRNhanMon.png) | Mã QR nhận món hiển thị khi sẵn sàng; vùng QR đã che. |
| [C8-13-Mobile-DaNhanMon.png](C8-13-Mobile-DaNhanMon.png) | Đã thanh toán, lịch sử đủ 4 trạng thái, đã nhận món. |
| [C8-14-Mobile-TrangChu-4G.png](C8-14-Mobile-TrangChu-4G.png) | Trang chủ trên điện thoại 4G. |
| [C8-15-Mobile-QuanTri.png](C8-15-Mobile-QuanTri.png) | Đăng nhập quản trị thành công; menu quản trị. |

## Đơn kiểm thử

- 2 phần cơm sườn, mỗi phần 35.000 + 6.000 trứng + 5.000 canh = 46.000 đồng; tổng 92.000 đồng.
- Tiếp nhận 13:31:43; đang chuẩn bị 14:40:27; sẵn sàng 14:40:33; đã nhận món 14:47:27.
- Thu tiền mặt trước khi giao bằng QR; QR hết hiệu lực sau giao.
- Ảnh 403 không cho biết vai trò của người truy cập. Ảnh header ghi nhận bảo mật tại trang đăng nhập, không chứng minh cấu hình tất cả endpoint. Ảnh 4G không tự chứng minh trạng thái XAMPP; kết quả đó theo xác nhận của A Na.
- Hai ảnh đã che nội dung cookie và QR; không thay đổi các thông báo kết quả.

## Nguồn và phạm vi công bố

Tổng hợp lại từ 15 ảnh A Na gửi và thông báo 11/11 ngày 12/12/2026, không gán thêm các ca kiểm thử chưa có checklist gốc. Ảnh đã che cookie và QR ở HS01, loại metadata khi đóng gói HS02. Giữ hai ảnh 403 để bảo toàn bộ minh chứng, không coi là hai vai trò khác nhau. Không công bố mật khẩu hoặc log thô.
