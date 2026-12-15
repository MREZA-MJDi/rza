{{-- Shared layout for public casebook and legacy content pages. --}}
@php
    $room = trim($__env->yieldContent('room')) ?: 'hall';
    $locale = app()->getLocale();
    $dir = in_array($locale, ['fa', 'ar', 'he', 'ur'], true) ? 'rtl' : 'ltr';
    $siteName = $siteName ?? config('studio.name', 'RZA');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@hasSection('title')@yield('title') | @endif{{ $siteName }}</title>
    <meta name="description" content="@yield('description', __('house.meta.description'))">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <meta name="theme-color" content="#090909">
    <link rel="canonical" href="{{ url()->current() }}">
    @include('partials.head-assets', ['room' => $room])
    <link rel="stylesheet" href="{{ asset('css/rza-app.css') }}?v=2">
    @stack('head')
</head>
<body class="rza-legacy" data-room="{{ $room }}">
    <a class="skip" href="#main">{{ __('house.common.skip') }}</a>
    @include('partials.icons')

    @yield('body')

    <script type="module" src="{{ asset('js/app.js') }}?v={{ @filemtime(public_path('js/app.js')) }}"></script>
    @if(file_exists(public_path("js/rooms/{$room}.js")))
        <script type="module" src="{{ asset("js/rooms/{$room}.js") }}?v={{ @filemtime(public_path("js/rooms/{$room}.js")) }}"></script>
    @endif
    @stack('scripts')
</body>
</html>
