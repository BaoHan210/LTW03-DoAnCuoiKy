
// Trang giỏ hàng

document.addEventListener("DOMContentLoaded", taiGioHang);

// 1. Lấy dữ liệu giỏ hàng từ API
async function taiGioHang() {
  const vung = document.getElementById("danh-sach-gio");
  const oLoi = document.getElementById("loi-gio-hang");

  anLoi(oLoi);

  const ketQua = await goiApi("GET", "/api/gio-hang");

  if (!ketQua.success) {
    vung.textContent = "";
    capNhatNutDatHang(0);
    document.getElementById("tam-tinh-gio").textContent = "—";
    document.getElementById("tong-cong").textContent = "—";
    hienThiLoi(oLoi, ketQua.message);
    return;
  }

  veGioHang(ketQua.data.danh_sach);

  capNhatNutDatHang(ketQua.data.hop_le ? ketQua.data.danh_sach.length : 0);
  if (!ketQua.data.hop_le) hienThiLoi(oLoi, "Có món không còn hợp lệ, vui lòng xóa hoặc chọn lại.");

  document.getElementById("tam-tinh-gio").textContent =
    dinhDangGia(ketQua.data.tong_tien);

  document.getElementById("tong-cong").textContent =
    dinhDangGia(ketQua.data.tong_tien);
}

// 2. Hiển thị danh sách món trong giỏ
function veGioHang(danhSach) {
  const vung = document.getElementById("danh-sach-gio");
  vung.innerHTML = "";

  if (danhSach.length === 0) {
    vung.textContent = "Giỏ hàng của bạn đang trống.";
    return;
  }

  danhSach.forEach((item) => {
    const article = document.createElement("article");
    article.className = "cart-item";

    // C5: C6 có thể ngừng bán món hoặc thay đổi tùy chọn khi món còn trong Session.
    // Dòng lỗi không có đơn giá/thành tiền hợp lệ; không hiển thị giá giả.
    if (item.hop_le === false) {
      const ten = document.createElement("h3");
      ten.textContent = item.ten || "Món không còn hợp lệ";
      const loi = document.createElement("p");
      loi.textContent = Object.values(item.errors || {}).flat().join(" ") ||
        "Món không còn hợp lệ. Vui lòng xóa và chọn lại.";
      const nut = document.createElement("button");
      nut.type = "button";
      nut.className = "button button-secondary cart-remove";
      nut.textContent = "Xóa món";
      nut.addEventListener("click", () => xoaMon(item.id, nut));
      article.append(ten, loi, nut);
      vung.appendChild(article);
      return;
    }

    article.innerHTML = `
      <figure>
        <img width="180" height="140">
        <figcaption>${thoatHtml(item.ten)}</figcaption>
      </figure>

      <div class="cart-item-information">
        <h3>${thoatHtml(item.ten)}</h3>

        <p class="cart-item-code">
          Mã món: ${thoatHtml(item.ma_mon)}
        </p>

        <p class="cart-item-price">
          Đơn giá: ${dinhDangGia(item.don_gia)}
        </p>

        <div class="cart-item-options">
          <p>Tùy chọn:
            ${thoatHtml(item.ten_tuy_chon.join(", "))}
          </p>

          <p>Ghi chú:
            ${thoatHtml(item.ghi_chu || "Không có")}
          </p>
        </div>

        <div class="quantity-control">
          <label>Số lượng
            <input type="number" min="1" max="20"
                   step="1" value="${Number(item.so_luong)}">
          </label>
        </div>

        <p class="cart-item-total">
          Thành tiền:
          <strong>${dinhDangGia(item.thanh_tien)}</strong>
        </p>

        <button type="button"
                class="button button-secondary cart-remove">
          Xóa món
        </button>
      </div>
    `;

    const anh = article.querySelector("img");
    if (anhC5(item.hinh_anh)) anh.src = anhC5(item.hinh_anh);
    anh.alt = item.ten;
// Xử lý khi thay đổi số lượng
const oSoLuong = article.querySelector('input[type="number"]');

oSoLuong.addEventListener("change", () => {
  capNhatSoLuong(item.id, oSoLuong.value, oSoLuong, item.so_luong);
});

// Xử lý khi nhấn nút xóa món
const nutXoa = article.querySelector(".cart-remove");

nutXoa.addEventListener("click", () => {
  xoaMon(item.id, nutXoa);
});
    vung.appendChild(article);
  });
}

// 3. Cập nhật số lượng món trong giỏ hàng
async function capNhatSoLuong(id, giaTri, oSoLuong, soLuongCu) {
  const oLoi = document.getElementById("loi-gio-hang");
  const oOk = document.getElementById("thong-bao-gio-hang");

  anLoi(oLoi);
  anLoi(oOk);

  const soLuong = Number(giaTri);

  // Kiểm tra số lượng hợp lệ
  if (!Number.isInteger(soLuong) ||
      soLuong < 1 || soLuong > 20) {
    hienThiLoi(oLoi, "Số lượng phải từ 1 đến 20.");
    oSoLuong.value = soLuongCu;
    return;
  }

  oSoLuong.disabled = true;

  const ketQua = await goiApi(
    "PUT",
    "/api/gio-hang/" + id,
    { so_luong: soLuong }
  );

  oSoLuong.disabled = false;

  if (!ketQua.success) {
    hienThiLoi(oLoi, ketQua.message);
    oSoLuong.value = soLuongCu;
    return;
  }

  await taiGioHang();

  oOk.textContent = ketQua.message;
  oOk.hidden = false;
}

// 4. Xóa món khỏi giỏ hàng
async function xoaMon(id, nutXoa) {
  if (!confirm("Bạn có muốn xóa món này khỏi giỏ hàng không?")) {
    return;
  }

  const oLoi = document.getElementById("loi-gio-hang");
  const oOk = document.getElementById("thong-bao-gio-hang");

  anLoi(oLoi);
  anLoi(oOk);

  nutXoa.disabled = true;

  const ketQua = await goiApi(
    "DELETE",
    "/api/gio-hang/" + id
  );

  nutXoa.disabled = false;

  if (!ketQua.success) {
    hienThiLoi(oLoi, ketQua.message);
    return;
  }

  await taiGioHang();

  oOk.textContent = ketQua.message;
  oOk.hidden = false;
}


// 5. Kiểm tra điều kiện đặt hàng
function capNhatNutDatHang(soMon) {
  const nutDatHang = document.getElementById("nut-dat-hang");

  if (soMon === 0) {
    nutDatHang.setAttribute("aria-disabled", "true");
    nutDatHang.removeAttribute("href");

    nutDatHang.onclick = (event) => {
      event.preventDefault();
    };
  } else {
    nutDatHang.removeAttribute("aria-disabled");
    nutDatHang.setAttribute("href", "dat-hang.html");

    nutDatHang.onclick = null;
  }
}
