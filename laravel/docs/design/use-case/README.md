# HS01.08 — Use Case CampusBite

Nguồn đối chiếu: CampusBite-Final.zip, Git archive commit `93775b5b6ceed148c82989d54f5a141dff1f22ef` (main). Sơ đồ tái dựng từ mã nguồn cuối, không phải tài liệu thiết kế trước khi lập trình. Đây là mô hình phân tích nghiệp vụ ở mức tổng quát và theo vai trò, không phải kiểm thử mới.

## Tệp bàn giao

- UC01_TongQuan: nhóm nghiệp vụ chính.
- UC02_KhachHang: khách truy cập và khách hàng.
- UC03_NhaBep: nhân viên nhà bếp.
- UC04_QuanTri: quản trị viên.
- PNG (độ phân giải 2x) để chèn báo cáo; SVG để in hoặc phóng to; CampusBite_UseCase.drawio gồm 4 trang chỉnh sửa được.

Khung chữ nhật là ranh giới hệ thống, hình người là tác nhân, ellipse là ca sử dụng, đường liền là quan hệ tham gia. Các ca sử dụng được gom theo mục tiêu nghiệp vụ, không mô tả trình tự thời gian. Các chức năng công khai được thể hiện chi tiết ở UC02; khách truy cập không phải vai trò lưu trong CSDL. Cả ba vai trò tài khoản được đăng nhập/đăng xuất/đổi mật khẩu. Sơ đồ tổng quát không lặp mọi liên kết chi tiết. Không gán include/extend cho các thao tác chỉ có quan hệ thứ tự hoặc điều kiện.

## Đối chiếu mã nguồn

Tất cả đường dẫn dưới đây tính từ `laravel/`.

| Mã | Chức năng | Nguồn |
|---|---|---|
| KH01 | Thông tin công khai | routes/web.php; resources/views/khach-hang/{index,gioi-thieu,lien-he}.blade.php |
| KH02–03 | Thực đơn, lọc, tìm kiếm, chi tiết | routes/web.php; ThucDonController; ThucDonService |
| KH04 | Giỏ hàng, tùy chọn, số lượng, ghi chú | routes/web.php; routes/ht04-checkout.php; GioHangWebController; GioHangService; ThucDonController |
| KH05–06, KH11–12 | Đăng ký, đăng nhập, đổi mật khẩu, đăng xuất | routes/ht04-auth.php; routes/web.php; AuthWebController; AuthService |
| KH07 | Đặt đơn, chọn hình thức nhận, khung giờ, địa điểm nếu giao tận nơi | routes/ht04-checkout.php; GioHangWebController; DonHangService; SuatNhanService; resources/views/khach-hang/dat-hang.blade.php |
| KH08–10 | Theo dõi, hủy, QR | routes/ht04-tracking.php; DonHangWebController; DonHangService; MaNhanMonService |
| NB01, NB08–09 | Tài khoản cá nhân | routes/ht04-auth.php; AuthService |
| NB02–04 | Hàng đợi, polling, chi tiết, cập nhật trạng thái | routes/web.php; NhaBepController |
| NB05 | Tra cứu QR | POST /api/bep/qr-nhan-mon/tra-cuu; NhanMonQrController::traCuu |
| NB06 | Thu tiền mặt | POST /api/bep/don-hang/{id}/xac-nhan-thanh-toan; NhaBepController::xacNhanThanhToan |
| NB07 | Giao món | POST /api/bep/qr-nhan-mon/xac-nhan; NhanMonQrController::xacNhan; NhaBepController::capNhat; xử lý thủ công |
| QT01, QT11–12 | Tài khoản cá nhân | routes/ht04-auth.php; AuthService |
| QT02, QT10 | Dashboard, thống kê | QuanTri/ThongKeController; QuanTriThongKeService |
| QT03–05 | Danh mục, món, ảnh, tùy chọn | routes/web.php; routes/ht04-crud.php; QuanTri/{DanhMuc,Mon,NhomTuyChon,TuyChon,ThucDonWeb}Controller; AnhMonController |
| QT06 | Tài khoản, vai trò, trạng thái | QuanTri/TaiKhoanController; TaiKhoanService |
| QT07 | Khung giờ, sức chứa, tạo hàng loạt, trạng thái | QuanTri/SuatNhanController; QuanTriSuatNhanService; QuanTri/ThuCongController |
| QT08–09 | Đơn và thanh toán: xem danh sách, chi tiết, thống kê | QuanTri/{DonHang,ThanhToan}Controller; QuanTriDonHangService; QuanTriThanhToanService |

Controller ở `app/Http/Controllers/`; service ở `app/Services/`. Các middleware `KhachHangMiddleware`, `KhachHangTrangMiddleware`, `NhaBepMiddleware`, `QuanTriMiddleware`, `QuanTriTrangMiddleware` kiểm soát vai trò và trạng thái tài khoản.

## Ràng buộc nghiệp vụ

- Khách chưa đăng nhập có thể duyệt thực đơn và sử dụng giỏ hàng phiên; đặt hàng và theo dõi đơn cần tài khoản customer. Đăng ký công khai tạo customer.
- Đặt hàng chọn khung giờ và hình thức nhận tại quầy hoặc giao trong khuôn viên trường; giao tận nơi yêu cầu địa điểm. Giá được tính lại ở server và khung giờ được kiểm tra sức chứa trong transaction.
- Chỉ thanh toán tiền mặt. MoMo chưa kích hoạt (`DonHangService::taoDon` từ chối). Không có actor cổng thanh toán trực tuyến.
- Chủ đơn chỉ hủy đơn mới, tiền mặt, chưa thanh toán; hoàn lại sức chứa khung giờ.
- QR nhận món không phải QR thanh toán. Chỉ áp dụng đơn tại quầy sẵn sàng; giao món yêu cầu đã thu tiền. Đơn đã nhận không thể giao lại bằng QR.
- Admin tra cứu đơn và giao dịch; các thao tác thu tiền, xử lý và giao món thuộc Kitchen. Form liên hệ chỉ là thử nghiệm, không coi là dịch vụ tiếp nhận thực tế.
- Không coi polling, CSRF, HMAC, khóa dòng, HTTPS là actor độc lập hoặc ca sử dụng của người dùng.

## ERD và wireframe hiện có

Không sửa hoặc thay thế. `database/erd.png` trùng ảnh ERD đã cung cấp, sơ đồ nguồn có 13 bảng nghiệp vụ, gồm `nguoi_dung.phien_ban_phien`; danh sách bảng phù hợp migration trong ZIP. Chưa đối chiếu từng khóa/kiểu dữ liệu với CSDL hosting. 12 wireframe ở `docs/wireframes/` có các màn hình chính và ghi MoMo chưa kích hoạt. README ghi rõ là bản tái dựng từ main acdcf69, không phải thiết kế trước lập trình. Có thể giữ nguyên làm minh họa bố cục; nội dung QR mới chưa được thể hiện rõ trong HTML wireframe, nên sử dụng ảnh C8 để minh họa tính năng hiện hành (hoặc bổ sung wireframe QR riêng nếu tiêu chí yêu cầu). Không coi 12 ảnh là minh chứng đầy đủ cho tất cả tính năng cuối.

## Tệp sơ đồ

- [UC01_TongQuan – PNG](UC01_TongQuan.png) · [SVG](UC01_TongQuan.svg)
- [UC02_KhachHang – PNG](UC02_KhachHang.png) · [SVG](UC02_KhachHang.svg)
- [UC03_NhaBep – PNG](UC03_NhaBep.png) · [SVG](UC03_NhaBep.svg)
- [UC04_QuanTri – PNG](UC04_QuanTri.png) · [SVG](UC04_QuanTri.svg)
- [Nguồn Draw.io](CampusBite_UseCase.drawio)
