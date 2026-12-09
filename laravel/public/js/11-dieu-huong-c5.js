document.addEventListener('DOMContentLoaded',async()=>{
  const a=document.querySelector('a.nav-login'); if(!a)return;
  const nav=a.closest('ul');
  if(nav && !["/bep.html", "/chi-tiet-don-bep.html"].includes(location.pathname)) for(const [url,ten] of [['gio-hang.html','Giỏ hàng'],['theo-doi-don.html','Đơn của tôi']]) if(!nav.querySelector(`a[href="${url}"]`)){ const li=document.createElement('li'), x=document.createElement('a'); x.href=url;x.textContent=ten;li.appendChild(x);nav.appendChild(li); }
  const k=await goiApi('GET','/api/nguoi-dung'); if(!k.success)return;
  a.textContent='Đăng xuất'; a.href='#'; a.addEventListener('click',async e=>{e.preventDefault(); const r=await goiApi('POST','/api/dang-xuat'); if(r.success)location.href='/dang-nhap.html';else alert(loiC5(r));});
});
