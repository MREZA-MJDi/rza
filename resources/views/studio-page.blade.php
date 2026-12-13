<x-studio-layout :title="$page['title'].' | رِزآ'" :description="$page['lead']">
    <x-studio.layout.page-hero :title="$page['title']" :lead="$page['lead']" :color="$page['color']" />

    @foreach ($page['sections'] as $section)
        @switch($section)
            @case('services') <x-studio.sections.services :services="$services" /> @break
            @case('work') <x-studio.sections.work :projects="$projects" /> @break
            @case('faq') <x-studio.sections.faq :faqs="$faqs" /> @break
            @default <x-dynamic-component :component="'studio.sections.'.$section" />
        @endswitch
    @endforeach
</x-studio-layout>
