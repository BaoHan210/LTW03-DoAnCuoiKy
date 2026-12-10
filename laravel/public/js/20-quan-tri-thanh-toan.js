document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const API = '/api/admin/thanh-toan';

    const el = id => document.getElementById(id);

    const tbody = el('payment-table-body');

    const detail = el('payment-detail-content');

    const formLoc = document.querySelector(
        '.payment-search-section .admin-filter-form'
    );

    if (!tbody || !detail || !formLoc) return;

    let phienDanhSach = 0;
    let phienChiTiet = 0;

    // 1. Quy uoc trang thai
    const PHUONG_THUC = {
        tien_mat: 'Tiền mặt',
        momo: 'MoMo Sandbox'
    };

    const TRANG_THAI = {
        thanh_cong: 'Thành công',
        cho_thanh_toan: 'Đang chờ'
    };

    const TRANG_THAI_DON = {
        moi: 'Mới',
        dang_lam: 'Đang làm',
        san_sang: 'Sẵn sàng',
        da_nhan: 'Đã nhận',
        da_huy: 'Đã hủy'
    };

    const THANH_TOAN_DON = {
        chua_thanh_toan: 'Chưa thanh toán',
        da_thanh_toan: 'Đã thanh toán'
    };

    // 2. Tien ich
    function tien(value) {
        return Number(value ?? 0)
            .toLocaleString('vi-VN') + 'đ';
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

    function ngay(value) {
        if (!value) return '—';

        return value.slice(0, 10)
            .split('-')
            .reverse()
            .join('/');
    }

    function layLoi(k) {
        const errors = Object.values(
            k?.errors || {}
        ).flat().filter(x => typeof x === 'string');

        return errors.length
            ? errors.join(' ')
            : k?.message || 'Đã xảy ra lỗi.';
    }

    function thongBao(message, thanhCong = true) {
        const box = el('payment-message');

        box.textContent = message;

        box.style.color = thanhCong
            ? '#15803d'
            : '#b91c1c';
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

    function nhanPhuongThuc(value) {
        return tao(
            'span',
            PHUONG_THUC[value] || value || '—',
            'payment-method-tag ' + (
                value === 'tien_mat'
                    ? 'tag-cash'
                    : value === 'momo'
                        ? 'tag-momo'
                        : ''
            )
        );
    }

    function nhanTrangThai(value) {
        return tao(
            'span',
            TRANG_THAI[value] || value || '—',
            'status ' + (
                value === 'thanh_cong'
                    ? 'status-ready'
                    : 'status-preparing'
            )
        );
    }

    // 4. Tai thong ke thanh toan
    async function taiThongKe() {
        const ids = {
            'payment-stat-total': 'tong_giao_dich',

            'payment-stat-success': 'thanh_cong',

            'payment-stat-pending': 'cho_thanh_toan',

            'payment-stat-unpaid': 'don_chua_thanh_toan',

            'payment-stat-amount': 'tong_tien_da_thu'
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
                el(id).textContent =
                    key === 'tong_tien_da_thu'
                        ? tien(k.data[key])
                        : (k.data[key] ?? 0);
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

    // 5. Hien thi danh sach giao dich
    function hienThiDanhSach(danhSach) {
        tbody.replaceChildren();

        if (!danhSach.length) {
            const tr = tao('tr');

            const td = taoO(
                tr,
                'Không tìm thấy giao dịch phù hợp.'
            );

            td.colSpan = 8;

            tbody.appendChild(tr);

            return;
        }

        danhSach.forEach(tt => {
            const tr = tao('tr');

            taoO(
                tr,
                tt.ma_yeu_cau || '—',
                'transaction-code'
            );

            taoO(
                tr,
                tt.don_hang?.ma_don || '—'
            );

            taoO(
                tr,
                tt.don_hang?.khach_hang?.ho_ten || '—'
            );

            taoO(tr, '').appendChild(
                nhanPhuongThuc(tt.cong_thanh_toan)
            );

            taoO(
                tr,
                tien(tt.so_tien),
                'admin-price'
            );

            taoO(tr, '').appendChild(
                nhanTrangThai(tt.trang_thai)
            );

            taoO(
                tr,
                ngayGio(
                    tt.thoi_gian_thanh_toan
                    || tt.created_at
                ),
                'transaction-time'
            );

            taoO(tr, '').appendChild(
                taoNut('Xem chi tiết', () => {
                    taiChiTiet(tt.id);
                })
            );

            tbody.appendChild(tr);
        });
    }

    // 6. Phan trang
    function hienThiPhanTrang(data) {
        const box = el('payment-pagination');

        box.replaceChildren();

        const truoc = taoNut(
            'Trang trước',
            () => taiDanhSach(data.current_page - 1)
        );

        truoc.disabled = data.current_page <= 1;

        const info = tao(
            'span',
            `Trang ${data.current_page}/${data.last_page}`
            + ` — ${data.total} giao dịch`
        );

        const sau = taoNut(
            'Trang sau',
            () => taiDanhSach(data.current_page + 1)
        );

        sau.disabled =
            data.current_page >= data.last_page;

        box.append(truoc, info, sau);
    }

    // 7. Goi API danh sach va bo loc
    async function taiDanhSach(page = 1) {
        const phien = ++phienDanhSach;

        const params = new URLSearchParams();

        params.set('page', page);
        params.set('moi_trang', 10);

        const boLoc = {
            tu_khoa:
                el('payment-keyword').value.trim(),

            cong_thanh_toan:
                el('payment-method').value,

            trang_thai:
                el('transaction-status').value,

            ngay_giao_dich:
                el('transaction-date').value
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
                'Không tải được giao dịch: ' + err.message
            );

            td.colSpan = 8;

            tbody.appendChild(tr);

            el('payment-pagination').replaceChildren();
        }
    }

    // 8. Tao thong tin chi tiet
    function themThongTin(dl, label, value) {
        const group = tao('div');

        group.append(
            tao('dt', label),
            tao('dd', value ?? '—')
        );

        dl.appendChild(group);
    }

    function themDoiChieu(list, label, dat) {
        const li = tao(
            'li',
            (dat ? '✓ ' : '✗ ') + label
        );

        li.style.color = dat
            ? '#15803d'
            : '#b91c1c';

        list.appendChild(li);
    }

    // 9. Hien thi chi tiet giao dich
    function hienThiChiTiet(tt) {
        detail.replaceChildren();

        const don = tt.don_hang;

        const dc = tt.doi_chieu || {};

        const card = tao(
            'article',
            '',
            'order-detail-card'
        );

        // Tieu de
        const header = tao(
            'header',
            '',
            'admin-order-detail-header'
        );

        header.append(
            tao(
                'h3',
                'Giao dịch ' + (tt.ma_yeu_cau || tt.id)
            ),
            nhanTrangThai(tt.trang_thai)
        );

        card.appendChild(header);

        // Thong tin giao dich
        card.appendChild(
            tao('h4', 'Thông tin giao dịch')
        );

        const dl = tao(
            'dl',
            '',
            'admin-order-information'
        );

        themThongTin(
            dl,
            'Mã giao dịch',
            tt.ma_yeu_cau || '—'
        );

        themThongTin(
            dl,
            'Mã đơn hàng',
            don?.ma_don || '—'
        );

        themThongTin(
            dl,
            'Khách hàng',
            don?.khach_hang?.ho_ten || '—'
        );

        themThongTin(
            dl,
            'Email',
            don?.khach_hang?.email || '—'
        );

        themThongTin(
            dl,
            'Số điện thoại',
            don?.khach_hang?.so_dien_thoai || '—'
        );

        themThongTin(
            dl,
            'Phương thức thanh toán',
            PHUONG_THUC[tt.cong_thanh_toan]
                || tt.cong_thanh_toan
        );

        themThongTin(
            dl,
            'Số tiền giao dịch',
            tien(tt.so_tien)
        );

        themThongTin(
            dl,
            'Tổng tiền đơn hàng',
            don ? tien(don.tong_tien) : '—'
        );

        themThongTin(
            dl,
            'Trạng thái giao dịch',
            TRANG_THAI[tt.trang_thai]
                || tt.trang_thai
        );

        themThongTin(
            dl,
            'Trạng thái đơn hàng',
            TRANG_THAI_DON[don?.trang_thai]
                || don?.trang_thai
                || '—'
        );

        themThongTin(
            dl,
            'Thanh toán đơn hàng',
            THANH_TOAN_DON[
                don?.trang_thai_thanh_toan
            ] || don?.trang_thai_thanh_toan || '—'
        );

        themThongTin(
            dl,
            'Thời gian tạo giao dịch',
            ngayGio(tt.created_at)
        );

        themThongTin(
            dl,
            'Thời gian thanh toán',
            ngayGio(tt.thoi_gian_thanh_toan)
        );

        if (tt.suat_nhan) {
            const suat = tt.suat_nhan;

            themThongTin(
                dl,
                'Khung giờ nhận món',
                ngay(suat.ngay_nhan)
                + ' | '
                + String(suat.gio_bat_dau).slice(0, 5)
                + ' - '
                + String(suat.gio_ket_thuc).slice(0, 5)
            );
        }

        card.appendChild(dl);

        // Doi chieu giao dich
        const doiChieu = tao(
            'div',
            '',
            'admin-notice'
        );

        doiChieu.appendChild(
            tao('h4', 'Kết quả đối chiếu')
        );

        const list = tao('ul');

        themDoiChieu(
            list,
            'Số tiền khớp với tổng tiền đơn hàng',
            dc.khop_so_tien === true
        );

        themDoiChieu(
            list,
            'Phương thức thanh toán khớp',
            dc.khop_phuong_thuc === true
        );

        themDoiChieu(
            list,
            'Đơn hàng đã thanh toán',
            dc.don_da_thanh_toan === true
        );

        themDoiChieu(
            list,
            'Có đúng một giao dịch thành công',
            dc.so_giao_dich_thanh_cong === 1
        );

        doiChieu.appendChild(list);

        const ketLuan = tao(
            'strong',
            dc.hop_le === true
                ? 'Đối chiếu: Hợp lệ'
                : tt.trang_thai === 'cho_thanh_toan'
                    ? 'Đối chiếu: Chưa hoàn tất thanh toán'
                    : 'Đối chiếu: Cần kiểm tra'
        );

        ketLuan.style.color =
            dc.hop_le === true
                ? '#15803d'
                : '#b45309';

        doiChieu.appendChild(ketLuan);

        card.appendChild(doiChieu);

        // Dong chi tiet
        card.appendChild(
            taoNut('Đóng chi tiết', () => {
                phienChiTiet++;

                detail.replaceChildren(
                    tao(
                        'p',
                        'Chọn một giao dịch để xem chi tiết.'
                    )
                );
            })
        );

        detail.appendChild(card);
    }

    // 10. Tai chi tiet giao dich
    async function taiChiTiet(id) {
        const phien = ++phienChiTiet;

        detail.replaceChildren(
            tao('p', 'Đang tải chi tiết giao dịch...')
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

            el('payment-detail-section').scrollIntoView({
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

    // 11. Xu ly tim kiem va bo loc
    formLoc.addEventListener('submit', e => {
        e.preventDefault();

        taiDanhSach(1);
    });

    [
        'payment-method',
        'transaction-status',
        'transaction-date'
    ].forEach(id => {
        el(id).addEventListener('change', () => {
            taiDanhSach(1);
        });
    });

    // 12. Khoi tao trang
    Promise.all([
        taiThongKe(),
        taiDanhSach(1)
    ]);
});