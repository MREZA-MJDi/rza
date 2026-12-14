<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Post;
use App\Models\ProcessStep;
use App\Models\ProjectCategory;
use App\Models\Technology;
use App\Models\Product;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ادمین از .env ساخته می‌شود: ADMIN_EMAIL و ADMIN_PASSWORD
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@rza.test')],
            ['name' => 'Reza', 'password' => env('ADMIN_PASSWORD', 'change-me-now'), 'is_admin' => true]
        );

        if (Project::count() === 0) {
            $this->sampleContent();
        }
    }

    /** محتوای نمونه تا سایت خالی نباشد. از پنل ادمین پاک یا ویرایششان کن. */
    private function sampleContent(): void
    {
        foreach ([
            ['سامانه‌های فروش', 'Commerce Systems'],
            ['سامانه‌های مدیریتی', 'Business Platforms'],
            ['آموزش و یادگیری', 'Learning Platforms'],
            ['ابزارهای تخصصی', 'Specialized Tools'],
            ['تجربه‌های دیجیتال', 'Digital Experiences'],
        ] as $i => [$fa, $en]) {
            ProjectCategory::updateOrCreate(['name' => $fa], ['name_en' => $en, 'sort' => $i]);
        }

        // Portfolio case studies are inserted by the portfolio-content migration.
        // Do not seed invented client names or demo projects here.
        foreach ([['Laravel', 'L', '#ff2d20'], ['React', '⚛', '#61dafb'], ['Next.js', 'N', '#ffffff'], ['Tailwind CSS', '~', '#38bdf8'],
                  ['PHP', 'php', '#8892bf'], ['MySQL', 'My', '#4a90c0'], ['Docker', '⛴', '#2496ed'], ['Git', '✦', '#f05033']] as $i => [$n, $sym, $col]) {
            Technology::create(['name' => $n, 'symbol' => $sym, 'color' => $col, 'sort' => $i]);
        }
        foreach ([['Discovery', 'Understanding your needs'], ['Planning', 'Creating the perfect strategy'],
                  ['Development', 'Building with best practices'], ['Launch', 'Delivering excellence']] as $i => [$t, $d]) {
            ProcessStep::create(['title' => $t, 'description' => $d, 'sort' => $i]);
        }

        $pack = Product::create(['title' => 'مگاپک افکت و ترنزیشن تدوین', 'subtitle' => '۴۵۰ SFX، ۸۰ LUT و ترنزیشن', 'type' => 'tool', 'description' => 'مجموعه‌ی کامل برای ریلز. بعد از پرداخت لینک دانلود اختصاصی می‌گیری.', 'price' => 890000, 'delivery' => 'file', 'sort' => 1]);
        Product::create(['title' => 'گیفت‌کارت اپل ۱۰ دلاری', 'subtitle' => 'تحویل کد بعد از تأیید پرداخت', 'type' => 'giftcard', 'price' => 1450000, 'delivery' => 'manual', 'stock' => 20, 'sort' => 2]);
        Product::create(['title' => 'سورس پنل ادمین لاراول', 'subtitle' => 'سورس آماده با مستندات نصب', 'type' => 'source', 'description' => 'پنل مدیریت با ورود ادمین، CRUD و گزارش.', 'price' => 2400000, 'delivery' => 'file', 'sort' => 3]);

        $free = Course::create(['title' => 'لاراول از صفر تا فروشگاه', 'summary' => 'ساخت یک فروشگاه دیجیتال قدم‌به‌قدم.', 'body' => 'در این دوره یک پروژه‌ی واقعی را از صفر می‌سازیم.', 'is_free' => true, 'sort' => 1]);
        Lesson::create(['course_id' => $free->id, 'title' => 'نصب و ساختار پروژه', 'content' => "## شروع\n\n```bash\ncomposer create-project laravel/laravel shop\n```", 'sort' => 1, 'is_preview' => true]);
        Lesson::create(['course_id' => $free->id, 'title' => 'مدل‌ها و مایگریشن‌ها', 'content' => 'جدول محصولات و سفارش‌ها را طراحی می‌کنیم.', 'sort' => 2]);
        Course::create(['title' => 'ریلزسازی حرفه‌ای (پولی)', 'summary' => 'از ایده تا تدوین نهایی.', 'is_free' => false, 'product_id' => $pack->id, 'sort' => 2]);

        Post::create(['title' => 'ترفند: eager loading و حذف N+1', 'kind' => 'trick', 'excerpt' => 'یک خط که تعداد کوئری‌ها را نصف می‌کند.', 'body' => "از `with()` استفاده کن:\n\n```php\n\$orders = Order::with('items')->latest()->get();\n```"]);
        Post::create(['title' => 'ترفند: ذخیره‌ی فایل خصوصی در لاراول', 'kind' => 'trick', 'excerpt' => 'فایل پولی را بیرون از public نگه دار.', 'body' => 'از دیسک `local` استفاده کن و دانلود را با توکن کنترل کن.']);
    }
}
