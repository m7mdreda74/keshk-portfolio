/* SMELT enhancements — front-end only, DB/admin untouched. */
(function(){
"use strict";
var reduced=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
/* splash */
var splash=document.getElementById('smelt-splash');
function killSplash(){if(splash)splash.classList.add('done');}
if(splash){splash.addEventListener('click',killSplash);setTimeout(killSplash,reduced?50:2150);}
/* progress + cursor */
var prog=document.getElementById('smelt-progress'),cursor=document.getElementById('smelt-cursor'),mx=innerWidth/2,my=innerHeight/2,cx=mx,cy=my;
addEventListener('mousemove',function(e){mx=e.clientX;my=e.clientY;},{passive:true});
addEventListener('scroll',function(){var h=document.documentElement;if(prog)prog.style.width=(h.scrollTop/(h.scrollHeight-h.clientHeight)*100)+'%';},{passive:true});
(function loop(){cx+=(mx-cx)*.08;cy+=(my-cy)*.08;if(cursor){cursor.style.left=cx+'px';cursor.style.top=cy+'px';}requestAnimationFrame(loop);})();
/* ambient gold dust */
var dust=document.getElementById('smelt-dust');
if(dust&&!reduced){var dctx=dust.getContext('2d'),pts=[];
function sizeDust(){dust.width=innerWidth;dust.height=innerHeight;}
sizeDust();addEventListener('resize',sizeDust);
for(var i=0;i<70;i++)pts.push({x:Math.random()*innerWidth,y:Math.random()*innerHeight,r:Math.random()*1.8+.4,s:Math.random()*.35+.08,o:Math.random()*.6+.15});
(function drawDust(){if(!document.hidden){dctx.clearRect(0,0,dust.width,dust.height);pts.forEach(function(p){p.y-=p.s;if(p.y<-4){p.y=innerHeight+4;p.x=Math.random()*innerWidth;}dctx.beginPath();dctx.arc(p.x,p.y,p.r,0,7);dctx.fillStyle='rgba(229,192,121,'+p.o+')';dctx.fill();});}requestAnimationFrame(drawDust);})();}
function el(html){var t=document.createElement('template');t.innerHTML=html.trim();return t.content.firstChild;}
function photo(src,cls,alt){return el('<figure class="smelt-photo '+cls+'"><img src="'+src+'" alt="'+alt+'" loading="lazy"></figure>');}
var CODE="Route::middleware('auth:sanctum')\n  ->prefix('v1')\n  ->group(function () {\n    Route::apiResource(\n      'orders', OrderController::class\n    );\n    Route::post('payments/webhook',\n      [PaymentController::class, 'handle']\n    ); // idempotent ✓\n  });";
function typeTerm(pre){if(reduced){pre.textContent=CODE;return;}var i=0;(function tick(){pre.innerHTML=CODE.slice(0,i).replace(/</g,'&lt;')+'<span class="caret"></span>';i++;if(i<=CODE.length)setTimeout(tick,26);else setTimeout(function(){i=0;tick();},5200);})();}
function particles(hero){
  if(document.getElementById('smelt-keshk'))return;
  var cv=document.createElement('canvas');cv.id='smelt-keshk';hero.appendChild(cv);
  var ctx=cv.getContext('2d'),parts=[],targets=[];
  function build(){cv.width=hero.clientWidth;cv.height=190;var off=document.createElement('canvas');off.width=cv.width;off.height=190;var o=off.getContext('2d');
    o.font='700 '+Math.min(120,cv.width/6.2)+'px "Playfair Display",serif';o.textAlign='center';o.textBaseline='middle';o.fillText('KESHK',cv.width/2,95);
    var data=o.getImageData(0,0,off.width,off.height).data;targets=[];
    for(var y=0;y<off.height;y+=4)for(var x=0;x<off.width;x+=4)if(data[(y*off.width+x)*4+3]>128)targets.push([x,y]);
    var cap=innerWidth<768?800:2600;if(targets.length>cap){var step=targets.length/cap,n=[];for(var j=0;j<targets.length;j+=step)n.push(targets[Math.floor(j)]);targets=n;}
    parts=targets.map(function(t){return{x:Math.random()*cv.width,y:Math.random()*190,tx:t[0],ty:t[1],vx:0,vy:0};});}
  build();addEventListener('resize',build);
  if(reduced){ctx.fillStyle='rgba(229,192,121,.9)';targets.forEach(function(t){ctx.fillRect(t[0],t[1],2,2);});return;}
  (function draw(){var r=hero.getBoundingClientRect();if(r.bottom>0&&r.top<innerHeight&&!document.hidden){ctx.clearRect(0,0,cv.width,cv.height);
    parts.forEach(function(p){p.vx+=(p.tx-p.x)*.045;p.vy+=(p.ty-p.y)*.045;p.vx*=.86;p.vy*=.86;p.x+=p.vx;p.y+=p.vy;
      ctx.beginPath();ctx.arc(p.x,p.y,1.5,0,7);ctx.fillStyle='rgba(229,192,121,.85)';ctx.fill();});}
    requestAnimationFrame(draw);})();
}
var done={};
function enhance(){
  var logo=document.querySelector('.header .logo img');
  if(logo&&!done.logo){logo.src='/assets/img/smelt-logo.svg';done.logo=1;}
  var hero=document.getElementById('hero'),hc=document.querySelector('.hero-content');
  if(hero&&hc&&!done.hero){done.hero=1;
    var extra=el('<div class="smelt-hero-extra"></div>');
    extra.appendChild(photo('/assets/img/smelt-hero.svg','smelt-hero-photo','Mohamed Reda Keshk'));
    var term=el('<div class="smelt-terminal"><header><i></i><i></i><i></i><span>routes/api.php</span></header><pre></pre></div>');
    extra.appendChild(term);hc.appendChild(extra);typeTerm(term.querySelector('pre'));particles(hero);
    var marq=el('<div class="smelt-marquee" aria-hidden="true"><div>'+('<span>Laravel ✦ Vue.js ✦ SaaS ✦ ERP ✦ REST APIs ✦ Sanctum ✦ Filament ✦ Redis ✦ Payments ✦ </span>').repeat(4)+'</div></div>');
    hero.after(marq);}
  var prof=document.querySelector('#about .profile-img');
  if(prof&&!done.about){prof.src='/assets/img/smelt-about.svg';done.about=1;}
  var resume=document.querySelector('#resume .container.section-title');
  if(resume&&!done.resume){resume.after(photo('/assets/img/smelt-resume.svg','smelt-banner','Mohamed Reda Keshk'));done.resume=1;}
  var port=document.querySelector('#portfolio .container.section-title');
  if(port&&!done.port){port.after(photo('/assets/img/smelt-projects.svg','smelt-banner','Mohamed Reda Keshk'));done.port=1;}
  var contact=document.querySelector('#contact .container.section-title');
  if(contact&&!done.contact){contact.after(photo('/assets/img/smelt-contact.svg','smelt-banner wide','Mohamed Reda Keshk'));done.contact=1;}
}
enhance();
new MutationObserver(enhance).observe(document.body,{childList:true,subtree:true});
setInterval(enhance,1500);
})();
