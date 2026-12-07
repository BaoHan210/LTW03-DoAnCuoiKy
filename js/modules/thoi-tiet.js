/**
 * C4 - Hiển thị thời tiết Đà Nẵng.
 * Lấy dữ liệu từ REST API Open-Meteo.
 * Xử lý đầy đủ trạng thái tải, lỗi và rỗng.
 */

import { taiJSON } from "./api.js";

export function khoiTaoThoiTiet() {
    const main = document.querySelector(".home-page main");

    if (!main) return;

    const section = document.createElement("section");
    section.className = "container c4-thoi-tiet";

    const tieuDe = document.createElement("h2");
    tieuDe.textContent = "Thời tiết Đà Nẵng";

    const noiDung = document.createElement("p");
    noiDung.setAttribute("aria-live", "polite");

    const nut = document.createElement("button");
    nut.type = "button";
    nut.className = "button button-secondary";
    nut.textContent = "Cập nhật thời tiết";

    const nguon = document.createElement("small");
    nguon.textContent = "Nguồn dữ liệu: Open-Meteo";

    section.append(tieuDe, noiDung, nut, nguon);

    const hero = main.querySelector(".hero-section");

    if (hero) {
        hero.after(section);
    } else {
        main.prepend(section);
    }

    async function taiThoiTiet() {
        nut.disabled = true;
        noiDung.textContent = "Đang tải dữ liệu thời tiết...";

        try {
            const params = new URLSearchParams({
                latitude: "16.05",
                longitude: "108.2",
                current: "temperature_2m,relative_humidity_2m",
                timezone: "Asia/Ho_Chi_Minh"
            });

            const data = await taiJSON(
                "https://api.open-meteo.com/v1/forecast?" + params
            );

            if (!Number.isFinite(data.current?.temperature_2m)) {
                noiDung.textContent = "Chưa có dữ liệu thời tiết.";
                return;
            }

            noiDung.textContent =
                "Nhiệt độ: " +
                data.current.temperature_2m +
                " °C | Độ ẩm: " +
                (data.current.relative_humidity_2m ?? "—") +
                " %";

        } catch (loi) {
            noiDung.textContent =
                "Không tải được thời tiết. Vui lòng thử lại.";
        } finally {
            nut.disabled = false;
        }
    }

    nut.addEventListener("click", taiThoiTiet);

    taiThoiTiet();
}
