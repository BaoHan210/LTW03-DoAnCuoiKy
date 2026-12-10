document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const API = '/api/admin/tai-khoan';

    const el = id => document.getElementById(id);

    const form = el('account-create-form');
    const tbody = el('account-table-body');
    const formLoc = document.querySelector('.admin-filter-form');

    if (!form || !tbody || !formLoc) return;

    let idDangSua = null;
    let trangHienTai = 1;
    let adminId = null;
    let dangLuu = false;

    // Chuyen doi trang thai
    const trangThaiDB = value =>
        value === 'locked' ? 'bi_khoa' : 'hoat_dong';

    const trangThaiUI = value =>
        value === 'bi_khoa' ? 'locked' : 'active';

    // Hien thi thong bao
    function thongBao(message, thanhCong = true) {
        const box = el('account-message');

        box.textContent = message;
        box.style.color = thanhCong ? '#15803d' : '#b91c1c';
    }

    // Lay noi dung loi API
    function layLoi(k) {
        const errors = k?.errors || {};

        const messages = Object.values(errors)
            .flat()
            .filter(x => typeof x === 'string');

        return messages.length
            ? messages.join(' ')
            : k?.message || 'Đã xảy ra lỗi.';
    }

    // Lay thong tin admin hien tai
    async function taiAdmin() {
        const k = await goiApi('GET', '/api/nguoi-dung');

        if (k.success && k.data) {
            adminId = Number(k.data.id);
        }
    }

    // 1. Thong ke tai khoan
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

            el('stat-total').textContent = d.tong_tai_khoan;
            el('stat-customer').textContent = d.customer;
            el('stat-kitchen').textContent = d.kitchen;
            el('stat-admin').textContent = d.admin;

        } catch (err) {
            thongBao(
                'Không tải được thống kê: ' + err.message,
                false
            );
        }
    }

    // Tao o du lieu an toan
    function taoO(row, value, className = '') {
        const td = document.createElement('td');

        td.textContent = value ?? '';

        if (className) {
            td.className = className;
        }

        row.appendChild(td);

        return td;
    }

    // Hien thi bang tai khoan
    function hienThiDanhSach(danhSach) {
        tbody.replaceChildren();

        if (!danhSach.length) {
            const tr = document.createElement('tr');
            const td = taoO(
                tr,
                'Không tìm thấy tài khoản phù hợp.'
            );

            td.colSpan = 7;
            tbody.appendChild(tr);
            return;
        }

        danhSach.forEach(tk => {
            const tr = document.createElement('tr');

            taoO(tr, 'TK' + String(tk.id).padStart(3, '0'));

            taoO(tr, tk.ho_ten, 'account-name');
            taoO(tr, tk.email, 'account-email');
            taoO(tr, tk.so_dien_thoai);

            // Vai tro
            const tdVaiTro = taoO(tr, '');

            const vaiTro = document.createElement('span');

            const role = ['customer', 'kitchen', 'admin']
                .includes(tk.vai_tro)
                ? tk.vai_tro
                : 'customer';

            vaiTro.className = 'role-label role-' + role;
            vaiTro.textContent = tk.ten_vai_tro || role;

            tdVaiTro.appendChild(vaiTro);

            // Trang thai
            const tdTrangThai = taoO(tr, '');

            const status = document.createElement('span');

            const hoatDong = tk.trang_thai === 'hoat_dong';

            status.className = hoatDong
                ? 'status status-ready'
                : 'status status-cancelled';

            status.textContent = hoatDong
                ? 'Đang hoạt động'
                : 'Bị khóa';

            tdTrangThai.appendChild(status);

            // Nut thao tac
            const tdThaoTac = taoO(tr, '');

            const nutSua = document.createElement('button');

            nutSua.type = 'button';

            nutSua.className =
                'button button-primary admin-small-button';

            nutSua.textContent = 'Chỉnh sửa';

            nutSua.addEventListener('click', () => {
                suaTaiKhoan(tk.id);
            });

            tdThaoTac.appendChild(nutSua);

            const nutKhoa = document.createElement('button');

            nutKhoa.type = 'button';

            nutKhoa.className =
                'button button-secondary admin-small-button';

            nutKhoa.textContent = hoatDong
                ? 'Khóa'
                : 'Mở khóa';

            nutKhoa.disabled =
                Number(tk.id) === adminId;

            nutKhoa.addEventListener('click', () => {
                doiTrangThai(tk);
            });

            tdThaoTac.appendChild(nutKhoa);

            tbody.appendChild(tr);
        });
    }

    // 2. Phan trang
    function hienThiPhanTrang(data) {
        const box = el('account-pagination');

        box.replaceChildren();

        const truoc = document.createElement('button');
        truoc.type = 'button';
        truoc.className = 'button button-secondary';
        truoc.textContent = 'Trang trước';
        truoc.disabled = data.current_page <= 1;

        truoc.onclick = () => {
            taiDanhSach(data.current_page - 1);
        };

        const info = document.createElement('span');

        info.textContent =
            `Trang ${data.current_page}/${data.last_page}` +
            ` — ${data.total} tài khoản`;

        const sau = document.createElement('button');

        sau.type = 'button';
        sau.className = 'button button-secondary';
        sau.textContent = 'Trang sau';

        sau.disabled =
            data.current_page >= data.last_page;

        sau.onclick = () => {
            taiDanhSach(data.current_page + 1);
        };

        box.append(truoc, info, sau);
    }

    // 3. Tai danh sach va bo loc
    async function taiDanhSach(page = 1) {
        const params = new URLSearchParams();

        const keyword = el('account-search').value.trim();
        const role = el('role-filter').value;
        const status = el('status-filter').value;

        params.set('page', page);
        params.set('moi_trang', 10);

        if (keyword) params.set('tu_khoa', keyword);
        if (role) params.set('vai_tro', role);

        if (status) {
            params.set('trang_thai', trangThaiDB(status));
        }

        try {
            const k = await goiApi(
                'GET',
                API + '?' + params.toString()
            );

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            const data = k.data;

            trangHienTai = data.current_page;

            hienThiDanhSach(data.data || []);
            hienThiPhanTrang(data);

        } catch (err) {
            tbody.replaceChildren();

            const tr = document.createElement('tr');

            const td = taoO(
                tr,
                'Không tải được danh sách: ' + err.message
            );

            td.colSpan = 7;

            tbody.appendChild(tr);
            el('account-pagination').replaceChildren();
        }
    }

    // 4. Dat lai bieu mau
    function resetForm() {
        idDangSua = null;

        form.reset();

        el('account-form-title').textContent =
            'Tạo tài khoản mới';

        el('account-submit').textContent =
            'Tạo tài khoản';

        el('account-password').required = true;

        el('account-password').placeholder =
            'Tối thiểu 8 ký tự';

        el('account-role').disabled = false;
        el('account-status').disabled = false;

        el('account-cancel').hidden = true;
    }

    // 5. Lay thong tin de chinh sua
    async function suaTaiKhoan(id) {
        try {
            const k = await goiApi(
                'GET',
                API + '/' + id
            );

            if (!k.success) {
                throw new Error(layLoi(k));
            }

            const tk = k.data;

            idDangSua = Number(tk.id);

            el('account-name').value = tk.ho_ten;
            el('account-email').value = tk.email;
            el('account-phone').value = tk.so_dien_thoai;
            el('account-role').value = tk.vai_tro;

            el('account-status').value =
                trangThaiUI(tk.trang_thai);

            el('account-password').value = '';
            el('account-password').required = false;

            el('account-password').placeholder =
                'Để trống nếu giữ nguyên mật khẩu';

            const laTaiKhoanCuaMinh =
                idDangSua === adminId;

            el('account-role').disabled =
                laTaiKhoanCuaMinh;

            el('account-status').disabled =
                laTaiKhoanCuaMinh;

            el('account-form-title').textContent =
                'Chỉnh sửa tài khoản TK' +
                String(tk.id).padStart(3, '0');

            el('account-submit').textContent =
                'Lưu thay đổi';

            el('account-cancel').hidden = false;

            thongBao('');

            el('account-form').scrollIntoView({
                behavior: 'smooth'
            });

        } catch (err) {
            thongBao(err.message, false);
        }
    }

    // 6. Them hoac cap nhat tai khoan
    form.addEventListener('submit', async e => {
        e.preventDefault();

        if (dangLuu) return;

        const payload = {
            ho_ten: el('account-name').value.trim(),

            email: el('account-email').value
                .trim().toLowerCase(),

            so_dien_thoai: el('account-phone')
                .value.trim(),

            vai_tro: el('account-role').value,

            trang_thai: trangThaiDB(
                el('account-status').value
            )
        };

        const password = el('account-password').value;

        if (password || idDangSua === null) {
            payload.mat_khau = password;
        }

        const dangSua = idDangSua !== null;

        const method = dangSua ? 'PUT' : 'POST';

        const url = dangSua
            ? API + '/' + idDangSua
            : API;

        dangLuu = true;
        el('account-submit').disabled = true;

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

            thongBao(
                k.message || 'Lưu tài khoản thành công.'
            );

            await Promise.all([
                taiThongKe(),
                taiDanhSach(dangSua ? trangHienTai : 1)
            ]);

        } catch (err) {
            thongBao(err.message, false);

        } finally {
            dangLuu = false;
            el('account-submit').disabled = false;
        }
    });

    // 7. Khoa va mo khoa tai khoan
    async function doiTrangThai(tk) {
        if (Number(tk.id) === adminId) {
            alert('Không được tự khóa tài khoản.');
            return;
        }

        const trangThaiMoi =
            tk.trang_thai === 'hoat_dong'
                ? 'bi_khoa'
                : 'hoat_dong';

        const hanhDong = trangThaiMoi === 'bi_khoa'
            ? 'khóa'
            : 'mở khóa';

        if (!confirm(
            `Bạn có muốn ${hanhDong} tài khoản này không?`
        )) {
            return;
        }

        try {
            const k = await goiApi(
                'PATCH',
                API + '/' + tk.id + '/trang-thai',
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
            alert(err.message);
        }
    }

    // 8. Xu ly tim kiem
    formLoc.addEventListener('submit', e => {
        e.preventDefault();
        taiDanhSach(1);
    });

    el('role-filter').addEventListener('change', () => {
        taiDanhSach(1);
    });

    el('status-filter').addEventListener('change', () => {
        taiDanhSach(1);
    });

    el('account-cancel').addEventListener('click', () => {
        resetForm();
        thongBao('');
    });

    // 9. Khoi tao trang
    async function khoiTao() {
        try {
            await taiAdmin();

            await Promise.all([
                taiThongKe(),
                taiDanhSach(1)
            ]);

        } catch (err) {
            thongBao(
                'Không thể khởi tạo trang: ' + err.message,
                false
            );
        }
    }

    khoiTao();
});
