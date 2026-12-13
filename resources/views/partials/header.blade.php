@php
    $ledgerCount = app(\App\Services\Cart::class)->count();
@endphp
<header class="hd">
    <a class="lg" href="{{ route('home') }}" aria-label="{{ __('house.brand.full') }}"><b>RZA</b> {{ __('house.brand.house') }}</a>

    <nav class="rooms" aria-label="{{ __('house.nav.label') }}">
        @foreach(config('rooms.items') as $key => $item)
            <a href="{{ route($item['route']) }}" style="--k:var(--ac-{{ $key }})" @if($room === $key) aria-current="page" @endif>
                <b>{{ __("house.rooms.{$key}.name") }}</b>
                <small>{{ __("house.rooms.{$key}.sub") }}</small>
            </a>
        @endforeach
    </nav>

    <a class="ledger-btn" href="{{ route('cart.show') }}" aria-label="{{ __('house.nav.ledger') }}">
        <x-icon name="ledger"/> {{ __('house.nav.ledger') }} <i>{{ $ledgerCount }}</i>
    </a>
</header>
