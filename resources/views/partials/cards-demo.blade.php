@push('head')
<link rel="stylesheet" href="{{ asset('css/cards.css') }}">
@endpush
@verbatim
        <!-- ========================================================= -->
        <!-- کارت‌های لینکی: قالب «سفر ما» + دعوت‌نامه‌ی عروسی (دمو زنده) -->
        <!-- ========================================================= -->
        <section id="cards" class="space-y-7 scroll-mt-28">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
                <div class="space-y-2">
                    <span class="section-kicker text-amberTech text-[11px] font-bold" >RZA / LINK CARDS / LIVE DEMO</span>
                    <h2 class="text-3xl sm:text-5xl font-black leading-tight" >کارت‌های لینکی؛ از نامه‌ی آشتی تا دعوت‌نامه‌ی عروسی</h2>
                </div>
                <p class="text-sm text-gray-300 max-w-xl leading-7" >اسم‌ها را عوض کن و کارت را همان‌جا ببین. هر کارت یک لینک اختصاصی دارد و جواب طرف مقابل به فرستنده می‌رسد.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-8 torn-card cd-static rounded-3xl p-4 sm:p-6">
                    <div class="flex flex-wrap gap-2 mb-3" role="tablist">
                        <button type="button" role="tab" data-tpl="peace" class="cd-tab font-black text-xs sm:text-sm px-4 py-2 rounded-xl border-2 border-void">💌 سفر ما (آشتی)</button>
                        <button type="button" role="tab" data-tpl="wedding" class="cd-tab font-black text-xs sm:text-sm px-4 py-2 rounded-xl border-2 border-void">💍 دعوت‌نامه‌ی عروسی</button>
                        <span class="cd-tab-soon font-bold text-xs px-3 py-2 text-void/60">🎂 تولد • 💬 عذرخواهی • به‌زودی</span>
                    </div>

                    <div id="cd-peace">
                        <div id="cd-ring"><div id="cd-ctr"></div></div>
                        <div class="flex items-center justify-between gap-3 mt-3">
                            <button type="button" id="cd-go" class="cd-go font-black text-sm px-4 py-2.5 rounded-xl">شروع سفر</button>
                            <span class="text-[11px] text-void/60">ساخته‌شده با رِزآ</span>
                        </div>
                    </div>

                    <div id="cd-wedding" class="hidden">
                        <div class="cd-wed">
                            <svg class="cd-wed-art" viewBox="0 0 200 90" aria-hidden="true"><path d="M20 90V50a80 80 0 0 1 160 0v40" fill="none" stroke="#d99a2b" stroke-width="2"/><path d="M38 90V54a62 62 0 0 1 124 0v36" fill="none" stroke="#d99a2b" stroke-width="1" opacity=".6"/><circle cx="100" cy="30" r="9" fill="#d99a2b" opacity=".85"/><circle cx="104" cy="28" r="8" fill="#1d3837"/></svg>
                            <small>با شادی از شما دعوت می‌کنیم</small>
                            <h3 id="wd-names"></h3>
                            <p id="wd-date" class="cd-wed-date"></p>
                            <div class="cd-count" aria-live="off">
                                <div><b id="wd-d">۰</b><span>روز</span></div>
                                <div><b id="wd-h">۰</b><span>ساعت</span></div>
                                <div><b id="wd-m">۰</b><span>دقیقه</span></div>
                                <div><b id="wd-s">۰</b><span>ثانیه</span></div>
                            </div>
                            <div id="wd-rsvp" class="cd-rsvp">
                                <input id="wd-guest" aria-label="اسم مهمان" placeholder="اسم شما" value="مهمان عزیز">
                                <select id="wd-n" aria-label="تعداد نفرات"><option value="1">۱ نفر</option><option value="2" selected>۲ نفر</option><option value="3">۳ نفر</option><option value="4">۴ نفر</option></select>
                                <button type="button" id="wd-yes" class="cd-yes">حتماً میام</button>
                                <button type="button" id="wd-no" class="cd-ghost">نمی‌تونم</button>
                            </div>
                            <p id="wd-done" class="cd-wed-done hidden"></p>
                        </div>
                    </div>
                </div>

                <aside class="lg:col-span-4 space-y-4">
                    <div class="bg-white/5 border border-white/15 rounded-2xl p-5 space-y-3">
                        <h3 class="font-black text-lg">✎ ادیتور مشتری</h3>
                        <label class="block text-xs text-gray-300 font-bold">اسم فرستنده<input id="cd-f" value="علی" class="cd-in mt-1"></label>
                        <label class="block text-xs text-gray-300 font-bold">اسم طرف مقابل / عروس و داماد<input id="cd-t" value="مینا" class="cd-in mt-1"></label>
                        <label class="block text-xs text-gray-300 font-bold">تاریخ مراسم (برای قالب عروسی)<input id="cd-d" type="datetime-local" class="cd-in mt-1"></label>
                    </div>
                    <div class="bg-white/5 border border-white/15 rounded-2xl p-5 space-y-2">
                        <h3 class="font-black text-lg">🔗 لینک اختصاصی</h3>
                        <div class="flex items-center gap-2">
                            <code id="cd-link" dir="ltr" class="flex-1 min-w-0 truncate bg-black/40 border border-white/15 rounded-lg px-3 py-2 text-xs text-limeNeon font-mono"></code>
                            <button type="button" id="cd-copy" class="shrink-0 bg-limeNeon text-void font-black text-xs px-3 py-2 rounded-lg border-2 border-black">کپی</button>
                        </div>
                        <p class="text-[11px] text-gray-400 leading-6">آدرس نمونه است. در نسخه‌ی واقعی با دامنه‌ی خودت و ذخیره در دیتابیس ساخته می‌شود.</p>
                    </div>
                    <div class="bg-white/5 border border-white/15 rounded-2xl p-5 space-y-2">
                        <h3 class="font-black text-lg">🔔 اعلان‌های فرستنده</h3>
                        <ul id="cd-log" class="space-y-2 text-xs text-gray-300 leading-6" aria-live="polite"></ul>
                    </div>
                    <a href="{{ route('home') }}#request" class="block text-center w-full bg-limeNeon text-void font-black px-4 py-3 border-2 border-black shadow-[4px_4px_0px_#ff5e1a] hover:bg-orangeBlast transition-colors">سفارش کارت اختصاصی ←</a>
                </aside>
            </div>
        </section>


<script>
(function(){
var $=function(i){return document.getElementById(i)};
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
</script>

@endverbatim
