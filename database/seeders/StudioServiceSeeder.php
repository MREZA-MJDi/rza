<?php

namespace Database\Seeders;

use App\Models\StudioService;
use Illuminate\Database\Seeder;

class StudioServiceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['code' => '01 / DEV', 'icon' => '⌘', 'color' => 'limeNeon', 'lead_service' => 0, 'title' => 'طراحی و توسعه نرم‌افزار', 'description' => 'وب‌سایت، فروشگاه، وب‌اپلیکیشن، پنل مدیریت، API و اتوماسیون متناسب با فرایند واقعی کسب‌وکار.', 'sort' => 1],
            ['code' => '02 / FIX', 'icon' => '⌁', 'color' => 'orangeBlast', 'lead_service' => 1, 'title' => 'رفع باگ، ارتقا و نگهداری', 'description' => 'عیب‌یابی کدهای موجود، بازآرایی، افزایش سرعت، تکمیل قابلیت‌های نیمه‌تمام و پشتیبانی فنی پروژه‌های در حال استفاده.', 'sort' => 2],
            ['code' => '03 / VISUAL', 'icon' => '◈', 'color' => 'amberTech', 'lead_service' => 3, 'title' => 'هویت بصری و طراحی برند', 'description' => 'جهت‌دهی بصری، سیستم گرافیکی، طراحی محتوای شبکه‌های اجتماعی، کاور، قالب و اجزای یکپارچه برند.', 'sort' => 3],
            ['code' => '04 / MOTION', 'icon' => '▶', 'color' => 'orangeBlast', 'lead_service' => 2, 'title' => 'تدوین ریلز و تولید محتوا', 'description' => 'تدوین ویدیوهای کوتاه، موشن، زیرنویس، ساوند دیزاین و تولید محتوای هدفمند برای معرفی محصول و رشد رسانه.', 'sort' => 4],
            ['code' => '05 / SEO', 'icon' => '⌕', 'color' => 'limeNeon', 'lead_service' => 4, 'title' => 'سئو، محتوا و رشد ارگانیک', 'description' => 'تحقیق جست‌وجو، معماری صفحات، سئوی فنی، محتوای مفید، لینک‌سازی داخلی، سرعت و بهینه‌سازی مسیر تبدیل.', 'sort' => 5],
            ['code' => '06 / DIGITAL', 'icon' => '↗', 'color' => 'amberTech', 'lead_service' => 5, 'title' => 'محصولات و تجربه‌های دیجیتال', 'description' => 'دعوت‌نامه آنلاین، لینک هوشمند، مینی‌سایت، صفحه معرفی، فرم و تجربه‌های تعاملی سفارشی.', 'sort' => 6],
        ];

        foreach ($rows as $row) {
            StudioService::firstOrCreate(['code' => $row['code']], $row);
        }
    }
}
