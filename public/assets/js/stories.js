const filters = document.querySelectorAll('.filters button');
const entries = document.querySelectorAll('article');
filters.forEach((filter,index)=>{
  filter.onclick=()=>{
    filters.forEach(button=>button.setAttribute('aria-pressed',String(button===filter)));
    entries.forEach(entry=>entry.hidden=index!==0 && entry.dataset.type!==filter.textContent);
    window.scrollTo({top:document.querySelector('#entries').getBoundingClientRect().top + scrollY - document.querySelector('.filters').offsetHeight});
  };
});
const viewer=document.querySelector('#media');
let album=[], current=0, startX=0;
function showPhoto(step){
  current=(current+step+album.length)%album.length;
  const source=album[current];
  const image=viewer.querySelector('img');
  image.src=source.src;
  image.alt=source.alt;
  viewer.querySelector('output').textContent=source.closest('article').querySelector('h2').textContent+' · '+(current+1)+' / '+album.length;
}
document.querySelectorAll('.prints button').forEach(button=>{
  button.onclick=()=>{
    album=[...button.parentElement.querySelectorAll('img')];
    current=album.indexOf(button.querySelector('img'));
    viewer.querySelectorAll('.next,.prev').forEach(arrow=>arrow.hidden=album.length===1);
    showPhoto(0);
    viewer.showModal();
  };
});
viewer.querySelector('.close').onclick=()=>viewer.close();
viewer.querySelector('.next').onclick=()=>showPhoto(1);
viewer.querySelector('.prev').onclick=()=>showPhoto(-1);
viewer.onkeydown=e=>{
  if(e.key==='ArrowRight')showPhoto(1);
  if(e.key==='ArrowLeft')showPhoto(-1);
};
viewer.ontouchstart=e=>startX=e.touches[0].clientX;
viewer.ontouchend=e=>{
  const delta=e.changedTouches[0].clientX-startX;
  if(Math.abs(delta)>55)showPhoto(delta<0?1:-1);
};
