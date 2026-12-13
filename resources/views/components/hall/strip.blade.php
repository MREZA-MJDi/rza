{{-- A band on the Hall that wears another room's palette (data-room) as a preview. --}}
@props(['room', 'title', 'href'])
<section class="strip" data-room="{{ $room }}">
    <div class="strip-head">
        <h2 class="h2">{{ $title }}</h2>
        <a class="link-arrow" href="{{ $href }}">{{ __('house.common.enter') }} <x-icon name="arrow-right" class="flip-rtl"/></a>
    </div>
    <div class="strip-body">{{ $slot }}</div>
</section>
