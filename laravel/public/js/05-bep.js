
// Trang quản lý đơn hàng nhà bếp

document.addEventListener("DOMContentLoaded", khoiTaoBep);

async function khoiTaoBep() {
  await taiDonHang();

  setInterval(async () => {
    const nutDangXuLy = document.querySelector(
      ".kitchen-order-card button:disabled"
    );

    if (!nutDangXuLy && (!document.hidden || ht08Am || ht08ThongBao)) {
      await taiDonHang();
    }
  }, 4000);
}

// 1. Lấy danh sách đơn hàng từ API
let dangTaiBepC4 = false;
const boNhoDonBep = new Map();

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

  const phienBan = Array.from(boNhoDonBep.values())
    .map(don => ({
      id: don.id,
      ma: don.phien_ban
    }));

  const ketQua = await goiApi(
    "POST",
    "/api/bep/don-hang/polling",
    { phien_ban: phienBan }
  );

  if (!ketQua.success) {
    if ([401, 403].includes(ketQua.status)) {
      boNhoDonBep.clear();
      ht08DatLai();
      veBangDonHang([]);
    }

    hienThiLoi(oLoi, ketQua.message);
    return;
  }

  if (
    !Array.isArray(ketQua.data) ||
    !Array.isArray(ketQua.id_can_xoa) ||
    !Number.isInteger(ketQua.tong_don) ||
    !ketQua.data.every(don =>
      Number.isSafeInteger(don.id) &&
      /^[a-f0-9]{64}$/.test(don.phien_ban || "") &&
      ["moi", "dang_lam", "san_sang"].includes(don.trang_thai)
    ) ||
    !ketQua.id_can_xoa.every(id =>
      Number.isSafeInteger(id) && id > 0
    )
  ) {
    throw new Error("Phan hoi polling khong hop le");
  }

  const capNhat = new Map(boNhoDonBep);

  ketQua.id_can_xoa.forEach(id => capNhat.delete(id));
  ketQua.data.forEach(don => capNhat.set(don.id, don));

  if (capNhat.size !== ketQua.tong_don) {
    boNhoDonBep.clear();
    ht08DatLai();
    throw new Error("Can dong bo lai danh sach");
  }

  anLoi(oLoi);

  const coThayDoi =
    ketQua.data.length > 0 ||
    ketQua.id_can_xoa.length > 0;

  const ds = Array.from(capNhat.values())
    .sort((a, b) => String(a.gio_nhan).localeCompare(String(b.gio_nhan)) || a.id - b.id);

  if (
    coThayDoi ||
    !document.getElementById("lan-cap-nhat")
      .dataset.daKhoiTao
  ) {
    veBangDonHang(ds);
  }

  boNhoDonBep.clear();

  capNhat.forEach((don, id) =>
    boNhoDonBep.set(id, don)
  );

  const oCapNhat = document.getElementById("lan-cap-nhat");

  ht08KiemTraDonMoi(ds);
  oCapNhat.dataset.daKhoiTao = "true";

  oCapNhat.textContent =
    "Cập nhật lần cuối: " +
    new Date().toLocaleTimeString("vi-VN") +
    " | Đơn thay đổi: " +
    ketQua.data.length +
    " | Đơn rời bảng: " +
    ketQua.id_can_xoa.length;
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


// HT08 - Am bao va Notification API
let ht08Am = false;
let ht08ThongBao = false;
let ht08Audio = null;
let ht08KhoiTao = false;

const ht08DaThay = new Set();

function ht08DatLai() {
    ht08KhoiTao = false;
    ht08DaThay.clear();
    delete document.getElementById(
        'lan-cap-nhat'
    ).dataset.daKhoiTao;
}

function ht08PhatAm() {
    if (!ht08Am || ht08Audio?.state !== 'running') return;

    const t = ht08Audio.currentTime;

    [660, 880].forEach((hz, i) => {
        const o = ht08Audio.createOscillator();
        const g = ht08Audio.createGain();

        const start = t + i * 0.19;

        o.frequency.value = hz;

        g.gain.setValueAtTime(0.06, start);
        g.gain.exponentialRampToValueAtTime(
            0.001, start + 0.16
        );

        o.connect(g);
        g.connect(ht08Audio.destination);

        o.start(start);
        o.stop(start + 0.17);

        o.onended = () => {
            o.disconnect();
            g.disconnect();
        };
    });
}

function ht08KiemTraDonMoi(ds) {
    const moi = ht08KhoiTao
        ? ds.filter(d =>
            d.trang_thai === 'moi'
            && !ht08DaThay.has(d.id)
        )
        : [];

    ds.forEach(d => ht08DaThay.add(d.id));

    ht08KhoiTao = true;

    if (!moi.length) return;

    const text =
        'Có ' + moi.length + ' đơn hàng mới cần tiếp nhận.';

    document.getElementById(
        'ht08-don-moi'
    ).textContent = text;

    try {
        ht08PhatAm();
    } catch (_) {}

    try {
        if (
            ht08ThongBao
            && window.Notification?.permission === 'granted'
        ) {
            new Notification(
                'CampusBite - Nhà bếp',
                {body: text, silent: true}
            );
        }
    } catch (_) {
        document.getElementById(
            'ht08-tt-thong-bao'
        ).textContent =
            'Không hiển thị được thông báo hệ thống.';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const am = document.getElementById('ht08-am');
    const tb = document.getElementById('ht08-thong-bao');
    const ttAm = document.getElementById('ht08-tt-am');
    const ttTb = document.getElementById('ht08-tt-thong-bao');

    am.addEventListener('click', async () => {
        am.disabled = true;

        try {
            if (ht08Am) {
                ht08Am = false;
            } else {
                const A = window.AudioContext
                    || window.webkitAudioContext;

                if (!A) throw new Error(
                    'Trình duyệt không hỗ trợ âm báo.'
                );

                ht08Audio ||= new A();

                await ht08Audio.resume();

                ht08Am = ht08Audio.state === 'running';

                if (!ht08Am) throw new Error(
                    'Chưa thể bật âm báo.'
                );

                ht08PhatAm();
            }

            ttAm.textContent = ht08Am
                ? 'Âm báo đã bật.'
                : 'Âm báo đã tắt.';

        } catch (e) {
            ht08Am = false;
            ttAm.textContent =
                e.message || 'Không bật được âm báo.';
        } finally {
            am.textContent = ht08Am
                ? 'Tắt âm báo'
                : 'Bật âm báo';

            am.disabled = false;
        }
    });

    tb.addEventListener('click', async () => {
        tb.disabled = true;

        try {
            if (ht08ThongBao) {
                ht08ThongBao = false;
                ttTb.textContent = 'Thông báo đã tắt.';

            } else if (
                !window.isSecureContext
                || !window.Notification
            ) {
                ttTb.textContent =
                    'Trình duyệt không hỗ trợ thông báo tại địa chỉ này.';

            } else {
                const p = Notification.permission === 'default'
                    ? await Notification.requestPermission()
                    : Notification.permission;

                ht08ThongBao = p === 'granted';

                ttTb.textContent = ht08ThongBao
                    ? 'Thông báo đã bật.'
                    : 'Chưa được cấp quyền thông báo.';
            }

        } catch (_) {
            ht08ThongBao = false;
            ttTb.textContent = 'Không bật được thông báo.';
        } finally {
            tb.textContent = ht08ThongBao
                ? 'Tắt thông báo'
                : 'Bật thông báo';

            tb.disabled = false;
        }
    });

    document.addEventListener('visibilitychange', () => {
        if (
            !document.hidden
            && !document.querySelector(
                '.kitchen-order-card button:disabled'
            )
        ) {
            taiDonHang();
        }
    });
});
