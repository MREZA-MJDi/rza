{{-- Standard room header: kicker, title, lead (+ optional slot for actions). --}}
@props(['kicker' => null, 'title', 'lead' => null, 'tag' => 'h1'])
<header {{ $attributes->merge(['class' => 'room-head']) }}>
    @if($kicker)<span class="kicker">{{ $kicker }}</span>@endif
    <{{ $tag }} class="h1">{{ $title }}</{{ $tag }}>
    @if($lead)<p class="lead">{{ $lead }}</p>@endif
    {{ $slot }}
</header>
