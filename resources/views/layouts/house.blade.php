{{-- HOUSE LAYOUT: sticky header with the rooms, content, footer. Used by every room except the Library. --}}
@extends('layouts.base')

@section('body')
    @include('partials.header', ['room' => $room])

    <main id="main" class="wrap">
        <x-flash/>
        @yield('content')
    </main>

    @include('partials.footer')
@endsection
