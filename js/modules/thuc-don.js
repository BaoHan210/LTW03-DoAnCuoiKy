/** C4 - Thực đơn bản tĩnh: Fetch JSON, lọc và sắp xếp.
 * Không gọi API Laravel; dữ liệu chỉ dùng minh họa.
 * Tạo DOM an toàn, có trạng thái tải, rỗng và thử lại.
 */
import {taiJSON} from './api.js';
import {chuanHoaChuoi, dinhDangGia} from './tien-ich.js';
export function khoiTaoThucDon(){
 const tbody=document.querySelector('.menu-table-section tbody'); if(!tbody)return;
 tbody.id='c6-bang-mon-an';
 const table=tbody.closest('table'), box=document.createElement('div'); box.className='c4-static-panel';
 const tao=(tag,txt)=>{const x=document.createElement(tag); if(txt)x.textContent=txt; return x;};
 const label=(text,input)=>{const l=tao('label',text+' '); l.append(input); box.append(l);};
 const q=tao('input'); q.type='search'; q.placeholder='Ví dụ: com ga'; label('Tìm món',q);
 const cat=tao('select'); label('Danh mục',cat);
 const sort=tao('select'); label('Sắp xếp',sort);
 for(const [v,t] of [['mac_dinh','Mặc định'],['tang','Giá tăng dần'],['giam','Giá giảm dần']]){const o=tao('option',t);o.value=v;sort.append(o);}
 const status=tao('p'); status.setAttribute('aria-live','polite'); box.append(status);
 const retry=tao('button','Thử lại'); retry.type='button'; retry.hidden=true; box.append(retry);
 table.before(box);
 let ds=[];
 const dm=m=>typeof m.danh_muc==='string'?m.danh_muc:m.danh_muc?.ten||String(m.ten_danh_muc||m.danh_muc_id||'Khác');
 const headers=['Mã món','Tên món','Danh mục','Giá bán','Tình trạng','Chi tiết'];
 const head=table.tHead||table.createTHead(); head.replaceChildren(); const hr=head.insertRow(); for(const h of headers){const th=tao('th',h);th.scope='col';hr.append(th);}
 function ve(){
  const key=chuanHoaChuoi(q.value); const a=ds.filter(m=>chuanHoaChuoi(m.ten+' '+m.ma_mon).includes(key)&&(!cat.value||dm(m)===cat.value));
  if(sort.value==='tang')a.sort((x,y)=>Number(x.gia)-Number(y.gia)); if(sort.value==='giam')a.sort((x,y)=>Number(y.gia)-Number(x.gia));
  tbody.replaceChildren(); status.textContent='Tìm thấy '+a.length+' món ăn (dữ liệu minh họa).';
  if(!a.length){const td=tbody.insertRow().insertCell();td.colSpan=6;td.textContent='Không tìm thấy món ăn phù hợp.';return;}
  for(const m of a){const tr=tbody.insertRow();for(const v of [m.ma_mon,m.ten,dm(m),dinhDangGia(m.gia),m.tinh_trang||'Dữ liệu mẫu'])tr.insertCell().textContent=v;const l=tao('a','Xem món');l.href='chi-tiet.html?id='+encodeURIComponent(m.id);tr.insertCell().append(l);}
 }
 async function tai(){retry.hidden=true; q.disabled=cat.disabled=sort.disabled=true; status.textContent='Đang tải thực đơn...';tbody.replaceChildren();try{const k=await taiJSON(new URL('data/mon-an.json',document.baseURI)); if(!Array.isArray(k))throw Error('JSON');ds=k.filter(m=>Number.isSafeInteger(m.id)&&Number.isFinite(Number(m.gia)));cat.replaceChildren();const all=tao('option','Tất cả');all.value='';cat.append(all);for(const c of [...new Set(ds.map(dm))]){const o=tao('option',c);o.value=c;cat.append(o);}ve();q.disabled=cat.disabled=sort.disabled=false;}catch{status.textContent='Không tải được thực đơn.';retry.hidden=false;}}
 q.addEventListener('input',ve);cat.addEventListener('change',ve);sort.addEventListener('change',ve);retry.addEventListener('click',tai);tai();
}
