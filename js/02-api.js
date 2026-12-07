// Lớp gọi API. Đổi DUNG_GIA_LAP thành false khi Trinh làm xong PHP.
const CAU_HINH = {
  DUNG_GIA_LAP: true,
};

// Hàm duy nhất mọi trang dùng để gọi máy chủ.
// Luôn trả về: { success, message, data } hoặc { success:false, message, errors }
async function goiApi(phuongThuc, duongDan, duLieu = null) {
  try {
    if (CAU_HINH.DUNG_GIA_LAP) {
      return await giaLapApi(phuongThuc, duongDan, duLieu);
    }

    const tokenTag = document.querySelector('meta[name="csrf-token"]');
    const phanHoi = await fetch(duongDan, {
      method: phuongThuc,
      credentials: "same-origin",
      headers: {
        "Accept": "application/json",
        "Content-Type": "application/json",
        ...(tokenTag ? { "X-CSRF-TOKEN": tokenTag.content } : {}),
      },
      body: duLieu ? JSON.stringify(duLieu) : null,
    });

    // 401, 403, 404, 419, 422, 500 vẫn trả về JSON theo quy ước nhóm
    return await phanHoi.json();
  } catch (loi) {
    return {
      success: false,
      message: "Không kết nối được máy chủ. Vui lòng thử lại.",
      errors: {},
    };
  }
}

// ---- Phần giả lập: đọc file JSON trong thư mục data/ ----
async function docJson(tep) {
  const phanHoi = await fetch(new URL("data/" + tep, document.baseURI));
  if (!phanHoi.ok) throw new Error("HTTP " + phanHoi.status);
  const data = await phanHoi.json();
  if (tep === "mon-an.json" && Array.isArray(data)) return data.map(mon => ({...mon, gia: Number(mon.gia), nhom_tuy_chon: (mon.nhom_tuy_chon || []).map(n => ({...n, lua_chon: (n.lua_chon || n.tuy_chon || []).map(t => ({...t, gia_cong_them: Number(t.gia_cong_them ?? t.gia_them ?? 0)}))}))}));
  return data;
}

async function giaLapApi(phuongThuc, duongDan, duLieu) {
  if (phuongThuc === "GET" && duongDan === "/api/mon-an") {
    const ds = await docJson("mon-an.json");
    return { success: true, message: "OK", data: ds };
  }

  const khop = duongDan.match(/^\/api\/mon-an\/(\d+)$/);
    if (phuongThuc === "GET" && khop) {
    const ds = await docJson("mon-an.json");
    const mon = ds.find((m) => m.id === Number(khop[1]));
    if (!mon) {
      return { success: false, message: "Không tìm thấy món.", errors: {} };
    }
    return { success: true, message: "OK", data: mon };
  }
    if (phuongThuc === "POST" && duongDan === "/api/gio-hang") {
    const gio = JSON.parse(sessionStorage.getItem("gio_gia_lap") || "[]");
    gio.push({ id: Date.now(), ...duLieu });
    sessionStorage.setItem("gio_gia_lap", JSON.stringify(gio));
    return {
      success: true,
      message: "Đã thêm món vào giỏ hàng.",
      data: { so_mon: gio.length },
    };
  }

// ---- GET: Lấy danh sách giỏ hàng ----
if (phuongThuc === "GET" && duongDan === "/api/gio-hang") {
  const gio = JSON.parse(
    sessionStorage.getItem("gio_gia_lap") || "[]"
  );

  const dsMon = await docJson("mon-an.json");

  const danhSach = gio.map((item) => {
    const mon = dsMon.find((m) => m.id === item.mon_id);

    if (!mon) return null;

    const dsTuyChon = mon.nhom_tuy_chon.flatMap(
      (nhom) => nhom.lua_chon
    );

    const tuyChonDaChon = dsTuyChon.filter(
      (lc) => item.tuy_chon.includes(lc.id)
    );

    const giaThem = tuyChonDaChon.reduce(
      (tong, lc) => tong + lc.gia_cong_them, 0
    );

    const donGia = mon.gia + giaThem;

    return {
      ...item,
      ten: mon.ten,
      ma_mon: mon.ma_mon,
      hinh_anh: mon.hinh_anh,
      gia: mon.gia,
      ten_tuy_chon: tuyChonDaChon.map((lc) => lc.ten),
      don_gia: donGia,
      thanh_tien: donGia * item.so_luong,
    };
  }).filter(Boolean);

  const tongTien = danhSach.reduce(
    (tong, item) => tong + item.thanh_tien, 0
  );

  return {
    success: true,
    message: "OK",
    data: {
      danh_sach: danhSach,
      tong_tien: tongTien,
    },
  };
}

// ---- Tìm ID món trong giỏ hàng ----
const khopGio = duongDan.match(/^\/api\/gio-hang\/(\d+)$/);

// ---- PUT: Cập nhật số lượng ----
if (phuongThuc === "PUT" && khopGio) {
  const gio = JSON.parse(
    sessionStorage.getItem("gio_gia_lap") || "[]"
  );

  const item = gio.find(
    (m) => m.id === Number(khopGio[1])
  );

  if (!item) {
    return {
      success: false,
      message: "Không tìm thấy món trong giỏ hàng.",
      errors: {},
    };
  }

  const soLuong = Number(duLieu?.so_luong);

  if (!Number.isInteger(soLuong) ||
      soLuong < 1 || soLuong > 20) {
    return {
      success: false,
      message: "Số lượng phải từ 1 đến 20.",
      errors: {},
    };
  }

  item.so_luong = soLuong;

  sessionStorage.setItem(
    "gio_gia_lap", JSON.stringify(gio)
  );

  return {
    success: true,
    message: "Đã cập nhật số lượng.",
    data: item,
  };
}

// ---- DELETE: Xóa món khỏi giỏ hàng ----
if (phuongThuc === "DELETE" && khopGio) {
  const gio = JSON.parse(
    sessionStorage.getItem("gio_gia_lap") || "[]"
  );

  const id = Number(khopGio[1]);

  if (!gio.some((item) => item.id === id)) {
    return {
      success: false,
      message: "Không tìm thấy món trong giỏ hàng.",
      errors: {},
    };
  }

  const gioMoi = gio.filter(
    (item) => item.id !== id
  );

  sessionStorage.setItem(
    "gio_gia_lap", JSON.stringify(gioMoi)
  );

  return {
    success: true,
    message: "Đã xóa món khỏi giỏ hàng.",
    data: { so_mon: gioMoi.length },
  };
}

// ---- GET: Lấy danh sách đơn hàng nhà bếp ----
if (phuongThuc === "GET" && duongDan === "/api/bep/don-hang") {
  const ds = await docJson("don-hang.json");

  const trangThaiDaDoi = JSON.parse(
    localStorage.getItem("trang_thai_don_gia_lap") || "{}"
  );

  const danhSach = ds.map((don) => ({
    ...don,
    trang_thai: trangThaiDaDoi[don.id] || don.trang_thai,
  }));

  return {
    success: true,
    message: "OK",
    data: danhSach,
  };
}

// ---- GET: Chi tiết đơn hàng nhà bếp ----
const khopChiTietBep = duongDan.match(
  /^\/api\/bep\/don-hang\/(\d+)$/
);

if (phuongThuc === "GET" && khopChiTietBep) {
  const ds = await docJson("don-hang.json");

  const id = Number(khopChiTietBep[1]);

  const don = ds.find((d) => d.id === id);

  if (!don) {
    return {
      success: false,
      message: "Không tìm thấy đơn hàng.",
      errors: {},
    };
  }

  const trangThaiDaDoi = JSON.parse(
    localStorage.getItem("trang_thai_don_gia_lap") || "{}"
  );

  const lichSu = JSON.parse(
  localStorage.getItem("lich_su_don_gia_lap") || "{}"
);

return {
  success: true,
  message: "OK",
  data: {
    ...don,
    trang_thai: trangThaiDaDoi[id] || don.trang_thai,
    lich_su: lichSu[id] || [],
  },
};
}


// ---- PATCH: Cập nhật trạng thái đơn hàng ----
const khopBep = duongDan.match(
  /^\/api\/bep\/don-hang\/(\d+)\/trang-thai$/
);

if (phuongThuc === "PATCH" && khopBep) {
  const ds = await docJson("don-hang.json");
  const id = Number(khopBep[1]);

  const don = ds.find((d) => d.id === id);

  if (!don) {
    return {
      success: false,
      message: "Không tìm thấy đơn hàng.",
      errors: {},
    };
  }

  const trangThaiDaDoi = JSON.parse(
    localStorage.getItem("trang_thai_don_gia_lap") || "{}"
  );

  const hienTai = trangThaiDaDoi[id] || don.trang_thai;
  const trangThaiMoi = duLieu?.trang_thai;

  const quyTrinh = {
    moi: "dang_lam",
    dang_lam: "san_sang",
    san_sang: "da_nhan",
  };

  if (!quyTrinh[hienTai] ||
      quyTrinh[hienTai] !== trangThaiMoi) {
    return {
      success: false,
      message: "Không thể chuyển sang trạng thái này.",
      errors: {},
    };
  }

  trangThaiDaDoi[id] = trangThaiMoi;

  localStorage.setItem(
    "trang_thai_don_gia_lap",
    JSON.stringify(trangThaiDaDoi)
  );

// ---- Lưu lịch sử thay đổi trạng thái ----
const lichSu = JSON.parse(
  localStorage.getItem("lich_su_don_gia_lap") || "{}"
);

if (!Array.isArray(lichSu[id])) {
  lichSu[id] = [];
}

lichSu[id].push({
  trang_thai_cu: hienTai,
  trang_thai_moi: trangThaiMoi,
  thoi_gian: new Date().toISOString()
});

localStorage.setItem(
  "lich_su_don_gia_lap",
  JSON.stringify(lichSu)
);
// ---- GET: Chi tiết đơn hàng nhà bếp ----
  return {
  success: true,
  message: "Đã cập nhật trạng thái đơn hàng.",
  data: {
    ...don,
    trang_thai: trangThaiMoi,
    lich_su: lichSu[id] || [],
  },
};
}


// ---- GET: Danh sách đơn hàng của khách ----
if (
  phuongThuc === "GET" &&
  duongDan === "/api/don-hang-cua-toi"
) {
  const ds = await docJson("don-hang.json");

  const trangThaiDaDoi = JSON.parse(
    localStorage.getItem("trang_thai_don_gia_lap") || "{}"
  );

  const danhSach = ds.map((don) => ({
    ...don,
    trang_thai: trangThaiDaDoi[don.id] || don.trang_thai,
  }));

  return {
    success: true,
    message: "OK",
    data: danhSach,
  };
}

// ---- GET: Chi tiết đơn hàng của khách ----
const khopDonKhach = duongDan.match(
  /^\/api\/don-hang\/(\d+)$/
);

if (phuongThuc === "GET" && khopDonKhach) {
  const ds = await docJson("don-hang.json");

  const id = Number(khopDonKhach[1]);

  const don = ds.find((d) => d.id === id);

  if (!don) {
    return {
      success: false,
      message: "Không tìm thấy đơn hàng.",
      errors: {},
    };
  }

  const trangThaiDaDoi = JSON.parse(
    localStorage.getItem("trang_thai_don_gia_lap") || "{}"
  );

  return {
    success: true,
    message: "OK",
    data: {
      ...don,
      trang_thai: trangThaiDaDoi[id] || don.trang_thai,
    },
  };
}

    return {
      success: false,
      message: "Chưa có giả lập cho " + phuongThuc + " " + duongDan,
      errors: {},
    };
}
