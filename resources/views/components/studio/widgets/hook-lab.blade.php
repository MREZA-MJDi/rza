<div class="lab-card rounded-2xl p-5 sm:p-6">
    <div class="flex items-center justify-between gap-4"><h3 class="font-black text-xl" data-i18n="tool_hook_title">آزمایشگاه ایده هوک ویدیو</h3><span class="font-mono text-orangeBlast text-xs">CONTENT / 02</span></div>
    <p class="text-xs text-gray-400 leading-6 mt-2" data-i18n="tool_hook_desc">موضوع ویدیو را وارد کن تا چند شروع پیشنهادی برای سناریو بسازی.</p>
    <label for="hook-topic" class="block text-xs text-gray-300 font-bold mt-4 mb-2" data-i18n="tool_hook_label">موضوع ویدیو یا محصول</label>
    <div class="flex flex-col sm:flex-row gap-2"><input id="hook-topic" type="text" maxlength="100" placeholder="مثلاً: طراحی سایت برای آموزشگاه" class="min-w-0 flex-1 bg-black/40 border border-white/20 text-parchment px-4 py-3 rounded-xl outline-none focus:border-limeNeon"><button onclick="generateHookIdeas()" class="bg-orangeBlast text-void font-black px-5 py-3 rounded-xl hover:bg-limeNeon transition-colors" data-i18n="tool_hook_button">ساخت ایده</button></div>
    <div id="hook-results" class="mt-4 space-y-2" aria-live="polite"><p class="text-xs text-gray-500" data-i18n="tool_hook_empty">ایده‌ها اینجا نمایش داده می‌شوند.</p></div>
</div>
