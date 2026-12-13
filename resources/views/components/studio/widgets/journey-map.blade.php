<!-- ستون نقشه دایره‌ای ۱۲ مرحله‌ای -->
<div class="lg:col-span-7 flex flex-col items-center">

    <!-- نمای دایره‌ای برای تبلت و دسکتاپ -->
    <div class="hidden sm:block relative w-[560px] h-[560px] lg:w-[600px] lg:h-[600px] mx-auto select-none">
        <!-- حلقه هندسی و کیمیاگری پس‌زمینه -->
        <svg class="absolute inset-0 w-full h-full text-void/20 pointer-events-none" viewBox="0 0 600 600">
            <circle cx="300" cy="300" r="230" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="6 6"/>
            <circle cx="300" cy="300" r="155" fill="none" stroke="currentColor" stroke-width="1.5"/>
            <polygon points="300,70 499,415 101,415" fill="none" stroke="currentColor" stroke-width="1" opacity="0.45"/>
            <polygon points="300,530 499,185 101,185" fill="none" stroke="currentColor" stroke-width="1" opacity="0.45"/>
        </svg>

        <!-- هسته مرکزی نقشه (کوهستان، قهرمان با شنل و نماد مثلثی حرفه‌ای تصویر ۱) -->
        <div class="absolute inset-0 m-auto w-64 h-64 rounded-full bg-[#1a2824] border-4 border-void shadow-[0_0_0_6px_#e0a15e] flex flex-col items-center justify-center p-4 text-center text-parchment overflow-hidden">
            <svg class="w-40 h-32 mb-1" viewBox="0 0 180 140" fill="none">
                <defs>
                    <radialGradient id="moonGlow" cx="0.5" cy="0.5" r="0.5">
                        <stop offset="0%" stop-color="#f7f2e2"/>
                        <stop offset="80%" stop-color="#ded5be"/>
                        <stop offset="100%" stop-color="#c4b89b"/>
                    </radialGradient>
                    <linearGradient id="peakGrad" x1="0.5" y1="0" x2="0.5" y2="1">
                        <stop offset="0%" stop-color="#3c5e54"/>
                        <stop offset="100%" stop-color="#172420"/>
                    </linearGradient>
                </defs>
                <circle cx="90" cy="65" r="54" fill="url(#moonGlow)"/>
                <polygon points="22,132 32,96 42,132" fill="#131e1b"/>
                <polygon points="138,132 148,94 158,132" fill="#131e1b"/>
                <polygon points="28,135 90,32 152,135" fill="url(#peakGrad)"/>
                <polygon points="90,32 152,135 108,135" fill="#14211d" opacity="0.65"/>
                <!-- نماد مثلثی کیمیاگری بالای کوه -->
                <polygon points="90,15 122,72 58,72" stroke="#e0a15e" stroke-width="2.5" fill="none"/>
                <polygon points="90,31 112,72 68,72" stroke="#e0a15e" stroke-width="1.5" fill="none"/>
                <line x1="90" y1="11" x2="90" y2="82" stroke="#c8f526" stroke-width="2"/>
                <circle cx="90" cy="72" r="6" fill="#1a2824" stroke="#e0a15e" stroke-width="2"/>
                <!-- صخره و قهرمان با شنل نارنجی و شمشیر -->
                <polygon points="68,135 82,108 102,108 114,135" fill="#12140f"/>
                <path d="M87 95 Q70 96 63 106 L86 105 Z" fill="#c45d4f"/>
                <rect x="86" y="92" width="6" height="16" fill="#12140f"/>
                <circle cx="89" cy="88" r="4" fill="#12140f"/>
                <line x1="92" y1="98" x2="107" y2="83" stroke="#fff" stroke-width="2.6" stroke-linecap="round"/>
            </svg>
            <span id="center-step-num" class="text-xs font-mono text-limeNeon font-bold">مرحله ۰۱ از ۱۲</span>
            <h3 id="center-step-title" class="font-black text-sm text-parchment leading-snug mt-0.5">۱. دنیای عادی</h3>
            <p data-i18n="center_quote" class="text-xs text-amberTech mt-0.5 font-bold">«سفر خلق ریلز، پاداش واقعی است»</p>
        </div>

        <!-- ۱۲ نود تصویری پیرامون دایره (با JS پر می‌شود) -->
        <div id="radial-nodes-container" class="absolute inset-0"></div>
    </div>

    <!-- نمای ریسپانسیو برای موبایل کوچک -->
    <div class="sm:hidden w-full grid grid-cols-2 gap-3" id="mobile-nodes-container"></div>
</div>
