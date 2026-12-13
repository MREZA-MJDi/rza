@props(['name'])
<svg {{ $attributes->merge(['class' => 'ic']) }} aria-hidden="true" focusable="false"><use href="#i-{{ $name }}"/></svg>
