document.addEventListener('DOMContentLoaded', async () => {
    'use strict';

    const API_NHOM = '/api/admin/nhom-tuy-chon';
    const API_TUY_CHON = '/api/admin/tuy-chon';

    const $ = id => document.getElementById(id);

    const sectionNhom = document.querySelector('.option-group-form');
    const sectionTuyChon = document.querySelector('.option-list-form');

    const formNhom = sectionNhom.querySelector('form');
    const formTuyChon = sectionTuyChon.querySelector('form');

    const nutLuuNhom = formNhom.querySelector('button[type="submit"]');
    const nutLuuTuyChon = formTuyChon.querySelector('button[type="submit"]');

    const tieuDeNhom = sectionNhom.querySelector('.section-title');
    const tieuDeTuyChon = sectionTuyChon.querySelector('.section-title');

    let idNhomDangSua = null;
    let idTuyChonDangSua = null;

    let danhSachNhom = [];
    let dangLuu = false;

    // =====================================
    // 1. HAM TIEN ICH
    // =====================================

    function taoThe(tag, text = '', className = '') {
        const el = document.createElement(tag);

        el.textContent = text;

        if (className) {
            el.className = className;
        }

        return el;
    }

    function taoNut(text, className, handler) {
        const button = taoThe(
            'button',
            text,
            'button admin-small-button ' + className
        );

        button.type = 'button';
        button.addEventListener('click', handler);

        return button;
    }

    function taoOption(value, label) {
        const option = document.createElement('option');

        option.value = value;
        option.textContent = label;

        return option;
    }

    function dinhDangTien(value) {
        return Number(value || 0)
            .toLocaleString('vi-VN') + ' đồng';
    }

    function maNhom(id) {
        return 'NT' + String(id).padStart(2, '0');
    }

    function maTuyChon(id) {
        return 'TC' + String(id).padStart(2, '0');
    }

    function thongBaoLoi(k) {
        const errors = Object.values(k?.errors || {})
            .flat()
            .join('\n');

        return [
            k?.message || 'Có lỗi xảy ra.',
            errors
        ].filter(Boolean).join('\n');
    }

    async function goi(method, path, data = null) {
        const k = await goiApi(method, path, data);

        if (!k?.success) {
            throw new Error(thongBaoLoi(k));
        }

        return k;
    }

    function taoThongBao(form) {
        const box = taoThe(
            'div',
            '',
            'c6-option-message'
        );

        box.hidden = true;
        box.setAttribute('role', 'status');
        box.setAttribute('aria-live', 'polite');

        form.before(box);

        return box;
    }

    const thongBaoNhom = taoThongBao(formNhom);
    const thongBaoTuyChon = taoThongBao(formTuyChon);

    function bao(box, text, thanhCong = true) {
        box.hidden = false;
        box.textContent = text;

        box.className = thanhCong
            ? 'c6-option-message c6-option-success'
            : 'c6-option-message c6-option-error';
    }

    function anThongBao(box) {
        box.hidden = true;
        box.textContent = '';
    }

    function taoTrangThai(active) {
        return taoThe(
            'span',

            active
                ? 'Đang hoạt động'
                : 'Ngừng hoạt động',

            active
                ? 'status status-ready'
                : 'status c6-option-inactive'
        );
    }

    function taoTruong(labelText, id, type = 'text') {
        const group = taoThe('div', '', 'form-group');

        const label = taoThe('label', labelText);
        label.htmlFor = id;

        const input = document.createElement('input');

        input.type = type;
        input.id = id;

        group.append(label, input);

        return { group, input };
    }

    function taoSelect(labelText, id, options) {
        const group = taoThe('div', '', 'form-group');

        const label = taoThe('label', labelText);
        label.htmlFor = id;

        const select = document.createElement('select');

        select.id = id;

        options.forEach(([value, label]) => {
            select.appendChild(taoOption(value, label));
        });

        group.append(label, select);

        return { group, select };
    }

    // =====================================
    // 2. CHINH SUA BIEU MAU NHOM
    // =====================================

    // Cac gioi han lua chon nam trong
    // bang mon_nhom_tuy_chon.

    [
        'selection-type',
        'minimum-selection',
        'maximum-selection',
        'group-required'
    ].forEach(id => {
        const el = $(id);

        if (el) {
            el.disabled = true;

            el.closest('.form-group').hidden = true;
        }
    });

    const limitGrid = document.querySelector(
        '.selection-limit-grid'
    );

    if (limitGrid) {
        limitGrid.hidden = true;
    }

    const ghiChu = taoThe(
        'p',
        'Kiểu chọn, bắt buộc, tối thiểu và tối đa ' +
        'được thiết lập riêng cho từng món ăn tại ' +
        'trang Quản lý món ăn.',
        'form-note'
    );

    $('group-status').closest('.form-group')
        .before(ghiChu);

    const nutHuyNhom = taoNut(
        'Hủy chỉnh sửa',
        'button-secondary',
        () => {
            if (!dangLuu) lamMoiNhom();
        }
    );

    nutHuyNhom.hidden = true;
    nutLuuNhom.after(nutHuyNhom);

    // =====================================
    // 3. CHINH SUA BIEU MAU LUA CHON
    // =====================================

    const truongThuTu = taoTruong(
        'Thứ tự hiển thị',
        'option-order',
        'number'
    );

    truongThuTu.input.min = '0';
    truongThuTu.input.max = '100000';
    truongThuTu.input.step = '1';
    truongThuTu.input.value = '0';
    truongThuTu.input.required = true;

    $('option-status').closest('.form-group')
        .before(truongThuTu.group);

    $('option-price').min = '0';
    $('option-price').max = '100000000';
    $('option-price').step = '1';

    const nutHuyTuyChon = taoNut(
        'Hủy chỉnh sửa',
        'button-secondary',
        () => {
            if (!dangLuu) lamMoiTuyChon();
        }
    );

    nutHuyTuyChon.hidden = true;
    nutLuuTuyChon.after(nutHuyTuyChon);

    // =====================================
    // 4. BANG DANH SACH NHOM
    // =====================================

    const sectionDanhSachNhom = document.querySelector(
        '.option-group-list'
    );

    const bangNhom = sectionDanhSachNhom
        .querySelector('table');

    const tbodyNhom = bangNhom.querySelector('tbody');

    function taoHeader(table, columns) {
        const tr = document.createElement('tr');

        columns.forEach(text => {
            const th = taoThe('th', text);
            th.scope = 'col';
            tr.appendChild(th);
        });

        table.querySelector('thead').replaceChildren(tr);
    }

    taoHeader(bangNhom, [
        'Mã nhóm',
        'Tên nhóm',
        'Mô tả',
        'Số lựa chọn',
        'Số món liên kết',
        'Trạng thái',
        'Thao tác'
    ]);

    bangNhom.querySelector('caption').textContent =
        'Danh sách nhóm tùy chọn từ cơ sở dữ liệu';

    tbodyNhom.replaceChildren();

    // =====================================
    // 5. BANG DANH SACH LUA CHON
    // =====================================

    const sectionDanhSachTuyChon = document.querySelector(
        '.option-detail-list'
    );

    sectionDanhSachTuyChon.classList.add('admin-panel');

    sectionDanhSachTuyChon
        .querySelector('.section-title')
        .textContent = 'Danh sách lựa chọn';

    const gridCu = sectionDanhSachTuyChon.querySelector(
        '.option-detail-grid'
    );

    const scrollTuyChon = taoThe(
        'div',
        '',
        'admin-table-scroll'
    );

    scrollTuyChon.setAttribute('role', 'region');

    scrollTuyChon.setAttribute(
        'aria-label',
        'Bảng danh sách lựa chọn'
    );

    scrollTuyChon.tabIndex = 0;

    const bangTuyChon = taoThe(
        'table',
        '',
        'admin-table'
    );

    const caption = taoThe(
        'caption',
        'Danh sách lựa chọn từ cơ sở dữ liệu'
    );

    const thead = document.createElement('thead');
    const tbodyTuyChon = document.createElement('tbody');

    bangTuyChon.append(caption, thead, tbodyTuyChon);

    taoHeader(bangTuyChon, [
        'Mã lựa chọn',
        'Tên lựa chọn',
        'Nhóm tùy chọn',
        'Giá cộng thêm',
        'Thứ tự',
        'Trạng thái',
        'Thao tác'
    ]);

    scrollTuyChon.appendChild(bangTuyChon);

    gridCu.replaceWith(scrollTuyChon);

    // =====================================
    // 6. TAO BO LOC VA PHAN TRANG
    // =====================================

    function taoBoLoc(section, prefix, laTuyChon) {

        const form = taoThe(
            'form',
            '',
            'search-form c6-option-filter'
        );

        const timKiem = taoTruong(
            'Tìm kiếm',
            prefix + '-search',
            'search'
        );

        timKiem.input.placeholder =
            'Nhập tên cần tìm';

        const trangThai = taoSelect(
            'Trạng thái',
            prefix + '-status',
            [
                ['', 'Tất cả'],
                ['1', 'Đang hoạt động'],
                ['0', 'Ngừng hoạt động']
            ]
        );

        const optionsSapXep = laTuyChon
            ? [
                ['thu_tu:asc', 'Thứ tự hiển thị'],
                ['id:desc', 'Mới nhất'],
                ['ten:asc', 'Tên A - Z'],
                ['ten:desc', 'Tên Z - A'],
                ['gia_them:asc', 'Giá tăng dần'],
                ['gia_them:desc', 'Giá giảm dần']
            ]
            : [
                ['id:asc', 'Mặc định'],
                ['id:desc', 'Mới nhất'],
                ['ten:asc', 'Tên A - Z'],
                ['ten:desc', 'Tên Z - A'],
                ['mon_count:desc', 'Nhiều món liên kết'],
                ['tuy_chon_count:desc', 'Nhiều lựa chọn']
            ];

        const sapXep = taoSelect(
            'Sắp xếp',
            prefix + '-sort',
            optionsSapXep
        );

        const moiTrang = taoSelect(
            'Số dòng mỗi trang',
            prefix + '-page-size',
            [
                ['5', '5'],
                ['10', '10'],
                ['20', '20'],
                ['50', '50']
            ]
        );

        moiTrang.select.value = '10';

        const locNhom = laTuyChon
            ? taoSelect(
                'Nhóm tùy chọn',
                prefix + '-group',
                [['', 'Tất cả nhóm']]
            )
            : null;

        const nutTim = taoThe(
            'button',
            'Tìm kiếm',
            'button button-primary'
        );

        nutTim.type = 'submit';

        form.append(timKiem.group);

        if (locNhom) {
            form.appendChild(locNhom.group);
        }

        form.append(
            trangThai.group,
            sapXep.group,
            moiTrang.group,
            nutTim
        );

        section.querySelector('.admin-table-scroll')
            .before(form);

        function query(page) {
            const params = new URLSearchParams();

            const keyword = timKiem.input.value.trim();

            if (keyword) {
                params.set('tu_khoa', keyword);
            }

            if (trangThai.select.value !== '') {
                params.set(
                    'hoat_dong',
                    trangThai.select.value
                );
            }

            if (locNhom?.select.value) {
                params.set(
                    'nhom_tuy_chon_id',
                    locNhom.select.value
                );
            }

            const [sort, direction] =
                sapXep.select.value.split(':');

            params.set('sap_xep', sort);
            params.set('huong', direction);

            params.set(
                'moi_trang',
                moiTrang.select.value
            );

            params.set('page', page);

            return params.toString();
        }

        return {
            form,
            timKiem,
            trangThai,
            sapXep,
            moiTrang,
            locNhom,
            query
        };
    }

    const boLocNhom = taoBoLoc(
        sectionDanhSachNhom,
        'c6-group',
        false
    );

    const boLocTuyChon = taoBoLoc(
        sectionDanhSachTuyChon,
        'c6-choice',
        true
    );

    function taoPhanTrang(section, donVi, tai) {

        const state = {
            page: 1,
            last: 1
        };

        const box = taoThe(
            'div',
            '',
            'c6-option-pagination'
        );

        const truoc = taoNut(
            'Trang trước',
            'button-secondary',
            () => {
                if (state.page > 1) {
                    tai(state.page - 1);
                }
            }
        );

        const sau = taoNut(
            'Trang sau',
            'button-secondary',
            () => {
                if (state.page < state.last) {
                    tai(state.page + 1);
                }
            }
        );

        const info = taoThe('span');

        box.append(truoc, info, sau);

        section.querySelector('.admin-table-scroll')
            .after(box);

        function capNhat(data) {

            state.page = data.current_page;
            state.last = data.last_page || 1;

            info.textContent =
                `Trang ${state.page}/${state.last}` +
                ` — Tổng: ${data.total} ${donVi}`;

            truoc.disabled = state.page <= 1;
            sau.disabled = state.page >= state.last;
        }

        return { state, capNhat };
    }

    const phanTrangNhom = taoPhanTrang(
        sectionDanhSachNhom,
        'nhóm',
        taiDanhSachNhom
    );

    const phanTrangTuyChon = taoPhanTrang(
        sectionDanhSachTuyChon,
        'lựa chọn',
        taiDanhSachTuyChon
    );

    // =====================================
    // 7. TAI NHOM CHO CAC SELECT
    // =====================================

    async function taiDuLieuBieuMau() {

        const k = await goi(
            'GET',
            API_NHOM + '/du-lieu-bieu-mau'
        );

        danhSachNhom = k.data || [];

        const selectForm = $('option-group');
        const selectLoc = boLocTuyChon.locNhom.select;

        const giaTriForm = selectForm.value;
        const giaTriLoc = selectLoc.value;

        selectForm.replaceChildren(
            taoOption('', '-- Chọn nhóm --')
        );

        selectLoc.replaceChildren(
            taoOption('', 'Tất cả nhóm')
        );

        danhSachNhom.forEach(nhom => {

            const ten = nhom.ten +
                (nhom.hoat_dong
                    ? ''
                    : ' (Ngừng hoạt động)');

            selectForm.appendChild(
                taoOption(nhom.id, ten)
            );

            selectLoc.appendChild(
                taoOption(nhom.id, ten)
            );
        });

        selectForm.value = giaTriForm;
        selectLoc.value = giaTriLoc;

        if (selectForm.selectedIndex < 0) {
            selectForm.value = '';
        }

        if (selectLoc.selectedIndex < 0) {
            selectLoc.value = '';
        }
    }

    // =====================================
    // 8. HIEN THI DANH SACH NHOM
    // =====================================

    function taoDongNhom(nhom) {

        const tr = document.createElement('tr');

        tr.append(
            taoThe('td', maNhom(nhom.id)),

            taoThe(
                'td',
                nhom.ten,
                'option-group-name'
            ),

            taoThe(
                'td',
                nhom.mo_ta || 'Chưa có mô tả'
            ),

            taoThe('td', nhom.tuy_chon_count ?? 0),

            taoThe('td', nhom.mon_count ?? 0)
        );

        const tdStatus = document.createElement('td');

        tdStatus.appendChild(
            taoTrangThai(nhom.hoat_dong)
        );

        tr.appendChild(tdStatus);

        const tdActions = document.createElement('td');

        const actions = taoThe(
            'div',
            '',
            'admin-actions'
        );

        actions.append(
            taoNut(
                'Xem',
                'button-secondary',
                () => xemNhom(nhom.id)
            ),

            taoNut(
                'Chỉnh sửa',
                'button-primary',
                () => suaNhom(nhom.id)
            ),

            taoNut(
                'Lựa chọn',
                'button-secondary',
                () => locTheoNhom(nhom.id)
            ),

            taoNut(
                'Xóa',
                'c6-option-delete',
                () => xoaNhom(nhom)
            )
        );

        tdActions.appendChild(actions);
        tr.appendChild(tdActions);

        return tr;
    }

    function hienThiRong(tbody, message) {
        const tr = document.createElement('tr');

        const td = taoThe('td', message);

        td.colSpan = 7;

        tr.appendChild(td);
        tbody.appendChild(tr);
    }

    let phienNhom = 0;

    async function taiDanhSachNhom(page = 1) {

        const phien = ++phienNhom;

        try {
            const k = await goi(
                'GET',
                API_NHOM + '?' + boLocNhom.query(page)
            );

            if (phien !== phienNhom) return;

            const data = k.data;

            if (data.current_page > data.last_page) {
                return taiDanhSachNhom(data.last_page || 1);
            }

            tbodyNhom.replaceChildren();

            if (!data.data.length) {
                hienThiRong(
                    tbodyNhom,
                    'Không tìm thấy nhóm tùy chọn.'
                );
            } else {
                data.data.forEach(nhom => {
                    tbodyNhom.appendChild(
                        taoDongNhom(nhom)
                    );
                });
            }

            phanTrangNhom.capNhat(data);

        } catch (error) {
            if (phien === phienNhom) {
                bao(thongBaoNhom, error.message, false);
            }
        }
    }

    // =====================================
    // 9. HIEN THI DANH SACH LUA CHON
    // =====================================

    function taoDongTuyChon(item) {

        const tr = document.createElement('tr');

        tr.append(
            taoThe('td', maTuyChon(item.id)),

            taoThe(
                'td',
                item.ten,
                'option-group-name'
            ),

            taoThe(
                'td',
                item.nhom_tuy_chon?.ten || ''
            ),

            taoThe(
                'td',
                dinhDangTien(item.gia_them),
                'admin-price'
            ),

            taoThe('td', item.thu_tu)
        );

        const tdStatus = document.createElement('td');

        tdStatus.appendChild(
            taoTrangThai(item.hoat_dong)
        );

        tr.appendChild(tdStatus);

        const tdActions = document.createElement('td');

        const actions = taoThe(
            'div',
            '',
            'admin-actions'
        );

        actions.append(
            taoNut(
                'Xem',
                'button-secondary',
                () => xemTuyChon(item.id)
            ),

            taoNut(
                'Chỉnh sửa',
                'button-primary',
                () => suaTuyChon(item.id)
            ),

            taoNut(
                'Xóa',
                'c6-option-delete',
                () => xoaTuyChon(item)
            )
        );

        tdActions.appendChild(actions);
        tr.appendChild(tdActions);

        return tr;
    }

    let phienTuyChon = 0;

    async function taiDanhSachTuyChon(page = 1) {

        const phien = ++phienTuyChon;

        try {
            const k = await goi(
                'GET',

                API_TUY_CHON + '?' +
                boLocTuyChon.query(page)
            );

            if (phien !== phienTuyChon) return;

            const data = k.data;

            if (data.current_page > data.last_page) {
                return taiDanhSachTuyChon(
                    data.last_page || 1
                );
            }

            tbodyTuyChon.replaceChildren();

            if (!data.data.length) {
                hienThiRong(
                    tbodyTuyChon,
                    'Không tìm thấy lựa chọn.'
                );
            } else {
                data.data.forEach(item => {
                    tbodyTuyChon.appendChild(
                        taoDongTuyChon(item)
                    );
                });
            }

            phanTrangTuyChon.capNhat(data);

        } catch (error) {
            if (phien === phienTuyChon) {
                bao(
                    thongBaoTuyChon,
                    error.message,
                    false
                );
            }
        }
    }

    // =====================================
    // 10. XEM CHI TIET NHOM
    // =====================================

    async function xemNhom(id) {
        try {
            const k = await goi(
                'GET',
                API_NHOM + '/' + id
            );

            const nhom = k.data;

            const luaChon = (nhom.tuy_chon || [])
                .map(item =>
                    '- ' + item.ten +
                    ': ' + dinhDangTien(item.gia_them)
                )
                .join('\n');

            const mon = (nhom.mon || [])
                .map(item => {

                    const p = item.pivot || {};

                    return '- ' + item.ten +
                        ' (' +
                        p.so_luong_toi_thieu +
                        ' - ' +
                        p.so_luong_toi_da +
                        ', ' +
                        (Number(p.bat_buoc)
                            ? 'Bắt buộc'
                            : 'Không bắt buộc') +
                        ')';
                })
                .join('\n');

            alert([
                'CHI TIẾT NHÓM TÙY CHỌN',
                '',
                'Mã nhóm: ' + maNhom(nhom.id),
                'Tên nhóm: ' + nhom.ten,
                'Mô tả: ' + (nhom.mo_ta || 'Không có'),
                'Trạng thái: ' +
                    (nhom.hoat_dong
                        ? 'Đang hoạt động'
                        : 'Ngừng hoạt động'),
                '',
                'Danh sách lựa chọn:',
                luaChon || 'Chưa có lựa chọn',
                '',
                'Món ăn liên kết:',
                mon || 'Chưa liên kết món ăn'
            ].join('\n'));

        } catch (error) {
            alert(error.message);
        }
    }

    // =====================================
    // 11. CHINH SUA NHOM
    // =====================================

    async function suaNhom(id) {

        if (dangLuu) return;

        try {
            const k = await goi(
                'GET',
                API_NHOM + '/' + id
            );

            const nhom = k.data;

            idNhomDangSua = nhom.id;

            $('group-name').value = nhom.ten;

            $('group-description').value =
                nhom.mo_ta || '';

            $('group-status').value =
                nhom.hoat_dong
                    ? 'active'
                    : 'inactive';

            tieuDeNhom.textContent =
                'Chỉnh sửa nhóm tùy chọn';

            nutLuuNhom.textContent = 'Cập nhật nhóm';

            nutHuyNhom.hidden = false;

            anThongBao(thongBaoNhom);

            sectionNhom.scrollIntoView({
                behavior: 'smooth'
            });

        } catch (error) {
            alert(error.message);
        }
    }

    function lamMoiNhom(xoaThongBao = true) {

        idNhomDangSua = null;

        $('group-name').value = '';
        $('group-description').value = '';
        $('group-status').value = 'active';

        tieuDeNhom.textContent =
            'Tạo nhóm tùy chọn mới';

        nutLuuNhom.textContent =
            'Tạo nhóm tùy chọn';

        nutHuyNhom.hidden = true;

        if (xoaThongBao) {
            anThongBao(thongBaoNhom);
        }
    }

    // =====================================
    // 12. THEM VA CAP NHAT NHOM
    // =====================================

    formNhom.addEventListener(
        'submit',
        async event => {

            event.preventDefault();

            if (dangLuu || !formNhom.reportValidity()) {
                return;
            }

            dangLuu = true;

            nutLuuNhom.disabled = true;
            nutHuyNhom.disabled = true;

            try {
                const duLieu = {
                    ten: $('group-name').value.trim(),

                    mo_ta: $('group-description')
                        .value.trim(),

                    hoat_dong:
                        $('group-status').value === 'active'
                };

                const dangSua = idNhomDangSua !== null;

                const k = await goi(
                    dangSua ? 'PUT' : 'POST',

                    dangSua
                        ? API_NHOM + '/' + idNhomDangSua
                        : API_NHOM,

                    duLieu
                );

                bao(thongBaoNhom, k.message);

                lamMoiNhom(false);

                await taiDuLieuBieuMau();
                await taiDanhSachNhom(1);
                await taiDanhSachTuyChon(1);

            } catch (error) {
                bao(
                    thongBaoNhom,
                    error.message,
                    false
                );

            } finally {
                dangLuu = false;

                nutLuuNhom.disabled = false;
                nutHuyNhom.disabled = false;
            }
        }
    );

    // =====================================
    // 13. XOA NHOM
    // =====================================

    async function xoaNhom(nhom) {

        if (dangLuu) return;

        if (Number(nhom.mon_count) > 0) {
            alert(
                'Không thể xóa nhóm đang liên kết với món ăn.'
            );
            return;
        }

        if (Number(nhom.tuy_chon_count) > 0) {
            alert(
                'Không thể xóa nhóm đang chứa lựa chọn.'
            );
            return;
        }

        if (!confirm(
            'Bạn có chắc muốn xóa nhóm "' +
            nhom.ten + '"?'
        )) {
            return;
        }

        dangLuu = true;

        try {
            const k = await goi(
                'DELETE',
                API_NHOM + '/' + nhom.id
            );

            if (idNhomDangSua === nhom.id) {
                lamMoiNhom();
            }

            bao(thongBaoNhom, k.message);
            alert(k.message);

            await taiDuLieuBieuMau();

            await taiDanhSachNhom(
                phanTrangNhom.state.page
            );

            await taiDanhSachTuyChon(1);

        } catch (error) {
            bao(thongBaoNhom, error.message, false);
            alert(error.message);

        } finally {
            dangLuu = false;
        }
    }

    // =====================================
    // 14. XEM CHI TIET LUA CHON
    // =====================================

    async function xemTuyChon(id) {

        try {
            const k = await goi(
                'GET',
                API_TUY_CHON + '/' + id
            );

            const item = k.data;

            alert([
                'CHI TIẾT LỰA CHỌN',
                '',
                'Mã: ' + maTuyChon(item.id),
                'Tên: ' + item.ten,
                'Nhóm: ' + item.nhom_tuy_chon?.ten,
                'Giá cộng thêm: ' +
                    dinhDangTien(item.gia_them),
                'Thứ tự: ' + item.thu_tu,
                'Trạng thái: ' +
                    (item.hoat_dong
                        ? 'Đang sử dụng'
                        : 'Ngừng sử dụng')
            ].join('\n'));

        } catch (error) {
            alert(error.message);
        }
    }

    // =====================================
    // 15. CHINH SUA LUA CHON
    // =====================================

    async function suaTuyChon(id) {

        if (dangLuu) return;

        try {
            const k = await goi(
                'GET',
                API_TUY_CHON + '/' + id
            );

            const item = k.data;

            idTuyChonDangSua = item.id;

            $('option-group').value =
                item.nhom_tuy_chon_id;

            $('option-group').disabled = true;

            $('option-name').value = item.ten;

            $('option-price').value = item.gia_them;

            $('option-order').value = item.thu_tu;

            $('option-status').value =
                item.hoat_dong
                    ? 'active'
                    : 'inactive';

            tieuDeTuyChon.textContent =
                'Chỉnh sửa lựa chọn';

            nutLuuTuyChon.textContent =
                'Cập nhật lựa chọn';

            nutHuyTuyChon.hidden = false;

            anThongBao(thongBaoTuyChon);

            sectionTuyChon.scrollIntoView({
                behavior: 'smooth'
            });

        } catch (error) {
            alert(error.message);
        }
    }

    function lamMoiTuyChon(xoaThongBao = true) {

        idTuyChonDangSua = null;

        $('option-group').disabled = false;
        $('option-group').value = '';

        $('option-name').value = '';
        $('option-price').value = '0';
        $('option-order').value = '0';
        $('option-status').value = 'active';

        tieuDeTuyChon.textContent =
            'Thêm lựa chọn vào nhóm';

        nutLuuTuyChon.textContent =
            'Thêm lựa chọn';

        nutHuyTuyChon.hidden = true;

        if (xoaThongBao) {
            anThongBao(thongBaoTuyChon);
        }
    }

    // =====================================
    // 16. THEM VA CAP NHAT LUA CHON
    // =====================================

    formTuyChon.addEventListener(
        'submit',
        async event => {

            event.preventDefault();

            if (
                dangLuu ||
                !formTuyChon.reportValidity()
            ) {
                return;
            }

            dangLuu = true;

            nutLuuTuyChon.disabled = true;
            nutHuyTuyChon.disabled = true;

            try {
                const duLieu = {
                    nhom_tuy_chon_id: Number(
                        $('option-group').value
                    ),

                    ten: $('option-name').value.trim(),

                    gia_them: Number(
                        $('option-price').value
                    ),

                    thu_tu: Number(
                        $('option-order').value
                    ),

                    hoat_dong:
                        $('option-status').value === 'active'
                };

                const dangSua =
                    idTuyChonDangSua !== null;

                const k = await goi(
                    dangSua ? 'PUT' : 'POST',

                    dangSua
                        ? API_TUY_CHON + '/' +
                            idTuyChonDangSua
                        : API_TUY_CHON,

                    duLieu
                );

                bao(thongBaoTuyChon, k.message);

                lamMoiTuyChon(false);

                await taiDanhSachNhom(
                    phanTrangNhom.state.page
                );

                await taiDanhSachTuyChon(1);

            } catch (error) {
                bao(
                    thongBaoTuyChon,
                    error.message,
                    false
                );

            } finally {
                dangLuu = false;

                nutLuuTuyChon.disabled = false;
                nutHuyTuyChon.disabled = false;
            }
        }
    );

    // =====================================
    // 17. XOA LUA CHON
    // =====================================

    async function xoaTuyChon(item) {

        if (dangLuu) return;

        if (!confirm(
            'Bạn có chắc muốn xóa lựa chọn "' +
            item.ten + '"?'
        )) {
            return;
        }

        dangLuu = true;

        try {
            const k = await goi(
                'DELETE',
                API_TUY_CHON + '/' + item.id
            );

            if (idTuyChonDangSua === item.id) {
                lamMoiTuyChon();
            }

            bao(thongBaoTuyChon, k.message);
            alert(k.message);

            await taiDanhSachNhom(
                phanTrangNhom.state.page
            );

            await taiDanhSachTuyChon(
                phanTrangTuyChon.state.page
            );

        } catch (error) {
            bao(
                thongBaoTuyChon,
                error.message,
                false
            );

            alert(error.message);

        } finally {
            dangLuu = false;
        }
    }

    // =====================================
    // 18. LOC LUA CHON THEO NHOM
    // =====================================

    function locTheoNhom(id) {

        boLocTuyChon.timKiem.input.value = '';

        boLocTuyChon.trangThai.select.value = '';

        boLocTuyChon.locNhom.select.value =
            String(id);

        taiDanhSachTuyChon(1);

        sectionDanhSachTuyChon.scrollIntoView({
            behavior: 'smooth'
        });
    }

    // =====================================
    // 19. SU KIEN BO LOC
    // =====================================

    function ganSuKienLoc(boLoc, tai) {

        boLoc.form.addEventListener(
            'submit',
            event => {
                event.preventDefault();
                tai(1);
            }
        );

        const selects = [
            boLoc.trangThai.select,
            boLoc.sapXep.select,
            boLoc.moiTrang.select
        ];

        if (boLoc.locNhom) {
            selects.push(boLoc.locNhom.select);
        }

        selects.forEach(el => {
            el.addEventListener('change', () => {
                tai(1);
            });
        });
    }

    ganSuKienLoc(boLocNhom, taiDanhSachNhom);

    ganSuKienLoc(
        boLocTuyChon,
        taiDanhSachTuyChon
    );

    // =====================================
    // 20. KHOI TAO TRANG
    // =====================================

    nutLuuNhom.disabled = true;
    nutLuuTuyChon.disabled = true;

    try {
        await taiDuLieuBieuMau();

        await Promise.all([
            taiDanhSachNhom(1),
            taiDanhSachTuyChon(1)
        ]);

        nutLuuNhom.disabled = false;
        nutLuuTuyChon.disabled = false;

    } catch (error) {
        bao(thongBaoNhom, error.message, false);
        alert(error.message);
    }
});
