document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const el = id => document.getElementById(id);

    const form = document.querySelector(
        '.statistics-filter .admin-filter-form'
    );

    if (!form || !el('report-revenue-body')) return;

    const API = '/api/admin/thong-ke';

    let phienTai = 0;

    const STATUS = {
        moi: 'Mới',
        dang_lam: 'Đang làm',
        san_sang: 'Sẵn sàng',
        da_nhan: 'Đã nhận',
        da_huy: 'Đã hủy'
    };

    const STATUS_CSS = {
        moi: 'progress-new',
        dang_lam: 'progress-preparing',
        san_sang: 'progress-ready',
        da_nhan: 'progress-completed',
        da_huy: 'progress-cancelled'
    };

    const PAYMENT = {
        tien_mat: 'Tiền mặt',
        momo: 'MoMo Sandbox'
    };

    const FULFILLMENT = {
        tai_quay: 'Nhận tại quầy',
        giao_tan_noi: 'Giao trong khuôn viên'
    };

    function so(value) {
        return Number(value ?? 0)
            .toLocaleString('vi-VN');
    }

    function tien(value) {
        return so(value) + 'đ';
    }

    function phanTram(value) {
        return so(value) + '%';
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

    function thongBao(message, error = false) {
        const box = el('report-message');

        box.textContent = message;

        box.style.color = error
            ? '#b91c1c'
            : '#15803d';
    }

    function layLoi(k) {
        const errors = Object.values(
            k?.errors || {}
        ).flat().filter(x => typeof x === 'string');

        return errors.length
            ? errors.join(' ')
            : k?.message || 'Không tải được báo cáo.';
    }

    // 1. Bang du lieu
    function veBang(id, rows, cols) {
        const body = el(id);

        body.replaceChildren();

        if (!rows.length) {
            const tr = tao('tr');

            const td = tao('td', 'Không có dữ liệu.');

            td.colSpan = cols;

            tr.appendChild(td);
            body.appendChild(tr);
            return;
        }

        rows.forEach(row => {
            const tr = tao('tr');

            row.forEach(value => {
                tr.appendChild(tao('td', value));
            });

            body.appendChild(tr);
        });
    }

    // 2. Thong ke tong quan
    function veTongQuan(d) {
        const t = d.tong_quan;

        const ids = {
            'report-revenue': tien(t.tong_doanh_thu),
            'report-orders': so(t.tong_don_hang),
            'report-completed': so(t.don_hoan_thanh),
            'report-cancelled': so(t.don_da_huy),
            'report-average': tien(
                t.gia_tri_don_trung_binh
            )
        };

        Object.entries(ids).forEach(([id, value]) => {
            el(id).textContent = value;
        });

        el('report-period').textContent =
            'Kỳ thống kê: ' +
            ngay(d.tu_ngay) + ' – ' + ngay(d.den_ngay) +
            ' | Múi giờ Việt Nam';
    }

    // 3. Bieu do cot doanh thu
    function veDoanhThu(ds) {
        // HT05-G: Chart.js
        if (window.CampusBiteCharts?.render(
            'report-revenue-chart',
            ds.map(item => ({
                label: ngay(item.ngay),
                value: item.doanh_thu
            })),
            {
                type: 'bar',
                title: 'Doanh thu theo ngày',
                format: tien
            }
        )) {
            veBang(
                'report-revenue-body',
                ds.map(item => [
                    ngay(item.ngay),
                    so(item.so_giao_dich),
                    tien(item.doanh_thu)
                ]),
                3
            );

            return;
        }

        const box = el('report-revenue-chart');

        box.replaceChildren();

        if (!ds.length) {
            box.appendChild(
                tao('p', 'Không có dữ liệu doanh thu.')
            );

            veBang('report-revenue-body', [], 3);
            return;
        }

        const max = Math.max(
            1,
            ...ds.map(x => Number(x.doanh_thu) || 0)
        );

        const scroll = tao(
            'div', '', 'admin-table-scroll'
        );

        scroll.tabIndex = 0;

        const chart = tao('div');

        chart.style.display = 'flex';
        chart.style.alignItems = 'stretch';
        chart.style.gap = '12px';
        chart.style.minWidth =
            Math.max(320, ds.length * 105) + 'px';

        ds.forEach(item => {
            const col = tao('div');

            col.style.flex = '1';
            col.style.minWidth = '85px';
            col.style.textAlign = 'center';

            const value = tao(
                'strong',
                tien(item.doanh_thu)
            );

            const track = tao('div');

            track.style.height = '180px';
            track.style.display = 'flex';
            track.style.alignItems = 'flex-end';
            track.style.justifyContent = 'center';
            track.style.paddingTop = '8px';

            const bar = tao('div', '', 'chart-bar');

            bar.style.width = '65%';

            bar.style.height =
                (Number(item.doanh_thu) / max * 100) + '%';

            bar.style.background =
                'var(--color-primary, #198754)';

            bar.style.borderRadius = '6px 6px 0 0';

            bar.title =
                ngay(item.ngay) + ': ' +
                tien(item.doanh_thu);

            bar.setAttribute('role', 'img');
            bar.setAttribute('aria-label', bar.title);

            track.appendChild(bar);

            col.append(
                value,
                track,
                tao('p', ngay(item.ngay))
            );

            chart.appendChild(col);
        });

        scroll.appendChild(chart);

        box.appendChild(scroll);

        veBang(
            'report-revenue-body',
            ds.map(item => [
                ngay(item.ngay),
                so(item.so_giao_dich),
                tien(item.doanh_thu)
            ]),
            3
        );
    }

    // 4. Bieu do thanh ngang theo ty le
    function veTyLe(id, items) {
        if (window.CampusBiteCharts?.render(
            id,
            items.map(item => ({
                label: item.label,
                value: item.soLuong
            })),
            {
                type: 'doughnut',
                title: id === 'report-order-chart'
                    ? 'Trạng thái đơn hàng'
                    : 'Hình thức nhận món',
                format: value => so(value) + ' đơn',
                integer: true
            }
        )) {
            return;
        }

        const box = el(id);

        box.replaceChildren();

        items.forEach(item => {
            const row = tao(
                'div', '', 'report-progress-row'
            );

            const label = tao(
                'div', '', 'report-progress-label'
            );

            label.append(
                tao('span', item.label),
                tao(
                    'strong',
                    so(item.soLuong) +
                    ' đơn – ' +
                    phanTram(item.tyLe)
                )
            );

            const progress = tao(
                'progress',
                '',
                'report-progress ' +
                    (item.css || 'progress-ready')
            );

            progress.max = 100;
            progress.value = Number(item.tyLe) || 0;

            progress.setAttribute(
                'aria-label',
                item.label + ': ' + phanTram(item.tyLe)
            );

            row.append(label, progress);

            box.appendChild(row);
        });
    }

    // 5. Trang thai don hang
    function veTrangThai(ds) {
        veTyLe(
            'report-order-chart',
            ds.map(item => ({
                label:
                    STATUS[item.trang_thai]
                    || item.trang_thai,

                soLuong: item.so_luong,

                tyLe: item.ty_le,

                css: STATUS_CSS[item.trang_thai]
            }))
        );

        veBang(
            'report-order-body',
            ds.map(item => [
                STATUS[item.trang_thai] || item.trang_thai,
                so(item.so_luong),
                phanTram(item.ty_le)
            ]),
            3
        );
    }

    // 6. Bieu do tron thanh toan
    function veThanhToan(ds) {
        const cash = ds.find(
            x => x.cong_thanh_toan === 'tien_mat'
        );

        const momo = ds.find(
            x => x.cong_thanh_toan === 'momo'
        );

        const cashCount = Number(cash?.so_luong ?? 0);

        const momoCount = Number(momo?.so_luong ?? 0);

        // An MoMo khi khong co giao dich.
        // Giu lai du lieu lich su neu co giao dich.
        const hienMomo = momoCount > 0;

        const dsHienThi = ds.filter(item =>
            item.cong_thanh_toan !== 'momo' || hienMomo
        );

        const total = cashCount + momoCount;

        const cashPercent = total > 0
            ? cashCount * 100 / total
            : 0;

        const donut = el('report-payment-donut');

        donut.style.background = total > 0
            ? `conic-gradient(
                #198754 0% ${cashPercent}%,
                #a50064 ${cashPercent}% 100%
              )`
            : '#e5e7eb';

        el('report-payment-total').textContent = so(total);

        el('report-cash-percent').textContent =
            phanTram(cash?.ty_le ?? 0);

        // An dong MoMo (du lieu cu) va ty le 0%.
        const momoPercent = el('report-momo-percent');

        if (momoPercent) {
            momoPercent.textContent =
                phanTram(momo?.ty_le ?? 0);

            const momoLegend = momoPercent.closest(
                '.payment-legend-item'
            );

            if (momoLegend) {
                momoLegend.style.display =
                    hienMomo ? '' : 'none';
            }
        }

        donut.setAttribute(
            'aria-label',
            total > 0
                ? 'Tiền mặt ' +
                  phanTram(cash?.ty_le ?? 0) +
                  (hienMomo
                      ? ', MoMo ' +
                        phanTram(momo?.ty_le ?? 0)
                      : '')
                : 'Không có giao dịch thành công'
        );

        const chartId = 'report-payment-chartjs';

        let chartBox = el(chartId);

        if (!chartBox) {
            chartBox = tao('div');
            chartBox.id = chartId;
            donut.after(chartBox);
        }

        // Khong dua MoMo 0 giao dich vao bieu do.
        const chartOK = window.CampusBiteCharts?.render(
            chartId,
            dsHienThi.map(item => ({
                label: PAYMENT[item.cong_thanh_toan]
                    || item.cong_thanh_toan,
                value: item.so_luong
            })),
            {
                type: 'doughnut',
                title: 'Phương thức thanh toán',
                format: value => so(value) + ' giao dịch',
                integer: true
            }
        );

        donut.hidden = Boolean(chartOK);
        chartBox.hidden = !chartOK;

        // Khong hien dong MoMo 0 giao dich trong bang.
        veBang(
            'report-payment-body',
            dsHienThi.map(item => [
                PAYMENT[item.cong_thanh_toan]
                    || item.cong_thanh_toan,

                so(item.so_luong),

                phanTram(item.ty_le),

                tien(item.tong_tien)
            ]),
            4
        );
    }

    // 7. Hinh thuc nhan
    function veHinhThuc(ds) {
        veTyLe(
            'report-fulfillment-chart',
            ds.map(item => ({
                label:
                    FULFILLMENT[item.hinh_thuc_nhan]
                    || item.hinh_thuc_nhan,

                soLuong: item.so_luong,

                tyLe: item.ty_le
            }))
        );

        veBang(
            'report-fulfillment-body',
            ds.map(item => [
                FULFILLMENT[item.hinh_thuc_nhan]
                || item.hinh_thuc_nhan,

                so(item.so_luong),

                phanTram(item.ty_le)
            ]),
            3
        );
    }

    // 8. Mon an ban chay
    function veMonBanChay(ds) {
        const box = el('report-dish-cards');

        box.replaceChildren();

        if (!ds.length) {
            box.appendChild(
                tao('p', 'Chưa có món ăn bán chạy trong kỳ.')
            );
        }

        ds.slice(0, 4).forEach(item => {
            const card = tao(
                'article',
                '',
                'dish-ranking-card'
            );

            card.append(
                tao(
                    'span',
                    String(item.thu_hang).padStart(2, '0'),
                    'dish-rank ' +
                    (item.thu_hang === 1 ? 'rank-first' : '')
                ),

                tao('h3', item.ten_mon),

                tao(
                    'p',
                    so(item.so_luong) + ' suất',
                    'dish-order-number'
                ),

                tao(
                    'p',
                    tien(item.tong_tien),
                    'admin-price'
                )
            );

            box.appendChild(card);
        });

        let chartBox = el('report-dish-chartjs');

        if (!chartBox) {
            chartBox = tao('div');
            chartBox.id = 'report-dish-chartjs';
            box.after(chartBox);
        }

        window.CampusBiteCharts?.render(
            'report-dish-chartjs',
            ds.slice(0, 10).map(item => ({
                label: item.ten_mon,
                value: item.so_luong
            })),
            {
                type: 'bar',
                horizontal: true,
                title: 'Top 10 món ăn bán chạy',
                format: value => so(value) + ' suất',
                integer: true
            }
        );

        veBang(
            'report-dish-body',
            ds.map(item => [
                item.thu_hang,
                item.ten_mon,
                so(item.so_luong),
                tien(item.tong_tien)
            ]),
            4
        );
    }

    // HT02.1 - Dinh dang thoi gian cho
    function phut(value) {
        if (value === null || value === undefined) {
            return 'Chưa có dữ liệu';
        }

        const n = Number(value);

        if (!Number.isFinite(n) || n < 0) {
            return 'Chưa có dữ liệu';
        }

        return n.toLocaleString('vi-VN', {
            maximumFractionDigits: 2
        }) + ' phút';
    }

    // HT02.2 - Dinh dang khung gio
    function khungGio(item) {
        if (!item) return 'Chưa có dữ liệu';

        return String(item.gio_bat_dau || '')
            .slice(0, 5) +
            ' – ' +
            String(item.gio_ket_thuc || '')
            .slice(0, 5);
    }

    // HT02.3 - Bieu do thanh ngang
    function veBieuDoNghiepVu(id, items) {
        const isWaiting = id === 'report-wait-chart';

        if (window.CampusBiteCharts?.render(
            id,
            items,
            {
                type: isWaiting ? 'line' : 'bar',
                title: isWaiting
                    ? 'Thời gian chờ trung bình'
                    : 'Doanh thu theo khung giờ',
                format: isWaiting ? phut : tien
            }
        )) {
            return;
        }

        const box = el(id);

        box.replaceChildren();

        const hopLe = items.filter(item =>
            item.value !== null &&
            item.value !== undefined &&
            Number.isFinite(Number(item.value)) &&
            Number(item.value) >= 0
        );

        if (!hopLe.length) {
            box.appendChild(
                tao('p', 'Chưa có dữ liệu thống kê.')
            );
            return;
        }

        const max = Math.max(
            1,
            ...hopLe.map(item => Number(item.value))
        );

        hopLe.forEach(item => {
            const row = tao(
                'div',
                '',
                'report-progress-row'
            );

            const label = tao(
                'div',
                '',
                'report-progress-label'
            );

            label.append(
                tao('span', item.label),
                tao('strong', item.display)
            );

            const bar = tao(
                'progress',
                '',
                'report-progress progress-ready'
            );

            bar.max = max;
            bar.value = Number(item.value);

            bar.setAttribute(
                'aria-label',
                item.label + ': ' + item.display
            );

            row.append(label, bar);

            box.appendChild(row);
        });
    }

    // HT02.4 - Doanh thu theo khung gio
    function veDoanhThuTheoKhungGio(ds, caoDiem) {

        el('report-peak-slot').textContent =
            khungGio(caoDiem);

        el('report-peak-revenue').textContent =
            caoDiem
                ? tien(caoDiem.doanh_thu)
                : 'Chưa có dữ liệu';

        veBang(
            'report-slot-body',
            ds.map(item => [
                khungGio(item),
                so(item.so_giao_dich),
                tien(item.doanh_thu)
            ]),
            3
        );

        veBieuDoNghiepVu(
            'report-slot-chart',
            ds.map(item => ({
                label: khungGio(item),
                value: item.doanh_thu,
                display: tien(item.doanh_thu)
            }))
        );
    }

    // HT02.5 - Thoi gian cho trung binh
    function veThoiGianCho(data) {

        el('report-wait-average').textContent =
            phut(data.trung_binh_phut);

        el('report-wait-count').textContent =
            so(data.so_don);

        const ds = data.theo_ngay || [];

        veBang(
            'report-wait-body',
            ds.map(item => [
                ngay(item.ngay),
                so(item.so_don),
                phut(item.trung_binh_phut)
            ]),
            3
        );

        veBieuDoNghiepVu(
            'report-wait-chart',
            ds.map(item => ({
                label: ngay(item.ngay),
                value: item.trung_binh_phut,
                display: phut(item.trung_binh_phut)
            }))
        );
    }

    // 9. Loc loai bao cao
    function hienThiLoaiBaoCao() {
        window.CampusBiteCharts?.resizeAll();

        const type = el('report-type').value;

        const sections = {
            'report-section-revenue': ['revenue'],
            'report-section-orders': ['orders'],
            'report-section-payments': ['payments'],
            'report-section-dishes': ['dishes'],
            'report-section-fulfillment': ['orders'],

            'report-section-slots': ['slots', 'revenue'],
            'report-section-waiting': ['waiting']
        };

        Object.entries(sections).forEach(([id, types]) => {
            const visible =
                type === 'overview' || types.includes(type);

            el(id).style.display = visible ? '' : 'none';
        });

        const grid = document.querySelector('.reports-grid');

        if (grid) {
            grid.style.display = [
                'overview', 'orders', 'payments'
            ].includes(type) ? '' : 'none';
        }
    }

    // 10. Tai bao cao
    async function taiBaoCao(macDinh = false) {
        const phien = ++phienTai;

        const params = new URLSearchParams();

        if (!macDinh) {
            const tu = el('report-from').value;
            const den = el('report-to').value;

            if (!tu || !den) {
                thongBao('Vui lòng chọn đủ hai ngày.', true);
                return;
            }

            if (tu > den) {
                thongBao(
                    'Ngày bắt đầu không được sau ngày kết thúc.',
                    true
                );
                return;
            }

            params.set('tu_ngay', tu);
            params.set('den_ngay', den);
        }

        thongBao('Đang tải báo cáo...');

        try {
            const url = API + (
                params.toString()
                    ? '?' + params.toString()
                    : ''
            );

            const k = await goiApi('GET', url);

            if (phien !== phienTai) return;

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            const d = k.data;

            el('report-from').value = d.tu_ngay;

            el('report-to').value = d.den_ngay;

            veTongQuan(d);

            veDoanhThu(d.doanh_thu_theo_ngay || []);

            veTrangThai(d.trang_thai_don_hang || []);

            veThanhToan(d.phuong_thuc_thanh_toan || []);

            veHinhThuc(d.hinh_thuc_nhan_mon || []);

            veMonBanChay(d.mon_ban_chay || []);

            veDoanhThuTheoKhungGio(
                d.doanh_thu_theo_khung_gio || [],
                d.khung_gio_cao_diem || null
            );

            veThoiGianCho(
                d.thoi_gian_cho || {}
            );

            hienThiLoaiBaoCao();

            thongBao('Đã cập nhật báo cáo thành công.');

        } catch (err) {
            if (phien !== phienTai) return;

            thongBao(
                err.message +
                ' Báo cáo đang hiển thị không được cập nhật.',
                true
            );
        }
    }

    // 11. Su kien giao dien
    form.addEventListener('submit', e => {
        e.preventDefault();
        taiBaoCao();
    });

    el('report-type').addEventListener(
        'change',
        hienThiLoaiBaoCao
    );

    // 12. Khoi tao voi 7 ngay gan nhat
    taiBaoCao(true);
});