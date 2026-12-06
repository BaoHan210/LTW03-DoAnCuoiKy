/**
 * C4 - Các hàm tiện ích sử dụng trong ES Module.
 * Định dạng giá, chuẩn hóa tiếng Việt và tạo DOM.
 * Hỗ trợ tìm kiếm và hiển thị dữ liệu an toàn.
 */

export function dinhDangGia(so) {
    return Number(so).toLocaleString("vi-VN") + " đồng";
}

export function chuanHoaChuoi(chuoi) {
    return String(chuoi ?? "")
        .normalize("NFD")
        .replace(/[\u0300-\u036f]/g, "")
        .replace(/đ/g, "d")
        .replace(/Đ/g, "D")
        .toLowerCase()
        .trim();
}

export function taoPhanTu(the, noiDung = "", lop = "") {
    const phanTu = document.createElement(the);

    phanTu.textContent = noiDung;

    if (lop) {
        phanTu.className = lop;
    }

    return phanTu;
}
