@extends('layouts.rza')

@section('title', ($S['works_title'] ?? 'Portfolio') . ' — RZA Digital Studio')
@section('description', $S['hero_text'] ?? 'Selected digital products and experiences by RZA Digital Studio.')

@php
    $projectCount = count($projects);
    $showTech = (bool) (int) ($S['show_tech'] ?? 1) && $technologies->isNotEmpty();
    $showProcess = (bool) (int) ($S['show_process'] ?? 1) && $steps->isNotEmpty();
    $showContact = (bool) (int) ($S['show_cta'] ?? 1);
@endphp

@section('content')
<main class="rza-main-layout rza-portfolio-layout">
    <x-rza.sidebar :categories="$categories" :project-count="$projectCount" />

    <div class="rza-main-content">
        <section class="rza-portfolio-intro" id="studio-about">
            <div class="rza-portfolio-copy">
                <span class="rza-book-kicker">{{ $S['hero_eyebrow'] ?? 'THE PROJECT ARCHIVE' }} <span>✦</span></span>
                <h1>{{ $S['hero_title'] ?? 'Selected projects.' }}<br><em>{{ $S['hero_sub'] ?? 'Built with purpose.' }}</em></h1>
                <p>{{ $S['hero_text'] ?? 'A collection of digital products, platforms and creative experiences.' }}</p>
            </div>
            <div class="rza-portfolio-object" aria-hidden="true">
                <img src="{{ asset('images/rza-casebook/leather_book_stack.webp') }}" alt="" loading="lazy">
                <img src="{{ asset('images/rza-casebook/pocket_watch.webp') }}" alt="" loading="lazy">
            </div>
        </section>

        <div class="rza-portfolio-toolbar">
            <div class="rza-filter-pills" aria-label="Filter projects">
                <button class="is-active" type="button" data-project-filter="all" aria-pressed="true">All projects</button>
                @foreach($categories as $category)
                    @if($category['count'] > 0)
                        <button type="button" data-project-filter="{{ $category['slug'] }}" aria-pressed="false">{{ $category['name'] }}</button>
                    @endif
                @endforeach
            </div>
            <label class="rza-portfolio-search"><span aria-hidden="true">⌕</span><input type="search" placeholder="Search the archive…" data-project-search></label>
        </div>

        <section class="rza-portfolio-grid-section">
            <div class="rza-section-heading">
                <h2><i></i> {{ $S['works_title'] ?? 'Our featured works' }}</h2>
                <span class="rza-archive-count"><b data-project-count>{{ $projectCount }}</b> case files</span>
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

        @if($showTech || $showProcess || $showContact)
            <section class="rza-bottom-grid rza-portfolio-bottom">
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
        @endif
    </div>
</main>
@endsection
