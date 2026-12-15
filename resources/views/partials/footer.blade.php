@php
    $fa = app()->isLocale('fa');
@endphp

<footer class="rza-legacy-footer">
    <div class="rza-legacy-footer-main">
        <a class="rza-legacy-footer-brand" href="{{ route('home') }}">RZA<span>®</span></a>
        <p>{{ $fa ? 'از مسئله واقعی شروع می‌کنیم؛ با محدوده روشن، اجرای فنی و تحویل قابل بررسی.' : 'We start with a real problem, define the scope, engineer the solution and make delivery verifiable.' }}</p>
        <a class="rza-legacy-footer-cta" href="{{ route('home') }}#contact">{{ $fa ? 'شروع همکاری' : 'Start a project' }} ↗</a>
    </div>
    <div class="rza-legacy-footer-bottom">
        <span>© {{ date('Y') }} RZA DIGITAL STUDIO</span>
        <nav aria-label="{{ $fa ? 'پیوندهای پایانی' : 'Footer links' }}">
            <a href="{{ route('portfolio.index') }}">{{ $fa ? 'راهکارها' : 'Work' }}</a>
            <a href="{{ route('shop.index') }}">{{ $fa ? 'محصولات' : 'Products' }}</a>
            @if (config('studio.contact_email'))
                <a href="mailto:{{ config('studio.contact_email') }}">{{ config('studio.contact_email') }}</a>
            @endif
            @if (config('studio.telegram_url'))
                <a href="{{ config('studio.telegram_url') }}" target="_blank" rel="noopener">Telegram</a>
            @endif
            @if (config('studio.instagram_url'))
                <a href="{{ config('studio.instagram_url') }}" target="_blank" rel="noopener">Instagram</a>
            @endif
            <a href="{{ route('admin.login') }}" rel="nofollow">{{ $fa ? 'ورود مدیریت' : 'Admin' }}</a>
        </nav>
    </div>
</footer>
