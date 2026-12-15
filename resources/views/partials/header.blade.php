@php
    $fa = app()->isLocale('fa');
    $ledgerCount = app(\App\Services\Cart::class)->count();
@endphp

<header class="rza-legacy-header">
    <a class="rza-legacy-brand" href="{{ route('home') }}" aria-label="RZA">
        <strong>RZA<span>®</span></strong>
        <small>DIGITAL PRODUCT STUDIO</small>
    </a>

    <nav class="rza-legacy-nav" aria-label="{{ $fa ? 'ناوبری اصلی' : 'Main navigation' }}">
        <a href="{{ route('home') }}#services">{{ $fa ? 'خدمات' : 'Services' }}</a>
        <a href="{{ route('portfolio.index') }}">{{ $fa ? 'راهکارها' : 'Selected work' }}</a>
        <a href="{{ route('shop.index') }}">{{ $fa ? 'محصولات' : 'Products' }}</a>
        <a href="{{ route('courses.index') }}">{{ $fa ? 'آکادمی' : 'Academy' }}</a>
        <a href="{{ route('posts.index') }}">{{ $fa ? 'یادداشت‌ها' : 'Notes' }}</a>
    </nav>

    <div class="rza-legacy-actions">
        <a class="rza-legacy-lang" href="{{ route('lang.switch', ['locale' => $fa ? 'en' : 'fa']) }}">{{ $fa ? 'EN' : 'فا' }}</a>
        <a class="rza-legacy-account" href="{{ auth()->check() ? route('account') : route('login') }}">{{ auth()->check() ? ($fa ? 'حساب من' : 'Account') : ($fa ? 'ورود' : 'Sign in') }}</a>
        <a class="rza-legacy-cart" href="{{ route('cart.show') }}" aria-label="{{ $fa ? 'سبد خرید' : 'Cart' }}">
            {{ $fa ? 'سبد' : 'Cart' }} <b>{{ $ledgerCount }}</b>
        </a>
        <a class="rza-legacy-cta" href="{{ route('home') }}#contact">{{ $fa ? 'تعریف پروژه' : 'Start a project' }} ↗</a>
        <button class="rza-legacy-menu" type="button" aria-expanded="false" aria-controls="rza-legacy-mobile" data-rza-legacy-menu aria-label="{{ $fa ? 'باز کردن منو' : 'Open menu' }}">
            <span></span><span></span>
        </button>
    </div>
</header>

<nav class="rza-legacy-mobile" id="rza-legacy-mobile" hidden aria-label="{{ $fa ? 'منوی موبایل' : 'Mobile navigation' }}">
    <a href="{{ route('home') }}#services">{{ $fa ? 'خدمات' : 'Services' }}</a>
    <a href="{{ route('portfolio.index') }}">{{ $fa ? 'راهکارها' : 'Selected work' }}</a>
    <a href="{{ route('shop.index') }}">{{ $fa ? 'محصولات نرم‌افزاری' : 'Software products' }}</a>
    <a href="{{ route('courses.index') }}">{{ $fa ? 'آکادمی' : 'Academy' }}</a>
    <a href="{{ route('posts.index') }}">{{ $fa ? 'یادداشت‌ها' : 'Notes' }}</a>
    <a href="{{ route('home') }}#contact">{{ $fa ? 'ثبت درخواست پروژه' : 'Project inquiry' }}</a>
</nav>
