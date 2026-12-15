window.$el = window.$el || (id => document.getElementById(id) || document.createElement('input'));
        let currentLang = 'fa'; // 'fa' یا 'en'

        const CHARACTER_IMAGES = {
            chomp: '/images/studio/chomp.png',
            spark: '/images/studio/spark.png',
            luma: '/images/studio/luma.png',
            bronto: '/images/studio/bronto.png'
        };


        // دیکشنری کامل متن‌های دو زبانه
        const i18n = {
            fa: {
                brand_name: "ریل‌فورج",
                lang_btn: "EN / فارسی",
                nav_services: "خدمات تدوین و آمار",
                nav_journey: "نقشه خلق ریلز وایرال",
                nav_store: "فروشگاه ابزار و گیفت‌کارت",
                btn_book_reel: "سفارش تدوین ریلز",
                btn_cart: "سبد خرید",
                hero_region: "استودیو دیجیتال / تحویل جهانی",
                hero_html: `<span class="text-limeNeon block sm:inline">طراحی سایت و تدوین ویدیو</span> <span class="text-parchment">برای رشد کسب‌وکار شما.</span>`,
                hero_desc: "ترکیب ریتم‌سازی سینمایی، ساوند دیزاین کوبنده و موشن‌گرافیک اختصاصی برای پیج‌های اینستاگرام و یوتیوب؛ به همراه فروشگاه تخصصی پریست‌های تدوین و گیفت‌کارت‌های اورجینال.",
                bento1_tag: "استودیو ریل‌فورج",
                bento1_title: "تدوین اختصاصی ریلز",
                bento1_sub: "تحویل ۴۸ ساعته + کاور وایرال",
                bento2_badge: "پکیج‌های رشد پیج",
                stat_delivered: "ریلزهای تحویلی:",
                stat_avg_hook: "میانگین هوک (ثانیه):",
                bento2_desc: "تدوین صفر تا صد ویدیوهای عمودی با تمرکز بر قلاب ۳ ثانیه اول و افزایش واچ‌تایم.",
                bento2_cta: "ثبت سفارش تدوین",
                bento2_arrow: "←",
                bento3_title: "ابزارهای تدوین",
                bento3_sub: "پریمیر • داوینچی • کپ‌کات",
                bento3_cta: "مشاهده ابزارها",
                bento4_badge: "تحویل آنی کد",
                bento4_title: "گیفت‌کارت و اشتراک اورجینال",
                bento4_off: "٪ تخفیف",
                bento4_cta: "خرید گیفت‌کارت",
                journey_title: "نقشه ۱۲ مرحله‌ای خلقِ ریلز وایرال",
                journey_desc: "دقیقاً مشابه ساختار ۱۲ مرحله‌ای «سفر قهرمان»؛ روی هر یک از ۱۲ مرحله پیرامون نقشه کلیک کنید تا صحنه و تکنیک تدوین آن را ببینید.",
                center_quote: "«سفر خلق ریلز، پاداش واقعی است»",
                label_tech: "🛠 تکنیک کلیدی استودیو:",
                label_preset: "📦 ابزار پیشنهادی این مرحله:",
                btn_prev: "→ قبلی",
                btn_next: "بعدی ←",
                box2_tag: "پک‌های انفجاری SFX",
                box2_title: "SPARK • جرقه‌زن ریتم",
                box2_desc: "افکت‌های صوتی کوبنده و ترنزیشن‌های پرانرژی برای افزایش ضربان ویدیو.",
                box3_tag: "گیفت‌کارت و اکانت پرو",
                box3_title: "LUMA • کلیددار دیجیتال",
                box3_desc: "کدهای اورجینال اپل، ادوبی، استیم و پلی‌استیشن با تحویل فوری در لحظه.",
                store_prefix: "فروشگاه",
                store_tools: "ابزارهای تدوین",
                store_and: "و",
                store_gifts: "گیفت‌کارت‌ها",
                tab_all: "همه محصولات (۸)",
                tab_tools: "🎬 ابزارهای تدوین و پریست",
                tab_gifts: "🎁 گیفت‌کارت و اشتراک",
                featured_badge1: "نسخه محدود • LIMITED EDITION",
                featured_badge2: "موجود / IN STOCK",
                featured_title_pre: "مگاپک هیولای تدوین",
                featured_desc: "کامل‌ترین جعبه ابزار تدوینگرهای ریلز! شامل بیش از ۴۵۰ افکت صوتی سینمایی، ۸۰ پریست رنگی (LUT) مخصوص پوست و فضای نئونی، ۱۲۰ ترنزیشن درگ‌اند‌دراپ و فونت‌های گرافیکی فارسی و انگلیسی.",
                featured_add_btn: "افزودن به سبد خرید — ۸۹۰,۰۰۰ تومان",
                featured_perk1: "⭐ آپدیت مادام‌العمر",
                featured_perk2: "⚡ دانلود مستقیم",
                price_tag_top: "فقط",
                price_tag_val: "۸۹۰",
                price_tag_unit: "هزار تومان",
                footer_title: "استودیو تدوین و فروشگاه ریل‌فورج",
                footer_sub: "طراحی تلفیقی • تدوین ریلز وایرال • ابزارهای تدوین • گیفت‌کارت اورجینال",
                footer_support: "پشتیبانی تلگرام: @REELFORGE_SUPPORT",
                footer_instant: "تحویل آنی کدهای دیجیتال ۲۴/۷",
                cart_title: "سبد خرید شما",
                btn_close: "✕ بستن",
                cart_total_label: "مبلغ قابل پرداخت:",
                btn_checkout: "تکمیل خرید و دریافت آنی لینک / کد ⚡",
                cart_empty_title: "سبد خرید شما هنوز خالی است!",
                cart_empty_sub: "پک‌های پریست تدوین یا گیفت‌کارت‌های مورد نظرتان را از فروشگاه اضافه کنید.",
                modal_title: "سفارش تدوین اختصاصی ریلز",
                modal_page_label: "نام یا آیدی پیج اینستاگرام / یوتیوب:",
                modal_style_label: "سبک تدوین مورد نظر:",
                modal_count_label: "تعداد ریلز:",
                modal_contact_label: "شماره تماس یا آیدی تلگرام جهت هماهنگی:",
                modal_submit: "ثبت درخواست و ارسال به میز تدوین 🎬",
                modal_styles: [
                    "ریلز انگیزشی / بیزینسی (Hormozi Style)",
                    "ویدیو سینمایی و ولاگ (Speed Ramp)",
                    "ریلز معرفی محصول و فروشگاهی",
                    "تدوین گیمینگ و سایبرپانک"
                ],
                modal_counts: [
                    "تک ویدیو (۹۵۰,۰۰۰ تومان)",
                    "پکیج ۴ تایی هفتگی (۳,۴۰۰,۰۰۰ تومان)",
                    "پکیج ۱۲ تایی ماهانه (۹,۲۰۰,۰۰۰ تومان)"
                ],
                toast_added: (name) => `«${name}» به سبد خرید اضافه شد.`,
                toast_order_sent: "درخواست تدوین ریلز شما ثبت شد! تیم ما به‌زودی پیام می‌دهد.",
                toast_checkout_done: "پرداخت آزمایشی با موفقیت انجام شد و کد تحویل صادر گردید!",
                toast_store_hint: "ابزارهای تدوین پیشنهادی در فروشگاه نمایش داده شدند!"
            },
            en: {
                brand_name: "REELFORGE",
                lang_btn: "FA / EN",
                nav_services: "Editing & Telemetry",
                nav_journey: "Viral Reel Map",
                nav_store: "Assets & Gift Cards",
                btn_book_reel: "Book Reel Edit",
                btn_cart: "Cart",
                hero_region: "DIGITAL STUDIO // WORLDWIDE DELIVERY",
                hero_html: `<span class="text-limeNeon block sm:inline">RELENTLESS EDITING</span> <span class="text-parchment">FOR MILLIONS OF VIEWS.</span>`,
                hero_desc: "Cinematic pacing, punchy sound design, and custom motion graphics for Reels & Shorts—paired with pro editing packs and instant digital gift cards.",
                bento1_tag: "REELFORGE STUDIO",
                bento1_title: "Custom Reels Editing",
                bento1_sub: "48h Turnaround + Viral Cover",
                bento2_badge: "GROWTH PACKAGES",
                stat_delivered: "Reels Delivered:",
                stat_avg_hook: "Avg. Hook Time:",
                bento2_desc: "End-to-end vertical video editing focused on 3-second hooks and high retention.",
                bento2_cta: "Book Editing Slot",
                bento2_arrow: "→",
                bento3_title: "Editing Assets",
                bento3_sub: "Premiere • DaVinci • CapCut",
                bento3_cta: "Browse Assets",
                bento4_badge: "INSTANT CODE",
                bento4_title: "Official Gift Cards & Subs",
                bento4_off: "% OFF",
                bento4_cta: "Shop Gift Cards",
                journey_title: "12-Step Hero's Journey of a Viral Reel",
                journey_desc: "Inspired by the 12-stage Hero's Journey; click any node around the map to inspect the scene and editing technique.",
                center_quote: "“The editing journey is the true reward.”",
                label_tech: "🛠 Core Studio Technique:",
                label_preset: "📦 Recommended Pack:",
                btn_prev: "← Prev",
                btn_next: "Next →",
                box2_tag: "HIGH-IMPACT SFX PACKS",
                box2_title: "SPARK • Rhythm Igniter",
                box2_desc: "Hard-hitting sound effects and energetic transitions to boost video momentum.",
                box3_tag: "GIFT CARDS & PRO KEYS",
                box3_title: "LUMA • Digital Keykeeper",
                box3_desc: "Genuine Apple, Adobe, Steam & PlayStation codes delivered in seconds.",
                store_prefix: "THE",
                store_tools: "EDITING ASSETS",
                store_and: "&",
                store_gifts: "GIFT CARDS",
                tab_all: "All Products (8)",
                tab_tools: "🎬 Editing Tools & LUTs",
                tab_gifts: "🎁 Gift Cards & Subs",
                featured_badge1: "LIMITED EDITION • DROP 04",
                featured_badge2: "IN STOCK",
                featured_title_pre: "Editing Monster MegaPack",
                featured_desc: "The ultimate creator toolkit! Includes 450+ cinematic SFX, 80 skin & neon LUTs, 120 drag-and-drop transitions, and bold kinetic title templates.",
                featured_add_btn: "Add to Cart — $29",
                featured_perk1: "⭐ Lifetime Updates",
                featured_perk2: "⚡ Instant Download",
                price_tag_top: "ONLY",
                price_tag_val: "$29",
                price_tag_unit: "USD",
                footer_title: "REELFORGE Editing Studio & Store",
                footer_sub: "Hybrid Design • Viral Reels Editing • Editing Assets • Digital Gift Cards",
                footer_support: "Support: @REELFORGE_SUPPORT",
                footer_instant: "24/7 Instant Digital Delivery",
                cart_title: "Your Shopping Cart",
                btn_close: "✕ Close",
                cart_total_label: "Total Amount:",
                btn_checkout: "Checkout & Get Instant Code ⚡",
                cart_empty_title: "Your cart is currently empty!",
                cart_empty_sub: "Add editing packs or gift cards from the storefront below.",
                modal_title: "Book Custom Reels Editing",
                modal_page_label: "Instagram / YouTube Handle:",
                modal_style_label: "Preferred Editing Style:",
                modal_count_label: "Reels Package:",
                modal_contact_label: "Telegram Handle or Phone / Email:",
                modal_submit: "Submit & Send to Edit Desk 🎬",
                modal_styles: [
                    "Retention / Talking-Head Reels",
                    "Cinematic Travel & Speed-Ramp",
                    "Product & E-Commerce Promo",
                    "Gaming & Cyberpunk Edits"
                ],
                modal_counts: [
                    "Single Reel ($35)",
                    "Weekly 4-Pack ($120)",
                    "Monthly 12-Pack ($320)"
                ],
                toast_added: (name) => `Added "${name}" to your cart.`,
                toast_order_sent: "Your editing request is logged! Our team will reach out shortly.",
                toast_checkout_done: "Demo payment complete! Instant delivery code generated.",
                toast_store_hint: "Showing recommended editing packs in the store!"
            }
        };

        // ۱. داده‌های ۱۲ مرحله کامل نقشه سفر قهرمان به صورت دوزبانه (فارسی + انگلیسی)
        // بازتعریف هویت و پیام برند رِزآ + متن بخش‌های جدید (فارسی / انگلیسی)
        Object.assign(i18n.fa, {
            brand_name: "رِزآ",
            nav_services: "خدمات",
            nav_work: "پروژه‌ها",
            nav_academy: "آکادمی",
            nav_pulse: "ترند و رسانه",
            nav_store: "فروشگاه",
            btn_book_reel: "ثبت سفارش پروژه",
            hero_region: "استودیوی دیجیتال / مهندسی + خلاقیت + رشد",
            hero_html: `<span class="text-limeNeon block sm:inline">از ایده تا محصول دیجیتال</span> <span class="text-parchment">برای ساختن، دیده‌شدن و رشد کردن.</span>`,
            hero_desc: "رِزآ یک استودیوی دیجیتال چندتخصصی است؛ از برنامه‌نویسی و توسعه محصول تا هویت بصری، تدوین ویدیو، سئو، آموزش و محصولات دیجیتال. یک تیم چابک برای ساختن، بهتر کردن و رشد دادن ایده‌ها.",
            bento1_tag: "RZA DIGITAL STUDIO",
            bento1_title: "توسعه نرم‌افزار و وب‌اپلیکیشن",
            bento1_sub: "از طراحی معماری تا اجرا و نگهداری",
            bento2_badge: "سئو / محتوا / رشد ارگانیک",
            stat_delivered: "پروژه‌های فعال و در حال توسعه:",
            stat_avg_hook: "مسیر ارائه خدمت:",
            bento2_desc: "رشد دیجیتال با محتوای هدفمند، ساختار فنی درست، تجربه کاربری قوی و تحلیل رفتار مخاطب؛ نه صرفاً چند عدد و افکت.",
            bento2_cta: "درخواست مشاوره رشد",
            bento3_title: "هویت بصری و ویدیو",
            bento3_sub: "Brand Identity • Reels • Motion",
            bento3_cta: "مشاهده منابع و ابزارها",
            bento4_badge: "محصول اختصاصی دیجیتال",
            bento4_title: "دعوت‌نامه، مینی‌سایت و لینک هوشمند",
            bento4_off: "از ایده تا اجرا",
            bento4_cta: "سفارش محصول دیجیتال",
            journey_title: "نقشه ۱۲ مرحله‌ای خلق یک ریلز ماندگار",
            journey_desc: "این نقشه، فرایند تخصصی تولید و تدوین ویدیوی کوتاه را نشان می‌دهد؛ از قلاب ابتدایی تا روایت، ریتم، تدوین و خروجی نهایی.",
            box2_tag: "ابزارهای تولید محتوا",
            box2_title: "SPARK • جرقه‌زن خلاقیت",
            box2_desc: "ابزار و تکنیک‌هایی برای ریتم، صدا، ترنزیشن و محتوای کوتاه حرفه‌ای.",
            box3_tag: "محصولات و دسترسی دیجیتال",
            box3_title: "LUMA • همراه تجربه دیجیتال",
            box3_desc: "از اشتراک و گیفت‌کارت تا دسترسی‌ها و محصولات دیجیتال قابل سفارش.",
            store_prefix: "فروشگاه",
            store_tools: "ابزار و پکیج‌های دیجیتال",
            store_and: "و",
            store_gifts: "دسترسی‌ها",
            tab_all: "همه محصولات (۱۱)",
            tab_projectpacks: "🧩 پکیج پروژه و آموزش",
            tab_tools: "🎬 ابزار و پکیج تدوین",
            tab_gifts: "🎁 گیفت‌کارت و اشتراک",
            featured_title_pre: "پکیج ابزار حرفه‌ای تولید محتوا",
            featured_desc: "پکیج‌های آماده برای سریع‌تر و استانداردتر کردن فرایند تولید محتوا؛ از افکت صوتی و پریست رنگ تا ترنزیشن، زیرنویس و قالب‌های گرافیکی.",
            footer_title: "رِزآ | استودیوی دیجیتال",
            footer_sub: "توسعه نرم‌افزار • هویت بصری • تولید محتوا • سئو • آموزش • محصولات دیجیتال",
            footer_support: "برای همکاری و سفارش، فرم پروژه را تکمیل کنید.",
            footer_instant: "IDEAS INTO DIGITAL PRODUCTS",
            modal_title: "تعریف پروژه با رِزآ",
            modal_intro: "چند مورد کوتاه را بنویس تا درخواستت را دقیق‌تر بررسی کنیم.",
            modal_brand_label: "نام کسب‌وکار / پروژه",
            modal_style_label: "چه خدمتی نیاز داری؟",
            modal_count_label: "مقیاس یا زمان‌بندی",
            modal_brief_label: "درباره نیاز یا مسئله‌ات توضیح بده",
            modal_contact_label: "راه ارتباطی",
            modal_notice: "اطلاعات تماس فقط برای پیگیری همین درخواست استفاده می‌شود.",
            modal_submit: "ثبت بریف پروژه ←",
            modal_styles: [
                "طراحی و توسعه نرم‌افزار / وب‌سایت",
                "رفع باگ، ارتقا و نگهداری پروژه",
                "تدوین ویدیو، ریلز و تولید محتوا",
                "هویت بصری و طراحی برند",
                "سئو، محتوا و رشد ارگانیک",
                "دعوت‌نامه، مینی‌سایت و محصول دیجیتال",
                "آموزش، ورکشاپ و منتورینگ",
                "پوشش خبر و ترند دیجیتال"
            ],
            modal_counts: ["مشاوره و بررسی اولیه", "پروژه کوچک / تک‌مرحله‌ای", "پروژه متوسط / چندبخشی", "پروژه کامل / همکاری بلندمدت"],
            toast_order_sent: "بریف در این نسخه دمو بررسی شد؛ برای ارسال واقعی باید فرم به بک‌اند یا CRM متصل شود.",
            cart_empty_sub: "پکیج‌های تولید محتوا، ابزارهای دیجیتال یا گیفت‌کارت مورد نظرت را به سبد اضافه کن.",
            services_kicker: "RZA / CAPABILITIES / 001",
            services_title: "یک تیم دیجیتال؛ از کد تا دیده‌شدن",
            services_desc: "به‌جای پاس‌کاری بین چندین پیمانکار، مسیر ساخت، طراحی، انتشار و رشد محصول را یک‌جا جلو می‌بریم؛ با تخصص مشخص برای هر بخش.",
            service_dev_title: "طراحی و توسعه نرم‌افزار",
            service_dev_desc: "وب‌سایت، فروشگاه، وب‌اپلیکیشن، پنل مدیریت، API و اتوماسیون متناسب با فرایند واقعی کسب‌وکار.",
            service_maint_title: "رفع باگ، ارتقا و نگهداری",
            service_maint_desc: "عیب‌یابی کدهای موجود، بازآرایی، افزایش سرعت، تکمیل قابلیت‌های نیمه‌تمام و پشتیبانی فنی پروژه‌های در حال استفاده.",
            service_brand_title: "هویت بصری و طراحی برند",
            service_brand_desc: "جهت‌دهی بصری، سیستم گرافیکی، طراحی محتوای شبکه‌های اجتماعی، کاور، قالب و اجزای یکپارچه برند.",
            service_video_title: "تدوین ریلز و تولید محتوا",
            service_video_desc: "تدوین ویدیوهای کوتاه، موشن، زیرنویس، ساوند دیزاین و تولید محتوای هدفمند برای معرفی محصول و رشد رسانه.",
            service_seo_title: "سئو، محتوا و رشد ارگانیک",
            service_seo_desc: "تحقیق جست‌وجو، معماری صفحات، سئوی فنی، محتوای مفید، لینک‌سازی داخلی، سرعت و بهینه‌سازی مسیر تبدیل.",
            service_product_title: "محصولات و تجربه‌های دیجیتال",
            service_product_desc: "دعوت‌نامه آنلاین، لینک هوشمند، مینی‌سایت، صفحه معرفی، فرم و تجربه‌های تعاملی سفارشی.",
            service_cta: "شروع گفتگو درباره پروژه ←",
            team_engineering_title: "مهندسی و توسعه محصول",
            team_engineering_desc: "برنامه‌نویسی، معماری، بک‌اند و فرانت‌اند، اتصال سرویس‌ها، رفع باگ و نگهداری پروژه.",
            team_creative_title: "خلاقیت، تدوین و هویت بصری",
            team_creative_desc: "تدوین‌گر ویدیو، تولید ریلز، روایت بصری، طراحی هویت برند، گرافیک و موشن.",
            work_kicker: "SELECTED BUILDS / LIVE SYSTEMS",
            work_title: "فقط حرف نمی‌زنیم؛ محصول می‌سازیم.",
            work_desc: "۱۰ پروژه در مخزن‌ها و محیط‌های توسعه یا اجرا داریم. برای هر درخواست، نمونه مرتبط، محدوده کار و مسیر تحویل را شفاف می‌کنیم.",
            work_stat_title: "پروژه در حال توسعه و اجرا",
            work_stat_desc: "از فروشگاه و سامانه مدیریتی تا وب‌اپ، تجربه مشتری و ابزارهای اختصاصی.",
            work_web_title: "وب‌اپلیکیشن و پنل‌های اختصاصی",
            work_web_desc: "فرایندهای پیچیده را به تجربه‌های ساده، قابل مدیریت و قابل توسعه تبدیل می‌کنیم.",
            work_shop_title: "فروشگاه و سیستم‌های سفارش",
            work_shop_desc: "از کاتالوگ و سبد خرید تا فرایند سفارش، مدیریت محتوا و تجربه کاربری.",
            work_ops_title: "اتوماسیون و ابزارهای کسب‌وکار",
            work_ops_desc: "اتصال سرویس‌ها، پنل‌های داخلی و حذف کارهای تکراری با گردش‌کار مشخص.",
            work_media_title: "کمپین و تجربه برند",
            work_media_desc: "ترکیب هویت بصری، ویدیو، لندینگ و محتوا برای یک پیام منسجم.",
            work_note: "نمونه‌کارها باید با اجازه انتشار، جزئیات واقعی و نتیجه قابل بررسی نمایش داده شوند؛ نه با لوگو و آمار ساختگی.",
            work_cta: "درخواست نمونه مرتبط",
            store_custom_title: "محصول آماده می‌خواهی یا محصول اختصاصی؟",
            store_custom_desc: "پکیج‌ها و دسترسی‌های آماده را از فروشگاه بردار؛ برای دعوت‌نامه، لینک هوشمند، مینی‌سایت یا پکیج اختصاصی درخواست ثبت کن.",
            store_custom_cta: "سفارش محصول سفارشی",
            pulse_kicker: "RZA / DIGITAL PULSE / FAST RESPONSE",
            pulse_title: "اتفاق دیجیتال می‌افتد؛ ما روایتش می‌کنیم.",
            pulse_desc: "از آپدیت ابزارهای هوش مصنوعی و تغییرات پلتفرم‌ها تا ترندهای طراحی، برنامه‌نویسی و تولید محتوا؛ رصد، بررسی منبع و تبدیل سریع موضوع به ویدیو یا محتوای قابل فهم.",
            pulse_ai_title: "هوش مصنوعی و ابزارهای تازه",
            pulse_ai_desc: "چه چیزی منتشر شده؟ به چه درد می‌خورد؟ چطور باید از آن استفاده کرد؟",
            pulse_platform_title: "تغییرات پلتفرم‌ها و الگوریتم‌ها",
            pulse_platform_desc: "خبر را از منبع معتبر بررسی می‌کنیم و اثر عملی آن را توضیح می‌دهیم.",
            pulse_creator_title: "ترندهای محتوا و طراحی",
            pulse_creator_desc: "ترند را فقط بازنشر نمی‌کنیم؛ آن را به ایده، سناریو و اجرای خلاق تبدیل می‌کنیم.",
            pulse_trust: "اصل کار: سرعت همراه با راستی‌آزمایی؛ نه خبر هیجانی و بدون منبع.",
            pulse_cta: "پیشنهاد موضوع یا سفارش پوشش ترند",
            academy_kicker: "RZA ACADEMY / LEARN BY BUILDING",
            academy_title: "فقط انجام نمی‌دهیم؛ یاد می‌دهیم.",
            academy_desc: "آموزش‌ها بر پایه تجربه پروژه واقعی، مسیر اجرایی و خروجی قابل استفاده طراحی می‌شوند؛ از دوره کوتاه و ورکشاپ تا منتورینگ.",
            academy_dev_title: "برنامه‌نویسی و ساخت محصول",
            academy_dev_desc: "از معماری و بک‌اند تا اتصال فرانت‌اند، دیپلوی و نگهداری یک پروژه واقعی.",
            academy_media_title: "تدوین، موشن و تولید محتوا",
            academy_media_desc: "ساخت ریلز، روایت بصری، تدوین سریع، صداگذاری و آماده‌سازی خروجی حرفه‌ای.",
            academy_growth_title: "سئو، محتوا و رشد دیجیتال",
            academy_growth_desc: "تحقیق موضوع، ساختار صفحه، محتوای مفید، سئوی فنی و تحلیل مسیر کاربر.",
            academy_cta: "درخواست آموزش / منتورینگ ←",
            tools_kicker: "RZA TOOLBOX / FREE UTILITIES",
            tools_title: "چند ابزار کوچک؛ برای کارهای واقعی.",
            tools_desc: "ابزارهای سبک و رایگان را همین‌جا استفاده کن؛ ابزارهای بیشتر به‌مرور به آزمایشگاه رِزآ اضافه می‌شوند.",
            tool_seo_title: "چک‌لیست آماده‌سازی صفحه برای سئو",
            tool_seo_desc: "قبل از انتشار صفحه، موارد پایه را بررسی کن. این چک‌لیست جایگزین ممیزی کامل نیست.",
            tool_seo_1: "عنوان روشن و متناسب با هدف جست‌وجو",
            tool_seo_2: "توضیحات متا و آدرس خوانا",
            tool_seo_3: "محتوای کامل و پاسخ مستقیم به نیاز کاربر",
            tool_seo_4: "لینک داخلی و ساختار درست تیترها",
            tool_seo_5: "نمایش موبایل، سرعت و دسترس‌پذیری",
            tool_progress: "پیشرفت چک‌لیست",
            tool_hook_title: "آزمایشگاه ایده هوک ویدیو",
            tool_hook_desc: "موضوع ویدیو را وارد کن تا چند شروع پیشنهادی برای سناریو بسازی.",
            tool_hook_label: "موضوع ویدیو یا محصول",
            tool_hook_button: "ساخت ایده",
            tool_hook_empty: "ایده‌ها اینجا نمایش داده می‌شوند.",
            faq_kicker: "GOOD QUESTIONS / CLEAR ANSWERS",
            faq_title: "قبل از شروع همکاری، این‌ها را بدان.",
            faq_q1: "آیا فقط تدوین و طراحی انجام می‌دهید؟",
            faq_a1: "نه؛ توسعه نرم‌افزار، طراحی وب، رفع باگ، هویت بصری، تدوین، سئو، تولید محتوا، آموزش و محصولات دیجیتال را پوشش می‌دهیم.",
            faq_q2: "برای پروژه‌ای که از قبل کدنویسی شده هم همکاری می‌کنید؟",
            faq_a2: "بله؛ ابتدا وضعیت کد و نیاز را بررسی می‌کنیم، سپس محدوده رفع باگ، تکمیل قابلیت، بهینه‌سازی یا نگهداری را مشخص می‌کنیم.",
            faq_q3: "سئو فقط با ماندن بیشتر کاربر در صفحه بهتر می‌شود؟",
            faq_a3: "نه؛ ماندگاری و تعامل می‌توانند نشانه تجربه مفید باشند، اما سئو به پاسخ‌گویی به نیت جست‌وجو، کیفیت محتوا، ساختار فنی، سرعت، لینک‌های داخلی و اعتبار هم وابسته است.",
            faq_q4: "می‌توانم آموزش اختصاصی یا پروژه‌محور بگیرم؟",
            faq_a4: "بله؛ آموزش و منتورینگ را می‌توان بر اساس سطح، هدف و پروژه‌ای که می‌خواهید بسازید طراحی کرد.",
            faq_q5: "دعوت‌نامه آنلاین و لینک اختصاصی هم می‌سازید؟",
            faq_a5: "بله؛ از دعوت‌نامه و صفحه RSVP تا مینی‌سایت، لینک هوشمند و صفحه معرفی اختصاصی قابل سفارش است.",
            faq_q6: "چطور قیمت و زمان پروژه مشخص می‌شود؟",
            faq_a6: "بعد از دریافت بریف و بررسی محدوده، پیچیدگی، اولویت و زمان‌بندی، برآورد جداگانه ارائه می‌شود؛ قیمت ثابت بدون شناخت نیاز اعلام نمی‌کنیم."
        });
        Object.assign(i18n.en, {
            brand_name: "RZA",
            nav_services: "Services",
            nav_work: "Projects",
            nav_academy: "Academy",
            nav_pulse: "Digital Pulse",
            nav_store: "Store",
            btn_book_reel: "Start a Project",
            hero_region: "DIGITAL STUDIO / ENGINEERING + CREATIVE + GROWTH",
            hero_html: `<span class="text-limeNeon block sm:inline">IDEA TO DIGITAL PRODUCT</span> <span class="text-parchment">BUILD IT. MAKE IT SEEN. GROW IT.</span>`,
            hero_desc: "RZA is a multidisciplinary digital studio—from software engineering and product development to visual identity, video editing, SEO, education, and digital products. One agile team to build, improve, and grow ideas.",
            bento1_tag: "RZA DIGITAL STUDIO",
            bento1_title: "Software & Web App Development",
            bento1_sub: "From architecture to launch and maintenance",
            bento2_badge: "SEO / CONTENT / ORGANIC GROWTH",
            stat_delivered: "Active projects in development:",
            stat_avg_hook: "Service delivery model:",
            bento2_desc: "Digital growth through useful content, sound technical foundations, strong user experience, and audience insight—not vanity metrics or visual effects alone.",
            bento2_cta: "Discuss Growth",
            bento2_arrow: "→",
            bento3_title: "Visual Identity & Video",
            bento3_sub: "Brand Identity • Reels • Motion",
            bento3_cta: "Explore Tools & Resources",
            bento4_badge: "CUSTOM DIGITAL PRODUCTS",
            bento4_title: "Invitations, Microsites & Smart Links",
            bento4_off: "IDEA TO LAUNCH",
            bento4_cta: "Order a Digital Product",
            journey_title: "12 Steps to a Memorable Reel",
            journey_desc: "This interactive map presents our short-form video production workflow—from the opening hook to storytelling, pacing, editing, and final delivery.",
            box2_tag: "CREATOR TOOLKITS",
            box2_title: "SPARK • Creative Ignition",
            box2_desc: "Tools and techniques for rhythm, sound, transitions, and polished short-form content.",
            box3_tag: "DIGITAL PRODUCTS & ACCESS",
            box3_title: "LUMA • Digital Companion",
            box3_desc: "From gift cards and subscriptions to custom digital products and access.",
            store_prefix: "THE",
            store_tools: "DIGITAL TOOLS & PACKS",
            store_and: "&",
            store_gifts: "ACCESS",
            tab_all: "All Products (11)",
            tab_projectpacks: "🧩 Project & Learning Packs",
            tab_tools: "🎬 Editing Tools & Packs",
            tab_gifts: "🎁 Gift Cards & Subscriptions",
            footer_title: "RZA | Digital Studio",
            footer_sub: "Software • Visual Identity • Content • SEO • Education • Digital Products",
            footer_support: "For collaboration and orders, submit a project brief.",
            footer_instant: "IDEAS INTO DIGITAL PRODUCTS",
            modal_title: "Scope a Project with RZA",
            modal_intro: "Tell us briefly what you need.",
            modal_brand_label: "Business / project name",
            modal_style_label: "What do you need?",
            modal_count_label: "Scope or timeline",
            modal_brief_label: "Tell us about the challenge or idea",
            modal_contact_label: "How can we reach you?",
            modal_notice: "Your contact details are used only to follow up on this request.",
            modal_submit: "Submit Project Brief →",
            modal_styles: ["Software / website development", "Bug fixing, upgrades & maintenance", "Video editing, Reels & content", "Visual identity & brand design", "SEO, content & organic growth", "Invitation, microsite & digital product", "Training, workshop & mentoring", "Digital news & trend coverage"],
            modal_counts: ["Consultation / initial review", "Small / single-stage project", "Medium / multi-part project", "Full project / long-term collaboration"],
            toast_order_sent: "The brief was validated in this demo. Connect the form to a backend or CRM to receive real submissions.",
            cart_empty_sub: "Add creator packs, digital tools, or gift cards to your cart.",
            services_kicker: "RZA / CAPABILITIES / 001",
            services_title: "One digital team—from code to visibility",
            services_desc: "Instead of juggling multiple vendors, move through building, design, publishing, and growth with one agile team and clear expertise in each discipline.",
            service_dev_title: "Software & Product Development",
            service_dev_desc: "Websites, stores, web apps, dashboards, APIs, and workflow automation tailored to real business processes.",
            service_maint_title: "Bug Fixing, Upgrades & Maintenance",
            service_maint_desc: "Debug existing code, refactor, improve performance, finish unfinished features, and maintain systems already in use.",
            service_brand_title: "Visual Identity & Brand Design",
            service_brand_desc: "Visual direction, graphic systems, social content, covers, templates, and consistent brand components.",
            service_video_title: "Reels Editing & Content Production",
            service_video_desc: "Short-form editing, motion, subtitles, sound design, and content crafted to introduce products and grow media channels.",
            service_seo_title: "SEO, Content & Organic Growth",
            service_seo_desc: "Search research, page architecture, technical SEO, useful content, internal links, speed, and conversion journeys.",
            service_product_title: "Digital Products & Experiences",
            service_product_desc: "Online invitations, smart links, microsites, landing pages, forms, and custom interactive experiences.",
            service_cta: "Discuss a project →",
            team_engineering_title: "Engineering & Product Development",
            team_engineering_desc: "Programming, architecture, backend and frontend, integrations, bug fixing, and maintenance.",
            team_creative_title: "Creative, Editing & Visual Identity",
            team_creative_desc: "Video editing, Reels production, visual storytelling, brand identity, graphics, and motion.",
            work_kicker: "SELECTED BUILDS / LIVE SYSTEMS",
            work_title: "We don't just talk. We build products.",
            work_desc: "10 projects are in our repositories and development or production environments. We clarify relevant examples, scope, and delivery steps for each request.",
            work_stat_title: "Projects in development and operation",
            work_stat_desc: "From stores and management systems to web apps, customer experiences, and custom tools.",
            work_web_title: "Web Apps & Custom Dashboards",
            work_web_desc: "We turn complex processes into clear, manageable, and extensible digital experiences.",
            work_shop_title: "Commerce & Order Systems",
            work_shop_desc: "From catalogs and carts to order workflows, content management, and customer experience.",
            work_ops_title: "Automation & Business Tools",
            work_ops_desc: "Service integrations, internal dashboards, and less repetitive work through defined workflows.",
            work_media_title: "Campaigns & Brand Experiences",
            work_media_desc: "Visual identity, video, landing pages, and content combined into a consistent message.",
            work_note: "Case studies should use real details, verifiable outcomes, and permission to publish—not invented logos or metrics.",
            work_cta: "Request a relevant example",
            store_custom_title: "Ready-made or custom digital product?",
            store_custom_desc: "Shop available packs and access codes, or request a custom invitation, smart link, microsite, or digital package.",
            store_custom_cta: "Order a custom product",
            pulse_kicker: "RZA / DIGITAL PULSE / FAST RESPONSE",
            pulse_title: "When digital moves, we tell the story.",
            pulse_desc: "From AI tool updates and platform changes to design, development, and creator trends—we monitor, verify sources, and quickly turn topics into clear videos or content.",
            pulse_ai_title: "AI & Emerging Tools",
            pulse_ai_desc: "What launched? Why does it matter? How can people actually use it?",
            pulse_platform_title: "Platform & Algorithm Updates",
            pulse_platform_desc: "We verify updates from reliable sources and explain their practical impact.",
            pulse_creator_title: "Content & Design Trends",
            pulse_creator_desc: "We don't just repost trends; we turn them into concepts, scripts, and creative execution.",
            pulse_trust: "Our rule: speed with verification—not hype without sources.",
            pulse_cta: "Suggest a topic or request coverage",
            academy_kicker: "RZA ACADEMY / LEARN BY BUILDING",
            academy_title: "We don't only do the work. We teach it.",
            academy_desc: "Learning is built around real project experience and practical outcomes—from focused lessons and workshops to mentoring.",
            academy_dev_title: "Programming & Product Building",
            academy_dev_desc: "From architecture and backend to frontend integration, deployment, and maintaining a real project.",
            academy_media_title: "Editing, Motion & Content",
            academy_media_desc: "Reels, visual storytelling, fast editing, sound design, and professional exports.",
            academy_growth_title: "SEO, Content & Digital Growth",
            academy_growth_desc: "Topic research, page structure, useful content, technical SEO, and user journey analysis.",
            academy_cta: "Ask about training / mentoring →",
            tools_kicker: "RZA TOOLBOX / FREE UTILITIES",
            tools_title: "Small tools for real work.",
            tools_desc: "Try lightweight free utilities here. More tools will be added to the RZA lab over time.",
            tool_seo_title: "SEO Page Readiness Checklist",
            tool_seo_desc: "Review the basics before publishing. This checklist is not a full SEO audit.",
            tool_seo_1: "Clear title matching search intent",
            tool_seo_2: "Meta description and readable URL",
            tool_seo_3: "Complete content that answers the user's need",
            tool_seo_4: "Internal links and proper heading structure",
            tool_seo_5: "Mobile layout, speed, and accessibility",
            tool_progress: "CHECKLIST PROGRESS",
            tool_hook_title: "Video Hook Idea Lab",
            tool_hook_desc: "Enter a video topic to generate a few possible opening lines.",
            tool_hook_label: "Video or product topic",
            tool_hook_button: "Generate ideas",
            tool_hook_empty: "Your ideas will appear here.",
            faq_kicker: "GOOD QUESTIONS / CLEAR ANSWERS",
            faq_title: "A few things to know before we start.",
            faq_q1: "Do you only edit videos and design visuals?",
            faq_a1: "No. We cover software development, web design, bug fixing, visual identity, editing, SEO, content, education, and digital products.",
            faq_q2: "Can you work on an existing codebase?",
            faq_a2: "Yes. We review the current code and requirements, then define the scope for bug fixing, feature completion, optimization, or maintenance.",
            faq_q3: "Does SEO improve only when people stay longer on a page?",
            faq_a3: "No. Engagement may reflect a useful experience, but SEO also depends on search intent, content quality, technical structure, speed, internal links, and authority.",
            faq_q4: "Can I request custom or project-based training?",
            faq_a4: "Yes. Training and mentoring can be designed around your current level, goals, and the project you want to build.",
            faq_q5: "Can you create online invitations and custom links?",
            faq_a5: "Yes. We can build invitations, RSVP pages, microsites, smart links, and custom profile pages.",
            faq_q6: "How do you estimate price and timeline?",
            faq_a6: "After reviewing the brief, scope, complexity, priority, and timeline, we provide a project-specific estimate rather than guessing a flat price."
        });


        Object.assign(i18n.fa, {
            nav_journey: "نقشه ریلز",
            nav_cards: "کارت‌های لینکی",
            journey_kicker: "THE HERO'S JOURNEY // 12-STEP REEL MAP",
            store_kicker: "DIGITAL PRODUCTS // TOOLS // ACCESS",
            store_desc: "پریست، افکت صوتی، گیفت‌کارت و پکیج پروژه؛ انتخاب کن، به سبد اضافه کن و تحویل بگیر.",
            cards_kicker: "RZA / LINK CARDS / LIVE DEMO",
            cards_title: "کارت‌های لینکی؛ از نامه‌ی آشتی تا دعوت‌نامه‌ی عروسی",
            cards_desc: "اسم‌ها را عوض کن و کارت را همان‌جا ببین. هر کارت یک لینک اختصاصی دارد و جواب طرف مقابل به فرستنده می‌رسد.",
            cards_cta: "سفارش کارت اختصاصی ←"
        });
        Object.assign(i18n.en, {
            nav_journey: "Reel Map",
            nav_cards: "Link Cards",
            journey_kicker: "THE HERO'S JOURNEY // 12-STEP REEL MAP",
            store_kicker: "DIGITAL PRODUCTS // TOOLS // ACCESS",
            store_desc: "Presets, sound effects, gift cards and project packs. Pick, add to cart, and get instant delivery.",
            cards_kicker: "RZA / LINK CARDS / LIVE DEMO",
            cards_title: "Link cards, from an apology letter to a wedding invite",
            cards_desc: "Change the names and watch the card update. Every card gets its own link, and the reply goes back to the sender.",
            cards_cta: "Order a custom card ←"
        });

        const journeySteps = [
            {
                id: 1,
                fa: {
                    shortTitle: "دنیای عادی",
                    title: "۱. دنیای عادی (The Ordinary World)",
                    badge: "مرحله ۱ از ۱۲ • شروع ماجرا",
                    code: "01 // ORDINARY WORLD",
                    desc: "مخاطب در فضای آرام و روزمره اینستاگرام در حال اسکرول است. در این مرحله محیط امن و آشنای موضوع را در ۱ ثانیه اول ترسیم می‌کنیم تا ارتباط اولیه شکل بگیرد.",
                    tech: "Establishing Shot + Clean Audio",
                    preset: "پک لوت‌های سینمایی سایبر و رترو"
                },
                en: {
                    shortTitle: "Ordinary World",
                    title: "1. The Ordinary World",
                    badge: "Step 1 of 12 • Opening Frame",
                    code: "01 // ORDINARY WORLD",
                    desc: "Viewers are scrolling through familiar feeds. We establish a clear context in the first second so the audience immediately locks in.",
                    tech: "Establishing Shot + Clean Audio",
                    preset: "Cyber & Retro Color LUT Pack"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#d6cfb8"/>
                        <path d="M0 95 Q80 80 160 95 V140 H0 Z" fill="#5c6b54"/>
                        <polygon points="112,92 118,48 128,48 134,92" fill="#3f3a34"/>
                        <line x1="123" y1="52" x2="100" y2="32" stroke="#292524" stroke-width="3"/>
                        <line x1="123" y1="52" x2="146" y2="72" stroke="#292524" stroke-width="3"/>
                        <line x1="123" y1="52" x2="143" y2="32" stroke="#292524" stroke-width="3"/>
                        <line x1="123" y1="52" x2="103" y2="72" stroke="#292524" stroke-width="3"/>
                        <rect x="76" y="86" width="8" height="22" fill="#111"/>
                        <circle cx="80" cy="80" r="6" fill="#111"/>
                      </svg>`
            },
            {
                id: 2,
                fa: {
                    shortTitle: "دعوت به ماجرا",
                    title: "۲. دعوت به ماجراجویی (Call to Adventure)",
                    badge: "مرحله ۲ از ۱۲ • قلاب اصلی",
                    code: "02 // CALL TO ADVENTURE",
                    desc: "ورود ناگهانی چالش یا سؤال اصلی ریلز! با یک زوم سریع (Punch-in) و افکت صوتی ضربه‌ای، سایه‌ای بزرگ از کنجکاوی در ذهن مخاطب ایجاد می‌کنیم.",
                    tech: "Punch-in Zoom + Bass Hit",
                    preset: "بانک افکت صوتی کوبنده"
                },
                en: {
                    shortTitle: "Call to Adventure",
                    title: "2. Call to Adventure (The Hook)",
                    badge: "Step 2 of 12 • Scroll Stopper",
                    code: "02 // CALL TO ADVENTURE",
                    desc: "Introduce the central tension or bold question with a crisp punch-in cut and low-end impact to stop the thumb immediately.",
                    tech: "Punch-in Zoom + Bass Hit",
                    preset: "Hard-Hitting SFX Arsenal"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#2b423a"/>
                        <polygon points="15,135 28,40 42,135" fill="#16241f"/>
                        <polygon points="118,135 132,35 148,135" fill="#16241f"/>
                        <path d="M68 125 L74 52 Q90 38 106 52 L112 125 Z" fill="#1b2b26"/>
                        <circle cx="86" cy="54" r="2.5" fill="#f4efe6"/>
                        <circle cx="96" cy="54" r="2.5" fill="#f4efe6"/>
                        <rect x="62" y="102" width="7" height="18" fill="#12140f"/>
                        <circle cx="65.5" cy="97" r="4.5" fill="#12140f"/>
                      </svg>`
            },
            {
                id: 3,
                fa: {
                    shortTitle: "تردید و قلاب دوم",
                    title: "۳. امتناع اولیه و قلاب دوم (Refusal)",
                    badge: "مرحله ۳ از ۱۲ • نگه داشتن بیننده",
                    code: "03 // REFUSAL OF CALL",
                    desc: "در ثانیه ۴ تا ۶ که مخاطب قصد رد کردن ویدیو را دارد، با یک پیچش داستانی (Plot Twist) یا تغییر زاویه دوربین، تردید او را به اشتیاق تبدیل می‌کنیم.",
                    tech: "J-Cut + Angle Switch",
                    preset: "مگاپک هیولای تدوین V4"
                },
                en: {
                    shortTitle: "Refusal / Re-Hook",
                    title: "3. Refusal of the Call (Re-Hook)",
                    badge: "Step 3 of 12 • Retention Spike",
                    code: "03 // REFUSAL OF CALL",
                    desc: "Right around second 4–6 when drop-off happens, trigger a camera angle shift or audio J-cut to pull attention back in.",
                    tech: "J-Cut + Angle Switch",
                    preset: "Editing Monster MegaPack V4"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#465952"/>
                        <path d="M0 70 H65 V140 H0 Z" fill="#1f2926"/>
                        <path d="M65 85 Q110 75 160 90 V105 Q110 90 65 100 Z" fill="#2d3b36"/>
                        <rect x="46" y="50" width="7" height="20" fill="#12140f"/>
                        <circle cx="49.5" cy="45" r="4.5" fill="#12140f"/>
                      </svg>`
            },
            {
                id: 4,
                fa: {
                    shortTitle: "ملاقات با راهنما",
                    title: "۴. ملاقات با راهنما (Meeting the Mentor)",
                    badge: "مرحله ۴ از ۱۲ • ارائه راه‌حل",
                    code: "04 // MEETING MENTOR",
                    desc: "در این نقطه، راه‌حل کلیدی، ترفند آموزشی یا محصول شما با نورپردازی و زیرنویس‌های متحرک درخشان (مثل فانوس راهنما در تاریکی) معرفی می‌شود.",
                    tech: "Kinetic Typography + Glow",
                    preset: "پک زیرنویس و موشن فارسی"
                },
                en: {
                    shortTitle: "Meeting the Mentor",
                    title: "4. Meeting the Mentor",
                    badge: "Step 4 of 12 • Insight Reveal",
                    code: "04 // MEETING MENTOR",
                    desc: "Highlight the key framework, secret tip, or tool with crisp kinetic titles and subtle glow—like a lantern guiding through fog.",
                    tech: "Kinetic Typography + Glow",
                    preset: "Kinetic Titles & Motion Pack"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#212b27"/>
                        <path d="M92 125 L100 55 Q112 42 124 55 L132 125 Z" fill="#111715"/>
                        <circle cx="112" cy="56" r="10" fill="#12140f"/>
                        <circle cx="109" cy="56" r="2" fill="#c8f526"/>
                        <circle cx="115" cy="56" r="2" fill="#c8f526"/>
                        <circle cx="88" cy="76" r="14" fill="#facc15" opacity="0.25"/>
                        <rect x="84" y="70" width="8" height="12" rx="2" fill="#facc15"/>
                        <rect x="52" y="96" width="7" height="22" fill="#12140f"/>
                        <circle cx="55.5" cy="91" r="4.5" fill="#12140f"/>
                      </svg>`
            },
            {
                id: 5,
                fa: {
                    shortTitle: "گذر از آستانه",
                    title: "۵. گذر از آستانه (Crossing Threshold)",
                    badge: "مرحله ۵ از ۱۲ • ورود به عمق محتوا",
                    code: "05 // CROSSING THRESHOLD",
                    desc: "استفاده از یک ترنزیشن دروازه‌ای (Masking / Whip Pan) که بیننده را از مقدمه به قلب ماجرا پرتاب می‌کند.",
                    tech: "Speed Ramp + Mask Transition",
                    preset: "مگاپک هیولای تدوین V4"
                },
                en: {
                    shortTitle: "Crossing Threshold",
                    title: "5. Crossing the Threshold",
                    badge: "Step 5 of 12 • Deep Dive",
                    code: "05 // CROSSING THRESHOLD",
                    desc: "Use a seamless speed-ramped mask or whip transition to carry the viewer straight into the core demonstration.",
                    tech: "Speed Ramp + Mask Transition",
                    preset: "Editing Monster MegaPack V4"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#181f1d"/>
                        <rect x="64" y="25" width="32" height="90" fill="#e5dec9"/>
                        <polygon points="64,115 96,115 115,135 45,135" fill="#e5dec9" opacity="0.35"/>
                        <rect x="76" y="92" width="7" height="22" fill="#12140f"/>
                        <circle cx="79.5" cy="87" r="4.5" fill="#12140f"/>
                      </svg>`
            },
            {
                id: 6,
                fa: {
                    shortTitle: "آزمون‌ها و ریتم",
                    title: "۶. آزمون‌ها و ریتم سریع (Tests & Allies)",
                    badge: "مرحله ۶ از ۱۲ • حفظ ضربان",
                    code: "06 // TESTS & ALLIES",
                    desc: "توالی سریع فوتیج‌های کمکی (B-Roll)، افکت‌های صوتی کلیک و خش‌خش که اجازه نمی‌دهد حتی یک ثانیه از ریتم ویدیو بیفتد.",
                    tech: "3-Layer SFX + B-Roll Cuts",
                    preset: "بانک افکت صوتی کوبنده"
                },
                en: {
                    shortTitle: "Tests & Allies",
                    title: "6. Tests, Allies & Pacing",
                    badge: "Step 6 of 12 • Rhythm Lock",
                    code: "06 // TESTS & ALLIES",
                    desc: "Layer B-roll visuals with crisp micro-SFX (clicks, whooshes, textures) to keep pacing tight with zero dead air.",
                    tech: "3-Layer SFX + B-Roll Cuts",
                    preset: "Hard-Hitting SFX Arsenal"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#23363b"/>
                        <polygon points="10,130 50,55 90,130" fill="#162326"/>
                        <polygon points="75,130 115,45 155,130" fill="#1a292d"/>
                        <circle cx="80" cy="40" r="14" fill="#729671" opacity="0.4"/>
                        <rect x="65" y="95" width="6" height="18" fill="#12140f"/>
                        <rect x="92" y="90" width="6" height="20" fill="#12140f"/>
                      </svg>`
            },
            {
                id: 7,
                fa: {
                    shortTitle: "نزدیک شدن به اوج",
                    title: "۷. نزدیک شدن به غارِ اوج (Inmost Cave)",
                    badge: "مرحله ۷ از ۱۲ • تعلیق قبل از نتیجه",
                    code: "07 // INMOST CAVE",
                    desc: "کاهش ناگهانی موزیک (Music Drop) و بالا بردن صدای رایزِر (Riser) درست قبل از نمایش نتیجه نهایی یا بخش هیجان‌انگیز ویدیو.",
                    tech: "Audio Riser + Tension Build",
                    preset: "بانک افکت صوتی کوبنده"
                },
                en: {
                    shortTitle: "Inmost Cave",
                    title: "7. Approach to the Inmost Cave",
                    badge: "Step 7 of 12 • Tension Build",
                    code: "07 // INMOST CAVE",
                    desc: "Duck background music and build a rising tension sweep right before unveiling the climax or big transformation.",
                    tech: "Audio Riser + Tension Build",
                    preset: "Hard-Hitting SFX Arsenal"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#1c282b"/>
                        <path d="M0 20 Q80 55 160 20 V140 H0 Z" fill="#11181a"/>
                        <ellipse cx="80" cy="95" rx="45" ry="30" fill="#2c3e42"/>
                        <rect x="76" y="96" width="7" height="20" fill="#12140f"/>
                        <circle cx="79.5" cy="91" r="4.5" fill="#12140f"/>
                      </svg>`
            },
            {
                id: 8,
                fa: {
                    shortTitle: "نبرد اوج (The Ordeal)",
                    title: "۸. نبرد اوج و غافلگیری (The Ordeal)",
                    badge: "مرحله ۸ از ۱۲ • نقطه انفجار ریلز",
                    code: "08 // THE ORDEAL",
                    desc: "اوج هیجان ریلز! ترکیب جلوه‌های بصری آتشین، لرزش دوربین (Camera Shake) و کات‌های ضرب‌آهنگ‌دار که مخاطب را وادار به لایک و ذخیره می‌کند.",
                    tech: "Camera Shake + Impact Flash",
                    preset: "مگاپک هیولای تدوین V4"
                },
                en: {
                    shortTitle: "The Ordeal",
                    title: "8. The Ordeal (Climax)",
                    badge: "Step 8 of 12 • Peak Payoff",
                    code: "08 // THE ORDEAL",
                    desc: "Deliver the peak moment with crisp impact flashes, controlled camera shake, and rhythmic cuts that trigger saves & shares.",
                    tech: "Camera Shake + Impact Flash",
                    preset: "Editing Monster MegaPack V4"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#591c14"/>
                        <path d="M35 90 Q45 30 95 35 Q115 55 95 75 Q75 65 65 85 Z" fill="#1f0906"/>
                        <polygon points="82,48 92,52 84,56" fill="#ff5e1a"/>
                        <path d="M78 65 L95 72 L80 76 Z" fill="#facc15"/>
                        <rect x="96" y="96" width="7" height="22" fill="#12140f"/>
                        <line x1="94" y1="102" x2="82" y2="90" stroke="#facc15" stroke-width="2.5"/>
                      </svg>`
            },
            {
                id: 9,
                fa: {
                    shortTitle: "پاداش و شمشیر نور",
                    title: "۹. به دست آوردن پاداش (Seizing the Sword)",
                    badge: "مرحله ۹ از ۱۲ • نمایش نتیجه درخشان",
                    code: "09 // THE REWARD",
                    desc: "نمایش نتیجه نهایی قبل و بعد (Before/After) با اصلاح رنگ طلایی و درخشان که ارزش کار یا آموزش شما را به رخ می‌کشد.",
                    tech: "Golden LUT + Before/After Wipe",
                    preset: "پک لوت‌های رنگی سایبر و رترو"
                },
                en: {
                    shortTitle: "Seizing the Sword",
                    title: "9. Reward (Seizing the Sword)",
                    badge: "Step 9 of 12 • Final Result",
                    code: "09 // THE REWARD",
                    desc: "Reveal the polished final result or before/after comparison with rich color grading that proves value at a glance.",
                    tech: "Golden LUT + Before/After Wipe",
                    preset: "Cyber & Retro Color LUT Pack"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#8f6d29"/>
                        <circle cx="80" cy="65" r="45" fill="#facc15" opacity="0.35"/>
                        <rect x="76" y="88" width="8" height="24" fill="#111"/>
                        <circle cx="80" cy="83" r="5" fill="#111"/>
                        <line x1="80" y1="80" x2="80" y2="34" stroke="#fff" stroke-width="4" stroke-linecap="round"/>
                        <line x1="72" y1="68" x2="88" y2="68" stroke="#facc15" stroke-width="3"/>
                      </svg>`
            },
            {
                id: 10,
                fa: {
                    shortTitle: "مسیر جمع‌بندی",
                    title: "۱۰. جاده بازگشت (The Road Back)",
                    badge: "مرحله ۱۰ از ۱۲ • نتیجه‌گیری سریع",
                    code: "10 // THE ROAD BACK",
                    desc: "جمع‌بندی سریع نکات در ۲ ثانیه بدون کش دادن ویدیو تا نرخ تکمیل تماشای ویدیو (Completion Rate) بالای ۱۰۰ درصد بماند.",
                    tech: "Fast Montage Recap",
                    preset: "پک زیرنویس و موشن فارسی"
                },
                en: {
                    shortTitle: "The Road Back",
                    title: "10. The Road Back",
                    badge: "Step 10 of 12 • Quick Wrap",
                    code: "10 // THE ROAD BACK",
                    desc: "Wrap up the takeaway briskly without dragging out the ending so average watch time stays high.",
                    tech: "Fast Montage Recap",
                    preset: "Kinetic Titles & Motion Pack"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#465754"/>
                        <path d="M0 95 Q80 115 160 85 V140 H0 Z" fill="#1f2927"/>
                        <rect x="65" y="78" width="7" height="20" fill="#12140f"/>
                        <circle cx="68.5" cy="73" r="4.5" fill="#12140f"/>
                      </svg>`
            },
            {
                id: 11,
                fa: {
                    shortTitle: "حلقه بی‌پایان (Loop)",
                    title: "۱۱. رستاخیز و حلقه بی‌پایان (Infinite Loop)",
                    badge: "مرحله ۱۱ از ۱۲ • دوبرابر کردن ویو",
                    code: "11 // RESURRECTION LOOP",
                    desc: "اتصال هوشمندانه جمله آخر ویدیو به کلمه اول؛ طوری که بیننده متوجه تمام شدن ریلز نشود و ویدیو دوباره از نو پخش شود.",
                    tech: "Seamless Audio Loop",
                    preset: "مگاپک هیولای تدوین V4"
                },
                en: {
                    shortTitle: "Infinite Loop",
                    title: "11. Resurrection & Seamless Loop",
                    badge: "Step 11 of 12 • Replay Multiplier",
                    code: "11 // RESURRECTION LOOP",
                    desc: "Connect the final sentence smoothly back into the opening phrase to earn natural replays and boost reach.",
                    tech: "Seamless Audio Loop",
                    preset: "Editing Monster MegaPack V4"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#233033"/>
                        <path d="M20 110 Q60 70 100 105 T160 95 V140 H0 Z" fill="#11191b"/>
                        <path d="M55 55 C55 40, 75 40, 80 55 C85 70, 105 70, 105 55 C105 40, 85 40, 80 55 C75 70, 55 70, 55 55 Z" stroke="#c8f526" stroke-width="4" fill="none"/>
                      </svg>`
            },
            {
                id: 12,
                fa: {
                    shortTitle: "بازگشت با اکسیر",
                    title: "۱۲. بازگشت با اکسیر وایرال (Return with Elixir)",
                    badge: "مرحله ۱۲ از ۱۲ • دعوت به اقدام (CTA)",
                    code: "12 // RETURN WITH ELIXIR",
                    desc: "کال‌تو‌اکشن (CTA) هوشمندانه و خروجی گرفتن با بالاترین بیت‌ریت و کاور اختصاصی برای فتح اکسپلور.",
                    tech: "60FPS Export + Viral Cover",
                    preset: "پک لوت‌های رنگی سایبر و رترو"
                },
                en: {
                    shortTitle: "Return with Elixir",
                    title: "12. Return with the Elixir (CTA)",
                    badge: "Step 12 of 12 • Action & Export",
                    code: "12 // RETURN WITH ELIXIR",
                    desc: "Pair a clean call-to-action with high-bitrate export settings and a custom cover frame built for feed discovery.",
                    tech: "60FPS Export + Viral Cover",
                    preset: "Cyber & Retro Color LUT Pack"
                },
                svg: `<svg class="w-40 h-36" viewBox="0 0 160 140" fill="none">
                        <rect width="160" height="140" rx="14" fill="#c99e49"/>
                        <rect x="92" y="52" width="36" height="45" fill="#6e521e"/>
                        <polygon points="90,52 100,34 110,52" fill="#6e521e"/>
                        <polygon points="112,52 122,30 132,52" fill="#6e521e"/>
                        <path d="M0 95 H160 V140 H0 Z" fill="#3d2e12"/>
                        <rect x="44" y="75" width="7" height="20" fill="#12140f"/>
                        <circle cx="47.5" cy="70" r="4.5" fill="#12140f"/>
                      </svg>`
            }
        ];

        // ۲. داده‌های محصولات فروشگاه به صورت دوزبانه (قیمت تومان برای فارسی و دلار برای انگلیسی)
        const products = [
            {
                id: 'megapack-v4',
                category: 'tools',
                imageKey: 'chomp',
                priceFa: 890000,
                priceEn: 29,
                accent: '#c8f526',
                code: 'TOOL-01',
                fa: { title: 'مگاپک هیولای تدوین V4', subtitle: '۴۵۰ SFX + ۸۰ LUT + ترنزیشن', badge: 'پرفروش‌ترین' },
                en: { title: 'Editing Monster MegaPack V4', subtitle: '450 SFX + 80 LUTs + Transitions', badge: 'BEST SELLER' },
            },
            {
                id: 'sfx-armory',
                category: 'tools',
                imageKey: 'spark',
                priceFa: 390000,
                priceEn: 14,
                accent: '#ff5e1a',
                code: 'TOOL-02',
                fa: { title: 'بانک افکت صوتی کوبنده', subtitle: '۳۰۰ صدای Whoosh, Hit, Riser', badge: 'موجود / IN STOCK' },
                en: { title: 'Hard-Hitting SFX Arsenal', subtitle: '300 Whooshes, Hits & Risers', badge: 'IN STOCK' },
            },
            {
                id: 'cinema-luts',
                category: 'tools',
                imageKey: 'luma',
                priceFa: 450000,
                priceEn: 16,
                accent: '#e0a15e',
                code: 'TOOL-03',
                fa: { title: 'پک لوت‌های رنگی سایبر و رترو', subtitle: '۵۵ پریست رنگ پریمیر و کپ‌کات', badge: 'موجود / IN STOCK' },
                en: { title: 'Cyber & Retro Color LUT Pack', subtitle: '55 Premiere & CapCut LUTs', badge: 'IN STOCK' },
            },
            {
                id: 'motion-titles',
                category: 'tools',
                imageKey: 'bronto',
                priceFa: 520000,
                priceEn: 19,
                accent: '#729671',
                code: 'TOOL-04',
                fa: { title: 'پک زیرنویس و موشن فارسی', subtitle: '۴۰ قالب آماده Premiere & AE', badge: 'جدید ۲۰۲۶' },
                en: { title: 'Kinetic Titles & Motion Pack', subtitle: '40 Premiere & After Effects Templates', badge: 'NEW 2026' },
            },
            {
                id: 'web-project-package',
                category: 'projectpacks',
                imageKey: 'chomp',
                requestOnly: true,
                requestServiceIndex: 0,
                accent: '#c8f526',
                code: 'RZA-WEB-01',
                fa: { title: 'پکیج طراحی و توسعه وب‌سایت', subtitle: 'تحلیل نیاز • طراحی • توسعه • راه‌اندازی', badge: 'سفارش اختصاصی', actionLabel: 'دریافت برآورد پروژه' },
                en: { title: 'Website Design & Development', subtitle: 'Discovery • Design • Build • Launch', badge: 'CUSTOM ORDER', actionLabel: 'Request a project quote' },
            },
            {
                id: 'digital-experience-package',
                category: 'projectpacks',
                imageKey: 'luma',
                requestOnly: true,
                requestServiceIndex: 5,
                accent: '#e0a15e',
                code: 'RZA-DIG-02',
                fa: { title: 'پکیج دعوت‌نامه و تجربه دیجیتال', subtitle: 'دعوت‌نامه آنلاین • RSVP • مینی‌سایت • لینک اختصاصی', badge: 'سفارشی‌سازی', actionLabel: 'سفارش تجربه دیجیتال' },
                en: { title: 'Digital Invitation & Experience', subtitle: 'Online invite • RSVP • Microsite • Smart link', badge: 'CUSTOMIZABLE', actionLabel: 'Order a digital experience' },
            },
            {
                id: 'project-learning-package',
                category: 'projectpacks',
                imageKey: 'spark',
                requestOnly: true,
                requestServiceIndex: 6,
                accent: '#ff5e1a',
                code: 'RZA-EDU-03',
                fa: { title: 'پکیج آموزش و منتورینگ پروژه‌محور', subtitle: 'مسیر یادگیری • تمرین واقعی • بازبینی و راهنمایی', badge: 'آموزش اختصاصی', actionLabel: 'درخواست برنامه آموزشی' },
                en: { title: 'Project-Based Training & Mentoring', subtitle: 'Learning path • Real practice • Review & guidance', badge: 'CUSTOM TRAINING', actionLabel: 'Request a learning plan' },
            },
            {
                id: 'gc-apple',
                category: 'giftcards',
                priceFa: 740000,
                priceEn: 10,
                accent: '#c4c4c4',
                code: 'GIFT-APL',
                fa: { title: 'گیفت‌کارت اپل (Apple US)', subtitle: 'شارژ اپ‌استور و خرید کپ‌کات پرو', badge: 'تحویل آنی کد', amountLabel: '۱۰ دلاری آمریکا' },
                en: { title: 'Apple Gift Card (US)', subtitle: 'App Store credit & CapCut Pro', badge: 'INSTANT CODE', amountLabel: '$10 USD' },
                svg: `<svg class="w-32 h-32 mx-auto" viewBox="0 0 120 120" fill="none">
                        <rect x="18" y="30" width="84" height="58" rx="12" fill="#18181b" stroke="#111" stroke-width="3.5"/>
                        <circle cx="60" cy="61" r="15" fill="#f4efe6"/>
                        <path d="M60 44 C62 38, 68 36, 70 36 C70 41, 65 45, 60 44 Z" fill="#c8f526"/>
                        <text x="26" y="45" fill="#c8f526" font-family="monospace" font-weight="bold" font-size="10">$10 US</text>
                      </svg>`
            },
            {
                id: 'gc-adobe',
                category: 'giftcards',
                priceFa: 1150000,
                priceEn: 18,
                accent: '#c45d4f',
                code: 'GIFT-ADB',
                fa: { title: 'اشتراک اورجینال Adobe CC', subtitle: 'پریمیر، افتر افکت و فتوشاپ (۱ ماهه)', badge: 'تحویل آنی', amountLabel: 'فعال‌سازی روی ایمیل' },
                en: { title: 'Adobe Creative Cloud (1-Mo)', subtitle: 'Premiere, After Effects & Photoshop', badge: 'INSTANT KEY', amountLabel: 'Direct Activation' },
                svg: `<svg class="w-32 h-32 mx-auto" viewBox="0 0 120 120" fill="none">
                        <rect x="22" y="26" width="76" height="68" rx="14" fill="#c45d4f" stroke="#111" stroke-width="3.5"/>
                        <polygon points="60,40 82,82 68,82 60,64 52,82 38,82" fill="#f4efe6"/>
                      </svg>`
            },
            {
                id: 'gc-steam',
                category: 'giftcards',
                priceFa: 1420000,
                priceEn: 20,
                accent: '#729671',
                code: 'GIFT-STM',
                fa: { title: 'گیفت‌کارت استیم والت (Steam)', subtitle: 'شارژ آنی حساب استیم ریجن آمریکا', badge: 'تحویل آنی کد', amountLabel: '۲۰ دلاری گلوبال' },
                en: { title: 'Steam Wallet Gift Card', subtitle: 'Instant US / Global account top-up', badge: 'INSTANT CODE', amountLabel: '$20 USD' },
                svg: `<svg class="w-32 h-32 mx-auto" viewBox="0 0 120 120" fill="none">
                        <rect x="18" y="30" width="84" height="58" rx="12" fill="#23302c" stroke="#111" stroke-width="3.5"/>
                        <circle cx="68" cy="56" r="14" stroke="#c8f526" stroke-width="4"/>
                        <circle cx="44" cy="70" r="8" fill="#ff5e1a"/>
                        <line x1="48" y1="66" x2="60" y2="58" stroke="#f4efe6" stroke-width="4"/>
                      </svg>`
            },
            {
                id: 'gc-psn',
                category: 'giftcards',
                priceFa: 735000,
                priceEn: 10,
                accent: '#e0a15e',
                code: 'GIFT-PSN',
                fa: { title: 'گیفت‌کارت پلی‌استیشن (PSN)', subtitle: 'خرید بازی و اشتراک پلاس آمریکا', badge: 'تحویل آنی کد', amountLabel: '۱۰ دلاری آمریکا' },
                en: { title: 'PlayStation Store Card (US)', subtitle: 'Games & PS Plus digital top-up', badge: 'INSTANT CODE', amountLabel: '$10 USD' },
                svg: `<svg class="w-32 h-32 mx-auto" viewBox="0 0 120 120" fill="none">
                        <rect x="18" y="30" width="84" height="58" rx="12" fill="#e0a15e" stroke="#111" stroke-width="3.5"/>
                        <polygon points="60,42 74,64 46,64" stroke="#111" stroke-width="3" fill="none"/>
                        <circle cx="44" cy="74" r="6" stroke="#111" stroke-width="3"/>
                        <rect x="68" y="68" width="12" height="12" stroke="#111" stroke-width="3"/>
                      </svg>`
            }
        ];

        // وضعیت‌های اپلیکیشن
        let activeStepIndex = 0;
        let currentFilter = 'all';
        let cart = [];

        // فرمت قیمت بر اساس زبان فعال
        function formatPrice(productOrNum) {
            if (productOrNum && typeof productOrNum === 'object' && productOrNum.requestOnly) {
                return currentLang === 'fa' ? 'استعلام قیمت' : 'Custom quote';
            }
            if (typeof productOrNum === 'number') {
                return currentLang === 'fa'
                    ? productOrNum.toLocaleString('fa-IR') + ' تومان'
                    : '$' + productOrNum.toLocaleString('en-US');
            }
            return currentLang === 'fa'
                ? productOrNum.priceFa.toLocaleString('fa-IR') + ' تومان'
                : '$' + productOrNum.priceEn.toLocaleString('en-US');
        }

        function getUnitPrice(item) {
            return currentLang === 'fa' ? item.priceFa : item.priceEn;
        }

        // نمایش پیام اطلاع‌رسانی سفارشی (Toast)
        let toastTimeout;
        function showToast(msg) {
            const box = $el('toast-box');
            const text = $el('toast-message');
            text.textContent = msg;
            box.classList.remove('translate-y-24', 'opacity-0');
            clearTimeout(toastTimeout);
            toastTimeout = setTimeout(() => {
                box.classList.add('translate-y-24', 'opacity-0');
            }, 3200);
        }

        // سوییچ بین فارسی (RTL) و انگلیسی (LTR)
        function toggleLanguage() {
            currentLang = currentLang === 'fa' ? 'en' : 'fa';
            applyLanguage();
        }

        function applyLanguage() {
            const htmlEl = document.documentElement;
            const t = i18n[currentLang];

            if (currentLang === 'fa') {
                htmlEl.setAttribute('lang', 'fa');
                htmlEl.setAttribute('dir', 'rtl');
            } else {
                htmlEl.setAttribute('lang', 'en');
                htmlEl.setAttribute('dir', 'ltr');
            }

            // همگام‌سازی موقعیت کشوی سبد خرید با جهت زبان و وضعیت باز/بسته بودن
            syncCartDrawerPosition();

            // اعمال متن‌های عمومی data-i18n
            document.querySelectorAll('[data-i18n]').forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (t[key]) {
                    el.textContent = t[key];
                }
            });

            $el('brand-name').textContent = t.brand_name;
            $el('lang-toggle-btn').textContent = t.lang_btn;
            $el('hero-main-title').innerHTML = t.hero_html;
            $el('bento2-arrow').textContent = t.bento2_arrow;
            $el('btn-prev-step').textContent = t.btn_prev;
            $el('btn-next-step').textContent = t.btn_next;
            $el('featured-add-btn').textContent = t.featured_add_btn;
            $el('price-tag-val').textContent = t.price_tag_val;
            $el('price-tag-unit').textContent = t.price_tag_unit;

            // پر کردن گزینه‌های مودال سفارش
            const styleSelect = $el('modal-style-select');
            const countSelect = $el('modal-count-select');
            styleSelect.innerHTML = t.modal_styles.map((label, index) => `<option value="${index}">${label}</option>`).join('');
            countSelect.innerHTML = t.modal_counts.map((label, index) => `<option value="${index}">${label}</option>`).join('');

            renderJourneyMap();
            renderProducts();
            updateCartUI();
        }

        // ==========================================
        // رندر نقشه دایره‌ای ۱۲ مرحله‌ای سفر قهرمان (بخش ۲)
        // ==========================================
        function renderJourneyMap() {
            const radialContainer = $el('radial-nodes-container');
            const mobileContainer = $el('mobile-nodes-container');
            const dotsContainer = $el('journey-dots');

            radialContainer.innerHTML = '';
            mobileContainer.innerHTML = '';
            dotsContainer.innerHTML = '';

            const radius = 235;
            const center = 300;

            journeySteps.forEach((step, idx) => {
                const angleDeg = (idx * (360 / journeySteps.length)) - 90;
                const angleRad = (angleDeg * Math.PI) / 180;
                const x = center + radius * Math.cos(angleRad);
                const y = center + radius * Math.sin(angleRad);

                const isActive = idx === activeStepIndex;
                const stepLang = step[currentLang];

                const node = document.createElement('button');
                node.onclick = () => selectJourneyStep(idx);
                node.style.left = `${(x / 600) * 100}%`;
                node.style.top = `${(y / 600) * 100}%`;
                node.className = `journey-node absolute -translate-x-1/2 -translate-y-1/2 w-20 h-20 rounded-2xl border-3 border-void flex flex-col items-center justify-center p-1.5 text-center shadow-[3px_3px_0px_#111] ${isActive ? 'active bg-void text-limeNeon' : 'bg-parchment text-void hover:bg-limeNeon'}`;
                node.innerHTML = `
                    <span class="font-mono text-[9px] font-bold ${isActive ? 'text-orangeBlast' : 'text-void/60'}">${step.id < 10 ? '0' + step.id : step.id}</span>
                    <span class="font-black text-[10px] leading-tight mt-0.5">${stepLang.shortTitle}</span>
                `;
                radialContainer.appendChild(node);

                const mBtn = document.createElement('button');
                mBtn.onclick = () => selectJourneyStep(idx);
                mBtn.className = `p-3 rounded-xl border-2 border-void text-start transition-all ${isActive ? 'bg-void text-limeNeon shadow-[3px_3px_0px_#ff5e1a]' : 'bg-white text-void'}`;
                mBtn.innerHTML = `
                    <span class="font-mono text-[10px] block opacity-70">#${step.id < 10 ? '0' + step.id : step.id}</span>
                    <span class="font-black text-xs">${stepLang.shortTitle}</span>
                `;
                mobileContainer.appendChild(mBtn);

                const dot = document.createElement('button');
                dot.onclick = () => selectJourneyStep(idx);
                dot.className = `w-2 h-2 rounded-full transition-all ${isActive ? 'bg-limeNeon w-4' : 'bg-white/25'}`;
                dotsContainer.appendChild(dot);
            });

            const current = journeySteps[activeStepIndex];
            const cLang = current[currentLang];

            if (currentLang === 'fa') {
                const formattedId = current.id < 10 ? '۰' + current.id : current.id.toLocaleString('fa-IR');
                $el('center-step-num').textContent = `مرحله ${formattedId} از ۱۲`;
            } else {
                $el('center-step-num').textContent = `STEP ${current.id < 10 ? '0' + current.id : current.id} / 12`;
            }

            $el('center-step-title').textContent = `${current.id}. ${cLang.shortTitle}`;
            $el('detail-badge').textContent = cLang.badge;
            $el('detail-code').textContent = cLang.code;
            $el('detail-title').textContent = cLang.title;
            $el('detail-desc').textContent = cLang.desc;
            $el('detail-tech').textContent = cLang.tech;
            $el('detail-preset-btn').textContent = cLang.preset + (currentLang === 'fa' ? ' ←' : ' →');
            $el('detail-illustration').innerHTML = current.svg;
        }

        function selectJourneyStep(index) {
            activeStepIndex = index;
            renderJourneyMap();
        }

        function nextJourneyStep() {
            activeStepIndex = (activeStepIndex + 1) % journeySteps.length;
            renderJourneyMap();
        }

        function prevJourneyStep() {
            activeStepIndex = (activeStepIndex - 1 + journeySteps.length) % journeySteps.length;
            renderJourneyMap();
        }

        function scrollToStoreWithHighlight() {
            filterProducts('tools');
            $el('storefront').scrollIntoView({ behavior: 'smooth' });
            showToast(i18n[currentLang].toast_store_hint);
        }

        // ==========================================
        // رندر محصولات فروشگاه (بخش ۳)
        // ==========================================
        function renderProducts() {
            const grid = $el('products-grid');
            grid.innerHTML = '';

            const filtered = currentFilter === 'all' 
                ? products 
                : products.filter(p => p.category === currentFilter);

            const addLabel = currentLang === 'fa' ? 'افزودن به سبد خرید' : 'Add to Cart';
            const requestLabel = currentLang === 'fa' ? 'ثبت درخواست اختصاصی' : 'Request a custom quote';
            const priceLabel = currentLang === 'fa' ? 'قیمت:' : 'Price:';

            filtered.forEach(item => {
                const pLang = item[currentLang];
                const card = document.createElement('div');
                const action = item.requestOnly ? `openOrderModal(${item.requestServiceIndex || 0})` : `addToCart('${item.id}')`;
                const actionLabel = item.requestOnly ? (pLang.actionLabel || requestLabel) : addLabel;
                card.className = 'torn-card rounded-2xl p-5 flex flex-col justify-between';
                card.innerHTML = `
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span style="background-color: ${item.accent}" class="text-void font-black text-[11px] px-2.5 py-0.5 rounded border border-void">
                                ${pLang.badge}
                            </span>
                            <span class="font-mono text-[11px] font-bold text-void/60">${item.code}</span>
                        </div>

                        <div class="bg-parchment rounded-xl p-4 mb-4 border-2 border-void/10 flex items-center justify-center relative overflow-hidden">
                            ${item.imageKey
                                ? `<img src="${CHARACTER_IMAGES[item.imageKey]}" alt="${pLang.title}" class="w-32 h-32 mx-auto object-contain mix-blend-multiply" loading="lazy">`
                                : item.svg}
                            ${pLang.amountLabel ? `<span class="absolute bottom-2 end-2 bg-void text-parchment text-[10px] font-bold px-2 py-0.5 rounded">${pLang.amountLabel}</span>` : ''}
                        </div>

                        <h3 class="font-black text-lg text-void leading-snug">${pLang.title}</h3>
                        <p class="text-xs font-bold text-void/70 mt-1">${pLang.subtitle}</p>
                    </div>

                    <div class="mt-5 pt-3 border-t-2 border-void/15 space-y-3">
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs font-bold text-void/60">${priceLabel}</span>
                            <span class="font-black text-lg text-void">${formatPrice(item)}</span>
                        </div>

                        <button onclick="${action}" class="w-full bg-orangeBlast hover:bg-limeNeon text-void font-black text-xs sm:text-sm py-3 rounded-xl btn-brutal flex items-center justify-center gap-2">
                            ${item.requestOnly ? '<span aria-hidden="true">↗</span>' : '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>'}
                            <span>${actionLabel}</span>
                        </button>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function filterProducts(category) {
            currentFilter = category;
            document.querySelectorAll('.filter-tab').forEach(btn => {
                if (btn.dataset.tab === category) {
                    btn.className = 'filter-tab active-tab bg-limeNeon text-void font-extrabold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all';
                } else {
                    btn.className = 'filter-tab text-parchment hover:text-limeNeon font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl transition-all';
                }
            });
            renderProducts();
        }

        // ==========================================
        // منطق سبد خرید و تسویه حساب
        // ==========================================
        function addToCart(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;

            const existing = cart.find(c => c.id === productId);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({ ...product, qty: 1 });
            }

            updateCartUI();
            showToast(i18n[currentLang].toast_added(product[currentLang].title));
        }

        function changeQty(productId, delta) {
            const index = cart.findIndex(c => c.id === productId);
            if (index === -1) return;

            cart[index].qty += delta;
            if (cart[index].qty <= 0) {
                cart.splice(index, 1);
            }
            updateCartUI();
        }

        function updateCartUI() {
            const badge = $el('cart-badge');
            const container = $el('cart-items-container');
            const totalEl = $el('cart-total-price');
            const checkoutBtn = $el('checkout-btn');
            const t = i18n[currentLang];

            const totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
            const totalPrice = cart.reduce((sum, item) => sum + (getUnitPrice(item) * item.qty), 0);

            badge.textContent = currentLang === 'fa' ? totalItems.toLocaleString('fa-IR') : totalItems;
            totalEl.textContent = formatPrice(totalPrice);
            checkoutBtn.disabled = cart.length === 0;

            if (cart.length === 0) {
                container.innerHTML = `
                    <div class="h-full flex flex-col items-center justify-center text-center p-6 opacity-60">
                        <span class="text-5xl mb-3">🛒</span>
                        <p class="font-black text-base">${t.cart_empty_title}</p>
                        <p class="text-xs font-bold mt-1">${t.cart_empty_sub}</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = cart.map(item => `
                <div class="bg-white p-3.5 rounded-2xl border-2 border-void flex items-center justify-between gap-3 shadow-[3px_3px_0px_#111]">
                    <div class="space-y-1">
                        <span class="text-[10px] font-mono bg-void text-limeNeon px-1.5 py-0.5 rounded">${item.code}</span>
                        <h4 class="font-black text-sm leading-tight">${item[currentLang].title}</h4>
                        <p class="text-xs font-extrabold text-orangeBlast">${formatPrice(getUnitPrice(item) * item.qty)}</p>
                    </div>
                    <div class="flex items-center gap-2 bg-parchment border-2 border-void rounded-xl px-2 py-1">
                        <button onclick="changeQty('${item.id}', 1)" class="font-black text-base px-1.5 hover:text-orangeBlast">+</button>
                        <span class="font-mono font-bold text-sm">${item.qty}</span>
                        <button onclick="changeQty('${item.id}', -1)" class="font-black text-base px-1.5 hover:text-terracotta">-</button>
                    </div>
                </div>
            `).join('');
        }

        function toggleCart() {
            const drawer = $el('cart-drawer');
            const isOpen = drawer.dataset.open === 'true';
            drawer.dataset.open = isOpen ? 'false' : 'true';
            syncCartDrawerPosition();
        }

        function syncCartDrawerPosition() {
            const drawer = $el('cart-drawer');
            const overlay = $el('cart-overlay');
            if (!drawer || !overlay) return;

            const isOpen = drawer.dataset.open === 'true';

            drawer.classList.remove('cart-open', 'cart-closed-rtl', 'cart-closed-ltr', '-translate-x-full', 'translate-x-full', 'translate-x-0');

            if (isOpen) {
                drawer.classList.add('cart-open');
                overlay.classList.remove('hidden');
            } else {
                drawer.classList.add(currentLang === 'fa' ? 'cart-closed-rtl' : 'cart-closed-ltr');
                overlay.classList.add('hidden');
            }
        }

        function processCheckout() {
            const container = $el('cart-items-container');
            const randomCode = 'RF-' + Math.floor(100000 + Math.random() * 900000);
            const isFa = currentLang === 'fa';

            container.innerHTML = `
                <div class="bg-void text-parchment p-6 rounded-2xl border-3 border-limeNeon text-center space-y-4 my-4">
                    <div class="w-14 h-14 bg-limeNeon text-void rounded-full flex items-center justify-center mx-auto font-black text-2xl">✓</div>
                    <h4 class="font-black text-xl text-limeNeon">${isFa ? 'سفارش دیجیتال شما صادر شد!' : 'Digital Order Issued!'}</h4>
                    <p class="text-xs text-gray-300 leading-relaxed">
                        ${isFa ? 'لینک دانلود ابزارهای تدوین و کدهای گیفت‌کارت در پنل آنی آماده است:' : 'Your asset download link & gift card redemption key are ready:'}
                    </p>
                    <div class="bg-white/10 border border-dashed border-limeNeon p-3 rounded-xl font-mono text-sm text-amberTech select-all">
                        ${randomCode}-RZA-DEMO
                    </div>
                    <p class="text-[11px] text-gray-400">${isFa ? 'این یک نسخه دموی تعاملی است.' : 'Interactive demo preview.'}</p>
                </div>
            `;
            cart = [];
            $el('cart-badge').textContent = '0';
            $el('cart-total-price').textContent = formatPrice(0);
            $el('checkout-btn').disabled = true;
            showToast(i18n[currentLang].toast_checkout_done);
        }

        // ابزارهای تعاملی سبک صفحه
        function updateSeoChecklist() {
            const checks = Array.from(document.querySelectorAll('.tool-check'));
            const completed = checks.filter(input => input.checked).length;
            const counter = $el('seo-checklist-count');
            const bar = $el('seo-checklist-bar');
            if (counter) counter.textContent = `${completed} / ${checks.length}`;
            if (bar) bar.style.width = `${checks.length ? (completed / checks.length) * 100 : 0}%`;
        }

        function generateHookIdeas() {
            const input = $el('hook-topic');
            const output = $el('hook-results');
            const topic = input ? input.value.trim() : '';
            if (!topic || !output) {
                showToast(currentLang === 'fa' ? 'اول موضوع ویدیو را وارد کن.' : 'Enter a topic first.');
                return;
            }
            const ideas = currentLang === 'fa'
                ? [
                    `۳ چیزی که درباره «${topic}» قبل از شروع باید بدانی`,
                    `اگر فقط ۳۰ ثانیه برای «${topic}» وقت داشته باشی، این را ببین`,
                    `اشتباهی که بیشتر افراد در «${topic}» مرتکب می‌شوند چیست؟`,
                    `از صفر تا نتیجه: مسیر ساده‌تر برای «${topic}»`
                ]
                : [
                    `3 things to know before you start with ${topic}`,
                    `Only 30 seconds for ${topic}? Start here.`,
                    `The mistake most people make with ${topic}`,
                    `From zero to outcome: a simpler way to approach ${topic}`
                ];
            output.replaceChildren();
            ideas.forEach((idea, index) => {
                const row = document.createElement('div');
                row.className = 'flex items-start gap-3 bg-black/30 border border-white/10 rounded-xl p-3';
                const text = document.createElement('p');
                text.className = 'text-xs sm:text-sm leading-6 flex-1';
                text.textContent = `${index + 1}. ${idea}`;
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'text-limeNeon text-xs font-bold shrink-0 hover:text-orangeBlast';
                button.textContent = currentLang === 'fa' ? 'کپی' : 'Copy';
                button.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(idea);
                        showToast(currentLang === 'fa' ? 'ایده کپی شد.' : 'Idea copied.');
                    } catch (error) {
                        showToast(currentLang === 'fa' ? 'کپی خودکار در این مرورگر در دسترس نیست.' : 'Clipboard access is unavailable in this browser.');
                    }
                });
                row.append(text, button);
                output.appendChild(row);
            });
        }

        // ==========================================
        // مودال عمومی ثبت پروژه و خدمات
        // ==========================================
        function openOrderModal(serviceIndex = null) {
            const modal = $el('order-modal');
            const serviceSelect = $el('modal-style-select');
            if (serviceSelect && Number.isInteger(serviceIndex) && serviceIndex >= 0 && serviceIndex < serviceSelect.options.length) {
                serviceSelect.selectedIndex = serviceIndex;
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeOrderModal() {
            const modal = $el('order-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        async async function submitStudioRequest(e) {
            e.preventDefault();
            const form = e.target;
            const button = form.querySelector('[type="submit"]');
            const errorBox = $el('request-error');
            if (button.disabled || !form.reportValidity()) return;

            button.disabled = true;
            errorBox.classList.add('hidden');
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body: new FormData(form),
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok) {
                    const first = result.errors && Object.values(result.errors)[0][0];
                    throw new Error(first || (response.status === 429
                        ? 'تعداد تلاش زیاد است؛ یک دقیقه دیگر امتحان کنید.'
                        : 'ثبت انجام نشد؛ صفحه را تازه کنید و دوباره بفرستید.'));
                }
                form.reset();
                closeOrderModal();
                showToast(result.message);
            } catch (error) {
                errorBox.textContent = error instanceof TypeError ? 'اتصال برقرار نشد؛ اینترنت را بررسی کنید.' : error.message;
                errorBox.classList.remove('hidden');
            } finally {
                button.disabled = false;
            }
        }


        function applyCharacterImages() {
            document.querySelectorAll('[data-character-image]').forEach(img => {
                const key = img.getAttribute('data-character-image');
                if (CHARACTER_IMAGES[key]) img.src = CHARACTER_IMAGES[key];
            });
        }

        // راه‌اندازی اولیه صفحه
        window.addEventListener('DOMContentLoaded', () => {
            const drawer = $el('cart-drawer');
            drawer.dataset.open = 'false';
            applyCharacterImages();
            applyLanguage();
            updateSeoChecklist();
        });
