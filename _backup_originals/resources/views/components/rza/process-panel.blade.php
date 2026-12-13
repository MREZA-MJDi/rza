@props(['steps' => collect(), 'title' => 'Our process'])

<section class="rza-lower-panel rza-process-panel">
    <div class="rza-panel-heading"><span>{{ $title }}</span><i></i></div>
    <ol class="rza-process-list">
        @foreach($steps as $index => $step)
            <li><b>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</b><div><strong>{{ $step->title }}</strong><small>{{ $step->description }}</small></div></li>
        @endforeach
    </ol>
</section>
