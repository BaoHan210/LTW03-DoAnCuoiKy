document.addEventListener('DOMContentLoaded', async () => {

    const form = document.getElementById(
        'c6-form-tim-kiem'
    );

    const tbody = document.getElementById(
        'c6-bang-mon-an'
    );

    const danhMuc = document.getElementById(
        'c6-danh-muc'
    );

    const danhMucNhanh = document.getElementById(
        'c6-danh-muc-nhanh'
    );

    const tuKhoa = document.getElementById(
        'c6-tu-khoa'
    );

    const thongKe = document.getElementById(
        'c6-thong-ke'
    );

    const phanTrang = document.getElementById(
        'c6-phan-trang'
    );

    const loi = document.getElementById(
        'c6-loi-tim-kiem'
    );

    if (!form || !tbody) {
        return;
    }

    let boDem = null;
    let maYeuCau = 0;

    // =========================================
    // 1. HIEN THI THONG BAO
    // =========================================

    function hienThiLoi(thongBao) {
        loi.textContent = thongBao;
        loi.hidden = false;
    }

    function anLoi() {
        loi.textContent = '';
        loi.hidden = true;
    }

    function hienThiDongThongBao(thongBao) {
        tbody.replaceChildren();

        const tr = tbody.insertRow();
        const td = tr.insertCell();

        td.colSpan = 6;
        td.textContent = thongBao;
        td.className = 'c6-empty-message';
    }

    // =========================================
    // 2. TAI DANH MUC TU CSDL
    // =========================================

    async function taiDanhMuc() {

        const ketQua = await goiApi(
            'GET',
            '/api/danh-muc'
        );

        if (!ketQua.success) {
            throw new Error(
                'Không tải được danh mục món ăn.'
            );
        }

        danhMucNhanh.replaceChildren();

        for (const dm of ketQua.data) {

            const option = document.createElement(
                'option'
            );

            option.value = String(dm.id);
            option.textContent = dm.ten;

            danhMuc.appendChild(option);

            const li = document.createElement('li');

            const button = document.createElement(
                'button'
            );

            button.type = 'button';
            button.textContent = dm.ten;

            button.className =
                'c6-category-button';

            button.addEventListener('click', () => {

                danhMuc.value = String(dm.id);

                taiThucDon(1);

                form.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            });

            li.appendChild(button);

            danhMucNhanh.appendChild(li);
        }
    }

    // =========================================
    // 3. KHOI PHUC BO LOC TU URL
    // =========================================

    function khoiPhucBoLoc() {

        form.reset();

        const params = new URLSearchParams(
            window.location.search
        );

        const danhSachTruong = [
            'tu_khoa',
            'danh_muc_id',
            'gia_min',
            'gia_max',
            'sap_xep',
            'so_dong'
        ];

        for (const ten of danhSachTruong) {

            const truong = form.elements.namedItem(
                ten
            );

            const giaTri = params.get(ten);

            if (truong && giaTri !== null) {

                if (truong.tagName === 'SELECT') {

                    const hopLe = Array.from(
                        truong.options
                    ).some(
                        o => o.value === giaTri
                    );

                    if (hopLe) {
                        truong.value = giaTri;
                    }

                } else {
                    truong.value = giaTri;
                }
            }
        }

        const trang = Number(
            params.get('trang')
        );

        return Number.isSafeInteger(trang)
            && trang > 0
            ? trang
            : 1;
    }

    // =========================================
    // 4. TAO THAM SO TRUY VAN
    // =========================================

    function layThamSo(trang) {

        const params = new URLSearchParams();

        const duLieu = new FormData(form);

        for (const [ten, giaTri] of duLieu) {

            const giaTriSach = String(
                giaTri
            ).trim();

            if (giaTriSach !== '') {
                params.set(ten, giaTriSach);
            }
        }

        params.set('trang', String(trang));

        return params;
    }

    // =========================================
    // 5. KIEM TRA KHOANG GIA
    // =========================================

    function kiemTraBoLoc() {

        if (!form.checkValidity()) {

            form.reportValidity();

            return false;
        }

        const min = document.getElementById(
            'c6-gia-min'
        ).value;

        const max = document.getElementById(
            'c6-gia-max'
        ).value;

        if (
            min !== '' &&
            max !== '' &&
            Number(min) > Number(max)
        ) {
            hienThiLoi(
                'Giá tối đa phải lớn hơn hoặc bằng giá tối thiểu.'
            );

            return false;
        }

        return true;
    }

    // =========================================
    // 6. HIEN THI DANH SACH MON
    // =========================================

    function veDanhSach(danhSach) {

        tbody.replaceChildren();

        if (danhSach.length === 0) {

            hienThiDongThongBao(
                'Không tìm thấy món ăn phù hợp.'
            );

            return;
        }

        for (const mon of danhSach) {

            const tr = tbody.insertRow();

            const duLieu = [
                mon.ma_mon,
                mon.ten,
                mon.danh_muc,
                dinhDangGia(mon.gia)
            ];

            for (const giaTri of duLieu) {

                const td = tr.insertCell();

                td.textContent = giaTri ?? '';
            }

            const tdTrangThai = tr.insertCell();

            const trangThai = document.createElement(
                'span'
            );

            trangThai.className =
                'status status-ready';

            trangThai.textContent =
                'Đang kinh doanh';

            tdTrangThai.appendChild(trangThai);

            const tdChiTiet = tr.insertCell();

            const link = document.createElement('a');

            link.href = 'chi-tiet.html?id='
                + encodeURIComponent(mon.id);

            link.textContent = 'Xem món';

            link.setAttribute(
                'aria-label',
                'Xem chi tiết ' + mon.ten
            );

            tdChiTiet.appendChild(link);
        }
    }

    // =========================================
    // 7. HIEN THI PHAN TRANG
    // =========================================

    function taoNutTrang(
        nhan,
        trang,
        voHieuHoa = false,
        dangChon = false
    ) {

        const button = document.createElement(
            'button'
        );

        button.type = 'button';

        button.textContent = nhan;

        button.disabled = voHieuHoa;

        button.className = 'c6-page-button';

        if (dangChon) {

            button.classList.add('is-active');

            button.setAttribute(
                'aria-current',
                'page'
            );
        }

        button.addEventListener('click', () => {

            taiThucDon(trang);
        });

        phanTrang.appendChild(button);
    }

    function vePhanTrang(hienTai, tongTrang) {

        phanTrang.replaceChildren();

        if (tongTrang <= 1) {
            return;
        }

        taoNutTrang(
            'Trước',
            hienTai - 1,
            hienTai === 1
        );

        const batDau = Math.max(
            1,
            hienTai - 2
        );

        const ketThuc = Math.min(
            tongTrang,
            hienTai + 2
        );

        for (
            let trang = batDau;
            trang <= ketThuc;
            trang++
        ) {

            taoNutTrang(
                String(trang),
                trang,
                trang === hienTai,
                trang === hienTai
            );
        }

        taoNutTrang(
            'Sau',
            hienTai + 1,
            hienTai === tongTrang
        );
    }

    // =========================================
    // 8. GOI API TIM KIEM C6
    // =========================================

    async function taiThucDon(
        trang = 1,
        capNhatURL = true
    ) {

        clearTimeout(boDem);

        const yeuCauHienTai = ++maYeuCau;

        anLoi();

        if (!kiemTraBoLoc()) {

            thongKe.textContent =
                'Vui lòng kiểm tra lại bộ lọc.';

            hienThiDongThongBao(
                'Bộ lọc chưa hợp lệ.'
            );

            phanTrang.replaceChildren();

            return;
        }

        const params = layThamSo(trang);

        thongKe.textContent =
            'Đang tải dữ liệu...';

        hienThiDongThongBao(
            'Đang tải thực đơn...'
        );

        phanTrang.replaceChildren();

        try {

            const ketQua = await goiApi(
                'GET',
                '/api/mon-an/tim-kiem?'
                    + params.toString()
            );

            // Bo qua phan hoi cu khi nguoi dung
            // da thay doi tu khoa hoac bo loc.

            if (yeuCauHienTai !== maYeuCau) {
                return;
            }

            if (!ketQua.success) {

                throw new Error(
                    ketQua.message
                    || 'Không tải được thực đơn.'
                );
            }

            const data = ketQua.data;

            veDanhSach(data.danh_sach);

            thongKe.textContent =
                'Tìm thấy ' + data.tong_so
                + ' món ăn. Trang '
                + data.trang_hien_tai
                + '/' + data.tong_trang + '.';

            vePhanTrang(
                data.trang_hien_tai,
                data.tong_trang
            );

            if (capNhatURL) {

                params.set(
                    'trang',
                    String(data.trang_hien_tai)
                );

                const url = new URL(
                    window.location.href
                );

                url.search = params.toString();

                window.history.replaceState(
                    null,
                    '',
                    url.toString()
                );
            }

        } catch (error) {

            if (yeuCauHienTai !== maYeuCau) {
                return;
            }

            hienThiLoi(
                error.message
                || 'Đã xảy ra lỗi khi tải thực đơn.'
            );

            thongKe.textContent =
                'Không tải được kết quả.';

            hienThiDongThongBao('Không tải được thực đơn.');
            const nut = document.createElement('button');
            nut.type = 'button';
            nut.textContent = 'Thử lại';
            nut.addEventListener('click', () => taiThucDon(trang));
            tbody.querySelector('td').append(' ', nut);
        }
    }

    // =========================================
    // 9. XU LY SU KIEN
    // =========================================

    form.addEventListener('submit', event => {

        event.preventDefault();

        taiThucDon(1);
    });

    form.addEventListener('reset', () => {

        clearTimeout(boDem);

        setTimeout(() => {
            taiThucDon(1);
        }, 0);
    });

    // Tim kiem tuc thoi voi debounce 400ms
    tuKhoa.addEventListener('input', () => {

        clearTimeout(boDem);

        maYeuCau++;

        boDem = setTimeout(() => {

            taiThucDon(1);

        }, 400);
    });

    // Tu dong tim lai khi thay doi bo loc
    const danhSachBoLoc = [
        'c6-danh-muc',
        'c6-sap-xep',
        'c6-gia-min',
        'c6-gia-max',
        'c6-so-dong'
    ];

    for (const id of danhSachBoLoc) {

        document.getElementById(id)
            .addEventListener('change', () => {

                taiThucDon(1);
            });
    }

    window.addEventListener('popstate', () => {

        const trang = khoiPhucBoLoc();

        taiThucDon(trang, false);
    });

    // =========================================
    // 10. KHOI TAO TRANG
    // =========================================

    try {

        await taiDanhMuc();

        const trang = khoiPhucBoLoc();

        await taiThucDon(trang);

    } catch (error) {

        hienThiLoi(
            'Không thể khởi tạo thực đơn.'
        );

        thongKe.textContent =
            'Không tải được dữ liệu.';

        hienThiDongThongBao('Không tải được danh mục.');
        const nut = document.createElement('button');
        nut.type = 'button';
        nut.textContent = 'Thử lại';
        nut.addEventListener('click', () => location.reload());
        tbody.querySelector('td').append(' ', nut);
    }
});
