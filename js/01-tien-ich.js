// Hàm dùng chung cho mọi trang

// 31000 -> "31.000 đồng"
function dinhDangGia(so) {
  return Number(so).toLocaleString("vi-VN") + " đồng";
}

// Chống XSS: luôn dùng hàm này khi chèn dữ liệu vào innerHTML
function thoatHtml(chuoi) {
  const div = document.createElement("div");
  div.textContent = chuoi ?? "";
  return div.innerHTML;
}

// Hiển thị thông báo lỗi vào một phần tử
function hienThiLoi(phanTu, thongBao) {
  if (!phanTu) return;
  phanTu.textContent = thongBao;
  phanTu.hidden = false;
  phanTu.setAttribute("role", "alert");
}

function anLoi(phanTu) {
  if (!phanTu) return;
  phanTu.textContent = "";
  phanTu.hidden = true;
}