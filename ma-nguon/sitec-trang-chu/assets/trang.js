(async()=>{/* chia việc thành nhiều đợt ngắn để máy yếu vẫn bấm, kéo được trong lúc trang khởi động */
const nghi=()=>window.scheduler?.yield?scheduler.yield():new Promise(r=>setTimeout(r));
{
const $=i=>document.getElementById(i), G=window.gsap, calm=matchMedia('(prefers-reduced-motion:reduce)').matches||!G;
const esc=s=>String(s).replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
if(!('speechSynthesis' in window))document.documentElement.classList.add('notts');
const hear=(t,l='Nghe câu này')=>`<button type="button" class="hear" data-say="${esc(t)}"><svg viewBox="0 0 24 24"><path d="M3 9v6h4l6 5V4L7 9zM16 8q3 4 0 8l1.6 1.4q4.4-5.4 0-10.8z"/></svg>${l}</button>`;
document.addEventListener('click',e=>{const b=e.target.closest('[data-say]');if(!b)return;try{speechSynthesis.cancel();const u=new SpeechSynthesisUtterance(b.dataset.say);u.lang='en-US';u.rate=.95;speechSynthesis.speak(u)}catch(_){}});



/* ---------- Trò chơi ---------- */
const S=window.SITEC.diem.map((d,i)=>({x:[625,1515,2504,3500,4500][i],k:[0,1,1,2,3][i],h:d.gio,n:d.ten,q:d.hoi,vi:d.nghia,o:d.dap.map((o,k)=>[o.cau,o.gop_y,k+1==d.dung?1:0])})),B=window.SITEC.goc,KH=window.SITEC.khoa;
let cur=0,ans=Array(5).fill(null),end=false,cam={x:S[0].x},mode=0,course='';
const scene=$('scene'),world=$('world'),far=$('far'),bike=$('bike'),say=$('say');
{const w=[...world.querySelectorAll('img')],all=()=>w.forEach(e=>e.loading='eager'),h=scene.parentNode;['pointerover','touchstart','focusin'].forEach(t=>h.addEventListener(t,all,{once:true,passive:true}));addEventListener('load',()=>setTimeout(all,5000))}
const place=()=>{const cw=scene.clientWidth,wide=innerWidth>980,h=wide?scene.clientHeight:400,s=h/720,fx=wide?(cw-Math.min(440,cw*.4)-cw*.05)*.66:cw*.56;
 const tx=Math.min(0,Math.max(cw-6000*s,fx-cam.x*s));
world.style.transform=`translate3d(${tx}px,0,0)`;
 const bw=bike.offsetHeight*900/973,bx=Math.max(8,fx-bw*(wide?1.92:1.02));bike.style.left=bx+'px';say.style.left=bx+bw*.2+'px'};
const ro=new ResizeObserver(place);ro.observe(scene);
const go=(i)=>{const far0=Math.abs(S[i].x-cam.x);cur=i;end=false;draw();document.querySelectorAll('.sky').forEach((e,k)=>e.classList.toggle('on',k===S[i].k));
 if(calm||far0<2){cam.x=S[i].x;place();return}
 const back=S[i].x<cam.x,d=Math.min(2.2,.9+far0/1800);G.killTweensOf([cam,bike,say]);
 G.set(say,{autoAlpha:0});G.to(cam,{x:S[i].x,duration:d,ease:'power2.inOut',onUpdate:place});
 G.fromTo(bike,{y:0,rotation:0},{keyframes:[{rotation:back?2:-3,duration:d*.25},{y:-3,rotation:0,duration:d*.35},{y:0,rotation:back?-1:2,duration:d*.25},{rotation:0,duration:d*.15}]});
 G.fromTo(say,{scale:.8,transformOrigin:'20% 100%'},{autoAlpha:1,scale:1,delay:d*.85,duration:.35,ease:'back.out(1.7)'})};
const draw=()=>{const q=S[cur],a=ans[cur];
 $('stops').innerHTML=S.map((s,i)=>`<button type="button" id="s${i}" data-go="${i}" class="${ans[i]!==null?'ok':''}" aria-current="${i===cur&&!end}">${s.h} ${s.n}</button>`).join('');
 {const b=$('s'+cur),t=$('stops');t.scrollLeft=b.offsetLeft-t.offsetLeft-16} say.textContent=q.q;
 if(end){const n=ans.filter((v,i)=>v!==null&&S[i].o[v][2]).length,c=n>3?KH[2]:n>1?KH[1]:KH[0];say.textContent='Best day in Saigon. Thank you!';
  $('card').innerHTML=`<p class="ch">${n}/5 câu nghe tự nhiên</p><p class="note">Sổ tay của bạn sau một ngày dẫn khách:</p><ul lang="en">${S.map(s=>`<li>${esc(s.o.find(o=>o[2])[0])}</li>`).join('')}</ul><p class="note">Có thể hợp với bạn: <b>${c}</b>Buổi test nghe nói miễn phí mới xếp lớp chính xác.</p><div class="row"><a class="btn" href="#dang-ky" data-c="${c}">Đặt lịch test</a><button type="button" class="hear" style="display:inline-flex" id="again">Đi lại vòng nữa</button></div>`;return}
 const ok=a!==null&&q.o[a][2];
 $('card').innerHTML=`<p class="ch">Khách vừa hỏi, bạn đáp sao?</p><p class="vi">${esc(q.vi)}</p>
 <div class="opts" lang="en">${q.o.map((o,i)=>`<button type="button" id="o${i}" data-a="${i}" ${a!==null?'disabled':''} class="${a!==null&&o[2]?'best ':''}${a===i?'pick':''}">${esc(o[0])}</button>`).join('')}</div>`
 +(a===null?`<div class="row">${hear(q.q,'Nghe khách hỏi')}</div>`:`<p class="note"><b>${ok?'Leader gật đầu: tự nhiên lắm!':'Leader ghé tai:'}</b>${esc(q.o[a][1])}${ok?'':' Thử câu được tô xanh nha.'}</p><div class="row"><button type="button" class="btn" id="next">${ans.includes(null)?'Chạy tiếp':'Xem sổ tay'}</button>${hear(q.o.find(o=>o[2])[0],'Nghe câu hay')}</div>`)};
scene.parentNode.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;
 if(b.dataset.go)go(+b.dataset.go);
 else if(b.dataset.a){ans[cur]=+b.dataset.a;draw();$('next').focus({preventScroll:true})}
 else if(b.id==='next'){const n=[1,2,3,4,5].map(k=>(cur+k)%5).find(i=>ans[i]===null);if(n===undefined){end=true;draw()}else go(n);if(innerWidth<=980)$('stops').scrollIntoView({behavior:calm?'auto':'smooth',block:'start'})}
 else if(b.id==='again'){ans.fill(null);go(0)}});

await nghi();
/* ---------- Dải ảnh ---------- */
const twin=q=>{const u=document.querySelector(q+'>ul'),c=u.cloneNode(true);c.setAttribute('aria-hidden','true');c.querySelectorAll('a').forEach(a=>a.tabIndex=-1);c.querySelectorAll('img').forEach(m=>m.alt='');c.querySelectorAll('.dm').forEach(x=>x.remove());u.after(c)};
if(innerWidth>900){twin('#fr2')}else matchMedia('(min-width:901px)').addEventListener('change',()=>{twin('#fr2')},{once:true});

await nghi();
/* ---------- Nền sổ tay du lịch ---------- */
{
const pol=(n,r,o=0)=>Array.from({length:n},(_,i)=>{const a=o+i*2*Math.PI/n;return[r*Math.cos(a),r*Math.sin(a)]});
const D=(sel,cls,css,vb,inner)=>{const e=document.querySelector(sel);if(e)e.insertAdjacentHTML('afterbegin',`<svg class="dc ${cls}" style="${css}" viewBox="${vb}" aria-hidden="true">${inner}</svg>`)};
/* hoạ tiết lớn nằm trong file SVG riêng */
const Pic=(sel,cls,css,src,w,h)=>{const e=document.querySelector(sel);if(e)e.insertAdjacentHTML('afterbegin',`<img class="dc ${cls}" style="${css}" src="${B+src}.svg" width="${w}" height="${h}" alt="" loading="lazy" decoding="async">`)};
/* tem, dấu */
let id=0;const mark=(top,mid,bot,c)=>{const k='ar'+(++id);return`<defs><path id="${k}" d="M-74 0a74 74 0 0 1 148 0"/><path id="${k}b" d="M-86 0a86 86 0 0 0 172 0"/></defs><g fill="none" stroke="${c}" stroke-width="4"><circle r="100"/><circle r="62" stroke-width="2"/><path d="M104-24q22-12 44 0t44 0 44 0M104 0q22-12 44 0t44 0 44 0M104 24q22-12 44 0t44 0 44 0" stroke-width="3"/></g><g fill="${c}" text-anchor="middle" font-family="Phudu,sans-serif" font-weight="800"><text font-size="21" letter-spacing="1"><textPath href="#${k}" startOffset="50%">${top}</textPath></text><text font-size="19" letter-spacing="1"><textPath href="#${k}b" startOffset="50%">${bot}</textPath></text><text font-size="24" y="9">${mid}</text></g>`};
const visa=(a,b,c)=>`<g fill="none" stroke="${c}"><rect x="-130" y="-62" width="260" height="124" rx="12" stroke-width="5"/><rect x="-120" y="-52" width="240" height="104" rx="7" stroke-width="2"/></g><g fill="${c}" text-anchor="middle" font-family="Phudu,sans-serif" font-weight="800"><text y="-4" font-size="38">${a}</text><text y="32" font-size="20">${b}</text></g>`;
const stamp=(c,art,t)=>{const k='st'+(++id);
 return`<defs><mask id="${k}"><rect width="140" height="184" fill="#fff"/><path d="M0 0H140V184H0Z" fill="none" stroke="#000" stroke-width="10" stroke-linecap="round" stroke-dasharray="0 17.05"/></mask></defs><g mask="url(#${k})"><rect width="140" height="184" fill="#fff"/><rect x="12" y="12" width="116" height="160" fill="${c}"/>${art}<text x="70" y="163" text-anchor="middle" font-family="Phudu,sans-serif" font-weight="800" font-size="16" fill="#fff">${t}</text></g>`};
const A={church:'<path d="M28 144V72l14-34 14 34v20h28V72l14-34 14 34v72z" fill="#ffd9c7"/><path d="M62 144v-24q8-14 16 0v24z" fill="#8d2a18"/><circle cx="70" cy="104" r="7" fill="#8d2a18"/><path d="M42 26v12M98 26v12" stroke="#ffd9c7" stroke-width="3"/>',
 non:'<path d="M20 116Q70 26 120 116q-50 20-100 0z" fill="#ffe9ae"/><path d="M34 98q36 13 72 0M47 80q23 8 46 0M59 63q11 4 22 0" fill="none" stroke="#cf9d3a" stroke-width="3"/>',
 bm:'<ellipse cx="70" cy="98" rx="50" ry="21" fill="#e19a3c"/><path d="M24 90q46-34 92 0-46 14-92 0z" fill="#f4bd68"/><path d="M50 80l9 8M68 75l9 9M86 78l8 8" stroke="#a9641c" stroke-width="4"/><path d="M26 98q12 9 22 0t22 0 22 0 22 0" fill="none" stroke="#3f9a55" stroke-width="7"/>'};
/* đường bay và máy bay giấy */
const plane=(c,f)=>`<path d="M0 0L-64-26-48 0-64 26z" fill="${c}"/><path d="M0 0L-48 0-64 26z" fill="${f}"/>`;
const route=(d,c,x,y,a,pc,pf)=>`<path d="${d}" fill="none" stroke="${c}" stroke-width="4" stroke-dasharray="4 14" stroke-linecap="round"/><g transform="translate(${x} ${y}) rotate(${a})"><g class="fly">${plane(pc,pf)}</g></g>`;
const pin=(x,y,c)=>`<path d="M${x} ${y}q-22-28-22-44a22 22 0 0 1 44 0q0 16-22 44z" fill="${c}"/><circle cx="${x}" cy="${y-44}" r="8" fill="#fff"/>`;
const cloud=c=>`<path d="M20 70a26 26 0 0 1 6-51 40 40 0 0 1 76-4 30 30 0 0 1 44 28 15 15 0 0 1-6 27z" fill="${c}"/>`;
const ipa=(t,c,f)=>`<path d="M14 0h172q14 0 14 14v52q0 14-14 14H66l-24 24 2-24H14Q0 80 0 66V14Q0 0 14 0z" fill="${c}"/><text x="100" y="51" text-anchor="middle" font-family="'Be Vietnam Pro',Georgia,serif" font-weight="700" font-size="32" fill="${f}">${t}</text>`;
const topo=(c)=>{let g='';for(let k=0;k<9;k++){const r=34+k*30;g+=`<path d="${pol(40,1).map(([x,y],i)=>{const q=r*(1+.16*Math.sin(i*.47+k*.35)+.09*Math.cos(i*.94));return(i?'L':'M')+(x*q*1.5).toFixed(0)+' '+(y*q).toFixed(0)}).join('')}Z" fill="none" stroke="${c}" stroke-width="2"/>`}return g};

D('#cung','','right:-120px;top:-150px;width:900px','-450 -320 900 640',topo('#26a2b34d'));
D('#cung','w','left:62%;top:14px;width:26%','-30 0 680 190',route('M10 150C140 20 250 190 380 100S560 20 590 40','#0f7383',606,34,-18,'#26A2B3','#0c5a68')+pin(10,150,'#0f7383'));

D('.c2','w','left:33%;bottom:7%;width:200px;rotate:11deg;opacity:.6','-135 -67 270 134',visa('WELCOME','have a great trip','#0c5a68'));
D('.c2','w','left:30%;top:7%;width:62%','0 0 860 200',route('M10 180C160 20 330 10 470 80S760 150 820 40','#07323b',834,20,-54,'#fff','#e8dcc0'));

Pic('.c3','w spin','right:9%;top:50%;width:min(720px,54vw);height:auto;translate:0 -52%;opacity:.42','trong-dong',400,400);
D('#buoi-tour','w','left:62%;top:92px;width:128px;rotate:8deg','0 0 140 184',stamp('#0f7383',A.church,'SAIGON'));D('#buoi-tour','w','left:73%;top:120px;width:118px;rotate:-7deg','0 0 140 184',stamp('#26A2B3',A.non,'NÓN LÁ'));D('#buoi-tour','w','left:83%;top:88px;width:124px;rotate:5deg','0 0 140 184',stamp('#0c5a68',A.bm,'BÁNH MÌ'));
D('#buoi-tour','w','left:89%;top:150px;width:250px;rotate:-10deg;opacity:.6','-110 -110 350 220',mark('NICE TO MEET YOU','59 CAO THẮNG','SITEC SAIGON','#07323b'));

D('#danh-gia .stk','w','right:-40px;top:14px;width:250px;rotate:10deg;opacity:.35','-110 -110 350 220',mark('GOOGLE REVIEWS','5.0','HO CHI MINH CITY','#0f7383'));D('#danh-gia .stk','','left:-160px;bottom:-190px;width:760px;opacity:.9','-450 -320 900 640',topo('#e6b32e40'));

for(const x of ['left','right'])Pic('.num','w spin',x+':-90px;top:50%;width:460px;height:auto;translate:0 -50%;opacity:.5','trong-dong-nhat',400,400);

D('#hoi','w','left:3%;bottom:130px;width:270px;rotate:-9deg;opacity:.7','-135 -67 270 134',visa('QUESTIONS?','don’t be shy','#0f7383'));

Pic('#dang-ky','city','','chan-troi-sai-gon',1600,250);
D('#dang-ky','drift w','left:2%;top:34%;width:190px','0 0 160 80',cloud('#ffffff80'));
}

await nghi();
/* ---------- Bầu trời liền ---------- */
{const t=$('troi'),m=t.parentNode,C=[['t1',-12,64],['t3',58,58],['t2',30,72],['t1',52,66],['t3',-18,60]];let H=0;
 const lay=()=>{const h=m.offsetHeight;if(Math.abs(h-H)<300)return;H=h;const w=innerWidth,st=w>800?1050:760,n=Math.floor((h-700)/st);t.innerHTML=Array.from({length:n},(_,i)=>{const c=C[i%5],k=w>800?1:1.7;return `<img src="${B}nho/${c[0]}.webp"${w>800?` srcset="${B}nho/${c[0]}.webp 900w,${B+c[0]}.webp 1500w" sizes="${c[2]}vw"`:""} alt="" loading="lazy" style="top:${500+i*st}px;left:${c[1]*(k>1?1.25:1)}%;width:${c[2]*k}%;animation-duration:${46+i%4*9}s;animation-delay:-${i*7}s">`}).join('')};
 /* mây và ảnh dưới màn hình đầu chờ trang hiện xong mới tải, để tấm phố đầu tiên lên nhanh */
 const xong=()=>setTimeout(()=>{t.classList.add('may');lay();new ResizeObserver(lay).observe(m);document.querySelectorAll('#khoa article img[loading=lazy]').forEach(e=>e.loading='eager')},60);document.readyState==='complete'?xong():addEventListener('load',xong,{once:true})}
await nghi();
/* ---------- Sổ tay ---------- */
let place2=0;{const im=[...$('sp').querySelectorAll('img')],ul=[...$('sr').children],cap=$('sp').querySelector('b');
 const sh=i=>{place2=i;[...$('stb').children].forEach((b,k)=>{b.setAttribute('aria-selected',k===i);b.tabIndex=k===i?0:-1});im.forEach((m,k)=>m.classList.toggle('on',k===i));cap.textContent=im[i].dataset.t;$('stp').setAttribute('aria-labelledby','t'+i);ul.forEach((u,k)=>u.hidden=k!==i);if(!calm)G.from(ul[i].children,{y:22,opacity:0,duration:.4,stagger:.07,ease:'power3.out'})};
 $('stb').onclick=e=>{const k=[...$('stb').children].indexOf(e.target.closest('button'));if(k>=0)sh(k)};$('stb').onkeydown=e=>{const d={ArrowRight:1,ArrowLeft:-1}[e.key];if(d){sh((place2+d+ul.length)%ul.length);$('t'+place2).focus()}};$('stp').setAttribute('aria-labelledby','t0')}

await nghi();
/* ---------- Tính lịch ---------- */
{const N=window.SITEC.so_buoi,v=n=>document.querySelector(`input[name=${n}]:checked`),f=()=>{const n=+v('lb').value,w=Math.ceil(N/n);$('lo1').innerHTML=`${w}<small>tuần là đủ<br>${N} buổi tour</small>`;let left=N,h='';for(let i=0;i<w;i++){const k=Math.min(n,left);left-=k;h+='<span>'+Array.from({length:k},(_,j)=>`<i style="animation-delay:${(i*n+j)*18}ms"></i>`).join('')+'</span>'}$('wk').innerHTML=h;$('lm').textContent=`${n} buổi mỗi tuần, ưu tiên ca ${{'S':'sáng','C':'chiều','T':'tối'}[v('lt').value[0]]}. Mỗi thẻ màu là một buổi tour.`};
 $('lich').addEventListener('change',f);f();$('lz').addEventListener('click',()=>{vals.slot=v('lt').value})}

await nghi();
/* ---------- Menu điện thoại ---------- */
{const m=$('mm');$('mb').onclick=()=>m.showModal();m.addEventListener('click',e=>{if(e.target===m||e.target.closest('a,button'))m.close()})}

await nghi();
/* ---------- Tường ảnh tour ---------- */
{const a=window.SITEC.tuong,n=Math.max(4,Math.ceil(a.length/5));$('wall').innerHTML=a.length?Array.from({length:5},(_,c)=>{const h=Array.from({length:n},(_,k)=>a[(c*n+k)%a.length]).map(x=>`<figure><img src="${esc(x.anh)}" width="4" height="3" alt="" loading="lazy">${x.nhan?`<b>${esc(x.nhan)}</b>`:''}</figure>`).join('');return `<div>${h+h}</div>`}).join(''):''}

await nghi();
/* ---------- Dải ảnh ngang: không tự chạy. Kéo trang xuống thì chạy từ trái sang phải, kéo lên thì chạy ngược lại; kéo hoặc vuốt ngang cũng được ---------- */
const dai=(v,t,rongThe,coBung)=>{const goc=[...t.children],n=goc.length;let W=0,x=0,e=coBung?0:1,vt=0,no=0,vis=false,giu=false,q=0,cu=0,rg=0,sy=scrollY;
 const do_=()=>{rg=innerWidth;const[w,g]=rongThe(n);t.style.setProperty('--w',w+'px');W=n*(w+g);const lap=1+Math.ceil(v.clientWidth/W);while(t.children.length<n*lap){const c=goc[t.children.length%n].cloneNode(true);c.setAttribute('aria-hidden','true');c.inert=true;t.append(c)}dat()};
 const dat=()=>{x=(x%W+W)%W;t.style.transform=`translate3d(${x-W}px,0,0)`};
 const bung=()=>{const b=v.clientWidth/2,w=W/n;[...t.children].forEach((f,i)=>{const o=i*w-W+w/2,u=Math.max(0,Math.min(1,(e-Math.min(.35,Math.max(0,o)/v.clientWidth*.35))/.65)),r=(1-u)**3;f.style.transform=r?`translateX(${(b-o)*r}px) rotate(${((i*37)%23-11)*r}deg) scale(${1-.25*r})`:'';f.style.opacity=o<-w||o>v.clientWidth+w?0:Math.min(1,u*5)})};
 const goi=()=>{if(!q&&vis)q=requestAnimationFrame(buoc)};
 const buoc=T=>{q=0;const dt=Math.min(50,T-(cu||T-16));cu=T;if(rg!==innerWidth)do_();
  if(e<1){const p=Math.max(0,Math.min(1,(innerHeight*.88-v.getBoundingClientRect().top)/(innerHeight*.28)));e+=(p-e)*(1-Math.exp(-dt/140));if(p===1&&e>.985){e=1;for(const f of t.children){f.style.transform='';f.style.opacity=''}}else bung()}
  if(!giu){const b=Math.abs(no)<.4?no:no*(1-Math.exp(-dt/120));no-=b;vt*=Math.exp(-dt/260);if(Math.abs(vt)<.002)vt=0;if(b||vt){x+=b+vt*dt;dat()}}
  if(e<1||no||vt)goi();else cu=0};
 do_();if(e<1)bung();new IntersectionObserver(a=>{vis=a[0].isIntersecting;cu=0;sy=scrollY;goi()},{rootMargin:'100px'}).observe(v);addEventListener('resize',()=>{if(rg!==innerWidth)do_()});
 addEventListener('scroll',()=>{const d=scrollY-sy;sy=scrollY;if(vis&&e===1&&!giu&&Math.abs(d)<innerHeight){no+=d*(innerWidth>900?1:.7);goi()}},{passive:true});
 let px=null,keo=0,lt=0;v.addEventListener('pointerdown',a=>{if(a.button||e<1)return;px=a.clientX;keo=0;lt=a.timeStamp;vt=no=0;giu=true});
 v.addEventListener('pointermove',a=>{if(px===null)return;const d=a.clientX-px,h=Math.max(1,a.timeStamp-lt);px=a.clientX;lt=a.timeStamp;keo+=Math.abs(d);if(keo>6&&!v.hasPointerCapture(a.pointerId))v.setPointerCapture(a.pointerId);vt=vt*.6+d/h*.4;x+=d;dat()});
 for(const k of['pointerup','pointercancel'])v.addEventListener(k,a=>{if(px===null)return;px=null;giu=false;if(a.timeStamp-lt>90)vt=0;vt=Math.max(-2,Math.min(2,vt));cu=0;goi()});
 v.addEventListener('click',a=>{if(keo>6){a.preventDefault();a.stopPropagation()}},true);v.addEventListener('dragstart',a=>a.preventDefault());
 v.addEventListener('focusin',a=>{if(!a.target.matches(':focus-visible'))return;const f=[...t.children].findIndex(c=>c.contains(a.target));v.scrollLeft=0;if(f>=0){x=W-f*W/n+16;dat()}})};
if(!calm){
 {const v=$('mq'),t=v.firstElementChild;v.classList.add('dai');dai(v,t,()=>[Math.max(240,Math.min(340,innerWidth*.25)),16])}
 {const v=document.querySelector('.tv');if(v&&v.children.length>2){const S=v.closest('section'),I=v.parentNode,t=document.createElement('div'),A=[...v.children],n=A.length;t.className='tvr';A.forEach(a=>a.querySelector('svg')?.setAttribute('preserveAspectRatio','xMidYMid slice'));t.append(...A);v.append(t);
  const kb=document.querySelector('.kb').cloneNode(true),em=kb.querySelector('em');kb.setAttribute('aria-hidden','true');I.append(kb);
  let W=0,w=0,d=0,K=1,T=0,pt=0,x=0,q=0,no=-1,e=0,rong=0;const CHO=70;
  const set=()=>{rong=innerWidth;const m=rong<=900,g=m?16:28,day=m?70:0;S.classList.remove('co-ghim');S.style.height='';v.classList.add('ghim');v.scrollLeft=0;kb.hidden=false;w=m?Math.min(rong*.68,280):310;v.style.setProperty('--g',g+'px');v.style.setProperty('--w',w+'px');v.style.setProperty('--ca',w+'px');v.classList.remove('luot');
   const con=innerHeight-64-day-20;S.classList.remove('gon');const w0=w;let h=I.offsetHeight,a=w;if(h-con>w*.3){S.classList.add('gon');h=I.offsetHeight}for(let i=0;i<4&&h>con;i++){a=Math.max(118,a-(h-con));w=Math.min(w0,Math.max(m?200:190,a/.72));v.style.setProperty('--w',w+'px');v.style.setProperty('--ca',a+'px');h=I.offsetHeight}
   W=w+g;d=n*W-g-I.clientWidth;K=m?.72:1;T=0;
   if(h>con+2||d<24){d=0;kb.hidden=true;t.style.transform='';if(h>con+2){v.classList.remove('ghim');v.classList.add('luot');S.classList.remove('gon');v.style.setProperty('--w',(w=w0)+'px');for(const f of A)f.style.transform=f.style.opacity='';e=1}return}
   T=64+Math.max(10,(innerHeight-64-day-h)/2);const c=getComputedStyle(S);pt=parseFloat(c.paddingTop);S.style.setProperty('--T',T+'px');S.style.height=pt+h+d*K+CHO*2+parseFloat(c.paddingBottom)+'px';S.classList.add('co-ghim')};
  const di=()=>T?Math.max(0,Math.min(d,(T-S.getBoundingClientRect().top-pt-CHO)/K)):0;
  const bung=()=>{const b=I.clientWidth/2;A.forEach((f,i)=>{const o=i*W+w/2,u=Math.max(0,Math.min(1,(e-Math.min(.35,o/I.clientWidth*.35))/.65)),r=(1-u)**3;f.style.transform=r?`translateX(${(b-o)*r}px) rotate(${((i*37)%23-11)*r}deg) scale(${1-.25*r})`:'';f.style.opacity=o>I.clientWidth+W?0:Math.min(1,u*5)})};
  const ve=()=>{q=0;const r=v.getBoundingClientRect();if(r.top>innerHeight*1.4||r.bottom<-innerHeight*.4){x=di();}
   const y=di();x+=(y-x)*.22;if(Math.abs(y-x)<.3)x=y;t.style.transform=d?`translate3d(${-x}px,0,0)`:'';
   if(e<1){const p=Math.max(0,Math.min(1,(innerHeight*.9-r.top)/(innerHeight*.3)));e+=(p-e)*.14;if(p===1&&e>.985){e=1;for(const f of A)f.style.transform=f.style.opacity=''}else bung();if(Math.abs(p-e)>.002)goi()}
   if(d){const p=x/d,k=1+Math.round(p*(n-1));kb.style.setProperty('--p',p);if(k!==no){no=k;em.textContent=k+'/'+n}}
   if(x!==y)goi()};
  const goi=()=>{if(!q)q=requestAnimationFrame(ve)};
  set();if(e<1)bung();goi();addEventListener('scroll',goi,{passive:true});addEventListener('resize',()=>{if(rong!==innerWidth){set();goi()}});document.fonts?.ready.then(()=>{set();goi()});
  new IntersectionObserver((a,O)=>{if(a[0].isIntersecting){O.disconnect();t.querySelectorAll('img').forEach(i=>i.loading='eager')}},{rootMargin:'900px'}).observe(S);
  let px=null,keo=0;v.addEventListener('pointerdown',a=>{if(a.button||!d)return;px=a.clientX;keo=0});
  v.addEventListener('pointermove',a=>{if(px===null)return;const c=a.clientX-px;keo+=Math.abs(c);if(keo<6)return;if(!v.hasPointerCapture(a.pointerId))v.setPointerCapture(a.pointerId);px=a.clientX;const z=di();if((z<=0&&c>0)||(z>=d&&c<0))return;scrollBy({top:-c*K,behavior:'instant'})});
  for(const k of['pointerup','pointercancel'])v.addEventListener(k,()=>px=null);v.addEventListener('click',a=>{if(keo>6){a.preventDefault();a.stopPropagation()}},true);v.addEventListener('dragstart',a=>a.preventDefault());
  v.addEventListener('focusin',a=>{if(!d||!a.target.matches(':focus-visible'))return;v.scrollLeft=0;const i=A.findIndex(f=>f.contains(a.target));if(i>=0)scrollTo({top:scrollY+S.getBoundingClientRect().top+pt+CHO-T+Math.min(d,i*W)*K,behavior:'instant'})})}}}

await nghi();
/* ---------- Lộ trình từ số 0: xe chạy qua từng ngày theo tay kéo ---------- */
{const o=$('sd0'),p=o.querySelector('.r'),gg=o.querySelector('g'),im=o.querySelector('img'),n=+o.dataset.n,L=p.getTotalLength();
 gg.innerHTML=Array.from({length:n},(_,i)=>{const q=p.getPointAtLength(L*(i+.5)/n);return `<circle cx="${q.x.toFixed(1)}" cy="${q.y.toFixed(1)}" r="${n>30?8:12}"/>`}).join('');
 const c=[...gg.children],di=t=>{const q=p.getPointAtLength(L*t);im.style.left=q.x/6+'%';im.style.top=q.y/4.3+'%';im.style.scale=q.y>75&&q.y<275&&t>.3&&t<.72?'-1 1':'1 1';c.forEach((e,i)=>e.classList.toggle('on',(i+.5)/n<=t+.01))};
 if(calm)di(1);else{let k=0;const f=()=>{k=0;const b=o.getBoundingClientRect();if(b.bottom<-50||b.top>innerHeight+50)return;di(Math.max(.02,Math.min(1,(innerHeight*.85-b.top)/(innerHeight*.6))))};addEventListener('scroll',()=>{if(!k)k=requestAnimationFrame(f)},{passive:true});di(.02);f()}}
await nghi();
/* ---------- Xem trước video ---------- */
{const box=$('vp'),btn=$('vb');let n=0,t=0,seen=false,want=!calm;
 const load=()=>{if(seen)return;seen=true;for(const u of window.SITEC.khung.slice(1)){const m=new Image(506,724);m.src=u;m.alt='';box.insertBefore(m,box.querySelector('a'))}};
 const step=()=>{const a=box.querySelectorAll('img'),k=(n+1)%a.length;if(!a[k]?.complete)return;a[n].classList.remove('on');a[k].classList.add('on');n=k};
 const run=on=>{clearInterval(t);if(on){load();t=setInterval(step,760)}btn.textContent=want?'Dừng':'Chạy'};
 let vis=false;new IntersectionObserver(e=>{vis=e[0].isIntersecting;run(vis&&want)},{threshold:.25}).observe(box);btn.onclick=()=>{want=!want;run(vis&&want)}}

{let k=0,t=0;const m=[...document.querySelectorAll('[data-fr]')].map(e=>[e,[e.src,...JSON.parse(e.dataset.fr)]]);
 if(!calm&&m.length)new IntersectionObserver(e=>{clearInterval(t);if(e[0].isIntersecting){m.forEach(([,b])=>b.slice(1).forEach(x=>new Image().src=x));t=setInterval(()=>{k++;m.forEach(([e,b])=>e.src=b[k%b.length])},1100)}},{threshold:.2}).observe($('fr2'))}
await nghi();
/* ---------- Cuộn: luyện nói, đánh giá, thanh hành trình ---------- */
{const clamp=v=>Math.max(0,Math.min(1,v)),prog=e=>{const b=e.getBoundingClientRect();return clamp((64-b.top)/(b.height-innerHeight+64))};
 const sk=$('sk'),li=[...sk.querySelectorAll('li')],rs=$('rs'),rv=[...$('rv').children],rail=$('rail'),fill=rail.querySelector('i'),bk=rail.querySelector('div'),lab=rail.querySelector('em'),zl=$('zl'),tb=$('tb');
 const T=[['thu','Khởi hành'],['vi-sao-nan','Vì sao nản'],['cung','Lớp học'],['buoi-tour','Buổi tour'],['khoa','Khoá học'],['tu-so-0','Từ số 0'],['quy-trinh','Quy trình'],['video','Video'],['tu-hoc','Luyện nói AI'],['thanh-vien','Thành viên'],['danh-gia','Đánh giá'],['doi-tac','Đối tác'],['bai-viet','Bài viết'],['hoi','Hỏi đáp'],['dang-ky','Đăng ký']].filter(t=>$(t[0])&&!$(t[0]).hidden),Z=T.length-1,el=T.map(t=>$(t[0]));
 T.forEach((t,i)=>rail.insertAdjacentHTML('beforeend',`<a href="#${t[0]}" style="top:calc(22px + (100% - 44px)*${i/Z})" aria-label="${t[1]}"><span>${t[1]}</span></a>`));rail.append(bk);
 const dots=[...rail.querySelectorAll('a')];let q=0,off=0,last=-1;
 const upd=()=>{q=0;const wide=innerWidth>900;
  if(wide){const a=Math.min(3,Math.floor(prog(sk)*4));li.forEach((e,i)=>e.classList.toggle('on',i===a));
   const b=Math.min(rv.length-1,Math.floor(prog(rs)*rv.length));rv.forEach((e,i)=>{e.classList.toggle('out',i<b);e.style.setProperty('--k',Math.max(0,i-b))})}
  const y=innerHeight*.42,tp=el.map(e=>e.getBoundingClientRect().top);let i=0;while(i<Z&&tp[i+1]<=y)i++;
  const end=i<Z?tp[i+1]:document.documentElement.scrollHeight-scrollY,p=scrollY+innerHeight>=document.documentElement.scrollHeight-4?1:clamp((i+(i<Z?clamp((y-tp[i])/(end-tp[i])):0))/Z);
  fill.style.transform=`scaleY(${p})`;bk.style.top=`calc(22px + (100% - 44px)*${p})`;dots.forEach((d,k)=>d.classList.toggle('on',k<=p*Z+.02));lab.textContent=T[p===1?Z:i][1];
  const f=$('dang-ky').getBoundingClientRect();{const o=f.top<innerHeight*.75&&f.bottom>140;zl.classList.toggle('off',o);tb.classList.toggle('off',o||scrollY<innerHeight*.6)}};
 const ask=()=>{if(!q)q=requestAnimationFrame(upd)};
 addEventListener('scroll',()=>{ask();rail.classList.add('go');clearTimeout(off);off=setTimeout(()=>rail.classList.remove('go'),900)},{passive:true});addEventListener('resize',ask);upd();
 li.forEach((e,i)=>e.querySelector('button').onclick=()=>{if(innerWidth>900){const b=sk.getBoundingClientRect();scrollTo({top:scrollY+b.top-64+(b.height-innerHeight+64)*(i+.5)/4,behavior:calm?'auto':'smooth'})}});}

await nghi();
/* ---------- Vòng ổ gà: kéo trang thì đường quay, xe tới ổ nào tựa đề ổ đó bật lên ---------- */
{const sec=$('vi-sao-nan'),ok=matchMedia('(min-height:480px) and (prefers-reduced-motion:no-preference)');
 if(sec&&!sec.hidden){
  const t=sec.querySelector('.nt'),q=sec.querySelector('.nq'),x=sec.querySelector('.nx'),og=[...sec.querySelectorAll('.og')],li=[...sec.querySelectorAll('.nk li')],nut=[...sec.querySelectorAll('.nm button')],
   DUNG=21,DI=.42,N=5.35,em=v=>v<.5?2*v*v:1-2*(1-v)*(1-v);let cur=null,raf=0,cu=-2,truoc=0;
  const dich=()=>{const b=t.getBoundingClientRect(),vh=innerHeight-64,vao=Math.max(0,Math.min(1,(innerHeight-b.top)/vh)),u=Math.max(0,Math.min(1,(64-b.top)/(b.height-vh)))*N;
   if(u<=0)return DUNG+62*(1-em(vao));
   const i=Math.min(5,Math.floor(u)),f=u-i;return DUNG-72*(i?i-1+em(Math.min(1,f/(i>4?.35:DI))):0)};
  const ve=()=>{raf=0;const d=dich();if(cur===null||Math.abs(d-cur)>200)cur=d;cur+=(d-cur)*.14;if(Math.abs(d-cur)<.03)cur=d;
   q.style.setProperty('--q',cur+'deg');let nay=0,xoay=0;
   og.forEach((g,i)=>{const a=cur+i*72;g.lastElementChild.setAttribute('transform',`rotate(${-a})`);const e=Math.exp(-(a/6)*(a/6));nay-=e*9;xoay+=e*a*-1.1;g.classList.toggle('xong',a<14)});
   x.style.setProperty('--ny',nay+'px');x.style.setProperty('--nr',xoay+'deg');x.classList.toggle('chay',Math.abs(cur-truoc)>.12);truoc=cur;
   const k=Math.max(0,Math.min(4,Math.floor((DUNG+9-cur)/72)));
   if(k!==cu){cu=k;[li,nut,og].forEach(l=>l.forEach((e,i)=>{e.classList.toggle('on',i===k);if(l!==og)e.classList.toggle(l===li?'qua':'xong',i<k)}));nut.forEach((e,i)=>e.setAttribute('aria-current',i===k))}
   if(cur!==d||x.classList.contains('chay'))raf=requestAnimationFrame(ve)};
  const goi=()=>{if(!raf&&sec.classList.contains('quay')){const b=sec.getBoundingClientRect();if(b.top<innerHeight+200&&b.bottom>-200)raf=requestAnimationFrame(ve)}};
  const gon=()=>li.forEach(l=>{const s=l.querySelector('h3 span'),r=document.createRange();s.style.cssText='';if(!sec.classList.contains('quay'))return;s.style.cssText='animation:none;rotate:0deg';r.selectNodeContents(s);const w=r.getBoundingClientRect().width,c=getComputedStyle(s);s.style.cssText=`width:${Math.ceil(w+parseFloat(c.paddingLeft)*2)+1}px;box-sizing:border-box`});
  const bat=()=>{sec.classList.toggle('quay',ok.matches);cur=null;gon();if(ok.matches)ve()};document.fonts?.ready.then(gon);let rong=innerWidth;addEventListener('resize',()=>{if(rong!==innerWidth){rong=innerWidth;gon()}});
  nut.forEach((e,i)=>e.onclick=()=>{const b=t.getBoundingClientRect();scrollTo({top:scrollY+b.top-64+(b.height-innerHeight+64)*(i?i+.62:.3)/N,behavior:'smooth'})});
  addEventListener('scroll',goi,{passive:true});addEventListener('resize',goi);ok.addEventListener('change',bat);bat()}}

await nghi();
/* ---------- Phần ngoài tầm mắt thì cho hiệu ứng nghỉ ---------- */
if(window.IntersectionObserver){const O=new IntersectionObserver(a=>a.forEach(e=>e.target.classList.toggle('nghi',!e.isIntersecting)),{rootMargin:'160px'});document.querySelectorAll('.hero,main section,#troi img').forEach(e=>O.observe(e))}
/* ---------- Slide điểm nhấn của từng khoá: đứng yên, thẻ chạy ngang theo tay kéo ---------- */
{const K=[...document.querySelectorAll('.ks')].map(w=>({w,p:w.querySelector('.kp'),r:w.querySelector('.kr'),b:w.querySelector('.kb'),f:[...w.querySelectorAll('figure')],d:0}));let ow=0,q=0;const calmK=matchMedia('(prefers-reduced-motion:reduce)').matches;
 const run=()=>{q=0;for(const o of K){const b=o.w.getBoundingClientRect();if(b.top>innerHeight*1.5||b.bottom<-innerHeight/2)continue;if(o.d)o.r.scrollLeft=Math.max(0,Math.min(o.d,o.t-b.top-o.g));const m=o.r.scrollWidth-o.r.clientWidth,x=m>0?o.r.scrollLeft/m:1,n=Math.round(x*(o.f.length-1));
   o.b.style.setProperty('--p',x);if(n!==o.n){o.n=n;o.b.lastChild.textContent=n+1+'/'+o.f.length;o.f.forEach((e,i)=>e.classList.toggle('on',i===n))}}};
 const set=()=>{if(innerWidth===ow)return;ow=innerWidth;for(const o of K){o.w.classList.remove('on');o.w.style.height='';o.d=0;const h=o.p.offsetHeight,d=o.r.scrollWidth-o.r.clientWidth;
   if(calmK||d<24||h+80>innerHeight)continue;o.g=innerHeight*.06;o.d=d;o.w.classList.add('on');o.p.style.setProperty('--h',h+'px');const s=getComputedStyle(o.w);o.w.style.height=h+d+o.g*2+parseFloat(s.paddingTop)+parseFloat(s.paddingBottom)+'px';o.t=parseFloat(getComputedStyle(o.p).top)-parseFloat(s.paddingTop)}
  run();window.ScrollTrigger?.refresh?.()};
 for(const o of K){let x=0,y=0,on=0;o.r.addEventListener('scroll',()=>{if(!o.d&&!q)q=requestAnimationFrame(run)},{passive:true});
  o.r.addEventListener('touchstart',e=>{x=e.touches[0].clientX;y=e.touches[0].clientY;on=0},{passive:true});
  o.r.addEventListener('touchmove',e=>{if(!o.d)return;const a=e.touches[0].clientX,b=e.touches[0].clientY;if(!on&&Math.abs(a-x)>8)on=Math.abs(a-x)>Math.abs(b-y)?1:2;if(on===1){scrollBy({top:x-a,behavior:'instant'});x=a}},{passive:true});
  o.r.addEventListener('keydown',e=>{const k={ArrowRight:1,ArrowLeft:-1}[e.key];if(k&&o.d){e.preventDefault();scrollBy({top:k*o.d/(o.f.length-1),behavior:'smooth'})}})}
 addEventListener('scroll',()=>{if(!q)q=requestAnimationFrame(run)},{passive:true});addEventListener('resize',set);set();document.fonts?.ready.then(()=>{ow=0;set()})}

await nghi();
/* ---------- Điện thoại: slide ngang chạy theo tay kéo ---------- */
if(!matchMedia('(prefers-reduced-motion:reduce)').matches){
 const L=['.cw','.pile','.qt','.fr2','.st4','.rv'].map(q=>({e:document.querySelector(q),w:null,d:0}));let ow=0,q=0;
 const NG=.72;/* kéo 0,72 quãng dọc là đi hết slide, trang đỡ dài */ const top=o=>parseFloat(getComputedStyle(o.e).top)||70;
 const run=()=>{q=0;for(const o of L)if(o.w){const t=top(o),b=o.w.getBoundingClientRect(),x=Math.max(0,Math.min(o.d,(t-b.top-20)/NG));if(b.top<innerHeight*2&&b.bottom>-innerHeight){o.e.scrollLeft=x;o.b.style.setProperty('--p',Math.max(.08,x/o.d));o.h.classList.toggle('on',b.top<=t+1&&b.bottom>t+o.e.offsetHeight-1);o.c.textContent=1+Math.round(x/o.d*(o.n-1))+'/'+o.n;
   /* phần chữ trôi lên thì mờ dần khi chạm tiêu đề đang đứng */
   const y=o.t.getBoundingClientRect().bottom;for(const m of o.m)m.style.opacity=Math.max(0,Math.min(1,(m.getBoundingClientRect().top-y+22)/22))}}};
 const bo=o=>{if(!o.w)return;o.w.replaceWith(o.e);o.w=null;o.e.classList.remove('hzt');o.e.scrollLeft=0;for(const m of o.m)m.style.opacity='';o.k.style.marginTop=o.k0;o.t.style.marginBottom=o.t0;o.t.classList.remove('dau');if(o.ban)o.t.remove()};
 const set=()=>{const kk=innerWidth;if(kk===ow)return;ow=kk;L.forEach(bo);for(const o of L){
   if(innerWidth>900||!o.e.offsetHeight)continue;const h2=o.e.closest('section').querySelector('h2');o.ban=o.e.matches('.fr2');
   /* dải video nằm xa tiêu đề nên cho tiêu đề hiện lại ngay trên dải */
   if(o.ban){o.t=document.createElement('div');o.t.className='dau2';o.t.setAttribute('aria-hidden','true');o.t.innerHTML=h2.innerHTML.replace(/<br[^>]*>/g,' ');o.e.before(o.t)}else o.t=h2;
   const hh=o.e.offsetHeight,d=o.e.scrollWidth-o.e.clientWidth,tt=o.t.offsetHeight;
   if(d<24||tt+hh+100>innerHeight){if(o.ban)o.t.remove();continue}
   const m=getComputedStyle(o.e).marginTop,w=document.createElement('div');w.className='hz';o.e.before(w);w.style.marginTop=m;
   o.h=document.createElement('div');o.h.className='hzh';o.h.setAttribute('aria-hidden','true');o.h.innerHTML='<i></i>';o.c=o.h.firstChild;o.b=document.createElement('div');o.b.className='hzb';w.append(o.h,o.e,o.b);o.e.classList.add('hzt');
   o.n=o.e.querySelectorAll(o.ban?'ul:first-child li':':scope>*:not(.qe)').length;o.d=o.e.scrollWidth-o.e.clientWidth;const h=o.e.offsetHeight;w.style.height=h+o.d*NG+60+'px';o.w=w;
   /* tiêu đề đứng yên và rời đi đúng lúc với slide */
   let c=o.t.parentNode;while(getComputedStyle(c).display==='contents')c=c.parentNode;
   for(const x of [w,o.t]){x.style.setProperty('--hh',h+'px');x.style.setProperty('--tt',tt+'px')}
   o.k=o.t.nextElementSibling;o.k0=o.k.style.marginTop;o.t0=o.t.style.marginBottom;
   const g=o.k.getBoundingClientRect().top-o.t.getBoundingClientRect().bottom,M=h+18+c.getBoundingClientRect().bottom-parseFloat(getComputedStyle(c).paddingBottom)-w.getBoundingClientRect().bottom;
   o.t.style.marginBottom=M+'px';o.k.style.marginTop=g-M+'px';
   o.t.classList.add('dau');o.m=[];for(let x=o.t.nextElementSibling;x&&x!==w;x=x.nextElementSibling)o.m.push(x)}run()};
 for(const o of L){let x=0,y=0,on=0;
  o.e.addEventListener('touchstart',e=>{x=e.touches[0].clientX;y=e.touches[0].clientY;on=0},{passive:true});
  o.e.addEventListener('touchmove',e=>{if(!o.w)return;const a=e.touches[0].clientX,b=e.touches[0].clientY;if(!on&&Math.abs(a-x)>8)on=Math.abs(a-x)>Math.abs(b-y)?1:2;if(on===1){scrollBy({top:(x-a)*NG,behavior:'instant'});x=a}},{passive:true});
  o.e.addEventListener('focusin',e=>{if(!o.w||!e.target.matches(':focus-visible'))return;const c=e.target.closest('article,figure,li,a'),x=c.offsetLeft-20,t=parseFloat(getComputedStyle(o.e).top);scrollTo({top:scrollY+o.w.getBoundingClientRect().top-t+20+Math.max(0,Math.min(o.d,x))*NG,behavior:'instant'})})}
 addEventListener('scroll',()=>{if(!q)q=requestAnimationFrame(run)},{passive:true});addEventListener('resize',set);set();document.fonts?.ready.then(()=>{ow=0;set()});
}

await nghi();
/* ---------- Mở thẳng link có #phần: trang giãn ra sau khi tải nên canh lại đúng chỗ, trừ khi khách đã tự kéo ---------- */
{let e=null;try{e=location.hash.length>1&&document.getElementById(decodeURIComponent(location.hash.slice(1)))}catch(_){}
 if(e&&performance.getEntriesByType('navigation')[0]?.type==='navigate'){let tu=0;const ev=['wheel','touchstart','keydown','pointerdown'],d=()=>{tu=1},toi=()=>{if(!tu)e.scrollIntoView({behavior:'instant',block:'start'})};
  ev.forEach(t=>addEventListener(t,d,{once:true,passive:true}));toi();document.fonts?.ready.then(()=>setTimeout(toi,30));const xong=()=>{toi();setTimeout(toi,350);setTimeout(()=>{toi();tu=1},900)};document.readyState==='complete'?xong():addEventListener('load',xong,{once:true})}}

await nghi();
/* ---------- Phiếu ---------- */
const vals={};let dot='';try{const x=JSON.parse(sessionStorage.getItem('stc_dot'));sessionStorage.removeItem('stc_dot');if(x){vals.course=course=KH[x.k-1]||'';dot=String(x.dot||'')}}catch(_){}const fld=(id,l,t='text',x='')=>`<label for="${id}">${l}<input id="${id}" type="${t}" ${x}></label>`,sel=(id,l,o)=>`<label for="${id}">${l}<select id="${id}">${o.map(v=>`<option>${esc(v)}</option>`).join('')}</select></label>`;
const form=()=>{const en=mode===1;$('m0').setAttribute('aria-pressed',!en);$('m1').setAttribute('aria-pressed',en);$('ff').lang=en?'en':'vi';
 $('ff').innerHTML=en?fld('ename','Your name','text','required autocomplete="name"')+fld('ephone','WhatsApp or email','text','required')+sel('etour','What would you like to see?',['Downtown walk','Cholon and the alleys','Street food at night'])+fld('edate','Date in Saigon','date')+fld('enote','Group size, diet, anything else')
 :fld('name','Tên của bạn','text','required autocomplete="name"')+fld('phone','Số điện thoại hoặc Zalo','tel','required autocomplete="tel"')+sel('course','Khoá quan tâm',['Chưa rõ, cần tư vấn',...KH])+sel('test','Muốn test ở đâu',['Online','Tại '+window.SITEC.dia_chi])+sel('slot','Giờ rảnh trong ngày',['Sáng 8–11h','Chiều 13–17h','Tối 18–21h']);
 if(!en&&dot)$('ff').insertAdjacentHTML('afterbegin',`<p class="dot">Bạn chọn đợt: <b>${esc(dot)}</b></p>`);
 $('send').textContent=en?'Send to Sitec':'Gửi đăng ký';$('fs').textContent=en?'We only use this to get in touch with you.':'Sitec nhận được ngay và liên hệ lại qua số này. Thông tin chỉ dùng để tư vấn cho bạn.';
 $('rl').textContent=en?window.SITEC.mo_ta_khach:window.SITEC.mo_ta_dk;
 if(!en&&course&&!vals.course)vals.course=course;$('ff').querySelectorAll('input,select').forEach(e=>{if(vals[e.id])e.value=vals[e.id]})};
$('m0').onclick=()=>{mode=0;form()};$('m1').onclick=()=>{mode=1;form()};
$('f').addEventListener('input',e=>{vals[e.target.id]=e.target.value;snap()});
document.addEventListener('click',e=>{const a=e.target.closest('[data-c]');if(a){vals.course=course=a.dataset.c;dot='';mode=0;$('done').hidden=true;$('f').hidden=false;form()}});
const bad=i=>{const en=mode===1,v=i.value.trim();if(i.required&&!v)return en?'Please fill this in.':i.id==='phone'?'Bạn cho Sitec xin số để hẹn lịch test nha.':'Bạn cho Sitec biết tên nha.';if(i.id==='phone'&&!/^(\+?84|0)\d{9}$/.test(v.replace(/[\s.()-]/g,'')))return'Số này chưa đúng. Ví dụ: 0912 345 678';return''};
const mark=i=>{const m=bad(i);let e=$(i.id+'-e');if(m&&!e){e=document.createElement('p');e.id=i.id+'-e';e.className='er';i.closest('label').after(e)}if(e){e.textContent=m;e.hidden=!m}i.toggleAttribute('aria-invalid',!1);if(m){i.setAttribute('aria-invalid','true');i.setAttribute('aria-describedby',e.id)}else i.removeAttribute('aria-describedby');return!m};
$('f').noValidate=true;$('f').addEventListener('input',e=>{if(e.target.hasAttribute('aria-invalid'))mark(e.target)});
const luc=Date.now();let dang=false;
$('f').addEventListener('submit',async e=>{e.preventDefault();if(dang)return;const ng=[...$('ff').querySelectorAll('input')].filter(i=>!mark(i));if(ng.length){ng[0].focus();return}
 const en=mode===1,T={...window.SITEC},v=i=>$(i)?$(i).value.trim():'',t=[...$('ff').querySelectorAll('label')].map(l=>[l.firstChild.textContent,l.lastElementChild.value]).filter(v=>v[1]).map(v=>v.join(': ')).concat(!en&&dot?['Đợt khai giảng: '+dot]:[]).join('\n'),nut=$('send'),cu=nut.textContent;T.dt=T.dt.replace(/ /g,'\u00A0');T.dt_qt=T.dt_qt.replace(/ /g,'\u00A0');
 dang=true;nut.disabled=true;nut.setAttribute('aria-busy','true');nut.textContent=en?'Sending…':'Đang gửi…';
 const d=en?{loai:'khach',ten:v('ename'),lien_he:v('ephone'),tour:v('etour'),ngay:v('edate'),ghi_chu:v('enote')}:{ten:v('name'),lien_he:v('phone'),khoa:$('course').selectedIndex?v('course'):'',noi_test:v('test'),gio:v('slot'),dot};
d.web=v('web');d.giay=Math.round((Date.now()-luc)/1e3);let ok=false;
 if(T.phieu){const h=new AbortController,q=setTimeout(()=>h.abort(),15000);try{const r=await fetch(T.phieu,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(d),signal:h.signal,credentials:'omit'});ok=r.ok&&(await r.json()).ok===true}catch(_){}clearTimeout(q)}
 dang=false;nut.disabled=false;nut.removeAttribute('aria-busy');nut.textContent=cu;
 const za=`<a class="hear" style="display:inline-flex;text-decoration:none" href="${T.zalo}" target="_blank" rel="noopener">${en?'Open Zalo':'Mở Zalo'}</a>`,D=$('done');$('f').hidden=true;D.hidden=false;
 D.innerHTML=ok?`<h3>${en?'Got it, thank you!':'Sitec đã nhận được rồi!'}</h3><p>${en?`We will contact you soon. In a hurry? Message us on Zalo: ${T.dt_qt}.`:`Sitec sẽ liên hệ với bạn qua số vừa để lại. Cần gấp thì nhắn Zalo ${T.dt} nha.`}</p><pre id="msg"></pre><div class="row">${za}</div>`
  :`<h3>${en?'Please send it on Zalo':'Bạn gửi giúp qua Zalo nha'}</h3><p>${en?`Our form is not working right now. Copy this and paste it to Sitec on Zalo: ${T.dt_qt}.`:`Phiếu chưa gửi thẳng được. Bấm Sao chép, mở Zalo Sitec ${T.dt} rồi dán vào tin nhắn.`}</p><pre id="msg"></pre><div class="row"><button type="button" class="btn" id="cp">${en?'Copy':'Sao chép'}</button><button type="button" class="hear" style="display:inline-flex" id="ed">${en?'Edit':'Sửa lại'}</button>${za}</div>`;
 $('msg').textContent=t;D.tabIndex=-1;D.focus({preventScroll:true});D.scrollIntoView({block:'center',behavior:calm?'auto':'smooth'});if(ok)return;
 $('cp').onclick=async()=>{try{await navigator.clipboard.writeText(t);$('cp').textContent=en?'Copied':'Đã sao chép'}catch(_){getSelection().selectAllChildren($('msg'))}};$('ed').onclick=()=>{D.hidden=true;$('f').hidden=false}});

await nghi();
/* ---------- Khởi động ---------- */
const snap=()=>{};
const start=d=>{if(d&&Array.isArray(d.ans)){cur=d.cur|0;ans=d.ans;end=!!d.end;mode=d.mode|0;course=d.course||'';Object.assign(vals,d.vals)}const e=end;cam.x=S[cur].x;go(cur);if(e){end=true;draw()}form();snap()};
start();
if(!calm&&window.ScrollTrigger){G.registerPlugin(ScrollTrigger);
 const mm=G.matchMedia();mm.add('(min-width:901px)',()=>{
  G.set('.lo figure',{scale:.93});G.timeline({scrollTrigger:{trigger:'#lo',start:'top 64px',end:'bottom bottom',scrub:.4,invalidateOnRefresh:true}}).to('.lo figure',{scale:1,rotation:0,ease:'none'},0).fromTo('.lo .hs span:nth-child(1)',{xPercent:-24},{xPercent:0,ease:'none'},0).fromTo('.lo .hs span:nth-child(3)',{xPercent:-10},{xPercent:0,ease:'none'},0).from('.lx.l',{x:()=>innerWidth*.24,scale:.6,rotation:7,duration:.3,ease:'power2.out'},.22).from('.lx.r',{x:()=>-innerWidth*.24,scale:.6,rotation:-6,duration:.3,ease:'power2.out'},.32);
  document.querySelectorAll('.gho').forEach(g=>G.fromTo(g,{x:90},{x:-90,ease:'none',scrollTrigger:{trigger:g.parentNode,start:'top bottom',end:'bottom top',scrub:.6}}));
  document.querySelectorAll('.fg .bb').forEach((b,i)=>G.from(b,{scale:.3,opacity:0,duration:.45,ease:'back.out(1.8)',delay:(i%2)*.45,transformOrigin:i%2?'100% 100%':'0 100%',scrollTrigger:{trigger:b.closest('article'),start:'top 45%'}}));
  G.from('#goi img',{y:120,ease:'none',scrollTrigger:{trigger:'#goi',start:'top 80%',end:'top 10%',scrub:.5}});
  G.from('.pile figure',{x:(i)=>(1.5-i)*innerWidth*.2,rotation:i=>(i-1.5)*7,ease:'none',scrollTrigger:{trigger:'.pile',start:'top 95%',end:'top 52%',scrub:.6}});
  document.querySelectorAll('.kh .fg img').forEach(m=>G.fromTo(m,{y:50,scale:.94},{y:0,scale:1,ease:'none',scrollTrigger:{trigger:m.closest('article'),start:'top 85%',end:'top 10%',scrub:.5}}))});
 mm.add('(max-width:900px)',()=>{[['.lx.l',1],['.lx.r',-1]].forEach(([q,k])=>G.from(q,{x:()=>k*innerWidth*.24,y:-90,scale:.7,rotation:k*5,ease:'power1.out',scrollTrigger:{trigger:'.lo figure',start:'bottom 92%',end:'bottom 52%',scrub:.4,invalidateOnRefresh:true}}))});
 document.querySelectorAll('.num b[data-n]').forEach(b=>{const o={v:0},n=+b.dataset.n;G.to(o,{v:n,duration:1.1,ease:'power2.out',onUpdate:()=>b.firstChild.data=Math.round(o.v),scrollTrigger:{trigger:b,start:'top 88%'}})});
 G.from('#jr',{x:()=>-innerWidth*1.05,duration:1.9,ease:'power3.out',scrollTrigger:{trigger:'#bay',start:'top 45%',end:'bottom top',toggleActions:'restart none none reset',invalidateOnRefresh:true}});
 /* xe rời đi: tính theo chỗ đứng thật của phần trên màn hình, nên trang dài ra hay vào thẳng giữa trang vẫn đúng */
 {const J=$('jp'),Y=$('bay');let k=0,v=0;const dich=()=>{const b=Y.getBoundingClientRect(),h=innerHeight,p=innerWidth>900?(h*.04-b.top)/(b.height-h*.14):(h*.44-b.bottom)/(h*.42);return Math.max(0,Math.min(1,p))},
  ve=()=>{k=0;const t=dich();v+=(t-v)*.16;if(Math.abs(t-v)<.002)v=t;J.style.transform=v?`translateX(${innerWidth*1.1*v*v}px)`:'';if(v!==t)k=requestAnimationFrame(ve)};
  const goi=()=>{if(!k&&dich()!==v)k=requestAnimationFrame(ve)};addEventListener('scroll',goi,{passive:true});addEventListener('resize',goi);goi()}
 /* trang dài ra hay ngắn lại (slide, ảnh, chữ vừa tải) thì tính lại chỗ bắt đầu của mọi hiệu ứng, kẻo chạy sớm */
 if(window.ResizeObserver){let H=0,h=0;new ResizeObserver(()=>{const n=document.documentElement.scrollHeight;if(Math.abs(n-H)<4)return;H=n;clearTimeout(h);h=setTimeout(()=>ScrollTrigger.refresh(true),120)}).observe(document.body)}
 G.to(bike,{y:-1.500,duration:.12,repeat:9,yoyo:true})}
}

})();
