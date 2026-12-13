@extends('layouts.base')

@section('room', 'library')
@php
    $portfolioLocale = in_array(app()->getLocale(), ['fa', 'en'], true) ? app()->getLocale() : 'fa';
    $portfolioSeo = data_get($portfolioPages, 'portfolio.' . $portfolioLocale, []);
@endphp
@section('title', $portfolioSeo['seo_title'] ?? 'نمونه‌کارها | استودیو دیجیتال RZA')
@section('description', $portfolioSeo['seo_description'] ?? 'راهکارهای دیجیتال و سامانه‌های قابل توسعه RZA.')

@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="alternate" hreflang="fa" href="{{ route('portfolio.index') }}?lang=fa">
    <link rel="alternate" hreflang="en" href="{{ route('portfolio.index') }}?lang=en">
    <link rel="alternate" hreflang="x-default" href="{{ route('portfolio.index') }}?lang=fa">
    <script>const portfolioLocale=new URLSearchParams(location.search).get('lang');if(portfolioLocale==='fa'||portfolioLocale==='en'){document.documentElement.lang=portfolioLocale;document.documentElement.dir=portfolioLocale==='fa'?'rtl':'ltr';}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600&family=Vazirmatn:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('rza-portfolio/assets/css/style.css') }}?v=4">
@endpush

@section('body')
<div class="app">
    <aside class="side" id="side" aria-label="Portfolio navigation"></aside>
    <main class="frame" id="main" tabindex="-1">
        <noscript>
            <h1>استودیو دیجیتال RZA</h1>
            <p>برای مشاهده نمونه‌کارها، جاوااسکریپت را فعال کنید.</p>
        </noscript>
    </main>
</div>
@endsection

@push('scripts')
<script>
window.RZA = {
    base: '',
    api: { lead: @json(route('request.store')) },
    lang: @json(app()->getLocale()),
    langSwitch: @json(url('/lang')),
    isAuthenticated: @json(auth()->check()),
    accountUrl: @json(auth()->check() ? route('account') : route('login')),
    registerUrl: @json(route('register')),
    accountLabel: @json(auth()->check() ? (app()->isLocale('fa') ? 'حساب من' : 'My account') : (app()->isLocale('fa') ? 'ورود' : 'Sign in')),
    registerLabel: @json(app()->isLocale('fa') ? 'ثبت‌نام' : 'Create account'),
    blogUrl: @json(route('posts.index')),
    images: { logo: '', more: '' },
    social: {
        github: @json($S['social_github'] ?? ''),
        linkedin: @json($S['social_linkedin'] ?? ''),
        instagram: @json($S['social_instagram'] ?? ''),
        youtube: @json($S['social_youtube'] ?? ''),
        telegram: @json($S['social_telegram'] ?? '')
    },
    contact: {
        telegram: @json($S['contact_telegram'] ?? ''),
        whatsapp: @json($S['contact_whatsapp'] ?? ''),
        phone: @json($S['contact_phone'] ?? '')
    },
    pages: @json($portfolioPages),
    about: { fa: @json(data_get($portfolioPages, 'about.fa.body', '')), en: @json(data_get($portfolioPages, 'about.en.body', '')) },
    services: @json($portfolioServices),
    stats: [],
    testimonials: []
};
window.RZA_PROJECTS = @json($portfolioProjects);
window.RZA_PAGES = @json($portfolioPages);
window.RZA_STATS = @json($portfolioStats);
window.RZA_TESTIMONIALS = @json($portfolioTestimonials);
</script>
<script src="{{ asset('rza-portfolio/assets/js/i18n.js') }}?v=4"></script>
<script src="{{ asset('rza-portfolio/assets/js/app.js') }}?v=4"></script>
@endpush
