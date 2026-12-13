@php $fa = app()->isLocale('fa'); @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $fa ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $fa ? 'ورود مدیر' : 'Administrator sign in' }} | {{ config('studio.name') }}</title>
    <link rel="stylesheet" href="{{ asset('rza-portfolio/assets/css/style.css') }}?v=4">
    <style>
        body{display:grid;place-items:center;min-height:100vh;padding:24px}
        .admin-access{width:min(100%,460px);padding:clamp(24px,5vw,40px);border:1px solid var(--edge);border-radius:12px;background:linear-gradient(145deg,#1b140f,#0f0a07);box-shadow:inset 0 0 0 4px #0b0806,0 24px 70px #0009}
        .admin-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:28px}
        .admin-top strong{font:600 30px var(--serif);color:#e8c898}
        .admin-access h1{font-size:clamp(28px,5vw,38px);margin-bottom:8px}
        .admin-access p{color:var(--mu);margin-bottom:22px}
        .admin-form{display:grid;gap:15px}
        .admin-form label{display:grid;gap:7px;color:var(--tx);font-size:13px}
        .admin-form input{padding:12px 14px;border:1px solid var(--edge);border-radius:6px;background:#120b09;color:var(--tx);font:inherit}
        .admin-form button{padding:13px;border:1px solid #f3bd6c;border-radius:6px;background:linear-gradient(#f3bd6c,#c98a3e);color:#2a1a08;font-weight:700}
        .admin-error{padding:12px;border:1px solid #a85b42;background:#4b2019;color:#ffe0d3;border-radius:6px;font-size:13px;margin-bottom:16px}
        .admin-foot{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:22px;padding-top:18px;border-top:1px solid var(--edge);font-size:13px}
        .admin-foot a{color:var(--gold)}
    </style>
</head>
<body>
<main class="admin-access">
    <div class="admin-top">
        <a href="{{ route('home') }}"><strong>RZA</strong></a>
        <a href="{{ url('/lang/' . ($fa ? 'en' : 'fa')) }}">{{ $fa ? 'English' : 'فارسی' }}</a>
    </div>
    <h1>{{ $fa ? 'ورود مدیر' : 'Administrator sign in' }}</h1>
    <p>{{ $fa ? 'این بخش مخصوص مدیریت سایت است و از حساب مشتری جداست.' : 'This area is for site administrators and is separate from customer accounts.' }}</p>
    @if($errors->any())<div class="admin-error" role="alert">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('admin.login') }}" class="admin-form">
        @csrf
        <label>{{ $fa ? 'ایمیل مدیر' : 'Administrator email' }}
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" dir="ltr">
        </label>
        <label>{{ $fa ? 'رمز عبور' : 'Password' }}
            <input type="password" name="password" required autocomplete="current-password" dir="ltr">
        </label>
        <label style="display:flex;align-items:center;grid-template-columns:auto 1fr">
            <input type="checkbox" name="remember" value="1" style="width:auto">
            {{ $fa ? 'مرا به خاطر بسپار' : 'Remember me' }}
        </label>
        <button type="submit">{{ $fa ? 'ورود به پنل مدیریت' : 'Sign in to admin' }}</button>
    </form>
    <div class="admin-foot">
        <a href="{{ route('login') }}">{{ $fa ? 'ورود کاربران' : 'Customer sign in' }}</a>
        <a href="{{ route('home') }}">{{ $fa ? 'بازگشت به سایت' : 'Back to website' }}</a>
    </div>
</main>
</body>
</html>
