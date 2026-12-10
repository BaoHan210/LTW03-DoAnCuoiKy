// HT04-E: progressive enhancement; HTML POST remains the only checkout submission.
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('form-dat-hang');
    if (!form) return;
    const nut = document.getElementById('nut-xac-nhan-dat-hang');
    const loc = document.getElementById('receiving-location');
    const pickup = document.getElementById('pickup');
    const doiHinhThuc = () => {
        loc.disabled = pickup.checked;
        loc.required = !pickup.checked;
    };
    for (const radio of form.querySelectorAll('[name="hinh_thuc_nhan"]')) {
        radio.addEventListener('change', doiHinhThuc);
    }
    doiHinhThuc();
    form.addEventListener('submit', () => {
        nut.disabled = true;
        nut.textContent = 'Đang xử lý...';
    });
    window.addEventListener('pageshow', e => {
        if (e.persisted) location.reload();
    });
});
