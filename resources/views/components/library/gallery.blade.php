{{--
  Project media: big image (play button opens the live demo) + thumbnail strip.
  Behaviour in public/js/rooms/library.js ([data-gallery]); works as plain images without JS.
  $shots: array of image URLs. $seed: gradient index when there is no image.
--}}
@props(['shots' => [], 'seed' => 0, 'demo' => null, 'title' => ''])
<div class="gallery" data-gallery>
    <div class="gallery-main screen g-{{ $seed }}">
        @if(count($shots))<img data-main src="{{ $shots[0] }}" alt="{{ $title }}">@endif
        @if($demo)
            <a class="play" href="{{ $demo }}" target="_blank" rel="noopener" aria-label="{{ __('house.library.live_demo') }}"><x-icon name="play"/></a>
        @endif
    </div>

    @if(count($shots) > 1)
        <div class="gallery-side">
            <ul class="thumbs">
                @foreach($shots as $i => $src)
                    <li><button type="button" data-shot="{{ $src }}" @if($i === 0) aria-current="true" @endif aria-label="{{ __('house.library.image_n', ['n' => $i + 1]) }}"><img src="{{ $src }}" alt="" loading="lazy"></button></li>
                @endforeach
            </ul>
            <div class="gallery-pager">
                <button type="button" data-prev aria-label="{{ __('house.common.prev') }}"><x-icon name="chev-left" class="flip-rtl"/></button>
                <span data-count>1 / {{ count($shots) }}</span>
                <button type="button" data-next aria-label="{{ __('house.common.next') }}"><x-icon name="chev-right" class="flip-rtl"/></button>
            </div>
        </div>
    @endif
</div>
