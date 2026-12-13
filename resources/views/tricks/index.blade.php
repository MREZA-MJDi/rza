{{-- STUDY: sticky notes pinned to the desk. Data: $posts (paginator of Post). --}}
@extends('layouts.house')
@section('room', 'study')
@section('title', __('house.rooms.study.name'))
@section('description', __('house.study.lead'))
@section('content')
    @php
        $kinds = array_values(array_unique(array_map(fn ($post) => $post->kind, $posts->items())));
    @endphp
    <x-room-head :kicker="__('house.study.kicker')" :title="__('house.rooms.study.name')" :lead="__('house.study.lead')"/>

    @if(count($kinds) > 1)
        <div class="chips" id="chips" role="group" aria-label="{{ __('house.study.filter') }}">
            <button class="chip" type="button" data-kind="all" aria-pressed="true">{{ __('house.common.all') }}</button>
            @foreach($kinds as $kind)
                <button class="chip" type="button" data-kind="{{ $kind }}" aria-pressed="false">{{ __("house.study.kinds.{$kind}") }}</button>
            @endforeach
        </div>
    @endif

    <div class="notes" id="notes">
        @forelse($posts as $i => $post)
            <article class="nt nt--{{ $post->kind }}" data-kind="{{ $post->kind }}" style="--r:{{ (($i % 3) - 1) * 1.6 }}deg">
                <em>{{ __("house.study.kinds.{$post->kind}") }}@if($post->published_at) · {{ $post->published_at->format('Y-m-d') }}@endif</em>
                <h2><a href="{{ route('posts.show', $post) }}" dir="auto">{{ $post->title }}</a></h2>
                @if($post->excerpt)<p dir="auto">{{ $post->excerpt }}</p>@endif
            </article>
        @empty
            <p class="empty" style="grid-column:1/-1">{{ __('house.study.empty') }}</p>
        @endforelse
    </div>

    {{ $posts->links('partials.pagination') }}
@endsection
