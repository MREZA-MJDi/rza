<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="theme-color" content="#090909">
    <title>@yield('title', 'پنل مدیریت') | {{ config('studio.name', 'RZA') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/studio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rza-app.css') }}">
    <style>
        body{background:#090909;color:#f2eee9;font-family:'RzaVazir',Tahoma,sans-serif}
        .admin-shell{min-height:100vh;display:flex}
        .admin-sidebar{width:260px;flex-shrink:0;background:#070707;border-inline-end:1px solid rgba(242,238,233,.14);padding:22px 16px}
        .admin-sidebar a{display:block;padding:10px 12px;border-radius:4px;font-size:12px;color:#b9b1ab}
        .admin-sidebar a:hover,.admin-sidebar a.active{background:rgba(197,31,67,.15);color:#fff}
        .admin-content{min-width:0;flex:1;padding:clamp(18px,4vw,44px)}
        .admin-brand{display:flex;align-items:center;gap:10px;margin-bottom:26px;font-size:18px;font-weight:700}
        .admin-brand strong{font:700 29px 'RzaSerif',serif;color:#f2eee9}
        .admin-brand strong span{color:#c51f43}
        @media(max-width:850px){.admin-shell{display:block}.admin-sidebar{width:auto;border-inline-end:0;border-bottom:1px solid rgba(242,238,233,.14)}.admin-nav{display:flex;gap:4px;overflow-x:auto}.admin-sidebar a{white-space:nowrap}.admin-content{padding:18px}}
    </style>
</head>
<body class="antialiased">
@php
$menu = [
    ['admin.dashboard', 'داشبورد', '▦'],
    ['admin.studio-leads.index', 'درخواست‌های RZA', '✉'],
    ['admin.orders.index', 'سفارش‌ها', '▤'],
    ['admin.requests.index', 'درخواست پروژه', '↗'],
    ['admin.portfolio.edit', 'کنترل نمونه‌کار', '◈'],
];
@endphp
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand"><strong>RZA<span>®</span></strong><span>مدیریت</span></a>
        <nav class="admin-nav" aria-label="منوی مدیریت">
            @foreach ($menu as [$routeName, $label, $icon])
                <a href="{{ route($routeName) }}" class="{{ request()->routeIs($routeName) ? 'active' : '' }}">{{ $icon }} {{ $label }}</a>
            @endforeach
            <div class="hidden lg:block border-t border-white/10 my-3"></div>
            @foreach (config('admin.resources') as $key => $resource)
                <a href="{{ route('admin.resource.index', $key) }}" class="{{ request()->route('resource') === $key ? 'active' : '' }}">{{ $resource['icon'] }} {{ $resource['label'] }}</a>
            @endforeach
            <div class="hidden lg:block border-t border-white/10 my-3"></div>
            <a href="{{ route('home') }}" target="_blank" rel="noopener">↗ مشاهده سایت</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="w-full text-start px-3 py-2 text-sm text-red-300">خروج</button></form>
        </nav>
    </aside>
    <main class="admin-content space-y-6">
        @if (session('ok'))<div class="bg-green-950 border border-green-800 text-green-200 px-4 py-3 rounded" role="status">{{ session('ok') }}</div>@endif
        @if ($errors->any())<div class="bg-red-950 border border-red-800 text-red-100 px-4 py-3 rounded" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
