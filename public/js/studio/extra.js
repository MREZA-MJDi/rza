window.$el = window.$el || (id => document.getElementById(id) || document.createElement('input'));
(function(){
var $=function(i){return $el(i)};
function esc(x){var d=document.createElement('div');d.textContent=x;return d.innerHTML}
function fa(n){return Number(n).toLocaleString('fa-IR')}
function names(){return{f:esc($('cd-f').value.trim()||'علی'),t:esc($('cd-t').value.trim()||'مینا')}}
var S=[['دنیای عادی','روزهای من ساده بود و آروم. هیچ‌چیز خاصی نمی‌خواستم.'],['دعوت به ماجرا','بعد تو اومدی، {t}. و همه‌چیز رنگ دیگه‌ای گرفت.'],['تردید','اولش می‌ترسیدم. مطمئن نبودم می‌تونم کنارت خوب باشم.'],['دیدار با راهنما','تو بهم یاد دادی گوش کنم و حرف دلم رو بزنم.'],['عبور از آستانه','قدم گذاشتم توی یه رابطه‌ی واقعی، با همه‌ی خوبی‌ها و بدی‌هاش.'],['آزمون‌ها و همراهان','روزهای خوب داشتیم. چند بار هم از هم دلخور شدیم.'],['نزدیک شدن به غار','کم‌کم حس کردم یه چیزی بین ما سنگین شده.'],['سخت‌ترین لحظه','اشتباه کردم و تو ناراحت شدی. این رو هیچ‌وقت نمی‌خواستم.'],['پاداش','تازه فهمیدم چی ارزش داره. همین که تو کنارم باشی.'],['راه برگشت','دارم برمی‌گردم. این بار آروم‌تر و با چشم باز.'],['رستاخیز','از اشتباهم درس گرفتم و خودم رو درست می‌کنم.'],['بازگشت با اکسیر','قولی که آوردم اینه: دیگه تکرار نمی‌کنم. {t} جان، منو می‌بخشی؟']];
var P=[['#e9dcae','#a9a98a','#51604f'],['#2d4c47','#6f8d7e','#1b2c2a'],['#c9d1c2','#9aa89a','#566a63'],['#3a2a2a','#7b6a58','#1c1818'],['#2a3b3a','#e6c26a','#101a1a'],['#9fb2a6','#61807a','#2b4543'],['#1f2b3d','#4f6c86','#121b27'],['#7a1f12','#d2562a','#2a0c08'],['#f1c25a','#c47e22','#4a2c10'],['#a9b8ae','#6e8680','#2e4442'],['#2c3e50','#60808f','#15212a'],['#f2cf74','#d6893a','#5a3314']];
var ring=$('cd-ring'),ctr=$('cd-ctr'),cur=0,tm=null,nodes=[],tpl='peace';
function scene(i,k){
 var s=i*9301+49297,p=P[i];
 function r(){s=(s*9301+49297)%233280;return s/233280}
 function mt(lo,hi){var a='0,100 ';for(var x=0;x<=100;x+=20)a+=x+','+(lo+r()*(hi-lo)).toFixed(1)+' ';return a+'100,100'}
 var id=k+i;
 return '<svg viewBox="0 0 100 100" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><defs><linearGradient id="'+id+'" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="'+p[0]+'"/><stop offset="1" stop-color="'+p[1]+'"/></linearGradient></defs><rect width="100" height="100" fill="url(#'+id+')"/><circle cx="'+(25+r()*50)+'" cy="26" r="11" fill="#fff" opacity=".4"/><polygon points="'+mt(30,52)+'" fill="'+p[1]+'" opacity=".75"/><polygon points="'+mt(48,66)+'" fill="'+p[2]+'" opacity=".85"/><rect y="88" width="100" height="12" fill="'+p[2]+'"/><g fill="#0d1a19"><circle cx="50" cy="73" r="3.2"/><path d="M45 90 L46.5 77 Q50 74 53.5 77 L55 90Z"/></g></svg>'
}
function blob(i){var s=i*131+7,a='';function r(){s=(s*9301+49297)%233280;return s/233280}
 for(var j=0;j<9;j++){var an=j/9*6.2832,rd=44+r()*6;a+=(50+rd*Math.sin(an)).toFixed(1)+'% '+(50-rd*Math.cos(an)).toFixed(1)+'%,'}
 return 'polygon('+a.slice(0,-1)+')'}
var logEl=$('cd-log');
function log(m){var li=document.createElement('li');li.className='flex items-start gap-2';li.innerHTML='<span class="text-limeNeon">●</span><span>'+m+'</span><time class="ms-auto text-[10px] text-gray-500 shrink-0">'+new Date().toLocaleTimeString('fa-IR',{hour:'2-digit',minute:'2-digit'})+'</time>';logEl.prepend(li);while(logEl.children.length>5)logEl.lastChild.remove()}
function slug(){var s=$('cd-f').value+'|'+$('cd-t').value+'|'+tpl,h=0;for(var i=0;i<s.length;i++)h=(h*31+s.charCodeAt(i))>>>0;return h.toString(36).slice(0,6)}
function link(){$('cd-link').textContent='rza.studio/c/'+slug()}
function boom(){for(var i=0;i<60;i++){var e=document.createElement('i');e.className='cd-cf';e.style.left=Math.random()*100+'vw';e.style.background=['#d99a2b','#b3402a','#2f5d5a','#fff'][i%4];e.style.animationDelay=Math.random()*.4+'s';document.body.appendChild(e);setTimeout(function(x){x.remove()},2600,e)}}
function build(){
 for(var i=0;i<12;i++){
  var a=i/12*6.2832,b=document.createElement('button');
  b.type='button';b.className='cd-nd todo';b.style.left=(50+39*Math.sin(a))+'%';b.style.top=(50-39*Math.cos(a))+'%';
  b.style.clipPath=blob(i);b.title=S[i][0];b.setAttribute('aria-label','مرحله '+(i+1)+': '+S[i][0]);
  b.innerHTML=scene(i,'cdn')+'<span class="bd">'+fa(i+1)+'</span>';
  (function(n){b.onclick=function(){stop();go(n)}})(i);
  ring.appendChild(b);nodes.push(b);
 }
 go(0);
}
function go(i){
 cur=i;var n=names();
 nodes.forEach(function(b,j){b.classList.toggle('cur',j===i);b.classList.toggle('todo',j>i)});
 var txt=S[i][1].replace(/\{t\}/g,n.t),h='<small>مرحله '+fa(i+1)+' از '+fa(12)+'</small><h4>'+S[i][0]+'</h4><p>'+txt+'</p>';
 if(i===11)h+='<div class="row"><button type="button" class="cd-yes">بخشیدمت</button><button type="button" class="cd-ghost">نه</button></div><small>از طرف '+n.f+'</small>';
 ctr.innerHTML=scene(i,'cdc')+'<div class="shade"></div><div class="tx">'+h+'</div>';
 var y=ctr.querySelector('.cd-yes'),no=ctr.querySelector('.cd-ghost');
 if(y){
  y.onclick=function(){stop();boom();ctr.querySelector('.tx').innerHTML='<h4>ممنون، '+n.t+' جان</h4><p>سفر ما تازه شروع شده. جواب تو برای '+n.f+' فرستاده شد.</p>';log('«'+n.t+'» نامه‌ی آشتی را باز کرد و «بخشیدمت» زد ❤')};
  var run=function(e){if(e)e.preventDefault();no.style.transform='translate('+(Math.random()*40-20)+'cqw,'+(Math.random()*8-4)+'cqw)'};
  no.addEventListener('pointerenter',run);no.addEventListener('touchstart',run,{passive:false});no.onclick=run;
 }
}
function stop(){clearInterval(tm);tm=null;$('cd-go').textContent='شروع سفر'}
$('cd-go').onclick=function(){
 if(tm){stop();return}
 this.textContent='توقف';go(0);
 tm=setInterval(function(){if(cur>=11){stop();return}go(cur+1)},3400);
};
/* ---- دعوت‌نامه‌ی عروسی ---- */
function tick(){
 var v=new Date($('cd-d').value).getTime()-Date.now();if(isNaN(v)||v<0)v=0;
 $('wd-d').textContent=fa(Math.floor(v/864e5));$('wd-h').textContent=fa(Math.floor(v%864e5/36e5));
 $('wd-m').textContent=fa(Math.floor(v%36e5/6e4));$('wd-s').textContent=fa(Math.floor(v%6e4/1e3));
}
function wed(){
 var n=names(),d=new Date($('cd-d').value);if(isNaN(d))d=new Date();
 $('wd-names').innerHTML=n.f+' <span style="color:#d99a2b">&amp;</span> '+n.t;
 $('wd-date').textContent=d.toLocaleDateString('fa-IR',{weekday:'long',year:'numeric',month:'long',day:'numeric'})+' • ساعت '+d.toLocaleTimeString('fa-IR',{hour:'2-digit',minute:'2-digit'});
 tick();
}
function rsvp(yes){
 var g=esc($('wd-guest').value.trim()||'مهمان'),c=$('wd-n').value,n=names();
 $('wd-rsvp').classList.add('hidden');
 var p=$('wd-done');p.classList.remove('hidden');
 p.textContent=yes?'ممنون! حضورت ثبت شد و برای '+$('cd-f').value.trim()+' فرستاده شد.':'ممنون که خبر دادی. پیامت برای '+$('cd-f').value.trim()+' فرستاده شد.';
 if(yes)boom();
 log(yes?'«'+g+'» حضور را تأیید کرد ('+fa(c)+' نفر)':'«'+g+'» اعلام کرد نمی‌تواند بیاید');
}
$('wd-yes').onclick=function(){rsvp(true)};
$('wd-no').onclick=function(){rsvp(false)};
/* ---- تب‌ها و ادیتور ---- */
function show(t){
 tpl=t;stop();
 $('cd-peace').classList.toggle('hidden',t!=='peace');$('cd-wedding').classList.toggle('hidden',t!=='wedding');
 document.querySelectorAll('.cd-tab').forEach(function(b){var on=b.getAttribute('data-tpl')===t;b.classList.toggle('on',on);b.setAttribute('aria-selected',on)});
 link();
}
document.querySelectorAll('.cd-tab').forEach(function(b){b.onclick=function(){show(b.getAttribute('data-tpl'))}});
['cd-f','cd-t','cd-d'].forEach(function(id){$(id).addEventListener('input',function(){go(cur);wed();link();$('wd-rsvp').classList.remove('hidden');$('wd-done').classList.add('hidden')})});
$('cd-copy').onclick=function(){
 var u='https://'+$('cd-link').textContent;
 function ok(){if(typeof showToast==='function')showToast('لینک کپی شد: '+u)}
 try{navigator.clipboard.writeText(u).then(ok,ok)}catch(e){ok()}
};
(function(){var d=new Date(Date.now()+45*864e5);d.setHours(19,0,0,0);var p=function(x){return String(x).padStart(2,'0')};
 $('cd-d').value=d.getFullYear()+'-'+p(d.getMonth()+1)+'-'+p(d.getDate())+'T19:00'})();
build();wed();show('peace');setInterval(tick,1000);
log('نمونه: «مینا» لینک کارت را باز کرد 👀');
})();
