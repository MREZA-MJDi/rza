<?php

return [
    'name' => env('STUDIO_NAME', 'RZA'),
    'tagline' => env('STUDIO_TAGLINE', 'توسعه نرم‌افزار و سامانه‌های اختصاصی'),
    'contact_email' => env('STUDIO_CONTACT_EMAIL'),
    'lead_email' => env('STUDIO_LEAD_EMAIL', env('ADMIN_EMAIL')),
    'phone' => env('STUDIO_PHONE'),
    'telegram_url' => env('STUDIO_TELEGRAM_URL'),
    'instagram_url' => env('STUDIO_INSTAGRAM_URL'),

    // Payment stays manual until the actual provider credentials and callback are verified.
    'payment_driver' => env('PAYMENT_DRIVER', 'manual'),
    'card_number' => env('PAY_CARD_NUMBER'),
    'card_holder' => env('PAY_CARD_HOLDER'),

    'zarinpal' => [
        'merchant_id' => env('ZARINPAL_MERCHANT_ID'),
        'sandbox' => (bool) env('ZARINPAL_SANDBOX', true),
    ],

    'telegram_bot_token' => env('TELEGRAM_BOT_TOKEN'),
    'telegram_chat_id' => env('TELEGRAM_CHAT_ID'),

    'services' => [
        ['code' => '01 / BUILD', 'icon' => '⌘', 'title' => 'توسعه نرم‌افزار و سامانه اختصاصی', 'desc' => 'وب‌اپلیکیشن، پنل مدیریتی، API و ابزارهای عملیاتی.'],
        ['code' => '02 / COMMERCE', 'icon' => '▤', 'title' => 'فروشگاه اینترنتی', 'desc' => 'کاتالوگ، سفارش، پرداخت، حساب مشتری و مدیریت فروش.'],
        ['code' => '03 / RESCUE', 'icon' => '⌁', 'title' => 'رفع باگ و نگهداری', 'desc' => 'عیب‌یابی، بهینه‌سازی و توسعه پروژه‌های موجود.'],
        ['code' => '04 / INTEGRATE', 'icon' => '◈', 'title' => 'یکپارچه‌سازی و ابزارهای دیجیتال', 'desc' => 'اتصال سرویس‌ها و ساخت گردش‌کارهای اختصاصی.'],
    ],

    'service_options' => [
        'توسعه نرم‌افزار و وب‌سایت',
        'فروشگاه اینترنتی',
        'رفع باگ، ارتقا و نگهداری',
        'یکپارچه‌سازی و API',
        'محصولات و ابزارهای دیجیتال',
        'سایر',
    ],
];
