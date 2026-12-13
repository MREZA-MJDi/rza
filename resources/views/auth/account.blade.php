@extends('layouts.base')

@section('room', 'library')
@php $fa = app()->isLocale('fa'); @endphp
@section('title', $fa ? 'حساب کاربری' : 'My account')
@push('head')
    <link rel="stylesheet" href="{{ asset('rza-portfolio/assets/css/style.css') }}?v=5">
    <meta name="robots" content="noindex,nofollow">
    <style>
        .account-shell{min-height:100vh;display:grid;place-items:center;padding:32px 18px}
        .account-card{width:min(100%,620px);padding:clamp(24px,5vw,42px);border:1px solid var(--edge);border-radius:12px;background:linear-gradient(145deg,#1b140f,#0f0a07);box-shadow:inset 0 0 0 4px #0b0806,0 24px 70px #0009}
        .account-card h1{font-size:clamp(30px,5vw,42px);margin:14px 0}
        .account-muted{color:var(--mu);line-height:1.9}
        .account-row{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;padding:16px 0;border-bottom:1px solid var(--edge)}
        .account-row span{color:var(--mu)}
        .account-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:28px}
        .account-actions a,.account-actions button{padding:11px 18px;border:1px solid var(--gold);border-radius:6px;background:transparent;color:var(--tx);font:inherit}
        .account-actions a.primary{background:linear-gradient(#f3bd6c,#c98a3e);color:#2a1a08}
    </style>
@endpush
@section('body')
<div class="account-shell">
    <main class="account-card">
        <a href="{{ route('home') }}" style="color:var(--gold);font:600 30px var(--serif)">RZA</a>
        <h1>{{ $fa ? 'حساب کاربری شما' : 'Your account' }}</h1>
        <p class="account-muted">{{ $fa ? 'از این بخش وضعیت ورود و اطلاعات پایه حساب خود را مشاهده می‌کنید.' : 'Manage your basic account details here.' }}</p>
        <div class="account-row"><span>{{ $fa ? 'نام' : 'Name' }}</span><strong>{{ auth()->user()->name }}</strong></div>
        <div class="account-row"><span>{{ $fa ? 'ایمیل' : 'Email' }}</span><strong dir="ltr">{{ auth()->user()->email }}</strong></div>
        <div class="account-actions">
            <a class="primary" href="{{ route('shop.index') }}">{{ $fa ? 'مشاهده محصولات' : 'Browse products' }}</a>
            <a href="{{ route('portfolio.index') }}">{{ $fa ? 'نمونه‌کارها' : 'Portfolio' }}</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">{{ $fa ? 'خروج از حساب' : 'Sign out' }}</button></form>
        </div>
    </main>
</div>
@endsection
