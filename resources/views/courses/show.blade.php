{{-- A course = a constellation; each lesson = a star. Data: $course (with lessons, product). --}}
@extends('layouts.house')
@section('room', 'observatory')
@section('title', $course->title)
@section('description', $course->summary)
@section('content')
    @php
        $planets = [['#ffb3a7', '#c0392b'], ['#a7e6ff', '#1f78b4'], ['#d9b3ff', '#6c3fb5'], ['#b8f2c5', '#1e8c4f'], ['#ffe0a3', '#c27a12']];
        $open = $course->unlocked();
        $lessons = $course->lessons;
        $total = count($lessons);

        // Star layout: snake over rows of 6 so any number of lessons fits.
        $cols = 6; $gap = 108; $rows = max(1, (int) ceil($total / $cols));
        $x0 = (640 - (min($total, $cols) - 1) * $gap) / 2;
        $wave = [20, -14, 12, -20, 8, -10];
        $pts = [];
        foreach ($lessons as $i => $lesson) {
            $row = intdiv($i, $cols);
            $col = $i % $cols;
            if ($row % 2) { $col = min($total - $row * $cols, $cols) - 1 - $col; }
            $pts[$i] = [round($x0 + $col * $gap), 60 + $row * 110 + $wave[$i % 6]];
        }
    @endphp

    <a class="back" href="{{ route('courses.index') }}"><x-icon name="arrow-left" class="flip-rtl"/> {{ __('house.rooms.observatory.name') }}</a>

    <header class="course-head">
        <i class="planet" style="--c1:{{ $planets[$course->id % 5][0] }};--c2:{{ $planets[$course->id % 5][1] }}"></i>
        <div>
            <span class="badge {{ $course->is_free ? '' : 'badge--ac' }}">{{ $course->is_free ? __('house.observatory.free') : __('house.observatory.pro') }}</span>
            <h1 class="h1" dir="auto">{{ $course->title }}</h1>
            @if($course->summary)<p class="lead" dir="auto">{{ $course->summary }}</p>@endif
        </div>
    </header>

    @if($course->body)
        <div class="prose" dir="auto" style="max-width:48rem">{!! \Illuminate\Support\Str::markdown((string) $course->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
    @endif

    @if(! $course->is_free && ! $open)
        <div class="panel gate">
            <p><x-icon name="lock"/> {{ __('house.observatory.paid_notice') }}</p>
            @if($course->product)
                <a class="btn" href="{{ route('shop.show', $course->product) }}">{{ __('house.observatory.buy') }} · {{ number_format($course->product->price) }} {{ __('house.common.currency') }}</a>
            @endif
        </div>
    @endif

    @if($total)
        <section class="panel sky-panel" data-course="{{ $course->slug }}" data-total="{{ $total }}" data-progress-label="{{ __('house.observatory.progress') }}">
            <h2 class="h2">{{ __('house.observatory.constellation') }}</h2>
            <p class="muted small" data-progress aria-live="polite">{{ __('house.observatory.progress', ['n' => 0, 'total' => $total]) }}</p>
            <svg class="sky" viewBox="0 0 640 {{ 70 + $rows * 110 }}" role="group" aria-label="{{ __('house.observatory.constellation') }}">
                <polyline points="{{ implode(' ', array_map(fn ($p) => $p[0] . ',' . $p[1], $pts)) }}"/>
                @foreach($lessons as $i => $lesson)
                    @php $locked = ! ($open || $lesson->is_preview); @endphp
                    <a href="{{ route('courses.lesson', [$course, $lesson->slug]) }}" class="star {{ $locked ? 'is-locked' : '' }}" data-lesson="{{ $lesson->slug }}" aria-label="{{ $i + 1 }}. {{ $lesson->title }}">
                        <circle cx="{{ $pts[$i][0] }}" cy="{{ $pts[$i][1] }}" r="11"/>
                        <text x="{{ $pts[$i][0] }}" y="{{ $pts[$i][1] + 30 }}" text-anchor="middle">{{ $i + 1 }}. {{ \Illuminate\Support\Str::limit($lesson->title, 16) }}</text>
                    </a>
                @endforeach
            </svg>
        </section>

        <ol class="lessons">
            @foreach($lessons as $i => $lesson)
                <li>
                    <a href="{{ route('courses.lesson', [$course, $lesson->slug]) }}" data-lesson="{{ $lesson->slug }}">
                        <span><b>{{ $i + 1 }}.</b> <span dir="auto">{{ $lesson->title }}</span></span>
                        <small>@if($open || $lesson->is_preview){{ __('house.observatory.open') }}@else<x-icon name="lock"/> {{ __('house.observatory.locked') }}@endif</small>
                    </a>
                </li>
            @endforeach
        </ol>
    @endif
@endsection
