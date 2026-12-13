    <!-- هدر و ناوبری اصلی -->
    <header class="sticky top-0 z-40 bg-void/90 backdrop-blur-md border-b border-white/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-3 sm:gap-4">
            <!-- لوگو -->
            <a href="{{ route('studio') }}" class="flex items-center gap-3 group">
                <div class="w-11 h-11 bg-limeNeon rounded-xl border-2 border-void flex items-center justify-center shadow-[3px_3px_0px_#ff5e1a] group-hover:rotate-6 transition-transform">
                    <svg class="w-6 h-6 text-void" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <polygon points="5 3 19 12 5 21 5 3" fill="currentColor"/>
                        <line x1="21" y1="4" x2="21" y2="20" stroke-width="3"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span id="brand-name" class="font-black text-xl sm:text-2xl tracking-tight text-parchment">رِزآ</span>
                        <span class="font-hud text-xs bg-orangeBlast text-void font-bold px-1.5 py-0.5 rounded">STUDIO</span>
                    </div>
                    <p class="text-xs text-gray-400 font-mono">CODE // CREATIVE // GROWTH</p>
                </div>
            </a>

            <!-- منوی ناوبری دسکتاپ -->
            <nav class="hidden lg:flex items-center gap-4 text-xs xl:text-sm font-bold" aria-label="ناوبری اصلی">
                <a href="{{ route('studio.page', 'services') }}" data-i18n="nav_services" class="hover:text-limeNeon transition-colors">خدمات</a>
                <a href="{{ route('studio.page', 'work') }}" data-i18n="nav_work" class="hover:text-limeNeon transition-colors">پروژه‌ها</a>
                <a href="{{ route('studio.page', 'academy') }}" data-i18n="nav_academy" class="hover:text-limeNeon transition-colors">آکادمی</a>
                <a href="{{ route('studio.page', 'pulse') }}" data-i18n="nav_pulse" class="hover:text-limeNeon transition-colors">ترند و رسانه</a>
                <a href="{{ route('studio.page', 'reels') }}" data-i18n="nav_journey" class="hidden xl:inline hover:text-limeNeon transition-colors">نقشه ریلز</a>
                <a href="{{ route('studio.page', 'cards') }}" data-i18n="nav_cards" class="hover:text-limeNeon transition-colors">کارت‌های لینکی</a>
                <a href="{{ route('studio.page', 'store') }}" data-i18n="nav_store" class="hover:text-limeNeon transition-colors">فروشگاه</a>
            </nav>

            <!-- دکمه‌های عملیاتی هدر + سوییچ زبان -->
            <div class="flex items-center gap-2 sm:gap-3">
                <button onclick="toggleLanguage()" id="lang-toggle-btn" class="bg-white/10 hover:bg-limeNeon text-parchment hover:text-void border border-white/20 font-mono font-bold text-xs px-3 py-2 rounded-xl transition-all cursor-pointer">
                    EN / فارسی
                </button>

                <button onclick="openOrderModal()" class="hidden sm:flex items-center gap-2 bg-orangeBlast text-void font-extrabold text-xs sm:text-sm px-4 py-2.5 rounded-xl btn-brutal hover:bg-limeNeon">
                    <span data-i18n="btn_book_reel">ثبت سفارش پروژه</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                </button>

                <!-- دکمه سبد خرید -->
                <button onclick="toggleCart()" class="relative bg-parchment text-void p-2.5 sm:px-4 sm:py-2.5 rounded-xl btn-brutal flex items-center gap-2 font-extrabold text-sm hover:bg-limeNeon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                    <span data-i18n="btn_cart" class="hidden sm:inline">سبد خرید</span>
                    <span id="cart-badge" class="bg-void text-limeNeon font-mono text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center">0</span>
                </button>
            </div>
        </div>
    </header>
