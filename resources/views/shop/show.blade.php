{{-- Product page. Data: $product. --}}
@extends('layouts.house')
@section('room', 'apothecary')
@section('title', $product->title)
@section('description', $product->subtitle)
@section('content')
    @php
        $colors = ['#c0392b', '#2e86c1', '#8e44ad', '#16a085', '#d68910', '#c2185b'];
    @endphp
    <a class="back" href="{{ route('shop.index') }}"><x-icon name="arrow-left" class="flip-rtl"/> {{ __('house.rooms.apothecary.name') }}</a>

    <article class="item">
        <div class="item-art">
            @if($product->cover)
                <img src="{{ asset('storage/' . $product->cover) }}" alt="{{ $product->title }}">
            @else
                <x-bottle :color="$colors[$product->id % 6]" big/>
            @endif
        </div>

        <div class="item-label">
            <span class="badge badge--ac">{{ __("house.apothecary.types.{$product->type}") }}</span>
            <h1 class="h1" dir="auto">{{ $product->title }}</h1>
            @if($product->subtitle)<p class="lead" dir="auto">{{ $product->subtitle }}</p>@endif

            <div class="prose" dir="auto">{!! \Illuminate\Support\Str::markdown((string) $product->description, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>

            <div class="item-buy">
                <span class="price">{{ number_format($product->price) }}<small>{{ __('house.common.currency') }}</small>@if($product->old_price)<s>{{ number_format($product->old_price) }}</s>@endif</span>
                @if($product->inStock())
                    <form method="POST" action="{{ route('cart.add', $product) }}">
                        @csrf
                        <button class="btn" type="submit"><x-icon name="plus"/> {{ __('house.apothecary.add_ledger') }}</button>
                    </form>
                @else
                    <span class="badge">{{ __('house.apothecary.sold_out') }}</span>
                @endif
            </div>
            <p class="muted small">{{ $product->delivery === 'file' ? __('house.apothecary.delivery_file') : __('house.apothecary.delivery_manual') }}</p>
        </div>
    </article>
@endsection
