@extends('layouts.rza')

@section('title', ($project['name'] ?? __('rza.meta.project_fallback')) . ' — ' . __('rza.brand'))
@section('description', $project['summary'] ?? __('rza.meta.project_description'))

@section('content')
<main class="rza-project-show-page">
    <div class="rza-show-topline">
        <a href="{{ route('portfolio.index') }}">{{ __('rza.show.back') }}</a>
        <span>{{ __('rza.show.case_file', ['type' => $project['type'] ?? __('rza.meta.project_fallback')]) }}</span>
    </div>

    <section class="rza-show-book">
        <div class="rza-show-page rza-show-overview">
            <span class="rza-book-kicker">{{ __('rza.show.selected') }} <span>✦</span></span>
            <h1>{{ $project['name'] }}</h1>
            <p class="rza-book-manifesto">{{ $project['type'] }}</p>
            @if(!empty($project['summary']))<p class="rza-book-copy">{{ $project['summary'] }}</p>@endif
            <div class="rza-show-links">
                @if(!empty($project['live_url']))
                    <a class="rza-paper-link" href="{{ $project['live_url'] }}" target="_blank" rel="noopener noreferrer">{{ __('rza.show.live') }} ↗</a>
                @endif
                @if(!empty($project['source_url']))
                    <a class="rza-paper-link" href="{{ $project['source_url'] }}" target="_blank" rel="noopener noreferrer">{{ __('rza.show.source') }} ↗</a>
                @endif
                @if(!empty($project['video']))
                    <button class="rza-paper-link" type="button" data-open-video data-video-title="{{ $project['name'] }}" data-video-url="{{ $project['video'] }}">{{ __('rza.show.watch') }} ▷</button>
                @endif
            </div>
            <div class="rza-show-stamp">RZA<br><small>{{ __('rza.show.stamp') }}</small></div>
        </div>
        <div class="rza-show-page rza-show-media">
            @if(!empty($project['image']))
                <img class="rza-show-main-image" src="{{ $project['image'] }}" alt="{{ __('rza.card.preview_alt', ['name' => $project['name']]) }}">
            @else
                <div class="rza-project-image-placeholder" role="img" aria-label="{{ $project['name'] }}">RZA</div>
            @endif
            <div class="rza-show-media-caption"><span>{{ __('rza.show.fig') }}</span><span>{{ __('rza.show.overview') }}</span></div>
        </div>
    </section>

    <section class="rza-show-detail-grid">
        <article class="rza-show-paper-card">
            <div class="rza-panel-heading"><span>{{ __('rza.show.info') }}</span><i></i></div>
            <dl class="rza-project-facts">
                <div><dt>{{ __('rza.show.discipline') }}</dt><dd>{{ $project['type'] }}</dd></div>
                <div><dt>{{ __('rza.show.studio') }}</dt><dd>{{ __('rza.brand') }}</dd></div>
                @if(!empty($project['technologies']))
                    <div><dt>{{ __('rza.show.tech') }}</dt><dd>{{ implode(', ', $project['technologies']) }}</dd></div>
                @endif
                <div><dt>{{ __('rza.show.delivery') }}</dt><dd>{{ __('rza.show.delivery_value') }}</dd></div>
            </dl>
            @if(!empty($project['technologies']))
                <div class="rza-tech-tags">@foreach($project['technologies'] as $tech)<span>{{ $tech }}</span>@endforeach</div>
            @endif
        </article>

        @if(!empty($project['features']))
            <article class="rza-show-paper-card rza-show-features">
                <div class="rza-panel-heading"><span>{{ __('rza.show.features') }}</span><i></i></div>
                <ul>@foreach($project['features'] as $feature)<li><b>✓</b>{{ $feature }}</li>@endforeach</ul>
            </article>
        @endif

        <article class="rza-show-paper-card rza-show-bottle-card">
            <img src="{{ asset('images/rza-casebook/rasputin_vodka_large_bottle.webp') }}" alt="" loading="lazy">
            <span>{!! nl2br(e(__('rza.show.archive'))) !!}</span>
        </article>
    </section>

    @if(!empty($project['body']))
        <section class="rza-case-notes rza-project-body">
            <article>
                <span>{{ __('rza.show.notes') }}</span>
                <div class="prose" dir="auto">{!! \Illuminate\Support\Str::markdown($project['body'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
            </article>
        </section>
    @endif

    @if(!empty($project['challenge']) || !empty($project['solution']) || !empty($project['result']))
        <section class="rza-case-notes">
            @foreach([['challenge', __('rza.show.eyebrow_challenge'), __('rza.show.challenge')], ['solution', __('rza.show.eyebrow_solution'), __('rza.show.solution')], ['result', __('rza.show.eyebrow_result'), __('rza.show.result')]] as [$key,$eyebrow,$heading])
                @if(!empty($project[$key]))
                    <article><span>{{ $eyebrow }}</span><h2>{{ $heading }}</h2><p>{{ $project[$key] }}</p></article>
                @endif
            @endforeach
        </section>
    @endif

    @if(!empty($project['gallery']))
        <section class="rza-show-gallery">
            <div class="rza-section-heading"><h2><i></i> {{ __('rza.show.gallery') }}</h2><span>{{ __('rza.show.gallery_tag') }}</span></div>
            <div class="rza-gallery-grid">
                @foreach($project['gallery'] as $image)
                    <button type="button" data-gallery-image="{{ $image }}"><img src="{{ $image }}" alt="{{ __('rza.show.gallery_alt', ['name' => $project['name']]) }}" loading="lazy"></button>
                @endforeach
            </div>
        </section>
    @endif

    <section class="rza-show-cta">
        <div><span class="rza-book-kicker">{{ __('rza.show.cta_kicker') }}</span><h2>{{ __('rza.show.cta_title') }}</h2></div>
        <button class="rza-contact-button" type="button" data-open-contact>{{ __('rza.show.cta_button') }} ↗</button>
    </section>
</main>
@endsection
