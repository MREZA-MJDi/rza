@props(['project'])

<article class="rza-project-card" data-project-card data-detail="{{ json_encode(['client' => $project['client'] ?? null, 'tech' => $project['tech'] ?? (isset($project['technologies']) ? implode(', ', (array) $project['technologies']) : null), 'live' => $project['live_url'] ?? null, 'source' => $project['source_url'] ?? null, 'page' => route('portfolio.show', $project['slug']), 'gallery' => array_values(array_filter(array_merge([$project['image'] ?? null], (array) ($project['gallery'] ?? []))))], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT) }}" data-category="{{ $project['category'] }}" @if(empty($project['featured'])) data-featured="false" @else data-featured="true" @endif>
    <a class="rza-project-image" href="{{ route('portfolio.show', $project['slug']) }}" aria-label="{{ __('rza.card.open_case', ['name' => $project['name']]) }}">
        @if(!empty($project['image']))
            <img src="{{ $project['image'] }}" alt="{{ __('rza.card.preview_alt', ['name' => $project['name']]) }}" loading="lazy">
        @else
            <span class="rza-project-image-placeholder" aria-hidden="true">RZA</span>
        @endif
        <span class="rza-project-image-shade"></span>
        <span class="rza-project-type"><i></i>{{ $project['type'] }}</span>
    </a>
    <div class="rza-project-info">
        <div class="rza-project-title-row"><h3>{{ $project['name'] }}</h3><span class="rza-red-stamp">R</span></div>
        <p>{{ $project['summary'] }}</p>
        <div class="rza-project-actions">
            <a href="{{ route('portfolio.show', $project['slug']) }}" class="rza-small-action">{{ __('rza.card.view') }} <span>↗</span></a>
            @if(!empty($project['video']))
                <button type="button" class="rza-play-action" data-open-video data-video-title="{{ $project['name'] }}" data-video-url="{{ $project['video'] }}" aria-label="{{ __('rza.card.play', ['name' => $project['name']]) }}">▷</button>
            @endif
        </div>
    </div>
</article>
