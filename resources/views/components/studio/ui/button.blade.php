@props(['variant' => 'primary', 'type' => 'button', 'href' => null])
@php
    $base = 'inline-flex items-center justify-center gap-2 min-h-[44px] font-black text-sm transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-limeNeon';
    $box = 'px-5 py-3 border-2 border-black text-void';
    $style = [
        'primary'   => "$box bg-orangeBlast shadow-[4px_4px_0px_#c8f526] hover:bg-limeNeon",
        'secondary' => "$box bg-limeNeon shadow-[4px_4px_0px_#ff5e1a] hover:bg-orangeBlast",
        'link'      => 'self-start text-limeNeon hover:text-orangeBlast',
    ][$variant];
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class("$base $style") }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class("$base $style") }}>{{ $slot }}</button>
@endif
