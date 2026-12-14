<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#100c09">
    <title>@yield('title', __('rza.meta.title'))</title>
    <meta name="description" content="@yield('description', __('rza.meta.description'))">
    @vite(['resources/css/rza-casebook.css', 'resources/js/rza-casebook.js'])
    <link rel="alternate" hreflang="en" href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}">
    <link rel="alternate" hreflang="fa" href="{{ request()->fullUrlWithQuery(['lang' => 'fa']) }}">
    @stack('head')
</head>
<body class="rza-body" data-i18n-lightbox-close="{{ __('rza.lightbox.close') }}" data-i18n-lightbox-alt="{{ __('rza.lightbox.alt') }}">
    <div class="rza-grain" aria-hidden="true"></div>
    <div class="rza-site-shell">
        <x-rza.header />
        @yield('content')
        <x-rza.footer :settings="$S" />
    </div>
    <x-rza.contact-modal />
    <x-rza.video-modal />
    @stack('scripts')
</body>
</html>
