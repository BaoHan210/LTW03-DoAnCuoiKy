# CHƯƠNG 5 – PHP 8 VÀ LARAVEL CAMPUSBITE

## 1. Thông tin chung

- Đồ án: LTW03 – CampusBite.
- Thành viên phụ trách: Nguyễn Thị Trinh.
- Nội dung: Chương 5 – Xử lý nghiệp vụ bằng PHP 8 và Laravel.
- Công nghệ: PHP 8.2, Laravel 12, MariaDB, Eloquent ORM, Session, Fetch API và JSON.

## 2. Các chức năng đã triển khai

- Xây dựng kiến trúc Controller, Model, Service và Form Request.
- Đăng ký, đăng nhập, đăng xuất và quản lý Session.
- Băm mật khẩu và kiểm tra phân quyền.
- Truy xuất danh mục, thực đơn và tùy chọn từ CSDL.
- Thêm, cập nhật và xóa món trong giỏ hàng bằng Session.
- Kiểm tra tùy chọn bắt buộc và giới hạn lựa chọn.
- Tính giá món và tổng tiền từ CSDL.
- Xử lý form đặt hàng, ghi chú và hình thức nhận món.
- Quản lý sức chứa khung giờ bằng Transaction và khóa bản ghi.
- Lưu thông tin món và giá tại thời điểm đặt hàng.
- Xem danh sách, chi tiết và trạng thái thanh toán của đơn.
- Hủy đơn hàng hợp lệ và hoàn trả sức chứa.
- Upload ảnh có kiểm tra quyền, nội dung, định dạng, dung lượng và kích thước.
- Tích hợp giao diện khách hàng với API Laravel.

## 3. Cơ sở dữ liệu

CSDL gồm 13 bảng nghiệp vụ:

- vai_tro
- nguoi_dung
- danh_muc
- mon
- nhom_tuy_chon
- tuy_chon
- mon_nhom_tuy_chon
- suat_nhan
- don_hang
- chi_tiet_don
- chi_tiet_tuy_chon
- lich_su_trang_thai
- thanh_toan

Cấu trúc bảng được quản lý bằng Migration. Dữ liệu ban đầu được khởi tạo bằng VaiTroSeeder, ThucDonSeeder và SuatNhanSeeder.

## 4. Danh sách API

| Phương thức | Endpoint |
|---|---|
| POST | /api/dang-ky |
| POST | /api/dang-nhap |
| POST | /api/dang-xuat |
| GET | /api/nguoi-dung |
| GET | /api/danh-muc |
| GET | /api/mon-an |
| GET | /api/mon-an/{id} |
| GET | /api/gio-hang |
| POST | /api/gio-hang |
| PUT | /api/gio-hang/{id} |
| DELETE | /api/gio-hang/{id} |
| GET | /api/suat-nhan |
| POST | /api/don-hang |
| GET | /api/don-hang-cua-toi |
| GET | /api/don-hang/{id} |
| POST | /api/don-hang/{id}/huy |
| GET | /api/don-hang/{id}/thanh-toan |
| POST | /api/admin/mon-an/{id}/hinh-anh |
| GET | /api/anh-mon/{ten} |

## 5. Quy ước nghiệp vụ bàn giao

- Vai trò: customer, kitchen, admin.
- Trạng thái đơn: moi, dang_lam, san_sang, da_nhan, da_huy.
- Hình thức nhận: tai_quay, giao_tan_noi.
- Phương thức thanh toán: tien_mat, momo.
- Giỏ hàng lưu trong Session, mỗi dòng sử dụng UUID.
- Số lượng mỗi dòng món từ 1 đến 20.
- Payload thêm món: mon_id, so_luong, tuy_chon, ghi_chu.
- Payload đặt hàng: suat_nhan_id, hinh_thuc_nhan, vi_tri_giao, ghi_chu, phuong_thuc_thanh_toan.
- Khung giờ nhận món kéo dài 15 phút.
- Giá tiền tính theo đơn vị đồng Việt Nam.
- Upload ảnh chỉ dành cho admin, hỗ trợ JPG, PNG, WebP, tối đa 2 MB và 3000 × 3000 pixel.
- API sử dụng Laravel Session và bảo vệ CSRF.

## 6. Hướng dẫn cài đặt

Mở Git Bash trong thư mục laravel.

1. Chạy `composer install`.
2. Chạy `cp .env.example .env` nếu chưa có file .env.
3. Chạy `php artisan key:generate`.
4. Khởi động MySQL và tạo CSDL mới theo cấu hình .env.
5. Chạy `php artisan migrate --seed` trên CSDL mới.
6. Chạy `php artisan serve`.

Truy cập giao diện khách hàng tại:

http://127.0.0.1:8000/index.html

Kiểm tra API bằng lệnh:

`php artisan route:list --path=api`

Lưu ý: Không sử dụng migrate:fresh trên CSDL đang có dữ liệu cần giữ lại.

## 7. Nội dung phối hợp các chương tiếp theo

- C6: Tiếp tục phát triển nghiệp vụ quản trị, nhà bếp và các chức năng CSDL được phân công.
- C7: Rà soát bảo mật, phân quyền, Session, CSRF và kiểm tra dữ liệu.
- C8: Tích hợp, kiểm thử và triển khai hệ thống hoàn chỉnh.

Thanh toán tiền mặt đã được triển khai. MoMo chưa được kích hoạt, cần tích hợp giao dịch, xác minh kết quả thanh toán và xử lý hết hạn.

Cần tiếp tục kiểm thử các tình huống đồng thời, giới hạn upload và quyền sở hữu đơn hàng trước khi nghiệm thu toàn hệ thống.

## 8. Quy định quản lý mã nguồn

Không đưa file .env, APP_KEY thật, mật khẩu, vendor, node_modules, cookie, Session, log hoặc dữ liệu kiểm thử cá nhân lên GitHub.

Sử dụng nhánh riêng và Pull Request để nhóm trưởng kiểm tra trước khi hợp nhất vào nhánh chính.