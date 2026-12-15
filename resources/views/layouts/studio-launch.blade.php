<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->isLocale('fa') ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#090909">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <title>@yield('title', 'RZA — Digital Product Studio')</title>
    <meta name="description" content="@yield('description', app()->isLocale('fa') ? 'استودیوی توسعه دیجیتال RZA؛ طراحی و ساخت سامانه‌های اختصاصی، فروشگاه اینترنتی، پنل مدیریتی و ابزارهای کسب‌وکار.' : 'RZA builds custom software, commerce platforms, management systems and practical digital products.')">
    <link rel="canonical" href="{{ route('home') }}">
    <link rel="alternate" hreflang="fa" href="{{ route('home', ['lang' => 'fa']) }}">
    <link rel="alternate" hreflang="en" href="{{ route('home', ['lang' => 'en']) }}">
    <link rel="alternate" hreflang="x-default" href="{{ route('home') }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="RZA">
    <meta property="og:locale" content="{{ app()->isLocale('fa') ? 'fa_IR' : 'en_US' }}">
    <meta property="og:url" content="{{ route('home') }}">
    <meta property="og:title" content="@yield('title', 'RZA — Digital Product Studio')">
    <meta property="og:description" content="@yield('description', 'Custom software, commerce systems and digital products.')">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="stylesheet" href="{{ asset('css/rza-launch.css') }}?v=1">
    <script type="application/ld+json">{!! json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => config('studio.name', 'RZA'),
        'url' => route('home'),
        'description' => app()->isLocale('fa')
            ? 'استودیوی توسعه نرم‌افزار و سامانه‌های اختصاصی'
            : 'Custom software and digital product studio',
        'email' => config('studio.contact_email'),
        'telephone' => config('studio.phone'),
        'sameAs' => array_values(array_filter([config('studio.telegram_url'), config('studio.instagram_url')])),
        'areaServed' => ['IR', 'Worldwide'],
        'availableLanguage' => ['Persian', 'English'],
    ], fn ($value) => $value !== null && $value !== ''), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @stack('head')
</head>
<body class="rza">
    <a class="rza-skip" href="#main">{{ app()->isLocale('fa') ? 'رفتن به محتوای اصلی' : 'Skip to content' }}</a>
    <header class="rza-header">
        <a class="rza-brand" href="{{ route('home') }}" aria-label="RZA home">
            <span class="rza-brand-mark">RZA<span>®</span></span>
            <span class="rza-brand-caption">DIGITAL PRODUCT STUDIO</span>
        </a>
        <nav class="rza-nav" aria-label="{{ app()->isLocale('fa') ? 'ناوبری اصلی' : 'Main navigation' }}">
            <a href="{{ route('home') }}#services">{{ app()->isLocale('fa') ? 'خدمات' : 'Services' }}</a>
            <a href="{{ route('home') }}#work">{{ app()->isLocale('fa') ? 'راهکارها' : 'Selected work' }}</a>
            <a href="{{ route('shop.index') }}">{{ app()->isLocale('fa') ? 'محصولات' : 'Products' }}</a>
            <a href="{{ route('home') }}#process">{{ app()->isLocale('fa') ? 'فرایند همکاری' : 'Process' }}</a>
        </nav>
        <div class="rza-header-actions">
            <a class="rza-lang" href="{{ route('lang.switch', ['locale' => app()->isLocale('fa') ? 'en' : 'fa']) }}" lang="{{ app()->isLocale('fa') ? 'en' : 'fa' }}">{{ app()->isLocale('fa') ? 'EN' : 'FA' }}</a>
            <a class="rza-header-cta" href="{{ route('home') }}#contact">{{ app()->isLocale('fa') ? 'تعریف پروژه' : 'Start a project' }} <span>↗</span></a>
            <button class="rza-menu-toggle" type="button" aria-expanded="false" aria-controls="rza-mobile-menu" aria-label="{{ app()->isLocale('fa') ? 'باز کردن منو' : 'Open menu' }}">
                <span></span><span></span>
            </button>
        </div>
    </header>

    <div class="rza-mobile-menu" id="rza-mobile-menu" hidden>
        <a href="{{ route('home') }}#services">{{ app()->isLocale('fa') ? 'خدمات' : 'Services' }}</a>
        <a href="{{ route('home') }}#work">{{ app()->isLocale('fa') ? 'راهکارها' : 'Selected work' }}</a>
        <a href="{{ route('shop.index') }}">{{ app()->isLocale('fa') ? 'محصولات نرم‌افزاری' : 'Software products' }}</a>
        <a href="{{ route('home') }}#process">{{ app()->isLocale('fa') ? 'فرایند همکاری' : 'Process' }}</a>
        <a href="{{ route('home') }}#contact">{{ app()->isLocale('fa') ? 'ثبت درخواست' : 'Project inquiry' }}</a>
    </div>

    <main id="main">
        @if (session('ok'))
            <div class="rza-flash" role="status">{{ session('ok') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="rza-footer">
        <div class="rza-footer-top">
            <a class="rza-footer-brand" href="{{ route('home') }}">RZA<span>®</span></a>
            <p>{{ app()->isLocale('fa') ? 'از مسئله واقعی شروع می‌کنیم؛ با محدوده روشن، اجرای فنی و تحویل قابل بررسی.' : 'We start with a real problem, define the scope, engineer the solution and make delivery verifiable.' }}</p>
            <a class="rza-back-top" href="#top" data-back-top>{{ app()->isLocale('fa') ? 'بازگشت به بالا' : 'Back to top' }} ↑</a>
        </div>
        <div class="rza-footer-bottom">
            <span>© {{ date('Y') }} RZA DIGITAL STUDIO</span>
            <div>
                <a href="{{ route('shop.index') }}">{{ app()->isLocale('fa') ? 'فروشگاه محصولات' : 'Software products' }}</a>
                <a href="{{ route('portfolio.index') }}">{{ app()->isLocale('fa') ? 'راهکارها' : 'Case studies' }}</a>
                @if (config('studio.contact_email'))
                    <a href="mailto:{{ config('studio.contact_email') }}">{{ config('studio.contact_email') }}</a>
                @endif
                <a href="{{ route('admin.login') }}" rel="nofollow">{{ app()->isLocale('fa') ? 'ورود مدیریت' : 'Admin' }}</a>
            </div>
        </div>
    </footer>
    <script src="{{ asset('js/rza-launch.js') }}?v=1" defer></script>
    @stack('scripts')
</body>
</html>
