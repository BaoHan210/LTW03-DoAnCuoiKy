
document.addEventListener('DOMContentLoaded', function () {
    const $ = id => document.getElementById(id);

    if (!$('khu-vuc-qr-nhan-mon')) return;

    const btnMo = $('btn-mo-camera');
    const btnTat = $('btn-tat-camera');
    const btnThuTien = $('btn-qr-thu-tien');
    const btnGiaoMon = $('btn-qr-giao-mon');
    const inputAnh = $('anh-qr-nhan-mon');
    const thongBao = $('thong-bao-qr');
    const ketQua = $('ket-qua-qr');

    if (typeof Html5Qrcode === 'undefined') {
        thongBao.textContent = 'Không tải được thư viện QR.';
        return;
    }

    if (!btnThuTien || !btnGiaoMon) {
        thongBao.textContent = 'Thiếu nút xử lý QR.';
        return;
    }

    const mayQuet = new Html5Qrcode('qr-reader', {
        formatsToSupport: [
            Html5QrcodeSupportedFormats.QR_CODE
        ]
    });

    let dangQuet = false;
    let dangXuLy = false;
    let maHienTai = null;
    let donHienTai = null;

    function capNhatNut() {
        btnMo.disabled = dangXuLy || dangQuet;
        btnTat.disabled = dangXuLy || !dangQuet;
        inputAnh.disabled = dangXuLy || dangQuet;

        const hopLe = !dangXuLy && !dangQuet
            && donHienTai
            && donHienTai.trang_thai === 'san_sang';

        btnThuTien.disabled = !hopLe ||
            donHienTai.trang_thai_thanh_toan
                !== 'chua_thanh_toan';

        btnGiaoMon.disabled = !hopLe ||
            donHienTai.trang_thai_thanh_toan
                !== 'da_thanh_toan';
    }

    function xoaKetQua() {
        maHienTai = null;
        donHienTai = null;
        ketQua.hidden = true;
        capNhatNut();
    }

    function baoLoi(noiDung) {
        thongBao.textContent = noiDung;
    }

    async function goiApi(url, data = {}) {
        const csrf = document.querySelector(
            'meta[name="csrf-token"]'
        );

        if (!csrf) {
            throw new Error('Không tìm thấy CSRF token.');
        }

        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf.content
            },
            body: JSON.stringify(data)
        });

        if (response.status === 401 ||
            response.status === 419) {
            throw new Error(
                'Phiên đăng nhập hết hạn. Hãy tải lại trang.'
            );
        }

        if (response.status === 403) {
            throw new Error('Bạn không có quyền thực hiện.');
        }

        if (response.status === 429) {
            throw new Error('Quá nhiều yêu cầu. Vui lòng thử lại sau.');
        }

        const result = await response.json();

        if (!response.ok || !result.success) {
            throw new Error(
                result.message || 'Thao tác thất bại.'
            );
        }

        return result;
    }

    function hienThiDon() {
        $('qr-ma-don').textContent = donHienTai.ma_don;

        $('qr-tong-tien').textContent =
            Number(donHienTai.tong_tien)
                .toLocaleString('vi-VN') + ' đ';

        $('qr-thanh-toan').textContent =
            donHienTai.trang_thai_thanh_toan
                === 'da_thanh_toan'
                ? 'Đã thanh toán'
                : 'Chưa thanh toán';

        $('qr-chi-tiet-don').href =
            '/chi-tiet-don-bep.html?id='
            + encodeURIComponent(donHienTai.id);

        ketQua.hidden = false;
        capNhatNut();
    }

    async function traCuu(ma) {
        xoaKetQua();

        thongBao.textContent = 'Đang kiểm tra mã QR...';

        const result = await goiApi(
            '/api/bep/qr-nhan-mon/tra-cuu',
            { ma_qr: ma }
        );

        maHienTai = ma;
        donHienTai = result.data;

        hienThiDon();

        thongBao.textContent =
            'Mã QR hợp lệ. Đã tìm thấy đơn hàng.';
    }

    async function tatCamera() {
        if (dangQuet) {
            await mayQuet.stop();
            dangQuet = false;
        }

        mayQuet.clear();
    }

    btnMo.addEventListener('click', async function () {
        if (dangXuLy || dangQuet) return;

        dangXuLy = true;
        xoaKetQua();
        capNhatNut();

        try {
            await mayQuet.start(
                { facingMode: 'environment' },
                { fps: 10 },

                async function (ma) {
                    if (dangXuLy || !dangQuet) return;

                    dangXuLy = true;
                    capNhatNut();

                    try {
                        await tatCamera();
                        await traCuu(ma);
                    } catch (loi) {
                        baoLoi(loi.message);
                    } finally {
                        dangXuLy = false;
                        capNhatNut();
                    }
                },

                function () {}
            );

            dangQuet = true;

            thongBao.textContent =
                'Đưa mã QR vào trước camera.';

        } catch (loi) {
            baoLoi(
                'Không mở được camera. Hãy kiểm tra quyền truy cập.'
            );
        } finally {
            dangXuLy = false;
            capNhatNut();
        }
    });

    btnTat.addEventListener('click', async function () {
        if (dangXuLy) return;

        dangXuLy = true;
        capNhatNut();

        try {
            await tatCamera();
            thongBao.textContent = 'Đã tắt camera.';
        } catch (loi) {
            baoLoi('Không thể tắt camera.');
        } finally {
            dangXuLy = false;
            capNhatNut();
        }
    });

    inputAnh.addEventListener('change', async function () {
        const tep = inputAnh.files[0];

        if (!tep || dangXuLy || dangQuet) return;

        xoaKetQua();

        if (tep.size > 5 * 1024 * 1024) {
            baoLoi('Ảnh không được vượt quá 5 MB.');
            inputAnh.value = '';
            return;
        }

        dangXuLy = true;
        capNhatNut();

        try {
            thongBao.textContent = 'Đang đọc ảnh QR...';

            let ma;

            try {
                ma = await mayQuet.scanFile(tep, false);
            } catch (loi) {
                throw new Error(
                    'Không tìm thấy mã QR hợp lệ trong ảnh.'
                );
            }

            await traCuu(ma);

        } catch (loi) {
            baoLoi(loi.message);
        } finally {
            inputAnh.value = '';
            dangXuLy = false;
            capNhatNut();
        }
    });

    btnThuTien.addEventListener('click', async function () {
        if (dangXuLy || !donHienTai || !maHienTai) return;

        if (donHienTai.trang_thai !== 'san_sang' ||
            donHienTai.trang_thai_thanh_toan
                !== 'chua_thanh_toan') return;

        const soTien = Number(donHienTai.tong_tien)
            .toLocaleString('vi-VN');

        if (!confirm(
            'Xác nhận đã thu đủ ' + soTien + ' đ tiền mặt?'
        )) return;

        dangXuLy = true;
        capNhatNut();

        try {
            const ma = maHienTai;

            await goiApi(
                '/api/bep/don-hang/'
                + encodeURIComponent(donHienTai.id)
                + '/xac-nhan-thanh-toan'
            );

            await traCuu(ma);

            thongBao.textContent =
                'Xác nhận thu tiền mặt thành công.';

        } catch (loi) {
            xoaKetQua();
            baoLoi(loi.message + ' Vui lòng quét lại QR.');
        } finally {
            dangXuLy = false;
            capNhatNut();
        }
    });

    btnGiaoMon.addEventListener('click', async function () {
        if (dangXuLy || !maHienTai || !donHienTai) return;

        if (donHienTai.trang_thai !== 'san_sang' ||
            donHienTai.trang_thai_thanh_toan
                !== 'da_thanh_toan') return;

        if (!confirm(
            'Xác nhận giao món cho khách hàng?'
        )) return;

        dangXuLy = true;
        capNhatNut();

        try {
            await goiApi(
                '/api/bep/qr-nhan-mon/xac-nhan',
                { ma_qr: maHienTai }
            );

            xoaKetQua();

            thongBao.textContent =
                'Giao món thành công. QR không còn hiệu lực nhận món.';

        } catch (loi) {
            xoaKetQua();
            baoLoi(loi.message + ' Vui lòng quét lại QR.');
        } finally {
            dangXuLy = false;
            capNhatNut();
        }
    });

    window.addEventListener('pagehide', function () {
        if (dangQuet) {
            mayQuet.stop().catch(function () {});
        }
    });

    capNhatNut();
});
