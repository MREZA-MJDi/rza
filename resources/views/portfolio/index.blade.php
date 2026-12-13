{{--
  LIBRARY (portfolio). Data from PortfolioController@index:
    $payload  {cats, projects[], cfg{featuredCount, allFirst, filter, play, viewMode}}
    $technologies, $steps   +  $S (admin settings, injected by AppServiceProvider composer)
  Cards are rendered here (SEO friendly); library.js filters, searches and fills the quick-view sheet.
--}}
@extends('layouts.spine')
@section('room', 'library')
@section('title', __('house.rooms.library.sub'))
@section('description', $S['hero_text'])
@section('content')
    @php
        $projects = $payload['projects'];
        $cfg = $payload['cfg'];
        $cats = $payload['cats'];

        $featured = array_keys(array_filter($projects, fn ($p) => $p['f']));
        if (! $featured) { $featured = array_keys($projects); }
        $featured = array_slice($featured, 0, $cfg['featuredCount']);
        $visible = $cfg['allFirst'] ? array_keys($projects) : $featured;
        $hasMore = count($projects) > count($featured);
        $first = $projects[$visible[0] ?? 0] ?? null;

        $show = [
            'tech' => (bool) (int) $S['show_tech'] && $technologies->isNotEmpty(),
            'det'  => (bool) (int) $S['show_details'] && $first,
            'proc' => (bool) (int) $S['show_process'] && $steps->isNotEmpty(),
            'cta'  => (bool) (int) $S['show_cta'],
        ];
        $rowCount = count(array_filter($show));

        $services = array_slice(\App\Models\Setting::lines($S['hero_services']), 0, 4);
        $serviceIcons = ['code', 'palette', 'video', 'bars'];
        $link = fn ($url) => in_array($url, ['', '#'], true) ? route('post') : $url;
        $catCount = fn ($c) => count(array_filter($projects, fn ($p) => $p['c'] === $c));
    @endphp

    {{-- ===== Showcase: the portfolio panel ===== --}}
    <section class="showcase" aria-labelledby="lib-title" data-lib data-mode="{{ $cfg['viewMode'] }}" data-featured="{{ count($featured) }}" data-all="{{ $cfg['allFirst'] ? 1 : 0 }}">
        <span class="showcase-tab">{{ __('house.library.showcase') }}</span>

        <header class="showcase-head">
            <div>
                <h1 id="lib-title" class="showcase-title">{{ $S['works_title'] }}</h1>
                <p class="showcase-sub">{{ __('house.library.subtitle') }}</p>
            </div>

            <div class="filters">
                @if($cfg['filter'])
                    <div class="seg" role="group" aria-label="{{ __('house.library.categories') }}">
                        <button class="seg-btn" type="button" data-cat="All" aria-pressed="true">{{ __('house.common.all') }}</button>
                        @foreach($cats as $cat)
                            <button class="seg-btn" type="button" data-cat="{{ $cat }}" aria-pressed="false">{{ $cat }} <i>{{ $catCount($cat) }}</i></button>
                        @endforeach
                    </div>
                @endif
                <label class="search">
                    <span class="sr-only">{{ __('house.library.search') }}</span>
                    <x-icon name="search"/>
                    <input type="search" data-search placeholder="{{ __('house.library.search') }}" autocomplete="off">
                </label>
            </div>
        </header>

        <div class="lib-grid" data-grid aria-live="polite">
            @foreach($projects as $i => $project)
                <x-library.project-card :project="$project" :index="$i" :hidden="! in_array($i, $visible)" :mode="$cfg['viewMode']" :play="$cfg['play']"/>
            @endforeach

            <article class="pcard pcard--more" data-more @if(! $hasMore || $cfg['allFirst']) hidden @endif>
                <header class="pcard-head">
                    <span class="pcard-ic"><x-icon name="layers"/></span>
                    <div><h3>{{ __('house.library.more_title') }}</h3><p>{{ __('house.library.more_text') }}</p></div>
                </header>
                <div class="pcard-camera"><svg aria-hidden="true"><use href="#p-camera"/></svg></div>
                <button class="btn btn--ghost btn--block more-btn" type="button" data-toggle-all>{{ __('house.library.view_all') }} <x-icon name="arrow-right" class="flip-rtl"/></button>
            </article>

            <p class="empty" data-empty hidden>{{ __('house.library.no_results') }}</p>
        </div>

        <footer class="showcase-foot">
            <span data-count></span>
            @if($hasMore)
                <button class="link-arrow" type="button" data-toggle-all-link data-all-label="{{ __('house.library.view_all') }}" data-featured-label="{{ __('house.library.show_featured') }}">{{ $cfg['allFirst'] ? __('house.library.show_featured') : __('house.library.view_all') }}</button>
            @endif
        </footer>
    </section>

    {{-- ===== About: the open book ===== --}}
    <section class="book" aria-label="{{ $S['hero_title'] }}">
        <div class="pg pg--l">
            <small>{{ $S['hero_eyebrow'] }}</small>
            <h2>{{ $S['hero_title'] }}</h2>
            <p class="sub">{!! nl2br(e($S['hero_sub'])) !!}</p>
            <p class="txt">{{ $S['hero_text'] }}</p>
            <a class="btn btn--ghost" href="{{ $link($S['hero_btn_url']) }}">{{ $S['hero_btn_label'] }} <x-icon name="arrow-right" class="flip-rtl"/></a>
        </div>
        <div class="pg pg--r">
            <svg class="castle" aria-hidden="true"><use href="#p-castle"/></svg>
            <ul class="svc">
                @foreach($services as $i => [$title, $sub])
                    <li><span><x-icon :name="$serviceIcons[$i]"/></span><p><b>{{ $title }}</b><em>{{ $sub }}</em></p></li>
                @endforeach
            </ul>
        </div>
        <x-seal class="book-seal"/>
    </section>

    {{-- ===== Bottom row: technologies, quick-view sheet, process, call to action ===== --}}
    @if($rowCount)
        <section class="lib-row" data-count="{{ $rowCount }}">
            @if($show['tech'])
                <div class="lib-panel tech">
                    <h2 class="lib-h">{{ $S['tech_title'] }}</h2>
                    <div class="tg">
                        @foreach($technologies as $t)<div style="--c:{{ $t->color }}"><b>{{ $t->symbol }}</b>{{ $t->name }}</div>@endforeach
                    </div>
                    <p class="note">&ldquo;{{ $S['quote'] }}&rdquo;<em>RZA</em></p>
                </div>
            @endif

            @if($show['det'])
                <div class="lib-panel det" data-det>
                    <h2 class="lib-h">{{ $S['details_title'] }}</h2>
                    <svg class="det-bottle" aria-hidden="true"><use href="#p-elixir"/></svg>
                    <div class="sheet">
                        <h3>{{ __('house.library.info') }}</h3>
                        <dl>
                            <dt>{{ __('house.library.client') }}</dt><dd data-f="client" dir="auto">{{ $first['client'] }}</dd>
                            <dt>{{ __('house.library.tech') }}</dt><dd data-f="tech" dir="auto">{{ $first['tech'] }}</dd>
                            <dt>{{ __('house.library.live_demo') }}</dt><dd><a data-f="demo" href="{{ $first['demo'] }}" target="_blank" rel="noopener">{{ __('house.library.view_online') }}</a></dd>
                            <dt>{{ __('house.library.source') }}</dt><dd><a data-f="src" href="{{ $first['src'] }}" target="_blank" rel="noopener">{{ __('house.library.view_github') }}</a></dd>
                        </dl>
                        <a class="link-arrow sheet-link" data-f="page" href="{{ $first['page'] }}">{{ __('house.library.case_study') }}</a>
                        <h3>{{ __('house.library.gallery') }}</h3>
                        <div class="gal">
                            <button type="button" data-gprev aria-label="{{ __('house.common.prev') }}"><x-icon name="chev-left" class="flip-rtl"/></button>
                            <span class="screen" data-thumb></span><span class="screen" data-thumb></span><span class="screen" data-thumb></span>
                            <button type="button" data-gnext aria-label="{{ __('house.common.next') }}"><x-icon name="chev-right" class="flip-rtl"/></button>
                        </div>
                    </div>
                </div>
            @endif

            @if($show['proc'])
                <div class="lib-panel proc">
                    <h2 class="lib-h">{{ $S['process_title'] }}</h2>
                    <ol>
                        @foreach($steps as $i => $step)
                            <li><i>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</i><p><b>{{ $step->title }}</b><span>{{ $step->description }}</span></p></li>
                        @endforeach
                    </ol>
                </div>
            @endif

            @if($show['cta'])
                <div class="lib-panel cta">
                    <span class="mk">R<b>Z</b>A</span>
                    <h2>{!! nl2br(e($S['cta_title'])) !!}</h2>
                    <p>{{ $S['cta_text'] }}</p>
                    <a class="btn btn--block" href="{{ $link($S['cta_btn_url']) }}">{{ $S['cta_btn_label'] }} <x-icon name="arrow-right" class="flip-rtl"/></a>
                </div>
            @endif
        </section>
    @endif

    {{-- data for library.js (projects + settings), never executed --}}
    <script type="application/json" id="lib-data">@json($payload)</script>
@endsection
