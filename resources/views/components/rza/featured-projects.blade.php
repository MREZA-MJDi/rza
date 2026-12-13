@props(['projects' => []])
<section class="rza-featured-section" id="featured-projects">
    <div class="rza-section-heading">
        <h2><i></i> {{ __('rza.featured.title') }}</h2>
        <a href="{{ url('/portfolio') }}">{{ __('rza.featured.view_all') }} <span>⟶</span></a>
    </div>
    <div class="rza-project-grid">
        @foreach($projects as $project)
            <x-rza.project-card :project="$project" />
        @endforeach
    </div>
</section>
