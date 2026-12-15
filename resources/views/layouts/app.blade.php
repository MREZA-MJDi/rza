@inject('cart', 'App\Services\Cart')
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->isLocale('fa') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="index,follow">
    <meta name="theme-color" content="#090909">
    <title>@yield('title', config('studio.name', 'RZA') . ' | ' . config('studio.tagline'))</title>
    <meta name="description" content="@yield('description', app()->isLocale('fa') ? 'توسعه نرم‌افزار، فروشگاه اینترنتی و سامانه‌های اختصاصی RZA.' : 'RZA custom software, commerce platforms and digital products.')">
    <link rel="canonical" href="{{ url()->current() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/studio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/rza-app.css') }}">
    @stack('head')
</head>
<body class="rza-app antialiased">
<header class="rza-app-header">
    <a class="rza-app-brand" href="{{ route('home') }}">
        <strong>RZA<span>®</span></strong>
        <small>DIGITAL PRODUCT STUDIO</small>
    </a>
    <nav class="rza-app-nav" aria-label="ناوبری اصلی">
        <a href="{{ route('home') }}#services">خدمات</a>
        <a href="{{ route('portfolio.index') }}">راهکارها</a>
        <a href="{{ route('shop.index') }}">محصولات</a>
        <a href="{{ route('courses.index') }}">آکادمی</a>
        <a href="{{ route('posts.index') }}">یادداشت‌ها</a>
    </nav>
    <div class="rza-app-actions">
        <a class="rza-app-lang" href="{{ route('lang.switch', ['locale' => app()->isLocale('fa') ? 'en' : 'fa']) }}">{{ app()->isLocale('fa') ? 'EN' : 'FA' }}</a>
        <a class="rza-app-cta" href="{{ route('home') }}#contact">ثبت درخواست ↗</a>
        <a class="rza-app-cart" href="{{ route('cart.show') }}" aria-label="سبد خرید">
            <span>سبد</span><b>{{ $cart->count() }}</b>
        </a>
        <button class="rza-app-menu" type="button" aria-expanded="false" aria-controls="rza-app-mobile-nav" data-rza-app-menu aria-label="باز کردن منو"><span></span><span></span></button>
    </div>
</header>
<nav class="rza-app-mobile-nav" id="rza-app-mobile-nav" hidden>
    <a href="{{ route('home') }}#services">خدمات</a>
    <a href="{{ route('portfolio.index') }}">راهکارها</a>
    <a href="{{ route('shop.index') }}">محصولات</a>
    <a href="{{ route('courses.index') }}">آکادمی</a>
    <a href="{{ route('posts.index') }}">یادداشت‌ها</a>
    <a href="{{ route('home') }}#contact">ثبت درخواست پروژه</a>
</nav>

@if (session('ok'))
    <div class="rza-app-flash" role="status">{{ session('ok') }}</div>
@endif
@if ($errors->any())
    <div class="rza-app-errors" role="alert">
        @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif

<main class="rza-app-main">
    @yield('content')
</main>

<footer class="rza-app-footer">
    <div class="rza-app-footer-main">
        <a href="{{ route('home') }}" class="rza-app-footer-logo">RZA<span>®</span></a>
        <p>توسعه نرم‌افزار و سامانه‌های اختصاصی؛ با محدوده روشن و تحویل قابل بررسی.</p>
        <a href="{{ route('home') }}#contact">شروع همکاری ↗</a>
    </div>
    <div class="rza-app-footer-bottom">
        <span>© {{ date('Y') }} RZA DIGITAL STUDIO</span>
        <div>
            <a href="{{ route('shop.index') }}">فروشگاه</a>
            <a href="{{ route('portfolio.index') }}">راهکارها</a>
            @if (config('studio.contact_email'))
                <a href="mailto:{{ config('studio.contact_email') }}">{{ config('studio.contact_email') }}</a>
            @endif
            <a href="{{ route('admin.login') }}" rel="nofollow">ورود مدیریت</a>
        </div>
    </div>
</footer>
@stack('scripts')
</body>
</html>
