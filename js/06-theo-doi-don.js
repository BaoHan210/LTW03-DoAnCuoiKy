
// Trang theo dõi đơn hàng của khách hàng

let idDonDangTheoDoi = null;

document.addEventListener("DOMContentLoaded", khoiTaoTheoDoi);

// 1. Khởi tạo trang theo dõi

function khoiTaoTheoDoi() {
  const form = document.getElementById("form-tra-cuu");

  form.addEventListener("submit", traCuuDonHang);

  // Tự động cập nhật đơn hàng sau mỗi 4 giây
  setInterval(capNhatDonHang, 4000);
}


// 2. Xử lý tra cứu đơn hàng
async function traCuuDonHang(event) {
  event.preventDefault();

  const oLoi = document.getElementById("loi-tra-cuu");
  const oOk = document.getElementById("thong-bao-tra-cuu");
  const theDon = document.getElementById("the-don-hang");

  anLoi(oLoi);
  anLoi(oOk);

  theDon.hidden = true;
  idDonDangTheoDoi = null;

  const maDon = document.getElementById("order-code")
    .value.trim().toUpperCase();

  const soDienThoai = document.getElementById("tracking-phone")
    .value.trim();

  // Kiểm tra dữ liệu nhập
  if (!maDon || !/^0[0-9]{9}$/.test(soDienThoai)) {
    hienThiLoi(oLoi, "Vui lòng nhập thông tin hợp lệ.");
    return;
  }

  const nutTraCuu = event.currentTarget.querySelector(
    'button[type="submit"]'
  );

  nutTraCuu.disabled = true;

  // Gọi API lấy danh sách đơn hàng
  const ketQua = await goiApi(
    "GET",
    "/api/don-hang-cua-toi"
  );

  nutTraCuu.disabled = false;

  if (!ketQua.success) {
    hienThiLoi(oLoi, ketQua.message);
    return;
  }

  // Tìm đơn hàng khớp mã đơn và số điện thoại
  const don = ketQua.data.find(
    (d) => d.ma_don === maDon &&
           d.so_dien_thoai === soDienThoai
  );

  if (!don) {
    hienThiLoi(
      oLoi,
      "Không tìm thấy đơn hàng. Vui lòng kiểm tra lại thông tin."
    );
    return;
  }

  idDonDangTheoDoi = don.id;

  oOk.textContent = "Tra cứu đơn hàng thành công.";
  oOk.hidden = false;

  document.getElementById("ma-don-hang").textContent =
    "Đơn hàng " + don.ma_don;

  veThongTinDonHang(don);
  
  theDon.hidden = false;
}


// 3. Hiển thị thông tin chi tiết đơn hàng
function veThongTinDonHang(don) {
  document.getElementById("ma-don-hang").textContent =
    "Đơn hàng " + don.ma_don;

  document.getElementById("ngay-dat").textContent =
    "Ngày đặt: " + don.ngay_dat;

  // Thông tin nhận món
  document.getElementById("nguoi-nhan").textContent =
    don.nguoi_nhan;

  document.getElementById("hinh-thuc-nhan").textContent =
    don.hinh_thuc_nhan;

  document.getElementById("dia-diem-nhan").textContent =
    don.dia_diem;

  document.getElementById("gio-nhan").textContent =
    don.gio_nhan;

  // Danh sách món ăn
  const dsMon = document.getElementById("ds-mon-don");

  dsMon.innerHTML = don.mon_an.map((mon) => `
    <tr>
      <td>
        ${thoatHtml(mon.ten)}
        <p>${thoatHtml(mon.tuy_chon.join(", "))}</p>
      </td>

      <td>${Number(mon.so_luong)}</td>

      <td>${dinhDangGia(mon.thanh_tien)}</td>
    </tr>
  `).join("");

  // Tổng tiền
  document.getElementById("tong-tien-don").textContent =
    dinhDangGia(don.tong_tien);

  // Thông tin thanh toán
  document.getElementById(
    "phuong-thuc-thanh-toan"
  ).textContent = don.thanh_toan.phuong_thuc;

  const oThanhToan = document.getElementById(
    "trang-thai-thanh-toan"
  );

  const daThanhToan =
    don.thanh_toan.trang_thai === "da_thanh_toan";

  oThanhToan.textContent = daThanhToan
    ? "Đã thanh toán"
    : "Chưa thanh toán";

  oThanhToan.className = daThanhToan
    ? "status status-ready"
    : "status status-new";

  document.getElementById(
    "so-tien-thanh-toan"
  ).textContent = dinhDangGia(don.thanh_toan.so_tien);

  // Hiển thị tiến trình xử lý
  veTienTrinhDon(don.trang_thai);

  // Thời gian cập nhật
  document.getElementById("lan-cap-nhat-don").textContent =
    "Cập nhật lần cuối: " +
    new Date().toLocaleTimeString("vi-VN");
}


// 4. Hiển thị tiến trình xử lý đơn hàng
function veTienTrinhDon(trangThai) {
  const tenTrangThai = {
    moi: "Đã tiếp nhận",
    dang_lam: "Đang chuẩn bị",
    san_sang: "Sẵn sàng nhận món",
    da_nhan: "Đã nhận món",
    da_huy: "Đã hủy đơn",
  };

  const lopTrangThai = {
    moi: "status-new",
    dang_lam: "status-preparing",
    san_sang: "status-ready",
    da_nhan: "status-ready",
    da_huy: "status-cancelled",
  };

  const oTrangThai = document.getElementById(
    "trang-thai-don"
  );

  oTrangThai.textContent =
    tenTrangThai[trangThai] || "Không xác định";

  oTrangThai.className =
    "order-status status " +
    (lopTrangThai[trangThai] || "");

  // Thứ tự các trạng thái
  const cacTrangThai = [
    "moi",
    "dang_lam",
    "san_sang",
    "da_nhan",
  ];

  const viTri = cacTrangThai.indexOf(trangThai);

  const cacBuoc = document.querySelectorAll(
    "#tien-trinh-don .progress-item"
  );

  cacBuoc.forEach((buoc, index) => {
    buoc.classList.remove("completed", "current");
    buoc.removeAttribute("aria-current");

    if (index < viTri || trangThai === "da_nhan") {
      buoc.classList.add("completed");
    } else if (index === viTri) {
      buoc.classList.add("current");
      buoc.setAttribute("aria-current", "step");
    }
  });
}


// 5. Polling tự động cập nhật đơn hàng
let dangCapNhatDon = false;

async function capNhatDonHang() {
  // Chưa tra cứu hoặc đang cập nhật thì không gọi API
  if (idDonDangTheoDoi === null || dangCapNhatDon) {
    return;
  }

  const id = idDonDangTheoDoi;
  const oLoi = document.getElementById("loi-tra-cuu");

  dangCapNhatDon = true;

  try {
    const ketQua = await goiApi(
      "GET",
      "/api/don-hang/" + id
    );

    // Bỏ qua kết quả nếu khách đã chuyển sang đơn khác
    if (idDonDangTheoDoi !== id) {
      return;
    }

    if (!ketQua.success) {
      hienThiLoi(oLoi, ketQua.message);
      return;
    }

    anLoi(oLoi);

    // Cập nhật giao diện bằng dữ liệu mới nhất
    veThongTinDonHang(ketQua.data);

  } catch (loi) {
    if (idDonDangTheoDoi === id) {
      hienThiLoi(oLoi, "Không thể cập nhật đơn hàng.");
    }
    console.error(loi);
  } finally {
    dangCapNhatDon = false;
  }
}
