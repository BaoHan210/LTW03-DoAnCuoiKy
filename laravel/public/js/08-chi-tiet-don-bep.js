
// Trang chi tiết đơn hàng nhà bếp

let idDonBep = null;
let donBepHienTai = null;

const QUY_TRINH_BEP = {
  moi: "dang_lam",
  dang_lam: "san_sang",
  san_sang: "da_nhan",
};

const NHAN_TRANG_THAI_BEP = {
  moi: ["Mới tiếp nhận", "status-new"],
  dang_lam: ["Đang chuẩn bị", "status-preparing"],
  san_sang: ["Sẵn sàng nhận món", "status-ready"],
  da_nhan: ["Đã nhận món", "status-ready"],
  da_huy: ["Đã hủy đơn", "status-cancelled"],
};

document.addEventListener(
  "DOMContentLoaded", khoiTaoChiTietBep
);

// 1. Khởi tạo trang
async function khoiTaoChiTietBep() {
  const thamSo = new URLSearchParams(
    window.location.search
  );

  idDonBep = Number(thamSo.get("id"));

  const oLoi = document.getElementById(
    "loi-tai-don-bep"
  );

  if (!Number.isInteger(idDonBep) || idDonBep <= 0) {
    hienThiLoi(oLoi, "ID đơn hàng không hợp lệ.");
    return;
  }

  document.getElementById("form-cap-nhat-bep")
    .addEventListener("submit", capNhatTrangThaiBep);

  await taiChiTietDonBep();
}

// 2. Lấy chi tiết đơn hàng
async function taiChiTietDonBep() {
  const oLoi = document.getElementById(
    "loi-tai-don-bep"
  );

  const theDon = document.getElementById(
    "the-chi-tiet-bep"
  );

  anLoi(oLoi);

  const ketQua = await goiApi(
    "GET",
    "/api/bep/don-hang/" + idDonBep
  );

  if (!ketQua.success) {
    theDon.hidden = true;
    hienThiLoi(oLoi, ketQua.message);
    return;
  }

  donBepHienTai = ketQua.data;

  veChiTietDonBep(donBepHienTai);

  theDon.hidden = false;
}

// 3. Hàm hiển thị nội dung theo ID
function ganNoiDungBep(id, noiDung) {
  document.getElementById(id).textContent =
    noiDung ?? "--";
}

// 4. Định dạng tiền khi có dữ liệu
function giaTienBep(gia) {
  if (gia === undefined || gia === null) {
    return "--";
  }

  return dinhDangGia(gia);
}

// 5. Hiển thị chi tiết đơn hàng
function veChiTietDonBep(don) {
  ganNoiDungBep(
    "bep-ma-don",
    "Đơn hàng " + don.ma_don
  );

  ganNoiDungBep(
    "bep-ngay-dat",
    "Ngày đặt: " + (don.ngay_dat || "--")
  );

  const nhan = NHAN_TRANG_THAI_BEP[don.trang_thai]
    || ["Chưa xác định", ""];

  const oTrangThai = document.getElementById(
    "bep-trang-thai-don"
  );

  oTrangThai.textContent = nhan[0];

  oTrangThai.className =
    "order-status status " + nhan[1];

  // Thông tin khách hàng
  ganNoiDungBep("bep-nguoi-nhan", don.nguoi_nhan);

  ganNoiDungBep(
    "bep-so-dien-thoai",
    don.so_dien_thoai || don.sdt
  );

  ganNoiDungBep(
    "bep-hinh-thuc-nhan",
    don.hinh_thuc_nhan
  );

  ganNoiDungBep("bep-dia-diem", don.dia_diem);
  ganNoiDungBep("bep-gio-nhan", don.gio_nhan);

  ganNoiDungBep(
    "bep-ghi-chu",
    don.ghi_chu || "Không có ghi chú."
  );

  // Danh sách món ăn
  veDanhSachMonBep(don.mon_an || []);

  // Tổng tiền
  const dsMon = don.mon_an || [];

  const coThanhTien = dsMon.every(
    mon => mon.thanh_tien != null
  );

  const tongTienMon = coThanhTien
    ? dsMon.reduce(
        (tong, mon) => tong + Number(mon.thanh_tien), 0
      )
    : null;

  ganNoiDungBep(
    "bep-tong-tien-mon",
    giaTienBep(tongTienMon)
  );

  ganNoiDungBep(
    "bep-phi-giao-hang",
    giaTienBep(don.phi_giao_hang)
  );

  ganNoiDungBep(
    "bep-tong-thanh-toan",
    giaTienBep(don.tong_tien)
  );

  // Thông tin thanh toán
  ganNoiDungBep(
    "bep-phuong-thuc-tt",
    don.thanh_toan?.phuong_thuc
  );

  const oThanhToan = document.getElementById(
    "bep-trang-thai-tt"
  );

  const tt = don.thanh_toan?.trang_thai;

  const daThanhToan =
    tt === "da_thanh_toan" ||
    tt === "Đã thanh toán";

  const chuaThanhToan =
    tt === "chua_thanh_toan" ||
    tt === "Chưa thanh toán";

  oThanhToan.textContent = daThanhToan
    ? "Đã thanh toán"
    : chuaThanhToan
      ? "Chưa thanh toán"
      : (tt || "Chưa có dữ liệu");

  oThanhToan.className = "status " +
    (daThanhToan ? "status-ready" : "status-new");

    // Cập nhật form chuyển trạng thái
  veFormTrangThaiBep(don.trang_thai);

  // Hiển thị lịch sử thay đổi trạng thái
  veLichSuDonBep(don.lich_su || []);
}

// 6. Hiển thị danh sách món ăn
function veDanhSachMonBep(danhSach) {
  const vung = document.getElementById("bep-ds-mon");

  vung.innerHTML = "";

  if (danhSach.length === 0) {
    vung.textContent = "Không có món ăn.";
    return;
  }

  danhSach.forEach((mon) => {
    const article = document.createElement("article");

    article.className = "ordered-item";

    const tuyChon = Array.isArray(mon.tuy_chon)
      ? mon.tuy_chon
      : [];

    article.innerHTML = `
      <div class="ordered-item-information">

        <h3>${thoatHtml(mon.ten)}</h3>

        <p>Số lượng: ${Number(mon.so_luong)}</p>

        <p class="ordered-item-price">
          Đơn giá: ${giaTienBep(mon.don_gia)}
        </p>

        <p>Ghi chú: ${thoatHtml(mon.ghi_chu || "Không có")}</p>
        <h4>Tùy chọn món ăn</h4>

        <ul>
          ${tuyChon.length
            ? tuyChon.map(tc =>
                `<li>${thoatHtml(tc)}</li>`
              ).join("")
            : "<li>Không có tùy chọn</li>"}
        </ul>

      </div>

      <p class="ordered-item-total">
        Thành tiền:
        <strong>
          ${giaTienBep(mon.thanh_tien)}
        </strong>
      </p>
    `;

    vung.appendChild(article);
  });
}

// 7. Chỉ cho phép chọn trạng thái kế tiếp
function veFormTrangThaiBep(trangThai) {
  const tiepTheo = QUY_TRINH_BEP[trangThai];

  const cacLuaChon = document.querySelectorAll(
    '#form-cap-nhat-bep input[name="order_status"]'
  );

  cacLuaChon.forEach((input) => {
    const duocChon = input.value === tiepTheo;

    input.disabled = !duocChon;

    input.checked = duocChon ||
      (!tiepTheo && input.value === trangThai);
  });

  document.getElementById(
    "nut-cap-nhat-bep"
  ).disabled = !tiepTheo;
}

// 8. Gửi yêu cầu cập nhật trạng thái
async function capNhatTrangThaiBep(event) {
  event.preventDefault();

  const oLoi = document.getElementById(
    "loi-chi-tiet-bep"
  );

  const oOk = document.getElementById(
    "thong-bao-chi-tiet-bep"
  );

  const nut = document.getElementById(
    "nut-cap-nhat-bep"
  );

  anLoi(oLoi);
  anLoi(oOk);

  if (!donBepHienTai) return;

  const luaChon = document.querySelector(
    '#form-cap-nhat-bep input[name="order_status"]:checked'
  );

  const trangThaiMoi = luaChon?.value;

  const tiepTheo =
    QUY_TRINH_BEP[donBepHienTai.trang_thai];

  if (trangThaiMoi === "da_nhan" && donBepHienTai.thanh_toan?.trang_thai !== "da_thanh_toan") {
    hienThiLoi(oLoi, "Cần xác nhận thanh toán trước khi giao món.");
    return;
  }

  if (!tiepTheo || trangThaiMoi !== tiepTheo) {
    hienThiLoi(
      oLoi,
      "Vui lòng chọn trạng thái kế tiếp hợp lệ."
    );
    return;
  }

  nut.disabled = true;

  const ketQua = await goiApi(
    "PATCH",
    "/api/bep/don-hang/" + idDonBep + "/trang-thai",
    { trang_thai: trangThaiMoi }
  );

  if (!ketQua.success) {
    hienThiLoi(oLoi, ketQua.message);
    await taiChiTietDonBep();
    return;
  }

  donBepHienTai = ketQua.data;

  veChiTietDonBep(donBepHienTai);

  oOk.textContent = ketQua.message;
  oOk.hidden = false;
}


// 9. Hiển thị lịch sử thay đổi trạng thái
function veLichSuDonBep(lichSu) {
  const vung = document.getElementById("bep-ds-lich-su");

  if (!vung) return;

  vung.innerHTML = "";

  if (!Array.isArray(lichSu) || lichSu.length === 0) {
    vung.textContent =
      "Chưa có lịch sử thay đổi trạng thái.";
    return;
  }

  lichSu.forEach((muc) => {
    const trangThaiCu =
      NHAN_TRANG_THAI_BEP[muc.trang_thai_cu]?.[0]
      || muc.trang_thai_cu;

    const trangThaiMoi =
      NHAN_TRANG_THAI_BEP[muc.trang_thai_moi]?.[0]
      || muc.trang_thai_moi;

    const thoiGian = new Date(
      muc.thoi_gian
    ).toLocaleString("vi-VN");

    const item = document.createElement("div");

    item.className = "order-history-item";

    item.innerHTML = `
      <strong>
        ${thoatHtml(trangThaiCu)}
        &rarr;
        ${thoatHtml(trangThaiMoi)}
      </strong>

      <p class="order-history-time">
        Thời gian: ${thoatHtml(thoiGian)}
      </p>
    `;

    vung.appendChild(item);
  });
}
