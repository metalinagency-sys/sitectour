/* Phần quản trị trang chủ Sitec: dựng form từ window.STC.muc, gửi cả bộ nội dung một lần khi lưu. */
(()=>{
const C=window.STC,goc=document.getElementById('stc');if(!C||!goc)return;
let d=C.d,ban=C.ban,mo=location.hash.slice(1),sua=false,so=0;
if(!C.muc[mo])mo=Object.keys(C.muc)[0];
const h=(the,tt={},...con)=>{const e=document.createElement(the);for(const[k,v]of Object.entries(tt)){if(v==null||v===false)continue;if(k.startsWith('on'))e.addEventListener(k.slice(2),v);else if(k==='value'||k==='checked')e[k]=v;else e.setAttribute(k,v===true?'':v)}e.append(...con.flat().filter(x=>x!=null&&x!==false));return e};
const src=v=>v===''||v==null?'':/^\d+$/.test(v)?(C.anh_nho[v]||''):C.goc_anh+v;
const rong=o=>Object.fromEntries(Object.entries(o).map(([k,c])=>[k,['ds','nhieu_anh','dong'].includes(c[0])?[]:c[0]==='chon'?Object.keys(c.co)[0]:'']));
const doi=()=>{sua=true;thanh()};

/* ---- ô nhập ---- */
const boc=(c,id,...con)=>h('div',{class:'stc-o'},h('label',{for:id},c[1]),...con,c[2]&&h('p',{class:'stc-gy'},c[2]));
const anh=(v,dat,nhan)=>{const e=h('div',{class:'stc-anh'});const ve=()=>{e.replaceChildren(src(v)?h('img',{src:src(v),alt:''}):h('span',{class:'stc-trong'},'Chưa có ảnh'),h('div',{},h('button',{type:'button',class:'button','aria-label':'Chọn ảnh: '+nhan,onclick:()=>chon(false,x=>{v=x[0];dat(v);ve();doi()})},v===''?'Chọn ảnh':'Đổi ảnh'),v!==''&&h('button',{type:'button',class:'button-link stc-xoa',onclick:()=>{v='';dat(v);ve();doi()}},'Bỏ ảnh')))};ve();return e};
const chon=(nhieu,xong)=>{
 const f=wp.media({title:nhieu?'Chọn các ảnh':'Chọn ảnh',library:{type:'image'},multiple:nhieu?'add':false,button:{text:'Dùng ảnh này'}});
 f.on('select',()=>{const a=f.state().get('selection').toJSON();a.forEach(x=>C.anh_nho[x.id]=(x.sizes?.medium||x.sizes?.full||x).url);if(a.length)xong(a.map(x=>x.id))});f.on('open',()=>f.content.mode('browse'));f.open()};
const o=(c,g,k)=>{const id='stc-o'+(++so),dat=v=>{g[k]=v},go=e=>{dat(e.target.value);doi()},v=g[k];
 switch(c[0]){
  case'doan':case'tieu_de':return boc(c,id,h('textarea',{id,rows:Math.max(c[0]==='doan'?3:2,String(v).split('\n').length),oninput:go,value:v}));
  case'dong':return boc(c,id,h('textarea',{id,rows:Math.max(4,v.length+1),value:v.join('\n'),oninput:e=>{dat(e.target.value.split('\n'));doi()}}));
  case'link':return boc(c,id,h('input',{id,type:'url',value:v,oninput:go,placeholder:'https://'}));
  case'so':return boc(c,id,h('input',{id,type:'number',min:c.tu,max:c.den,value:v,oninput:go}));
  case'chon':return boc(c,id,h('select',{id,onchange:go},Object.entries(c.co).map(([a,b])=>h('option',{value:a,selected:a===v},b))));
  case'anh':return h('div',{class:'stc-o',role:'group','aria-label':c[1]},h('span',{class:'stc-nhan'},c[1]),anh(v,dat,c[1]),c[2]&&h('p',{class:'stc-gy'},c[2]));
  case'nhieu_anh':return nhieuAnh(c,v);
  case'ds':return ds(c,v)}
 return boc(c,id,h('input',{id,type:'text',value:v,oninput:go}))};
const nhieuAnh=(c,v)=>{const l=h('div',{class:'stc-luoi'}),ve=()=>l.replaceChildren(...v.map((x,i)=>h('div',{class:'stc-thu'},h('img',{src:src(x),alt:'Ảnh '+(i+1)}),h('span',{},
   h('button',{type:'button','aria-label':`Đưa ảnh ${i+1} lên trước`,disabled:!i,onclick:()=>{v.splice(i-1,0,v.splice(i,1)[0]);ve();doi()}},'‹'),
   h('button',{type:'button','aria-label':`Đưa ảnh ${i+1} ra sau`,disabled:i===v.length-1,onclick:()=>{v.splice(i+1,0,v.splice(i,1)[0]);ve();doi()}},'›'),
   h('button',{type:'button','aria-label':`Bỏ ảnh ${i+1}`,onclick:()=>{v.splice(i,1);ve();doi()}},'×')))),
  h('button',{type:'button',class:'button',onclick:()=>chon(true,x=>{v.push(...x);ve();doi()})},'Thêm ảnh'));ve();
 return h('div',{class:'stc-o',role:'group','aria-label':c[1]},h('span',{class:'stc-nhan'},c[1]),l,c[2]&&h('p',{class:'stc-gy'},c[2]))};
const ds=(c,v)=>{const l=h('div',{class:'stc-ds'}),dem=h('span',{class:'stc-dem'});
 const the=(x,i,mo2)=>{const ten=()=>String(x[c.nhan]||'').replace(/\*/g,'').trim()||'Mục '+(i+1),t=h('b',{},ten()),a=Object.keys(c.o).find(k=>c.o[k][0]==='anh');
  const n=h('details',{open:mo2},h('summary',{},a&&src(x[a])&&h('img',{src:src(x[a]),alt:''}),t,!c.dung&&h('span',{class:'stc-nut'},
    h('button',{type:'button','aria-label':'Đưa lên: '+ten(),disabled:!i,onclick:e=>{e.preventDefault();v.splice(i-1,0,v.splice(i,1)[0]);ve();doi()}},'↑'),
    h('button',{type:'button','aria-label':'Đưa xuống: '+ten(),disabled:i===v.length-1,onclick:e=>{e.preventDefault();v.splice(i+1,0,v.splice(i,1)[0]);ve();doi()}},'↓'),
    h('button',{type:'button',class:'stc-xoa',disabled:c.it_nhat&&v.length<2,onclick:e=>{e.preventDefault();if(confirm(`Xoá “${ten()}”? Chưa bấm Lưu thì khách vẫn thấy bản cũ.`)){v.splice(i,1);ve();doi()}}},'Xoá'))));
  let da=false;const nap=()=>{if(da||!n.open)return;da=true;n.append(h('div',{class:'stc-than'},Object.entries(c.o).map(([k,cc])=>o(cc,x,k))))};
  n.addEventListener('toggle',nap);nap();n.addEventListener('input',()=>{t.textContent=ten()});return n};
 const ve=moi=>{l.replaceChildren(...v.map((x,i)=>the(x,i,i===moi)));dem.textContent=v.length};ve();
 return h('fieldset',{class:'stc-o'},h('legend',{},c[1],' ',dem),c[2]&&h('p',{class:'stc-gy'},c[2]),l,!c.dung&&h('button',{type:'button',class:'button stc-them',onclick:()=>{v.push(rong(c.o));ve(v.length-1);doi();l.lastElementChild.querySelector('input,textarea,.stc-than button')?.focus()}},'Thêm mục'))};

/* ---- khung ---- */
const nav=h('nav',{'aria-label':'Các phần của trang'}),than=h('div',{class:'stc-chinh'}),tt=h('span',{class:'stc-tt',role:'status'}),luu=h('button',{type:'button',class:'button button-primary button-hero',onclick:()=>gui()},'Lưu và hiện lên trang'),bao=h('div',{'aria-live':'assertive'}),lsu=h('select',{'aria-label':'Lấy lại bản cũ',onchange:e=>banCu(e.target)});
const thanh=()=>{tt.textContent=sua?'Có thay đổi chưa lưu':ban?'Đã lưu':'Đang dùng nội dung gốc';tt.classList.toggle('co',sua)};
const veNav=()=>nav.replaceChildren(...Object.entries(C.muc).map(([k,m])=>h('a',{href:'#'+k,'aria-current':k===mo?'page':null,onclick:e=>{e.preventDefault();mo=k;history.replaceState(null,'','#'+k);veNav();ve();than.querySelector('h2').focus({preventScroll:true});scrollTo(0,0)}},m.ten,d.an.includes(k)&&h('em',{},'đang ẩn'))));
const ve=()=>{const m=C.muc[mo];than.replaceChildren(...[h('header',{},h('h2',{tabindex:-1},m.ten),m.an&&h('label',{class:'stc-an'},h('input',{type:'checkbox',checked:!d.an.includes(mo),onchange:e=>{d.an=d.an.filter(x=>x!==mo);if(!e.target.checked)d.an.push(mo);veNav();doi()}}),'Hiện phần này trên trang')),m.ghi&&h('p',{class:'stc-ghi'},m.ghi),...Object.entries(m.o).map(([k,c])=>o(c,d[mo],k))].filter(Boolean))};
const veLS=()=>lsu.replaceChildren(h('option',{value:''},'Lấy lại bản cũ…'),...C.lich_su.map(x=>h('option',{value:x.i},`${x.luc}, ${x.ai}`)),h('option',{value:'goc'},'Nội dung gốc ban đầu'));
const noi=(chu,loi)=>{bao.replaceChildren(h('div',{class:'notice '+(loi?'notice-error':'notice-success')},h('p',{},chu)));if(!loi)setTimeout(()=>bao.replaceChildren(),6000)};
const goi=async(viec,them)=>{const f=new FormData();f.set('action',viec);f.set('khoa',C.khoa);for(const k in them)f.set(k,them[k]);let r;
 try{r=await fetch(C.ajax,{method:'POST',body:f,credentials:'same-origin'})}catch(_){throw Error('Mất kết nối mạng, chưa lưu được. Nội dung vừa gõ vẫn còn ở đây.')}
 let j;try{j=await r.json()}catch(_){throw Error('Máy chủ trả lời lạ (mã '+r.status+'), chưa lưu được. Thử tải lại trang và đăng nhập lại.')}
 if(!j.success)throw Error(j.data||'Chưa thực hiện được.');return j.data};
const gui=async()=>{luu.disabled=true;luu.textContent='Đang lưu…';const truoc=JSON.stringify(d);
 try{const r=await goi('stc_luu',{d:truoc,ban});ban=r.ban;C.lich_su=r.lich_su;Object.assign(C.anh_nho,r.anh_nho);if(JSON.stringify(d)===truoc){d=r.d;sua=false;ve()}veLS();thanh();noi(C.trang_thai==='publish'?'Đã lưu. Khách vào trang sẽ thấy nội dung mới.':'Đã lưu. Trang này còn là bản nháp nên khách chưa thấy.')}
 catch(e){noi(e.message,true)}finally{luu.disabled=false;luu.textContent='Lưu và hiện lên trang'}};
const xem=async()=>{const w=open('','stc_xem');try{const u=await goi('stc_xem',{d:JSON.stringify(d)});w.location=C.trang[C.muc[mo].trang]||u+'#'+C.muc[mo].neo}catch(e){w?.close();noi(e.message,true)}};
const banCu=async s=>{const i=s.value;s.value='';if(!i||(sua&&!confirm('Thay đổi chưa lưu sẽ mất. Vẫn lấy bản cũ ra?')))return;
 try{const r=await goi('stc_ban_cu',{i});d=r.d;Object.assign(C.anh_nho,r.anh_nho);sua=true;veNav();ve();thanh();noi('Đã lấy bản cũ ra đây. Xem thử rồi bấm Lưu thì khách mới thấy.')}catch(e){noi(e.message,true)}};
goc.replaceChildren(...[h('div',{class:'stc-thanh'},h('h1',{},'Trang chủ Sitec'),tt,lsu,h('button',{type:'button',class:'button button-hero',onclick:xem},'Xem trước'),luu),bao,
 !C.xem?h('div',{class:'notice notice-warning inline'},h('p',{},'Chưa có trang nào dùng mẫu này. Tắt rồi bật lại plugin để tạo lại trang.')):C.trang_thai!=='publish'&&h('div',{class:'notice notice-info inline'},h('p',{},'Trang đang là bản nháp, khách chưa thấy. Xem kỹ rồi ',h('a',{href:C.sua_trang},'mở trang để đăng'),'. Muốn làm trang chủ thì vào Cài đặt, Đọc rồi chọn trang này.')),
 h('div',{class:'stc-khung'},nav,than)].filter(Boolean));
veNav();ve();veLS();thanh();
addEventListener('beforeunload',e=>{if(sua){e.preventDefault();e.returnValue=''}});
addEventListener('keydown',e=>{if((e.ctrlKey||e.metaKey)&&e.key==='s'){e.preventDefault();if(!luu.disabled)gui()}});
})();
