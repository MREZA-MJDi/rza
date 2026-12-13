@props(['categories' => [], 'projectCount' => 0])

<aside class="rza-sidebar">
    <section class="rza-sidebar-panel">
        <div class="rza-panel-heading"><span>Project categories</span><i></i></div>
        <nav class="rza-category-list" aria-label="Project categories">
            <button type="button" class="is-active" data-project-filter="all" aria-pressed="true">
                <span class="cat-icon">✣</span><span>All projects</span><b>{{ $projectCount }}</b>
            </button>
            @foreach($categories as $index => $category)
                @if($category['count'] > 0)
                    <button type="button" data-project-filter="{{ $category['slug'] }}" aria-pressed="false">
                        <span class="cat-icon">{{ ['▣', '▯', '⌁', '▷', '✧'][$index % 5] }}</span>
                        <span>{{ $category['name'] }}</span>
                        <b>{{ $category['count'] }}</b>
                    </button>
                @endif
            @endforeach
        </nav>
        <div class="rza-sidebar-foot"><span>Selected archive</span><strong>{{ $projectCount }} <small>case files</small></strong></div>
    </section>
    <div class="rza-sidebar-motto">
        <span>Turn ideas</span><span>into digital</span><span>reality.</span>
        <b>RZA</b>
    </div>
</aside>
