// HT04-F: Blade là giao diện chính; Fetch chỉ bổ sung polling.
document.addEventListener('DOMContentLoaded', () => {
  const card = document.getElementById('the-don-hang');
  if (!card) return;
  const labels = {moi:'Đã tiếp nhận',dang_lam:'Đang chuẩn bị',san_sang:'Sẵn sàng nhận món',da_nhan:'Đã nhận món',da_huy:'Đã hủy đơn'};
  const classes = {moi:'status-new',dang_lam:'status-preparing',san_sang:'status-ready',da_nhan:'status-ready',da_huy:'status-cancelled'};
  const payment = {da_thanh_toan:'Đã thanh toán',chua_thanh_toan:'Chưa thanh toán'};
  const status = document.getElementById('trang-thai-don');
  const pay = document.getElementById('trang-thai-thanh-toan');
  const history = document.getElementById('lich-su-don');
  const cancel = document.getElementById('nut-huy-c5');
  const error = document.getElementById('loi-tra-cuu');
  const updated = document.getElementById('lan-cap-nhat-don');
  let busy = false;
  let timer;
  const label = s => Object.hasOwn(labels,s) ? labels[s] : String(s ?? '—');
  async function poll() {
    if (busy || document.hidden) return;
    busy = true;
    try {
      const k = await goiApi('GET', card.dataset.api);
      if (!k.success || String(k.data?.id) !== card.dataset.donId) {
        error.textContent = k.message || 'Không thể cập nhật đơn hàng.';
        error.hidden = false;
        cancel.hidden = true;
        const qr = document.getElementById('ht08-qr-khach');
        if (qr) qr.hidden = true;
        return;
      }
      const d = k.data;

      const qr = document.getElementById('ht08-qr-khach');

      const duocNhan =
          d.trang_thai === 'san_sang'
          && card.dataset.qrEligible === '1';

      if (qr) qr.hidden = !duocNhan;

      if (
          duocNhan && !qr
          && card.dataset.trangThai !== 'san_sang'
      ) {
          window.location.reload();
          return;
      }

      error.hidden = true;
      if (card.dataset.trangThai !== d.trang_thai) {
        card.dataset.trangThai = d.trang_thai;
        status.textContent = label(d.trang_thai);
        status.className = 'order-status status ' + (Object.hasOwn(classes,d.trang_thai) ? classes[d.trang_thai] : '');
        const viTri = ['moi','dang_lam','san_sang','da_nhan'].indexOf(d.trang_thai);
        document.querySelectorAll('#tien-trinh-don .progress-item').forEach((el,i) => {
          el.classList.toggle('completed', i < viTri || d.trang_thai === 'da_nhan');
          el.classList.toggle('current', i === viTri && d.trang_thai !== 'da_nhan');
          if (i === viTri && d.trang_thai !== 'da_nhan') el.setAttribute('aria-current','step');
          else el.removeAttribute('aria-current');
        });
        const row = document.querySelector(`[data-trang-thai-id="${card.dataset.donId}"]`);
        if (row) row.textContent = 'Trạng thái: ' + label(d.trang_thai);
      }
      if (pay.dataset.value !== d.trang_thai_thanh_toan) {
        pay.dataset.value = d.trang_thai_thanh_toan;
        pay.textContent = Object.hasOwn(payment,d.trang_thai_thanh_toan) ? payment[d.trang_thai_thanh_toan] : d.trang_thai_thanh_toan;
        pay.className = 'status ' + (d.trang_thai_thanh_toan === 'da_thanh_toan' ? 'status-ready' : 'status-new');
      }
      cancel.hidden = !(d.trang_thai === 'moi' && d.phuong_thuc_thanh_toan === 'tien_mat' && d.trang_thai_thanh_toan === 'chua_thanh_toan');
      const entries = [...(d.lich_su_trang_thai || [])].sort((a,b)=>Number(a.id)-Number(b.id));
      const oldIds = [...history.children].map(x=>x.dataset.historyId).join(',');
      if (oldIds !== entries.map(x=>String(x.id)).join(',')) {
        history.replaceChildren(...entries.map(x=>{
          const li = document.createElement('li'); li.dataset.historyId = String(x.id);
          const strong = document.createElement('strong'); strong.textContent = label(x.trang_thai_moi);
          const p = document.createElement('p'); p.textContent = x.ghi_chu || '';
          li.append(strong, ' — ' + new Date(x.created_at).toLocaleString('vi-VN',{timeZone:'Asia/Ho_Chi_Minh'}), p);
          return li;
        }));
      }
      updated.textContent = 'Cập nhật lần cuối: ' + new Date().toLocaleTimeString('vi-VN',{timeZone:'Asia/Ho_Chi_Minh'});
      if (['da_huy','da_nhan'].includes(d.trang_thai)) clearInterval(timer);
    } catch (_) {
      error.textContent = 'Không thể cập nhật đơn hàng. Vui lòng thử lại.';
      error.hidden = false;
    } finally { busy = false; }
  }
  if (!['da_huy','da_nhan'].includes(card.dataset.trangThai)) timer = setInterval(poll,4000);
});
