    <!-- ========================================================= -->
    <!-- مودال عمومی ثبت پروژه / خدمات / آموزش -->
    <!-- ========================================================= -->
    <div id="order-modal" class="fixed inset-0 bg-black/80 backdrop-blur-sm z-50 hidden items-center justify-center p-4">
        <div class="bg-parchment text-void w-full max-w-2xl max-h-[92vh] overflow-y-auto rounded-3xl border-4 border-void shadow-[10px_10px_0px_#c8f526]">
            <div class="bg-void text-parchment p-5 flex items-center justify-between sticky top-0 z-10">
                <div><span class="text-xs font-mono text-limeNeon">PROJECT INTAKE // RZA DIGITAL</span><h3 data-i18n="modal_title" class="font-black text-xl">تعریف پروژه با رِزآ</h3></div>
                <button type="button" onclick="closeOrderModal()" class="text-parchment hover:text-orangeBlast font-bold text-lg px-2" aria-label="بستن">✕</button>
            </div>
            <form id="studio-request-form" action="{{ route('studio.leads.store') }}" method="POST" onsubmit="submitStudioRequest(event)" class="p-5 sm:p-6 space-y-4">
                @csrf
                <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="hidden">
                <p id="request-error" role="alert" class="hidden text-sm font-bold text-red-700"></p>
                <p class="text-xs text-void/70 leading-6" data-i18n="modal_intro">چند مورد کوتاه را بنویس تا درخواستت را دقیق‌تر بررسی کنیم.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div><label for="request-brand" data-i18n="modal_brand_label" class="block text-xs font-extrabold mb-1.5">نام کسب‌وکار / پروژه</label><input id="request-brand" name="brand" type="text" required maxlength="100" placeholder="نام برند یا پروژه" class="w-full px-4 py-2.5 rounded-xl border-2 border-void bg-white font-bold text-sm focus:outline-none focus:border-orangeBlast"></div>
                    <div><label for="request-contact" data-i18n="modal_contact_label" class="block text-xs font-extrabold mb-1.5">راه ارتباطی</label><input id="request-contact" name="contact" type="text" required maxlength="120" placeholder="تلگرام / شماره / ایمیل" class="w-full px-4 py-2.5 rounded-xl border-2 border-void bg-white font-bold text-sm focus:outline-none focus:border-orangeBlast"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div><label for="modal-style-select" data-i18n="modal_style_label" class="block text-xs font-extrabold mb-1.5">چه خدمتی نیاز داری؟</label><select id="modal-style-select" name="service" class="w-full px-3 py-2.5 rounded-xl border-2 border-void bg-white font-bold text-sm"></select></div>
                    <div><label for="modal-count-select" data-i18n="modal_count_label" class="block text-xs font-extrabold mb-1.5">مقیاس یا زمان‌بندی</label><select id="modal-count-select" name="scope" class="w-full px-3 py-2.5 rounded-xl border-2 border-void bg-white font-bold text-sm"></select></div>
                </div>
                <div><label for="request-brief" data-i18n="modal_brief_label" class="block text-xs font-extrabold mb-1.5">درباره نیاز یا مسئله‌ات توضیح بده</label><textarea id="request-brief" name="brief" rows="4" maxlength="2000" placeholder="چه چیزی می‌خواهی بسازیم، اصلاح کنیم یا رشد بدهیم؟" class="w-full px-4 py-3 rounded-xl border-2 border-void bg-white font-bold text-sm focus:outline-none focus:border-orangeBlast resize-y"></textarea></div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3"><span class="text-xs text-void/60" data-i18n="modal_notice">اطلاعات تماس فقط برای پیگیری همین درخواست استفاده می‌شود.</span><button type="submit" data-i18n="modal_submit" class="bg-orangeBlast text-void font-black px-6 py-3.5 rounded-xl btn-brutal hover:bg-limeNeon text-sm sm:text-base">ثبت بریف پروژه ←</button></div>
            </form>
        </div>
    </div>
