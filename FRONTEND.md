# طراحی فرانت: «خانهٔ RZA» (House)

فقط لایهٔ نمایش (Blade + CSS + کمی JS). بک‌اند، مدل‌ها، کنترلرها، ادمین و تست‌ها همان قبلی هستند.
بدون Tailwind، بدون Vite و بدون CDN: فایل‌ها مستقیم از `public/` سرو می‌شوند و فونت‌ها لوکال‌اند.

## ایده

سایت یک خانه است با ۷ اتاق. **هر اتاق سیستم طراحی خودش را دارد** (پالت، فونت تیتر، امضای بصری)،
ولی همه از یک قرارداد توکن مشترک استفاده می‌کنند، پس کامپوننت‌ها در هر اتاق خودکار «رنگ همان اتاق» را می‌گیرند.

| اتاق | آدرس | کجا ساخته می‌شود | حال‌وهوا |
|---|---|---|---|
| تالار (Hall) | `/` | `pages/home` | شب، برنز، درهای رنگی به همهٔ اتاق‌ها |
| کارگاه (Workshop) | `/workshop` | `pages/workshop` | نقشهٔ آبی (blueprint)، خط و اندازه |
| عطاری (Apothecary) | `/shop` ... | `shop/*` | بطری، برچسب، قفسهٔ چوبی |
| رصدخانه (Observatory) | `/academy` ... | `courses/*` | آسمان شب، صورت فلکی؛ هر درس یک ستاره |
| اتاق مطالعه (Study) | `/tricks` ... | `tricks/*` | میز، یادداشت سنجاق‌شده |
| پست‌خانه (Post Office) | `/post-office` | `pages/post` | کرافت روشن، پاکت و مهر (تنها اتاق روشن) |
| کتابخانه (Library) | `/portfolio` ... | `portfolio/*` | چرم و کاغذ کهنه؛ طبق ماکت (سایدبار چرمی) |

## ساختار فایل‌ها

```
config/rooms.php                 فهرست اتاق‌ها (کلید -> روت + آیکون) و لیست CSS هسته
lang/{en,fa}/house.php           همهٔ متن‌های رابط (کلیدها در دو زبان باید یکی باشند)

public/css/core/                 هسته (مشترک بین همهٔ اتاق‌ها)
    fonts · tokens · themes · base · layout · components · forms · prose · art
public/css/rooms/<اتاق>.css      امضای هر اتاق (فقط ظاهر خاص همان اتاق)
public/js/app.js                 کلاس js، بستن فلش‌ها
public/js/rooms/<اتاق>.js        اختیاری: library · observatory · study
public/fonts/                    Cinzel, Cormorant Garamond, Inter, JetBrains Mono, Vazirmatn (woff2)
public/css/app.css               فقط پنل ادمین (قالب قدیمی عمداً دست‌نخورده)

resources/views/layouts/
    base      html, head, فونت و CSS هسته + CSS/JS اتاق (خودکار)
    house     هدر چسبان (منوی اتاق‌ها + دفتر سفارش) + فوتر
    spine     فقط کتابخانه: سایدبار چرمی (لوگو، منو، شبکه‌های اجتماعی، نقل‌قول)
resources/views/partials/        header, footer, spine, icons (SVG sprite), pagination, library-props
resources/views/components/      <x-icon> <x-flash> <x-field> <x-bottle> <x-seal> <x-room-head>
                                 hall/strip · apothecary/product · library/project-card · library/gallery
```

## قرارداد توکن‌ها

هر اتاق در `public/css/core/themes.css` زیر `[data-room="نام"]` این متغیرها را تعریف می‌کند:

```
--bg --bg-2     پس‌زمینه
--fg --mu       متن اصلی / کم‌رنگ
--ac --ac-ink   رنگ تاکیدی / رنگ متن روی آن
--ac2           تاکید دوم
--pn --ln       پنل (کارت) / خط
--fh            فونت تیتر
(کتابخانه) --pa --pa-2 --pa-ink --pa-mu   سطح کاغذی کارت‌ها
```

پس کامپوننت مشترک مثل `.btn`, `.badge`, `.panel` در هر اتاق با همان رنگ اتاق دیده می‌شود. هر عنصری هم می‌تواند
با `data-room="x"` لباس اتاق دیگری بپوشد (در تالار، درها پیش‌نمایش اتاق‌ها هستند).
`--bg-img` و `--bg-size` برای پس‌زمینهٔ تزئینی اتاق‌اند.

## افزودن اتاق جدید

1. یک آیتم در `config/rooms.php` (کلید، نام روت، آیکون از `partials/icons.blade.php`)
2. پالت در `public/css/core/themes.css` با `[data-room="key"]` (همهٔ توکن‌های بالا)
3. `public/css/rooms/key.css` (و اگر لازم بود `public/js/rooms/key.js`؛ در صورت وجود، خودکار لود می‌شود)
4. متن‌ها در `lang/en/house.php` و `lang/fa/house.php` زیر `rooms.key` (name / sub / blurb)
5. در صفحه: `@extends('layouts.house')` و `@section('room', 'key')`

## زبان و جهت (RTL / LTR)

- زبان با `APP_LOCALE` در `.env` عوض می‌شود: `fa` = راست‌به‌چپ (فارسی)، `en` = چپ‌به‌راست (مثل ماکت).
  `fa / ar / he / ur` خودکار `dir="rtl"` می‌گیرند.
- CSS با propertyهای منطقی (`margin-inline`, `inset-inline`) نوشته شده؛ آیکون‌های جهت‌دار کلاس `flip-rtl` دارند.
- محتوای دیتابیس (عنوان پروژه، متن محصول و ...) با `dir="auto"` نمایش داده می‌شود، پس محتوای فارسی در UI انگلیسی هم درست می‌افتد.
- برای افزودن متن تازه: کلید را در **هر دو** فایل lang بگذار.

## صفحهٔ نمونه‌کار (کتابخانه)

- کارت‌ها سمت سرور رندر می‌شوند (سئو)؛ `library.js` فیلتر دسته، جستجو، «ویژه/همه»، پنل نمایش سریع و گالری را اضافه می‌کند.
- داده از همان `payload` کنترلر می‌آید (کنترلر دست نخورده)، و تنظیمات پنل «کنترل صفحه‌ی نمونه‌کار» همچنان کار می‌کند:
  عنوان‌ها، تعداد ویژه‌ها، نمای اولیه، `view_mode`، نمایش/مخفی‌کردن بخش‌های تکنولوژی/جزئیات/فرایند/دعوت، دکمهٔ «Let's Talk»، فوتر و شبکه‌های اجتماعی.
  - `view_mode = panel` (پیش‌فرض): دکمهٔ پروژه، پنل نمایش سریع را پر می‌کند.
  - `view_mode = page`: دکمه مستقیم به صفحهٔ پروژه می‌رود (جریان ماکت).
- **کارت‌های «مطالعهٔ موردی»** در صفحهٔ هر پروژه بدون تغییر دیتابیس ساخته می‌شوند: در بدنهٔ Markdown پروژه از تیترهای H2 زیر استفاده کن
  (انگلیسی یا فارسی): `Features`, `The Challenge`, `The Solution`, `The Result` (معادل فارسی: ویژگی‌ها، چالش، راه‌حل، نتیجه).
  هر بخشی که نباشد، نمایش داده نمی‌شود.

## رصدخانه

صورت فلکی هر دوره با SVG ساخته می‌شود (۶ ستاره در هر ردیف). «ستارهٔ روشن» فقط در مرورگر ذخیره می‌شود
(`localStorage`، کلید `rza:obs:{slug دوره}`)؛ چیزی به دیتابیس اضافه نشده.

## تغییرات نسبت به نسخهٔ قبل

- **حذف‌شده**: قالب مشکی/نارنجی/سبز، مسکات‌ها (`public/img`)، `studio.css`, `cards.css`, `portfolio.css`, `portfolio.js`,
  `layouts/app` و `layouts/portfolio`، `ProjectController` و ویوهای `projects/*`.
- **روت‌های جدید**: `GET /workshop` و `GET /post-office` (فقط `Route::view`، بدون کنترلر).
  `/projects` و `/projects/{slug}` ریدایرکت ۳۰۱ به `/portfolio` هستند (نام روت‌ها حفظ شده).
- **تنظیمات بی‌اثر شده** (چیزی خراب نمی‌شود): `nav_items` و `nav_active` در «کنترل صفحه‌ی نمونه‌کار» (منو از `config/rooms.php` می‌آید) و `config('studio.services')`.
  اگر آدرس دکمه‌ها `''` یا `#` باشد، به `/post-office` می‌رود.
- **ادمین** عمداً دست‌نخورده است (همان قالب قدیمی و `public/css/app.css`).
- فرم درخواست پروژه حالا در پست‌خانه است (`#request`) و همان `ServiceRequestController` را صدا می‌زند.

## نکته‌های نصب

- فایل‌ها را روی پروژهٔ لاراول کپی کن (فایل‌های حذف‌شدهٔ بالا را هم پاک کن)، بعد `php artisan view:clear`.
- لازم نیست `npm` یا `vite` اجرا کنی. اگر لاراول ۱۱+ با `@vite` در لایه‌های خودت داری، به این طراحی ربطی ندارد؛ لایه‌های `layouts/*` از `asset()` استفاده می‌کنند.
- بعد از اولین نصب `php artisan test` را اجرا کن (تست‌های `StudioTest` و `PortfolioTest` با این طراحی هماهنگ شده‌اند).
