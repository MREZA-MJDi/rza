@props(['project', 'number'])

<article class="kard kard--{{ ['parchment', 'amberTech', 'sageTech', 'orangeBlast'][($number - 1) % 4] }} flex flex-col">
    <span class="font-mono text-xs font-black">PROJECT / {{ str_pad($number, 2, '0', STR_PAD_LEFT) }}</span>
    <h3 class="font-black text-xl mt-4">{{ $project->title }}</h3>
    <p class="text-sm leading-7 mt-2 flex-1">{{ $project->description }}</p>
    @if ($project->url)
        <x-studio.ui.button variant="link" class="mt-4" :href="$project->url" target="_blank" rel="noopener">مشاهده سایت ←</x-studio.ui.button>
    @endif
</article>
