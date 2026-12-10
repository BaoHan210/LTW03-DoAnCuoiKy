document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const el = id => document.getElementById(id);

    if (!el('dash-total-orders')) return;

    const STATUS = {
        moi: 'Mới',
        dang_lam: 'Đang làm',
        san_sang: 'Sẵn sàng',
        da_nhan: 'Đã nhận',
        da_huy: 'Đã hủy'
    };

    const STATUS_CLASS = {
        moi: 'status-new',
        dang_lam: 'status-preparing',
        san_sang: 'status-ready',
        da_nhan: 'status-completed',
        da_huy: 'status-cancelled'
    };

    function tien(value) {
        return Number(value ?? 0)
            .toLocaleString('vi-VN') + 'đ';
    }

    function ngay(value) {
        return value
            ? value.slice(0, 10).split('-').reverse().join('/')
            : '—';
    }

    function tao(tag, text = '', className = '') {
        const node = document.createElement(tag);

        node.textContent = text ?? '';

        if (className) node.className = className;

        return node;
    }

    function taoO(row, value, css = '') {
        const td = tao('td', value, css);
        row.appendChild(td);
        return td;
    }

    // Bieu do thanh ngang dung HTML progress
    function veBieuDo(id, items, dinhDang, donVi = '') {

        const types = {
            'dash-order-chart': 'doughnut',
            'dash-role-chart': 'bar',
            'dash-revenue-chart': 'bar'
        };

        const titles = {
            'dash-order-chart': 'Trạng thái đơn hàng',
            'dash-role-chart': 'Tài khoản theo vai trò',
            'dash-revenue-chart': 'Doanh thu 7 ngày gần nhất'
        };

        if (window.CampusBiteCharts?.render(id, items, {
            type: types[id] || 'bar',
            title: titles[id],
            integer: id !== 'dash-revenue-chart',
            format: value => dinhDang(value) + donVi
        })) {
            return;
        }


        const box = el(id);

        box.replaceChildren();

        if (!items.length) {
            box.appendChild(tao('p', 'Chưa có dữ liệu.'));
            return;
        }

        const max = Math.max(
            1,
            ...items.map(x => Number(x.value) || 0)
        );

        items.forEach(item => {
            const row = tao(
                'div', '', 'report-progress-row'
            );

            const label = tao(
                'div', '', 'report-progress-label'
            );

            label.append(
                tao('span', item.label),
                tao('strong', dinhDang(item.value) + donVi)
            );

            const bar = tao(
                'progress',
                '',
                'report-progress ' +
                    (item.css || 'progress-ready')
            );

            bar.max = max;
            bar.value = Number(item.value) || 0;

            bar.setAttribute(
                'aria-label',
                item.label + ': ' + dinhDang(item.value)
            );

            row.append(label, bar);

            box.appendChild(row);
        });
    }

    function hienThiDonHang(ds) {
        const body = el('dash-order-body');

        body.replaceChildren();

        if (!ds.length) {
            const tr = tao('tr');
            const td = taoO(tr, 'Chưa có đơn hàng.');
            td.colSpan = 6;
            body.appendChild(tr);
            return;
        }

        ds.forEach(don => {
            const tr = tao('tr');

            taoO(tr, don.ma_don);
            taoO(tr, don.khach_hang || '—');

            const suat = don.suat_nhan;

            taoO(
                tr,
                suat
                    ? ngay(suat.ngay_nhan) + ' | ' +
                      suat.gio_bat_dau.slice(0, 5) + ' - ' +
                      suat.gio_ket_thuc.slice(0, 5)
                    : '—'
            );

            taoO(tr, tien(don.tong_tien), 'admin-price');

            const status = tao(
                'span',
                STATUS[don.trang_thai] || don.trang_thai,
                'status ' +
                    (STATUS_CLASS[don.trang_thai] || '')
            );

            taoO(tr, '').appendChild(status);

            const link = tao(
                'a',
                'Xem đơn',
                'button button-secondary admin-small-button'
            );

            link.href = 'don-hang.html';

            taoO(tr, '').appendChild(link);

            body.appendChild(tr);
        });
    }

    async function taiDashboard() {
        try {
            const k = await goiApi(
                'GET',
                '/api/admin/dashboard'
            );

            if (!k.success) {
                throw new Error(
                    k.message || 'Không tải được tổng quan.'
                );
            }

            const d = k.data;

            const ids = {
                'dash-total-orders': d.tong_don_hang,
                'dash-processing': d.don_dang_xu_ly,
                'dash-revenue': tien(d.tong_doanh_thu),
                'dash-active-dishes': d.mon_dang_ban,
                'dash-users': d.tong_tai_khoan,
                'dash-categories': d.tong_danh_muc,
                'dash-completed': d.don_hoan_thanh,
                'dash-total-dishes': d.tong_mon_an,
                'dash-today-orders': d.don_hom_nay,
                'dash-today-revenue': tien(
                    d.doanh_thu_hom_nay
                )
            };

            Object.entries(ids).forEach(([id, value]) => {
                el(id).textContent = value ?? '—';
            });

            hienThiDonHang(d.don_hang_gan_day || []);

            const orderItems = Object.entries(STATUS)
                .map(([key, label]) => ({
                    label,
                    value: d.trang_thai_don_hang?.[key] ?? 0
                }));

            veBieuDo(
                'dash-order-chart',
                orderItems,
                x => Number(x).toLocaleString('vi-VN'),
                ' đơn'
            );

            const roles = [
                {
                    label: 'Quản trị viên',
                    value: d.tai_khoan_theo_vai_tro?.admin ?? 0
                },
                {
                    label: 'Khách hàng',
                    value: d.tai_khoan_theo_vai_tro?.customer ?? 0
                },
                {
                    label: 'Nhân viên bếp',
                    value: d.tai_khoan_theo_vai_tro?.kitchen ?? 0
                }
            ];

            veBieuDo(
                'dash-role-chart',
                roles,
                x => Number(x).toLocaleString('vi-VN'),
                ' tài khoản'
            );

            el('dash-updated').textContent =
                'Cập nhật: ' +
                new Date(d.thoi_gian_cap_nhat)
                    .toLocaleString('vi-VN', {
                        timeZone: 'Asia/Ho_Chi_Minh'
                    });

        } catch (err) {
            el('dash-message').textContent = err.message;

            const body = el('dash-order-body');
            body.replaceChildren();

            const tr = tao('tr');
            const td = taoO(tr, 'Không tải được dữ liệu.');
            td.colSpan = 6;
            body.appendChild(tr);
        }
    }

    // Doanh thu mac dinh 7 ngay gan nhat
    async function taiDoanhThu() {
        try {
            const k = await goiApi(
                'GET',
                '/api/admin/thong-ke'
            );

            if (!k.success) {
                throw new Error(
                    k.message || 'Không tải được doanh thu.'
                );
            }

            const items = (
                k.data.doanh_thu_theo_ngay || []
            ).map(item => ({
                label: ngay(item.ngay),
                value: item.doanh_thu
            }));

            veBieuDo(
                'dash-revenue-chart',
                items,
                tien
            );

        } catch (err) {
            el('dash-revenue-chart').textContent =
                err.message;
        }
    }

    Promise.all([
        taiDashboard(),
        taiDoanhThu()
    ]);
});
