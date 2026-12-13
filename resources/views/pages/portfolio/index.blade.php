@extends('layouts.base')

@section('room', 'library')
@section('title', 'نمونه‌کارها | استودیو دیجیتال RZA')
@section('description', 'مجموعه‌ای از پروژه‌های طراحی و توسعه‌شده توسط استودیو دیجیتال RZA.')

@push('head')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="alternate" hreflang="fa" href="{{ route('portfolio.index') }}?lang=fa">
    <link rel="alternate" hreflang="en" href="{{ route('portfolio.index') }}?lang=en">
    <link rel="alternate" hreflang="x-default" href="{{ route('portfolio.index') }}?lang=fa">
    <script>const portfolioLocale=new URLSearchParams(location.search).get('lang');if(portfolioLocale==='fa'||portfolioLocale==='en'){document.documentElement.lang=portfolioLocale;document.documentElement.dir=portfolioLocale==='fa'?'rtl':'ltr';}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600&family=Vazirmatn:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('rza-portfolio/assets/css/style.css') }}?v=2">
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
    lang: 'fa',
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
    about: { fa: @json($S['about_text'] ?? 'RZA یک استودیوی خلاق با تمرکز بر توسعه وب، طراحی و راهکارهای دیجیتال است.'), en: 'RZA Digital Studio creates thoughtful digital products, modern websites and scalable web applications.' },
    services: [
        {i:'</>',t:{fa:'توسعه وب',en:'Web Development'},d:{fa:'وب‌سایت و وب‌اپلیکیشن مدرن، سریع و مقیاس‌پذیر.',en:'Modern, fast and scalable websites and web apps.'}},
        {i:'✎',t:{fa:'طراحی UI/UX',en:'UI/UX Design'},d:{fa:'رابط کاربری خلاق و تجربه‌ای که کاربر را نگه می‌دارد.',en:'Creative interfaces and experiences that keep users engaged.'}},
        {i:'▶',t:{fa:'تولید ویدیو',en:'Video Production'},d:{fa:'ویدیوهای تبلیغاتی و معرفی با کیفیت حرفه‌ای.',en:'Promo and brand videos in professional quality.'}},
        {i:'▲',t:{fa:'دیجیتال مارکتینگ',en:'Digital Marketing'},d:{fa:'سئو، تبلیغات و رشد کسب‌وکار شما.',en:'SEO, ads and growth for your business.'}}
    ],
    stats: [],
    testimonials: []
};
window.RZA_PROJECTS = @json($portfolioProjects);
window.RZA_STATS = @json($portfolioStats);
window.RZA_TESTIMONIALS = @json($portfolioTestimonials);
</script>
<script src="{{ asset('rza-portfolio/assets/js/i18n.js') }}?v=2"></script>
<script src="{{ asset('rza-portfolio/assets/js/app.js') }}?v=2"></script>
@endpush
