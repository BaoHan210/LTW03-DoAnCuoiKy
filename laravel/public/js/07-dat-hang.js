// C5: checkout thật; thông tin người đặt lấy từ Session.
let gioHangDatHang = [], dsSuat = [], khach = null, dangGui = false;
const elDat = id => document.getElementById(id);
document.addEventListener('DOMContentLoaded', async () => {
  const form = elDat('form-dat-hang');
  const nut = elDat('nut-xac-nhan-dat-hang'); nut.disabled = true;
  form.addEventListener('submit', xuLyDatHang);
  elDat('receiving-date').addEventListener('change', veSuat);
  for (const r of form.querySelectorAll('[name="receiving_method"]')) r.addEventListener('change', doiHinhThuc);
  const u = await goiApi('GET','/api/nguoi-dung');
  if (!u.success || u.data.vai_tro !== 'customer') { hienThiLoi(elDat('loi-dat-hang'),'Bạn cần đăng nhập bằng tài khoản khách hàng để đặt món.'); return; }
  khach = u.data;
  for (const [id,val] of [['customer-name',khach.ho_ten],['customer-phone',khach.so_dien_thoai],['customer-email',khach.email]]) { elDat(id).value=val || ''; elDat(id).readOnly=true; }
  const [g,s] = await Promise.all([goiApi('GET','/api/gio-hang'),goiApi('GET','/api/suat-nhan')]);
  if (!g.success || !s.success) { hienThiLoi(elDat('loi-dat-hang'),loiC5(!g.success?g:s)); return; }
  // C5: không dựng giá hoặc gửi đơn nếu một dòng giỏ hàng đã mất hiệu lực.
  if (!g.data.hop_le || !g.data.danh_sach.length) {
    gioHangDatHang=[]; dsSuat=[];
    elDat('ds-mon-dat-hang').textContent='Vui lòng quay lại giỏ hàng và kiểm tra món đã chọn.';
    elDat('tong-tien-dat-hang').textContent='—';
    hienThiLoi(elDat('loi-dat-hang'),'Giỏ hàng trống hoặc có món không hợp lệ.');
    return;
  }
  gioHangDatHang=g.data.danh_sach; dsSuat=s.data;
  elDat('ds-mon-dat-hang').innerHTML=gioHangDatHang.map(m=>`<tr><td>${thoatHtml(m.ten)}<p>${thoatHtml(m.ten_tuy_chon.join(', '))}</p></td><td>${Number(m.so_luong)}</td><td>${dinhDangGia(m.don_gia)}</td><td>${dinhDangGia(m.thanh_tien)}</td></tr>`).join('');
  elDat('tong-tien-dat-hang').textContent=dinhDangGia(g.data.tong_tien);
  if (!gioHangDatHang.length || !g.data.hop_le || !dsSuat.length) { hienThiLoi(elDat('loi-dat-hang'),'Giỏ hàng trống, có món không hợp lệ hoặc không còn khung giờ.'); return; }
  elDat('receiving-date').value=dsSuat[0].ngay_nhan;
  elDat('receiving-date').min=dsSuat[0].ngay_nhan;
  elDat('receiving-date').max=dsSuat.at(-1).ngay_nhan;
  elDat('pickup').checked=true; doiHinhThuc(); veSuat(); nut.disabled=false;
});
function veSuat() {
  const select=elDat('receiving-time'); select.replaceChildren(new Option('-- Chọn khung giờ --',''));
  for (const s of dsSuat.filter(s=>s.ngay_nhan===elDat('receiving-date').value)) select.add(new Option(`${s.gio_bat_dau.slice(0,5)} – ${s.gio_ket_thuc.slice(0,5)} (${s.so_cho_con_lai} chỗ)`,s.id));
}
function doiHinhThuc() {
  const taiQuay=elDat('pickup').checked; const loc=elDat('receiving-location');
  loc.disabled=taiQuay; loc.required=!taiQuay;
  loc.querySelector('[value="counter"]').disabled=!taiQuay;
  loc.value=taiQuay?'counter':'';
}
async function xuLyDatHang(e) {
  e.preventDefault(); if (dangGui || !khach || !gioHangDatHang.length || elDat('nut-xac-nhan-dat-hang').disabled) return;
  const nut=elDat('nut-xac-nhan-dat-hang'), oLoi=elDat('loi-dat-hang'), oOk=elDat('thong-bao-dat-hang'); anLoi(oLoi); anLoi(oOk);
  const id=Number(elDat('receiving-time').value), loc=elDat('receiving-location');
  if (!dsSuat.some(s=>s.id===id && s.ngay_nhan===elDat('receiving-date').value)) { hienThiLoi(oLoi,'Vui lòng chọn khung giờ hợp lệ.'); return; }
  const taiQuay=elDat('pickup').checked;
  if (!taiQuay && (!loc.value || loc.value==='counter')) { hienThiLoi(oLoi,'Vui lòng chọn vị trí giao món.'); return; }
  dangGui=true; nut.disabled=true;
  const k=await goiApi('POST','/api/don-hang',{suat_nhan_id:id,hinh_thuc_nhan:taiQuay?'tai_quay':'giao_tan_noi',vi_tri_giao:taiQuay?null:loc.selectedOptions[0].text,ghi_chu:elDat('order-note').value.trim(),phuong_thuc_thanh_toan:'tien_mat'});
  dangGui=false;
  if (!k.success) { hienThiLoi(oLoi,loiC5(k)); nut.disabled=false; return; }
  gioHangDatHang=[]; oOk.textContent=`Đặt hàng thành công. Mã đơn ${k.data.ma_don}. Tổng tiền ${dinhDangGia(k.data.tong_tien)}. Thanh toán tiền mặt khi nhận món.`; oOk.hidden=false;
  const a=document.createElement('a'); a.href='theo-doi-don.html?ma_don='+encodeURIComponent(k.data.ma_don); a.textContent=' Xem và theo dõi đơn'; oOk.appendChild(a);
  elDat('ds-mon-dat-hang').textContent='Đơn đã được tạo.'; elDat('tong-tien-dat-hang').textContent=dinhDangGia(k.data.tong_tien);
}
