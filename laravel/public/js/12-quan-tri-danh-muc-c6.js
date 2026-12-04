// CAMPUSBITE - C6
// Quan ly danh muc mon an

document.addEventListener('DOMContentLoaded', function () {

    const API = '/api/admin/danh-muc';

    const form = document.querySelector(
        '#category-form .admin-form'
    );

    const formTimKiem = document.querySelector(
        '#category-list .search-form'
    );

    const tbody = document.querySelector(
        '#category-list tbody'
    );

    const tieuDe = document.querySelector(
        '#category-form .section-title'
    );

    const ten = document.getElementById('category-name');

    const moTa = document.getElementById(
        'category-description'
    );

    const trangThai = document.getElementById(
        'category-status'
    );

    const timKiem = document.getElementById(
        'category-search'
    );

    const nutLuu = form.querySelector(
        'button[type="submit"]'
    );

    let idDangSua = null;
    let trangHienTai = 1;
    let tongSoTrang = 1;
    let dangLuu = false;
    let lanTai = 0;

    const danhSach = new Map();

    // ==========================================
    // 1. BO SUNG CAC THANH PHAN GIAO DIEN
    // ==========================================

    const thongBao = document.createElement('p');

    thongBao.hidden = true;
    thongBao.setAttribute('role', 'status');
    thongBao.style.padding = '12px';
    thongBao.style.marginBottom = '16px';
    thongBao.style.borderRadius = '8px';

    form.before(thongBao);

    // Them truong thu tu hien thi

    const nhomThuTu = document.createElement('div');

    nhomThuTu.className = 'form-group';

    nhomThuTu.innerHTML = `
        <label for="category-order">
            Thứ tự hiển thị
        </label>

        <input
            type="number"
            id="category-order"
            min="0"
            max="100000"
            value="0"
            required
        >
    `;

    form.querySelector('.form-actions')
        .before(nhomThuTu);

    const thuTu = document.getElementById(
        'category-order'
    );

    // Nut huy chinh sua

    const nutHuy = document.createElement('button');

    nutHuy.type = 'button';
    nutHuy.className = 'button button-secondary';
    nutHuy.textContent = 'Hủy chỉnh sửa';
    nutHuy.hidden = true;

    form.querySelector('.form-actions')
        .appendChild(nutHuy);

    // Bo loc trang thai

    const nhomLoc = document.createElement('div');

    nhomLoc.className = 'form-group';

    nhomLoc.innerHTML = `
        <label for="category-filter">
            Trạng thái
        </label>

        <select id="category-filter">
            <option value="">Tất cả</option>
            <option value="1">Đang hoạt động</option>
            <option value="0">Ngừng hoạt động</option>
        </select>
    `;

    formTimKiem.insertBefore(
        nhomLoc,
        formTimKiem.querySelector('button')
    );

    // Sap xep

    const nhomSapXep = document.createElement('div');

    nhomSapXep.className = 'form-group';

    nhomSapXep.innerHTML = `
        <label for="category-sort">
            Sắp xếp
        </label>

        <select id="category-sort">
            <option value="thu_tu:asc">
                Thứ tự hiển thị
            </option>
            <option value="ten:asc">
                Tên A - Z
            </option>
            <option value="ten:desc">
                Tên Z - A
            </option>
            <option value="id:desc">
                Mới nhất
            </option>
            <option value="mon_count:desc">
                Nhiều món nhất
            </option>
        </select>
    `;

    formTimKiem.insertBefore(
        nhomSapXep,
        formTimKiem.querySelector('button')
    );

    // So ban ghi moi trang

    const nhomMoiTrang = document.createElement('div');

    nhomMoiTrang.className = 'form-group';

    nhomMoiTrang.innerHTML = `
        <label for="category-per-page">
            Số dòng mỗi trang
        </label>

        <select id="category-per-page">
            <option value="5">5</option>
            <option value="10" selected>10</option>
            <option value="20">20</option>
            <option value="50">50</option>
        </select>
    `;

    formTimKiem.insertBefore(
        nhomMoiTrang,
        formTimKiem.querySelector('button')
    );

    const boLoc = document.getElementById(
        'category-filter'
    );

    const sapXep = document.getElementById(
        'category-sort'
    );

    const moiTrang = document.getElementById(
        'category-per-page'
    );

    // Tao thanh phan trang

    const phanTrang = document.createElement('div');

    phanTrang.className = 'button-group';
    phanTrang.style.justifyContent = 'center';
    phanTrang.style.marginTop = '20px';

    const nutTruoc = document.createElement('button');
    nutTruoc.type = 'button';
    nutTruoc.className = 'button button-secondary';
    nutTruoc.textContent = 'Trang trước';

    const nutSau = document.createElement('button');
    nutSau.type = 'button';
    nutSau.className = 'button button-secondary';
    nutSau.textContent = 'Trang sau';

    const thongTinTrang = document.createElement('span');

    phanTrang.append(
        nutTruoc,
        thongTinTrang,
        nutSau
    );

    document.querySelector('#category-list')
        .appendChild(phanTrang);

    document.querySelector('#category-list caption')
        .textContent = 'Danh sách danh mục từ cơ sở dữ liệu';

    // ==========================================
    // 2. HIEN THI THONG BAO
    // ==========================================

    function hienThongBao(noiDung, thanhCong = true) {

        thongBao.hidden = false;
        thongBao.textContent = noiDung;

        thongBao.style.backgroundColor = thanhCong
            ? '#E8F2E9'
            : '#FDE8E8';

        thongBao.style.color = thanhCong
            ? '#245C43'
            : '#B91C1C';
    }

    function xuLyLoi(k) {

        hienThongBao(loiC5(k), false);

        if (k.status === 401 || k.status === 403) {
            nutLuu.disabled = true;
        }
    }

    function taoDongThongBao(noiDung) {

        tbody.replaceChildren();

        const tr = document.createElement('tr');
        const td = document.createElement('td');

        td.colSpan = 6;
        td.textContent = noiDung;
        td.style.textAlign = 'center';

        tr.appendChild(td);
        tbody.appendChild(tr);
    }

    // ==========================================
    // 3. HIEN THI BANG DANH MUC
    // ==========================================

    function taoO(noiDung) {

        const td = document.createElement('td');

        td.textContent = noiDung ?? '';

        return td;
    }

    function taoNut(noiDung, lopCss, xuLy) {

        const nut = document.createElement('button');

        nut.type = 'button';
        nut.className = lopCss;
        nut.textContent = noiDung;

        nut.addEventListener('click', xuLy);

        return nut;
    }

    function hienDanhSach(items) {

        tbody.replaceChildren();
        danhSach.clear();

        if (!items.length) {

            taoDongThongBao(
                'Không tìm thấy danh mục phù hợp.'
            );

            return;
        }

        items.forEach(function (dm) {

            danhSach.set(dm.id, dm);

            const tr = document.createElement('tr');

            tr.appendChild(
                taoO('DM' + String(dm.id).padStart(2, '0'))
            );

            tr.appendChild(taoO(dm.ten));

            tr.appendChild(
                taoO(dm.mo_ta || 'Chưa có mô tả')
            );

            tr.appendChild(taoO(dm.mon_count));

            const tdTrangThai = document.createElement('td');

            const nhan = document.createElement('span');

            nhan.className = dm.hoat_dong
                ? 'status status-ready'
                : 'status status-cancelled';

            nhan.textContent = dm.hoat_dong
                ? 'Đang hoạt động'
                : 'Ngừng hoạt động';

            tdTrangThai.appendChild(nhan);
            tr.appendChild(tdTrangThai);

            const tdThaoTac = document.createElement('td');

            const thaoTac = document.createElement('div');

            thaoTac.className = 'admin-actions';

            const nutXem = taoNut(
                'Xem',
                'button button-secondary admin-small-button',
                () => xemDanhMuc(dm.id)
            );

            const nutSua = taoNut(
                'Chỉnh sửa',
                'button button-primary admin-small-button',
                () => suaDanhMuc(dm.id)
            );

            const nutXoa = taoNut(
                'Xóa',
                'button admin-small-button',
                () => xoaDanhMuc(dm.id)
            );

            nutXoa.style.backgroundColor = '#B91C1C';

            thaoTac.append(nutXem, nutSua, nutXoa);

            tdThaoTac.appendChild(thaoTac);

            tr.appendChild(tdThaoTac);

            tbody.appendChild(tr);
        });
    }

    // ==========================================
    // 4. TAI DANH SACH TU API
    // ==========================================

    async function taiDanhSach() {

        const maLanTai = ++lanTai;

        taoDongThongBao('Đang tải dữ liệu...');

        nutTruoc.disabled = true;
        nutSau.disabled = true;

        const [cot, huong] = sapXep.value.split(':');

        const params = new URLSearchParams({
            page: String(trangHienTai),
            moi_trang: moiTrang.value,
            sap_xep: cot,
            huong: huong
        });

        if (timKiem.value.trim()) {
            params.set('tu_khoa', timKiem.value.trim());
        }

        if (boLoc.value !== '') {
            params.set('hoat_dong', boLoc.value);
        }

        const k = await goiApi(
            'GET',
            API + '?' + params.toString()
        );

        if (maLanTai !== lanTai) {
            return;
        }

        if (!k.success) {

            taoDongThongBao(k.message);
            xuLyLoi(k);

            return;
        }

        tongSoTrang = k.data.last_page;

        if (trangHienTai > tongSoTrang) {
            trangHienTai = tongSoTrang;
            return taiDanhSach();
        }

        hienDanhSach(k.data.data);

        thongTinTrang.textContent =
            'Trang ' + k.data.current_page
            + '/' + k.data.last_page
            + ' — Tổng: ' + k.data.total
            + ' danh mục';

        nutTruoc.disabled = trangHienTai <= 1;

        nutSau.disabled = trangHienTai >= tongSoTrang;
    }

    // ==========================================
    // 5. THEM VA CAP NHAT DANH MUC
    // ==========================================

    form.addEventListener('submit', async function (e) {

        e.preventDefault();

        if (dangLuu) {
            return;
        }

        if (!ten.value.trim()) {

            hienThongBao(
                'Vui lòng nhập tên danh mục.',
                false
            );

            ten.focus();
            return;
        }

        const duLieu = {
            ten: ten.value.trim(),
            mo_ta: moTa.value.trim() || null,
            thu_tu: Number(thuTu.value),
            hoat_dong: trangThai.value === 'active'
        };

        const phuongThuc = idDangSua === null
            ? 'POST'
            : 'PUT';

        const duongDan = idDangSua === null
            ? API
            : API + '/' + idDangSua;

        dangLuu = true;
        nutLuu.disabled = true;
        nutHuy.disabled = true;

        const k = await goiApi(
            phuongThuc,
            duongDan,
            duLieu
        );

        dangLuu = false;
        nutLuu.disabled = false;
        nutHuy.disabled = false;

        if (!k.success) {

            xuLyLoi(k);
            return;
        }

        hienThongBao(k.message);

        datLaiForm();

        trangHienTai = 1;

        await taiDanhSach();
    });

    // ==========================================
    // 6. XEM CHI TIET DANH MUC
    // ==========================================

    async function xemDanhMuc(id) {

        const k = await goiApi(
            'GET',
            API + '/' + id
        );

        if (!k.success) {

            xuLyLoi(k);
            return;
        }

        const dm = k.data;

        alert(
            'CHI TIẾT DANH MỤC\n\n'
            + 'Mã: DM' + String(dm.id).padStart(2, '0')
            + '\nTên: ' + dm.ten
            + '\nMô tả: ' + (dm.mo_ta || 'Chưa có')
            + '\nSố món: ' + dm.mon_count
            + '\nThứ tự: ' + dm.thu_tu
            + '\nTrạng thái: '
            + (dm.hoat_dong
                ? 'Đang hoạt động'
                : 'Ngừng hoạt động')
        );
    }

    // ==========================================
    // 7. CHINH SUA DANH MUC
    // ==========================================

    async function suaDanhMuc(id) {

        if (dangLuu) {
            return;
        }

        const k = await goiApi(
            'GET',
            API + '/' + id
        );

        if (!k.success) {

            xuLyLoi(k);
            return;
        }

        const dm = k.data;

        idDangSua = dm.id;

        ten.value = dm.ten;
        moTa.value = dm.mo_ta || '';
        thuTu.value = dm.thu_tu;

        trangThai.value = dm.hoat_dong
            ? 'active'
            : 'inactive';

        tieuDe.textContent = 'Chỉnh sửa danh mục';

        nutLuu.textContent = 'Lưu thay đổi';

        nutHuy.hidden = false;

        document.getElementById('category-form')
            .scrollIntoView({ behavior: 'smooth' });

        ten.focus();
    }

    function datLaiForm() {

        idDangSua = null;

        form.reset();

        thuTu.value = 0;

        tieuDe.textContent = 'Thêm danh mục mới';

        nutLuu.textContent = 'Thêm danh mục';

        nutHuy.hidden = true;
    }

    nutHuy.addEventListener('click', datLaiForm);

    // ==========================================
    // 8. XOA DANH MUC
    // ==========================================

    async function xoaDanhMuc(id) {

        if (dangLuu) {
            return;
        }

        const dm = danhSach.get(id);

        if (!dm) {
            return;
        }

        if (Number(dm.mon_count) > 0) {

            hienThongBao(
                'Không thể xóa danh mục đang chứa món ăn.',
                false
            );

            thongBao.scrollIntoView({
                behavior: 'smooth'
            });

            return;
        }

        const dongY = confirm(
            'Bạn có chắc chắn muốn xóa danh mục "'
            + dm.ten + '" không?'
        );

        if (!dongY) {
            return;
        }

        dangLuu = true;
        nutLuu.disabled = true;
        nutHuy.disabled = true;

        const k = await goiApi(
            'DELETE',
            API + '/' + id
        );

        dangLuu = false;
        nutLuu.disabled = false;
        nutHuy.disabled = false;

        if (!k.success) {

            xuLyLoi(k);
            return;
        }

        if (idDangSua === id) {
            datLaiForm();
        }

        hienThongBao(k.message);

        await taiDanhSach();
    }

    // ==========================================
    // 9. TIM KIEM, LOC, SAP XEP VA PHAN TRANG
    // ==========================================

    formTimKiem.addEventListener(
        'submit',
        function (e) {

            e.preventDefault();

            trangHienTai = 1;

            taiDanhSach();
        }
    );

    [boLoc, sapXep, moiTrang].forEach(function (o) {

        o.addEventListener('change', function () {

            trangHienTai = 1;

            taiDanhSach();
        });
    });

    nutTruoc.addEventListener('click', function () {

        if (trangHienTai > 1) {

            trangHienTai--;

            taiDanhSach();
        }
    });

    nutSau.addEventListener('click', function () {

        if (trangHienTai < tongSoTrang) {

            trangHienTai++;

            taiDanhSach();
        }
    });

    // ==========================================
    // 10. KHOI TAO TRANG QUAN TRI
    // ==========================================

    async function khoiTao() {

        nutLuu.disabled = true;

        taoDongThongBao('Đang kiểm tra quyền truy cập...');

        const k = await goiApi('GET', API);

        if (!k.success) {

            taoDongThongBao(k.message);

            xuLyLoi(k);

            return;
        }

        nutLuu.disabled = false;

        await taiDanhSach();
    }

    khoiTao();
});
