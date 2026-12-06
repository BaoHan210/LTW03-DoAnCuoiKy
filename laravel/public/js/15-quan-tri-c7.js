document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector(
        '.admin-header .container'
    );

    if (!header) return;

    const nut = document.createElement('button');

    nut.type = 'button';
    nut.className = 'admin-logout';
    nut.textContent = 'Đăng xuất';

    header.appendChild(nut);

    nut.addEventListener('click', async () => {
        nut.disabled = true;

        try {
            const ketQua = await goiApi(
                'POST',
                '/api/dang-xuat'
            );

            if (ketQua.success) {
                window.location.replace('/dang-nhap.html');
            } else {
                alert(loiC5(ketQua));
            }
        } catch (loi) {
            alert('Không thể đăng xuất. Vui lòng thử lại.');
        } finally {
            nut.disabled = false;
        }
    });
});