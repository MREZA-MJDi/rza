{{-- One bottle on the shelf. $product is App\Models\Product. --}}
@props(['product'])
@php
    $colors = ['#c0392b', '#2e86c1', '#8e44ad', '#16a085', '#d68910', '#c2185b'];
@endphp
<article class="bt">
    <a class="bt-art" href="{{ route('shop.show', $product) }}" aria-label="{{ $product->title }}">
        @if($product->cover)
            <img src="{{ asset('storage/' . $product->cover) }}" alt="" loading="lazy">
        @else
            <x-bottle :color="$colors[$product->id % 6]"/>
        @endif
    </a>
    <div class="tag">
        <small>{{ __("house.apothecary.types.{$product->type}") }}</small>
        <h3><a href="{{ route('shop.show', $product) }}" dir="auto">{{ $product->title }}</a></h3>
        @if($product->subtitle)<em dir="auto">{{ $product->subtitle }}</em>@endif
        <span class="price">{{ number_format($product->price) }}<small>{{ __('house.common.currency') }}</small>@if($product->old_price)<s>{{ number_format($product->old_price) }}</s>@endif</span>
    </div>
    @if($product->inStock())
        <form method="POST" action="{{ route('cart.add', $product) }}">
            @csrf
            <button class="btn btn--ghost btn--sm" type="submit">{{ __('house.apothecary.add') }}</button>
        </form>
    @else
        <span class="badge">{{ __('house.apothecary.sold_out') }}</span>
    @endif
</article>
