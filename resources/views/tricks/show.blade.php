{{-- One note on the desk. Data: $post. --}}
@extends('layouts.house')
@section('room', 'study')
@section('title', $post->title)
@section('description', $post->excerpt)
@section('content')
    <a class="back" href="{{ route('posts.index') }}"><x-icon name="arrow-left" class="flip-rtl"/> {{ __('house.rooms.study.name') }}</a>

    <article class="desk">
        <span class="pin" aria-hidden="true"></span>
        <p class="kicker">{{ __("house.study.kinds.{$post->kind}") }}@if($post->published_at) · {{ $post->published_at->format('Y-m-d') }}@endif</p>
        <h1 class="h1" dir="auto" style="font-size:var(--fs-2xl)">{{ $post->title }}</h1>
        @if($post->cover)<img class="desk-cover" src="{{ asset('storage/' . $post->cover) }}" alt="{{ $post->title }}">@endif
        <div class="prose" dir="auto">{!! \Illuminate\Support\Str::markdown((string) $post->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
    </article>
@endsection
