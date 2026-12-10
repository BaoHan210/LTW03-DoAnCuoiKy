document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('.authentication-form');
    if (!form) return;
    const confirm = form.querySelector('[name="confirm_password"]');
    const password = form.querySelector('[name="password"]');
    if (confirm && password) {
        const check = () => confirm.setCustomValidity(confirm.value === password.value ? '' : 'Mật khẩu xác nhận không khớp.');
        confirm.addEventListener('input', check);
        password.addEventListener('input', check);
        form.addEventListener('reset', () => confirm.setCustomValidity(''));
    }
});
