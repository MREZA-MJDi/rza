<section id="pulse" class="space-y-6 scroll-mt-28">
    <div class="bg-[#1b1f15] border-2 border-limeNeon/40 p-6 sm:p-8 relative overflow-hidden">
        <div class="absolute -top-12 -end-10 w-56 h-56 rounded-full bg-limeNeon/10 blur-3xl pointer-events-none"></div>
        <div class="relative flex flex-col lg:flex-row lg:items-end justify-between gap-5">
            <div class="space-y-2">
                <span class="section-kicker text-limeNeon text-xs font-bold" data-i18n="pulse_kicker">RZA / DIGITAL PULSE / FAST RESPONSE</span>
                <h2 class="text-3xl sm:text-5xl font-black" data-i18n="pulse_title">اتفاق دیجیتال می‌افتد؛ ما روایتش می‌کنیم.</h2>
            </div>
            <p class="text-sm text-gray-300 max-w-xl leading-7" data-i18n="pulse_desc">از آپدیت ابزارهای هوش مصنوعی و تغییرات پلتفرم‌ها تا ترندهای طراحی، برنامه‌نویسی و تولید محتوا؛ رصد، بررسی منبع و تبدیل سریع موضوع به ویدیو یا محتوای قابل فهم.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-7 relative">
            <x-studio.cards.pulse color="orangeBlast" code="01 / AI & TOOLS" title-key="pulse_ai_title" title="هوش مصنوعی و ابزارهای تازه" desc-key="pulse_ai_desc" desc="چه چیزی منتشر شده؟ به چه درد می‌خورد؟ چطور باید از آن استفاده کرد؟" />
            <x-studio.cards.pulse color="limeNeon" code="02 / PLATFORMS" title-key="pulse_platform_title" title="تغییرات پلتفرم‌ها و الگوریتم‌ها" desc-key="pulse_platform_desc" desc="خبر را از منبع معتبر بررسی می‌کنیم و اثر عملی آن را توضیح می‌دهیم." />
            <x-studio.cards.pulse color="amberTech" code="03 / CREATOR CULTURE" title-key="pulse_creator_title" title="ترندهای محتوا و طراحی" desc-key="pulse_creator_desc" desc="ترند را فقط بازنشر نمی‌کنیم؛ آن را به ایده، سناریو و اجرای خلاق تبدیل می‌کنیم." />
        </div>
        <div class="mt-6 flex flex-wrap gap-3 items-center justify-between relative">
            <span class="text-xs text-gray-400" data-i18n="pulse_trust">اصل کار: سرعت همراه با راستی‌آزمایی؛ نه خبر هیجانی و بدون منبع.</span>
            <x-studio.ui.button variant="secondary" onclick="openOrderModal(2)" data-i18n="pulse_cta">پیشنهاد موضوع یا سفارش پوشش ترند</x-studio.ui.button>
        </div>
    </div>
</section>
