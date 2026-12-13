@extends('layouts.rza')

@section('title', 'Portfolio — RZA Digital Studio')

@php
$portfolioProjects = $projects ?? [
    ['slug'=>'sila-gallery','name'=>'Sila Gallery','type'=>'Web Development','category'=>'web','summary'=>'A modern e-commerce platform with elegant design.','image'=>'images/rza-casebook/project-sila.webp','video'=>''],
    ['slug'=>'sheykhan-academy','name'=>'Sheykhan Academy','type'=>'LMS Platform','category'=>'web','summary'=>'An advanced learning platform with full features.','image'=>'images/rza-casebook/project-sheykhan.webp','video'=>''],
    ['slug'=>'gil-restaurant','name'=>'Gil Restaurant','type'=>'Restaurant & QR Menu','category'=>'web','summary'=>'Smart restaurant menu and POS system.','image'=>'images/rza-casebook/project-gil.webp','video'=>''],
    ['slug'=>'farzindev','name'=>'Farzindev','type'=>'E-Commerce','category'=>'web','summary'=>'A modern online store with great UX.','image'=>'images/rza-casebook/project-farzin.webp','video'=>''],
];
@endphp

@section('content')
<main class="rza-main-layout rza-portfolio-layout">
    <x-rza.sidebar />
    <div class="rza-main-content">
        <section class="rza-portfolio-intro">
            <div class="rza-portfolio-copy">
                <span class="rza-book-kicker">The project archive <span>✦</span></span>
                <h1>Selected projects.<br><em>Built with purpose.</em></h1>
                <p>A collection of digital products, platforms and creative experiences shaped by strategy, engineering and design.</p>
            </div>
            <div class="rza-portfolio-object"><img src="{{ asset('images/rza-casebook/leather_book_stack.webp') }}" alt="Antique leather books"><img src="{{ asset('images/rza-casebook/pocket_watch.webp') }}" alt="Antique pocket watch"></div>
        </section>
        <div class="rza-portfolio-toolbar">
            <div class="rza-filter-pills">
                <button class="is-active" type="button" data-project-filter="all">All projects</button>
                <button type="button" data-project-filter="web">Web apps</button>
                <button type="button" data-project-filter="app">Mobile apps</button>
                <button type="button" data-project-filter="design">Design</button>
                <button type="button" data-project-filter="video">Video</button>
                <button type="button" data-project-filter="growth">Growth</button>
            </div>
            <label class="rza-portfolio-search"><span>⌕</span><input type="search" placeholder="Search the archive…" data-project-search></label>
        </div>
        <section class="rza-portfolio-grid-section">
            <div class="rza-section-heading"><h2><i></i> The archive</h2><span class="rza-archive-count"><b data-project-count>{{ count($portfolioProjects) }}</b> case files</span></div>
            <div class="rza-project-grid rza-portfolio-grid">
                @foreach($portfolioProjects as $project)
                    <x-rza.project-card :project="$project" />
                @endforeach
            </div>
            <div class="rza-empty-state" data-empty-state hidden>No matching projects were found.</div>
        </section>
        <section class="rza-bottom-grid rza-portfolio-bottom">
            <x-rza.technology-panel />
            <x-rza.process-panel />
            <x-rza.contact-card />
        </section>
    </div>
</main>
@endsection
