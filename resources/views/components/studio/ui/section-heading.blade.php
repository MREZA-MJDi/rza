@props(['id', 'kicker', 'kickerKey', 'title', 'titleKey', 'desc' => null, 'descKey' => null, 'color' => 'limeNeon'])
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <div class="space-y-2">
        <span class="section-kicker text-{{ $color }} text-xs font-bold" data-i18n="{{ $kickerKey }}">{{ $kicker }}</span>
        <h2 id="{{ $id }}-title" class="text-3xl sm:text-5xl font-black leading-tight" data-i18n="{{ $titleKey }}">{{ $title }}</h2>
    </div>
    @if ($desc)
        <p class="text-base text-gray-300 max-w-xl leading-8" data-i18n="{{ $descKey }}">{{ $desc }}</p>
    @endif
</div>
