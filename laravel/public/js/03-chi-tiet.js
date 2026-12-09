
// C4 - Trang chi tiết món ăn CampusBite.
// Tải dữ liệu từ API Laravel, tạo DOM và tính tạm tính.
// Kiểm tra tùy chọn, số lượng và xử lý thêm vào giỏ.
// Giá hiển thị chỉ để tham khảo; máy chủ tự tính lại.

let monHienTai = null;

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector(".product-options-form");

    if (!form) return;

    form.addEventListener("change", xuLyThayDoi);

    form.addEventListener("submit", (suKien) => {
        suKien.preventDefault();
    });

    document.getElementById("so-luong")
        .addEventListener("input", capNhatTamTinh);

    document.getElementById("nut-them-gio")
        .addEventListener("click", themVaoGio);

    const oOk = document.getElementById("thong-bao-ok");
    oOk.setAttribute("aria-live", "polite");

    khoiTao();
});

// 1. Tải chi tiết món ăn

async function khoiTao() {
    const form = document.querySelector(".product-options-form");
    const vung = document.getElementById("vung-tuy-chon");
    const oLoi = document.getElementById("loi-tuy-chon");
    const nut = document.getElementById("nut-them-gio");

    monHienTai = null;
    nut.disabled = true;

    anLoi(oLoi);

    const params = new URLSearchParams(location.search);
    const id = params.has("id")
        ? params.get("id")
        : form.dataset.monId;

    if (
        !/^\d+$/.test(id ?? "") ||
        !Number.isSafeInteger(Number(id)) ||
        Number(id) <= 0
    ) {
        hienThiKhongTimThay();
        return;
    }

    form.dataset.monId = id;

    vung.textContent = "Đang tải thông tin món ăn...";
    vung.setAttribute("aria-live", "polite");
    vung.setAttribute("aria-busy", "true");

    try {
        const ketQua = await goiApi(
            "GET",
            "/api/mon-an/" + encodeURIComponent(id)
        );

        if (!ketQua.success) {
            if (ketQua.status === 404) {
                hienThiKhongTimThay();
            } else {
                hienThiLoi(oLoi, ketQua.message);
                hienThiThuLai();
            }

            return;
        }

        if (!ketQua.data || !ketQua.data.ten) {
            hienThiLoi(oLoi, "Dữ liệu món ăn không hợp lệ.");
            hienThiThuLai();
            return;
        }

        monHienTai = ketQua.data;

        document.title = monHienTai.ten + " | CampusBite";

        // Cập nhật thông tin cơ bản
        document.querySelector(".product-detail h2")
            .textContent = monHienTai.ten;

        document.querySelector(".product-code")
            .textContent = "Mã món: " + monHienTai.ma_mon;

        document.querySelector(
            ".product-detail .product-price strong"
        ).textContent = dinhDangGia(monHienTai.gia);

        // Cập nhật danh mục và mô tả
        document.getElementById("chi-tiet-danh-muc")
            .textContent = monHienTai.danh_muc || "Chưa phân loại";

        document.getElementById("chi-tiet-mo-ta")
            .textContent = monHienTai.mo_ta || "Chưa có mô tả.";

        // Cập nhật bảng thông tin
        document.getElementById("chi-tiet-ma-mon")
            .textContent = monHienTai.ma_mon;

        document.getElementById("chi-tiet-danh-muc-bang")
            .textContent = monHienTai.danh_muc || "Chưa phân loại";

        document.getElementById("chi-tiet-thanh-phan")
            .textContent = monHienTai.mo_ta || "Chưa có thông tin.";

        document.getElementById("chi-tiet-gia-bang")
            .textContent = dinhDangGia(monHienTai.gia);

        document.getElementById("chi-tiet-tinh-trang")
            .textContent = monHienTai.tinh_trang === "dang_kinh_doanh"
                ? "Đang kinh doanh"
                : "Ngừng kinh doanh";

        // Cập nhật hình ảnh
        const anh = document.querySelector(".product-gallery img");
        const duongDanAnh = anhC5(monHienTai.hinh_anh);

        if (anh) {
            if (duongDanAnh) {
                anh.src = duongDanAnh;
            } else {
                anh.removeAttribute("src");
            }

            anh.alt = monHienTai.ten;
        }

        monHienTai.nhom_tuy_chon =
            monHienTai.nhom_tuy_chon || [];

        veNhomTuyChon(monHienTai.nhom_tuy_chon);

        capNhatTamTinh();

        nut.disabled = false;

    } catch (loi) {
        monHienTai = null;

        hienThiLoi(
            oLoi,
            "Không tải được thông tin món ăn."
        );

        hienThiThuLai();

    } finally {
        vung.setAttribute("aria-busy", "false");
    }
}

// 2. Hiển thị trạng thái không tìm thấy

function hienThiKhongTimThay() {
    const main = document.querySelector("main");

    if (main) {
        const khung = document.createElement("section");
        khung.className = "container c4-khong-tim-thay";

        const tieuDe = document.createElement("h1");
        tieuDe.textContent = "Không tìm thấy món ăn";

        const moTa = document.createElement("p");
        moTa.textContent =
            "Món ăn không tồn tại hoặc không còn khả dụng.";

        const link = document.createElement("a");
        link.href = "danh-sach.html";
        link.textContent = "Quay lại thực đơn";

        khung.append(tieuDe, moTa, link);
        main.replaceChildren(khung);

        document.title = "Không tìm thấy món ăn | CampusBite";
        return;
    }
    const vung = document.getElementById("vung-tuy-chon");
    const oLoi = document.getElementById("loi-tuy-chon");

    document.title = "Không tìm thấy món ăn | CampusBite";

    document.querySelector(".product-detail h2")
        .textContent = "Không tìm thấy món ăn";

    document.querySelector(".product-code")
        .textContent = "";

    document.querySelector(
        ".product-detail .product-price strong"
    ).textContent = "—";

    document.getElementById("tam-tinh").textContent = "—";

    const anh = document.querySelector(".product-gallery img");

    if (anh) {
        anh.closest(".product-gallery").hidden = true;
    }

    document.getElementById("nut-them-gio").disabled = true;

    vung.replaceChildren();

    hienThiLoi(oLoi, "Món ăn không tồn tại hoặc không khả dụng.");

    const link = document.createElement("a");

    link.href = "danh-sach.html";
    link.textContent = "Quay lại thực đơn";

    vung.appendChild(link);
}

// 3. Hiển thị nút thử lại

function hienThiThuLai() {
    const vung = document.getElementById("vung-tuy-chon");

    vung.replaceChildren();

    const nut = document.createElement("button");

    nut.type = "button";
    nut.textContent = "Thử lại";

    nut.addEventListener("click", khoiTao);

    vung.appendChild(nut);
}

// 4. Tạo nhóm tùy chọn bằng DOM an toàn

function veNhomTuyChon(dsNhom) {
    const vung = document.getElementById("vung-tuy-chon");

    vung.replaceChildren();

    if (dsNhom.length === 0) {
        vung.textContent = "Món ăn không có tùy chọn bổ sung.";
        return;
    }

    dsNhom.forEach((nhom) => {
        const mot = Number(nhom.so_luong_toi_da) === 1;

        // Nhóm không bắt buộc phải cho phép bỏ chọn.
        const kieu = mot && nhom.bat_buoc
            ? "radio"
            : "checkbox";

        const fieldset = document.createElement("fieldset");

        fieldset.dataset.nhomId = nhom.id;

        const ghiChu = nhom.bat_buoc
            ? "bắt buộc, chọn " +
                (mot
                    ? "1"
                    : "từ " + nhom.so_luong_toi_thieu +
                      " đến " + nhom.so_luong_toi_da)
            : "không bắt buộc, tối đa " +
                nhom.so_luong_toi_da;

        const legend = document.createElement("legend");

        legend.textContent = nhom.ten + " (" + ghiChu + ")";

        fieldset.appendChild(legend);

        nhom.lua_chon.forEach((lc, viTri) => {
            const p = document.createElement("p");
            const label = document.createElement("label");
            const input = document.createElement("input");

            input.type = kieu;
            input.name = "nhom_" + nhom.id;
            input.value = String(lc.id);
            input.dataset.gia = String(lc.gia_cong_them);

            input.checked =
                mot && nhom.bat_buoc && viTri === 0;

            const giaThem = Number(lc.gia_cong_them) > 0
                ? " (+" + dinhDangGia(lc.gia_cong_them) + ")"
                : "";

            label.appendChild(input);

            label.appendChild(
                document.createTextNode(
                    " " + lc.ten + giaThem
                )
            );

            p.appendChild(label);
            fieldset.appendChild(p);
        });

        vung.appendChild(fieldset);
    });
}

// 5. Xử lý thay đổi tùy chọn

function xuLyThayDoi(suKien) {
    if (!monHienTai) return;

    const o = suKien.target;
    const oLoi = document.getElementById("loi-tuy-chon");

    anLoi(oLoi);

    if (o.type === "checkbox") {
        const fieldset = o.closest("fieldset[data-nhom-id]");

        if (fieldset) {
            const nhom = monHienTai.nhom_tuy_chon.find(
                n => Number(n.id) === Number(fieldset.dataset.nhomId)
            );

            const daChon =
                fieldset.querySelectorAll("input:checked").length;

            if (nhom && daChon > nhom.so_luong_toi_da) {
                o.checked = false;

                hienThiLoi(
                    oLoi,
                    "Nhóm \"" + nhom.ten +
                    "\" chỉ được chọn tối đa " +
                    nhom.so_luong_toi_da + " lựa chọn."
                );
            }
        }
    }

    capNhatTamTinh();
}

function layLuaChonDaChon() {
    return Array.from(
        document.querySelectorAll(
            "#vung-tuy-chon input:checked"
        )
    );
}

function layBaoNhieu() {
    const so = Number(
        document.getElementById("so-luong").value
    );

    return Number.isInteger(so) && so >= 1 && so <= 20
        ? so
        : 0;
}

// 6. Tính tạm tính

function capNhatTamTinh() {
    if (!monHienTai) return;

    const giaThem = layLuaChonDaChon().reduce(
        (tong, o) => tong + Number(o.dataset.gia),
        0
    );

    const tamTinh =
        (Number(monHienTai.gia) + giaThem) * layBaoNhieu();

    document.getElementById("tam-tinh").textContent =
        dinhDangGia(tamTinh);
}

// 7. Kiểm tra dữ liệu

function kiemTraTuyChon() {
    if (!monHienTai) {
        return "Chưa tải được thông tin món ăn.";
    }

    if (layBaoNhieu() === 0) {
        return "Số lượng phải từ 1 đến 20.";
    }

    for (const nhom of monHienTai.nhom_tuy_chon) {
        const fieldset = document.querySelector(
            'fieldset[data-nhom-id="' +
            Number(nhom.id) + '"]'
        );

        const soChon = fieldset
            ? fieldset.querySelectorAll("input:checked").length
            : 0;

        if (soChon < nhom.so_luong_toi_thieu) {
            return "Vui lòng chọn ít nhất " +
                nhom.so_luong_toi_thieu +
                " lựa chọn cho nhóm \"" + nhom.ten + "\".";
        }

        if (soChon > nhom.so_luong_toi_da) {
            return "Nhóm \"" + nhom.ten +
                "\" chỉ được chọn tối đa " +
                nhom.so_luong_toi_da + ".";
        }
    }

    return "";
}

// 8. Thêm món vào giỏ bằng API thật

async function themVaoGio() {
    const oLoi = document.getElementById("loi-tuy-chon");
    const oOk = document.getElementById("thong-bao-ok");
    const nut = document.getElementById("nut-them-gio");

    if (nut.disabled || !monHienTai) return;

    anLoi(oLoi);
    anLoi(oOk);

    const loi = kiemTraTuyChon();

    if (loi) {
        hienThiLoi(oLoi, loi);
        return;
    }

    nut.disabled = true;

    try {
        const ketQua = await goiApi(
            "POST",
            "/api/gio-hang",
            {
                mon_id: monHienTai.id,
                so_luong: layBaoNhieu(),
                tuy_chon: layLuaChonDaChon().map(
                    o => Number(o.value)
                ),
                ghi_chu: document.getElementById(
                    "order-note"
                ).value.trim()
            }
        );

        if (ketQua.success) {
            oOk.textContent = ketQua.message;
            oOk.hidden = false;
        } else {
            hienThiLoi(oLoi, ketQua.message);
        }

    } catch (loi) {
        hienThiLoi(
            oLoi,
            "Không thể thêm món vào giỏ. Vui lòng thử lại."
        );

    } finally {
        nut.disabled = !monHienTai;
    }
  }