
// Trang quản lý đơn hàng nhà bếp

document.addEventListener("DOMContentLoaded", khoiTaoBep);

async function khoiTaoBep() {
  await taiDonHang();

  setInterval(async () => {
    const nutDangXuLy = document.querySelector(
      ".kitchen-order-card button:disabled"
    );

    if (!nutDangXuLy && !document.hidden) {
      await taiDonHang();
    }
  }, 4000);
}

// 1. Lấy danh sách đơn hàng từ API
let dangTaiBepC4 = false;

async function taiDonHang() {
    if (dangTaiBepC4) return;
    dangTaiBepC4 = true;

    try {
        await taiDuLieuBepC4();
    } catch {
        hienThiLoi(
            document.getElementById("loi-bep"),
            "Không thể tải đơn hàng. Hệ thống sẽ thử lại."
        );
    } finally {
        dangTaiBepC4 = false;
    }
}

async function taiDuLieuBepC4() {
  const oLoi = document.getElementById("loi-bep");

  const ketQua = await goiApi("GET", "/api/bep/don-hang");

  if (!ketQua.success) {
    hienThiLoi(oLoi, ketQua.message);
    return;
  }

  anLoi(oLoi);

  veBangDonHang(ketQua.data);

  document.getElementById("lan-cap-nhat").textContent =
    "Cập nhật lần cuối: " +
    new Date().toLocaleTimeString("vi-VN");
}

// 2. Phân loại đơn hàng theo trạng thái
function veBangDonHang(ds) {
  const donMoi = ds.filter(
    (don) => don.trang_thai === "moi"
  );

  const donDangLam = ds.filter(
    (don) => don.trang_thai === "dang_lam"
  );

  const donSanSang = ds.filter(
    (don) => don.trang_thai === "san_sang"
  );

  // Cập nhật số lượng đơn
  document.getElementById("dem-moi").textContent =
    donMoi.length;

  document.getElementById("dem-dang-lam").textContent =
    donDangLam.length;

  document.getElementById("dem-san-sang").textContent =
    donSanSang.length;

  // Hiển thị đơn vào từng cột
  veCotDon("ds-don-moi", donMoi);
  veCotDon("ds-don-dang-lam", donDangLam);
  veCotDon("ds-don-san-sang", donSanSang);
}

// 3. Hiển thị đơn hàng trong từng cột
function veCotDon(idVung, danhSach) {
  const vung = document.getElementById(idVung);
  vung.innerHTML = "";

  if (danhSach.length === 0) {
    vung.textContent = "Không có đơn hàng.";
    return;
  }

  const tenTrangThai = {
    moi: "Mới",
    dang_lam: "Đang làm",
    san_sang: "Sẵn sàng",
  };

  const lopTrangThai = {
    moi: "status-new",
    dang_lam: "status-preparing",
    san_sang: "status-ready",
  };

  danhSach.forEach((don) => {
    const article = document.createElement("article");
    article.className = "kitchen-order-card";

    const dsMon = don.mon_an.map((mon) => `
      <li>
        ${thoatHtml(mon.ten)} x ${Number(mon.so_luong)}
        <p>${thoatHtml((mon.tuy_chon || []).join(", "))}</p>
        <p>${thoatHtml(mon.ghi_chu || "")}</p>
      </li>
    `).join("");

    article.innerHTML = `
      <header>
        <h4>Đơn ${thoatHtml(don.ma_don)}</h4>

        <p class="order-status status ${lopTrangThai[don.trang_thai]}">
          ${tenTrangThai[don.trang_thai]}
        </p>
      </header>

      <p class="kitchen-pickup-time">
        <strong>Giờ nhận:</strong>
        ${thoatHtml(don.gio_nhan)}
      </p>

      <p>
        <strong>Hình thức:</strong>
        ${thoatHtml(don.hinh_thuc_nhan)}
      </p>

      <p><strong>Thanh toán:</strong> ${don.thanh_toan?.trang_thai === "da_thanh_toan" ? "Đã thanh toán" : "Chưa thanh toán"}</p>
      <ul class="kitchen-item-list">
        ${dsMon}  
      </ul>

      <p class="kitchen-order-note">
        <strong>Ghi chú:</strong>
        ${thoatHtml(don.ghi_chu || "Không có")}
      </p>
    `;

// Xác định trạng thái tiếp theo
const trangThaiTiep = {
  moi: "dang_lam",
  dang_lam: "san_sang",
  san_sang: "da_nhan",
};

const tenNut = {
  moi: "Tiếp nhận đơn",
  dang_lam: "Hoàn thành món",
  san_sang: "Xác nhận đã nhận",
};

const nut = document.createElement("button");

nut.type = "button";
nut.className = "button button-primary";
nut.textContent = tenNut[don.trang_thai];

nut.addEventListener("click", () => {
  if (don.trang_thai === "san_sang" && don.thanh_toan?.trang_thai !== "da_thanh_toan") {
    thongBaoThe.textContent = "Cần xác nhận thanh toán trong Xem chi tiết trước khi giao món.";
    return;
  }
  capNhatTrangThai(
    don.id,
    trangThaiTiep[don.trang_thai],
    nut
  );
});

const thongBaoThe = document.createElement("p");
thongBaoThe.setAttribute("role", "status");
if (don.trang_thai === "san_sang" && don.thanh_toan?.trang_thai !== "da_thanh_toan") {
  thongBaoThe.textContent = "Cần xác nhận thu tiền trong Xem chi tiết trước khi giao món.";
}
article.append(nut, thongBaoThe);


// Tạo nút xem chi tiết đơn hàng
const nutChiTiet = document.createElement("a");

nutChiTiet.href =
  "chi-tiet-don-bep.html?id=" + encodeURIComponent(don.id);

nutChiTiet.className = "button button-secondary";

nutChiTiet.textContent = "Xem chi tiết";

nutChiTiet.classList.add("c4-bep-chi-tiet");


article.appendChild(nutChiTiet);

    vung.appendChild(article);
  });
}

// 4. Cập nhật trạng thái đơn hàng
async function capNhatTrangThai(id, trangThai, nut) {
  const oLoi = document.getElementById("loi-bep");
  const oOk = document.getElementById("thong-bao-bep");

  anLoi(oLoi);
  anLoi(oOk);

  if (dangTaiBepC4 || document.querySelector(".kitchen-order-card button:disabled")) return;
  nut.disabled = true;

  const ketQua = await goiApi(
    "PATCH",
    "/api/bep/don-hang/" + id + "/trang-thai",
    { trang_thai: trangThai }
  );

  nut.disabled = false;

  if (!ketQua.success) {
    hienThiLoi(oLoi, ketQua.message);
    return;
  }

  await taiDonHang();

  oOk.textContent = ketQua.message;
  oOk.hidden = false;
}
