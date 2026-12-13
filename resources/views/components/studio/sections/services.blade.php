@props(['services'])

<x-studio.ui.section id="services">
    <x-studio.ui.section-heading id="services" color="limeNeon" kicker-key="services_kicker" kicker="RZA / CAPABILITIES / 001" title-key="services_title" title="یک تیم دیجیتال؛ از کد تا دیده‌شدن" desc-key="services_desc" desc="به‌جای پاس‌کاری بین چندین پیمانکار، مسیر ساخت، طراحی، انتشار و رشد محصول را یک‌جا جلو می‌بریم؛ با تخصص مشخص برای هر بخش." />

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach ($services as $service)
            <x-studio.cards.service :service="$service" />
        @endforeach
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2">
        <div class="bg-parchment text-void border-2 border-black shadow-[5px_5px_0px_#c8f526] p-5 sm:p-6">
            <span class="font-mono text-xs font-black text-terracotta">ENGINEERING DESK / RZA</span>
            <h3 class="font-black text-xl mt-3" data-i18n="team_engineering_title">مهندسی و توسعه محصول</h3>
            <p class="text-sm text-void/75 leading-7 mt-2" data-i18n="team_engineering_desc">برنامه‌نویسی، معماری، بک‌اند و فرانت‌اند، اتصال سرویس‌ها، رفع باگ و نگهداری پروژه.</p>
        </div>
        <div class="bg-orangeBlast text-void border-2 border-black shadow-[5px_5px_0px_#c8f526] p-5 sm:p-6">
            <span class="font-mono text-xs font-black">CREATIVE DESK / STUDIO PARTNER</span>
            <h3 class="font-black text-xl mt-3" data-i18n="team_creative_title">خلاقیت، تدوین و هویت بصری</h3>
            <p class="text-sm text-void/80 leading-7 mt-2" data-i18n="team_creative_desc">تدوین‌گر ویدیو، تولید ریلز، روایت بصری، طراحی هویت برند، گرافیک و موشن.</p>
        </div>
    </div>
</x-studio.ui.section>
