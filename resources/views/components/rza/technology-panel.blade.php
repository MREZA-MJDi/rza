@props(['technologies' => collect(), 'quote' => null, 'title' => null])

<section class="rza-lower-panel rza-tech-panel">
    <div class="rza-panel-heading"><span>{{ $title ?: __('rza.tech.title') }}</span><i></i></div>
    <div class="rza-tech-grid">
        @forelse($technologies as $technology)
            <div class="rza-tech-item"><b style="color: {{ $technology->color }}">{{ $technology->symbol }}</b><span>{{ $technology->name }}</span></div>
        @empty
            <p>{{ __('rza.tech.empty') }}</p>
        @endforelse
    </div>
    <div class="rza-tech-quote"><span>{{ app()->getLocale() === 'fa' ? '«' : '“' }}{{ $quote ?: __('rza.tech.quote') }}{{ app()->getLocale() === 'fa' ? '»' : '”' }}</span><b>RZA</b></div>
</section>
