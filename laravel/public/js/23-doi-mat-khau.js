document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('change-password-form');
    if (!form) return;
    const current = document.getElementById('current-password');
    const password = document.getElementById('new-password');
    const confirm = document.getElementById('confirm-new-password');
    document.getElementById('show-passwords').addEventListener('change', e => {
        [current, password, confirm].forEach(el => el.type = e.target.checked ? 'text' : 'password');
    });
    const check = () => {
        password.setCustomValidity(password.value === current.value ? 'Mật khẩu mới phải khác mật khẩu hiện tại.' : new TextEncoder().encode(password.value).length > 72 ? 'Mật khẩu mới tối đa 72 byte.' : '');
        confirm.setCustomValidity(confirm.value === password.value ? '' : 'Xác nhận mật khẩu mới không khớp.');
    };
    [current, password, confirm].forEach(el => el.addEventListener('input', check));
});
