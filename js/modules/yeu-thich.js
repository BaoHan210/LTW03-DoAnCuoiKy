/**
 * C4 - Quản lý danh sách món yêu thích.
 * Lưu ID món ăn bằng localStorage và JSON.
 * Sử dụng ủy quyền sự kiện cho các nút yêu thích.
 */

const KHOA = "campusbite_c4_yeu_thich";

let danhSach = docDanhSach();

function docDanhSach() {
    try {
        const data = JSON.parse(
            localStorage.getItem(KHOA) || "[]"
        );

        return Array.isArray(data)
            ? [...new Set(data.filter(
                id => Number.isSafeInteger(id) && id > 0
            ))]
            : [];

    } catch {
        return [];
    }
}

function capNhatGiaoDien() {
    document.querySelectorAll("[data-c4-yeu-thich]")
        .forEach(nut => {
            const id = Number(nut.dataset.c4YeuThich);
            const daChon = danhSach.includes(id);

            nut.textContent = daChon
                ? "♥ Bỏ yêu thích"
                : "♡ Yêu thích";

            nut.setAttribute("aria-pressed", String(daChon));
        });

    const dem = document.getElementById("c4-dem-yeu-thich");

    if (dem) {
        dem.textContent = "Yêu thích (" + danhSach.length + ")";
    }
}

function taoNut(id) {
    const nut = document.createElement("button");

    nut.type = "button";
    nut.className = "c4-nut-yeu-thich";
    nut.dataset.c4YeuThich = String(id);

    return nut;
}

function ganNutYeuThich() {
    document.querySelectorAll(
        '#c6-bang-mon-an a[href*="chi-tiet.html?id="]'
    ).forEach(link => {
        const id = Number(
            new URL(link.href).searchParams.get("id")
        );

        if (!Number.isSafeInteger(id) || id <= 0) return;

        const td = link.closest("td");

        if (td && !td.querySelector("[data-c4-yeu-thich]")) {
            td.appendChild(taoNut(id));
        }
    });

    const form = document.querySelector(".product-options-form");
    const nutGio = document.getElementById("nut-them-gio");

    if (form && nutGio && !nutGio.disabled) {
        const id = Number(form.dataset.monId);

        if (
            Number.isSafeInteger(id) &&
            id > 0 &&
            !form.querySelector("[data-c4-yeu-thich]")
        ) {
            nutGio.after(taoNut(id));
        }
    }

    capNhatGiaoDien();
}

export function khoiTaoYeuThich() {
    const nav = document.querySelector(".main-navigation ul");

    if (!nav) return;

    const li = document.createElement("li");
    const dem = document.createElement("span");

    dem.id = "c4-dem-yeu-thich";
    dem.className = "c4-dem-yeu-thich";
    dem.setAttribute("aria-live", "polite");

    li.appendChild(dem);
    nav.appendChild(li);

    document.addEventListener("click", event => {
        const nut = event.target.closest("[data-c4-yeu-thich]");

        if (!nut) return;

        const id = Number(nut.dataset.c4YeuThich);

        if (!Number.isSafeInteger(id) || id <= 0) return;

        const moi = danhSach.includes(id)
            ? danhSach.filter(x => x !== id)
            : [...danhSach, id];

        try {
            localStorage.setItem(KHOA, JSON.stringify(moi));
            danhSach = moi;
            capNhatGiaoDien();
        } catch {
            dem.textContent = "Không lưu được danh sách yêu thích.";
        }
    });

    const tbody = document.getElementById("c6-bang-mon-an");

    if (tbody) {
        const observer = new MutationObserver(ganNutYeuThich);
        observer.observe(tbody, { childList: true });
    }

    const nutGio = document.getElementById("nut-them-gio");

    if (nutGio) {
        const observer = new MutationObserver(ganNutYeuThich);
        observer.observe(nutGio, {
            attributes: true,
            attributeFilter: ["disabled"]
        });
    }

    window.addEventListener("storage", event => {
        if (event.key === KHOA || event.key === null) {
            danhSach = docDanhSach();
            capNhatGiaoDien();
        }
    });

    ganNutYeuThich();
}
