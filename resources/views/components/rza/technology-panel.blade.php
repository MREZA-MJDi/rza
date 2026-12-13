@props(['technologies' => collect(), 'quote' => 'Code. Create. Innovate.', 'title' => 'Our technologies'])

<section class="rza-lower-panel rza-tech-panel">
    <div class="rza-panel-heading"><span>{{ $title }}</span><i></i></div>
    <div class="rza-tech-grid">
        @forelse($technologies as $technology)
            <div class="rza-tech-item" style="--tech-color: {{ $technology->color }}"><b>{{ $technology->symbol }}</b><span>{{ $technology->name }}</span></div>
        @empty
            <p>No technologies have been published yet.</p>
        @endforelse
    </div>
    <div class="rza-tech-quote"><span>“{{ $quote }}”</span><b>RZA</b></div>
</section>
