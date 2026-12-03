// C5: API thật cùng origin với Laravel; không dùng sessionStorage giả lập.
const CAU_HINH = { DUNG_GIA_LAP: false };
function docCsrfC5() {
  const c = document.cookie.split('; ').find(x => x.startsWith('XSRF-TOKEN='));
  return c ? decodeURIComponent(c.slice('XSRF-TOKEN='.length)) : '';
}
async function goiApi(phuongThuc, duongDan, duLieu = null) {
  try {
    const method = phuongThuc.toUpperCase();
    const viet = !['GET','HEAD','OPTIONS'].includes(method);
    if (viet && !docCsrfC5()) {
      await fetch('/api/nguoi-dung', {credentials:'same-origin',headers:{Accept:'application/json'}});
    }
    const headers = {Accept:'application/json'};
    if (duLieu !== null) headers['Content-Type'] = 'application/json';
    if (viet && docCsrfC5()) headers['X-XSRF-TOKEN'] = docCsrfC5();
    const res = await fetch(duongDan, {method, credentials:'same-origin', headers,
      body:duLieu === null ? null : JSON.stringify(duLieu)});
    const k = await res.json().catch(() => ({}));
    if (!res.ok || k.success === false) return {success:false, status:res.status,
      message:res.status === 419 ? 'Phiên đã hết hạn. Tải lại trang rồi thử lại.' : (k.message || 'Yêu cầu không thành công.'), errors:k.errors || {}};
    if (k.success !== true) return {success:false,message:'Phản hồi API không hợp lệ.',errors:{}};
    // Tương thích với C4, không thay đổi API backend.
    if (duongDan === '/api/gio-hang' && method === 'GET') {
      const items = k.data.items || [];
      k.data.danh_sach = items.map(x => ({...x, ten_tuy_chon:(x.tuy_chon || []).map(t=>t.ten)}));
    }
    return k;
  } catch (e) { return {success:false,message:'Không kết nối được máy chủ. Vui lòng thử lại.',errors:{}}; }
}
function loiC5(k) { return [k.message, ...Object.values(k.errors || {}).flat()].filter(Boolean).join(' '); }
function anhC5(s) {
  if (typeof s !== 'string') return '';
  return /^(?:\/?images\/|\/api\/anh-mon\/)[a-zA-Z0-9_./%-]+$/.test(s) && !s.includes('..') ? s : '';
}
