/**
 * C4 - Xac nhan thu tien mat tai nha bep.
 * Su dung API Laravel va CSRF hien co.
 * Khong cho phep nhan vien tu nhap so tien.
 */

document.addEventListener("DOMContentLoaded", () => {
    const khung = document.querySelector(".order-payment-status");

    if (!khung) return;

    const nut = document.createElement("button");

    nut.type = "button";
    nut.className = "button button-primary";
    nut.textContent = "Xác nhận đã thu tiền mặt";
    nut.hidden = true;

    const thongBao = document.createElement("p");

    thongBao.setAttribute("role", "status");
    thongBao.setAttribute("aria-live", "polite");

    khung.append(nut, thongBao);

    function capNhatNut() {
        const don = donBepHienTai;

        nut.hidden = !(
            don &&
            don.thanh_toan?.phuong_thuc === "Tiền mặt" &&
            don.thanh_toan?.trang_thai === "chua_thanh_toan" &&
            ["san_sang", "da_nhan"].includes(don.trang_thai)
        );
    }

    const observer = new MutationObserver(capNhatNut);

    observer.observe(
        document.getElementById("bep-trang-thai-tt"),
        { childList: true, subtree: true }
    );

    observer.observe(
        document.getElementById("bep-trang-thai-don"),
        { childList: true, subtree: true }
    );

    nut.addEventListener("click", async () => {
        if (nut.disabled || nut.hidden || !donBepHienTai) return;

        const don = donBepHienTai;

        if (!confirm(
            "Xác nhận đã thu " +
            dinhDangGia(don.tong_tien) +
            " tiền mặt cho đơn " +
            don.ma_don + "?"
        )) return;

        nut.disabled = true;

        thongBao.textContent = "Đang xác nhận thanh toán...";

        try {
            const k = await goiApi(
                "POST",
                "/api/bep/don-hang/" +
                don.id +
                "/xac-nhan-thanh-toan",
                {}
            );

            if (!k.success) {
                thongBao.textContent = loiC5(k);
                return;
            }

            donBepHienTai = k.data;

            veChiTietDonBep(donBepHienTai);

            capNhatNut();

            thongBao.textContent = k.message;

        } catch {
            thongBao.textContent =
                "Không thể xác nhận thanh toán. Vui lòng thử lại.";
        } finally {
            nut.disabled = false;
        }
    });

    capNhatNut();
});