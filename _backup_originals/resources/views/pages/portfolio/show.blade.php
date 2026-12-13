@extends('layouts.rza')

@section('title', ($project['name'] ?? 'Project') . ' — RZA Digital Studio')
@section('description', $project['summary'] ?? 'A project by RZA Digital Studio.')

@section('content')
<main class="rza-project-show-page">
    <div class="rza-show-topline">
        <a href="{{ route('portfolio.index') }}">← Back to portfolio</a>
        <span>CASE FILE / {{ strtoupper($project['type'] ?? 'PROJECT') }}</span>
    </div>

    <section class="rza-show-book">
        <div class="rza-show-page rza-show-overview">
            <span class="rza-book-kicker">Selected project <span>✦</span></span>
            <h1>{{ $project['name'] }}</h1>
            <p class="rza-book-manifesto">{{ $project['type'] }}</p>
            @if(!empty($project['summary']))<p class="rza-book-copy">{{ $project['summary'] }}</p>@endif
            <div class="rza-show-links">
                @if(!empty($project['live_url']))
                    <a class="rza-paper-link" href="{{ $project['live_url'] }}" target="_blank" rel="noopener noreferrer">Live project ↗</a>
                @endif
                @if(!empty($project['source_url']))
                    <a class="rza-paper-link" href="{{ $project['source_url'] }}" target="_blank" rel="noopener noreferrer">Source code ↗</a>
                @endif
                @if(!empty($project['video']))
                    <button class="rza-paper-link" type="button" data-open-video data-video-title="{{ $project['name'] }}" data-video-url="{{ $project['video'] }}">Watch project film ▷</button>
                @endif
            </div>
            <div class="rza-show-stamp">RZA<br><small>CASE STUDY</small></div>
        </div>
        <div class="rza-show-page rza-show-media">
            @if(!empty($project['image']))
                <img class="rza-show-main-image" src="{{ $project['image'] }}" alt="{{ $project['name'] }} project preview">
            @else
                <div class="rza-project-image-placeholder" role="img" aria-label="{{ $project['name'] }}">RZA</div>
            @endif
            <div class="rza-show-media-caption"><span>FIG. 01</span><span>PROJECT OVERVIEW</span></div>
        </div>
    </section>

    <section class="rza-show-detail-grid">
        <article class="rza-show-paper-card">
            <div class="rza-panel-heading"><span>Project information</span><i></i></div>
            <dl class="rza-project-facts">
                <div><dt>Discipline</dt><dd>{{ $project['type'] }}</dd></div>
                <div><dt>Studio</dt><dd>RZA Digital Studio</dd></div>
                @if(!empty($project['technologies']))
                    <div><dt>Technologies</dt><dd>{{ implode(', ', $project['technologies']) }}</dd></div>
                @endif
                <div><dt>Delivery</dt><dd>Digital experience</dd></div>
            </dl>
            @if(!empty($project['technologies']))
                <div class="rza-tech-tags">@foreach($project['technologies'] as $tech)<span>{{ $tech }}</span>@endforeach</div>
            @endif
        </article>

        @if(!empty($project['features']))
            <article class="rza-show-paper-card rza-show-features">
                <div class="rza-panel-heading"><span>Key features</span><i></i></div>
                <ul>@foreach($project['features'] as $feature)<li><b>✓</b>{{ $feature }}</li>@endforeach</ul>
            </article>
        @endif

        <article class="rza-show-paper-card rza-show-bottle-card">
            <img src="{{ asset('images/rza-casebook/rasputin_vodka_large_bottle.webp') }}" alt="" loading="lazy">
            <span>THE ARCHIVE<br>IS NEVER CLOSED</span>
        </article>
    </section>

    @if(!empty($project['body']))
        <section class="rza-case-notes rza-project-body">
            <article>
                <span>PROJECT NOTES</span>
                <div class="prose" dir="auto">{!! \Illuminate\Support\Str::markdown($project['body'], ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
            </article>
        </section>
    @endif

    @if(!empty($project['challenge']) || !empty($project['solution']) || !empty($project['result']))
        <section class="rza-case-notes">
            @foreach([['challenge','01 / THE CHALLENGE','The challenge'],['solution','02 / THE APPROACH','The solution'],['result','03 / THE OUTCOME','The result']] as [$key,$eyebrow,$heading])
                @if(!empty($project[$key]))
                    <article><span>{{ $eyebrow }}</span><h2>{{ $heading }}</h2><p>{{ $project[$key] }}</p></article>
                @endif
            @endforeach
        </section>
    @endif

    @if(!empty($project['gallery']))
        <section class="rza-show-gallery">
            <div class="rza-section-heading"><h2><i></i> Project gallery</h2><span>VISUAL RECORDS</span></div>
            <div class="rza-gallery-grid">
                @foreach($project['gallery'] as $image)
                    <button type="button" data-gallery-image="{{ $image }}"><img src="{{ $image }}" alt="{{ $project['name'] }} gallery image" loading="lazy"></button>
                @endforeach
            </div>
        </section>
    @endif

    <section class="rza-show-cta">
        <div><span class="rza-book-kicker">Have a similar challenge?</span><h2>Let's build your next case.</h2></div>
        <button class="rza-contact-button" type="button" data-open-contact>Start a project ↗</button>
    </section>
</main>
@endsection
