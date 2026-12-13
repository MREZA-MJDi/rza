<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Portfolio') | {{ $S['brand_name'] }}</title>
<meta name="description" content="@yield('description', $S['hero_text'])">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Cormorant+Garamond:ital,wght@0,500;0,700;1,500&family=Inter:wght@400;500;600&display=swap">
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
  @if($S['social_github'])<a href="{{ $S['social_github'] }}" rel="noopener" target="_blank" aria-label="GitHub"><svg viewBox="0 0 24 24"><path d="M9 19c-4 1-4-2-6-2m12 4v-3c0-1 0-2-1-3 3 0 6-2 6-6a5 5 0 0 0-1-3 4 4 0 0 0 0-3s-1 0-3 1a10 10 0 0 0-6 0C8 3 7 3 7 3a4 4 0 0 0 0 3 5 5 0 0 0-1 3c0 4 3 6 6 6-1 1-1 2-1 3v3"/></svg></a> @endif
 </div>
 <div class="cp">{{ $S['copyright'] }}</div>
</footer>
</div>
@stack('scripts')
</body>
</html>
