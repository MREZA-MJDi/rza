{{--
  BASE LAYOUT: <html>, head assets, room theming, scripts.
  Pages never extend this directly; use layouts.house (top header) or layouts.spine (Library).

  Every page declares its room:   @section('room', 'workshop')
  The room decides: <body data-room>, the palette (core/themes.css),
  public/css/rooms/{room}.css and public/js/rooms/{room}.js (loaded if present).
--}}
@php
    $room = trim($__env->yieldContent('room')) ?: 'hall';
    $locale = app()->getLocale();
    $dir = in_array($locale, ['fa', 'ar', 'he', 'ur'], true) ? 'rtl' : 'ltr';
    $siteName = $siteName ?? ($S['brand_name'] ?? __('house.brand.full'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}" dir="{{ $dir }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | @endif{{ $siteName }}</title>
    <meta name="description" content="@yield('description', __('house.meta.description'))">
    <meta name="theme-color" content="#120a09">
    @include('partials.head-assets', ['room' => $room])
    @stack('head')
</head>
<body data-room="{{ $room }}">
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
