<section class="rza-hero-book" aria-labelledby="about-studio-title">
    <div class="rza-book-spine" aria-hidden="true"></div>
    <div class="rza-book-page rza-book-page-left">
        <div class="rza-book-kicker">{{ __('rza.hero.kicker') }} <span>✦</span></div>
        <h1 id="about-studio-title">RZA Digital Studio</h1>
        <p class="rza-book-manifesto">{{ __('rza.hero.line1') }}<br>{{ __('rza.hero.line2') }}</p>
        <p class="rza-book-copy">{{ __('rza.hero.copy') }}</p>
        <a class="rza-paper-link" href="{{ url('/about') }}">{{ __('rza.hero.discover') }} <span>↗</span></a>
        <div class="rza-wax-seal" aria-label="{{ __('rza.hero.seal') }}"><span>RZA</span></div>
        <span class="rza-page-number">01</span>
    </div>
    <div class="rza-book-page rza-book-page-right">
        <div class="rza-ink-map" aria-hidden="true">
            <img src="{{ asset('images/rza-casebook/archival_map.webp') }}" alt="" loading="lazy">
        </div>
        <div class="rza-service-list">
            <div class="rza-service-line"><span class="rza-round-icon">⌘</span><div><strong>{{ __('rza.hero.web') }}</strong><small>{{ __('rza.hero.web_sub') }}</small></div></div>
            <div class="rza-service-line"><span class="rza-round-icon">✎</span><div><strong>{{ __('rza.hero.ui') }}</strong><small>{{ __('rza.hero.ui_sub') }}</small></div></div>
            <div class="rza-service-line"><span class="rza-round-icon">▷</span><div><strong>{{ __('rza.hero.video') }}</strong><small>{{ __('rza.hero.video_sub') }}</small></div></div>
            <div class="rza-service-line"><span class="rza-round-icon">⌁</span><div><strong>{{ __('rza.hero.growth') }}</strong><small>{{ __('rza.hero.growth_sub') }}</small></div></div>
        </div>
        <span class="rza-page-number">02</span>
    </div>
    <div class="rza-book-clip" aria-hidden="true"></div>
</section>
