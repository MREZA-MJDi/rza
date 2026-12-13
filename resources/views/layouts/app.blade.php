@inject('cart', 'App\Services\Cart')
<!DOCTYPE html>
<html lang="fa" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('studio.name') . ' | ' . config('studio.tagline'))</title>
    <meta name="description" content="@yield('description', 'استودیوی دیجیتال ' . config('studio.name') . ': توسعه نرم‌افزار، تدوین ریلز، آموزش و محصولات دیجیتال.')">
    <meta name="theme-color" content="#0d0d0d">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@600;700&family=JetBrains+Mono:wght@500;700;800&family=Vazirmatn:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    {{-- برای شروع سریع از Tailwind CDN استفاده شده. برای پروداکشن بهتر است با Vite کامپایل شود (README). --}}
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { sans: ['Vazirmatn', 'sans-serif'], hud: ['Chakra Petch', 'sans-serif'], mono: ['JetBrains Mono', 'monospace'] },
            colors: { void: '#0d0d0d', parchment: '#f4efe6', limeNeon: '#c8f526', orangeBlast: '#ff5e1a', terracotta: '#c45d4f', amberTech: '#e0a15e', sageTech: '#729671', greyTech: '#c4c4c4' }
        } } };
    </script>
    <link rel="stylesheet" href="{{ asset('css/studio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body class="antialiased selection:bg-limeNeon selection:text-void">
<header class="sticky top-0 z-40 bg-void/90 backdrop-blur-md border-b border-white/15">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex items-center justify-between gap-3">
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <div class="w-11 h-11 bg-limeNeon rounded-xl border-2 border-void flex items-center justify-center shadow-[3px_3px_0px_#ff5e1a] group-hover:rotate-6 transition-transform">
                <svg class="w-6 h-6 text-void" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polygon points="5 3 19 12 5 21 5 3" fill="currentColor"/><line x1="21" y1="4" x2="21" y2="20" stroke-width="3"/></svg>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="font-black text-xl sm:text-2xl tracking-tight text-parchment">{{ config('studio.name') }}</span>
                    <span class="font-hud text-xs bg-orangeBlast text-void font-bold px-1.5 py-0.5 rounded">STUDIO</span>
                </div>
                <p class="text-[11px] text-gray-400 font-mono">CODE // CREATIVE // GROWTH</p>
            </div>
        </a>
        <nav class="hidden lg:flex items-center gap-5 text-sm font-bold" aria-label="ناوبری اصلی">
            <a href="{{ route('home') }}#services" class="hover:text-limeNeon">خدمات</a>
            <a href="{{ route('portfolio.index') }}" class="hover:text-limeNeon">پروژه‌ها</a>
            <a href="{{ route('courses.index') }}" class="hover:text-limeNeon">آکادمی</a>
            <a href="{{ route('posts.index') }}" class="hover:text-limeNeon">ترفندها</a>
            <a href="{{ route('shop.index') }}" class="hover:text-limeNeon">فروشگاه</a>
        </nav>
        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('home') }}#request" class="hidden sm:inline-flex bg-orangeBlast text-void font-extrabold text-sm px-4 py-2.5 rounded-xl btn-brutal hover:bg-limeNeon">ثبت سفارش پروژه</a>
            <a href="{{ route('cart.show') }}" class="relative bg-parchment text-void px-3 sm:px-4 py-2.5 rounded-xl btn-brutal flex items-center gap-2 font-extrabold text-sm hover:bg-limeNeon" aria-label="سبد خرید">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span class="hidden sm:inline">سبد خرید</span>
                <span class="bg-void text-limeNeon font-mono text-xs font-bold w-6 h-6 rounded-full flex items-center justify-center">{{ $cart->count() }}</span>
            </a>
        </div>
    </div>
    {{-- ناوبری موبایل --}}
    <nav class="lg:hidden flex gap-4 overflow-x-auto px-4 pb-3 text-xs font-bold border-t border-white/10 pt-2" aria-label="ناوبری موبایل">
        <a href="{{ route('portfolio.index') }}">پروژه‌ها</a><a href="{{ route('courses.index') }}">آکادمی</a>
        <a href="{{ route('posts.index') }}">ترفندها</a><a href="{{ route('shop.index') }}">فروشگاه</a>
        <a href="{{ route('home') }}#request">سفارش پروژه</a>
    </nav>
</header>

<main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-24">
    @if(session('ok'))<div class="bg-limeNeon text-void font-bold px-4 py-3 border-2 border-black" role="status">{{ session('ok') }}</div>@endif
    @if($errors->any())
        <div class="bg-orangeBlast text-void font-bold px-4 py-3 border-2 border-black" role="alert">
            @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif
    @yield('content')
</main>

<footer class="mt-24 border-t-2 border-white/15 bg-[#080808] text-parchment py-12 px-4 sm:px-6">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-limeNeon rounded-xl flex items-center justify-center text-void font-black text-lg">RZ</div>
            <div>
                <p class="font-black text-lg">{{ config('studio.name') }} | استودیوی دیجیتال</p>
                <p class="text-xs text-gray-400">توسعه نرم‌افزار • تدوین • آموزش • محصولات دیجیتال</p>
            </div>
        </div>
        <div class="flex flex-wrap justify-center gap-4 text-xs font-bold text-gray-400">
            <a href="{{ config('studio.telegram_url') }}" rel="noopener">تلگرام</a>
            <a href="{{ config('studio.instagram_url') }}" rel="noopener">اینستاگرام</a>
            <a href="{{ route('admin.login') }}" rel="nofollow">ورود مدیر</a>
        </div>
    </div>
</footer>
</body>
</html>
