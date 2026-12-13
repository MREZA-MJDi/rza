@props(['categories' => [], 'projectCount' => 0])

<aside class="rza-sidebar rza-archive-sidebar">
    <section class="rza-sidebar-panel rza-journal-panel">
        <div class="rza-journal-title"><span>✥</span><b>JOURNAL</b></div>
        <nav class="rza-journal-nav" aria-label="Portfolio navigation">
            <a href="#case-overview"><span>✧</span>Overview</a>
            <a class="is-current" href="#case-gallery"><span>▣</span>Projects</a>
            <a href="#case-technologies"><span>⚙</span>Technologies</a>
            <a href="#case-results"><span>▤</span>Case studies</a>
            <a href="#case-links"><span>♧</span>Resources</a>
            <a href="{{ route('home') }}#about"><span>♙</span>About me</a>
            <button type="button" data-open-contact><span>✉</span>Contact</button>
        </nav>
        <div class="rza-journal-categories">
            <small>COLLECTIONS</small>
            <button type="button" class="is-active" data-project-filter="all" aria-pressed="true"><span>All projects</span><b>{{ $projectCount }}</b></button>
            @foreach($categories as $category)
                @if($category['count'] > 0)
                    <button type="button" data-project-filter="{{ $category['slug'] }}" aria-pressed="false"><span>{{ $category['name'] }}</span><b>{{ $category['count'] }}</b></button>
                @endif
            @endforeach
        </div>
    </section>
    <div class="rza-sidebar-motto"><span>Ideas become</span><span>experiences.</span><b>RZA</b></div>
</aside>
