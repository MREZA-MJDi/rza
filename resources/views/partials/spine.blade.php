@php
    $fa = app()->isLocale('fa');
@endphp

<aside class="spine rza-casebook-spine">
    <a class="spine-logo" href="{{ route('home') }}" aria-label="RZA">
        <span class="mk">R<b>Z</b>A</span>
        <small>DIGITAL PRODUCT STUDIO</small>
    </a>
    <p class="spine-tag">{{ $fa ? 'توسعه نرم‌افزار و سامانه‌های اختصاصی' : 'CUSTOM SOFTWARE & DIGITAL SYSTEMS' }}</p>

    <nav class="spine-nav" aria-label="{{ $fa ? 'ناوبری اصلی' : 'Main navigation' }}">
        <a href="{{ route('home') }}"><span>⌂</span><span>{{ $fa ? 'خانه' : 'Home' }}</span></a>
        <a href="{{ route('home') }}#services"><span>⌘</span><span>{{ $fa ? 'خدمات' : 'Services' }}</span></a>
        <a href="{{ route('portfolio.index') }}" aria-current="page"><span>✦</span><span>{{ $fa ? 'راهکارها' : 'Selected work' }}</span></a>
        <a href="{{ route('shop.index') }}"><span>◇</span><span>{{ $fa ? 'محصولات' : 'Products' }}</span></a>
        <a href="{{ route('courses.index') }}"><span>✎</span><span>{{ $fa ? 'آکادمی' : 'Academy' }}</span></a>
        <a href="{{ route('posts.index') }}"><span>▤</span><span>{{ $fa ? 'یادداشت‌ها' : 'Notes' }}</span></a>
    </nav>

    <a class="btn btn--block spine-talk" href="{{ route('home') }}#contact">{{ $fa ? 'تعریف پروژه' : 'Start a project' }} ↗</a>

    <div class="spine-tools">
        <a href="{{ route('lang.switch', ['locale' => $fa ? 'en' : 'fa']) }}">{{ $fa ? 'English' : 'فارسی' }}</a>
        <a href="{{ auth()->check() ? route('account') : route('login') }}">{{ auth()->check() ? ($fa ? 'حساب من' : 'Account') : ($fa ? 'ورود' : 'Sign in') }}</a>
        @guest<a href="{{ route('register') }}">{{ $fa ? 'ثبت‌نام' : 'Create account' }}</a>@endguest
    </div>

    <div class="soc spine-soc">
        @if (config('studio.telegram_url'))
            <a href="{{ config('studio.telegram_url') }}" target="_blank" rel="noopener" aria-label="Telegram"><x-icon name="telegram"/></a>
        @endif
        @if (config('studio.instagram_url'))
            <a href="{{ config('studio.instagram_url') }}" target="_blank" rel="noopener" aria-label="Instagram"><x-icon name="instagram"/></a>
        @endif
    </div>
</aside>
