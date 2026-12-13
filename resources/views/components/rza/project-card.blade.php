@props(['project'])
<article class="rza-project-card" data-project-card data-category="{{ $project['category'] }}">
    <a class="rza-project-image" href="{{ url('/portfolio/'.$project['slug']) }}" aria-label="Open {{ $project['name'] }} case study">
        <img src="{{ asset($project['image']) }}" alt="{{ $project['name'] }} project preview" loading="lazy">
        <span class="rza-project-image-shade"></span>
        <span class="rza-project-type"><i></i>{{ $project['type'] }}</span>
    </a>
    <div class="rza-project-info">
        <div class="rza-project-title-row"><h3>{{ $project['name'] }}</h3><span class="rza-red-stamp">R</span></div>
        <p>{{ $project['summary'] }}</p>
        <div class="rza-project-actions">
            <a href="{{ url('/portfolio/'.$project['slug']) }}" class="rza-small-action">View project <span>↗</span></a>
            <button type="button" class="rza-play-action" data-open-video data-video-title="{{ $project['name'] }}" data-video-url="{{ $project['video'] ?? '' }}" aria-label="Play {{ $project['name'] }} showreel">▷</button>
        </div>
    </div>
</article>
