# Bảng tổng hợp kết quả CampusBite

| Mã | Hạng mục | Kết quả | Căn cứ / mức xác nhận |
|---|---|---|---|
| HS01.01 | Regression cuối | 263/263; 1.885 assertions; 18,630 giây; exit 0 | Log trực tiếp RS-Regression-263.txt lưu trong hồ sơ HS01 nội bộ; không đưa log thô lên GitHub |
| HS01.02 | RS05 tranh suất cuối | 1 thành công, 1 bị từ chối; sức chứa 1/1 | [README Laravel](../../laravel/README.md); tầng nghiệp vụ/controller với MySQL độc lập |
| HS01.02 | RS05 giao QR đồng thời | 1 thành công, 1 bị từ chối; 1 lịch sử giao, 1 thanh toán | [README Laravel](../../laravel/README.md); không phải HTTP đồng thời đầy đủ |
| HS01.03 | RS06 không JS | Nhà bếp 6/6, quản trị 10/10 | [README Laravel](../../laravel/README.md) |
| HS01.03 | RS06 QR và tiền mặt | 10/10 | [README Laravel](../../laravel/README.md), kiểm thử thủ công |
| HS01.03 | RS06 responsive, W3C, Lighthouse | 360px đạt; 11 HTML 0 lỗi; Lighthouse đạt ngưỡng 90 theo xác nhận | [README Laravel](../../laravel/README.md); không có log/ảnh riêng đợt RS cuối trong nguồn đã kiểm tra |
| HS01.03 | Composer Audit | 0 cảnh báo lỗ hổng tại thời điểm kiểm tra | [README Laravel](../../laravel/README.md) |
| HS01.04 | Hosting | Alwaysdata, PHP 8.5, MariaDB 11.8, Laravel 12.77.0, 8 migration, 7 tài khoản, 112 khung giờ, 2 đơn mẫu | [README triển khai Trinh](../../evidence/hosting-trinh/README.md); ảnh trang chủ trong HS01 |
| HS01.05 | C8 | 11/11 theo A Na; chưa phát hiện lỗi cần sửa | [Thông báo nhóm + 15 ảnh](../../evidence/c8-ana/README.md); chưa có checklist từng mục độc lập |
| HS01.06 | ERD, lược đồ | Có ERD và schema trong snapshot | File nguồn; không khẳng định đối chiếu live DB |
| HS01.07 | Wireframe | 12 ảnh + HTML | File nguồn, tái dựng |
| HS01.08 | Use Case | 4 sơ đồ | PNG/SVG/Draw.io |
| HS01.09 | Sitemap | 4 sơ đồ | PNG/SVG/Draw.io |
| HS01.10 | Tổng hợp | Đã đóng gói, còn các giới hạn nêu trong README | Hồ sơ HS01 nội bộ |

## Kết quả lịch sử — không cộng dồn với regression cuối

- C7 E2E: 76/76, 466 assertions, commit db1ff59, theo báo cáo E2E ngày 10/12/2026.
- HT06: 222 test, 1.660 assertions; W3C 26 response + 26 DOM, 0 lỗi/cảnh báo, theo log tương ứng.
- HT07: 233 test, 1.713 assertions, theo log tương ứng.
- C2: 26 ảnh W3C và 26 ảnh Lighthouse.
- HT05: 3 vai trò, 7 tài khoản, 30 món, 112 khung giờ, 2 đơn; 5 nhóm kiểm tra tính toàn vẹn trả 0 lỗi trong log lịch sử. Không dùng số liệu này thay thống kê hiện hành của hosting.

**Lưu ý báo cáo:** Chỉ QR nhận món, không phải thanh toán QR; bản cuối chỉ thu tiền mặt, không mô tả MoMo là tích hợp đang hoạt động. Kết quả an toàn chỉ trong phạm vi kiểm thử, không khẳng định hệ thống không có bất kỳ lỗ hổng nào.

## Phiên bản và giới hạn

- Commit triển khai ghi nhận: `557184f`; snapshot đối chiếu thiết kế và tài liệu: `93775b5`. Các tài liệu HS02 không thay đổi code nghiệp vụ. Commit sau merge PR tài liệu và commit nộp cuối sẽ xác định bằng Git thực tế.
- Không chạy lại PHPUnit, kiểm thử hosting hoặc Composer Audit trong HS02; đây là tổng hợp kết quả đã ghi nhận. Log regression cuối giữ trong hồ sơ nội bộ HS01.
- Các kết quả RS05/RS06 dựa một phần trên README; C8 dựa báo cáo thành viên và ảnh, chưa có checklist gốc từng mục.
