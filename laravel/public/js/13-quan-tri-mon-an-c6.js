document.addEventListener('DOMContentLoaded', async () => {
    'use strict';

    const API = '/api/admin/mon-an';

    const $ = (id) => document.getElementById(id);

    const form = document.querySelector('#food-form .admin-form');
    const formTimKiem = document.querySelector('#food-list .search-form');
    const tbody = document.querySelector('#food-list tbody');
    const tieuDe = document.querySelector('#food-form .section-title');
    const nutLuu = form.querySelector('button[type="submit"]');
    const nutReset = form.querySelector('button[type="reset"]');

    let idDangSua = null;
    let trangHienTai = 1;
    let tongSoTrang = 1;
    let danhMuc = [];
    let nhomTuyChon = [];
    let dangLuu = false;
    let phienTaiDanhSach = 0;

    const TRANG_THAI = {
        dang_kinh_doanh: 'Đang kinh doanh',
        tam_het: 'Tạm hết món',
        ngung_kinh_doanh: 'Ngừng kinh doanh'
    };

    // =========================================
    // 1. HAM TIEN ICH
    // =========================================

    function taoThe(tag, noiDung = '', className = '') {
        const el = document.createElement(tag);

        if (noiDung !== '') {
            el.textContent = noiDung;
        }

        if (className) {
            el.className = className;
        }

        return el;
    }

    function taoNut(ten, className, hamXuLy) {
        const nut = taoThe(
            'button',
            ten,
            'button admin-small-button ' + className
        );

        nut.type = 'button';

        nut.addEventListener('click', hamXuLy);

        return nut;
    }

    function taoOption(value, label) {
        const option = document.createElement('option');

        option.value = value;
        option.textContent = label;

        return option;
    }

    function dinhDangTien(gia) {
        return Number(gia || 0)
            .toLocaleString('vi-VN') + ' đồng';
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

    function hienThiThongBao(message, thanhCong = true) {
        thongBao.textContent = message;
        thongBao.hidden = false;

        thongBao.className = thanhCong
            ? 'c6-food-message c6-food-success'
            : 'c6-food-message c6-food-error';
    }

    function anThongBao() {
        thongBao.hidden = true;
        thongBao.textContent = '';
    }

    async function goi(method, path, data = null) {
        const k = await goiApi(method, path, data);

        if (!k?.success) {
            throw new Error(thongBaoLoi(k));
        }

        return k;
    }

    // =========================================
    // 2. BO SUNG CAC TRUONG BIEU MAU
    // =========================================

    function taoTruong(labelText, id, type = 'text') {
        const group = taoThe('div', '', 'form-group');

        const label = taoThe('label', labelText);
        label.htmlFor = id;

        const input = document.createElement('input');

        input.id = id;
        input.type = type;

        group.append(label, input);

        return { group, input };
    }

    function taoSelect(labelText, id, options) {
        const group = taoThe('div', '', 'form-group');

        const label = taoThe('label', labelText);
        label.htmlFor = id;

        const select = document.createElement('select');
        select.id = id;

        options.forEach(([value, text]) => {
            select.appendChild(taoOption(value, text));
        });

        group.append(label, select);

        return { group, select };
    }

    // Ma mon an

    const truongMa = taoTruong(
        'Mã món ăn *',
        'food-code'
    );

    truongMa.input.required = true;
    truongMa.input.maxLength = 50;
    truongMa.input.placeholder = 'Ví dụ: MA026';
    truongMa.input.pattern = '[A-Za-z0-9_\\-]+';

    $('food-name').closest('.form-group')
        .before(truongMa.group);

    // Dong bo trang thai voi Backend

    $('food-status').replaceChildren();

    Object.entries(TRANG_THAI).forEach(([value, label]) => {
        $('food-status').appendChild(
            taoOption(value, label)
        );
    });

    $('food-price').min = '1000';
    $('food-price').max = '100000000';
    $('food-price').step = '1';

    // Tam an mon noi bat do CSDL chua ho tro

    $('food-featured').closest('.form-group').hidden = true;
    $('food-featured').disabled = true;

    // Thong bao ket qua

    const thongBao = taoThe('div', '', 'c6-food-message');

    thongBao.hidden = true;
    thongBao.setAttribute('role', 'status');
    thongBao.setAttribute('aria-live', 'polite');

    form.before(thongBao);

    // Nut huy chinh sua

    const nutHuy = taoNut(
        'Hủy chỉnh sửa',
        'button-secondary',
        () => lamMoiForm()
    );

    nutHuy.hidden = true;
    nutReset.after(nutHuy);

    // Hinh anh xem truoc

    const anhXemTruoc = document.createElement('img');

    anhXemTruoc.className = 'c6-food-preview';
    anhXemTruoc.alt = 'Hình ảnh món ăn';
    anhXemTruoc.hidden = true;

    $('food-image').after(anhXemTruoc);

    let urlAnhTam = null;

    function xoaAnhTam() {
        if (urlAnhTam) {
            URL.revokeObjectURL(urlAnhTam);
            urlAnhTam = null;
        }
    }

    function hienThiAnh(path) {
        xoaAnhTam();

        anhXemTruoc.hidden = true;
        anhXemTruoc.removeAttribute('src');

        if (
            typeof path === 'string' &&
            /^(\/?images\/|\/api\/anh-mon\/)[A-Za-z0-9_./-]+$/.test(path) &&
            !path.includes('..')
        ) {
            anhXemTruoc.src = path.startsWith('/')
                ? path
                : '/' + path;

            anhXemTruoc.hidden = false;
        }
    }

    $('food-image').addEventListener('change', () => {
        const file = $('food-image').files[0];

        xoaAnhTam();

        if (!file) {
            anhXemTruoc.hidden = true;
            anhXemTruoc.removeAttribute('src');
            return;
        }

        if (
            !['image/jpeg', 'image/png', 'image/webp']
                .includes(file.type)
        ) {
            alert('Chỉ chấp nhận ảnh JPG, PNG hoặc WebP.');
            $('food-image').value = '';
            anhXemTruoc.hidden = true;
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Dung lượng ảnh không được vượt quá 2 MB.');
            $('food-image').value = '';
            anhXemTruoc.hidden = true;
            return;
        }

        urlAnhTam = URL.createObjectURL(file);
        anhXemTruoc.src = urlAnhTam;
        anhXemTruoc.hidden = false;
    });

    // =========================================
    // 3. CAU HINH NHOM TUY CHON
    // =========================================

    const selectNhomCu = $('food-options');

    const groupNhom = selectNhomCu.closest('.form-group');

    const vungNhom = taoThe(
        'div',
        '',
        'c6-option-group-list'
    );

    groupNhom.querySelector('label')
        .removeAttribute('for');

    selectNhomCu.replaceWith(vungNhom);

    const ghiChuNhom = groupNhom.querySelector('.form-note');

    if (ghiChuNhom) {
        ghiChuNhom.textContent =
            'Chọn nhóm tùy chọn và thiết lập số lượng tối thiểu, ' +
            'tối đa, bắt buộc và thứ tự hiển thị.';
    }

    function taoCauHinhNhom(nhom, pivot = null) {
        const box = taoThe(
            'div',
            '',
            'c6-option-group'
        );

        box.dataset.id = nhom.id;

        const labelChon = taoThe(
            'label',
            '',
            'c6-option-checkbox'
        );

        const chon = document.createElement('input');
        chon.type = 'checkbox';
        chon.className = 'c6-group-selected';
        chon.checked = Boolean(pivot);

        const ten = taoThe(
            'span',
            nhom.ten +
            (nhom.hoat_dong ? '' : ' (Ngừng hoạt động)')
        );

        labelChon.append(chon, ten);

        const soLuaChon = taoThe(
            'p',
            'Số lựa chọn hoạt động: ' +
            Number(nhom.tuy_chon_hoat_dong_count || 0),
            'form-note'
        );

        const cauHinh = taoThe(
            'div',
            '',
            'c6-option-config'
        );

        const batBuocLabel = taoThe(
            'label',
            '',
            'c6-option-checkbox'
        );

        const batBuoc = document.createElement('input');

        batBuoc.type = 'checkbox';
        batBuoc.className = 'c6-group-required';
        batBuoc.checked = Boolean(
            Number(pivot?.bat_buoc || 0)
        );

        batBuocLabel.append(
            batBuoc,
            document.createTextNode('Bắt buộc')
        );

        function taoSo(label, className, value, max) {
            const wrap = taoThe('div', '', 'form-group');

            const input = document.createElement('input');

            input.type = 'number';
            input.min = '0';
            input.max = String(max);
            input.step = '1';
            input.value = String(value);
            input.className = className;

            const labelEl = taoThe('label', label);

            const inputId =
                'c6-' + nhom.id + '-' + className;

            input.id = inputId;
            labelEl.htmlFor = inputId;

            wrap.append(labelEl, input);

            return wrap;
        }

        cauHinh.append(
            batBuocLabel,

            taoSo(
                'Tối thiểu',
                'c6-group-min',
                pivot?.so_luong_toi_thieu ?? 0,
                100
            ),

            taoSo(
                'Tối đa',
                'c6-group-max',
                pivot?.so_luong_toi_da ?? 1,
                100
            ),

            taoSo(
                'Thứ tự',
                'c6-group-order',
                pivot?.thu_tu ?? 0,
                100000
            )
        );

        function capNhatCauHinh() {
            cauHinh.hidden = !chon.checked;

            cauHinh.querySelectorAll('input')
                .forEach(input => {
                    input.disabled = !chon.checked;
                });
        }

        chon.addEventListener('change', capNhatCauHinh);

        capNhatCauHinh();

        box.append(labelChon, soLuaChon, cauHinh);

        return box;
    }

    function veNhomTuyChon(nhomDaChon = []) {
        vungNhom.replaceChildren();

        const map = new Map(
            nhomDaChon.map(nhom => [
                Number(nhom.id),
                nhom.pivot
            ])
        );

        if (!nhomTuyChon.length) {
            vungNhom.textContent = 'Chưa có nhóm tùy chọn.';
            return;
        }

        nhomTuyChon.forEach(nhom => {
            vungNhom.appendChild(
                taoCauHinhNhom(
                    nhom,
                    map.get(Number(nhom.id)) || null
                )
            );
        });
    }

    function docNhomTuyChon() {
        const ketQua = [];

        vungNhom.querySelectorAll('.c6-option-group')
            .forEach(box => {

                if (
                    !box.querySelector('.c6-group-selected')
                        .checked
                ) {
                    return;
                }

                const batBuoc =
                    box.querySelector('.c6-group-required')
                        .checked;

                const toiThieu = Number(
                    box.querySelector('.c6-group-min').value
                );

                const toiDa = Number(
                    box.querySelector('.c6-group-max').value
                );

                if (
                    toiThieu > toiDa ||
                    (batBuoc && toiDa < 1)
                ) {
                    throw new Error(
                        'Giới hạn số lượng tùy chọn không hợp lệ.'
                    );
                }

                ketQua.push({
                    id: Number(box.dataset.id),
                    bat_buoc: batBuoc,
                    so_luong_toi_thieu: toiThieu,
                    so_luong_toi_da: toiDa,
                    thu_tu: Number(
                        box.querySelector('.c6-group-order')
                            .value
                    )
                });
            });

        return ketQua;
    }

    // =========================================
    // 4. BO LOC VA PHAN TRANG
    // =========================================

    const nutTim = formTimKiem.querySelector(
        'button[type="submit"]'
    );

    $('food-search').placeholder = 'Nhập tên hoặc mã món';

    const locTrangThai = taoSelect(
        'Trạng thái',
        'filter-food-status',
        [
            ['', 'Tất cả'],
            ...Object.entries(TRANG_THAI)
        ]
    );

    const giaTu = taoTruong(
        'Giá từ',
        'filter-price-from',
        'number'
    );

    const giaDen = taoTruong(
        'Giá đến',
        'filter-price-to',
        'number'
    );

    [giaTu.input, giaDen.input].forEach(input => {
        input.min = '0';
        input.max = '100000000';
        input.step = '1';
        input.placeholder = 'Không giới hạn';
    });

    const sapXep = taoSelect(
        'Sắp xếp',
        'filter-food-sort',
        [
            ['id:asc', 'Mặc định'],
            ['id:desc', 'Mới nhất'],
            ['ten:asc', 'Tên A - Z'],
            ['ten:desc', 'Tên Z - A'],
            ['gia:asc', 'Giá tăng dần'],
            ['gia:desc', 'Giá giảm dần']
        ]
    );

    const moiTrang = taoSelect(
        'Số dòng mỗi trang',
        'filter-food-page-size',
        [
            ['5', '5'],
            ['10', '10'],
            ['20', '20'],
            ['50', '50']
        ]
    );

    moiTrang.select.value = '10';

    [
        locTrangThai.group,
        giaTu.group,
        giaDen.group,
        sapXep.group,
        moiTrang.group
    ].forEach(group => nutTim.before(group));

    const phanTrang = taoThe(
        'div',
        '',
        'c6-food-pagination'
    );

    const nutTruoc = taoNut(
        'Trang trước',
        'button-secondary',
        () => {
            if (trangHienTai > 1) {
                taiDanhSach(trangHienTai - 1);
            }
        }
    );

    const nutSau = taoNut(
        'Trang sau',
        'button-secondary',
        () => {
            if (trangHienTai < tongSoTrang) {
                taiDanhSach(trangHienTai + 1);
            }
        }
    );

    const thongTinTrang = taoThe('span');

    phanTrang.append(nutTruoc, thongTinTrang, nutSau);

    document.querySelector('#food-list .admin-table-scroll')
        .after(phanTrang);

    document.querySelector('#food-list caption')
        .textContent = 'Danh sách món ăn từ cơ sở dữ liệu';

    function taoQuery(page) {
        const params = new URLSearchParams();

        const keyword = $('food-search').value.trim();
        const category = $('filter-category').value;
        const status = locTrangThai.select.value;
        const min = giaTu.input.value;
        const max = giaDen.input.value;

        const [sort, direction] =
            sapXep.select.value.split(':');

        if (
            min !== '' &&
            max !== '' &&
            Number(min) > Number(max)
        ) {
            throw new Error(
                'Giá tối đa phải lớn hơn hoặc bằng giá tối thiểu.'
            );
        }

        if (keyword) params.set('tu_khoa', keyword);
        if (category) params.set('danh_muc_id', category);
        if (status) params.set('tinh_trang', status);
        if (min !== '') params.set('gia_tu', min);
        if (max !== '') params.set('gia_den', max);

        params.set('sap_xep', sort);
        params.set('huong', direction);
        params.set('moi_trang', moiTrang.select.value);
        params.set('page', page);

        return params.toString();
    }

    // =========================================
    // 5. TAI DU LIEU BIEU MAU
    // =========================================

    async function taiDuLieuBieuMau() {
        const k = await goi(
            'GET',
            API + '/du-lieu-bieu-mau'
        );

        danhMuc = k.data.danh_muc || [];
        nhomTuyChon = k.data.nhom_tuy_chon || [];

        $('food-category').replaceChildren(
            taoOption('', '-- Chọn danh mục --')
        );

        $('filter-category').replaceChildren(
            taoOption('', 'Tất cả danh mục')
        );

        danhMuc.forEach(dm => {
            const ten = dm.ten +
                (dm.hoat_dong ? '' : ' (Ngừng hoạt động)');

            $('food-category').appendChild(
                taoOption(dm.id, ten)
            );

            $('filter-category').appendChild(
                taoOption(dm.id, ten)
            );
        });

        veNhomTuyChon();
    }

    // =========================================
    // 6. HIEN THI DANH SACH MON AN
    // =========================================

    function taoDong(mon) {
        const tr = document.createElement('tr');

        tr.appendChild(taoThe('td', mon.ma_mon));

        tr.appendChild(
            taoThe('td', mon.ten, 'admin-food-name')
        );

        tr.appendChild(
            taoThe(
                'td',
                mon.danh_muc?.ten || 'Không có danh mục'
            )
        );

        tr.appendChild(
            taoThe(
                'td',
                dinhDangTien(mon.gia),
                'admin-price'
            )
        );

        const tdTrangThai = document.createElement('td');

        let classTrangThai = 'status-cancelled';

        if (mon.tinh_trang === 'dang_kinh_doanh') {
            classTrangThai = 'status-ready';
        }

        if (mon.tinh_trang === 'tam_het') {
            classTrangThai = 'status-preparing';
        }

        tdTrangThai.appendChild(
            taoThe(
                'span',
                TRANG_THAI[mon.tinh_trang] || mon.tinh_trang,
                'status ' + classTrangThai
            )
        );

        tr.appendChild(tdTrangThai);

        const tdThaoTac = document.createElement('td');

        const actions = taoThe('div', '', 'admin-actions');

        actions.append(
            taoNut(
                'Xem',
                'button-secondary',
                () => xemMon(mon.id)
            ),

            taoNut(
                'Chỉnh sửa',
                'button-primary',
                () => suaMon(mon.id)
            ),

            taoNut(
                'Xóa',
                'c6-food-delete',
                () => xoaMon(mon.id, mon.ten)
            )
        );

        tdThaoTac.appendChild(actions);
        tr.appendChild(tdThaoTac);

        return tr;
    }

    async function taiDanhSach(page = 1) {
        const phien = ++phienTaiDanhSach;

        try {
            const k = await goi(
                'GET',
                API + '?' + taoQuery(page)
            );

            if (phien !== phienTaiDanhSach) return;

            const data = k.data;

            trangHienTai = data.current_page;
            tongSoTrang = data.last_page || 1;

            if (trangHienTai > tongSoTrang) {
                return taiDanhSach(tongSoTrang);
            }

            tbody.replaceChildren();

            if (!data.data.length) {
                const tr = document.createElement('tr');
                const td = taoThe(
                    'td',
                    'Không tìm thấy món ăn phù hợp.'
                );

                td.colSpan = 6;
                tr.appendChild(td);
                tbody.appendChild(tr);
            } else {
                data.data.forEach(mon => {
                    tbody.appendChild(taoDong(mon));
                });
            }

            thongTinTrang.textContent =
                `Trang ${trangHienTai}/${tongSoTrang}` +
                ` — Tổng: ${data.total} món ăn`;

            nutTruoc.disabled = trangHienTai <= 1;
            nutSau.disabled = trangHienTai >= tongSoTrang;

        } catch (error) {
            if (phien === phienTaiDanhSach) {
                hienThiThongBao(error.message, false);
                alert(error.message);
            }
        }
    }

    // =========================================
    // 7. XEM CHI TIET MON AN
    // =========================================

    async function xemMon(id) {
        try {
            const k = await goi('GET', API + '/' + id);
            const mon = k.data;

            const nhom = (mon.nhom_tuy_chon || [])
                .map(n => {
                    const p = n.pivot || {};

                    return n.ten +
                        ` (${p.so_luong_toi_thieu}` +
                        ` - ${p.so_luong_toi_da})`;
                })
                .join('\n');

            alert([
                'CHI TIẾT MÓN ĂN',
                '',
                'Mã món: ' + mon.ma_mon,
                'Tên món: ' + mon.ten,
                'Danh mục: ' + (mon.danh_muc?.ten || ''),
                'Giá bán: ' + dinhDangTien(mon.gia),
                'Mô tả: ' + (mon.mo_ta || 'Chưa có mô tả'),
                'Trạng thái: ' +
                    (TRANG_THAI[mon.tinh_trang] || mon.tinh_trang),
                '',
                'Nhóm tùy chọn:',
                nhom || 'Không có'
            ].join('\n'));

        } catch (error) {
            alert(error.message);
        }
    }

    // =========================================
    // 8. CHINH SUA MON AN
    // =========================================

    async function suaMon(id) {
        if (dangLuu) return;

        try {
            const k = await goi('GET', API + '/' + id);
            const mon = k.data;

            idDangSua = mon.id;

            $('food-code').value = mon.ma_mon;
            $('food-name').value = mon.ten;
            $('food-category').value = mon.danh_muc_id;
            $('food-price').value = mon.gia;
            $('food-description').value = mon.mo_ta || '';
            $('food-status').value = mon.tinh_trang;
            $('food-image').value = '';

            hienThiAnh(mon.hinh_anh);
            veNhomTuyChon(mon.nhom_tuy_chon || []);

            tieuDe.textContent = 'Chỉnh sửa món ăn';
            nutLuu.textContent = 'Cập nhật món ăn';
            nutHuy.hidden = false;

            anThongBao();

            $('food-form').scrollIntoView({
                behavior: 'smooth'
            });

        } catch (error) {
            alert(error.message);
        }
    }

    function lamMoiForm(xoaThongBao = true) {
        idDangSua = null;

        $('food-code').value = '';
        $('food-name').value = '';
        $('food-category').value = '';
        $('food-price').value = '';
        $('food-description').value = '';
        $('food-status').value = 'dang_kinh_doanh';
        $('food-image').value = '';

        hienThiAnh(null);
        veNhomTuyChon();

        tieuDe.textContent = 'Thêm món ăn mới';
        nutLuu.textContent = 'Lưu món ăn';
        nutHuy.hidden = true;

        if (xoaThongBao) anThongBao();
    }

    // =========================================
    // 9. UPLOAD ANH QUA API C5
    // =========================================

    function docCsrf() {
        const cookie = document.cookie
            .split(';')
            .map(s => s.trim())
            .find(s => s.startsWith('XSRF-TOKEN='));

        return cookie
            ? decodeURIComponent(
                cookie.slice('XSRF-TOKEN='.length)
            )
            : '';
    }

    async function uploadAnh(id, file) {
        if (!docCsrf()) {
            await fetch('/api/nguoi-dung', {
                credentials: 'same-origin',
                headers: {
                    Accept: 'application/json'
                }
            });
        }

        const formData = new FormData();

        formData.append('hinh_anh', file);

        const response = await fetch(
            API + '/' + id + '/hinh-anh',
            {
                method: 'POST',

                credentials: 'same-origin',

                headers: {
                    Accept: 'application/json',
                    'X-XSRF-TOKEN': docCsrf()
                },

                body: formData
            }
        );

        const k = await response.json();

        if (!response.ok || !k.success) {
            throw new Error(thongBaoLoi(k));
        }

        return k;
    }

    // =========================================
    // 10. THEM VA CAP NHAT MON AN
    // =========================================

    form.addEventListener('submit', async event => {
        event.preventDefault();

        if (dangLuu || !form.reportValidity()) return;

        anThongBao();

        let daLuuMon = false;

        dangLuu = true;
        nutLuu.disabled = true;
        nutReset.disabled = true;
        nutHuy.disabled = true;

        try {
            const duLieu = {
                ma_mon: $('food-code').value
                    .trim().toUpperCase(),

                ten: $('food-name').value.trim(),

                danh_muc_id: Number(
                    $('food-category').value
                ),

                gia: Number($('food-price').value),

                mo_ta: $('food-description').value.trim(),

                tinh_trang: $('food-status').value,

                nhom_tuy_chon: docNhomTuyChon()
            };

            const file = $('food-image').files[0];

            const dangSua = idDangSua !== null;

            const k = await goi(
                dangSua ? 'PUT' : 'POST',

                dangSua
                    ? API + '/' + idDangSua
                    : API,

                duLieu
            );

            daLuuMon = true;
            idDangSua = k.data.id;

            if (file) {
                await uploadAnh(idDangSua, file);
            }

            hienThiThongBao(
                dangSua
                    ? 'Cập nhật món ăn thành công.'
                    : 'Thêm món ăn thành công.'
            );

            lamMoiForm(false);
            await taiDanhSach(1);

        } catch (error) {

            if (daLuuMon) {
                tieuDe.textContent = 'Chỉnh sửa món ăn';
                nutLuu.textContent = 'Cập nhật món ăn';
                nutHuy.hidden = false;

                hienThiThongBao(
                    'Thông tin món đã được lưu, nhưng tải ảnh thất bại. ' +
                    'Bạn có thể chọn lại ảnh và cập nhật. ' +
                    error.message,
                    false
                );

                await taiDanhSach(1);

            } else {
                hienThiThongBao(error.message, false);
            }

        } finally {
            dangLuu = false;
            nutLuu.disabled = false;
            nutReset.disabled = false;
            nutHuy.disabled = false;
        }
    });

    // =========================================
    // 11. XOA MON AN
    // =========================================

    async function xoaMon(id, ten) {
        if (dangLuu) return;

        if (!confirm('Bạn có chắc muốn xóa món "' + ten + '"?')) {
            return;
        }

        dangLuu = true;

        try {
            const k = await goi(
                'DELETE',
                API + '/' + id
            );

            if (Number(idDangSua) === Number(id)) {
                lamMoiForm();
            }

            hienThiThongBao(k.message);
            alert(k.message);

            await taiDanhSach(trangHienTai);

        } catch (error) {
            hienThiThongBao(error.message, false);
            alert(error.message);

        } finally {
            dangLuu = false;
        }
    }

    // =========================================
    // 12. SU KIEN TIM KIEM VA LOC
    // =========================================

    form.addEventListener('reset', event => {
        event.preventDefault();

        if (!dangLuu) {
            lamMoiForm();
        }
    });

    formTimKiem.addEventListener('submit', event => {
        event.preventDefault();
        taiDanhSach(1);
    });

    [
        $('filter-category'),
        locTrangThai.select,
        sapXep.select,
        moiTrang.select
    ].forEach(el => {
        el.addEventListener('change', () => {
            taiDanhSach(1);
        });
    });

    // =========================================
    // 13. KHOI TAO TRANG
    // =========================================

    nutLuu.disabled = true;

    // Xoa du lieu minh hoa truoc khi tai API
    tbody.replaceChildren();

    try {
        await taiDuLieuBieuMau();
        await taiDanhSach(1);

        nutLuu.disabled = false;

    } catch (error) {
        hienThiThongBao(error.message, false);
        alert(error.message);
    }
});
