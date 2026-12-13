{{--
  PROJECT page. Data from PortfolioController@show: $project (with category, images) + $S.

  The Markdown body can feed the case-study panels automatically. Use these H2 titles in the project body:
    ## Features      (a bullet list: becomes the icon row)
    ## The Challenge   ## The Solution   ## The Result      (Persian: چالش / راه‌حل / نتیجه)
  Everything else stays in the normal text section. No database change needed.
--}}
@extends('layouts.spine')
@section('room', 'library')
@section('title', $project->title)
@section('description', $project->summary)
@section('content')
    @php
        $aliases = [
            'features'  => ['features', 'highlights', 'ویژگی‌ها', 'ویژگی ها', 'امکانات'],
            'challenge' => ['the challenge', 'challenge', 'چالش'],
            'solution'  => ['the solution', 'solution', 'راه‌حل', 'راه حل'],
            'result'    => ['the result', 'result', 'results', 'نتیجه'],
        ];
        $lookup = [];
        foreach ($aliases as $key => $names) { foreach ($names as $name) { $lookup[mb_strtolower($name)] = $key; } }

        $parts = [];
        $rest = [];
        $chunks = preg_split('/^##\s+(.+?)\s*$/mu', (string) $project->body, -1, PREG_SPLIT_DELIM_CAPTURE);
        if (trim($chunks[0] ?? '') !== '') { $rest[] = trim($chunks[0]); }
        for ($i = 1; $i < count($chunks); $i += 2) {
            $heading = trim($chunks[$i]);
            $text = trim($chunks[$i + 1] ?? '');
            $key = $lookup[mb_strtolower($heading)] ?? null;
            if ($key) { $parts[$key] = $text; } else { $rest[] = "## {$heading}\n\n{$text}"; }
        }
        $features = array_values(array_filter(array_map(fn ($l) => trim(ltrim(trim($l), '-*+ ')), preg_split('/\R/u', $parts['features'] ?? ''))));
        $featureIcons = ['qr', 'ledger', 'shield', 'card', 'spark', 'layers'];
        $restMd = implode("\n\n", $rest);
        $md = fn ($text) => \Illuminate\Support\Str::markdown((string) $text, ['html_input' => 'strip', 'allow_unsafe_links' => false]);

        $shots = [];
        if ($project->coverUrl()) { $shots[] = $project->coverUrl(); }
        foreach ($project->images as $image) { $shots[] = $image->url(); }
        $tech = $project->techList();
        $cases = [['challenge', 'question'], ['solution', 'bulb'], ['result', 'check-circle']];
        $hasCases = count(array_filter(array_map(fn ($c) => $parts[$c[0]] ?? null, $cases)));
    @endphp

    <article class="pj">
        <a class="back" href="{{ route('portfolio.index') }}"><x-icon name="arrow-left" class="flip-rtl"/> {{ __('house.library.back') }}</a>

        <div class="pj-grid">
            <div class="pj-info">
                <h1 class="pj-title" dir="auto">{{ $project->title }}</h1>
                <p class="pj-sub" dir="auto">{{ $project->badge ?: ($project->category?->name) }}</p>
                @if($project->summary)<p class="pj-desc" dir="auto">{{ $project->summary }}</p>@endif

                @if(count($features))
                    <ul class="pj-feats">
                        @foreach(array_slice($features, 0, 4) as $i => $feature)
                            <li><x-icon :name="$featureIcons[$i % 6]"/><span dir="auto">{{ $feature }}</span></li>
                        @endforeach
                    </ul>
                @endif

                @if(count($tech))
                    <h2 class="pj-label">{{ __('house.library.tech_used') }}</h2>
                    <ul class="tech-chips tech-chips--lg">
                        @foreach($tech as $t)<li dir="auto">{{ $t }}</li>@endforeach
                    </ul>
                @endif

                <div class="btn-row pj-actions">
                    @if($project->demo_url)<a class="btn" href="{{ $project->demo_url }}" target="_blank" rel="noopener">{{ __('house.library.live_demo') }} <x-icon name="external"/></a>@endif
                    @if($project->source_url)<a class="btn btn--ghost" href="{{ $project->source_url }}" target="_blank" rel="noopener"><x-icon name="github"/> {{ __('house.library.view_source') }}</a>@endif
                </div>
            </div>

            <x-library.gallery :shots="$shots" :seed="$project->id % 8" :demo="$project->demo_url" :title="$project->title"/>
        </div>

        @if($hasCases)
            <section class="cases" aria-label="{{ __('house.library.case_study') }}">
                @foreach($cases as [$key, $icon])
                    @if(! empty($parts[$key]))
                        <div class="case">
                            <span class="case-ic"><x-icon :name="$icon"/></span>
                            <div>
                                <h2>{{ __("house.library.{$key}") }}</h2>
                                <div class="case-text" dir="auto">{!! $md($parts[$key]) !!}</div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </section>
        @endif

        @if(trim($restMd) !== '')
            <div class="pj-body prose" dir="auto">{!! $md($restMd) !!}</div>
        @endif
    </article>
@endsection
