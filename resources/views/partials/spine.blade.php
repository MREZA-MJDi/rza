@php
    $brand = $S['brand_name'] ?? __('house.brand.full');
    $brandRest = trim(preg_replace('/^RZA\s*/i', '', $brand)) ?: __('house.library.brand_rest');

    $talkUrl = $S['talk_url'] ?? '';
    if (in_array($talkUrl, ['', '#'], true)) { $talkUrl = route('post'); }
    $talkLabel = $S['talk_label'] ?? __('house.library.talk');

    $socials = [
        'github'    => $S['social_github'] ?? '',
        'linkedin'  => $S['social_linkedin'] ?? '',
        'instagram' => $S['social_instagram'] ?? '',
        'youtube'   => $S['social_youtube'] ?? '',
        'telegram'  => $S['social_telegram'] ?? '',
    ];
@endphp
<aside class="spine">
    <svg class="prop prop--lantern" aria-hidden="true"><use href="#p-lantern"/></svg>

    <a class="spine-logo" href="{{ route('home') }}" aria-label="{{ $brand }}">
        <span class="mk">R<b>Z</b>A</span>
        <small>{{ $brandRest }}</small>
    </a>
    <p class="spine-tag">{{ __('house.library.tagline') }}</p>

    <nav class="spine-nav" aria-label="{{ __('house.nav.label') }}">
        @foreach(config('rooms.items') as $key => $item)
            <a href="{{ route($item['route']) }}" @if($room === $key) aria-current="page" @endif>
                <x-icon :name="$item['icon']"/>
                <span>{{ __("house.rooms.{$key}.name") }}</span>
            </a>
        @endforeach
    </nav>

    <a class="btn btn--block spine-talk" href="{{ $talkUrl }}">{{ $talkLabel }} <x-icon name="send" class="flip-rtl"/></a>

    <div class="spine-tools">
        <a href="{{ url('/lang/' . (app()->isLocale('fa') ? 'en' : 'fa')) }}">{{ app()->isLocale('fa') ? 'English' : 'فارسی' }}</a>
        <a href="{{ auth()->check() ? route('account') : route('login') }}">{{ auth()->check() ? (app()->isLocale('fa') ? 'حساب من' : 'My account') : (app()->isLocale('fa') ? 'ورود' : 'Sign in') }}</a>
        @guest<a href="{{ route('register') }}">{{ app()->isLocale('fa') ? 'ثبت‌نام' : 'Create account' }}</a>@endguest
    </div>

    <div class="soc spine-soc">
        @foreach($socials as $name => $url)
            @if($url)<a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($name) }}"><x-icon :name="$name"/></a>@endif
        @endforeach
    </div>

    <p class="spine-quote">&ldquo;{{ __('house.library.quote') }}&rdquo;</p>

    <svg class="prop prop--elixir" aria-hidden="true"><use href="#p-elixir"/></svg>
</aside>
