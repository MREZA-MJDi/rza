{{-- The LEDGER (cart). Data from CartController@show: $products (collection), $total (int). --}}
@extends('layouts.house')
@section('room', 'apothecary')
@section('title', __('house.apothecary.ledger'))
@section('content')
    <x-room-head :kicker="__('house.rooms.apothecary.name')" :title="__('house.apothecary.ledger')"/>

    @if($products->isEmpty())
        <div class="empty">
            <p>{{ __('house.apothecary.ledger_empty') }}</p>
            <p style="margin-top:var(--s-4)"><a class="btn" href="{{ route('shop.index') }}">{{ __('house.apothecary.to_shelf') }}</a></p>
        </div>
    @else
        <div class="paper">
            <ul class="ledger">
                @foreach($products as $product)
                    <li>
                        <a href="{{ route('shop.show', $product) }}" dir="auto">{{ $product->title }}</a>
                        <span class="dots" aria-hidden="true"></span>
                        <span class="price">{{ number_format($product->price) }}<small>{{ __('house.common.currency') }}</small></span>
                        <form method="POST" action="{{ route('cart.remove', $product) }}">
                            @csrf @method('DELETE')
                            <button class="icon-btn" type="submit" aria-label="{{ __('house.apothecary.remove', ['title' => $product->title]) }}"><x-icon name="x"/></button>
                        </form>
                    </li>
                @endforeach
            </ul>
            <p class="ledger-total"><span>{{ __('house.apothecary.total') }}</span> <b class="price">{{ number_format($total) }}<small>{{ __('house.common.currency') }}</small></b></p>
        </div>

        <form class="paper" method="POST" action="{{ route('checkout.store') }}" style="margin-top:var(--s-5)">
            @csrf
            <h2 class="h2">{{ __('house.apothecary.buyer') }}</h2>
            <div class="field-grid">
                <x-field name="name" :label="__('house.apothecary.f_name')" required maxlength="100"/>
                <x-field name="phone" :label="__('house.apothecary.f_phone')" required inputmode="numeric" placeholder="09123456789" dir="ltr"/>
                <x-field name="email" type="email" :label="__('house.apothecary.f_email')" dir="ltr"/>
                <x-field name="note" :label="__('house.apothecary.f_note')" maxlength="1000" dir="auto"/>
            </div>
            <p style="margin-top:var(--s-5)"><button class="btn" type="submit">{{ __('house.apothecary.checkout') }} <x-icon name="arrow-right" class="flip-rtl"/></button></p>
        </form>
    @endif
@endsection
