<section id="storefront" class="space-y-7 scroll-mt-28">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div class="space-y-2">
            <span class="section-kicker text-orangeBlast text-xs font-bold" data-i18n="store_kicker">DIGITAL PRODUCTS // TOOLS // ACCESS</span>
            <h2 id="store-main-title" class="text-3xl sm:text-5xl font-black text-parchment flex items-center gap-3 flex-wrap">
                <span data-i18n="store_prefix">فروشگاه</span>
                <span data-i18n="store_tools" class="text-limeNeon">ابزار و پکیج‌های دیجیتال</span>
                <span data-i18n="store_and">و</span>
                <span data-i18n="store_gifts" class="text-amberTech">دسترسی‌ها</span>
            </h2>
        </div>
        <p class="text-sm text-gray-300 max-w-xl leading-7" data-i18n="store_desc">پریست، افکت صوتی، گیفت‌کارت و پکیج پروژه؛ انتخاب کن، به سبد اضافه کن و تحویل بگیر.</p>
    </div>

    <!-- ویترین جعبه‌های کلکسیونی بالای فروشگاه با تصویرسازی حرفه‌ای‌تر -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-[#141414] p-5 sm:p-6 rounded-3xl border-2 border-white/15">
    <x-studio.cards.mascot-spark />

    <x-studio.cards.mascot-luma />
    </div>

        <!-- تب‌های فیلتر دسته‌بندی -->
        <div class="flex flex-wrap gap-2.5 bg-white/5 p-2 rounded-2xl border border-white/15">
            <button onclick="filterProducts('all')" data-tab="all" data-i18n="tab_all" class="filter-tab active-tab bg-limeNeon text-void font-extrabold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all">همه محصولات (۱۱)</button>
            <button onclick="filterProducts('tools')" data-tab="tools" data-i18n="tab_tools" class="filter-tab text-parchment hover:text-limeNeon font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all">🎬 ابزار و پکیج تدوین</button>
            <button onclick="filterProducts('giftcards')" data-tab="giftcards" data-i18n="tab_gifts" class="filter-tab text-parchment hover:text-limeNeon font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all">
                🎁 گیفت‌کارت و اشتراک
            </button>
            <button onclick="filterProducts('projectpacks')" data-tab="projectpacks" data-i18n="tab_projectpacks" class="filter-tab text-parchment hover:text-limeNeon font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all">
                🧩 پکیج پروژه و آموزش
            </button>
        </div>


































































    <x-studio.cards.featured-product />

    <div class="bg-white/5 border border-white/10 rounded-2xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div><h3 class="font-black" data-i18n="store_custom_title">محصول آماده می‌خواهی یا محصول اختصاصی؟</h3><p class="text-xs text-gray-400 mt-1" data-i18n="store_custom_desc">پکیج‌ها و دسترسی‌های آماده را از فروشگاه بردار؛ برای دعوت‌نامه، لینک هوشمند، مینی‌سایت یا پکیج اختصاصی درخواست ثبت کن.</p></div>
        <button onclick="openOrderModal(5)" class="shrink-0 bg-limeNeon text-void font-black px-4 py-2.5 border-2 border-black shadow-[3px_3px_0px_#ff5e1a]" data-i18n="store_custom_cta">سفارش محصول سفارشی</button>
    </div>

    <!-- گرید محصولات فروشگاه (ابزارهای تدوین + گیفت‌کارت‌ها) -->
    <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- کارت‌های محصول با جاوااسکریپت رندر می‌شوند -->
    </div>

</section>
