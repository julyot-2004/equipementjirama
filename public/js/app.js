document.addEventListener('DOMContentLoaded',()=>{
 const side=document.getElementById('sidebar'),toggle=document.getElementById('sidebarToggle'),back=document.getElementById('sidebarBackdrop');
 const close=()=>{side?.classList.remove('open');back?.classList.remove('show')};
 toggle?.addEventListener('click',()=>{side?.classList.toggle('open');back?.classList.toggle('show')});
 back?.addEventListener('click',close);document.querySelectorAll('.side-link').forEach(a=>a.addEventListener('click',close));
});
