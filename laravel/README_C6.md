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
