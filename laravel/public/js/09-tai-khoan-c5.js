document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('.authentication-form');

    if (!form) return;

    const p = document.createElement('p');
    p.setAttribute('role', 'status');
    form.prepend(p);

    form.addEventListener('submit', async e => {
        e.preventDefault();

        const nut = form.querySelector('[type="submit"]');

        if (nut.disabled) return;

        nut.disabled = true;

        const dk = !!form.querySelector('[name="full_name"]');
        const d = Object.fromEntries(new FormData(form));

        if (dk) {
            d.terms = !!form.querySelector('[name="terms"]').checked;
        } else {
            d.remember = false;
        }

        const k = await goiApi(
            'POST',
            dk ? '/api/dang-ky' : '/api/dang-nhap',
            d
        );

        nut.disabled = false;

        p.textContent = k.success ? k.message : loiC5(k);

        if (k.success) {
            if (dk) {
                location.href = '/dang-nhap.html';
            } else if (k.data?.vai_tro === 'admin') {
                location.replace('/quan-tri/index.html');
            } else if (k.data?.vai_tro === 'kitchen') {
                location.replace('/bep.html');
            } else {
                location.replace('/danh-sach.html');
            }
        }
    });
});