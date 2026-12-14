@props(['categories' => [], 'projectCount' => 0])

<aside class="rza-sidebar rza-archive-sidebar">
    <section class="rza-sidebar-panel rza-journal-panel">
        <div class="rza-journal-title"><span>✥</span><b>{{ __('rza.sidebar.journal') }}</b></div>
        <nav class="rza-journal-nav" aria-label="{{ __('rza.sidebar.nav') }}">
            <a href="#case-overview"><span>✧</span>{{ __('rza.sidebar.overview') }}</a>
            <a class="is-current" href="#case-gallery"><span>▣</span>{{ __('rza.sidebar.projects') }}</a>
            <a href="#case-technologies"><span>⚙</span>{{ __('rza.sidebar.technologies') }}</a>
            <a href="#case-results"><span>▤</span>{{ __('rza.sidebar.case_studies') }}</a>
            <a href="#case-links"><span>♧</span>{{ __('rza.sidebar.resources') }}</a>
            <a href="{{ route('home') }}#about"><span>♙</span>{{ __('rza.sidebar.about') }}</a>
            <button type="button" data-open-contact><span>✉</span>{{ __('rza.sidebar.contact') }}</button>
        </nav>
        <div class="rza-journal-categories">
            <small>{{ __('rza.sidebar.collections') }}</small>
            <button type="button" class="is-active" data-project-filter="all" aria-pressed="true"><span>{{ __('rza.sidebar.all') }}</span><b>{{ $projectCount }}</b></button>
            @foreach($categories as $category)
                @if($category['count'] > 0)
                    <button type="button" data-project-filter="{{ $category['slug'] }}" aria-pressed="false"><span>{{ $category['name'] }}</span><b>{{ $category['count'] }}</b></button>
                @endif
            @endforeach
        </div>
    </section>
    <div class="rza-sidebar-motto"><span>{{ __('rza.sidebar.motto_1') }}</span><span>{{ __('rza.sidebar.motto_2') }}</span><b>RZA</b></div>
</aside>
