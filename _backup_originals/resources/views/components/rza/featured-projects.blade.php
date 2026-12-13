@props(['projects' => []])
<section class="rza-featured-section" id="featured-projects">
    <div class="rza-section-heading">
        <h2><i></i> Our featured works</h2>
        <a href="{{ url('/portfolio') }}">View all projects <span>⟶</span></a>
    </div>
    <div class="rza-project-grid">
        @foreach($projects as $project)
            <x-rza.project-card :project="$project" />
        @endforeach
    </div>
</section>
