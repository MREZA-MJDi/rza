<header class="rza-topbar" data-site-header>
    <a class="rza-brand" href="{{ route('home') }}" aria-label="{{ __('rza.nav.home_aria') }}">
        <span class="rza-brand-mark">R<span>Z</span>A</span>
        <span class="rza-brand-copy"><strong>RZA</strong><small>DIGITAL STUDIO</small></span>
    </a>
    <button class="rza-menu-toggle" type="button" aria-label="{{ __('rza.nav.open') }}" aria-expanded="false" data-menu-toggle>
        <span></span><span></span><span></span>
    </button>
    <nav class="rza-main-nav" data-main-nav aria-label="{{ __('rza.nav.main') }}">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">{{ __('rza.nav.home') }}</a>
        <a href="{{ route('workshop') }}">{{ __('rza.nav.services') }}</a>
        <a href="{{ route('portfolio.index') }}" class="{{ request()->routeIs('portfolio.*') ? 'is-active' : '' }}">{{ __('rza.nav.portfolio') }}</a>
        <a href="{{ route('courses.index') }}">{{ __('rza.nav.academy') }}</a>
        <a href="{{ route('posts.index') }}">{{ __('rza.nav.journal') }}</a>
        <x-rza.lang-switch />
    </nav>
    <button class="rza-top-contact" type="button" data-open-contact><span>{{ __('rza.nav.talk') }}</span><b>↗</b></button>
</header>
