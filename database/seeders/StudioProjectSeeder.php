<?php

namespace Database\Seeders;

use App\Models\StudioProject;
use Illuminate\Database\Seeder;

class StudioProjectSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['slug' => 'sillagallery', 'title' => 'سیلا گالری', 'description' => 'فروشگاه اینترنتی مبلمان با Laravel، همراه پنل مدیریت محتوا و محصولات.', 'url' => 'https://sillashop.com', 'is_published' => true, 'sort' => 1],
            ['slug' => 'farzin', 'title' => 'فروشگاه فرزین', 'description' => 'فروشگاه هود و سینک آشپزخانه با داشبورد اختصاصی مدیریت سئو.', 'url' => 'https://farajihome.com', 'is_published' => true, 'sort' => 2],
            ['slug' => 'sheykhan', 'title' => 'آکادمی شیخان', 'description' => 'سامانه آموزشگاه چندشعبه‌ای با پنل‌های مدیر، مدرس، دانش‌آموز و اولیا.', 'url' => null, 'is_published' => false, 'sort' => 3],
            ['slug' => 'cafe-dashboard', 'title' => 'داشبورد کافه و رستوران', 'description' => 'صندوق فروش، چاپ رسید آشپزخانه، انبار، منو، رزرو و سفارش با QR میز.', 'url' => null, 'is_published' => false, 'sort' => 4],
            ['slug' => 'qr-menu', 'title' => 'منوی دیجیتال QR', 'description' => 'منوی دیجیتال رستوران با Laravel، راست‌چین و قابل مدیریت.', 'url' => null, 'is_published' => false, 'sort' => 5],
            ['slug' => 'jane-janan', 'title' => 'جانِ جانان', 'description' => 'طراحی رابط کاربری فروشگاه پوشاک با صفحه فروشگاه تعاملی، باشگاه مشتریان و خرید عمده.', 'url' => null, 'is_published' => false, 'sort' => 6],
            ['slug' => 'fittelier', 'title' => 'Fittelier', 'description' => 'پروژه فروشگاهی با بازطراحی هویت بصری صفحه اصلی.', 'url' => null, 'is_published' => false, 'sort' => 7],
            ['slug' => 'khaneh-gilasi', 'title' => 'خانه گیلاسی', 'description' => 'سایت کافه با روایت اسکرولی و صحنه سه‌بعدی.', 'url' => null, 'is_published' => false, 'sort' => 8],
        ];

        foreach ($rows as $row) {
            StudioProject::firstOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
