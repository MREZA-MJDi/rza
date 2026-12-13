@props(['color' => '#c0392b', 'big' => false])
<svg {{ $attributes->merge(['class' => $big ? 'bottle bottle--lg' : 'bottle']) }} style="--c:{{ $color }}" aria-hidden="true"><use href="#bottle"/></svg>
