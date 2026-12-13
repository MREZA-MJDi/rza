{{-- APOTHECARY shelf. Data from ShopController@index: $products (paginator), $type (string|null). --}}
@extends('layouts.house')
@section('room', 'apothecary')
@section('title', __('house.rooms.apothecary.name'))
@section('description', __('house.apothecary.lead'))
@section('content')
    <x-room-head :kicker="__('house.apothecary.kicker')" :title="__('house.rooms.apothecary.name')" :lead="__('house.apothecary.lead')"/>

    <nav class="chips" aria-label="{{ __('house.apothecary.filter') }}">
        <a class="chip" href="{{ route('shop.index') }}" @if(! $type) aria-current="true" @endif>{{ __('house.common.all') }}</a>
        @foreach(\App\Models\Product::TYPES as $key => $label)
            <a class="chip" href="{{ route('shop.index', ['type' => $key]) }}" @if($type === $key) aria-current="true" @endif>{{ __("house.apothecary.types.{$key}") }}</a>
        @endforeach
    </nav>

    <div class="shelf">
        @forelse($products as $product)
            <x-apothecary.product :product="$product"/>
        @empty
            <p class="empty" style="grid-column:1/-1">{{ __('house.apothecary.empty') }}</p>
        @endforelse
    </div>

    {{ $products->links('partials.pagination') }}
@endsection
