<!-- ستون کارت جزئیات مرحله انتخاب‌شده -->
<div class="lg:col-span-5">
    <div id="journey-detail-card" class="bg-void text-parchment rounded-3xl p-6 sm:p-8 border-4 border-void shadow-[8px_8px_0px_#ff5e1a] space-y-5 relative overflow-hidden">
        <div class="flex items-center justify-between border-b border-white/15 pb-4">
            <span id="detail-badge" class="bg-limeNeon text-void font-black text-xs px-3 py-1 rounded-full">مرحله ۱ از ۱۲</span>
            <span id="detail-code" class="font-mono text-xs text-amberTech">01 // ORDINARY WORLD</span>
        </div>

        <!-- تصویرسازی صحنه انتخاب‌شده -->
        <div id="detail-illustration" class="w-full h-48 rounded-2xl bg-[#18201d] border-2 border-white/10 flex items-center justify-center p-3 overflow-hidden">
            <!-- SVG داینامیک اینجا قرار می‌گیرد -->
        </div>

        <div class="space-y-2">
            <h3 id="detail-title" class="text-2xl sm:text-3xl font-black text-limeNeon">۱. دنیای عادی (The Ordinary World)</h3>
            <p id="detail-desc" class="text-sm text-gray-300 leading-relaxed"></p>
        </div>

        <!-- جعبه تکنیک و پریست پیشنهادی -->
        <div class="bg-white/5 border border-white/15 rounded-2xl p-4 space-y-2">
            <div class="flex items-center justify-between text-xs gap-2">
                <span data-i18n="label_tech" class="text-amberTech font-bold">🛠 تکنیک کلیدی استودیو:</span>
                <span id="detail-tech" class="font-mono text-parchment font-bold"></span>
            </div>
            <div class="flex items-center justify-between text-xs gap-2 pt-2 border-t border-white/10">
                <span data-i18n="label_preset" class="text-limeNeon font-bold">📦 ابزار پیشنهادی این مرحله:</span>
                <button onclick="scrollToStoreWithHighlight()" id="detail-preset-btn" class="underline hover:text-orangeBlast font-bold text-end"></button>
            </div>
        </div>

        <!-- دکمه‌های قبلی / بعدی برای گشتن در نقشه -->
        <div class="flex items-center justify-between pt-2">
            <button onclick="prevJourneyStep()" id="btn-prev-step" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold transition-colors">
                → قبلی
            </button>
            <div class="flex gap-1" id="journey-dots"></div>
            <button onclick="nextJourneyStep()" id="btn-next-step" class="px-4 py-2 rounded-xl bg-limeNeon text-void hover:bg-orangeBlast text-xs font-extrabold transition-colors">
                بعدی ←
            </button>
        </div>
    </div>
</div>
