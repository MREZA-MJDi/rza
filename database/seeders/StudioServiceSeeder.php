<?php

namespace Database\Seeders;

use App\Models\StudioService;
use Illuminate\Database\Seeder;

class StudioServiceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'code' => '01 / BUILD',
                'icon' => '⌘',
                'color' => 'crimson',
                'lead_service' => 0,
                'title' => 'توسعه نرم‌افزار و سامانه اختصاصی',
                'description' => 'وب‌اپلیکیشن، پنل مدیریتی، API و ابزارهای عملیاتی با معماری قابل نگهداری و متناسب با فرایند کسب‌وکار.',
                'sort' => 1,
            ],
            [
                'code' => '02 / COMMERCE',
                'icon' => '▤',
                'color' => 'crimson',
                'lead_service' => 0,
                'title' => 'فروشگاه اینترنتی و تجارت آنلاین',
                'description' => 'کاتالوگ، موجودی، سبد خرید، سفارش، پرداخت، حساب مشتری و مدیریت فروش؛ به‌صورت اختصاصی یا مرحله‌ای.',
                'sort' => 2,
            ],
            [
                'code' => '03 / RESCUE',
                'icon' => '⌁',
                'color' => 'crimson',
                'lead_service' => 1,
                'title' => 'رفع باگ، ارتقا و نگهداری',
                'description' => 'عیب‌یابی پروژه موجود، اصلاح ساختار، بهینه‌سازی دیتابیس، رفع مشکلات API و آماده‌سازی استقرار.',
                'sort' => 3,
            ],
            [
                'code' => '04 / INTEGRATE',
                'icon' => '◈',
                'color' => 'crimson',
                'lead_service' => 5,
                'title' => 'یکپارچه‌سازی و ابزارهای دیجیتال',
                'description' => 'اتصال سرویس‌ها، فرم‌ها و گردش‌کارها، ابزارهای داخلی و محصولات نرم‌افزاری قابل توسعه.',
                'sort' => 4,
            ],
        ];

        foreach ($rows as $row) {
            StudioService::updateOrCreate(['code' => $row['code']], $row);
        }

        StudioService::query()->whereNotIn('code', array_column($rows, 'code'))->delete();
    }
}
