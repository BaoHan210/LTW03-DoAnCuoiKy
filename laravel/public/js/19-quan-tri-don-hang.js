document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const API = '/api/admin/don-hang';

    const el = id => document.getElementById(id);

    const tbody = el('order-table-body');

    const detail = el('order-detail-content');

    const formLoc = document.querySelector(
        '.order-search-section .admin-filter-form'
    );

    if (!tbody || !detail || !formLoc) return;

    let phienDanhSach = 0;
    let phienChiTiet = 0;

    // 1. Nhan trang thai
    const TRANG_THAI = {
        moi: 'Mới',
        dang_lam: 'Đang làm',
        san_sang: 'Sẵn sàng',
        da_nhan: 'Đã nhận',
        da_huy: 'Đã hủy'
    };

    const LOP_TRANG_THAI = {
        moi: 'status-new',
        dang_lam: 'status-preparing',
        san_sang: 'status-ready',
        da_nhan: 'status-completed',
        da_huy: 'status-cancelled'
    };

    const THANH_TOAN = {
        chua_thanh_toan: 'Chưa thanh toán',
        da_thanh_toan: 'Đã thanh toán'
    };

    const HINH_THUC = {
        tai_quay: 'Nhận tại quầy',
        giao_tan_noi: 'Giao trong khuôn viên'
    };

    const PHUONG_THUC = {
        tien_mat: 'Tiền mặt',
        momo: 'MoMo'
    };

    const GIAO_DICH = {
        thanh_cong: 'Thành công',
        cho_thanh_toan: 'Chờ thanh toán'
    };

    // 2. Tien ich dinh dang
    function tien(value) {
        return Number(value || 0)
            .toLocaleString('vi-VN') + 'đ';
    }

    function ngay(value) {
        if (!value) return '—';

        return value.slice(0, 10)
            .split('-').reverse().join('/');
    }

    function ngayGio(value) {
        if (!value) return '—';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) {
            return value;
        }

        return date.toLocaleString('vi-VN', {
            timeZone: 'Asia/Ho_Chi_Minh'
        });
    }

    function khungGio(suat) {
        if (!suat) return '—';

        return ngay(suat.ngay_nhan)
            + ' | '
            + String(suat.gio_bat_dau).slice(0, 5)
            + ' - '
            + String(suat.gio_ket_thuc).slice(0, 5);
    }

    function thongBao(message, thanhCong = true) {
        const box = el('order-message');

        box.textContent = message;

        box.style.color = thanhCong
            ? '#15803d'
            : '#b91c1c';
    }

    function layLoi(k) {
        const errors = Object.values(
            k?.errors || {}
        ).flat().filter(x => typeof x === 'string');

        return errors.length
            ? errors.join(' ')
            : k?.message || 'Đã xảy ra lỗi.';
    }

    // 3. Tao phan tu HTML an toan
    function tao(tag, text = '', className = '') {
        const node = document.createElement(tag);

        node.textContent = text ?? '';

        if (className) {
            node.className = className;
        }

        return node;
    }

    function taoO(row, value, className = '') {
        const td = tao('td', value, className);

        row.appendChild(td);

        return td;
    }

    function taoNut(text, callback) {
        const button = tao(
            'button',
            text,
            'button button-secondary admin-small-button'
        );

        button.type = 'button';

        button.addEventListener('click', callback);

        return button;
    }

    function nhanDonHang(state) {
        return tao(
            'span',
            TRANG_THAI[state] || state || '—',
            'status ' + (LOP_TRANG_THAI[state] || '')
        );
    }

    function nhanThanhToan(state) {
        return tao(
            'span',
            THANH_TOAN[state] || state || '—',
            'status ' + (
                state === 'da_thanh_toan'
                    ? 'status-ready'
                    : 'status-preparing'
            )
        );
    }

    // 4. Tai thong ke
    async function taiThongKe() {
        const ids = {
            'order-stat-total': 'tong_don_hang',
            'order-stat-new': 'moi',
            'order-stat-processing': 'dang_thuc_hien',
            'order-stat-completed': 'da_nhan',
            'order-stat-cancelled': 'da_huy'
        };

        try {
            const k = await goiApi(
                'GET',
                API + '/thong-ke'
            );

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            Object.entries(ids).forEach(([id, key]) => {
                el(id).textContent = k.data[key] ?? 0;
            });

        } catch (err) {
            Object.keys(ids).forEach(id => {
                el(id).textContent = '—';
            });

            thongBao(
                'Không tải được thống kê: ' + err.message,
                false
            );
        }
    }

    // 5. Hien thi danh sach don
    function hienThiDanhSach(danhSach) {
        tbody.replaceChildren();

        if (!danhSach.length) {
            const tr = tao('tr');

            const td = taoO(
                tr,
                'Không tìm thấy đơn hàng phù hợp.'
            );

            td.colSpan = 8;

            tbody.appendChild(tr);

            return;
        }

        danhSach.forEach(don => {
            const tr = tao('tr');

            taoO(
                tr,
                don.ma_don,
                'admin-order-code'
            );

            taoO(
                tr,
                don.khach_hang?.ho_ten || '—'
            );

            taoO(
                tr,
                khungGio(don.suat_nhan),
                'admin-order-time'
            );

            taoO(
                tr,
                HINH_THUC[don.hinh_thuc_nhan]
                    || don.hinh_thuc_nhan
            );

            taoO(
                tr,
                tien(don.tong_tien),
                'admin-price'
            );

            taoO(tr, '').appendChild(
                nhanDonHang(don.trang_thai)
            );

            taoO(tr, '').appendChild(
                nhanThanhToan(
                    don.trang_thai_thanh_toan
                )
            );

            taoO(tr, '').appendChild(
                taoNut('Xem chi tiết', () => {
                    taiChiTiet(don.id);
                })
            );

            tbody.appendChild(tr);
        });
    }

    // 6. Phan trang
    function hienThiPhanTrang(data) {
        const box = el('order-pagination');

        box.replaceChildren();

        const truoc = taoNut(
            'Trang trước',
            () => taiDanhSach(data.current_page - 1)
        );

        truoc.disabled = data.current_page <= 1;

        const info = tao(
            'span',
            `Trang ${data.current_page}/${data.last_page}`
            + ` — ${data.total} đơn hàng`
        );

        const sau = taoNut(
            'Trang sau',
            () => taiDanhSach(data.current_page + 1)
        );

        sau.disabled =
            data.current_page >= data.last_page;

        box.append(truoc, info, sau);
    }

    // 7. Tai danh sach va bo loc
    async function taiDanhSach(page = 1) {
        const phien = ++phienDanhSach;

        const params = new URLSearchParams();

        params.set('page', page);
        params.set('moi_trang', 10);

        const boLoc = {
            tu_khoa: el('order-keyword').value.trim(),

            trang_thai: el('order-status').value,

            trang_thai_thanh_toan:
                el('payment-status').value,

            hinh_thuc_nhan:
                el('fulfillment-type').value,

            ngay_dat: el('order-date').value
        };

        Object.entries(boLoc).forEach(([key, value]) => {
            if (value) {
                params.set(key, value);
            }
        });

        try {
            const k = await goiApi(
                'GET',
                API + '?' + params.toString()
            );

            if (phien !== phienDanhSach) return;

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            const data = k.data;

            if (page > data.last_page) {
                return taiDanhSach(data.last_page);
            }

            hienThiDanhSach(data.data || []);

            hienThiPhanTrang(data);

        } catch (err) {
            if (phien !== phienDanhSach) return;

            tbody.replaceChildren();

            const tr = tao('tr');

            const td = taoO(
                tr,
                'Không tải được danh sách: ' + err.message
            );

            td.colSpan = 8;

            tbody.appendChild(tr);

            el('order-pagination').replaceChildren();
        }
    }

    // 8. Tao thong tin chi tiet
    function themThongTin(dl, label, value) {
        const group = tao('div');

        group.append(
            tao('dt', label),
            tao('dd', value || '—')
        );

        dl.appendChild(group);
    }

    // 9. Tao bang du lieu
    function taoBang(caption, headers) {
        const wrap = tao(
            'div',
            '',
            'admin-table-scroll'
        );

        wrap.tabIndex = 0;

        wrap.setAttribute('role', 'region');

        wrap.setAttribute('aria-label', caption);

        const table = tao(
            'table',
            '',
            'admin-table order-items-table'
        );

        table.appendChild(tao('caption', caption));

        const thead = tao('thead');

        const tr = tao('tr');

        headers.forEach(label => {
            const th = tao('th', label);

            th.scope = 'col';

            tr.appendChild(th);
        });

        thead.appendChild(tr);

        table.appendChild(thead);

        const body = tao('tbody');

        table.appendChild(body);

        wrap.appendChild(table);

        return { wrap, body };
    }

    // 10. Hien thi chi tiet don hang
    function hienThiChiTiet(don) {
        detail.replaceChildren();

        const card = tao(
            'article',
            '',
            'order-detail-card detail-' + (
                {
                    moi: 'new',
                    dang_lam: 'preparing',
                    san_sang: 'ready',
                    da_nhan: 'completed',
                    da_huy: 'cancelled'
                }[don.trang_thai] || 'new'
            )
        );

        card.style.gridColumn = '1 / -1';

        // Tieu de
        const header = tao(
            'header',
            '',
            'admin-order-detail-header'
        );

        header.append(
            tao('h3', 'Đơn hàng ' + don.ma_don),
            nhanDonHang(don.trang_thai)
        );

        card.appendChild(header);

        // Thong tin chung
        const dl = tao(
            'dl',
            '',
            'admin-order-information'
        );

        themThongTin(
            dl,
            'Khách hàng',
            don.khach_hang?.ho_ten
        );

        themThongTin(
            dl,
            'Email',
            don.khach_hang?.email
        );

        themThongTin(
            dl,
            'Số điện thoại',
            don.khach_hang?.so_dien_thoai
        );

        themThongTin(
            dl,
            'Ngày đặt',
            ngayGio(don.ngay_dat)
        );

        themThongTin(
            dl,
            'Khung giờ nhận',
            khungGio(don.suat_nhan)
        );

        themThongTin(
            dl,
            'Hình thức nhận',
            HINH_THUC[don.hinh_thuc_nhan]
                || don.hinh_thuc_nhan
        );

        themThongTin(
            dl,
            'Địa điểm nhận',
            don.vi_tri_giao || (
                don.hinh_thuc_nhan === 'tai_quay'
                    ? 'Quầy nhận món'
                    : '—'
            )
        );

        themThongTin(
            dl,
            'Phương thức thanh toán',
            PHUONG_THUC[don.phuong_thuc_thanh_toan]
                || don.phuong_thuc_thanh_toan
        );

        themThongTin(
            dl,
            'Trạng thái thanh toán',
            THANH_TOAN[don.trang_thai_thanh_toan]
                || don.trang_thai_thanh_toan
        );

        themThongTin(
            dl,
            'Ghi chú đơn hàng',
            don.ghi_chu || 'Không có'
        );

        card.appendChild(dl);

        // Chi tiet mon an
        card.appendChild(
            tao('h4', 'Món ăn trong đơn')
        );

        const mon = taoBang(
            'Danh sách món ăn',
            [
                'Tên món',
                'Tùy chọn',
                'Số lượng',
                'Đơn giá',
                'Thành tiền'
            ]
        );

        (don.mon_an || []).forEach(item => {
            const tr = tao('tr');

            const ten = taoO(tr, item.ten_mon);

            if (item.ghi_chu) {
                ten.appendChild(
                    tao('p', 'Ghi chú: ' + item.ghi_chu)
                );
            }

            const tuyChon = (item.tuy_chon || [])
                .map(tc => {
                    return tc.ten_tuy_chon
                        + (
                            tc.gia_cong_them > 0
                                ? ' (+' + tien(tc.gia_cong_them) + ')'
                                : ''
                        );
                })
                .join(', ');

            taoO(tr, tuyChon || 'Không có');

            taoO(tr, item.so_luong);

            taoO(tr, tien(item.don_gia));

            taoO(
                tr,
                tien(item.thanh_tien),
                'admin-price'
            );

            mon.body.appendChild(tr);
        });

        card.appendChild(mon.wrap);

        // Tong tien
        const total = tao(
            'p',
            '',
            'admin-order-total'
        );

        total.append(
            tao('span', 'Tổng thanh toán: '),
            tao('strong', tien(don.tong_tien))
        );

        card.appendChild(total);

        // Lich su xu ly
        card.appendChild(
            tao('h4', 'Lịch sử xử lý đơn hàng')
        );

        const lichSu = taoBang(
            'Lịch sử trạng thái',
            [
                'Thời gian',
                'Người thực hiện',
                'Trạng thái cũ',
                'Trạng thái mới',
                'Ghi chú'
            ]
        );

        (don.lich_su || []).forEach(item => {
            const tr = tao('tr');

            taoO(tr, ngayGio(item.thoi_gian));

            taoO(
                tr,
                item.nguoi_thuc_hien || '—'
            );

            taoO(
                tr,
                TRANG_THAI[item.trang_thai_cu]
                    || item.trang_thai_cu
                    || '—'
            );

            taoO(tr, '').appendChild(
                nhanDonHang(item.trang_thai_moi)
            );

            taoO(tr, item.ghi_chu || '—');

            lichSu.body.appendChild(tr);
        });

        if (!(don.lich_su || []).length) {
            const tr = tao('tr');

            const td = taoO(
                tr,
                'Chưa có lịch sử xử lý.'
            );

            td.colSpan = 5;

            lichSu.body.appendChild(tr);
        }

        card.appendChild(lichSu.wrap);

        // Giao dich thanh toan
        card.appendChild(
            tao('h4', 'Giao dịch thanh toán')
        );

        const giaoDich = taoBang(
            'Danh sách giao dịch',
            [
                'Mã giao dịch',
                'Phương thức',
                'Số tiền',
                'Trạng thái',
                'Thời gian'
            ]
        );

        (don.giao_dich || []).forEach(item => {
            const tr = tao('tr');

            taoO(tr, item.ma_yeu_cau || '—');

            taoO(
                tr,
                PHUONG_THUC[item.cong_thanh_toan]
                    || item.cong_thanh_toan
            );

            taoO(tr, tien(item.so_tien));

            taoO(
                tr,
                GIAO_DICH[item.trang_thai]
                    || item.trang_thai
            );

            taoO(
                tr,
                ngayGio(item.thoi_gian_thanh_toan)
            );

            giaoDich.body.appendChild(tr);
        });

        if (!(don.giao_dich || []).length) {
            const tr = tao('tr');

            const td = taoO(
                tr,
                'Chưa có giao dịch thanh toán.'
            );

            td.colSpan = 5;

            giaoDich.body.appendChild(tr);
        }

        card.appendChild(giaoDich.wrap);

        card.appendChild(
            taoNut('Đóng chi tiết', () => {
                phienChiTiet++;

                detail.replaceChildren(
                    tao(
                        'p',
                        'Chọn một đơn hàng để xem chi tiết.'
                    )
                );
            })
        );

        detail.appendChild(card);
    }

    // 11. Tai chi tiet don hang
    async function taiChiTiet(id) {
        const phien = ++phienChiTiet;

        detail.replaceChildren(
            tao('p', 'Đang tải chi tiết đơn hàng...')
        );

        try {
            const k = await goiApi(
                'GET',
                API + '/' + id
            );

            if (phien !== phienChiTiet) return;

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            hienThiChiTiet(k.data);

            el('order-detail-section').scrollIntoView({
                behavior: 'smooth'
            });

        } catch (err) {
            if (phien !== phienChiTiet) return;

            detail.replaceChildren(
                tao(
                    'p',
                    'Không tải được chi tiết: ' + err.message
                )
            );
        }
    }

    // 12. Xu ly bo loc
    formLoc.addEventListener('submit', e => {
        e.preventDefault();

        taiDanhSach(1);
    });

    [
        'order-status',
        'payment-status',
        'fulfillment-type',
        'order-date'
    ].forEach(id => {
        el(id).addEventListener('change', () => {
            taiDanhSach(1);
        });
    });

    // 13. Khoi tao trang
    Promise.all([
        taiThongKe(),
        taiDanhSach(1)
    ]);
});
