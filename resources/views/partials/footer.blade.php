@php
    $telegram = config('studio.telegram_url');
    $instagram = config('studio.instagram_url');
@endphp
<footer class="ft">
    <div class="ft-in">
        <div>
            <a class="lg" href="{{ route('home') }}"><b>RZA</b> {{ __('house.brand.house') }}</a>
            <small>{{ __('house.brand.tagline') }}</small>
        </div>

        <nav class="ft-links" aria-label="{{ __('house.nav.footer') }}">
            @foreach(config('rooms.items') as $key => $item)
                <a href="{{ route($item['route']) }}">{{ __("house.rooms.{$key}.name") }}</a>
            @endforeach
        </nav>

        <div class="soc">
            @if($telegram)<a href="{{ $telegram }}" target="_blank" rel="noopener" aria-label="Telegram"><x-icon name="telegram"/></a>@endif
            @if($instagram)<a href="{{ $instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><x-icon name="instagram"/></a>@endif
        </div>
    </div>
    <div class="ft-in" style="margin-top:var(--s-4)">
        <small>&copy; {{ date('Y') }} {{ __('house.brand.full') }}. {{ __('house.common.rights') }}</small>
        <small><a href="{{ route('admin.login') }}" rel="nofollow">{{ __('house.common.admin') }}</a></small>
    </div>
</footer>
