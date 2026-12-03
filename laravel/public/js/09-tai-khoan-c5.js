document.addEventListener('DOMContentLoaded', () => {
  const form=document.querySelector('.authentication-form'); if (!form) return;
  const p=document.createElement('p'); p.setAttribute('role','status'); form.prepend(p);
  form.addEventListener('submit',async e=>{
    e.preventDefault(); const nut=form.querySelector('[type="submit"]'); if(nut.disabled)return; nut.disabled=true;
    const dk=!!form.querySelector('[name="full_name"]'), d=Object.fromEntries(new FormData(form));
    if(dk) d.terms=!!form.querySelector('[name="terms"]').checked;
    else d.remember=!!form.querySelector('[name="remember"]').checked;
    const k=await goiApi('POST',dk?'/api/dang-ky':'/api/dang-nhap',d); nut.disabled=false;
    p.textContent=k.success?k.message:loiC5(k);
    if(k.success){ if(dk) location.href='dang-nhap.html'; else location.href='danh-sach.html'; }
  });
});
