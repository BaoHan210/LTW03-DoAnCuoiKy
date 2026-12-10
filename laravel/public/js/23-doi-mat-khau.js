document.addEventListener('DOMContentLoaded', () => {
    'use strict';

    const el = id => document.getElementById(id);

    const form = el('change-password-form');

    if (!form) return;

    const nut = el('change-password-submit');
    const message = el('change-password-message');

    const hienThi = (text, thanhCong = false) => {
        message.textContent = text;

        message.className = thanhCong
            ? 'is-success'
            : 'is-error';
    };

    // Hien thi hoac an mat khau
    el('show-passwords').addEventListener('change', e => {
        const type = e.target.checked
            ? 'text'
            : 'password';

        [
            'current-password',
            'new-password',
            'confirm-new-password'
        ].forEach(id => {
            el(id).type = type;
        });
    });

    // Gui yeu cau doi mat khau
    form.addEventListener('submit', async e => {
        e.preventDefault();

        if (nut.disabled) return;

        const payload = {
            current_password:
                el('current-password').value,

            password:
                el('new-password').value,

            password_confirmation:
                el('confirm-new-password').value
        };

        if (
            Array.from(payload.password).length < 8
            || new TextEncoder().encode(
                payload.password
            ).length > 72
        ) {
            hienThi(
                'Mật khẩu mới phải có ít nhất 8 ký tự và tối đa 72 byte.'
            );
            return;
        }

        if (
            payload.password ===
            payload.current_password
        ) {
            hienThi(
                'Mật khẩu mới phải khác mật khẩu hiện tại.'
            );
            return;
        }

        if (
            payload.password !==
            payload.password_confirmation
        ) {
            hienThi('Xác nhận mật khẩu mới không khớp.');
            return;
        }

        nut.disabled = true;
        nut.textContent = 'Đang xử lý...';

        let thanhCong = false;

        try {
            const k = await goiApi(
                'POST',
                '/api/doi-mat-khau',
                payload
            );

            if (!k.success) {
                const errors = Object.values(
                    k.errors || {}
                ).flat().filter(
                    x => typeof x === 'string'
                );

                hienThi(
                    errors.length
                        ? errors.join(' ')
                        : k.message || 'Không thể đổi mật khẩu.'
                );

                return;
            }

            thanhCong = true;

            form.reset();

            [
                'current-password',
                'new-password',
                'confirm-new-password'
            ].forEach(id => {
                el(id).type = 'password';
            });

            hienThi(k.message, true);

            location.replace('/dang-nhap.html');

        } catch (err) {
            hienThi(
                'Không thể kết nối máy chủ. Vui lòng thử lại.'
            );

        } finally {
            if (!thanhCong) {
                nut.disabled = false;
                nut.textContent = 'Đổi mật khẩu';
            }
        }
    });
});
