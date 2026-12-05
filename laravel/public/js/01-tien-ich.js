
// Hàm dùng chung cho mọi trang

// Định dạng giá tiền Việt Nam
function dinhDangGia(so) {
  return Number(so).toLocaleString("vi-VN") + " đồng";
}

// C7 - Mã hóa ký tự đặc biệt trong HTML
function thoatHtml(chuoi) {
  return String(chuoi ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

// Hiển thị thông báo lỗi an toàn
function hienThiLoi(phanTu, thongBao) {
  if (!phanTu) return;
  phanTu.textContent = thongBao;
  phanTu.hidden = false;
  phanTu.setAttribute("role", "alert");
}

// Ẩn thông báo lỗi
function anLoi(phanTu) {
  if (!phanTu) return;
  phanTu.textContent = "";
  phanTu.hidden = true;
}
