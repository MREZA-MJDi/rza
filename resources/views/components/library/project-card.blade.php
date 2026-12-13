{{--
  Project card on the Library shelf. $project is one entry of PortfolioController's payload['projects']:
  t title, b badge, c category, d summary, tech, img, g gradient, demo, page (url), f featured.
  Cards are server-rendered; public/js/rooms/library.js only filters/searches them.
--}}
@props(['project', 'index', 'hidden' => false, 'mode' => 'panel', 'play' => true])
@php
    $p = $project;
    $icons = ['Web Development' => 'globe', 'Mobile Apps' => 'phone', 'UI/UX Design' => 'palette', 'Video Production' => 'video', 'Digital Marketing' => 'bars'];
    $icon = $icons[$p['c'] ?? ''] ?? 'layers';
    $tech = array_slice(array_values(array_filter(array_map('trim', explode(',', (string) $p['tech'])))), 0, 3);
    $hasDemo = $play && $p['demo'] && $p['demo'] !== '#';
@endphp
<article class="pcard" data-card data-index="{{ $index }}" data-cat="{{ $p['c'] }}" data-default="{{ $hidden ? 0 : 1 }}"
         data-q="{{ mb_strtolower($p['t'] . ' ' . $p['tech'] . ' ' . $p['b'] . ' ' . $p['c']) }}" @if($hidden) hidden @endif>
    <header class="pcard-head">
        <span class="pcard-ic"><x-icon :name="$icon"/></span>
        <div>
            <h3><a href="{{ $p['page'] }}" dir="auto">{{ $p['t'] }}</a></h3>
            <p dir="auto">{{ $p['b'] ?: $p['c'] }}</p>
        </div>
    </header>

    <a class="pcard-shot screen" style="--g:{{ $p['g'] }}" href="{{ $p['page'] }}" tabindex="-1" aria-hidden="true">
        @if($p['img'])<img src="{{ $p['img'] }}" alt="" loading="lazy">@endif
    </a>

    <footer class="pcard-foot">
        <ul class="tech-chips">
            @foreach($tech as $t)<li dir="auto">{{ $t }}</li>@endforeach
        </ul>
        <div class="pcard-act">
            @if($hasDemo)
                <a class="round" href="{{ $p['demo'] }}" target="_blank" rel="noopener" aria-label="{{ __('house.library.open_demo', ['title' => $p['t']]) }}"><x-icon name="play"/></a>
            @endif
            <a class="round round--go" href="{{ $p['page'] }}" @if($mode === 'panel') data-view="{{ $index }}" @endif aria-label="{{ __('house.library.view_project') }}: {{ $p['t'] }}"><x-icon name="arrow-right" class="flip-rtl"/></a>
        </div>
    </footer>
</article>
