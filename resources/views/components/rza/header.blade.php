<header class="rza-topbar" data-site-header>
    <a class="rza-brand" href="{{ url('/') }}" aria-label="RZA Digital Studio home">
        <span class="rza-brand-mark">R<span>Z</span>A</span>
        <span class="rza-brand-copy"><strong>RZA</strong><small>DIGITAL STUDIO</small></span>
    </a>
    <button class="rza-menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false" data-menu-toggle>
        <span></span><span></span><span></span>
    </button>
    <nav class="rza-main-nav" data-main-nav aria-label="Main navigation">
        <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'is-active' : '' }}">Home</a>
        <a href="{{ url('/about') }}">About</a>
        <a href="{{ url('/services') }}">Services</a>
        <a href="{{ url('/portfolio') }}" class="{{ request()->is('portfolio*') ? 'is-active' : '' }}">Portfolio</a>
        <a href="{{ url('/journal') }}">Journal</a>
        <a href="{{ url('/contact') }}">Contact</a>
    </nav>
    <button class="rza-top-contact" type="button" data-open-contact>
        <span>Let's talk</span><b>↗</b>
    </button>
</header>
