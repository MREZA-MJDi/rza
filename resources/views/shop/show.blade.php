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

            @if($product->version || $product->license || $product->tech_stack || $product->demo_url)
                <dl class="product-specs" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:12px;margin:20px 0;padding:16px;border:1px solid var(--line,#ddd)">
                    @if($product->version)<div><dt class="muted small">{{ app()->isLocale('fa') ? 'نسخه' : 'Version' }}</dt><dd>{{ $product->version }}</dd></div>@endif
                    @if($product->license)<div><dt class="muted small">{{ app()->isLocale('fa') ? 'لایسنس' : 'License' }}</dt><dd>{{ $product->license }}</dd></div>@endif
                    @if($product->tech_stack)<div style="grid-column:1/-1"><dt class="muted small">{{ app()->isLocale('fa') ? 'فناوری‌ها' : 'Tech stack' }}</dt><dd>{{ $product->tech_stack }}</dd></div>@endif
                    @if($product->demo_url)<div><a href="{{ $product->demo_url }}" target="_blank" rel="noopener noreferrer">{{ app()->isLocale('fa') ? 'مشاهده دمو' : 'Live demo' }} ↗</a></div>@endif
                </dl>
            @endif
            <div class="prose" dir="auto">{!! \Illuminate\Support\Str::markdown((string) $product->description, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>

            @if($product->requirements)<div class="prose" dir="auto"><h3>{{ app()->isLocale('fa') ? 'پیش‌نیازها و نصب' : 'Requirements & setup' }}</h3>{{ $product->requirements }}</div>@endif\n            <div class="item-buy">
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
