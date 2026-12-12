# HS01.09 – Sitemap CampusBite

- Nguồn: CampusBite-Final.zip (Git archive commit `93775b5b6ceed148c82989d54f5a141dff1f22ef`).
- Website triển khai: https://campusbite.alwaysdata.net/
- Phạm vi: cấu trúc trang giao diện Laravel, tái dựng từ mã nguồn cuối; không phải sitemap.xml dành cho SEO và không phải luồng nghiệp vụ.

## Sản phẩm

| Mã | Nội dung |
|---|---|
| SM01 | Tổng quan: công khai/tài khoản, khách hàng, nhà bếp, quản trị |
| SM02 | Khách hàng và trang công khai; giới thiệu 4 thành viên; các trang xác nhận |
| SM03 | Nhà bếp: bảng đơn, các khu vực QR, chi tiết và trang xử lý thủ công |
| SM04 | Quản trị: 9 trang chính, biểu mẫu phụ, các trang chế độ thủ công |

Mỗi sơ đồ có PNG (192 dpi) và SVG. File CampusBite_Sitemap.drawio chứa 4 trang chỉnh sửa được. Mở bằng diagrams.net hoặc draw.io Desktop. Nút xám là nút gốc/nhóm trang; đường nối biểu diễn nhóm cấu trúc logic, không khẳng định có liên kết HTML trực tiếp giữa mọi cặp nút. URL có `{id}`, `{loai}` và `{thanhVien}` là mẫu tham số, không phải URL nguyên văn để truy cập. Một số nút mô tả khu vực trong trang, được ghi rõ trên sơ đồ.

## Đối chiếu nguồn

Tất cả đường dẫn dưới đây tương đối với thư mục laravel/ trong ZIP.

| Tệp | Nội dung đối chiếu |
|---|---|
| routes/web.php | Trang chủ, thực đơn, chi tiết, tài khoản, giới thiệu, liên hệ, thành viên, nhà bếp, quản trị, chế độ thủ công |
| routes/ht04-checkout.php | Giỏ hàng, xác nhận xóa, đặt hàng |
| routes/ht04-tracking.php | Theo dõi đơn, xác nhận hủy |
| routes/ht04-crud.php | Danh mục và món ăn; trang thêm, sửa, xác nhận xóa |
| routes/ht04-auth.php | Đăng nhập, đăng ký, đăng xuất, đổi mật khẩu qua POST |
| app/Http/Controllers/AuthWebController.php | Đăng nhập điều hướng customer đến /danh-sach.html, kitchen đến /bep.html, admin đến /quan-tri/index.html |
| app/Http/Middleware/KhachHangTrangMiddleware.php | Đặt hàng, theo dõi và xác nhận hủy yêu cầu customer hoạt động |
| app/Http/Middleware/NhaBepMiddleware.php | Trang bếp yêu cầu kitchen hoạt động |
| app/Http/Middleware/QuanTriTrangMiddleware.php | Trang quản trị yêu cầu admin hoạt động |
| resources/views/partials/{khach-hang,nha-bep,quan-tri}/navigation.blade.php | Menu chính theo phân hệ |
| resources/views/khach-hang/gioi-thieu.blade.php | Liên kết giới thiệu han, binh, ana, trinh |
| resources/views/khach-hang/theo-doi-don.blade.php | QR nhận món, trạng thái thanh toán, xác nhận hủy |
| resources/views/nha-bep/bep.blade.php | Hàng đợi, QR, dữ liệu và liên kết chế độ thủ công |
| resources/views/quan-tri/thu-cong.blade.php | Chế độ thủ công: khung giờ, đơn hàng, thống kê |

## Lưu ý khi đưa vào báo cáo

- QR nhận món là khu vực trong trang theo dõi đơn và màn hình bếp, không phải trang thanh toán độc lập.
- Giỏ hàng và xác nhận xóa món không yêu cầu middleware customer. Đặt hàng, theo dõi đơn và xác nhận hủy có yêu cầu này.
- Đổi mật khẩu dùng chung cho ba vai trò đang hoạt động. Đăng xuất là hành động POST, không có trang độc lập.
- Menu bếp có liên kết đến trang theo dõi đơn khách hàng nhưng middleware chỉ cho customer vào. Sitemap không gán quyền customer cho kitchen. Đây là ghi nhận từ mã nguồn, không sửa code trong HS01.09.
- Không đưa các API JSON, POST/PUT/PATCH/DELETE, tài nguyên CSS/JS hoặc Blade partial vào Sitemap trang giao diện.
- Đây là kết quả rà soát tĩnh từ ZIP, không phải kết quả kiểm thử lại trên hosting.

Đề xuất chèn SM01 vào phần thiết kế điều hướng chính của báo cáo; SM02–SM04 dùng khi mô tả chi tiết từng phân hệ hoặc đưa vào phụ lục. Không thay ERD và Wireframe trong nhiệm vụ này.

## Tệp sơ đồ

- [SM01_TongQuan – PNG](SM01_TongQuan.png) · [SVG](SM01_TongQuan.svg)
- [SM02_KhachHang – PNG](SM02_KhachHang.png) · [SVG](SM02_KhachHang.svg)
- [SM03_NhaBep – PNG](SM03_NhaBep.png) · [SVG](SM03_NhaBep.svg)
- [SM04_QuanTri – PNG](SM04_QuanTri.png) · [SVG](SM04_QuanTri.svg)
- [Nguồn Draw.io](CampusBite_Sitemap.drawio)
