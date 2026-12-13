    <!-- ========================================================= -->
    <!-- کشوی سبد خرید (Cart Drawer) -->
    <!-- ========================================================= -->
    <div id="cart-overlay" onclick="toggleCart()" class="fixed inset-0 bg-black/75 backdrop-blur-sm z-50 hidden transition-opacity"></div>
    <aside id="cart-drawer" data-open="false" class="cart-drawer-panel cart-closed-rtl fixed top-0 start-0 h-full w-full max-w-md bg-parchment text-void z-50 border-e-4 border-void flex flex-col justify-between">
        <!-- هدر سبد خرید -->
        <div class="p-5 bg-void text-parchment flex items-center justify-between border-b-4 border-limeNeon">
            <div class="flex items-center gap-2">
                <span class="w-3 h-3 rounded-full bg-limeNeon"></span>
                <h3 data-i18n="cart_title" class="font-black text-lg">سبد خرید شما</h3>
            </div>
            <button onclick="toggleCart()" data-i18n="btn_close" class="bg-white/10 hover:bg-orangeBlast hover:text-void p-2 rounded-lg transition-colors font-bold text-sm">
                ✕ بستن
            </button>
        </div>

        <!-- لیست آیتم‌های سبد -->
        <div id="cart-items-container" class="flex-1 overflow-y-auto p-5 space-y-4">
            <!-- آیتم‌ها با JS رندر می‌شوند -->
        </div>

        <!-- فوتر و تسویه حساب سبد خرید -->
        <div class="p-5 bg-[#e8e1d3] border-t-3 border-void space-y-4">
            <div class="flex justify-between items-center font-black text-lg">
                <span data-i18n="cart_total_label">مبلغ قابل پرداخت:</span>
                <span id="cart-total-price" class="text-orangeBlast font-black">۰ تومان</span>
            </div>
            <button onclick="processCheckout()" id="checkout-btn" data-i18n="btn_checkout" disabled class="w-full bg-limeNeon disabled:opacity-40 disabled:cursor-not-allowed text-void font-black py-3.5 rounded-xl btn-brutal text-base">
                تکمیل خرید و دریافت آنی لینک / کد ⚡
            </button>
        </div>
    </aside>
