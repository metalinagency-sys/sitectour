/* Mở, đóng menu điện thoại ở các trang con */
{const m=document.getElementById('mm');document.getElementById('mb').onclick=()=>m.showModal();m.addEventListener('click',e=>{if(e.target===m||e.target.closest('a,button'))m.close()})}
