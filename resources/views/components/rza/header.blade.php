<header class="rza-topbar" data-site-header>
    <a class="rza-brand" href="{{ route('home') }}" aria-label="RZA Digital Studio home">
        <span class="rza-brand-mark">R<span>Z</span>A</span>
        <span class="rza-brand-copy"><strong>RZA</strong><small>DIGITAL STUDIO</small></span>
    </a>
    <button class="rza-menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" data-menu-toggle>
        <span></span><span></span><span></span>
    </button>
    <nav class="rza-main-nav" data-main-nav aria-label="Main navigation">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Home</a>
        <a href="{{ route('workshop') }}">Services</a>
        <a href="{{ route('portfolio.index') }}" class="{{ request()->routeIs('portfolio.*') ? 'is-active' : '' }}">Portfolio</a>
        <a href="{{ route('courses.index') }}">Academy</a>
        <a href="{{ route('posts.index') }}">Journal</a>
    </nav>
    <button class="rza-top-contact" type="button" data-open-contact><span>Let's talk</span><b>↗</b></button>
</header>
