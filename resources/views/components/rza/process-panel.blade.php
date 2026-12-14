@props(['steps' => collect(), 'title' => null])

<section class="rza-lower-panel rza-process-panel">
    <div class="rza-panel-heading"><span>{{ $title ?: __('rza.process.title') }}</span><i></i></div>
    <ol class="rza-process-list">
        @foreach($steps as $index => $step)
            <li><b>{{ app()->getLocale() === 'fa' ? strtr(str_pad($index + 1, 2, '0', STR_PAD_LEFT), ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']) : str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</b><div><strong>{{ $step->title }}</strong><small>{{ $step->description }}</small></div></li>
        @endforeach
    </ol>
</section>
