<?php

return [
    'name' => env('STUDIO_NAME', 'رِزآ'),
    'tagline' => 'استودیوی دیجیتال: کد، محتوا، رشد',
    'telegram_url' => env('STUDIO_TELEGRAM_URL', 'https://t.me/your_id'),
    'instagram_url' => env('STUDIO_INSTAGRAM_URL', 'https://instagram.com/your_id'),

    // manual (کارت‌به‌کارت + تأیید ادمین) | zarinpal
    'payment_driver' => env('PAYMENT_DRIVER', 'manual'),
    'card_number' => env('PAY_CARD_NUMBER', '6037-0000-0000-0000'),
    'card_holder' => env('PAY_CARD_HOLDER', 'نام صاحب کارت'),

    'zarinpal' => [
        'merchant_id' => env('ZARINPAL_MERCHANT_ID'),
        'sandbox' => env('ZARINPAL_SANDBOX', false),
    ],

    // اعلان سفارش و درخواست جدید (اختیاری)
    'telegram_bot_token' => env('TELEGRAM_BOT_TOKEN'),
    'telegram_chat_id' => env('TELEGRAM_CHAT_ID'),

    // خدمات صفحه‌ی اصلی. برای تغییر متن‌ها اینجا را ویرایش کن.
    'services' => [
        ['code' => '01 / DEV', 'icon' => '⌘', 'title' => 'طراحی و توسعه نرم‌افزار', 'desc' => 'وب‌سایت، فروشگاه، وب‌اپلیکیشن، پنل مدیریت و API با لاراول.'],
        ['code' => '02 / FIX', 'icon' => '⌁', 'title' => 'رفع باگ، ارتقا و نگهداری', 'desc' => 'عیب‌یابی، بازآرایی، افزایش سرعت و تکمیل پروژه‌های نیمه‌تمام.'],
        ['code' => '03 / REELS', 'icon' => '▶', 'title' => 'تدوین ریلز و محتوا', 'desc' => 'ریلز، پست و موشن‌گرافیک برای رشد پیج و برند.'],
    ],
    'service_options' => [
        'طراحی و توسعه نرم‌افزار', 'رفع باگ و نگهداری', 'تدوین ریلز و محتوا',
        'هویت بصری', 'سئو و رشد', 'دعوت‌نامه و کارت لینکی', 'آموزش و منتورینگ', 'سایر',
    ],
];
