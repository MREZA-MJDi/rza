# بسته‌ی دوزبانه‌سازی RZA Casebook (فارسی / English)

این بسته **فقط فایل‌های جدید یا تغییرکرده** را دارد. محتوا را روی ریشه‌ی پروژه (کنار `resources/`، `routes/`) استخراج کن.
نسخه‌ی اصلی هر فایل تغییرکرده در `_backup_originals/` است؛ هیچ فایلی حذف نشده.

## چه چیزی انجام شد
- **جدید:** `lang/en/rza.php` و `lang/fa/rza.php` (۱۳۳ کلید، هر دو زبان کاملاً هم‌خوان).
- **جدید:** `app/Http/Middleware/SetLocale.php` — یک نقطه‌ی واحد برای زبان صفحه. اولویت: `{locale}` در مسیر، سپس `?lang=`، سپس انتخاب ذخیره‌شده در session، سپس `config('app.locale')`.
- **جدید:** `components/rza/lang-switch.blade.php` — دکمه‌ی «فارسی / EN» داخل منوی اصلی.
- **تغییر:** `routes/web.php` — مسیر `/lang/{locale}` اضافه شد و کل مسیرهای عمومی داخل middleware زبان قرار گرفت.
- **تغییر:** همه‌ی کامپوننت‌های `components/rza/*`، `layouts/rza.blade.php` و `pages/portfolio/show.blade.php` — متن‌های ثابت انگلیسی به `__('rza.…')` تبدیل شدند، `lang` و `dir` صفحه خودکار تنظیم می‌شود.
- **تغییر (productive):** پنل «جزئیات پروژه» دیگر داده‌ی دمو ندارد. کارفرما، فناوری‌ها، لینک دمو، سورس و گالری از خود پروژه می‌آید و با نگه داشتن موس یا فوکوس روی هر کارت عوض می‌شود. گزینه‌ی کارت‌ها: `client`، `tech` یا `technologies`، `live_url`، `source_url`، `gallery`.
- **تغییر:** `resources/css/rza-casebook.css` — بلوک RTL انتهای فایل (فونت Vazirmatn، حذف letter-spacing برای حروف وصل، آینه‌کردن فلش‌ها، کتاب‌ها با هندسه‌ی LTR و متن RTL).
- **تغییر:** `resources/js/rza-casebook.js` — پیام‌های فرم، ویدیو و لایت‌باکس از زبان صفحه خوانده می‌شوند و پنل جزئیات زنده شد.

## بعد از کپی کردن
1. `npm run build` (برای ساخت دوباره‌ی `public/build`).
2. `php artisan optimize:clear`
3. در جایی که پنل جزئیات را صدا می‌زنی، پروژه را بده: `<x-rza.project-details-panel :project="$first" />`

## هنوز انجام نشده (چون در zip نبود)
- پوشه‌های `app/`، `lang/` (به‌خصوص `lang/*/house.php` که ۱۹۱ بار صدا زده شده)، `config/` و `bootstrap/`. بدون آن‌ها نمی‌توانم کلیدهای `house.*` را تأیید یا کامل کنم.
- محتوای دیتابیس (نام پروژه، توضیح، دسته‌ها، مراحل فرایند) از ادمین می‌آید و باید برای هر زبان جدا وارد شود.
- پروژه الان چند نسخه‌ی موازی از پورتفولیو دارد: `portfolio/index` (spine)، `pages/portfolio/*` (استاتیک با `public/rza-portfolio`) و کامپوننت‌های casebook. تا نسخه‌ی اصلی مشخص نشود، چیزی حذف نکردم.
