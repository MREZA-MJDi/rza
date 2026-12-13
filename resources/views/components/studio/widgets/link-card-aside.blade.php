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
        <p class="text-xs text-gray-400 leading-6">آدرس نمونه است. در نسخه‌ی واقعی با دامنه‌ی خودت و ذخیره در دیتابیس ساخته می‌شود.</p>
    </div>
    <div class="bg-white/5 border border-white/15 rounded-2xl p-5 space-y-2">
        <h3 class="font-black text-lg">🔔 اعلان‌های فرستنده</h3>
        <ul id="cd-log" class="space-y-2 text-xs text-gray-300 leading-6" aria-live="polite"></ul>
    </div>
    <button type="button" onclick="openOrderModal(5)" class="w-full bg-limeNeon text-void font-black px-4 py-3 border-2 border-black shadow-[4px_4px_0px_#ff5e1a] hover:bg-orangeBlast transition-colors" data-i18n="cards_cta">سفارش کارت اختصاصی ←</button>
</aside>
