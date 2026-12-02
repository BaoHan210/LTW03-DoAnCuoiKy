
// Trang thông tin đặt hàng

let gioHangDatHang = [];

document.addEventListener("DOMContentLoaded", khoiTaoDatHang);

// 1. Khởi tạo trang đặt hàng
async function khoiTaoDatHang() {
  const form = document.getElementById("form-dat-hang");

  form.addEventListener("submit", xuLyDatHang);

  await taiTomTatDonHang();
}

// 2. Lấy dữ liệu từ giỏ hàng
async function taiTomTatDonHang() {
  const oLoi = document.getElementById("loi-dat-hang");
  const nut = document.getElementById("nut-xac-nhan-dat-hang");

  anLoi(oLoi);

  nut.disabled = true;
  gioHangDatHang = [];

  const ketQua = await goiApi("GET", "/api/gio-hang");

  if (!ketQua.success) {
    veTomTatDonHang([], 0);
    hienThiLoi(oLoi, ketQua.message);
    return;
  }

  gioHangDatHang = ketQua.data.danh_sach;

  veTomTatDonHang(
    gioHangDatHang,
    ketQua.data.tong_tien
  );

  if (gioHangDatHang.length === 0) {
    hienThiLoi(
      oLoi,
      "Giỏ hàng đang trống. Vui lòng chọn món trước."
    );
    return;
  }

  nut.disabled = false;
}

// 3. Hiển thị bảng tóm tắt đơn hàng
function veTomTatDonHang(danhSach, tongTien) {
  const dsMon = document.getElementById("ds-mon-dat-hang");

  if (danhSach.length === 0) {
    dsMon.innerHTML = `
      <tr>
        <td colspan="4">Giỏ hàng đang trống.</td>
      </tr>
    `;
  } else {
    dsMon.innerHTML = danhSach.map((mon) => `
      <tr>
        <td>
          ${thoatHtml(mon.ten)}
          <p>${thoatHtml(mon.ten_tuy_chon.join(", "))}</p>
        </td>

        <td>${Number(mon.so_luong)}</td>

        <td>${dinhDangGia(mon.don_gia)}</td>

        <td>${dinhDangGia(mon.thanh_tien)}</td>
      </tr>
    `).join("");
  }

  document.getElementById(
    "tong-tien-dat-hang"
  ).textContent = dinhDangGia(tongTien);
}

// 4. Kiểm tra trước khi đặt hàng
async function xuLyDatHang(event) {
  event.preventDefault();

  const oLoi = document.getElementById("loi-dat-hang");
  const oOk = document.getElementById("thong-bao-dat-hang");

  anLoi(oLoi);
  anLoi(oOk);

  await taiTomTatDonHang();

  if (gioHangDatHang.length === 0) {
    return;
  }

  oOk.textContent =
    "Thông tin hợp lệ ở giao diện. " +
    "Chức năng tạo đơn hàng thực tế sẽ được kết nối với Laravel.";

  oOk.hidden = false;
}
