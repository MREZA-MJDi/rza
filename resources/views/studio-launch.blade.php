@extends('layouts.studio-launch')

@php
    $fa = app()->isLocale('fa');
    $copy = fn (string $faText, string $enText) => $fa ? $faText : $enText;
    $serviceEnglish = [
        0 => 'Custom software & web applications',
        1 => 'Debugging, rescue & maintenance',
        2 => 'Video & content production',
        3 => 'Brand identity & visual systems',
        4 => 'Technical SEO & organic growth',
        5 => 'Digital products & interactive experiences',
        6 => 'Training & technical mentoring',
        7 => 'Research & technical publishing',
    ];
@endphp

@section('title', $fa ? 'RZA — استودیوی توسعه محصول دیجیتال' : 'RZA — Digital Product Studio')
@section('description', $fa ? 'طراحی و توسعه اختصاصی فروشگاه اینترنتی، سامانه مدیریتی، وب‌اپلیکیشن و ابزارهای کسب‌وکار با محدوده و تحویل شفاف.' : 'Custom commerce platforms, business systems, web applications and digital tools with clear scope and accountable delivery.')

@section('content')
    <div class="rza-ticker" aria-label="RZA capabilities">
        <div class="rza-ticker-track" aria-hidden="true">
            <span>SOFTWARE ENGINEERING</span><i>✳</i><span>DIGITAL COMMERCE</span><i>✳</i><span>BUSINESS SYSTEMS</span><i>✳</i><span>PRODUCT DEVELOPMENT</span><i>✳</i>
            <span>SOFTWARE ENGINEERING</span><i>✳</i><span>DIGITAL COMMERCE</span><i>✳</i><span>BUSINESS SYSTEMS</span><i>✳</i><span>PRODUCT DEVELOPMENT</span><i>✳</i>
        </div>
    </div>

    <section class="rza-hero" id="top" data-reveal>
        <div class="rza-hero-meta">
            <span>INDEPENDENT DIGITAL STUDIO</span>
            <span>{{ $copy('ایران / همکاری از راه دور', 'IRAN / REMOTE COLLABORATION') }}</span>
        </div>
        <div class="rza-hero-stage">
            <div class="rza-hero-copy">
                <p class="rza-eyebrow"><span class="rza-dot"></span>{{ $copy('طراحی و مهندسی محصولات دیجیتال', 'DESIGNING & ENGINEERING DIGITAL PRODUCTS') }}</p>
                <h1 class="rza-hero-title">
                    @if ($fa)
                        <span>از مسئله</span>
                        <span class="rza-title-second">تا <em>محصول</em></span>
                        <span class="rza-title-third">قابل اتکا.</span>
                    @else
                        <span>From a real</span>
                        <span class="rza-title-second">problem to a</span>
                        <span class="rza-title-third"><em>working</em> product.</span>
                    @endif
                </h1>
                <p class="rza-hero-lead">
                    {{ $copy('سامانه، فروشگاه و ابزار اختصاصی می‌سازیم؛ با معماری قابل نگهداری، محدوده روشن و تحویلی که بتوان آن را بررسی کرد.', 'We build custom platforms, commerce systems and business tools — with maintainable engineering, clear scope and verifiable delivery.') }}
                </p>
                <div class="rza-hero-actions">
                    <a class="rza-button rza-button-primary" href="#contact">{{ $copy('مسئله‌ات را مطرح کن', 'Tell us what you need') }} <span>↗</span></a>
                    <a class="rza-button rza-button-quiet" href="#work">{{ $copy('دیدن راهکارها', 'Explore solutions') }} <span>↓</span></a>
                </div>
            </div>

            <div class="rza-figure-wrap" data-figure-interaction>
                <div class="rza-figure-index"><span>FIG. 001</span><span>RZA / FORM STUDY</span></div>
                <svg class="rza-wire-figure" viewBox="0 0 620 760" role="img" aria-label="{{ $copy('فرم انتزاعی سیمی و سه‌بعدی', 'Abstract three-dimensional wire sculpture') }}">
                    <defs>
                        <radialGradient id="rzaFigureGlow" cx="52%" cy="42%" r="62%">
                            <stop offset="0" stop-color="#f2e9e2" stop-opacity=".22"/>
                            <stop offset=".58" stop-color="#d8d0ca" stop-opacity=".06"/>
                            <stop offset="1" stop-color="#000" stop-opacity="0"/>
                        </radialGradient>
                        <linearGradient id="rzaFigureLine" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#eee8e2" stop-opacity=".08"/>
                            <stop offset=".48" stop-color="#f8f2ed" stop-opacity=".82"/>
                            <stop offset="1" stop-color="#b6a9a2" stop-opacity=".2"/>
                        </linearGradient>
                        <filter id="rzaFigureBlur"><feGaussianBlur stdDeviation="3"/></filter>
                    </defs>
                    <ellipse cx="330" cy="390" rx="235" ry="335" fill="url(#rzaFigureGlow)"/>
                    <g class="rza-figure-halo" fill="none" stroke="#f1e9e3" stroke-opacity=".13" stroke-width=".8">
                        <ellipse cx="335" cy="372" rx="220" ry="300"/>
                        <ellipse cx="335" cy="372" rx="190" ry="285" transform="rotate(13 335 372)"/>
                        <ellipse cx="335" cy="372" rx="160" ry="265" transform="rotate(-14 335 372)"/>
                    </g>
                    <g class="rza-figure-back" fill="none" stroke="#d7ccc5" stroke-opacity=".37" stroke-width=".75">
                        <path d="M244 44 C187 108 174 200 198 272 C214 323 170 359 160 427 C147 515 193 604 255 689"/>
                        <path d="M344 18 C405 78 432 154 409 235 C391 297 456 341 470 417 C487 508 433 623 378 714"/>
                        <path d="M260 125 C316 91 376 112 394 166 C416 230 370 267 322 287 C278 305 226 267 218 221 C211 178 228 146 260 125Z"/>
                        <path d="M226 295 C259 260 323 253 382 282 C441 311 471 375 449 441 C434 483 452 548 418 593 C382 642 270 654 224 599 C188 555 193 488 174 435 C157 383 179 329 226 295Z"/>
                        <path d="M221 303 C282 344 390 343 451 303"/>
                        <path d="M180 369 C261 407 386 414 462 368"/>
                        <path d="M164 439 C251 477 384 493 478 435"/>
                        <path d="M179 520 C261 552 386 571 454 514"/>
                        <path d="M220 594 C278 614 375 620 422 583"/>
                        <path d="M258 284 C225 365 233 512 273 636"/>
                        <path d="M302 273 C286 376 304 527 326 652"/>
                        <path d="M346 270 C365 382 364 524 366 646"/>
                        <path d="M387 286 C418 379 410 502 397 606"/>
                    </g>
                    <g class="rza-figure-mesh" fill="none" stroke="url(#rzaFigureLine)" stroke-width="1">
                        <path d="M244 44 C290 92 324 110 394 166"/>
                        <path d="M213 90 C270 144 345 160 416 221"/>
                        <path d="M192 144 C260 190 344 212 425 273"/>
                        <path d="M187 201 C259 240 350 261 451 322"/>
                        <path d="M190 258 C271 285 355 308 465 366"/>
                        <path d="M178 315 C259 345 369 367 473 417"/>
                        <path d="M162 377 C270 409 377 436 475 468"/>
                        <path d="M166 442 C263 479 374 503 466 527"/>
                        <path d="M181 506 C277 543 373 570 440 586"/>
                        <path d="M210 572 C294 603 365 624 408 633"/>
                        <path d="M263 640 C322 663 374 668 391 654"/>
                        <path d="M245 48 C204 180 214 305 177 411"/>
                        <path d="M276 74 C243 207 255 348 197 490"/>
                        <path d="M308 86 C278 225 298 384 232 573"/>
                        <path d="M340 94 C320 229 343 399 276 642"/>
                        <path d="M372 117 C358 248 390 413 328 672"/>
                        <path d="M402 158 C393 280 433 427 378 661"/>
                        <path d="M428 205 C428 311 462 442 426 608"/>
                        <path d="M454 265 C461 363 477 469 455 546"/>
                        <path d="M235 306 C285 276 359 282 410 319"/>
                        <path d="M208 353 C277 326 372 342 445 380"/>
                        <path d="M184 405 C267 386 381 411 464 448"/>
                        <path d="M177 465 C267 453 384 479 466 508"/>
                        <path d="M195 526 C282 524 369 548 439 565"/>
                        <path d="M226 582 C298 585 361 602 414 607"/>
                        <path d="M267 130 C281 177 348 199 391 166"/>
                        <path d="M231 174 C276 230 359 252 419 217"/>
                        <path d="M212 224 C274 280 369 294 441 259"/>
                    </g>
                    <g class="rza-figure-highlight" fill="none" stroke="#fff" stroke-opacity=".72" stroke-width="1.2" filter="url(#rzaFigureBlur)">
                        <path d="M394 166 C416 230 370 267 322 287 C278 305 226 267 218 221"/>
                        <path d="M174 435 C157 383 179 329 226 295 C259 260 323 253 382 282"/>
                        <path d="M224 599 C270 654 382 642 418 593"/>
                    </g>
                    <g fill="#f3e7df" opacity=".8">
                        <circle cx="394" cy="166" r="2"/><circle cx="218" cy="221" r="2"/>
                        <circle cx="174" cy="435" r="1.8"/><circle cx="418" cy="593" r="2"/>
                    </g>
                </svg>
                <div class="rza-figure-caption"><span>SCULPTURE / 01</span><span>{{ $copy('تعامل کن', 'INTERACT') }} — {{ $copy('نگه‌دار', 'HOLD') }}</span></div>
                <span class="rza-floating-letter rza-letter-one">R</span>
                <span class="rza-floating-letter rza-letter-two">Z</span>
                <span class="rza-floating-letter rza-letter-three">A</span>
            </div>
        </div>
        <div class="rza-hero-bottom">
            <span>01 — 06</span>
            <span>{{ $copy('طراحی / مهندسی / تحویل', 'DESIGN / ENGINEERING / DELIVERY') }}</span>
            <a href="#services">{{ $copy('ادامه مسیر', 'DISCOVER') }} ↓</a>
        </div>
    </section>

    <section class="rza-intro rza-section" data-reveal>
        <div class="rza-section-label"><span>00 / POSITION</span><span>{{ $copy('جایگاه ما', 'WHAT WE DO') }}</span></div>
        <div class="rza-intro-copy">
            <p class="rza-intro-statement">{{ $copy('ما فقط صفحه نمی‌سازیم. فرایندی را که پشت یک کسب‌وکار جریان دارد، به نرم‌افزاری قابل استفاده تبدیل می‌کنیم.', 'We do more than build pages. We turn the work behind a business into software people can actually use.') }}</p>
            <p class="rza-intro-support">{{ $copy('برای فروش، عملیات، مدیریت داده و ارتباط با مشتری؛ از یک قابلیت مشخص تا یک سامانه کامل.', 'For commerce, operations, data and customer workflows — from one focused capability to a complete platform.') }}</p>
        </div>
    </section>

    <section class="rza-services rza-section" id="services" data-reveal>
        <div class="rza-section-label"><span>01 / CAPABILITIES</span><span>{{ $copy('خدمات قابل سفارش', 'ENGAGEMENTS') }}</span></div>
        <div class="rza-section-heading">
            <h2>{{ $copy('کاری که لازم دارید،', 'The work that') }} <em>{{ $copy('دقیق و قابل تحویل.', 'needs to get done.') }}</em></h2>
            <p>{{ $copy('محدوده هر کار قبل از شروع مشخص می‌شود؛ از اصلاح یک بخش موجود تا توسعه یک محصول مستقل.', 'Every engagement is scoped before work begins — from fixing an existing feature to building a standalone product.') }}</p>
        </div>
        <div class="rza-service-list">
            @forelse ($services as $index => $service)
                <a class="rza-service-row" href="#contact" data-service-link="{{ $service->lead_service }}">
                    <span class="rza-service-no">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="rza-service-icon" aria-hidden="true">{{ $service->icon }}</span>
                    <span class="rza-service-main">
                        <strong>{{ $fa ? $service->title : ($serviceEnglish[$service->lead_service] ?? 'Custom software development') }}</strong>
                        <small>{{ $fa ? $service->description : 'Scoped engineering, integration, testing and a documented handover.' }}</small>
                    </span>
                    <span class="rza-service-arrow">↗</span>
                </a>
            @empty
                <p class="rza-empty">{{ $copy('فهرست خدمات در حال تکمیل است. برای مطرح‌کردن نیازتان از فرم درخواست استفاده کنید.', 'The service list is being updated. Use the inquiry form to describe your needs.') }}</p>
            @endforelse
        </div>
        <div class="rza-services-note"><span>RZA / DELIVERY DESK</span><span>{{ $copy('برای پروژه‌های موجود هم همکاری می‌کنیم: بررسی، رفع ایراد، توسعه و نگهداری.', 'We also work with existing products: audit, fixes, feature development and maintenance.') }}</span></div>
    </section>

    <section class="rza-work rza-section" id="work" data-reveal>
        <div class="rza-section-label"><span>02 / SELECTED WORK</span><span>{{ $copy('نمونه‌های قابل نمایش', 'PUBLIC CASES') }}</span></div>
        <div class="rza-work-heading">
            <h2>{{ $copy('راهکار، نه', 'Proof through') }} <em>{{ $copy('ادعا.', 'the work.') }}</em></h2>
            <a href="{{ route('portfolio.index') }}">{{ $copy('مشاهده مجموعه راهکارها', 'Explore the casebook') }} ↗</a>
        </div>
        @if ($projects->isNotEmpty())
            <div class="rza-project-list">
                @foreach ($projects as $index => $project)
                    <a class="rza-project-row" href="{{ route('portfolio.show', $project) }}">
                        <span class="rza-project-number">0{{ $index + 1 }}</span>
                        <span class="rza-project-body">
                            <strong>{{ $fa ? $project->title : ($project->title_en ?: $project->title) }}</strong>
                            <small>{{ $fa ? ($project->summary ?: $project->badge) : ($project->summary_en ?: $project->summary) }}</small>
                        </span>
                        <span class="rza-project-category">{{ $fa ? ($project->category?->name ?? 'راهکار اختصاصی') : ($project->category?->name_en ?? 'Custom solution') }}</span>
                        <span class="rza-project-arrow">↗</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="rza-work-empty">
                <span class="rza-work-empty-mark">R/01</span>
                <p>{{ $copy('نمونه‌های قابل انتشار پس از تأیید نهایی محتوا در این بخش قرار می‌گیرند. نام و اطلاعات محرمانه مشتریان بدون اجازه منتشر نمی‌شود.', 'Public case studies are published only after their content is verified. Client names and confidential details are never shared without permission.') }}</p>
                <a href="{{ route('portfolio.index') }}">{{ $copy('دیدن کتابخانه راهکارها', 'View the solution library') }} ↗</a>
            </div>
        @endif
        <p class="rza-work-footnote">{{ $copy('وضعیت هر نمونه، امکانات تحویل‌شده و موارد در حال توسعه در صفحه جزئیات همان راهکار مشخص می‌شود.', 'Each case study distinguishes delivered capabilities from work in progress and product concepts.') }}</p>
    </section>

    <section class="rza-products rza-section" id="products" data-reveal>
        <div class="rza-section-label"><span>03 / RZA PRODUCTS</span><span>{{ $copy('نرم‌افزارهای آماده', 'SOFTWARE CATALOG') }}</span></div>
        <div class="rza-products-layout">
            <div>
                <h2>{{ $copy('ابزارهایی که', 'Products built') }} <em>{{ $copy('برای استفاده ساخته شده‌اند.', 'for real use.') }}</em></h2>
                <p>{{ $copy('محصولات نرم‌افزاری و ماژول‌های آماده را با معرفی قابلیت‌ها، پیش‌نیاز نصب، نوع لایسنس و شرایط پشتیبانی عرضه می‌کنیم. سورس هر محصول فقط زمانی منتشر می‌شود که مستندات و روش تحویل آن آماده باشد.', 'Software products and reusable modules are listed with their capabilities, installation requirements, license terms and support conditions. Source packages are published only when their documentation and delivery process are ready.') }}</p>
                <a class="rza-text-link" href="{{ route('shop.index') }}">{{ $copy('ورود به فروشگاه محصولات', 'Browse software products') }} ↗</a>
            </div>
            <div class="rza-product-manifest">
                <div class="rza-manifest-head"><span>CATALOG / CURRENT RELEASES</span><span>{{ $products->count() }} {{ $copy('محصول فعال', 'ACTIVE') }}</span></div>
                @forelse ($products as $product)
                    <a class="rza-product-row" href="{{ route('shop.show', $product) }}">
                        <span class="rza-product-code">RZA—{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="rza-product-title"><strong>{{ $product->title }}</strong><small>{{ $product->subtitle }}</small></span>
                        <span class="rza-product-price">{{ number_format($product->price) }} <small>{{ $copy('تومان', 'IRR') }}</small></span>
                        <span>↗</span>
                    </a>
                @empty
                    <div class="rza-product-empty">{{ $copy('محصول آماده فروش در حال حاضر منتشر نشده است. فهرست محصولات پس از تکمیل دمو، مستندات و شرایط لایسنس به‌روزرسانی می‌شود.', 'No software product is currently published for sale. The catalog is updated when demos, documentation and license terms are ready.') }}</div>
                @endforelse
                <div class="rza-manifest-foot"><span>DOCUMENTED / VERSIONED / LICENSED</span><span>↗</span></div>
            </div>
        </div>
    </section>

    <section class="rza-process rza-section" id="process" data-reveal>
        <div class="rza-section-label"><span>04 / METHOD</span><span>{{ $copy('فرایند همکاری', 'HOW WE WORK') }}</span></div>
        <h2>{{ $copy('قبل از کدنویسی،', 'Clarity before') }} <em>{{ $copy('ابهام را حذف می‌کنیم.', 'the first commit.') }}</em></h2>
        <div class="rza-process-list">
            @foreach ([
                [$copy('شناخت مسئله', 'Discover'), $copy('هدف، کاربران، فرایند فعلی و محدودیت‌ها را می‌فهمیم.', 'Understand the goal, users, current workflow and constraints.')],
                [$copy('تعریف محدوده', 'Define scope'), $copy('خروجی‌ها، موارد خارج از محدوده، اولویت و مراحل تحویل مکتوب می‌شوند.', 'Document deliverables, exclusions, priorities and milestones.')],
                [$copy('طراحی و توسعه', 'Design & build'), $copy('رابط، منطق، داده و اتصال‌ها مرحله‌ای پیاده‌سازی و بررسی می‌شوند.', 'Implement and review the interface, logic, data and integrations in stages.')],
                [$copy('تست و تحویل', 'Test & hand over'), $copy('سناریوهای اصلی، دسترسی‌ها، مستندات و مسیر استقرار بررسی می‌شوند.', 'Validate core flows, access, documentation and deployment readiness.')],
            ] as $step)
                <div class="rza-process-row">
                    <span class="rza-process-index">0{{ $loop->iteration }}</span>
                    <strong>{{ $step[0] }}</strong>
                    <p>{{ $step[1] }}</p>
                    <span class="rza-process-mark">↗</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="rza-trust rza-section" data-reveal>
        <div class="rza-section-label"><span>05 / DELIVERY STANDARD</span><span>{{ $copy('چیزی که می‌توانید بررسی کنید', 'WHAT YOU CAN VERIFY') }}</span></div>
        <div class="rza-trust-heading">
            <h2>{{ $copy('اعتماد با', 'Trust is built') }} <em>{{ $copy('شفافیت ساخته می‌شود.', 'into delivery.') }}</em></h2>
            <p>{{ $copy('به‌جای آمار و نظر مشتری ساختگی، تعهدهای اجرایی را روشن می‌کنیم تا پیش از شروع بدانید چه چیزی دریافت می‌کنید.', 'Instead of invented metrics or testimonials, we make delivery commitments explicit before work begins.') }}</p>
        </div>
        <div class="rza-trust-grid">
            <article><span>01</span><h3>{{ $copy('محدوده مکتوب', 'Written scope') }}</h3><p>{{ $copy('خروجی، موارد خارج از تعهد و معیار تحویل پیش از شروع مشخص می‌شود.', 'Deliverables, exclusions and acceptance criteria are defined up front.') }}</p></article>
            <article><span>02</span><h3>{{ $copy('تحویل مرحله‌ای', 'Milestone delivery') }}</h3><p>{{ $copy('پیشرفت قابل مشاهده است و برای هر مرحله امکان بررسی و بازخورد وجود دارد.', 'Progress stays visible, with review and feedback at each agreed milestone.') }}</p></article>
            <article><span>03</span><h3>{{ $copy('مالکیت و دسترسی', 'Ownership & access') }}</h3><p>{{ $copy('مالکیت سورس، داده‌ها، حساب‌ها و مجوزها در قرارداد هر پروژه صریح می‌شود.', 'Source, data, account and license ownership are stated in each project agreement.') }}</p></article>
            <article><span>04</span><h3>{{ $copy('تست و مستندات', 'Testing & docs') }}</h3><p>{{ $copy('سناریوهای اصلی تست می‌شوند و راهنمای نصب، استفاده یا نگهداری متناسب با پروژه تحویل می‌شود.', 'Core scenarios are tested and relevant setup, usage or maintenance notes are handed over.') }}</p></article>
        </div>
    </section>

    <section class="rza-faq rza-section" id="faq" data-reveal>
        <div class="rza-section-label"><span>06 / QUESTIONS</span><span>{{ $copy('پیش از شروع', 'BEFORE WE START') }}</span></div>
        <div class="rza-faq-layout">
            <h2>{{ $copy('سؤال‌های مهم،', 'Good questions.') }} <em>{{ $copy('پاسخ روشن.', 'Clear answers.') }}</em></h2>
            <div class="rza-faq-list">
                @forelse ($faqs as $faq)
                    <details>
                        <summary>{{ $fa ? $faq->question : match ($loop->iteration) {
                            1 => 'What kinds of projects do you take on?',
                            2 => 'Can you work on an existing codebase?',
                            3 => 'How are scope and pricing decided?',
                            4 => 'Who owns the source code and project data?',
                            5 => 'Do you provide support after launch?',
                            default => 'How does the first conversation work?',
                        } }}</summary>
                        <p>{{ $fa ? $faq->answer : match ($loop->iteration) {
                            1 => 'Custom web platforms, commerce systems, admin panels, business tools and focused digital products.',
                            2 => 'Yes. We first review the existing codebase and agree on a bounded fix, feature or maintenance scope.',
                            3 => 'After understanding the requirements, we provide a written scope, milestones, timeline and estimate.',
                            4 => 'Ownership, access and third-party license terms are documented in the project agreement.',
                            5 => 'Post-launch maintenance can be agreed as a separate support scope.',
                            default => 'Send a short brief. We review the problem and reply with next questions or a scoped proposal.',
                        } }}</p>
                    </details>
                @empty
                    <p class="rza-empty">{{ $copy('پرسش‌های متداول در حال آماده‌سازی است.', 'Frequently asked questions are being prepared.') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="rza-contact rza-section" id="contact" data-reveal>
        <div class="rza-section-label"><span>07 / PROJECT INQUIRY</span><span>{{ $copy('شروع همکاری', 'START A CONVERSATION') }}</span></div>
        <div class="rza-contact-layout">
            <div class="rza-contact-copy">
                <p class="rza-eyebrow"><span class="rza-dot"></span>{{ $copy('درخواست پروژه', 'PROJECT BRIEF') }}</p>
                <h2>{{ $copy('مسئله را بگویید.', 'Tell us the') }} <em>{{ $copy('بقیه را با هم روشن می‌کنیم.', 'problem. We will scope the rest.') }}</em></h2>
                <p>{{ $copy('نیازی نیست از ابتدا بدانید چه تکنولوژی یا خدمتی لازم دارید. کافی است مسئله، هدف و محدودیت اصلی را توضیح دهید.', 'You do not need to know which technology or service you need. Describe the problem, intended outcome and main constraints.') }}</p>
                <div class="rza-contact-aside">
                    <span>RESPONSE / PROJECT REVIEW</span>
                    <p>{{ $copy('درخواست ابتدا بررسی می‌شود؛ سپس برای تکمیل اطلاعات یا ارائه محدوده پیشنهادی با شما تماس می‌گیریم.', 'Every inquiry is reviewed first. We then follow up for missing context or a scoped proposal.') }}</p>
                    @if (config('studio.contact_email'))
                        <a href="mailto:{{ config('studio.contact_email') }}">{{ config('studio.contact_email') }} ↗</a>
                    @endif
                </div>
            </div>
            <form class="rza-brief-form" id="rza-brief-form" action="{{ route('studio.leads.store') }}" method="POST" novalidate>
                @csrf
                <div class="rza-form-status" id="rza-form-status" role="status" aria-live="polite"></div>
                <div class="rza-honey" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div class="rza-form-row">
                    <label>
                        <span>{{ $copy('نام شما یا کسب‌وکار', 'Your name or business') }} *</span>
                        <input type="text" name="brand" required maxlength="100" autocomplete="organization" placeholder="{{ $copy('نام یا برند', 'Name or company') }}">
                    </label>
                    <label>
                        <span>{{ $copy('راه ارتباطی', 'How can we reach you?') }} *</span>
                        <input type="text" name="contact" required minlength="5" maxlength="120" autocomplete="email" placeholder="{{ $copy('ایمیل، شماره یا شناسه پیام‌رسان', 'Email, phone or messenger ID') }}" dir="auto">
                    </label>
                </div>
                <div class="rza-form-row">
                    <label>
                        <span>{{ $copy('به چه خدمتی نیاز دارید؟', 'What do you need?') }} *</span>
                        <select name="service" required>
                            <option value="">{{ $copy('انتخاب خدمت', 'Select a service') }}</option>
                            @foreach (\App\Enums\LeadService::cases() as $leadService)
                                @continue(in_array($leadService->value, [2, 3, 6, 7], true))
                                <option value="{{ $leadService->value }}" @selected(request('service') !== null && (string) request('service') === (string) $leadService->value)>
                                    {{ $fa ? $leadService->label() : match ($leadService->value) {
                                        0 => 'Custom software & web platforms',
                                        1 => 'Debugging, upgrades & maintenance',
                                        4 => 'Technical SEO & organic growth',
                                        5 => 'Digital products & interactive tools',
                                        default => 'Other',
                                    } }}
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label>
                        <span>{{ $copy('مقیاس مورد انتظار', 'Project size') }} *</span>
                        <select name="scope" required>
                            <option value="">{{ $copy('انتخاب مقیاس', 'Select a scope') }}</option>
                            @foreach (\App\Enums\LeadScope::cases() as $leadScope)
                                <option value="{{ $leadScope->value }}">{{ $fa ? $leadScope->label() : match ($leadScope->value) {
                                    0 => 'Consultation / discovery',
                                    1 => 'Small task',
                                    2 => 'Medium project',
                                    3 => 'Full product / long-term',
                                } }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <label class="rza-form-full">
                    <span>{{ $copy('توضیح کوتاه درباره مسئله یا خروجی مورد انتظار', 'Briefly describe the problem or expected outcome') }}</span>
                    <textarea name="brief" rows="5" maxlength="2000" placeholder="{{ $copy('چه چیزی باید ساخته، اصلاح یا به سیستم فعلی اضافه شود؟', 'What needs to be built, fixed or added to your current system?') }}"></textarea>
                </label>
                <div class="rza-form-submit">
                    <small>{{ $copy('اطلاعات فقط برای بررسی و پیگیری همین درخواست استفاده می‌شود.', 'Your details are used only to review and follow up on this inquiry.') }}</small>
                    <button type="submit" class="rza-button rza-button-primary">{{ $copy('ارسال درخواست', 'Send inquiry') }} <span>↗</span></button>
                </div>
                <div class="rza-form-privacy">{{ $copy('ارسال درخواست رایگان است و به معنی پذیرش خودکار پروژه یا تعهد پرداخت نیست.', 'Submitting an inquiry is free and does not create an automatic project or payment commitment.') }}</div>
            </form>
        </div>
    </section>
@endsection
