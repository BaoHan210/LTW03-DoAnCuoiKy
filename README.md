# LTW03 – Đồ án cuối kỳ Thiết kế và Lập trình Web

## 1. Giới thiệu dự án

**CampusBite** là website đặt món ăn trực tuyến dành cho môi trường trường học, hỗ trợ người dùng xem thực đơn, lựa chọn món ăn, đặt hàng và theo dõi trạng thái đơn hàng.

Hệ thống có khu vực quản trị dành cho người quản lý và giao diện dành cho nhân viên bếp theo dõi, cập nhật đơn hàng.

**Thông điệp:** Đặt món dễ dàng - Nhận món đúng giờ.

## 2. Thành viên nhóm

| STT | Họ và tên | Vai trò |
|---|---|---|
| 1 | Phan Thị Bảo Hân | Nhóm trưởng |
| 2 | Nguyễn Thị Ngọc Bình | Thành viên |
| 3 | Lê Thị A Na | Thành viên |
| 4 | Nguyễn Thị Trinh | Thành viên |

## 3. Công nghệ thực hiện

Dự án được triển khai theo từng chương học, tương ứng với các công nghệ và kiến thức được học trong học phần:

| Chương | Nội dung | Công nghệ |
|---|---|---|
| C2 | Xây dựng cấu trúc trang web | HTML5 |
| C3 | Thiết kế giao diện | CSS3 |
| C4 | Xây dựng tương tác phía người dùng | JavaScript, Fetch API |
| C5 | Xử lý phía máy chủ | PHP 8 |
| C6 | Kết nối và thao tác cơ sở dữ liệu | PHP, MySQL |
| C7 | Bảo mật hệ thống | Các kỹ thuật bảo mật ứng dụng web |
| C8 | Tích hợp, kiểm thử và triển khai | Laravel |

## 4. Phạm vi chức năng

- **Khách hàng:** Xem thực đơn, xem chi tiết món ăn, quản lý giỏ hàng, đặt hàng, thanh toán và theo dõi đơn hàng.
- **Nhân viên bếp:** Theo dõi danh sách đơn hàng và cập nhật trạng thái chế biến.
- **Quản trị viên:** Quản lý danh mục, món ăn, tùy chọn, tài khoản, khung giờ, đơn hàng, thanh toán và thống kê.

## 5. Cấu trúc thư mục

```text
LTW03/
├── README.md
├── images/
├── kiemtra/
├── index.html
├── danh-sach.html
├── chi-tiet.html
├── gio-hang.html
├── dat-hang.html
├── thanh-toan.html
├── theo-doi-don.html
├── dang-ky.html
├── dang-nhap.html
├── gioi-thieu.html
├── lien-he.html
├── bep.html
├── chi-tiet-don-bep.html
├── quan-tri/
│   ├── index.html
│   ├── danh-muc.html
│   ├── mon-an.html
│   ├── tuy-chon.html
│   ├── tai-khoan.html
│   ├── khung-gio.html
│   ├── don-hang.html
│   ├── thanh-toan.html
│   └── thong-ke.html
└── thanhvien/
    ├── ana/
    │   └── gioithieu.html
    ├── binh/
    │   └── gioithieu.html
    ├── han/
    │   └── gioithieu.html
    └── trinh/
        └── gioithieu.html
```

Dự án hiện có tổng cộng **26 trang HTML**, gồm 11 trang khách hàng, 2 trang khu vực bếp, 9 trang quản trị và 4 trang thành viên.

## 6. Tiến độ thực hiện

| Giai đoạn | Nội dung | Trạng thái |
|---|---|---|
| C2 | Xây dựng cấu trúc website bằng HTML5 | Đang hoàn thiện |
| C3 | Thiết kế giao diện bằng CSS3 | Chưa thực hiện |
| C4 | Xử lý tương tác bằng JavaScript và Fetch API | Chưa thực hiện |
| C5 | Xây dựng xử lý phía máy chủ bằng PHP 8 | Chưa thực hiện |
| C6 | Tích hợp cơ sở dữ liệu MySQL | Chưa thực hiện |
| C7 | Kiểm thử và bảo mật hệ thống | Chưa thực hiện |
| C8 | Tích hợp Laravel, kiểm thử và triển khai | Chưa thực hiện |

## 7. Kiểm thử C2 – HTML5

- Số lượng trang HTML: 26.
- Công cụ kiểm tra: W3C Nu HTML Checker.
- Kết quả: 26/26 trang đạt 0 Errors và 0 Warnings.
- Công cụ đánh giá: Lighthouse.
- Tiêu chí: Accessibility và SEO đạt yêu cầu.
- Minh chứng kiểm thử được lưu trong thư mục `kiemtra/`.

## 8. Hướng dẫn xem website

Có thể mở trực tiếp file `index.html` bằng trình duyệt để xem giao diện HTML tĩnh của dự án.

Các chức năng xử lý dữ liệu và tương tác sẽ được triển khai trong những giai đoạn tiếp theo.