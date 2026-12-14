<?php

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Post;
use App\Models\ProcessStep;
use App\Models\ProjectCategory;
use App\Models\Technology;
use App\Models\Product;
use App\Models\Project;

/*
 * تعریف رابط ادمین به‌صورت داده. برای اضافه‌کردن یک منبع جدید فقط یک آیتم اینجا بساز؛
 * فهرست، فرم، اعتبارسنجی و آپلود فایل خودکار ساخته می‌شود.
 *
 * type: text | textarea | number | select | checkbox | image | file | url
 */
return [
    'resources' => [
        'projects' => [
            'model' => Project::class, 'label' => 'پروژه‌ها', 'icon' => '🧩',
            'columns' => ['title' => 'عنوان', 'badge' => 'نوع راهکار', 'status' => 'وضعیت اجرا', 'is_published' => 'منتشرشده'],
            'actions' => [['label' => 'گالری', 'route' => 'admin.projects.gallery']],
            'fields' => [
                ['name' => 'title', 'label' => 'عنوان فارسی', 'type' => 'text', 'rules' => 'required|max:160'],
                ['name' => 'title_en', 'label' => 'Project title (English)', 'type' => 'text', 'rules' => 'nullable|max:160'],
                ['name' => 'summary', 'label' => 'خلاصه فارسی', 'type' => 'textarea', 'rules' => 'nullable|max:400', 'rows' => 3],
                ['name' => 'summary_en', 'label' => 'Short description (English)', 'type' => 'textarea', 'rules' => 'nullable|max:400', 'rows' => 3],
                ['name' => 'body', 'label' => 'توضیح کامل فارسی', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 8],
                ['name' => 'body_en', 'label' => 'Full project description (English)', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 8],
                ['name' => 'challenge', 'label' => 'مسئله و چالش', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 4],
                ['name' => 'challenge_en', 'label' => 'Challenge (English)', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 4],
                ['name' => 'solution', 'label' => 'راهکار اجراشده', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 4],
                ['name' => 'solution_en', 'label' => 'Solution (English)', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 4],
                ['name' => 'result', 'label' => 'خروجی و وضعیت فعلی', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 4],
                ['name' => 'result_en', 'label' => 'Outcome & current status (English)', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 4],
                ['name' => 'features', 'label' => 'قابلیت‌ها (هر خط یک مورد)', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 6],
                ['name' => 'features_en', 'label' => 'Features (one per line)', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 6],
                ['name' => 'tech', 'label' => 'تکنولوژی‌ها (با کاما)', 'type' => 'text', 'rules' => 'nullable|max:200'],
                ['name' => 'category_id', 'label' => 'دسته‌بندی', 'type' => 'select', 'rules' => 'nullable|exists:project_categories,id', 'null' => true, 'options_from' => [ProjectCategory::class, 'name'], 'empty' => '— بدون دسته —'],
                ['name' => 'badge', 'label' => 'برچسب فارسی روی کارت', 'type' => 'text', 'rules' => 'nullable|max:60'],
                ['name' => 'badge_en', 'label' => 'Project badge (English)', 'type' => 'text', 'rules' => 'nullable|max:60'],
                ['name' => 'client', 'label' => 'نام کارفرما', 'type' => 'text', 'rules' => 'nullable|max:100'],
                ['name' => 'demo_url', 'label' => 'لینک دمو زنده', 'type' => 'url', 'rules' => 'nullable|url|max:300'],
                ['name' => 'source_url', 'label' => 'لینک سورس (گیت‌هاب)', 'type' => 'url', 'rules' => 'nullable|url|max:300'],
                ['name' => 'status', 'label' => 'وضعیت اجرا', 'type' => 'select', 'rules' => 'required', 'options' => ['live' => 'قابل ارائه', 'dev' => 'در حال توسعه', 'concept' => 'در مرحله ایده', 'archived' => 'بایگانی']],
                ['name' => 'cover', 'label' => 'تصویر شاخص', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number', 'rules' => 'nullable|integer'],
                ['name' => 'is_featured', 'label' => 'ویژه', 'type' => 'checkbox', 'rules' => 'boolean'],
                ['name' => 'is_published', 'label' => 'منتشر شود', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
            ],
        ],
        'portfolio_pages' => [
            'model' => \App\Models\PortfolioPageContent::class, 'label' => 'محتوای صفحات پورتفولیو', 'icon' => '🌐',
            'columns' => ['page_key' => 'صفحه', 'locale' => 'زبان', 'title' => 'عنوان', 'is_published' => 'منتشرشده'],
            'fields' => [
                ['name' => 'page_key', 'label' => 'شناسه صفحه (portfolio/services/about/contact)', 'type' => 'text', 'rules' => 'required|max:40'],
                ['name' => 'locale', 'label' => 'زبان (fa یا en)', 'type' => 'select', 'rules' => 'required|in:fa,en', 'options' => ['fa' => 'فارسی', 'en' => 'English']],
                ['name' => 'eyebrow', 'label' => 'متن بالای عنوان', 'type' => 'text', 'rules' => 'nullable|max:180'],
                ['name' => 'title', 'label' => 'عنوان صفحه', 'type' => 'text', 'rules' => 'required|max:180'],
                ['name' => 'summary', 'label' => 'خلاصه صفحه', 'type' => 'textarea', 'rules' => 'nullable|max:500', 'rows' => 4],
                ['name' => 'body', 'label' => 'متن کامل صفحه', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 10],
                ['name' => 'sections', 'label' => 'بخش‌های تکمیلی (JSON)', 'type' => 'textarea', 'rules' => 'nullable|json', 'rows' => 10, 'help' => 'ساختار محتوای خدمات و بخش‌های تکمیلی به‌صورت JSON.'],
                ['name' => 'seo_title', 'label' => 'عنوان SEO', 'type' => 'text', 'rules' => 'nullable|max:180'],
                ['name' => 'seo_description', 'label' => 'توضیحات SEO', 'type' => 'textarea', 'rules' => 'nullable|max:300', 'rows' => 3],
                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number', 'rules' => 'nullable|integer'],
                ['name' => 'is_published', 'label' => 'انتشار', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
            ],
        ],
        'categories' => [
            'model' => ProjectCategory::class, 'label' => 'دسته‌بندی پروژه‌ها', 'icon' => '🗂',
            'columns' => ['name' => 'نام', 'sort' => 'ترتیب'],
            'fields' => [
                ['name' => 'name', 'label' => 'نام دسته فارسی', 'type' => 'text', 'rules' => 'required|max:80'],
                ['name' => 'name_en', 'label' => 'Category name (English)', 'type' => 'text', 'rules' => 'nullable|max:80'],
                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number', 'rules' => 'nullable|integer'],
            ],
        ],
        'technologies' => [
            'model' => Technology::class, 'label' => 'تکنولوژی‌ها', 'icon' => '⚙',
            'columns' => ['name' => 'نام', 'symbol' => 'نماد', 'color' => 'رنگ', 'is_active' => 'فعال'],
            'fields' => [
                ['name' => 'name', 'label' => 'نام', 'type' => 'text', 'rules' => 'required|max:60'],
                ['name' => 'symbol', 'label' => 'نماد (حرف یا ایموجی)', 'type' => 'text', 'rules' => 'required|max:12'],
                ['name' => 'color', 'label' => 'رنگ نماد (مثل #ff2d20)', 'type' => 'text', 'rules' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'], 'default' => '#ffffff'],
                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number', 'rules' => 'nullable|integer'],
                ['name' => 'is_active', 'label' => 'نمایش داده شود', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
            ],
        ],
        'steps' => [
            'model' => ProcessStep::class, 'label' => 'مراحل فرایند کار', 'icon' => '🪜',
            'columns' => ['title' => 'عنوان', 'description' => 'توضیح', 'sort' => 'ترتیب'],
            'fields' => [
                ['name' => 'title', 'label' => 'عنوان مرحله', 'type' => 'text', 'rules' => 'required|max:80'],
                ['name' => 'description', 'label' => 'توضیح کوتاه', 'type' => 'text', 'rules' => 'nullable|max:160'],
                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number', 'rules' => 'nullable|integer'],
            ],
        ],
        'products' => [
            'model' => Product::class, 'label' => 'محصولات فروشگاه', 'icon' => '🛍',
            'columns' => ['title' => 'عنوان', 'type' => 'نوع', 'price' => 'قیمت (تومان)', 'stock' => 'موجودی', 'is_active' => 'فعال'],
            'fields' => [
                ['name' => 'title', 'label' => 'عنوان', 'type' => 'text', 'rules' => 'required|max:160'],
                ['name' => 'subtitle', 'label' => 'زیرعنوان', 'type' => 'text', 'rules' => 'nullable|max:200'],
                ['name' => 'type', 'label' => 'دسته', 'type' => 'select', 'rules' => 'required', 'options' => Product::TYPES],
                ['name' => 'description', 'label' => 'توضیحات', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 6],\n                ['name' => 'version', 'label' => 'نسخه محصول', 'type' => 'text', 'rules' => 'nullable|max:40'],\n                ['name' => 'license', 'label' => 'نوع لایسنس', 'type' => 'text', 'rules' => 'nullable|max:100'],\n                ['name' => 'tech_stack', 'label' => 'فناوری‌ها (با کاما)', 'type' => 'text', 'rules' => 'nullable|max:500'],\n                ['name' => 'demo_url', 'label' => 'لینک پیش‌نمایش یا دمو', 'type' => 'url', 'rules' => 'nullable|url|max:500'],\n                ['name' => 'requirements', 'label' => 'پیش‌نیازها و توضیحات نصب', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 4],
                ['name' => 'price', 'label' => 'قیمت (تومان)', 'type' => 'number', 'rules' => 'required|integer|min:0'],
                ['name' => 'old_price', 'label' => 'قیمت قبل از تخفیف', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'null' => true],
                ['name' => 'delivery', 'label' => 'روش تحویل', 'type' => 'select', 'rules' => 'required', 'options' => ['file' => 'فایل قابل‌دانلود', 'manual' => 'تحویل دستی (مثلاً کد گیفت‌کارت)']],
                ['name' => 'file_path', 'label' => 'فایل محصول (خصوصی)', 'type' => 'file', 'rules' => 'nullable|file|max:204800', 'help' => 'فقط بعد از پرداخت از لینک اختصاصی قابل‌دانلود است.'],
                ['name' => 'cover', 'label' => 'تصویر', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                ['name' => 'stock', 'label' => 'موجودی (خالی = نامحدود)', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'null' => true],
                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number', 'rules' => 'nullable|integer'],
                ['name' => 'is_active', 'label' => 'فعال', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
            ],
        ],
        'courses' => [
            'model' => Course::class, 'label' => 'دوره‌های آموزشی', 'icon' => '🎓',
            'columns' => ['title' => 'عنوان', 'is_free' => 'رایگان', 'is_published' => 'منتشرشده'],
            'fields' => [
                ['name' => 'title', 'label' => 'عنوان', 'type' => 'text', 'rules' => 'required|max:160'],
                ['name' => 'summary', 'label' => 'خلاصه', 'type' => 'textarea', 'rules' => 'nullable|max:400', 'rows' => 3],
                ['name' => 'body', 'label' => 'معرفی دوره', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 6],
                ['name' => 'cover', 'label' => 'تصویر', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                ['name' => 'is_free', 'label' => 'رایگان', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
                ['name' => 'product_id', 'label' => 'محصول مرتبط (برای دوره‌ی پولی)', 'type' => 'select', 'rules' => 'nullable|exists:products,id', 'null' => true, 'options_from' => [Product::class, 'title'], 'empty' => '— ندارد —'],
                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number', 'rules' => 'nullable|integer'],
                ['name' => 'is_published', 'label' => 'منتشر شود', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
            ],
        ],
        'lessons' => [
            'model' => Lesson::class, 'label' => 'جلسه‌های دوره', 'icon' => '▶',
            'columns' => ['title' => 'عنوان', 'course_id' => 'دوره (شناسه)', 'is_preview' => 'پیش‌نمایش'],
            'fields' => [
                ['name' => 'course_id', 'label' => 'دوره', 'type' => 'select', 'rules' => 'required|exists:courses,id', 'options_from' => [Course::class, 'title']],
                ['name' => 'title', 'label' => 'عنوان جلسه', 'type' => 'text', 'rules' => 'required|max:160'],
                ['name' => 'video_url', 'label' => 'لینک ویدیو (embed یا mp4)', 'type' => 'url', 'rules' => 'nullable|url|max:400'],
                ['name' => 'content', 'label' => 'متن درس', 'type' => 'textarea', 'rules' => 'nullable', 'rows' => 10],
                ['name' => 'sort', 'label' => 'ترتیب', 'type' => 'number', 'rules' => 'nullable|integer'],
                ['name' => 'is_preview', 'label' => 'برای همه باز باشد', 'type' => 'checkbox', 'rules' => 'boolean'],
            ],
        ],
        'posts' => [
            'model' => Post::class, 'label' => 'ترفندها و مقاله‌ها', 'icon' => '⚡',
            'columns' => ['title' => 'عنوان', 'kind' => 'نوع', 'is_published' => 'منتشرشده'],
            'fields' => [
                ['name' => 'title', 'label' => 'عنوان', 'type' => 'text', 'rules' => 'required|max:160'],
                ['name' => 'kind', 'label' => 'نوع', 'type' => 'select', 'rules' => 'required', 'options' => ['trick' => 'ترفند', 'article' => 'مقاله']],
                ['name' => 'excerpt', 'label' => 'خلاصه', 'type' => 'textarea', 'rules' => 'nullable|max:400', 'rows' => 3],
                ['name' => 'body', 'label' => 'متن', 'type' => 'textarea', 'rules' => 'required', 'rows' => 12, 'help' => 'کد را داخل ``` بگذار تا به‌صورت بلوک کد نمایش داده شود.'],
                ['name' => 'cover', 'label' => 'تصویر', 'type' => 'image', 'rules' => 'nullable|image|max:4096'],
                ['name' => 'is_published', 'label' => 'منتشر شود', 'type' => 'checkbox', 'rules' => 'boolean', 'default' => true],
            ],
        ],
    ],
];
