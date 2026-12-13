@props(['count'])

<div class="lg:col-span-4 bg-limeNeon text-void p-6 sm:p-8 border-2 border-black shadow-[6px_6px_0px_#ff5e1a] flex flex-col justify-between min-h-[280px]">
    <div class="flex items-start justify-between"><span class="font-mono font-black text-xs">RZA / DELIVERY LOG</span><span class="font-display-en text-5xl">{{ $count }}</span></div>
    <div><h3 class="font-black text-2xl">نمونه‌کار منتشرشده</h3><p class="text-sm font-bold mt-2 leading-6" data-i18n="work_stat_desc">از فروشگاه و سامانه مدیریتی تا وب‌اپ، تجربه مشتری و ابزارهای اختصاصی.</p></div>
    <span class="font-mono text-xs mt-5">BUILD • SHIP • MAINTAIN</span>
</div>
