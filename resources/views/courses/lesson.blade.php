{{-- One lesson. Data from CourseController@lesson: $course, $lesson, $allowed (bool). --}}
@extends('layouts.house')
@section('room', 'observatory')
@section('title', $lesson->title . ' | ' . $course->title)
@section('content')
    @php
        $prev = null; $next = null; $found = false;
        foreach ($course->lessons as $item) {
            if ($found) { $next = $item; break; }
            if ($item->id === $lesson->id) { $found = true; } else { $prev = $item; }
        }
    @endphp

    <a class="back" href="{{ route('courses.show', $course) }}"><x-icon name="arrow-left" class="flip-rtl"/> <span dir="auto">{{ $course->title }}</span></a>

    <article class="lesson" data-course="{{ $course->slug }}" data-lesson="{{ $lesson->slug }}">
        <h1 class="h1" dir="auto" style="font-size:var(--fs-2xl)">{{ $lesson->title }}</h1>

        @if($allowed)
            @if($lesson->video_url)
                <div class="video">
                    @if(\Illuminate\Support\Str::endsWith(strtok($lesson->video_url, '?'), '.mp4'))
                        <video src="{{ $lesson->video_url }}" controls></video>
                    @else
                        <iframe src="{{ $lesson->video_url }}" allowfullscreen loading="lazy" title="{{ $lesson->title }}"></iframe>
                    @endif
                </div>
            @endif

            <div class="prose" dir="auto">{!! \Illuminate\Support\Str::markdown((string) $lesson->content, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>

            <button class="btn btn--ghost light-star" type="button" data-complete aria-pressed="false"
                    data-on="{{ __('house.observatory.lit') }}" data-off="{{ __('house.observatory.light') }}">
                <x-icon name="star"/> <span>{{ __('house.observatory.light') }}</span>
            </button>
        @else
            <div class="panel gate">
                <p><x-icon name="lock"/> {{ __('house.observatory.lesson_locked') }}</p>
                @if($course->product)<a class="btn" href="{{ route('shop.show', $course->product) }}">{{ __('house.observatory.buy') }}</a>@endif
            </div>
        @endif

        <nav class="lesson-nav" aria-label="{{ __('house.observatory.lessons') }}">
            @if($prev)<a href="{{ route('courses.lesson', [$course, $prev->slug]) }}"><x-icon name="arrow-left" class="flip-rtl"/> <span dir="auto">{{ $prev->title }}</span></a>@else<span></span>@endif
            @if($next)<a href="{{ route('courses.lesson', [$course, $next->slug]) }}"><span dir="auto">{{ $next->title }}</span> <x-icon name="arrow-right" class="flip-rtl"/></a>@endif
        </nav>
    </article>
@endsection
