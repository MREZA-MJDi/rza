<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'پنل مدیریت') | {{ config('studio.name') }}</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700&family=Vazirmatn:wght@400;500;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Vazirmatn', 'sans-serif'] }, colors: { void: '#0d0d0d', parchment: '#f4efe6', limeNeon: '#c8f526', orangeBlast: '#ff5e1a' } } } };</script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>body{background:#0d0d0d;color:#f4efe6;font-family:'Vazirmatn',sans-serif}</style>
</head>
<body class="antialiased">
@php
$menu = [
    ['admin.dashboard', 'داشبورد', '▦', []],
    ['admin.orders.index', 'سفارش‌ها', '🧾', []],
    ['admin.requests.index', 'درخواست پروژه', '📩', []],
    ['admin.portfolio.edit', 'کنترل صفحه‌ی نمونه‌کار', '🎛', []],
];
@endphp
<div class="min-h-screen lg:flex">
    <aside class="lg:w-64 shrink-0 bg-[#080808] border-b lg:border-b-0 lg:border-s border-white/15 p-4 lg:min-h-screen">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 font-black text-xl mb-5"><span class="bg-limeNeon text-void rounded-lg w-9 h-9 flex items-center justify-center">RZ</span> مدیریت</a>
        <nav class="flex lg:flex-col gap-1 overflow-x-auto text-sm font-bold" aria-label="منوی مدیریت">
            @foreach($menu as [$r, $label, $icon])
                <a href="{{ route($r) }}" class="whitespace-nowrap px-3 py-2 rounded-lg {{ request()->routeIs($r) ? 'bg-limeNeon text-void' : 'hover:bg-white/10' }}">{{ $icon }} {{ $label }}</a>
            @endforeach
            <div class="hidden lg:block border-t border-white/10 my-2"></div>
            @foreach(config('admin.resources') as $key => $res)
                <a href="{{ route('admin.resource.index', $key) }}" class="whitespace-nowrap px-3 py-2 rounded-lg {{ request()->route('resource') === $key ? 'bg-limeNeon text-void' : 'hover:bg-white/10' }}">{{ $res['icon'] }} {{ $res['label'] }}</a>
            @endforeach
            <div class="hidden lg:block border-t border-white/10 my-2"></div>
            <a href="{{ route('home') }}" target="_blank" class="whitespace-nowrap px-3 py-2 rounded-lg hover:bg-white/10">↗ مشاهده‌ی سایت</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="w-full text-start whitespace-nowrap px-3 py-2 rounded-lg hover:bg-white/10 text-orangeBlast">خروج</button></form>
        </nav>
    </aside>
    <main class="flex-1 p-4 sm:p-8 space-y-6 min-w-0">
        @if(session('ok'))<div class="bg-limeNeon text-void font-bold px-4 py-3 rounded-lg" role="status">{{ session('ok') }}</div>@endif
        @if($errors->any())<div class="bg-orangeBlast text-void font-bold px-4 py-3 rounded-lg" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
