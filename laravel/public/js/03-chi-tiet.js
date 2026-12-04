// Trang chi tiết món: tải tùy chọn từ API, tính tạm tính, thêm vào giỏ.
// Lưu ý bảo mật: giá ở đây CHỈ để hiển thị. Khi gửi lên máy chủ
// chỉ gửi id món, id tùy chọn, số lượng; máy chủ tự tính lại giá.

let monHienTai = null;

document.addEventListener("DOMContentLoaded", khoiTao);

async function khoiTao() {
  const form = document.querySelector(".product-options-form");
  if (!form) return;

  const id = new URLSearchParams(location.search).get('id');
  if (id && /^\d+$/.test(id)) form.dataset.monId = id;
  document.getElementById('nut-them-gio').disabled = true;
  const ketQua = await goiApi("GET", "/api/mon-an/" + form.dataset.monId);
  const oLoi = document.getElementById("loi-tuy-chon");

  if (!ketQua.success) {
    document.getElementById("vung-tuy-chon").textContent = "";
    hienThiLoi(oLoi, ketQua.message);
    return;
  }

  monHienTai = ketQua.data;
  document.querySelector('.product-detail h2').textContent = monHienTai.ten;
  document.querySelector('.product-code').textContent = 'Mã món: ' + monHienTai.ma_mon;
  document.querySelector('.product-detail .product-price strong').textContent = dinhDangGia(monHienTai.gia);
  const anh = document.querySelector('.product-gallery img');
  if (anhC5(monHienTai.hinh_anh)) anh.src = anhC5(monHienTai.hinh_anh);
  anh.alt = monHienTai.ten;
  document.getElementById('nut-them-gio').disabled = false;
  veNhomTuyChon(monHienTai.nhom_tuy_chon);

  form.addEventListener("change", xuLyThayDoi);
  document.getElementById("so-luong").addEventListener("input", capNhatTamTinh);
  document.getElementById("nut-them-gio").addEventListener("click", themVaoGio);
  capNhatTamTinh();
}

// ---- Vẽ các nhóm tùy chọn ----

// C7 - Tạo phần tử DOM an toàn, không ghép HTML động
function veNhomTuyChon(dsNhom) {
  const vung = document.getElementById("vung-tuy-chon");
  vung.replaceChildren();

  dsNhom.forEach((nhom) => {
    const mot = nhom.so_luong_toi_da === 1;
    const kieu = mot ? "radio" : "checkbox";

    const fieldset = document.createElement("fieldset");
    fieldset.dataset.nhomId = nhom.id;

    const ghiChu = nhom.bat_buoc
      ? "bắt buộc, chọn " + (
          mot ? "1" : "từ " + nhom.so_luong_toi_thieu
          + " đến " + nhom.so_luong_toi_da
        )
      : "không bắt buộc, tối đa " + nhom.so_luong_toi_da;

    const legend = document.createElement("legend");
    legend.textContent = nhom.ten + " (" + ghiChu + ")";
    fieldset.appendChild(legend);

    nhom.lua_chon.forEach((lc, vitri) => {
      const p = document.createElement("p");
      const label = document.createElement("label");
      const input = document.createElement("input");

      input.type = kieu;
      input.name = "nhom_" + nhom.id;
      input.value = String(lc.id);
      input.dataset.gia = String(lc.gia_cong_them);

      input.checked = mot && nhom.bat_buoc && vitri === 0;

      const giaThem = lc.gia_cong_them > 0
        ? " (+" + dinhDangGia(lc.gia_cong_them) + ")"
        : "";

      label.appendChild(input);
      label.appendChild(
        document.createTextNode(" " + lc.ten + giaThem)
      );

      p.appendChild(label);
      fieldset.appendChild(p);
    });

    vung.appendChild(fieldset);
  });
}
 {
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