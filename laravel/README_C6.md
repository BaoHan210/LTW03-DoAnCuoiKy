# CHƯƠNG 6 – CƠ SỞ DỮ LIỆU VÀ TRUY XUẤT DỮ LIỆU

## 1. Thông tin thực hiện

- Dự án: CampusBite
- Nhóm: LTW03
- Thành viên: Nguyễn Thị Ngọc Bình
- Nhiệm vụ: Chương 6
- Nhánh Git: chuong6-csdl
- Công nghệ: Laravel, PHP, MariaDB/MySQL, JavaScript

## 2. Nội dung đã thực hiện

### C6.1. Thiết kế cơ sở dữ liệu

Hoàn thiện ERD gồm 13 bảng nghiệp vụ:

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

### C6.2. Migration và ràng buộc

- Kế thừa các migration của Chương 5.
- Bổ sung 12 CHECK constraints.
- Bổ sung 1 UNIQUE constraint.
- Bổ sung 6 index hỗ trợ truy vấn.
- Kiểm soát sức chứa khung giờ.
- Kiểm soát giới hạn nhóm tùy chọn.
- Kiểm soát trạng thái và giá trị đơn hàng.

### C6.3. Seeder và dữ liệu mẫu

Dữ liệu mẫu bao gồm:

| Nội dung | Số lượng |
|---|---:|
| Vai trò | 3 |
| Danh mục | 5 |
| Món ăn | 25 |
| Nhóm tùy chọn | 6 |
| Lựa chọn | 20 |
| Liên kết món và nhóm | 7 |
| Khung giờ trong 7 ngày | 112 |

Seeder khung giờ tạo 16 khung giờ mỗi ngày,
mỗi khung giờ kéo dài 15 phút.

Sức chứa mặc định là 10 đơn mỗi khung giờ.

### C6.4. CRUD

Hoàn thiện quản trị:

- Danh mục món ăn.
- Món ăn.
- Nhóm tùy chọn.
- Lựa chọn thuộc nhóm.

Các chức năng bao gồm:

- Thêm.
- Xem chi tiết.
- Cập nhật.
- Xóa.
- Kiểm tra dữ liệu đầu vào.
- Phân quyền quản trị.
- Kiểm tra các quan hệ trước khi xóa.
- Tích hợp upload ảnh món ăn của C5.

### C6.5. Truy xuất dữ liệu

- Tìm kiếm theo từ khóa.
- Lọc theo danh mục.
- Lọc theo trạng thái.
- Lọc theo khoảng giá món ăn.
- Lọc lựa chọn theo nhóm.
- Sắp xếp dữ liệu.
- Phân trang phía máy chủ.

### C6.6. Transaction và tích hợp

Kế thừa cơ chế Transaction của C5:

- Giữ sức chứa khi đặt hàng.
- Trả sức chứa khi hủy đơn.
- Kiểm tra khung giờ hết chỗ.
- Sử dụng lockForUpdate để khóa dòng.
- Kiểm thử Rollback trên CSDL riêng.
- Kiểm thử tranh chấp khóa giữa hai kết nối.

## 3. Danh sách API quản trị

### Danh mục

- GET /api/admin/danh-muc
- GET /api/admin/danh-muc/{id}
- POST /api/admin/danh-muc
- PUT /api/admin/danh-muc/{id}
- DELETE /api/admin/danh-muc/{id}

### Món ăn

- GET /api/admin/mon-an
- GET /api/admin/mon-an/du-lieu-bieu-mau
- GET /api/admin/mon-an/{id}
- POST /api/admin/mon-an
- PUT /api/admin/mon-an/{id}
- DELETE /api/admin/mon-an/{id}

API upload ảnh kế thừa từ C5:

- POST /api/admin/mon-an/{id}/hinh-anh

### Nhóm tùy chọn

- GET /api/admin/nhom-tuy-chon
- GET /api/admin/nhom-tuy-chon/du-lieu-bieu-mau
- GET /api/admin/nhom-tuy-chon/{id}
- POST /api/admin/nhom-tuy-chon
- PUT /api/admin/nhom-tuy-chon/{id}
- DELETE /api/admin/nhom-tuy-chon/{id}

### Lựa chọn

- GET /api/admin/tuy-chon
- GET /api/admin/tuy-chon/{id}
- POST /api/admin/tuy-chon
- PUT /api/admin/tuy-chon/{id}
- DELETE /api/admin/tuy-chon/{id}

Tất cả API quản trị yêu cầu tài khoản admin
đang hoạt động.

## 4. Hướng dẫn cài đặt

Di chuyển vào thư mục Laravel:

    cd laravel
    composer install

Nếu chưa có file .env:

    cp .env.example .env
    php artisan key:generate

Khởi động MySQL hoặc MariaDB.

Tạo cơ sở dữ liệu và cấu hình thông tin
kết nối tương ứng trong file .env.

Chạy migration:

    php artisan migrate

Khởi tạo dữ liệu mẫu trên CSDL mới:

    php artisan db:seed

Khởi động Laravel:

    php artisan serve

Không sử dụng migrate:fresh trên CSDL
đang chứa dữ liệu cần giữ lại.

Không chạy lại seeder tùy tiện trên CSDL
đã có dữ liệu quản trị thực tế vì seeder
thực đơn có thể cập nhật dữ liệu mẫu.

## 5. Địa chỉ giao diện

Trang khách hàng:

    http://127.0.0.1:8000/index.html

Quản lý danh mục:

    http://127.0.0.1:8000/quan-tri/danh-muc.html

Quản lý món ăn:

    http://127.0.0.1:8000/quan-tri/mon-an.html

Quản lý nhóm tùy chọn và lựa chọn:

    http://127.0.0.1:8000/quan-tri/tuy-chon.html

Cần sử dụng tài khoản có vai trò admin
để thực hiện các chức năng quản trị.

## 6. Kết quả kiểm thử

- Migration và Seeder trên CSDL mới: đạt.
- CRUD danh mục: đạt.
- CRUD món ăn cơ bản: đạt.
- CRUD nhóm tùy chọn: đạt.
- CRUD lựa chọn: đạt.
- Tìm kiếm, lọc, sắp xếp, phân trang: đạt.
- Kiểm thử phân quyền quản trị: đạt.
- Đặt hàng giữ sức chứa: đạt.
- Hủy đơn trả sức chứa: đạt.
- Kiểm thử khung giờ đầy: đạt.
- Kiểm thử Rollback cơ bản: đạt.
- Kiểm thử khóa dòng giữa hai Transaction: đạt.

## 7. Lưu ý tích hợp

- Giữ nguyên schema 13 bảng nghiệp vụ.
- Giữ nguyên các API khách hàng của C5.
- Giới hạn lựa chọn được lưu tại bảng
  mon_nhom_tuy_chon.
- Không lưu giới hạn lựa chọn trực tiếp
  tại bảng nhom_tuy_chon.
- Không đưa file .env, thông tin đăng nhập,
  vendor hoặc dữ liệu kiểm thử lên GitHub.
- Chức năng thanh toán MoMo và nghiệp vụ
  nhà bếp thuộc phạm vi nhiệm vụ khác.

## 8. Phạm vi kiểm thử

Đã kiểm thử Rollback cơ bản và tranh chấp
khóa dòng trực tiếp trên MariaDB.

Chưa kiểm thử đầy đủ hai yêu cầu đặt hàng
đồng thời qua API hoặc Rollback toàn bộ
quy trình DonHangService khi có lỗi giữa
các thao tác ghi dữ liệu.

Các kiểm thử bảo vệ món và lựa chọn đã
xuất hiện trong đơn hàng cần được xác nhận
trước khi đánh dấu hoàn thành toàn bộ.

## 9. Bàn giao

Mã nguồn Chương 6 được phát triển trên nhánh
chuong6-csdl để nhóm trưởng review và hợp
nhất vào nhánh main thông qua Pull Request.

---

# C6 - BO SUNG YEU CAU BAI TAP NHOM SO 6

## 1. Noi dung da bo sung

- Nâng dữ liệu mẫu lên 30 món ăn.
- Bổ sung danh mục Món tráng miệng chưa chứa món.
- Bổ sung món ăn có trạng thái tạm hết hàng.
- Bổ sung tên món chứa dấu nháy đơn.
- Khởi tạo 4 tài khoản quản trị viên của nhóm.
- Khởi tạo 2 tài khoản khách hàng mẫu.
- Tạo đơn hàng mẫu cho hai khách hàng.
- Bổ sung tìm kiếm, lọc, sắp xếp và phân trang
  phía khách hàng.
- Tìm kiếm tức thời với debounce 400ms.
- Giữ bộ lọc khi chuyển trang và tải lại trang.
- Kiểm thử CRUD, Transaction và Rollback.

## 2. Cac tep ban giao

- database/schema.sql
- database/seed.sql
- database/erd.png
- database/seeders/TaiKhoanSeeder.php
- database/seeders/DonHangMauSeeder.php
- api.http

## 3. Huong dan cai dat bang Laravel

Yêu cầu:

- PHP 8.2 trở lên.
- Composer.
- MySQL hoặc MariaDB.
- XAMPP hoặc môi trường tương đương.

Trong thư mục laravel, chạy:

    composer install

Nếu chưa có file .env:

    cp .env.example .env
    php artisan key:generate

Tạo một CSDL mới trong phpMyAdmin.

Cấu hình DB_DATABASE trong file .env theo tên CSDL
vừa tạo và kiểm tra thông tin kết nối MySQL.

Sau đó chạy:

    php artisan config:clear
    php artisan migrate --seed
    php artisan serve

Truy cập:

    http://127.0.0.1:8000/index.html

Không chạy migrate:fresh trên CSDL đang sử dụng
hoặc chứa dữ liệu cần bảo toàn.

## 4. Khoi tao tai khoan va don hang mau

Thêm các biến sau vào file .env:

    C6_SEED_TAI_KHOAN=true
    C6_ADMIN_BINH_PASSWORD=
    C6_ADMIN_HAN_PASSWORD=
    C6_ADMIN_TRINH_PASSWORD=
    C6_ADMIN_NA_PASSWORD=
    C6_CUSTOMER_1_PASSWORD=
    C6_CUSTOMER_2_PASSWORD=

Điền mật khẩu riêng cho từng tài khoản,
tối thiểu 12 ký tự.

Không commit file .env hoặc mật khẩu lên GitHub.

Chạy:

    php artisan config:clear
    php artisan db:seed

Chỉ chạy Seeder dữ liệu mẫu trên môi trường
phát triển hoặc kiểm thử.

## 5. Danh sach tai khoan mau

| Thành viên | Email | Vai trò |
|---|---|---|
| Bình | binh@campusbite.test | admin |
| Hân | han@campusbite.test | admin |
| Trinh | trinh@campusbite.test | admin |
| Na | na@campusbite.test | admin |
| Khách hàng 1 | khach1@campusbite.test | customer |
| Khách hàng 2 | khach2@campusbite.test | customer |

Mật khẩu được cấu hình riêng trong .env
và lưu dưới dạng hash trong CSDL.

Seeder không tạo trùng tài khoản, không tự động
đặt lại mật khẩu hoặc thay đổi quyền của
tài khoản đã tồn tại.

## 6. Du lieu mau

| Dữ liệu | Số lượng |
|---|---:|
| Vai trò | 3 |
| Danh mục | 6 |
| Món ăn | 30 |
| Món đang kinh doanh | 29 |
| Món tạm hết hàng | 1 |
| Danh mục trống | 1 |
| Nhóm tùy chọn | 6 |
| Tùy chọn | 20 |
| Liên kết món - nhóm | 7 |
| Admin mẫu | 4 |
| Khách hàng mẫu | 2 |
| Đơn hàng mẫu | 2 |

Khung giờ nhận món được tạo theo ngày chạy Seeder.

## 7. Khoi tao CSDL bang tep SQL

Có thể nhập database/schema.sql và database/seed.sql
vào một CSDL trống để kiểm tra cấu trúc và dữ liệu.

Thứ tự nhập:

1. database/schema.sql
2. database/seed.sql

Schema gồm 22 bảng, trong đó có 13 bảng nghiệp vụ
và 9 bảng hệ thống Laravel.

File seed.sql chỉ chứa dữ liệu của 6 bảng:

- vai_tro
- danh_muc
- mon
- nhom_tuy_chon
- tuy_chon
- mon_nhom_tuy_chon

Không xuất hash mật khẩu, Session hoặc dữ liệu
đơn hàng kiểm thử vào file SQL.

Hai tệp SQL phục vụ kiểm tra và bàn giao CSDL.
Phương án cài đặt ứng dụng được khuyến nghị
là sử dụng Migration và Seeder Laravel.

Không chạy migrate trực tiếp trên CSDL đã nhập
schema.sql vì có thể xảy ra lỗi trùng bảng.

## 8. API tim kiem thuc don

GET /api/mon-an/tim-kiem

Các tham số:

- tu_khoa: Tên món, mã món hoặc mô tả.
- danh_muc_id: ID danh mục.
- gia_min: Giá tối thiểu.
- gia_max: Giá tối đa.
- sap_xep: Kiểu sắp xếp.
- trang: Trang hiện tại.
- so_dong: Số món mỗi trang.

Các kiểu sắp xếp:

- mac_dinh
- gia_tang
- gia_giam
- ten_az
- moi_nhat

Giữ nguyên API thực đơn và chi tiết món ăn
đã xây dựng ở C5.

File api.http chứa 28 request kiểm thử thủ công.

## 9. Ket qua kiem thu

- Tìm kiếm có dấu, không dấu và chữ hoa.
- Tìm kiếm tên món chứa dấu nháy đơn.
- Tìm kiếm ký tự phần trăm.
- Lọc theo danh mục và khoảng giá.
- Sắp xếp và phân trang.
- Kiểm tra tham số không hợp lệ.
- Kiểm thử debounce.
- Kiểm tra giao diện bộ lọc ở 360px.
- Không tạo trùng tài khoản và đơn hàng mẫu.
- Ngăn xóa món đã xuất hiện trong đơn hàng.
- Đặt hàng gồm hai món.
- Kiểm tra sức chứa khung giờ.
- Kiểm tra đặt hàng thất bại.
- Kiểm tra Rollback sau cập nhật dữ liệu.
- Kiểm thử nhập lại các tệp SQL.

## 10. Cac noi dung can phoi hop bo sung

C5/C7/C8:

- Chuyển hướng admin đến trang quản trị
  sau khi đăng nhập.
- Bảo vệ trực tiếp các trang HTML quản trị
  bằng kiểm soát truy cập phía máy chủ.
- Chặn truy cập trang quản trị khi chưa đăng nhập
  hoặc không có quyền admin.
- Rà soát chuyển trang sau khi đặt hàng thành công.

Các yêu cầu cần nhóm tiếp tục thống nhất:

- Hỗ trợ thực đơn khi tắt JavaScript.
- Chức năng lưu thông tin liên hệ vào CSDL.
- Kiểm thử Rollback giữa chừng của toàn bộ
  DonHangService.
- Kiểm thử chất lượng và nghiệm thu toàn hệ thống.

## 11. Pham vi thay doi

C6 bổ sung tập trung vào dữ liệu mẫu, Seeder,
truy vấn MySQL, giao diện tìm kiếm thực đơn,
Transaction và tài liệu bàn giao.

Không chủ động sửa các file bảo mật riêng của C7.

Mã nguồn bổ sung được phát triển trên nhánh:

    chuong6-bo-sung

Cần phối hợp với nhóm trưởng khi tích hợp
để không đưa trùng các commit của C7.
