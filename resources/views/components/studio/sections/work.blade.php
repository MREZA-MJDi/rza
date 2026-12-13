@props(['projects'])

<x-studio.ui.section id="work">
    <x-studio.ui.section-heading id="work" color="orangeBlast" kicker-key="work_kicker" kicker="SELECTED BUILDS / LIVE SYSTEMS" title-key="work_title" title="فقط حرف نمی‌زنیم؛ محصول می‌سازیم." desc-key="" desc="برای هر درخواست، نمونه مرتبط، محدوده کار و مسیر تحویل را شفاف می‌کنیم." />
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
        <x-studio.cards.work-stat :count="$projects->count()" />
        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach ($projects as $project)
                <x-studio.cards.work :project="$project" :number="$loop->iteration" />
            @endforeach
        </div>
    </div>
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white/5 border border-white/10 p-5 rounded-2xl">
        <p class="text-sm text-gray-300 leading-7" data-i18n="work_note">نمونه‌کارها باید با اجازه انتشار، جزئیات واقعی و نتیجه قابل بررسی نمایش داده شوند؛ نه با لوگو و آمار ساختگی.</p>
        <x-studio.ui.button variant="primary" class="shrink-0" onclick="openOrderModal()" data-i18n="work_cta">درخواست نمونه مرتبط</x-studio.ui.button>
    </div>
</x-studio.ui.section>
