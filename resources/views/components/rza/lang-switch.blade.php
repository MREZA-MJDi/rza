@php
    $isFa = app()->getLocale() === 'fa';
    $target = $isFa ? 'en' : 'fa';
@endphp
<a class="rza-lang-switch" href="{{ route('lang.switch', $target) }}" hreflang="{{ $target }}" lang="{{ $target }}" aria-label="{{ __('rza.nav.language') }}">{{ $isFa ? 'EN' : 'فارسی' }}</a>
