{{-- OBSERVATORY: every course is a planet. Data: $courses (paginator). --}}
@extends('layouts.house')
@section('room', 'observatory')
@section('title', __('house.rooms.observatory.name'))
@section('description', __('house.observatory.lead'))
@section('content')
    @php
        $planets = [['#ffb3a7', '#c0392b'], ['#a7e6ff', '#1f78b4'], ['#d9b3ff', '#6c3fb5'], ['#b8f2c5', '#1e8c4f'], ['#ffe0a3', '#c27a12']];
    @endphp
    <x-room-head :kicker="__('house.observatory.kicker')" :title="__('house.rooms.observatory.name')" :lead="__('house.observatory.lead')"/>

    <div class="worlds">
        @forelse($courses as $course)
            <a class="world" href="{{ route('courses.show', $course) }}">
                <i class="planet" style="--c1:{{ $planets[$course->id % 5][0] }};--c2:{{ $planets[$course->id % 5][1] }}"></i>
                <span class="badge {{ $course->is_free ? '' : 'badge--ac' }}">{{ $course->is_free ? __('house.observatory.free') : __('house.observatory.pro') }}</span>
                <h2 dir="auto">{{ $course->title }}</h2>
                <p dir="auto">{{ $course->summary }}</p>
            </a>
        @empty
            <p class="empty" style="grid-column:1/-1">{{ __('house.observatory.empty') }}</p>
        @endforelse
    </div>

    {{ $courses->links('partials.pagination') }}
@endsection
