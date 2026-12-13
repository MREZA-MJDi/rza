@props(['title', 'lead', 'color'])

<header data-hero class="kard kard--{{ $color }} min-h-[240px] flex flex-col justify-end gap-3">
    <h1 class="text-4xl sm:text-6xl font-black leading-tight">{{ $title }}</h1>
    <p class="text-base sm:text-lg font-bold max-w-2xl leading-8">{{ $lead }}</p>
</header>
