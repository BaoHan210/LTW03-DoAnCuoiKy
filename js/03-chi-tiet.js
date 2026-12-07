// Trang chi tiết món: tải tùy chọn từ API, tính tạm tính, thêm vào giỏ.
// Lưu ý bảo mật: giá ở đây CHỈ để hiển thị. Khi gửi lên máy chủ
// chỉ gửi id món, id tùy chọn, số lượng; máy chủ tự tính lại giá.

let monHienTai = null;

document.addEventListener("DOMContentLoaded", khoiTao);

async function khoiTao() {
  const form = document.querySelector(".product-options-form");
  if (!form) return;

  const nut = document.getElementById("nut-them-gio");
  nut.disabled = true;
  form.addEventListener("submit", e => e.preventDefault());
  const raw = new URLSearchParams(location.search).get("id") ?? form.dataset.monId;
  const id = Number(raw);
  if (!/^\d+$/.test(raw) || !Number.isSafeInteger(id) || id <= 0) { khongTimThay(); return; }
  form.dataset.monId = String(id);
  const ketQua = await goiApi("GET", "/api/mon-an/" + id);
  const oLoi = document.getElementById("loi-tuy-chon");

  if (!ketQua.success) {
    if (ketQua.message === "Không tìm thấy món.") { khongTimThay(); return; }
    document.getElementById("vung-tuy-chon").textContent = "Không tải được dữ liệu.";
    hienThiLoi(oLoi, ketQua.message);
    const retry = document.createElement("button"); retry.type = "button"; retry.textContent = "Thử lại"; retry.addEventListener("click", () => location.reload());
    oLoi.after(retry);
    return;
  }

  monHienTai = ketQua.data;
  const mon = monHienTai;
  document.title = mon.ten + " | CampusBite";
  const gan = (sel, text) => { const el = document.querySelector(sel); if (el) el.textContent = text; };
  gan(".product-detail h2", mon.ten);
  gan(".product-code", "Mã món: " + mon.ma_mon);
  gan(".product-category", typeof mon.danh_muc === "string" ? mon.danh_muc : mon.danh_muc?.ten || "Món ăn");
  gan(".product-price strong", dinhDangGia(mon.gia));
  gan(".product-description", mon.mo_ta || "Thông tin món ăn CampusBite.");
  gan(".product-gallery figcaption", mon.ten);
  const img = document.querySelector(".product-gallery img");
  const path = String(mon.hinh_anh || "").replace(/^\//, "");
  if (/^images\/[a-zA-Z0-9_./%-]+$/.test(path) && !path.includes("..")) { img.src = path; img.alt = mon.ten; } else img.closest(".product-gallery").hidden = true;
  document.querySelectorAll(".product-specifications, .product-video-section, .related-products-section").forEach(el => el.hidden = true);
  veNhomTuyChon(mon.nhom_tuy_chon || []);
  nut.disabled = false;

  form.addEventListener("change", xuLyThayDoi);
  document.getElementById("so-luong").addEventListener("input", capNhatTamTinh);
  document.getElementById("nut-them-gio").addEventListener("click", themVaoGio);
  capNhatTamTinh();
}

// ---- Vẽ các nhóm tùy chọn ----
function veNhomTuyChon(dsNhom) {
  const vung = document.getElementById("vung-tuy-chon");
  vung.innerHTML = "";

  dsNhom.forEach((nhom) => {
    const mot = nhom.so_luong_toi_da === 1;
    const kieu = mot ? "radio" : "checkbox";

    const fieldset = document.createElement("fieldset");
    fieldset.dataset.nhomId = nhom.id;

    const ghiChu = nhom.bat_buoc
      ? "bắt buộc, chọn " + (mot ? "1" : "từ " + nhom.so_luong_toi_thieu + " đến " + nhom.so_luong_toi_da)
      : "không bắt buộc, tối đa " + nhom.so_luong_toi_da;

    let html = "<legend>" + thoatHtml(nhom.ten) + " (" + ghiChu + ")</legend>";

    nhom.lua_chon.forEach((lc, vitri) => {
      const macDinh = mot && nhom.bat_buoc && vitri === 0 ? "checked" : "";
      const giaThem = lc.gia_cong_them > 0 ? " (+" + dinhDangGia(lc.gia_cong_them) + ")" : "";
      html +=
        '<p><label><input type="' + kieu + '" name="nhom_' + nhom.id + '"' +
        ' value="' + lc.id + '" data-gia="' + lc.gia_cong_them + '" ' + macDinh + "> " +
        thoatHtml(lc.ten) + thoatHtml(giaThem) + "</label></p>";
    });

    fieldset.innerHTML = html;
    vung.appendChild(fieldset);
  });
}

// ---- Xử lý khi khách đổi lựa chọn ----
function xuLyThayDoi(suKien) {
  const o = suKien.target;
  const oLoi = document.getElementById("loi-tuy-chon");
  anLoi(oLoi);

  // Chặn chọn vượt số lượng tối đa của nhóm checkbox
  if (o.type === "checkbox") {
    const fieldset = o.closest("fieldset");
    const nhom = monHienTai.nhom_tuy_chon.find((n) => n.id === Number(fieldset.dataset.nhomId));
    const daChon = fieldset.querySelectorAll("input:checked").length;
    if (nhom && daChon > nhom.so_luong_toi_da) {
      o.checked = false;
      hienThiLoi(oLoi, "Nhóm \"" + nhom.ten + "\" chỉ được chọn tối đa " + nhom.so_luong_toi_da + " lựa chọn.");
    }
  }
  capNhatTamTinh();
}

function layLuaChonDaChon() {
  return Array.from(document.querySelectorAll("#vung-tuy-chon input:checked"));
}

function layBaoNhieu() {
  const so = Number(document.getElementById("so-luong").value);
  return Number.isInteger(so) && so >= 1 && so <= 20 ? so : 0;
}

function capNhatTamTinh() {
  if (!monHienTai) return;
  const giaThem = layLuaChonDaChon().reduce((tong, o) => tong + Number(o.dataset.gia), 0);
  const tamTinh = (monHienTai.gia + giaThem) * layBaoNhieu();
  document.getElementById("tam-tinh").textContent = dinhDangGia(tamTinh);
}

// ---- Kiểm tra dữ liệu phía giao diện (máy chủ vẫn kiểm tra lại) ----
function kiemTraTuyChon() {
  if (layBaoNhieu() === 0) return "Số lượng phải từ 1 đến 20.";

  for (const nhom of monHienTai.nhom_tuy_chon) {
    const fieldset = document.querySelector('fieldset[data-nhom-id="' + nhom.id + '"]');
    const soChon = fieldset.querySelectorAll("input:checked").length;
    if (soChon < nhom.so_luong_toi_thieu) {
      return "Vui lòng chọn ít nhất " + nhom.so_luong_toi_thieu + " lựa chọn cho nhóm \"" + nhom.ten + "\".";
    }
    if (soChon > nhom.so_luong_toi_da) {
      return "Nhóm \"" + nhom.ten + "\" chỉ được chọn tối đa " + nhom.so_luong_toi_da + ".";
    }
  }
  return "";
}

// ---- Thêm vào giỏ: gọi POST /api/gio-hang ----
async function themVaoGio() {
  const oLoi = document.getElementById("loi-tuy-chon");
  const oOk = document.getElementById("thong-bao-ok");
  const nut = document.getElementById("nut-them-gio");
  anLoi(oLoi);
  anLoi(oOk);

  const loi = kiemTraTuyChon();
  if (loi) {
    hienThiLoi(oLoi, loi);
    return;
  }

  nut.disabled = true; // tránh bấm nhiều lần
  const ketQua = await goiApi("POST", "/api/gio-hang", {
    mon_id: monHienTai.id,
    so_luong: layBaoNhieu(),
    tuy_chon: layLuaChonDaChon().map((o) => Number(o.value)),
    ghi_chu: document.getElementById("order-note").value.trim(),
  });
  nut.disabled = false;

  if (ketQua.success) {
    oOk.textContent = ketQua.message;
    oOk.hidden = false;
  } else {
    hienThiLoi(oLoi, ketQua.message);
  }
}

function khongTimThay() {
  document.title = "Không tìm thấy món ăn | CampusBite";
  const h = document.createElement("h1"); h.textContent = "Không tìm thấy món ăn";
  const a = document.createElement("a"); a.href = "danh-sach.html"; a.textContent = "Quay lại thực đơn";
  const section = document.createElement("section"); section.className = "container c4-static-panel"; section.append(h, a);
  document.querySelector("main").replaceChildren(section);
}
