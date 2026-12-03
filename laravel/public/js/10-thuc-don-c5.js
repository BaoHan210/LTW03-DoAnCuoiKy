document.addEventListener('DOMContentLoaded', async()=>{
  const tbody=document.querySelector('.menu-table-section tbody');
  const nhom=document.querySelectorAll('.menu-group');
  const categories=document.querySelector('.category-list');
  nhom.forEach(x=>x.hidden=true); if(categories) categories.replaceChildren();
  tbody.replaceChildren();
  const [k,d]=await Promise.all([goiApi('GET','/api/mon-an'),goiApi('GET','/api/danh-muc')]);
  if(!k.success||!d.success){const tr=tbody.insertRow();tr.insertCell().textContent='Không tải được thực đơn.';return;}
  for(const dm of d.data){const li=document.createElement('li');li.textContent=dm.ten;categories.appendChild(li);}
  for(const m of k.data){const tr=tbody.insertRow(); for(const val of [m.ma_mon,m.ten,m.danh_muc,dinhDangGia(m.gia),'Đang kinh doanh']) tr.insertCell().textContent=val; const a=document.createElement('a');a.href='chi-tiet.html?id='+encodeURIComponent(m.id);a.textContent='Xem món';tr.insertCell().appendChild(a);}
  if(!k.data.length) tbody.insertRow().insertCell().textContent='Chưa có món đang kinh doanh.';
  const caption=document.querySelector('.menu-table-section caption');if(caption)caption.textContent='Danh sách món đang kinh doanh từ CSDL';
  const title=document.querySelector('.menu-table-section h2');if(title)title.textContent='Thực đơn và giá hiện tại';
});
