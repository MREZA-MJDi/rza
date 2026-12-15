<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Portfolio') | {{ $S['brand_name'] }}</title>
<meta name="description" content="@yield('description', $S['hero_text'])">
<link rel="stylesheet" href="{{ asset('css/rza-portfolio-fonts.css') }}">
<link rel="stylesheet" href="{{ asset('css/portfolio.css') }}">
</head>
<body>
<div class="w">
<header class="pn top">
 <a class="logo" href="{{ url('/') }}"><span class="mk">R<b>Z</b>A</span><span class="brand h">{{ $S['brand_name'] }}</span></a>
 <nav aria-label="Main">
  @foreach(\App\Models\Setting::lines($S['nav_items']) as [$label, $href])
   <a href="{{ $href ?: '#' }}" @class(['on' => $label === $S['nav_active']])>{{ $label }}</a>
  @endforeach
 </nav>
 <a class="btn" href="{{ $S['talk_url'] ?: '#' }}">{{ $S['talk_label'] }} &#10148;</a>
</header>

@yield('content')

<footer class="pn">
 <div class="logo"><span class="mk">R<b>Z</b>A</span><div><span class="h" style="font-size:13px">{{ $S['brand_name'] }}</span><small>{{ $S['footer_tagline'] }}</small></div></div>
 <div class="soc">
  @if($S['social_instagram'])<a href="{{ $S['social_instagram'] }}" rel="noopener" target="_blank" aria-label="Instagram"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6"/></svg></a>@endif
  @if($S['social_telegram'])<a href="{{ $S['social_telegram'] }}" rel="noopener" target="_blank" aria-label="Telegram"><svg viewBox="0 0 24 24"><path d="M21 4 3 11l5 2 2 6 3-4 5 4zM8 13l9-6"/></svg></a> @endif
  @if($S['social_linkedin'])<a href="{{ $S['social_linkedin'] }}" rel="noopener" target="_blank" aria-label="LinkedIn"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M8 10v7M8 7v.01M12 17v-7M12 13c0-4 5-4 5 0v4"/></svg></a> @endif
  @if($S['social_youtube'])<a href="{{ $S['social_youtube'] }}" rel="noopener" target="_blank" aria-label="YouTube"><svg viewBox="0 0 24 24"><rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3z"/></svg></a> @endif
</div>
 <div class="cp">{{ $S['copyright'] }}</div>
</footer>
</div>
@stack('scripts')
</body>
</html>
