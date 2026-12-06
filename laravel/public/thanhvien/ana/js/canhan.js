/** C4 - Tương tác cá nhân Na.
 * Mở/thu gọn nhiệm vụ và sao chép liên kết kho mã nguồn.
 * Nút HTML hỗ trợ bàn phím; thông báo aria-live.
 */
const tasks=document.querySelector('.member-task-list');
if(tasks){
 tasks.id='c4-nhiem-vu';const b=document.createElement('button');b.type='button';b.className='button button-secondary';b.textContent='Thu gọn nhiệm vụ';b.setAttribute('aria-controls',tasks.id);b.setAttribute('aria-expanded','true');tasks.before(b);
 b.addEventListener('click',()=>{tasks.hidden=!tasks.hidden;b.setAttribute('aria-expanded',String(!tasks.hidden));b.textContent=tasks.hidden?'Xem nhiệm vụ':'Thu gọn nhiệm vụ';});
}
const link=document.querySelector('.member-navigation a[href*="github.com"]');
if(link){const b=document.createElement('button');b.type='button';b.className='button button-secondary';b.textContent='Sao chép liên kết GitHub';const p=document.createElement('p');p.setAttribute('role','status');link.after(b,p);b.addEventListener('click',async()=>{try{await navigator.clipboard.writeText(link.href);p.textContent='Đã sao chép liên kết.';}catch{p.textContent='Không thể sao chép tự động; hãy mở liên kết GitHub.';}});}
