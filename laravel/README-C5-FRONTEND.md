# Tích hợp C5 – CampusBite (cập nhật sau tích hợp C4/C6/C7)

Giao diện chạy qua Laravel, không dùng Go Live. Trang khách hàng nằm tại `resources/khach-hang/`; trang nhà bếp tại `resources/nha-bep/`, quản trị tại `resources/quan-tri/`, trang thành viên tại `resources/thanhvien/`. Route trong `routes/web.php` trả HTML; các tài nguyên CSS/JS/ảnh nằm trong `public/`. Không chép các trang HTML cũ vào `public/` vì có thể bỏ qua middleware bảo vệ trang.

- Mở `/index.html`, `/danh-sach.html`, `/dang-nhap.html`, `/gio-hang.html`, `/dat-hang.html`, `/theo-doi-don.html`.
- `public/js/02-api.js`: API thật cùng origin, cookie Session và XSRF-TOKEN; chuyển `items` thành `danh_sach` để tương thích C4.
- C5 cung cấp 19 API gốc; C6 bổ sung tìm kiếm/lọc/phân trang và CRUD quản trị; C7 bảo vệ trang và vô hiệu hóa remember login; C4 bổ sung API nhà bếp. Theo dõi đơn polling mỗi 4 giây.
- C6 cập nhật dữ liệu mẫu 30 món và 112 khung giờ trong 7 ngày. Khởi tạo trên CSDL mới bằng `php artisan migrate --seed`; không chạy lại Seeder thực đơn tùy tiện trên CSDL đang sử dụng.
- Khách đặt tiền mặt, nhà bếp xác nhận thu tiền; MoMo chưa kích hoạt. Cần tài khoản vai trò `kitchen` để kiểm thử nhà bếp (Seeder tài khoản hiện chưa tạo vai trò này cho người dùng mẫu).
- Biểu mẫu liên hệ vẫn dùng JSONPlaceholder; không tuyên bố đã lưu liên hệ thật.
- Bản sửa C5 xử lý dòng giỏ hàng không hợp lệ khi C6 thay đổi món/tùy chọn, giữ nguyên API và CSDL.
- Không commit .env, vendor, dữ liệu kiểm thử, ảnh upload hoặc khóa bí mật.

Kiểm thử lại trên Laravel/MariaDB: đăng ký/đăng nhập/đăng xuất; thực đơn; thêm/sửa/xóa giỏ; dòng không hợp lệ; đặt/hủy đơn; cập nhật trạng thái và thu tiền từ nhà bếp; quyền sở hữu đơn; upload ảnh. Kiểm tra cú pháp không thay thế kiểm thử tích hợp.
