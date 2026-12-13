@props(['color', 'code', 'titleKey', 'title', 'descKey', 'desc'])

<div class="kard kard--{{ $color === 'limeNeon' ? 'limeNeon' : $color }}"><span class="font-mono font-black text-xs">{{ $code }}</span><h3 class="font-black text-lg mt-2" data-i18n="{{ $titleKey }}">{{ $title }}</h3><p class="text-xs  mt-2 leading-6" data-i18n="{{ $descKey }}">{{ $desc }}</p></div>
