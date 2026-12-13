{{-- Stylesheets: shared core files (config/rooms.php) + the current room's own design system. --}}
@php
    $files = array_merge(config('rooms.css'), ['rooms/' . $room]);
@endphp
<link rel="preload" href="{{ asset('fonts/inter-latin-400-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
@foreach($files as $css)
    <link rel="stylesheet" href="{{ asset("css/{$css}.css") }}?v={{ @filemtime(public_path("css/{$css}.css")) }}">
@endforeach
