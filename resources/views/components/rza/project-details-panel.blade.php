@props(['project' => null])
@php
    $p = $project ?? [];
    $techText = $p['tech'] ?? (isset($p['technologies']) ? implode(', ', (array) $p['technologies']) : null);
    $gallery = array_slice(array_values(array_filter(array_merge([$p['image'] ?? null], (array) ($p['gallery'] ?? [])))), 0, 3);
    if (! $gallery) {
        $gallery = array_map(fn ($f) => asset("images/rza-casebook/{$f}.webp"), ['project-sila', 'project-sheykhan', 'project-gil']);
    }
    $link = fn ($url) => in_array($url, [null, '', '#'], true) ? null : $url;
@endphp
<section class="rza-lower-panel rza-details-panel" data-detail-panel>
    <div class="rza-panel-heading"><span>{{ __('rza.details.title') }}</span><i></i></div>
    <div class="rza-detail-book">
        <div class="rza-detail-illustration">
            <img src="{{ asset('images/rza-casebook/blackbeard_rum_bottle.webp') }}" alt="{{ __('rza.details.bottle_alt') }}" loading="lazy">
            <img class="rza-detail-mini-book" src="{{ asset('images/rza-casebook/leather_book_stack.webp') }}" alt="{{ __('rza.details.books_alt') }}" loading="lazy">
        </div>
        <div class="rza-detail-paper">
            <h3>{{ __('rza.details.info') }}</h3>
            <dl>
                <div><dt>{{ __('rza.details.client') }}</dt><dd data-detail="client" dir="auto">{{ $p['client'] ?? __('rza.details.client_private') }}</dd></div>
                <div><dt>{{ __('rza.details.tech') }}</dt><dd data-detail="tech" dir="auto">{{ $techText ?: '—' }}</dd></div>
                <div><dt>{{ __('rza.details.live') }}</dt><dd><a data-detail="live" href="{{ $link($p['live_url'] ?? null) ?? route('portfolio.index') }}" @if($link($p['live_url'] ?? null)) target="_blank" rel="noopener noreferrer" @endif>{{ __('rza.details.view_online') }} <span class="rza-arrow">↗</span></a></dd></div>
                <div><dt>{{ __('rza.details.source') }}</dt><dd><a data-detail="source" href="{{ $link($p['source_url'] ?? null) ?? route('portfolio.index') }}" @if($link($p['source_url'] ?? null)) target="_blank" rel="noopener noreferrer" @endif>{{ __('rza.details.view_github') }} <span class="rza-arrow">↗</span></a></dd></div>
            </dl>
            <h3 class="rza-gallery-title">{{ __('rza.details.gallery') }}</h3>
            <div class="rza-mini-gallery" data-detail="gallery">
                @foreach($gallery as $src)
                    <img src="{{ $src }}" alt="{{ __('rza.details.gallery_alt') }}" loading="lazy">
                @endforeach
            </div>
        </div>
    </div>
</section>
