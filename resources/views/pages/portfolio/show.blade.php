@extends('layouts.rza')

@php
$project = $project ?? [
    'name'=>'Gil Restaurant',
    'type'=>'Restaurant & QR Menu',
    'summary'=>'A connected digital experience for restaurant discovery, ordering and operations.',
    'image'=>'images/rza-casebook/project-gil.webp',
    'video'=>'',
    'live_url'=>'#',
    'source_url'=>'#',
    'challenge'=>'Bring the customer journey, menu, ordering and day-to-day operations into one consistent experience.',
    'solution'=>'A responsive interface built around QR access, clear menu discovery and operational workflows.',
    'result'=>'A unified customer-facing and staff-facing experience, ready for real business data and integrations.',
    'technologies'=>['Laravel','Vue.js','Tailwind CSS','MySQL','JavaScript'],
    'features'=>['Responsive QR menu','Live cart interaction','Order flow UI','POS-ready screens','Reusable design components'],
    'gallery'=>['images/rza-casebook/project-gil.webp','images/rza-casebook/project-sila.webp','images/rza-casebook/project-sheykhan.webp'],
];
@endphp

@section('title', ($project['name'] ?? 'Project') . ' — RZA Digital Studio')

@section('content')
<main class="rza-project-show-page">
    <div class="rza-show-topline"><a href="{{ url('/portfolio') }}">← Back to portfolio</a><span>CASE FILE / {{ strtoupper($project['type'] ?? 'PROJECT') }}</span></div>
    <section class="rza-show-book">
        <div class="rza-show-page rza-show-overview">
            <span class="rza-book-kicker">Selected project <span>✦</span></span>
            <h1>{{ $project['name'] }}</h1>
            <p class="rza-book-manifesto">{{ $project['type'] }}</p>
            <p class="rza-book-copy">{{ $project['summary'] }}</p>
            <div class="rza-show-links">
                @if(!empty($project['live_url']) && $project['live_url'] !== '#')<a class="rza-paper-link" href="{{ $project['live_url'] }}" target="_blank" rel="noopener">Live project ↗</a>@endif
                @if(!empty($project['source_url']) && $project['source_url'] !== '#')<a class="rza-paper-link" href="{{ $project['source_url'] }}" target="_blank" rel="noopener">Source code ↗</a>@endif
                @if(!empty($project['video']))<button class="rza-paper-link" type="button" data-open-video data-video-title="{{ $project['name'] }}" data-video-url="{{ $project['video'] }}">Watch project film ▷</button>@endif
            </div>
            <div class="rza-show-stamp">RZA<br><small>CASE STUDY</small></div>
        </div>
        <div class="rza-show-page rza-show-media">
            <img class="rza-show-main-image" src="{{ asset($project['image']) }}" alt="{{ $project['name'] }} project preview">
            <div class="rza-show-media-caption"><span>FIG. 01</span><span>PROJECT OVERVIEW</span></div>
        </div>
    </section>
    <section class="rza-show-detail-grid">
        <article class="rza-show-paper-card">
            <div class="rza-panel-heading"><span>Project information</span><i></i></div>
            <dl class="rza-project-facts">
                <div><dt>Discipline</dt><dd>{{ $project['type'] }}</dd></div>
                <div><dt>Studio</dt><dd>RZA Digital Studio</dd></div>
                <div><dt>Technologies</dt><dd>{{ implode(', ', $project['technologies'] ?? []) }}</dd></div>
                <div><dt>Delivery</dt><dd>Responsive web experience</dd></div>
            </dl>
            <div class="rza-tech-tags">@foreach($project['technologies'] ?? [] as $tech)<span>{{ $tech }}</span>@endforeach</div>
        </article>
        <article class="rza-show-paper-card rza-show-features">
            <div class="rza-panel-heading"><span>Key features</span><i></i></div>
            <ul>@foreach($project['features'] ?? [] as $feature)<li><b>✓</b>{{ $feature }}</li>@endforeach</ul>
        </article>
        <article class="rza-show-paper-card rza-show-bottle-card">
            <img src="{{ asset('images/rza-casebook/rasputin_vodka_large_bottle.webp') }}" alt="Vintage glass bottle prop">
            <span>THE ARCHIVE<br>IS NEVER CLOSED</span>
        </article>
    </section>
    <section class="rza-case-notes">
        <article><span>01 / THE CHALLENGE</span><h2>The challenge</h2><p>{{ $project['challenge'] }}</p></article>
        <article><span>02 / THE APPROACH</span><h2>The solution</h2><p>{{ $project['solution'] }}</p></article>
        <article><span>03 / THE OUTCOME</span><h2>The result</h2><p>{{ $project['result'] }}</p></article>
    </section>
    <section class="rza-show-gallery">
        <div class="rza-section-heading"><h2><i></i> Project gallery</h2><span>VISUAL RECORDS</span></div>
        <div class="rza-gallery-grid">@foreach($project['gallery'] ?? [] as $image)<button type="button" data-gallery-image="{{ asset($image) }}"><img src="{{ asset($image) }}" alt="{{ $project['name'] }} gallery image"></button>@endforeach</div>
    </section>
    <section class="rza-show-cta"><div><span class="rza-book-kicker">Have a similar challenge?</span><h2>Let's build your next case.</h2></div><button class="rza-contact-button" type="button" data-open-contact>Start a project ↗</button></section>
</main>
@endsection
