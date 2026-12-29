/* Nút lọc theo khoá, và nhớ khoá khách vừa chọn để điền sẵn vào phiếu đăng ký */
{const n=document.querySelectorAll('.lk button');n.forEach(b=>b.onclick=()=>{n.forEach(x=>x.setAttribute('aria-pressed',x===b));document.querySelectorAll('.kg article').forEach(a=>a.hidden=!!b.dataset.l&&a.dataset.t!==b.dataset.l)});
document.addEventListener('click',e=>{const a=e.target.closest('a[data-k]');if(a)try{sessionStorage.setItem('stc_dot',JSON.stringify({k:+a.dataset.k,dot:a.dataset.dot||''}))}catch(_){}})}
