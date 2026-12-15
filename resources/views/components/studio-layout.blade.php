@props([
    'title' => 'RZA | Digital Product Studio',
    'description' => 'توسعه نرم‌افزار، فروشگاه اینترنتی و سامانه‌های اختصاصی RZA.',
])

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->isLocale('fa') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="index,follow">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/studio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rza-app.css') }}">
    @stack('head')
</head>
<body class="rza-app antialiased">
    <x-studio.layout.header />
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 studio-flow">
        {{ $slot }}
    </main>
    <x-studio.layout.footer />
    <x-studio.widgets.cart-drawer />
    <x-studio.widgets.order-modal />
    <x-studio.widgets.toast />
    <script src="{{ asset('js/studio/app.js') }}" defer></script>
    <script src="{{ asset('js/studio/extra.js') }}" defer></script>
    <script src="{{ asset('js/studio/motion.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
