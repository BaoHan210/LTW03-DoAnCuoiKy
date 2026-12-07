/**
 * C4 - Module tải dữ liệu JSON dùng chung.
 * Kiểm tra trạng thái HTTP và xử lý phản hồi.
 * Sử dụng cho các chức năng JavaScript bổ sung.
 */

export async function taiJSON(url, tuyChon = {}) {
    const phanHoi = await fetch(url, tuyChon);

    if (!phanHoi.ok) {
        throw new Error(`HTTP ${phanHoi.status}`);
    }

    return await phanHoi.json();
}
