document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const API = '/api/admin/suat-nhan';

    const el = id => document.getElementById(id);

    const form = el('slot-create-form');
    const tbody = el('slot-table-body');

    const formLoc = document.querySelector(
        '.slot-list-section .admin-filter-form'
    );

    if (!form || !tbody || !formLoc) return;

    let idDangSua = null;
    let trangHienTai = 1;
    let dangLuu = false;
    let phienTaiDanhSach = 0;

    const trangThaiDB = {
        open: 'mo',
        closed: 'dong',
        full: 'da_day',
        past: 'da_qua'
    };

    const nhanTrangThai = {
        mo: 'Đang mở',
        dong: 'Tạm đóng',
        da_day: 'Đã đầy',
        da_qua: 'Đã qua'
    };

    const lopTrangThai = {
        mo: 'status-ready',
        dong: 'status-cancelled',
        da_day: 'status-preparing',
        da_qua: 'status-cancelled'
    };

    // 1. Thong bao
    function thongBao(message, thanhCong = true) {
        const box = el('slot-message');

        box.textContent = message;

        box.style.color = thanhCong
            ? '#15803d'
            : '#b91c1c';
    }

    function layLoi(k) {
        const messages = Object.values(
            k?.errors || {}
        ).flat().filter(x => typeof x === 'string');

        return messages.length
            ? messages.join(' ')
            : k?.message || 'Đã xảy ra lỗi.';
    }

    // 2. Dinh dang ngay gio
    function dinhDangNgay(value) {
        if (!value) return '';

        const parts = value.split('-');

        return parts.length === 3
            ? `${parts[2]}/${parts[1]}/${parts[0]}`
            : value;
    }

    function dinhDangGio(value) {
        return String(value || '').slice(0, 5);
    }

    // 3. Tai thong ke tu API
    async function taiThongKe() {
        try {
            const k = await goiApi(
                'GET',
                API + '/thong-ke'
            );

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            const d = k.data;

            el('slot-stat-total').textContent =
                d.tong_khung_gio;

            el('slot-stat-open').textContent =
                d.mo;

            el('slot-stat-full').textContent =
                d.da_day;

            el('slot-stat-closed').textContent =
                d.dong;

            el('slot-stat-past').textContent =
                d.da_qua;

        } catch (err) {
            [
                'slot-stat-total',
                'slot-stat-open',
                'slot-stat-full',
                'slot-stat-closed',
                'slot-stat-past'
            ].forEach(id => {
                el(id).textContent = '—';
            });

            thongBao(
                'Không tải được thống kê: ' + err.message,
                false
            );
        }
    }

    // 4. Tao o du lieu
    function taoO(row, value, className = '') {
        const td = document.createElement('td');

        td.textContent = value ?? '';

        if (className) {
            td.className = className;
        }

        row.appendChild(td);

        return td;
    }

    function taoNut(text, className, callback) {
        const button = document.createElement('button');

        button.type = 'button';
        button.className = className;
        button.textContent = text;
        button.addEventListener('click', callback);

        return button;
    }

    // 5. Hien thi danh sach khung gio
    function hienThiDanhSach(danhSach) {
        tbody.replaceChildren();

        if (!danhSach.length) {
            const tr = document.createElement('tr');

            const td = taoO(
                tr,
                'Không tìm thấy khung giờ phù hợp.'
            );

            td.colSpan = 7;

            tbody.appendChild(tr);

            return;
        }

        danhSach.forEach(suat => {
            const tr = document.createElement('tr');

            const state = suat.trang_thai_hien_thi;

            taoO(
                tr,
                'KG' + String(suat.id).padStart(3, '0')
            );

            taoO(
                tr,
                dinhDangNgay(suat.ngay_nhan) +
                ' | ' +
                dinhDangGio(suat.gio_bat_dau) +
                ' - ' +
                dinhDangGio(suat.gio_ket_thuc),
                'slot-time'
            );

            taoO(
                tr,
                suat.so_don_toi_da,
                'slot-count'
            );

            // Thanh tien do suc chua
            const tdDaDat = taoO(tr, '');

            const usage = document.createElement('div');

            usage.className = 'slot-usage';

            const label = document.createElement('span');

            label.textContent =
                suat.so_don_da_dat + '/' +
                suat.so_don_toi_da;

            const progress =
                document.createElement('progress');

            progress.max = suat.so_don_toi_da;

            progress.value = suat.so_don_da_dat;

            progress.className =
                'capacity-progress ' +
                (
                    state === 'da_day'
                        ? 'capacity-full'
                        : state === 'dong' ||
                          state === 'da_qua'
                            ? 'capacity-closed'
                            : 'capacity-open'
                );

            progress.setAttribute(
                'aria-label',
                'Đã đặt ' + suat.so_don_da_dat +
                ' trên ' + suat.so_don_toi_da + ' chỗ'
            );

            usage.append(label, progress);

            tdDaDat.appendChild(usage);

            // So cho chua su dung
            const conLai = suat.so_cho_con_lai;

            taoO(
                tr,
                conLai,
                conLai === 0
                    ? 'slot-remaining slot-zero'
                    : 'slot-remaining'
            );

            // Trang thai
            const tdTrangThai = taoO(tr, '');

            const status = document.createElement('span');

            status.className =
                'status ' +
                (lopTrangThai[state] || '');

            status.textContent =
                nhanTrangThai[state] || state;

            tdTrangThai.appendChild(status);

            // Thao tac quan tri
            const tdThaoTac = taoO(tr, '');

            if (state === 'da_qua') {
                tdThaoTac.textContent =
                    'Không thể chỉnh sửa';

            } else {
                const nutSua = taoNut(
                    'Chỉnh sửa',
                    'button button-primary admin-small-button',
                    () => suaKhungGio(suat.id)
                );

                const nutDoi = taoNut(
                    suat.trang_thai === 'mo'
                        ? 'Tạm đóng'
                        : 'Mở lại',

                    'button button-secondary admin-small-button',

                    () => doiTrangThai(suat)
                );

                tdThaoTac.append(nutSua, nutDoi);
            }

            tbody.appendChild(tr);
        });
    }

    // 6. Hien thi phan trang
    function hienThiPhanTrang(data) {
        const box = el('slot-pagination');

        box.replaceChildren();

        const truoc = taoNut(
            'Trang trước',
            'button button-secondary',
            () => taiDanhSach(data.current_page - 1)
        );

        truoc.disabled = data.current_page <= 1;

        const info = document.createElement('span');

        info.textContent =
            `Trang ${data.current_page}/${data.last_page}` +
            ` — ${data.total} khung giờ`;

        const sau = taoNut(
            'Trang sau',
            'button button-secondary',
            () => taiDanhSach(data.current_page + 1)
        );

        sau.disabled =
            data.current_page >= data.last_page;

        box.append(truoc, info, sau);
    }

    // 7. Tai danh sach va loc
    async function taiDanhSach(page = 1) {
        const phien = ++phienTaiDanhSach;

        const params = new URLSearchParams();

        const ngay = el('filter-date').value;

        const status = el('filter-status').value;

        params.set('page', page);

        params.set('moi_trang', 20);

        if (ngay) {
            params.set('ngay_nhan', ngay);
        }

        if (status && trangThaiDB[status]) {
            params.set(
                'trang_thai',
                trangThaiDB[status]
            );
        }

        try {
            const k = await goiApi(
                'GET',
                API + '?' + params.toString()
            );

            if (phien !== phienTaiDanhSach) return;

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            const data = k.data;

            if (page > data.last_page) {
                return taiDanhSach(data.last_page);
            }

            trangHienTai = data.current_page;

            hienThiDanhSach(data.data || []);

            hienThiPhanTrang(data);

        } catch (err) {
            if (phien !== phienTaiDanhSach) return;

            tbody.replaceChildren();

            const tr = document.createElement('tr');

            const td = taoO(
                tr,
                'Không tải được danh sách: ' + err.message
            );

            td.colSpan = 7;

            tbody.appendChild(tr);

            el('slot-pagination').replaceChildren();
        }
    }

    // 8. Dat lai bieu mau
    function resetForm() {
        idDangSua = null;

        form.reset();

        el('slot-form-title').textContent =
            'Tạo khung giờ mới';

        el('slot-submit').textContent =
            'Tạo khung giờ';

        el('slot-capacity').min = 1;

        el('slot-capacity').value = 10;

        el('slot-cancel').hidden = true;
    }

    // 9. Chinh sua khung gio
    async function suaKhungGio(id) {
        if (dangLuu) return;

        try {
            const k = await goiApi(
                'GET',
                API + '/' + id
            );

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            const suat = k.data;

            if (suat.trang_thai_hien_thi === 'da_qua') {
                throw new Error(
                    'Không được sửa khung giờ đã qua.'
                );
            }

            idDangSua = Number(suat.id);

            el('slot-date').value =
                suat.ngay_nhan;

            el('slot-start').value =
                dinhDangGio(suat.gio_bat_dau);

            el('slot-end').value =
                dinhDangGio(suat.gio_ket_thuc);

            el('slot-capacity').value =
                suat.so_don_toi_da;

            el('slot-capacity').min = Math.max(
                1,
                suat.so_don_da_dat
            );

            el('slot-status').value =
                suat.trang_thai === 'dong'
                    ? 'closed'
                    : 'open';

            el('slot-form-title').textContent =
                'Chỉnh sửa khung giờ KG' +
                String(suat.id).padStart(3, '0');

            el('slot-submit').textContent =
                'Lưu thay đổi';

            el('slot-cancel').hidden = false;

            thongBao('');

            form.scrollIntoView({
                behavior: 'smooth'
            });

        } catch (err) {
            thongBao(err.message, false);
        }
    }

    // 10. Tao hoac cap nhat
    form.addEventListener('submit', async e => {
        e.preventDefault();

        if (dangLuu) return;

        const batDau = el('slot-start').value;

        const ketThuc = el('slot-end').value;

        const doiPhut = value => {
            const [h, m] = value.split(':').map(Number);
            return h * 60 + m;
        };

        if (
            doiPhut(ketThuc) -
            doiPhut(batDau) !== 15
        ) {
            thongBao(
                'Khung giờ phải kéo dài đúng 15 phút.',
                false
            );

            return;
        }

        const payload = {
            ngay_nhan: el('slot-date').value,

            gio_bat_dau: batDau,

            gio_ket_thuc: ketThuc,

            so_don_toi_da: Number(
                el('slot-capacity').value
            ),

            trang_thai: trangThaiDB[
                el('slot-status').value
            ]
        };

        const dangSua = idDangSua !== null;

        const method = dangSua ? 'PUT' : 'POST';

        const url = dangSua
            ? API + '/' + idDangSua
            : API;

        dangLuu = true;

        el('slot-submit').disabled = true;

        try {
            const k = await goiApi(
                method,
                url,
                payload
            );

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            resetForm();

            thongBao(k.message);

            if (!dangSua) {
                el('filter-date').value =
                    payload.ngay_nhan;

                el('filter-status').value = '';
            }

            await Promise.all([
                taiThongKe(),
                taiDanhSach(
                    dangSua ? trangHienTai : 1
                )
            ]);

        } catch (err) {
            thongBao(err.message, false);

        } finally {
            dangLuu = false;

            el('slot-submit').disabled = false;
        }
    });

    // 11. Mo hoac tam dong
    async function doiTrangThai(suat) {
        if (dangLuu) return;

        const trangThaiMoi =
            suat.trang_thai === 'mo'
                ? 'dong'
                : 'mo';

        const hanhDong =
            trangThaiMoi === 'dong'
                ? 'tạm đóng'
                : 'mở lại';

        const canhBao = suat.so_don_da_dat > 0
            ? '\nKhung giờ đã có ' +
              suat.so_don_da_dat +
              ' đơn. Các đơn đã đặt sẽ được giữ nguyên.'
            : '';

        if (!confirm(
            `Bạn có muốn ${hanhDong} khung giờ này?`
            + canhBao
        )) return;

        dangLuu = true;

        el('slot-submit').disabled = true;

        try {
            const k = await goiApi(
                'PATCH',
                API + '/' + suat.id + '/trang-thai',
                {
                    trang_thai: trangThaiMoi
                }
            );

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            resetForm();

            thongBao(k.message);

            await Promise.all([
                taiThongKe(),
                taiDanhSach(trangHienTai)
            ]);

        } catch (err) {
            thongBao(err.message, false);

        } finally {
            dangLuu = false;

            el('slot-submit').disabled = false;
        }
    }

    // 12. Bo loc
    formLoc.addEventListener('submit', e => {
        e.preventDefault();
        taiDanhSach(1);
    });

    el('filter-date').addEventListener('change', () => {
        taiDanhSach(1);
    });

    el('filter-status').addEventListener('change', () => {
        taiDanhSach(1);
    });

    el('slot-cancel').addEventListener('click', () => {
        if (dangLuu) return;

        resetForm();
        thongBao('');
    });


        // HT03 - Tao khung gio hang loat
        const bulkForm = el('slot-bulk-form');

        if (bulkForm) {

            const bulkNut = el('bulk-submit');

            const bulkMessage = el('bulk-message');

            let dangTaoHangLoat = false;

            function thongBaoBulk(text, success = true) {
                bulkMessage.textContent = text;

                bulkMessage.style.color = success
                    ? '#15803d'
                    : '#b91c1c';
            }

            function gioSangPhut(value) {
                if (!value) return NaN;

                const [h, m] = value
                    .split(':')
                    .map(Number);

                return h * 60 + m;
            }

            function tinhSoKhung() {
                const tu = gioSangPhut(
                    el('bulk-start').value
                );

                const den = gioSangPhut(
                    el('bulk-end').value
                );

                const chenhLech = den - tu;

                if (
                    !Number.isFinite(chenhLech)
                    || chenhLech < 15
                    || chenhLech % 15 !== 0
                    || tu % 15 !== 0
                    || den % 15 !== 0
                ) {
                    return 0;
                }

                return chenhLech / 15;
            }

            function capNhatDuKien() {
                const soKhung = tinhSoKhung();

                el('bulk-per-day').textContent =
                    soKhung;

                el('bulk-total').textContent =
                    soKhung * 7;
            }

            [
                'bulk-start',
                'bulk-end'
            ].forEach(id => {
                el(id).addEventListener(
                    'input',
                    capNhatDuKien
                );
            });

            bulkForm.addEventListener(
                'submit',
                async e => {
                    e.preventDefault();

                    if (
                        dangTaoHangLoat
                        || dangLuu
                    ) return;

                    const soKhung = tinhSoKhung();

                    if (soKhung === 0) {
                        thongBaoBulk(
                            'Khoảng giờ phải chia được thành các khung 15 phút.',
                            false
                        );

                        return;
                    }

                    const sucChua = Number(
                        el('bulk-capacity').value
                    );

                    if (
                        !Number.isInteger(sucChua)
                        || sucChua < 1
                        || sucChua > 500
                    ) {
                        thongBaoBulk(
                            'Sức chứa phải là số nguyên từ 1 đến 500.',
                            false
                        );

                        return;
                    }

                    if (!confirm(
                        'Bạn có muốn tạo tối đa '
                        + (soKhung * 7)
                        + ' khung giờ cho 7 ngày tới không?'
                        + '\nCác khung giờ hiện có sẽ không bị ghi đè.'
                    )) return;

                    const payload = {
                        gio_bat_dau:
                            el('bulk-start').value,

                        gio_ket_thuc:
                            el('bulk-end').value,

                        so_don_toi_da: sucChua,

                        trang_thai:
                            el('bulk-status').value
                    };

                    dangTaoHangLoat = true;
                    dangLuu = true;

                    bulkNut.disabled = true;
                    el('slot-submit').disabled = true;

                    bulkNut.textContent =
                        'Đang tạo khung giờ...';

                    el('bulk-result').hidden = true;

                    thongBaoBulk('Đang xử lý...');

                    try {
                        const k = await goiApi(
                            'POST',
                            API + '/tao-hang-loat',
                            payload
                        );

                        if (!k.success) {
                            throw new Error(layLoi(k));
                        }

                        const d = k.data;

                        thongBaoBulk(k.message);

                        el('bulk-period').textContent =
                            'Từ '
                            + dinhDangNgay(d.tu_ngay)
                            + ' đến '
                            + dinhDangNgay(d.den_ngay)
                            + ' | Đã tạo: '
                            + d.so_da_tao
                            + ' | Bỏ qua: '
                            + d.so_bo_qua;

                        const body =
                            el('bulk-result-body');

                        body.replaceChildren();

                        (d.chi_tiet || []).forEach(item => {
                            const tr =
                                document.createElement('tr');

                            taoO(
                                tr,
                                dinhDangNgay(item.ngay_nhan)
                            );

                            taoO(
                                tr,
                                item.so_da_tao
                            );

                            taoO(
                                tr,
                                item.so_bo_qua
                            );

                            body.appendChild(tr);
                        });

                        el('bulk-result').hidden = false;

                        el('filter-date').value = '';
                        el('filter-status').value = '';

                        await Promise.all([
                            taiThongKe(),
                            taiDanhSach(1)
                        ]);

                    } catch (err) {
                        thongBaoBulk(
                            err.message,
                            false
                        );

                    } finally {
                        dangTaoHangLoat = false;
                        dangLuu = false;

                        bulkNut.disabled = false;

                        el('slot-submit').disabled = false;

                        bulkNut.textContent =
                            'Tạo khung giờ 7 ngày';
                    }
                }
            );

            capNhatDuKien();
        }

    // 13. Khoi tao
    resetForm();

    Promise.all([
        taiThongKe(),
        taiDanhSach(1)
    ]);
});
