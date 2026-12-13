@props(['service'])

<article class="kard kard--{{ $service->color }} flex flex-col min-h-[265px]">
    <div class="flex justify-between items-start gap-3">
        <span class="font-mono text-xs font-black">{{ $service->code }}</span>
        <span class="text-3xl" aria-hidden="true">{{ $service->icon }}</span>
    </div>
    <h3 class="font-black text-xl mt-5">{{ $service->title }}</h3>
    <p class="text-sm leading-7 mt-2 flex-1">{{ $service->description }}</p>
    <x-studio.ui.button variant="link" class="mt-5" onclick="openOrderModal({{ $service->lead_service }})" data-i18n="service_cta">شروع گفتگو درباره پروژه ←</x-studio.ui.button>
</article>
