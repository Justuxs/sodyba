const $ = selector => document.querySelector(selector);
const photos = [...document.querySelectorAll('.grid img')];
const media = $('#media'), video = $('video'), request = $('#request');
let slide = 0, current = 0;
function showImage(target,index) {
  target.src = photos[index].src;
  target.alt = photos[index].alt;
}
function move(step) {
  if(media.open) {
    if(media.classList.contains('movie')) return;
    current = (current+step+photos.length)%photos.length;
    showImage($('#media img'),current);
  } else {
    slide = (slide+step+4)%4;
    $('.scene').hidden=slide!==0;
    $('.landscape canvas').hidden=true;
    document.querySelectorAll('.frames').forEach((group,i)=>group.hidden=slide!==i+1);
    landscape.dispatchEvent(new Event('scenechange'));
    $('#number').textContent = '0'+(slide+1);
    $('.line').style.setProperty('--progress',25*(slide+1)+'%');
  }
}
document.querySelectorAll('.prev,.next').forEach(button=>{
  button.onclick = ()=>move(button.classList.contains('prev')?-1:1);
});
photos.forEach((image,index)=>{
  image.parentElement.onclick = ()=>{
    current = index;
    media.classList.remove('movie');
    showImage($('#media img'),index);
    media.showModal();
  };
});
$('.film').onclick = ()=>{
  media.classList.add('movie');
  media.showModal();
  video.play().catch(()=>{});
};
media.onclose = ()=>{video.pause();video.currentTime=0};
let startX;
media.ontouchstart = event=>startX=event.touches[0].clientX;
media.ontouchend = event=>{
  const delta = event.changedTouches[0].clientX-startX;
  if(Math.abs(delta)>55) move(delta<0?1:-1);
};
function menu(open){
  $('#menu').classList.toggle('open',open);
  $('#toggle').setAttribute('aria-expanded',String(open));
}
$('#toggle').onclick=()=>menu(!$('#menu').classList.contains('open'));
document.addEventListener('click',e=>{if(!e.target.closest('#toggle')) menu(false)});
document.addEventListener('keydown',e=>{
  if(e.key==='Escape') menu(false);
  if(media.open && ['ArrowRight','ArrowLeft'].includes(e.key)) move(e.key==='ArrowRight'?1:-1);
});
document.querySelectorAll('.close').forEach(btn=>btn.onclick=()=>btn.closest('dialog').close());
const dateInput=$('.date input');
function renderDate(){
  $('.date b').textContent=dateInput.value||'YYYY-MM-DD';
}
dateInput.addEventListener('input',renderDate);
addEventListener('pageshow',renderDate);
const dropdowns=[...document.querySelectorAll('.dropdown')];
function closeChoices(){
  dropdowns.forEach(box=>{
    box.querySelector('.options').hidden=true;
    box.querySelector('.choice').setAttribute('aria-expanded','false');
  });
}
dropdowns.forEach(box=>{
  const trigger=box.querySelector('.choice'), list=box.querySelector('.options');
  const items=[...list.querySelectorAll('button')];
  function open(){
    closeChoices();
    list.hidden=false;
    trigger.setAttribute('aria-expanded','true');
    list.classList.toggle('above',box.getBoundingClientRect().bottom+list.offsetHeight+12>innerHeight && box.getBoundingClientRect().top>list.offsetHeight);
    (list.querySelector('[aria-pressed=true]')||items[0]).focus({preventScroll:true});
  }
  trigger.onclick=()=>list.hidden?open():closeChoices();
  items.forEach(item=>item.onclick=()=>{
    items.forEach(other=>other.setAttribute('aria-pressed',String(item===other)));
    trigger.querySelector('b').textContent=item.textContent;
    closeChoices();
    trigger.focus({preventScroll:true});
  });
  box.onkeydown=e=>{
    if(e.key==='Escape'){closeChoices();trigger.focus();return}
    if(!['ArrowDown','ArrowUp'].includes(e.key))return;
    e.preventDefault();
    if(list.hidden)return open();
    const next=items.indexOf(e.target)+(e.key==='ArrowDown'?1:-1);
    items[(next+items.length)%items.length].focus();
  };
  box.onfocusout=e=>{if(!box.contains(e.relatedTarget))closeChoices()};
});
document.addEventListener('pointerdown',e=>{if(!e.target.closest('.dropdown'))closeChoices()});
$('.bar').onsubmit=e=>{
  e.preventDefault();
  const values=[dateInput.value];
  for(const box of dropdowns){
    const value=box.querySelector('[aria-pressed=true]');
    if(!value){box.querySelector('.choice').click();return}
    values.push(value.textContent);
  }
  $('#summary').textContent=values.join(' · ');
  $('#success').hidden=true;
  $('#request form').hidden=false;
  request.showModal();
};
$('#request form').onsubmit=e=>{
  e.preventDefault();
  e.target.hidden=true;
  $('#success').hidden=false;
  $('#success a').focus();
};
request.onclose=()=>$('#request form').reset();

// Slinktis valdoma naršyklės. Vaizdo būseną apskaičiuojame pagal sekcijų padėtį.
const compact = matchMedia('(prefers-reduced-motion: reduce), (max-height:550px)');
const journey = $('.journey'), stage = $('.stage'), landscape = $('.landscape');
const story = $('.story'), dock = $('.dock'), intro = $('.intro');
const letters = [...document.querySelectorAll('h1 span')];
const panels = [...document.querySelectorAll('.panels article')];
const strips = [...document.querySelectorAll('.ribbons span')];
const tiles = photos.map(img=>img.parentElement);
const clamp = x=>Math.max(0,Math.min(1,x));
const ease = x=>x*x*(3-2*x);
const paragraph = $('.story p');
const words = paragraph.innerText.split(' ').map(word=>{
  const span=document.createElement('span');
  span.textContent=word+' ';
  return span;
});
paragraph.replaceChildren(...words);

function paintScroll(){
  painting=false;
  if(compact.matches) return;
  const h=stage.clientHeight;
  const t=clamp(-journey.getBoundingClientRect().top/(journey.offsetHeight-h));
  const progress=ease(clamp(t*1.55));
  const y=$('#erdves').getBoundingClientRect().top;
  const ribbon=$('.ribbons').getBoundingClientRect().top/h;
  const grid=$('.grid').getBoundingClientRect().top/h;
  const fade=clamp(1-t*2.7);
  journey.style.setProperty('--progress',progress);
  intro.style.opacity=fade;
  dock.style.opacity=clamp(1-t*1.7);
  dock.inert=t>.58;
  letters.forEach((letter,i)=>letter.style.setProperty('--shift',(-t*(105+i*29))+'%'));
  story.inert=t<.45;
  story.style.opacity=clamp((t-.45)*4);
  story.style.translate='0 '+(1-progress)*90+'px';
  words.forEach((word,i)=>word.style.opacity=.28+.72*clamp((t-.6)*4-i/words.length));
  strips.forEach((strip,i)=>strip.style.translate=(-35+(i?1:-1)*36*clamp(1-ribbon))+'vw 0');
  panels.forEach((panel,i)=>{
    const phase=-y/h-i;
    const enter=i?ease(clamp((phase+.76)/.52)):1;
    panel.style.clipPath='inset(0 '+(100-100*enter)+'% 0 0)';

    panel.querySelector('div').style.translate=(enter-1)*25+'vw 0';
  });
  tiles.forEach((tile,i)=>{
    const remaining=1-ease(clamp((1.1-grid)*1.6-(i%4)*.1));
    tile.style.transform='translateY('+remaining*100+'px) rotate('+remaining*(i%2?-8:8)+'deg)';
  });
}
let painting=false;
function refresh(){
  if(!painting){painting=true;requestAnimationFrame(paintScroll)}
}
addEventListener('scroll',refresh,{passive:true});
addEventListener('resize',refresh);
compact.addEventListener('change',()=>{
  [intro,dock,story,...words,...tiles,...strips,...panels,...document.querySelectorAll('.panels img,.panels article>div')].forEach(el=>el.removeAttribute('style'));
  letters.forEach(el=>el.style.removeProperty('--shift'));
  landscape.style.removeProperty('--mx');
  landscape.style.removeProperty('--my');
  story.inert=dock.inert=false;
  refresh();
});
refresh();
tiles.forEach(tile=>tile.onpointermove=e=>{
  if(compact.matches)return;
  const rect=tile.getBoundingClientRect();
  tile.style.setProperty('--x',e.clientX-rect.left+'px');
  tile.style.setProperty('--y',e.clientY-rect.top+'px');
});
stage.onpointermove=e=>{
  if(compact.matches||e.pointerType!=='mouse')return;
  landscape.style.setProperty('--mx',(0.5-e.clientX/innerWidth)*2+'%');
  landscape.style.setProperty('--my',(0.5-e.clientY/innerHeight)*2+'%');
};

// Static previews can outlive their build date.
const today = new Intl.DateTimeFormat('sv-SE', {
  timeZone:'Europe/Vilnius',year:'numeric',month:'2-digit',day:'2-digit'
}).format(new Date());
if(today>dateInput.min) dateInput.min=today;

// Let the embedded map fit its bounds again after a layout change.
const parkMap=$('.map');
let mapWidth=parkMap.clientWidth, mapResize;
new ResizeObserver(()=>{
  clearTimeout(mapResize);
  mapResize=setTimeout(()=>{
    if(Math.abs(parkMap.clientWidth-mapWidth)<30)return;
    mapWidth=parkMap.clientWidth;
    parkMap.src=parkMap.src;
  },300);
}).observe(parkMap);
