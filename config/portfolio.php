<?php

/*
 * اسکیمای «کنترل صفحه‌ی نمونه‌کار». هر آیتم یک فیلد در داشبورد ساخته می‌شود:
 * admin/portfolio. type: text | textarea | number | checkbox | select | url
 * مقدار پیش‌فرض تا وقتی ادمین ذخیره نکند استفاده می‌شود.
 */
return [
    'groups' => [
        'hero' => [
            'label' => 'کتاب و معرفی (بالای صفحه)',
            'fields' => [
                ['key' => 'brand_name', 'label' => 'نام برند (هدر)', 'type' => 'text', 'default' => 'RZA DIGITAL STUDIO'],
                ['key' => 'hero_eyebrow', 'label' => 'متن کوچک بالای عنوان', 'type' => 'text', 'default' => 'ABOUT OUR STUDIO'],
                ['key' => 'hero_title', 'label' => 'عنوان کتاب', 'type' => 'text', 'default' => 'RZA Digital Studio'],
                ['key' => 'hero_sub', 'label' => 'زیرعنوان قرمز (هر خط یک سطر)', 'type' => 'textarea', 'default' => "We Build Digital Experiences.\nWe Make Ideas Work."],
                ['key' => 'hero_text', 'label' => 'پاراگراف معرفی', 'type' => 'textarea', 'default' => 'A creative studio focused on web development, design, and digital solutions. From concept to deployment, we turn your ideas into powerful digital products.'],
                ['key' => 'hero_btn_label', 'label' => 'متن دکمه', 'type' => 'text', 'default' => 'Discover More'],
                ['key' => 'hero_btn_url', 'label' => 'لینک دکمه', 'type' => 'text', 'default' => '#'],
                ['key' => 'hero_services', 'label' => 'خدمات صفحه‌ی راست کتاب', 'type' => 'textarea', 'help' => 'هر خط: عنوان | زیرعنوان (حداکثر ۴ خط)', 'default' => "Web Development | Modern & Scalable\nUI/UX Design | Creative & Focused\nVideo Production | Professional Quality\nDigital Marketing | Grow Your Business"],
                ['key' => 'plaque_text', 'label' => 'متن پلاک زیر دسته‌ها', 'type' => 'textarea', 'default' => "TURN IDEAS\nINTO DIGITAL\nREALITY"],
            ],
        ],
        'works' => [
            'label' => 'رفتار نمایش پروژه‌ها',
            'fields' => [
                ['key' => 'works_title', 'label' => 'عنوان بخش', 'type' => 'text', 'default' => 'OUR FEATURED WORKS'],
                ['key' => 'featured_count', 'label' => 'تعداد پروژه‌ی ویژه در نمای پیش‌فرض', 'type' => 'number', 'min' => 1, 'max' => 12, 'default' => 4],
                ['key' => 'default_view', 'label' => 'نمای اولیه', 'type' => 'select', 'options' => ['featured' => 'فقط ویژه‌ها', 'all' => 'همه‌ی پروژه‌ها'], 'default' => 'featured'],
                ['key' => 'sort_mode', 'label' => 'ترتیب پروژه‌ها', 'type' => 'select', 'options' => ['manual' => 'دستی (فیلد ترتیب)', 'newest' => 'جدیدترین اول'], 'default' => 'manual'],
                ['key' => 'view_mode', 'label' => 'دکمه‌ی View Project چه کند؟', 'type' => 'select', 'options' => ['panel' => 'پنل جزئیات همین صفحه را پر کند', 'page' => 'به صفحه‌ی اختصاصی پروژه برود'], 'default' => 'panel'],
                ['key' => 'enable_filter', 'label' => 'فیلتر دسته‌بندی فعال باشد', 'type' => 'checkbox', 'default' => 1],
                ['key' => 'show_play', 'label' => 'دکمه‌ی پخش/دمو روی کارت‌ها', 'type' => 'checkbox', 'default' => 1],
            ],
        ],
        'sections' => [
            'label' => 'بخش‌های پایین صفحه',
            'fields' => [
                ['key' => 'show_tech', 'label' => 'نمایش تکنولوژی‌ها', 'type' => 'checkbox', 'default' => 1],
                ['key' => 'tech_title', 'label' => 'عنوان تکنولوژی‌ها', 'type' => 'text', 'default' => 'OUR TECHNOLOGIES'],
                ['key' => 'quote', 'label' => 'جمله‌ی یادداشت', 'type' => 'text', 'default' => 'Code. Create. Innovate.'],
                ['key' => 'show_details', 'label' => 'نمایش جزئیات پروژه', 'type' => 'checkbox', 'default' => 1],
                ['key' => 'details_title', 'label' => 'عنوان جزئیات', 'type' => 'text', 'default' => 'PROJECT DETAILS'],
                ['key' => 'show_process', 'label' => 'نمایش فرایند کار', 'type' => 'checkbox', 'default' => 1],
                ['key' => 'process_title', 'label' => 'عنوان فرایند', 'type' => 'text', 'default' => 'OUR PROCESS'],
                ['key' => 'show_cta', 'label' => 'نمایش کارت دعوت به همکاری', 'type' => 'checkbox', 'default' => 1],
                ['key' => 'cta_title', 'label' => 'عنوان کارت دعوت', 'type' => 'textarea', 'default' => "Ready to\nStart Your Project?"],
                ['key' => 'cta_text', 'label' => 'متن کارت دعوت', 'type' => 'text', 'default' => "Let's turn your ideas into reality together."],
                ['key' => 'cta_btn_label', 'label' => 'متن دکمه', 'type' => 'text', 'default' => 'Contact Us'],
                ['key' => 'cta_btn_url', 'label' => 'لینک دکمه', 'type' => 'text', 'default' => '#'],
            ],
        ],
        'nav' => [
            'label' => 'منوی بالا و فوتر',
            'fields' => [
                ['key' => 'nav_items', 'label' => 'آیتم‌های منو', 'type' => 'textarea', 'help' => 'هر خط: عنوان | لینک', 'default' => "Home | /\nAbout | #\nServices | #\nPortfolio | /portfolio\nBlog | /tricks\nContact | #"],
                ['key' => 'nav_active', 'label' => 'عنوان آیتم فعال منو', 'type' => 'text', 'default' => 'Home'],
                ['key' => 'talk_label', 'label' => "متن دکمه‌ی بالا (Let's Talk)", 'type' => 'text', 'default' => "Let's Talk"],
                ['key' => 'talk_url', 'label' => 'لینک دکمه‌ی بالا', 'type' => 'text', 'default' => '#'],
                ['key' => 'footer_tagline', 'label' => 'شعار فوتر', 'type' => 'text', 'default' => 'Design · Develop · Grow'],
                ['key' => 'copyright', 'label' => 'متن کپی‌رایت', 'type' => 'text', 'default' => '© 2026 RZA Digital Studio. All rights reserved.'],
                ['key' => 'social_instagram', 'label' => 'اینستاگرام (خالی = مخفی)', 'type' => 'url', 'default' => ''],
                ['key' => 'social_telegram', 'label' => 'تلگرام', 'type' => 'url', 'default' => ''],
                ['key' => 'social_linkedin', 'label' => 'لینکدین', 'type' => 'url', 'default' => ''],
                ['key' => 'social_youtube', 'label' => 'یوتیوب', 'type' => 'url', 'default' => ''],
                ['key' => 'social_github', 'label' => 'گیت‌هاب', 'type' => 'url', 'default' => ''],
            ],
        ],
    ],
];
