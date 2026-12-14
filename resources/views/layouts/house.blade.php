{{-- HOUSE LAYOUT: sticky header with the rooms, content, footer. Used by every room except the Library. --}}
@extends('layouts.base')

@php
    // layouts.base computes its own $room; that variable is not shared back into this
    // extending view. Resolve the page's declared room here for the header as well.
    $room = trim($__env->yieldContent('room')) ?: 'hall';
@endphp

@section('body')
    @include('partials.header', ['room' => $room])

    <main id="main" class="wrap">
        <x-flash/>
        @yield('content')
    </main>

    @include('partials.footer')
@endsection
