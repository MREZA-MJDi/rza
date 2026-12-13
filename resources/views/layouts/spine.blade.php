{{--
  SPINE LAYOUT (Library only): a leather "book spine" sidebar replaces the top header.
  The spine holds the rooms navigation, so there is no duplicated menu on these pages.
  Settings from the admin ($S) are optional here: they exist on portfolio.* pages (AppServiceProvider composer).
--}}
@extends('layouts.base')

@section('body')
    @include('partials.library-props')

    <div class="lib-shell">
        @include('partials.spine', ['room' => $room])

        <div class="lib-main">
            <main id="main" class="lib-content">
                <x-flash/>
                @yield('content')
            </main>

            <footer class="lib-foot">
                <span>{{ $S['copyright'] ?? ('© ' . date('Y') . ' ' . __('house.brand.full') . '. ' . __('house.common.rights')) }}</span>
                <span>{{ $S['footer_tagline'] ?? __('house.library.footer_tagline') }}</span>
            </footer>
        </div>
    </div>
@endsection
