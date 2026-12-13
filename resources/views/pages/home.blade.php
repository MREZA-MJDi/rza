{{--
  HALL (home). Data from HomeController: $projects, $courses, $posts, $products.
  ($services from the controller is no longer used: Workshop copy lives in lang/*/house.php)
--}}
@extends('layouts.house')
@section('room', 'hall')
@section('content')
    @php
        $palette = [['#c0392b'], ['#2e86c1'], ['#8e44ad'], ['#16a085'], ['#d68910'], ['#c2185b']];
        $planets = [['#ffb3a7', '#c0392b'], ['#a7e6ff', '#1f78b4'], ['#d9b3ff', '#6c3fb5'], ['#b8f2c5', '#1e8c4f'], ['#ffe0a3', '#c27a12']];
    @endphp

    <section class="hall-hero">
        <div>
            <span class="kicker">{{ __('house.hall.kicker') }}</span>
            <h1 class="h1">{!! nl2br(e(__('house.hall.title'))) !!}</h1>
            <p class="lead">{{ __('house.hall.lead') }}</p>
            <div class="btn-row" style="margin-top:var(--s-5)">
                <a class="btn" href="{{ route('post') }}">{{ __('house.hall.cta') }}</a>
                <a class="btn btn--ghost" href="{{ route('portfolio.index') }}">{{ __('house.hall.cta2') }}</a>
            </div>
        </div>
        <x-seal class="hall-seal"/>
    </section>

    <section class="doors" aria-label="{{ __('house.nav.label') }}">
        @foreach(config('rooms.items') as $key => $item)
            @if($key !== 'hall')
                <a class="door" data-room="{{ $key }}" href="{{ route($item['route']) }}">
                    <span class="door-ic"><x-icon :name="$item['icon']"/></span>
                    <b>{{ __("house.rooms.{$key}.name") }}</b>
                    <p>{{ __("house.rooms.{$key}.blurb") }}</p>
                </a>
            @endif
        @endforeach
    </section>

    {{-- Library --}}
    <x-hall.strip room="library" :title="__('house.hall.strips.library')" :href="route('portfolio.index')">
        @forelse($projects as $p)
            <a class="pv" href="{{ route('portfolio.show', $p) }}">
                <span class="pv-art screen g-{{ $p->id % 8 }}"></span>
                <b dir="auto">{{ $p->title }}</b>
                <small dir="auto">{{ $p->badge ?: $p->status }}</small>
            </a>
        @empty
            <p class="empty">{{ __('house.library.empty') }}</p>
        @endforelse
    </x-hall.strip>

    {{-- Apothecary --}}
    <x-hall.strip room="apothecary" :title="__('house.hall.strips.apothecary')" :href="route('shop.index')">
        @forelse($products as $p)
            <a class="pv pv--bottle" href="{{ route('shop.show', $p) }}">
                <x-bottle :color="$palette[$p->id % 6][0]"/>
                <b dir="auto">{{ $p->title }}</b>
                <small>{{ number_format($p->price) }} {{ __('house.common.currency') }}</small>
            </a>
        @empty
            <p class="empty">{{ __('house.apothecary.empty') }}</p>
        @endforelse
    </x-hall.strip>

    {{-- Observatory --}}
    <x-hall.strip room="observatory" :title="__('house.hall.strips.observatory')" :href="route('courses.index')">
        @forelse($courses as $c)
            <a class="pv pv--planet" href="{{ route('courses.show', $c) }}">
                <i class="planet" style="--c1:{{ $planets[$c->id % 5][0] }};--c2:{{ $planets[$c->id % 5][1] }}"></i>
                <b dir="auto">{{ $c->title }}</b>
                <small>{{ $c->is_free ? __('house.observatory.free') : __('house.observatory.pro') }}</small>
            </a>
        @empty
            <p class="empty">{{ __('house.observatory.empty') }}</p>
        @endforelse
    </x-hall.strip>

    {{-- Study --}}
    <x-hall.strip room="study" :title="__('house.hall.strips.study')" :href="route('posts.index')">
        @forelse($posts as $post)
            <a class="pv pv--note" href="{{ route('posts.show', $post) }}">
                <small>{{ __("house.study.kinds.{$post->kind}") }}</small>
                <b dir="auto">{{ $post->title }}</b>
                <span dir="auto">{{ $post->excerpt }}</span>
            </a>
        @empty
            <p class="empty">{{ __('house.study.empty') }}</p>
        @endforelse
    </x-hall.strip>
@endsection
