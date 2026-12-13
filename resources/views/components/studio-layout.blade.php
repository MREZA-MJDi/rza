<!DOCTYPE html>
<html lang="fa" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @props([
        'title' => 'طراحی سایت، برنامه‌نویسی، سئو و تدوین ویدیو | رِزآ',
        'description' => 'استودیوی دیجیتال رِزآ: طراحی و توسعه وب‌سایت و وب‌اپلیکیشن، رفع باگ و نگهداری، هویت بصری، تدوین ریلز، سئو و آموزش.',
    ])
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#12140f">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="fa_IR">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta name="twitter:card" content="summary">
    <script type="application/ld+json">{!! json_encode([
        '@'.'context' => 'https://schema.org',
        '@'.'type' => 'Organization',
        'name' => 'رِزآ | RZA Digital Studio',
        'url' => url('/'),
        'description' => $description,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>

    <!-- فونت وزیرمتن برای فارسی و فونت‌های صنعتی برای المان‌های HUD و نمایشگر -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Chakra+Petch:wght@600;700&family=JetBrains+Mono:wght@500;700;800&family=Space+Grotesk:wght@600;700&family=Vazirmatn:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script src="{{ asset('js/studio/tailwind-config.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/studio.css') }}">
    <link rel="stylesheet" href="{{ asset('css/studio-polish.css') }}">
</head>
<body class="antialiased selection:bg-limeNeon selection:text-void">
    <x-studio.layout.header />

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-8 studio-flow">
        {{ $slot }}
    </main>

    <x-studio.layout.footer />
    <x-studio.widgets.cart-drawer />
    <x-studio.widgets.order-modal />
    <x-studio.widgets.toast />

    <script src="{{ asset('js/studio/app.js') }}"></script>
    <script src="{{ asset('js/studio/extra.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="{{ asset('js/studio/motion.js') }}"></script>
</body>
</html>
