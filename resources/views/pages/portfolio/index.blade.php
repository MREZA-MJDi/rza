@extends('layouts.rza')

@section('title', ($S['works_title'] ?? 'The Project Archive') . ' — RZA Digital Studio')
@section('description', $S['hero_text'] ?? 'Selected digital products and experiences by RZA Digital Studio.')

@php
    $projectCount = count($projects);
    $featured = $projects->firstWhere('featured', true) ?? $projects->first();
    $showTech = (bool) (int) ($S['show_tech'] ?? 1) && $technologies->isNotEmpty();
    $showProcess = (bool) (int) ($S['show_process'] ?? 1) && $steps->isNotEmpty();
    $showContact = (bool) (int) ($S['show_cta'] ?? 1);
@endphp

@section('content')
<main class="rza-main-layout rza-portfolio-layout rza-casebook-page">
    <x-rza.sidebar :categories="$categories" :project-count="$projectCount" />

    <div class="rza-main-content">
        <nav class="rza-case-tabs" aria-label="Portfolio sections">
            <a class="is-active" href="#case-overview"><span>✥</span>Overview</a>
            <a href="#case-gallery"><span>▧</span>Gallery</a>
            <a href="#case-technologies"><span>⌘</span>Technologies</a>
            <a href="#case-results"><span>▥</span>Results</a>
            <a href="#case-links"><span>↗</span>Links</a>
        </nav>

        <section class="rza-portfolio-masthead" id="case-overview">
            <div class="rza-masthead-mark">R<span>Z</span>A</div>
            <div>
                <span>INDEPENDENT DIGITAL WORKSHOP</span>
                <h1>RZA <b>DIGITAL STUDIO</b></h1>
                <p>WE BUILD DIGITAL EXPERIENCES</p>
            </div>
            <div class="rza-masthead-index">EST. 2026 <i>✦</i> THE ARCHIVE</div>
        </section>

        @if($featured)
            <section class="rza-hero-book rza-archive-book" aria-label="Featured project">
                <article class="rza-book-page rza-book-page-left">
                    <span class="rza-book-kicker">{{ $S['hero_eyebrow'] ?? 'SELECTED CASE FILE' }} <span>✦</span></span>
                    <h2>{{ $featured['name'] }}</h2>
                    <p class="rza-book-manifesto">{{ $featured['type'] }}</p>
                    <p class="rza-book-copy">{{ $featured['summary'] ?: ($S['hero_text'] ?? 'A considered digital experience, designed and engineered by RZA.') }}</p>

                    <a class="rza-featured-preview" href="{{ route('portfolio.show', $featured['slug']) }}">
                        @if(!empty($featured['image']))
                            <img src="{{ $featured['image'] }}" alt="{{ $featured['name'] }} project preview">
                        @else
                            <span class="rza-project-image-placeholder">RZA</span>
                        @endif
                        <span class="rza-preview-play">↗</span>
                        <small>OPEN CASE FILE</small>
                    </a>

                    @if(!empty($featured['technologies']))
                        <div class="rza-featured-tech">
                            <b>Technologies used</b>
                            <div>@foreach(array_slice($featured['technologies'], 0, 5) as $tech)<span>{{ $tech }}</span>@endforeach</div>
                        </div>
                    @endif
                    <span class="rza-page-number">01 / ARCHIVE</span>
                </article>

                <article class="rza-book-page rza-book-page-right rza-featured-facts">
                    <div class="rza-book-clip" aria-hidden="true"></div>
                    <span class="rza-book-kicker">PROJECT DETAILS <span>✦</span></span>
                    <h2>Case record</h2>
                    <dl>
                        <div><dt>◉ &nbsp; Client</dt><dd>{{ $featured['client'] }}</dd></div>
                        <div><dt>▧ &nbsp; Category</dt><dd>{{ $featured['type'] }}</dd></div>
                        <div><dt>▦ &nbsp; Year</dt><dd>{{ $featured['year'] }}</dd></div>
                        @if(!empty($featured['live_url']))
                            <div><dt>↗ &nbsp; Live demo</dt><dd><a href="{{ $featured['live_url'] }}" target="_blank" rel="noopener noreferrer">View site ↗</a></dd></div>
                        @endif
                        @if(!empty($featured['source_url']))
                            <div><dt>⌘ &nbsp; Source code</dt><dd><a href="{{ $featured['source_url'] }}" target="_blank" rel="noopener noreferrer">GitHub ↗</a></dd></div>
                        @endif
                    </dl>
                    <div class="rza-featured-results">
                        <h3>Project highlights</h3>
                        <ul>
                            <li>✓ &nbsp; Thoughtful responsive experience</li>
                            <li>✓ &nbsp; Maintainable application architecture</li>
                            <li>✓ &nbsp; Performance-focused implementation</li>
                            <li>✓ &nbsp; Purpose-built interface and workflows</li>
                        </ul>
                    </div>
                    <a class="rza-paper-link rza-case-open" href="{{ route('portfolio.show', $featured['slug']) }}">Explore full case study <span>↗</span></a>
                    <span class="rza-page-number">02 / ARCHIVE</span>
                </article>
            </section>
        @else
            <section class="rza-hero-book rza-archive-book rza-empty-book">
                <div class="rza-book-page"><span class="rza-book-kicker">THE PROJECT ARCHIVE</span><h2>The next chapter starts here.</h2><p class="rza-book-copy">Published projects will appear in this archive when they are ready to be shared.</p></div>
                <div class="rza-book-page"><img src="{{ asset('images/rza-casebook/archival_map.webp') }}" alt="" loading="lazy"></div>
            </section>
        @endif

        <section class="rza-archive-section" id="case-gallery">
            <div class="rza-section-heading">
                <h2><i></i> {{ $S['works_title'] ?? 'The project archive' }}</h2>
                <span class="rza-archive-count"><b data-project-count>{{ $projectCount }}</b> CASE FILES</span>
            </div>
            <div class="rza-portfolio-toolbar">
                <label class="rza-portfolio-search"><span aria-hidden="true">⌕</span><input type="search" placeholder="Search the archive…" data-project-search></label>
                <span class="rza-archive-note">Browse the collection by discipline</span>
            </div>
            <div class="rza-project-grid rza-portfolio-grid">
                @forelse($projects as $project)
                    <x-rza.project-card :project="$project" />
                @empty
                    <p class="rza-empty-state">No published projects are available yet.</p>
                @endforelse
            </div>
            <div class="rza-empty-state" data-empty-state hidden>No matching projects were found.</div>
        </section>

        <section class="rza-casebook-lower" id="case-technologies">
            @if($showTech)
                <x-rza.technology-panel :technologies="$technologies" :quote="$S['quote'] ?? 'Code. Create. Innovate.'" :title="$S['tech_title'] ?? 'Our technologies'" />
            @endif
            @if($showProcess)
                <x-rza.process-panel :steps="$steps" :title="$S['process_title'] ?? 'Our process'" />
            @endif
            @if($showContact)
                <x-rza.contact-card />
            @endif
        </section>
        <div id="case-results" class="rza-archive-endnote"><span>✦</span> BUILT WITH INTENTION · DELIVERED WITH CARE <span>✦</span></div>
        <div id="case-links" class="rza-archive-links"><a href="{{ route('home') }}">Studio home ↗</a><a href="{{ route('workshop') }}">Services ↗</a><button type="button" data-open-contact>Start a project ↗</button></div>
    </div>
</main>
@endsection
