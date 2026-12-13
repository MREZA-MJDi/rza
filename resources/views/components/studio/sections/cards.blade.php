<section id="cards" class="space-y-7 scroll-mt-28">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div class="space-y-2">
            <span class="section-kicker text-amberTech text-xs font-bold" data-i18n="cards_kicker">RZA / LINK CARDS / LIVE DEMO</span>
            <h2 class="text-3xl sm:text-5xl font-black leading-tight" data-i18n="cards_title">کارت‌های لینکی؛ از نامه‌ی آشتی تا دعوت‌نامه‌ی عروسی</h2>
        </div>
        <p class="text-sm text-gray-300 max-w-xl leading-7" data-i18n="cards_desc">اسم‌ها را عوض کن و کارت را همان‌جا ببین. هر کارت یک لینک اختصاصی دارد و جواب طرف مقابل به فرستنده می‌رسد.</p>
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
                    <span class="text-xs text-void/60">ساخته‌شده با رِزآ</span>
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

    <x-studio.widgets.link-card-aside />
    </div>
</section>
