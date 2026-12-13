<div class="lab-card rounded-2xl p-5 sm:p-6">
    <div class="flex items-center justify-between gap-4"><h3 class="font-black text-xl" data-i18n="tool_seo_title">چک‌لیست آماده‌سازی صفحه برای سئو</h3><span class="font-mono text-limeNeon text-xs">SEO / 01</span></div>
    <p class="text-xs text-gray-400 leading-6 mt-2" data-i18n="tool_seo_desc">قبل از انتشار صفحه، موارد پایه را بررسی کن. این چک‌لیست جایگزین ممیزی کامل نیست.</p>
    <div class="mt-4 space-y-3 text-sm">
        <label class="flex items-start gap-3 cursor-pointer"><input class="tool-check mt-1 accent-limeNeon" type="checkbox" onchange="updateSeoChecklist()"><span data-i18n="tool_seo_1">عنوان روشن و متناسب با هدف جست‌وجو</span></label>
        <label class="flex items-start gap-3 cursor-pointer"><input class="tool-check mt-1 accent-limeNeon" type="checkbox" onchange="updateSeoChecklist()"><span data-i18n="tool_seo_2">توضیحات متا و آدرس خوانا</span></label>
        <label class="flex items-start gap-3 cursor-pointer"><input class="tool-check mt-1 accent-limeNeon" type="checkbox" onchange="updateSeoChecklist()"><span data-i18n="tool_seo_3">محتوای کامل و پاسخ مستقیم به نیاز کاربر</span></label>
        <label class="flex items-start gap-3 cursor-pointer"><input class="tool-check mt-1 accent-limeNeon" type="checkbox" onchange="updateSeoChecklist()"><span data-i18n="tool_seo_4">لینک داخلی و ساختار درست تیترها</span></label>
        <label class="flex items-start gap-3 cursor-pointer"><input class="tool-check mt-1 accent-limeNeon" type="checkbox" onchange="updateSeoChecklist()"><span data-i18n="tool_seo_5">نمایش موبایل، سرعت و دسترس‌پذیری</span></label>
    </div>
    <div class="mt-5"><div class="flex justify-between text-xs font-mono mb-2"><span data-i18n="tool_progress">پیشرفت چک‌لیست</span><span id="seo-checklist-count">0 / 5</span></div><div class="h-2 bg-white/10 rounded-full overflow-hidden"><div id="seo-checklist-bar" class="tool-progress h-full bg-limeNeon w-0"></div></div></div>
</div>
