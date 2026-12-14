<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->longText('challenge')->nullable();
            $table->longText('challenge_en')->nullable();
            $table->longText('solution')->nullable();
            $table->longText('solution_en')->nullable();
            $table->longText('result')->nullable();
            $table->longText('result_en')->nullable();
            $table->longText('features')->nullable();
            $table->longText('features_en')->nullable();
        });

        Schema::create('portfolio_page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('page_key', 40);
            $table->string('locale', 2);
            $table->string('eyebrow')->nullable();
            $table->string('title', 180);
            $table->string('summary', 500)->nullable();
            $table->longText('body')->nullable();
            $table->longText('sections')->nullable();
            $table->string('seo_title', 180)->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedSmallInteger('sort')->default(0);
            $table->timestamps();
            $table->unique(['page_key', 'locale']);
        });

        $pages = [
            ['portfolio','fa','نمونه‌کارها','راهکارهای دیجیتال، فراتر از یک وب‌سایت','مجموعه‌ای از سامانه‌ها، ابزارها و تجربه‌های دیجیتال؛ هر نمونه با تمرکز بر مسئله، قابلیت‌ها و ارزش قابل‌استفاده برای کسب‌وکار معرفی می‌شود.','در این مجموعه، نام پروژه‌های محرمانه یا برندهای اصلی نمایش داده نمی‌شود. به‌جای آن، ساختار محصول، امکانات قابل‌ارائه و بخش‌هایی که می‌توانند متناسب با نیاز هر کسب‌وکار توسعه داده شوند معرفی شده‌اند.','{"sections":[{"title":"محصولات قابل توسعه","body":"هر راهکار می‌تواند به‌صورت کامل یا در قالب ماژول‌های مستقل ارائه و متناسب با فرایند کسب‌وکار سفارشی‌سازی شود."},{"title":"شفافیت در محدوده اجرا","body":"قابلیت‌های عملیاتی، نمونه‌های در حال توسعه و ایده‌های محصولی از یکدیگر تفکیک می‌شوند تا وضعیت هر مورد روشن باشد."}]}','نمونه‌کارها و راهکارهای دیجیتال | RZA','معرفی ناشناس سامانه‌ها، ابزارها و راهکارهای قابل توسعه RZA.'],
            ['portfolio','en','Selected Work','Digital solutions beyond a website','A collection of digital systems, tools and experiences, presented through the problems they solve, their capabilities and their practical value.','Confidential project and brand names are intentionally omitted. Each case focuses on product structure, reusable capabilities and modules that can be adapted to a business.','{"sections":[{"title":"Adaptable products","body":"Solutions can be delivered as complete systems or as independent modules, then tailored to a business workflow."},{"title":"Clear delivery scope","body":"Implemented capabilities, work in progress and product concepts are distinguished so the status of each item remains clear."}]}','Selected Work & Digital Solutions | RZA','An anonymized portfolio of reusable digital systems, tools and solutions.'],
            ['services','fa','خدمات و راهکارها','از یک ماژول مشخص تا یک محصول کامل','توسعه و بهبود سامانه‌های تحت وب، فروشگاه‌های آنلاین، پنل‌های مدیریتی، ابزارهای تخصصی و تجربه‌های دیجیتال؛ با معماری قابل نگهداری و مسیر توسعه روشن.','به‌جای فروش یک قالب یکسان، محدوده کار بر اساس نیاز واقعی تعریف می‌شود: تحلیل فرایند، طراحی تجربه، پیاده‌سازی بخش‌های اصلی، اتصال به سرویس‌ها، تست و آماده‌سازی برای استقرار.','{"services":[{"icon":"⌘","title":"سامانه‌های فروش و تجارت آنلاین","description":"کاتالوگ و دسته‌بندی، مدیریت موجودی، سبد خرید، سفارش‌ها، پرداخت و پنل مدیریت؛ قابل ارائه به‌صورت کامل یا ماژولار."},{"icon":"▤","title":"پنل‌های مدیریتی و CMS","description":"مدیریت محتوا، کاربران و نقش‌ها، فایل‌ها، گزارش‌ها و تنظیمات؛ با فرم‌ها و گردش‌کار متناسب با کسب‌وکار."},{"icon":"▣","title":"سامانه‌های آموزشی","description":"مدیریت دوره و درس، پنل مدرس و مدیر، تکلیف و فایل، ارتباط با کاربران و توسعه مرحله‌ای نقش‌های دانش‌آموز و والد."},{"icon":"◈","title":"ابزارهای تخصصی و گردش‌کار","description":"ابزارهای کاتالوگ، مدیریت داده، اتوماسیون و قابلیت‌های اختصاصی که می‌توانند به‌صورت یک محصول مستقل عرضه شوند."},{"icon":"✧","title":"طراحی و توسعه تجربه دیجیتال","description":"طراحی رابط، پیاده‌سازی واکنش‌گرا، صفحات معرفی محصول و تجربه‌های چندزبانه با حفظ هویت بصری برند."}],"process":[{"title":"شناخت و تحلیل","description":"هدف، کاربران، فرایند فعلی و محدوده واقعی محصول مشخص می‌شود."},{"title":"تعریف نسخه و معماری","description":"ماژول‌ها، داده‌ها، نقش‌ها و اولویت‌های تحویل طراحی می‌شوند."},{"title":"طراحی و پیاده‌سازی","description":"رابط و منطق سامانه مرحله‌ای ساخته و به هم متصل می‌شوند."},{"title":"آزمون و تحویل","description":"سناریوهای اصلی بررسی و مستندات و مسیر استقرار آماده می‌شود."}]}','خدمات توسعه نرم‌افزار و سامانه‌های اختصاصی | RZA','توسعه فروشگاه، CMS، سامانه آموزشی، پنل مدیریت و ابزارهای تخصصی.'],
            ['services','en','Services & Solutions','From a focused module to a complete product','Web platforms, commerce systems, admin workspaces, specialized tools and digital experiences, built with maintainable architecture and a clear path forward.','Work is scoped around the actual need: workflow discovery, experience design, core implementation, integrations, testing and deployment preparation.','{"services":[{"icon":"⌘","title":"Commerce Systems","description":"Catalogs, categories, inventory, carts, orders, payments and administration, delivered as a full system or selected modules."},{"icon":"▤","title":"Admin Panels & CMS","description":"Content, users and roles, files, reports and settings, with forms and workflows tailored to the organization."},{"icon":"▣","title":"Learning Platforms","description":"Courses and lessons, teacher and admin workspaces, assignments, files and phased expansion for student and parent roles."},{"icon":"◈","title":"Specialized Tools & Workflows","description":"Catalog tools, data management, automation and custom capabilities that can be packaged as standalone products."},{"icon":"✧","title":"Digital Experience Design","description":"Interface design, responsive implementation, product pages and bilingual experiences that preserve brand identity."}],"process":[{"title":"Discovery","description":"Clarify goals, users, current workflows and the real product scope."},{"title":"Scope & Architecture","description":"Define modules, data, roles and delivery priorities."},{"title":"Design & Build","description":"Implement the interface and system logic in connected stages."},{"title":"Test & Handover","description":"Validate core scenarios and prepare documentation and deployment."}]}','Software Development Services & Custom Platforms | RZA','Commerce, CMS, learning platforms, admin panels and specialized tools.'],
            ['about','fa','درباره استودیو','توسعه محصول با تمرکز بر کاربرد واقعی','RZA یک استودیوی توسعه دیجیتال با تمرکز بر ساخت سامانه‌های تحت وب، ابزارهای کسب‌وکار و تجربه‌های کاربری قابل اتکا است.','رویکرد ما ترکیب شناخت نیاز، معماری داده‌محور، طراحی دقیق رابط و پیاده‌سازی مرحله‌ای است. هدف، تحویل محصولی است که فقط در نمایش زیبا نباشد؛ بلکه قابل استفاده، قابل توسعه و قابل نگهداری باشد. در معرفی نمونه‌ها، اطلاعات محرمانه و نام برندهای اصلی حذف می‌شوند.','{"principles":[{"title":"کاربرد قبل از جلوه","description":"هر قابلیت باید مسئله‌ای واقعی را حل کند."},{"title":"ساختار قابل نگهداری","description":"داده، نقش‌ها و منطق کسب‌وکار با مرزبندی روشن طراحی می‌شوند."},{"title":"تحویل شفاف","description":"محدوده، وضعیت اجرا و وابستگی‌ها از ابتدا مشخص می‌شوند."}]}','درباره RZA | استودیوی توسعه دیجیتال','رویکرد و توانمندی‌های استودیوی توسعه دیجیتال RZA.'],
            ['about','en','About the Studio','Building products around real-world use','RZA is a digital development studio focused on web platforms, business tools and dependable user experiences.','Our approach combines discovery, data-aware architecture, thoughtful interface design and iterative implementation. The goal is not merely a polished presentation, but a product that is useful, extensible and maintainable. Confidential client and brand names are excluded from public case studies.','{"principles":[{"title":"Utility before decoration","description":"Every feature should solve a real problem."},{"title":"Maintainable foundations","description":"Data, roles and business logic are designed with clear boundaries."},{"title":"Transparent delivery","description":"Scope, implementation status and dependencies are made explicit."}]}','About RZA | Digital Development Studio','The approach and capabilities of RZA digital development studio.'],
            ['contact','fa','بیایید درباره ایده شما صحبت کنیم','برای شروع، مسئله را توضیح دهید','اگر به یک سامانه اختصاصی، فروشگاه، پنل مدیریت یا یک ابزار مشخص نیاز دارید، مسئله و نتیجه مورد انتظار را برای ما بفرستید.','پس از بررسی اولیه، درباره محدوده مناسب، ماژول‌های قابل ارائه، زمان‌بندی و مسیر اجرا گفت‌وگو می‌کنیم. ارسال درخواست به معنی تعهد به خرید نیست؛ ابتدا نیاز و امکان‌پذیری روشن می‌شود.','{"expectations":["شرح کوتاه مسئله و کاربران","امکانات ضروری و موارد اختیاری","نمونه یا سامانه فعلی در صورت وجود","راه ارتباطی برای پاسخ‌گویی"]}','تماس و ثبت درخواست پروژه | RZA','ثبت درخواست توسعه سامانه، فروشگاه یا ابزار اختصاصی.'],
            ['contact','en','Let’s Discuss Your Idea','Start with the problem you need to solve','Need a custom platform, commerce system, admin workspace or a focused tool? Tell us about the problem and the outcome you expect.','After an initial review, we can discuss a suitable scope, reusable modules, timeline and delivery approach. Sending an inquiry does not commit you to a purchase; the first step is understanding the need and feasibility.','{"expectations":["A short description of the problem and users","Essential and optional capabilities","An existing product or reference, if available","A way to contact you"]}','Contact & Project Inquiry | RZA','Request a custom platform, commerce system or specialized tool.']
        ];

        foreach ($pages as [$key,$locale,$title,$eyebrow,$summary,$body,$sections,$seoTitle,$seoDescription]) {
            DB::table('portfolio_page_contents')->updateOrInsert(
                ['page_key' => $key, 'locale' => $locale],
                ['title' => $title, 'eyebrow' => $eyebrow, 'summary' => $summary, 'body' => $body,
                 'sections' => $sections, 'seo_title' => $seoTitle, 'seo_description' => $seoDescription,
                 'is_published' => true, 'sort' => 0, 'updated_at' => now(), 'created_at' => now()]
            );
        }

        // Keep a rollback snapshot before hiding legacy names from the public portfolio.
        Schema::create('portfolio_legacy_project_visibility', function (Blueprint $table) {
            $table->unsignedBigInteger('project_id')->primary();
            $table->boolean('is_published');
        });
        DB::table('portfolio_legacy_project_visibility')->insertUsing(
            ['project_id', 'is_published'],
            DB::table('projects')->select('id', 'is_published')
        );

        // Hide legacy/demo entries so original client or project names are never exposed publicly.
        DB::table('projects')->update(['is_published' => false]);

        $categories = [
            ['name'=>'سامانه‌های فروش','name_en'=>'Commerce Systems','sort'=>1],
            ['name'=>'سامانه‌های مدیریتی','name_en'=>'Business Platforms','sort'=>2],
            ['name'=>'آموزش و یادگیری','name_en'=>'Learning Platforms','sort'=>3],
            ['name'=>'ابزارهای تخصصی','name_en'=>'Specialized Tools','sort'=>4],
            ['name'=>'تجربه‌های دیجیتال','name_en'=>'Digital Experiences','sort'=>5],
        ];
        foreach ($categories as $category) {
            $id = DB::table('project_categories')->where('name',$category['name'])->value('id');
            if (!$id) $id = DB::table('project_categories')->insertGetId($category + ['created_at'=>now(),'updated_at'=>now()]);
            else DB::table('project_categories')->where('id',$id)->update($category + ['updated_at'=>now()]);
        }

        $ids = DB::table('project_categories')->pluck('id','name')->all();
        $cases = [
            ['slug'=>'commerce-operations-platform','title'=>'سامانه یکپارچه فروش و عملیات','title_en'=>'Commerce & Operations Platform','badge'=>'فروش آنلاین و مدیریت عملیات','badge_en'=>'Commerce & Operations','summary'=>'راهکار فروش آنلاین با کاتالوگ محصولات، مدیریت موجودی، سفارش‌ها، پنل مدیریت و کنترل محتوای فروشگاه.','summary_en'=>'An online commerce solution with product catalog, inventory, order management, administration and storefront content controls.','body'=>'این راهکار برای کسب‌وکارهایی طراحی شده که می‌خواهند فروشگاه و عملیات روزانه را در یک محیط یکپارچه مدیریت کنند. قابلیت‌ها شامل ساختار دسته‌بندی، نمایش محصول، مدیریت سفارش و موجودی، کنترل بخش‌های محتوایی و تجربه واکنش‌گراست.','body_en'=>'Designed for businesses that need to manage storefront and daily operations in one place. Capabilities include category structures, product presentation, order and inventory workflows, content controls and a responsive customer experience.','challenge'=>'اطلاعات محصول، موجودی و سفارش‌ها در فرایندهای جداگانه مدیریت می‌شوند و کنترل یکپارچه تجربه مشتری دشوار است.','challenge_en'=>'Product information, stock and orders are often managed in disconnected workflows, making a consistent customer experience harder to maintain.','solution'=>'ساختار فروشگاه و پنل مدیریت در کنار هم طراحی می‌شوند تا مدیریت کاتالوگ، سفارش و محتوای صفحات از یک مسیر انجام شود.','solution_en'=>'The storefront and admin workspace are designed together, bringing catalog, order and page-content management into one workflow.','result'=>'یک پایه قابل توسعه برای فروش آنلاین و مدیریت عملیات که می‌تواند با نیازهای هر کسب‌وکار گسترش یابد.','result_en'=>'An extensible foundation for online sales and operations that can grow with the needs of each business.','features'=>"کاتالوگ و دسته‌بندی محصولات\nمدیریت موجودی و سفارش‌ها\nپنل مدیریت و تنظیمات محتوا\nطراحی واکنش‌گرا\nاتصال به فرایند پرداخت",'features_en'=>"Product catalog and categories\nInventory and order management\nAdmin panel and content settings\nResponsive storefront\nPayment workflow integration",'tech'=>'Laravel, PHP, MySQL, Tailwind CSS, JavaScript','category'=>'سامانه‌های فروش','sort'=>1,'status'=>'dev'],
            ['slug'=>'multi-role-learning-workspace','title'=>'سامانه مدیریت آموزش چندنقشی','title_en'=>'Multi-role Learning Workspace','badge'=>'مدیریت آموزش و کاربران','badge_en'=>'Learning Management','summary'=>'زیرساخت مدیریت دوره و درس با پنل‌های مدیریتی و مدرس، تکلیف و فایل‌های آموزشی و مسیر توسعه نقش‌های یادگیرنده و والد.','summary_en'=>'A learning management foundation with admin and teacher workspaces, assignments, learning files and a phased path for learner and parent roles.','body'=>'این محصول برای مراکز آموزشی طراحی شده است تا مدیریت محتوای آموزشی و ارتباط نقش‌های مختلف در یک محیط ساختاریافته انجام شود. محدوده قابل ارائه می‌تواند از پنل مدیر و مدرس آغاز شود و بر اساس نیاز به پنل یادگیرنده و والد گسترش یابد.','body_en'=>'Designed for education providers that need structured learning content and role-based workflows. Delivery can begin with admin and teacher workspaces, then expand to learner and parent portals according to scope.','challenge'=>'مدیریت محتوا، تکلیف‌ها و ارتباطات آموزشی میان نقش‌های مختلف پراکنده است.','challenge_en'=>'Learning content, assignments and communication are often fragmented across different roles and tools.','solution'=>'طراحی نقش‌محور برای مدیریت دوره‌ها، درس‌ها، فایل‌ها و گردش‌کارهای آموزشی با امکان توسعه مرحله‌ای.','solution_en'=>'A role-based structure for courses, lessons, files and learning workflows, with room for phased expansion.','result'=>'پایه‌ای قابل سفارشی‌سازی برای مدیریت آموزش؛ تکمیل نهایی هر نقش بر اساس محدوده تحویل پروژه انجام می‌شود.','result_en'=>'A customizable learning-management foundation; final role coverage depends on the agreed delivery scope.','features'=>"مدیریت دوره‌ها و درس‌ها\nپنل مدیریت و مدرس\nثبت و دریافت تکلیف و فایل\nمدیریت کاربران و نقش‌ها\nقابلیت توسعه پنل یادگیرنده و والد",'features_en'=>"Course and lesson management\nAdmin and teacher workspaces\nAssignment and file workflows\nUser and role management\nExpandable learner and parent portals",'tech'=>'Laravel, PHP, MySQL, Tailwind CSS','category'=>'آموزش و یادگیری','sort'=>2,'status'=>'dev'],
            ['slug'=>'virtual-product-fitting-tool','title'=>'ابزار پرو مجازی پوشاک','title_en'=>'Virtual Apparel Fitting Tool','badge'=>'تجربه تعاملی محصول','badge_en'=>'Interactive Product Experience','summary'=>'ابزار نمایش ترکیب پوشاک روی مانکن با امکان تعریف حالت‌های مختلف لباس برای هر محصول و اتصال به صفحه فروشگاه.','summary_en'=>'An interactive apparel presentation tool with configurable garment states per product and storefront integration.','body'=>'این ابزار برای فروشگاه‌های پوشاک در نظر گرفته شده است تا تصاویر پایه مانکن و حالت‌های مختلف پوشیدن لباس برای هر محصول مدیریت شوند. امکان ارائه به‌عنوان ماژول مستقل یا بخشی از فروشگاه وجود دارد.','body_en'=>'Built for apparel stores that need to manage mannequin base images and garment combinations for each product. It can be offered as a standalone module or integrated into an existing store.','challenge'=>'تصاویر محصول به‌تنهایی همیشه درک مناسبی از ترکیب لباس و ظاهر نهایی ارائه نمی‌کنند.','challenge_en'=>'Standalone product images do not always communicate how garments work together as a complete outfit.','solution'=>'مدیریت تصاویر پایه مانکن و حالت‌های لباس به‌صورت جداگانه و ترکیبی، با انتخاب تعاملی در صفحه محصول.','solution_en'=>'Manage mannequin base imagery and individual or combined garment states, then expose the selections in an interactive product view.','result'=>'یک مسیر محصولی برای تجربه پرو مجازی که وضعیت نهایی آن به تکمیل و آزمون سناریوهای انتخاب لباس وابسته است.','result_en'=>'A product direction for virtual fitting; production readiness depends on completing and validating garment-selection scenarios.','features'=>"تصویر پایه مانکن\nحالت نمایش بالاتنه\nحالت نمایش پایین‌تنه\nحالت ترکیبی لباس\nاتصال به صفحه محصول فروشگاه",'features_en'=>"Mannequin base image\nUpper-garment state\nLower-garment state\nCombined outfit state\nStore product-page integration",'tech'=>'Laravel, PHP, JavaScript, MySQL','category'=>'ابزارهای تخصصی','sort'=>3,'status'=>'dev'],
            ['slug'=>'bilingual-portfolio-cms','title'=>'سامانه معرفی و مدیریت محتوای دوزبانه','title_en'=>'Bilingual Portfolio & Content CMS','badge'=>'مدیریت محتوا و معرفی خدمات','badge_en'=>'Content & Portfolio CMS','summary'=>'سامانه معرفی خدمات و نمونه‌کار با محتوای فارسی و انگلیسی، صفحات قابل مدیریت، دسته‌بندی و فرم دریافت درخواست.','summary_en'=>'A bilingual portfolio and service CMS with editable page content, project categories and an integrated inquiry form.','body'=>'این راهکار برای استودیوها و کسب‌وکارهای خدماتی مناسب است که می‌خواهند خدمات، پروژه‌ها و صفحات معرفی خود را در دو زبان مدیریت کنند. محتوای هر زبان به‌صورت مستقل ذخیره می‌شود و جهت نمایش راست‌به‌چپ و چپ‌به‌راست را پشتیبانی می‌کند.','body_en'=>'Suitable for studios and service businesses that need to manage services, projects and company pages in two languages. Each locale is stored independently, with right-to-left and left-to-right presentation support.','challenge'=>'محتوای چندزبانه اغلب پراکنده است و تغییر زبان می‌تواند باعث نمایش متن یا چیدمان نامتناسب شود.','challenge_en'=>'Multilingual content is often fragmented, and switching locales can leave copy or layout inconsistent.','solution'=>'ذخیره مستقل محتوای هر زبان، ساختار صفحه‌محور، مدیریت پروژه‌ها و نمایش سازگار با RTL و LTR.','solution_en'=>'Store each locale independently, organize content by page, manage project entries and render layouts consistently in RTL and LTR.','result'=>'پایه‌ای برای مدیریت مستقل محتوای معرفی و جذب درخواست، قابل توسعه برای وب‌سایت‌های خدماتی دیگر.','result_en'=>'A reusable foundation for company presentation and lead capture, adaptable to other service websites.','features'=>"محتوای مستقل فارسی و انگلیسی\nمدیریت صفحات و پروژه‌ها\nدسته‌بندی و گالری تصاویر\nفیلتر و جست‌وجوی نمونه‌کار\nفرم ثبت درخواست",'features_en'=>"Independent Persian and English content\nPage and project management\nCategories and image galleries\nPortfolio filtering and search\nIntegrated inquiry form",'tech'=>'Laravel, PHP, MySQL, JavaScript, CSS','category'=>'تجربه‌های دیجیتال','sort'=>4,'status'=>'dev'],
            ['slug'=>'business-email-verification-workflow','title'=>'ماژول مدیریت ایمیل سازمانی و تأیید هویت','title_en'=>'Business Email & Verification Workflow','badge'=>'مدیریت ایمیل سازمانی','badge_en'=>'Business Email Workflow','summary'=>'گردش‌کار راه‌اندازی صندوق ایمیل، نگهداری تنظیمات اتصال و دریافت کد تأیید در پنل مدیریت؛ قابل اتصال به فرایندهای احراز مالکیت.','summary_en'=>'A workflow for mailbox setup, connection settings and verification-code handling inside an admin workspace.','body'=>'این ماژول برای ساده‌سازی تنظیمات ایمیل سازمانی و فرایندهای تأیید طراحی شده است. جزئیات اتصال و سطح دسترسی باید مطابق سرویس‌دهنده ایمیل و سیاست امنیتی هر استقرار تنظیم شود.','body_en'=>'This module simplifies business mailbox configuration and verification workflows. Connection details and access controls must be configured for each email provider and deployment security policy.','challenge'=>'فرایند تنظیم ایمیل و دریافت کد تأیید برای مدیران غیرتخصصی پیچیده و پراکنده است.','challenge_en'=>'Mailbox setup and verification-code handling can be confusing and fragmented for non-technical administrators.','solution'=>'تجمیع مراحل تنظیم صندوق، ذخیره تنظیمات اتصال و دریافت کد در یک مسیر مدیریتی روشن.','solution_en'=>'Bring mailbox setup, connection configuration and code handling into a clear administrative workflow.','result'=>'یک ماژول قابل اتصال به پنل‌های سازمانی؛ سازگاری نهایی به سرویس ایمیل و مجوزهای میزبان بستگی دارد.','result_en'=>'An integration-ready module for business admin panels; final compatibility depends on the mail provider and hosting permissions.','features'=>"فرم تنظیم صندوق ایمیل\nمدیریت تنظیمات اتصال\nفرایند دریافت کد تأیید\nراهنمای گام‌به‌گام مدیر\nقابلیت اتصال به گردش‌کار سازمانی",'features_en'=>"Mailbox configuration form\nConnection settings management\nVerification-code workflow\nStep-by-step admin guidance\nIntegration with business workflows",'tech'=>'Laravel, PHP, SMTP, IMAP','category'=>'سامانه‌های مدیریتی','sort'=>5,'status'=>'dev'],
        ];

        $cases[] = [
            'slug'=>'catalog-quality-assistant-concept',
            'title'=>'دستیار تحلیل کیفیت کاتالوگ',
            'title_en'=>'Catalog Quality Assistant',
            'badge'=>'کانسپت محصول',
            'badge_en'=>'Product Concept',
            'summary'=>'ایده یک ابزار مستقل برای بررسی کیفیت داده‌های کاتالوگ فروشگاهی، شناسایی نواقص اطلاعات محصول و پیشنهاد مسیر اصلاح.',
            'summary_en'=>'A product concept for auditing ecommerce catalog data, identifying incomplete product information and suggesting practical fixes.',
            'body'=>'این ایده به‌عنوان یک ابزار مستقل برای فروشگاه‌هایی تعریف شده که تعداد زیادی محصول و دسته‌بندی دارند. هدف نسخه اولیه، شناسایی داده‌های ناقص و ناسازگار و کمک به استانداردسازی کاتالوگ است. این مورد در مرحله تعریف محصول و MVP است و به‌عنوان نرم‌افزار آماده یا مستقرشده معرفی نمی‌شود.',
            'body_en'=>'This concept targets stores managing large product catalogs and category structures. The proposed MVP focuses on detecting incomplete or inconsistent product data and helping standardize catalog quality. It is in product-definition and MVP discovery, not presented as a shipped or deployed application.',
            'challenge'=>'با افزایش تعداد محصولات، نقص در عنوان، ویژگی‌ها، دسته‌بندی و داده‌های کلیدی می‌تواند مدیریت و جست‌وجوی کاتالوگ را دشوار کند.',
            'challenge_en'=>'As catalogs grow, missing titles, attributes, categories and key product data can make management and discovery harder.',
            'solution'=>'تعریف یک ابزار ممیزی کاتالوگ با قواعد قابل تنظیم، گزارش نواقص و پیشنهادهای اصلاحی؛ جزئیات نهایی پس از اعتبارسنجی MVP مشخص می‌شود.',
            'solution_en'=>'Define a catalog-auditing tool with configurable rules, issue reports and suggested corrections; final scope follows MVP validation.',
            'result'=>'در مرحله ایده‌پردازی و اعتبارسنجی نیاز بازار؛ هنوز محصول آماده فروش نیست.',
            'result_en'=>'At concept and market-validation stage; not yet a product available for purchase.',
            'features'=>"بررسی کامل‌بودن اطلاعات محصول (پیشنهادی)\nشناسایی داده‌های ناسازگار (پیشنهادی)\nقواعد کیفیت قابل تنظیم (پیشنهادی)\nگزارش وضعیت کاتالوگ (پیشنهادی)\nپیشنهاد اصلاح داده‌ها (پیشنهادی)",
            'features_en'=>"Product completeness checks (proposed)\nInconsistent data detection (proposed)\nConfigurable quality rules (proposed)\nCatalog health reporting (proposed)\nData improvement suggestions (proposed)",
            'tech'=>'Product discovery, Data modeling, Laravel (proposed)',
            'category'=>'ابزارهای تخصصی',
            'sort'=>6,
            'status'=>'concept',
        ];

        foreach ($cases as $case) {
            $category = $case['category'];
            unset($case['category']);
            $categoryId = $ids[$category] ?? null;
            $case['category_id'] = $categoryId;
            $case['client'] = null;
            $case['demo_url'] = null;
            $case['source_url'] = null;
            $case['cover'] = null;
            $case['is_featured'] = true;
            $case['is_published'] = true;
            $case['created_at'] = now();
            $case['updated_at'] = now();
            $slug = $case['slug'];
            DB::table('projects')->updateOrInsert(['slug'=>$slug], $case);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('portfolio_legacy_project_visibility')) {
            foreach (DB::table('portfolio_legacy_project_visibility')->get() as $legacy) {
                DB::table('projects')->where('id', $legacy->project_id)->update(['is_published' => $legacy->is_published]);
            }
        }
        Schema::dropIfExists('portfolio_legacy_project_visibility');
        Schema::dropIfExists('portfolio_page_contents');
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['challenge','challenge_en','solution','solution_en','result','result_en','features','features_en']);
        });
    }
};
