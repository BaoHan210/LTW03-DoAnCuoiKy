// Trang theo dõi đơn hàng của khách hàng

let idDonDangTheoDoi = null;
let khachTheoDoi = null;

document.addEventListener("DOMContentLoaded", khoiTaoTheoDoi);


// 1. Khởi tạo trang theo dõi
async function khoiTaoTheoDoi() {
  const u = await goiApi("GET", "/api/nguoi-dung");

  if (!u.success) {
    hienThiLoi(
      document.getElementById("loi-tra-cuu"),
      "Vui lòng đăng nhập để theo dõi đơn hàng."
    );
    return;
  }

  khachTheoDoi = u.data;

  const huy = document.createElement("button");
  huy.type = "button";
  huy.id = "nut-huy-c5";
  huy.className = "button button-secondary";
  huy.textContent = "Hủy đơn";
  huy.hidden = true;

  document.getElementById("the-don-hang").appendChild(huy);

  huy.addEventListener("click", async () => {
    if (
      idDonDangTheoDoi === null ||
      !confirm("Bạn muốn hủy đơn này?")
    ) return;

    huy.disabled = true;

    const k = await goiApi(
      "POST",
      "/api/don-hang/" + idDonDangTheoDoi + "/huy",
      {}
    );

    huy.disabled = false;

    if (k.success) {
      veThongTinDonHang(chuanHoaDon(k.data));
      await taiDanhSachDonHang();
    } else {
      hienThiLoi(
        document.getElementById("loi-tra-cuu"),
        loiC5(k)
      );
    }
  });

  await taiDanhSachDonHang();

  // Tự động cập nhật đơn hàng sau mỗi 4 giây
  setInterval(capNhatDonHang, 4000);
}


// 2. Tải danh sách đơn hàng của khách hàng
async function taiDanhSachDonHang() {
  const oLoi = document.getElementById("loi-tra-cuu");
  const oOk = document.getElementById("thong-bao-tra-cuu");
  const danhSach = document.getElementById("danh-sach-don-hang");

  anLoi(oLoi);
  danhSach.replaceChildren();

  const ketQua = await goiApi("GET", "/api/don-hang-cua-toi");

  if (!ketQua.success) {
    hienThiLoi(oLoi, loiC5(ketQua));
    return;
  }

  if (!ketQua.data || ketQua.data.length === 0) {
    danhSach.textContent = "Bạn chưa có đơn hàng nào.";
    document.getElementById("the-don-hang").hidden = true;
    idDonDangTheoDoi = null;
    return;
  }

  ketQua.data.forEach((don) => {
    const nut = document.createElement("button");
    nut.type = "button";
    nut.className = "order-list-button";

    const ma = document.createElement("strong");
    ma.textContent = "Đơn hàng " + don.ma_don;

    const ngay = document.createElement("span");
    ngay.textContent = "Ngày đặt: " +
      new Date(don.created_at).toLocaleString("vi-VN");

    const tongTien = document.createElement("span");
    tongTien.textContent = "Tổng tiền: " +
      Number(don.tong_tien).toLocaleString("vi-VN") + " đ";

    const trangThai = document.createElement("span");
    trangThai.textContent = "Trạng thái: " + don.trang_thai;

    nut.append(ma, ngay, tongTien, trangThai);

    nut.addEventListener("click", () => {
      xemChiTietDonHang(don.id);
    });

    danhSach.appendChild(nut);
  });

  // Hỗ trợ mở đơn hàng từ đường dẫn có mã đơn
  const maDon = new URLSearchParams(location.search).get("ma_don");

  if (maDon) {
    const donCanMo = ketQua.data.find(
      (don) => don.ma_don === maDon
    );

    if (donCanMo) {
      await xemChiTietDonHang(donCanMo.id);
    }
  }
}


// 3. Xem chi tiết một đơn hàng
async function xemChiTietDonHang(id) {
  const oLoi = document.getElementById("loi-tra-cuu");
  const oOk = document.getElementById("thong-bao-tra-cuu");
  const theDon = document.getElementById("the-don-hang");

  anLoi(oLoi);
  anLoi(oOk);

  const chiTiet = await goiApi(
    "GET",
    "/api/don-hang/" + id
  );

  if (!chiTiet.success) {
    hienThiLoi(oLoi, loiC5(chiTiet));
    return;
  }

  idDonDangTheoDoi = id;

  document.getElementById("ma-don-hang").textContent =
    "Đơn hàng " + chiTiet.data.ma_don;

  veThongTinDonHang(chuanHoaDon(chiTiet.data));

  theDon.hidden = false;

  oOk.textContent = "Đã tải thông tin đơn hàng.";
  oOk.hidden = false;
}

// 3. Hiển thị thông tin chi tiết đơn hàng
function chuanHoaDon(d) {
  const s=d.suat_nhan || {};
  return {...d, ngay_dat:new Date(d.created_at).toLocaleString('vi-VN'), nguoi_nhan:khachTheoDoi?.ho_ten || '',
    hinh_thuc_nhan:d.hinh_thuc_nhan==='tai_quay'?'Nhận tại quầy':'Giao trong khuôn viên',dia_diem:d.vi_tri_giao || 'Quầy nhận món',
    gio_nhan:`${s.ngay_nhan || ''} ${s.gio_bat_dau || ''} – ${s.gio_ket_thuc || ''}`,
    mon_an:(d.chi_tiet_don || []).map(m=>({ten:m.ten_mon,so_luong:m.so_luong,thanh_tien:m.thanh_tien,tuy_chon:(m.chi_tiet_tuy_chon || []).map(t=>t.ten_tuy_chon)})),
    thanh_toan:{phuong_thuc:d.phuong_thuc_thanh_toan==='tien_mat'?'Tiền mặt':'MoMo',trang_thai:d.trang_thai_thanh_toan,so_tien:d.tong_tien}};
}
function veThongTinDonHang(don) {
  const huy=document.getElementById('nut-huy-c5'); if(huy)huy.hidden=!(don.trang_thai==='moi'&&don.phuong_thuc_thanh_toan==='tien_mat'&&don.trang_thai_thanh_toan==='chua_thanh_toan');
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
    veThongTinDonHang(chuanHoaDon(ketQua.data));

  } catch (loi) {
    if (idDonDangTheoDoi === id) {
      hienThiLoi(oLoi, "Không thể cập nhật đơn hàng.");
    }
    console.error(loi);
  } finally {
    dangCapNhatDon = false;
  }
}
