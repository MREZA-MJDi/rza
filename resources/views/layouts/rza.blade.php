<!doctype html>
<html lang="en" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#100c09">
    <title>@yield('title', 'RZA Digital Studio — We Build Digital Experiences')</title>
    <meta name="description" content="@yield('description', 'RZA Digital Studio — web engineering, creative production and digital growth.')">
    @vite(['resources/css/rza-casebook.css', 'resources/js/rza-casebook.js'])
    @stack('head')
</head>
<body class="rza-body">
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
