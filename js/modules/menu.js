/**
 * C4 - Điều khiển menu responsive.
 * Hỗ trợ bàn phím, aria-expanded và phím Escape.
 * Menu mặc định vẫn hiển thị khi tắt JavaScript.
 */

export function khoiTaoMenu() {
    const dieuHuong = document.querySelector(".main-navigation");
    if (!dieuHuong) return;

    const danhSach = dieuHuong.querySelector("ul");
    if (!danhSach) return;

    danhSach.id ||= "menu-chinh";

    const nut = document.createElement("button");

    nut.type = "button";
    nut.className = "nut-menu-c4";
    nut.textContent = "☰ Menu";

    nut.setAttribute("aria-controls", danhSach.id);
    nut.setAttribute("aria-expanded", "false");

    danhSach.before(nut);

    dieuHuong.classList.add("menu-co-js");

    function capNhatMenu(mo) {
        danhSach.classList.toggle("menu-mo", mo);
        nut.setAttribute("aria-expanded", String(mo));
    }

    nut.addEventListener("click", () => {
        capNhatMenu(
            !danhSach.classList.contains("menu-mo")
        );
    });

    document.addEventListener("keydown", (suKien) => {
        if (
            suKien.key === "Escape" &&
            danhSach.classList.contains("menu-mo")
        ) {
            capNhatMenu(false);
            nut.focus();
        }
    });
}
