@extends('layouts.base')

@section('room', 'library')
@php
    $fa = app()->isLocale('fa');
    $register = $mode === 'register';
    $title = $register ? ($fa ? 'ساخت حساب کاربری' : 'Create your account') : ($fa ? 'ورود به حساب' : 'Sign in');
@endphp
@section('title', $title)

@push('head')
    <link rel="stylesheet" href="{{ asset('rza-portfolio/assets/css/style.css') }}?v=5">
    <meta name="robots" content="noindex,nofollow">
    <style>
        .account-shell{min-height:100vh;display:grid;place-items:center;padding:32px 18px}
        .account-card{width:min(100%,480px);padding:clamp(24px,5vw,42px);border:1px solid var(--edge);border-radius:12px;background:linear-gradient(145deg,#1b140f,#0f0a07);box-shadow:inset 0 0 0 4px #0b0806,0 24px 70px #0009}
        .account-brand{display:flex;align-items:center;justify-content:space-between;margin-bottom:32px}
        .account-brand strong{font:600 30px var(--serif);color:#e8c898;letter-spacing:.08em}
        .account-brand a,.account-links a{color:var(--gold)}
        .account-card h1{font-size:clamp(30px,5vw,40px);margin-bottom:8px}
        .account-lead{color:var(--mu);margin-bottom:26px}
        .account-form{display:grid;gap:16px}
        .account-form label{display:grid;gap:7px;color:var(--tx);font-size:13px}
        .account-form input{width:100%;padding:12px 14px;border:1px solid var(--edge);border-radius:6px;background:#120b09;color:var(--tx);font:inherit}
        .account-form button{margin-top:5px;padding:13px 18px;border:1px solid #f3bd6c;border-radius:6px;background:linear-gradient(#f3bd6c,#c98a3e);color:#2a1a08;font-weight:700}
        .account-error{padding:12px 14px;border:1px solid #a85b42;background:#4b2019;color:#ffe0d3;border-radius:6px;font-size:13px}
        .account-links{display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:24px;padding-top:20px;border-top:1px solid var(--edge);font-size:13px}
        .account-note{margin-top:18px;color:var(--mu);font-size:12px;line-height:1.8}
    </style>
@endpush

@section('body')
<div class="account-shell">
    <main class="account-card">
        <div class="account-brand">
            <a href="{{ route('home') }}"><strong>RZA</strong></a>
            <a href="{{ url('/lang/' . ($fa ? 'en' : 'fa')) }}">{{ $fa ? 'English' : 'فارسی' }}</a>
        </div>
        <h1>{{ $title }}</h1>
        <p class="account-lead">
            {{ $register
                ? ($fa ? 'برای پیگیری درخواست‌ها و استفاده از خدمات RZA حساب خود را بسازید.' : 'Create an account to keep your RZA activity in one place.')
                : ($fa ? 'برای ادامه و دسترسی به حساب کاربری وارد شوید.' : 'Sign in to continue to your account.') }}
        </p>

        @if($errors->any())
            <div class="account-error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form class="account-form" method="POST" action="{{ $register ? route('register.store') : route('login.store') }}">
            @csrf
            @if($register)
                <label>{{ $fa ? 'نام و نام خانوادگی' : 'Full name' }}
                    <input type="text" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="120">
                </label>
            @endif
            <label>{{ $fa ? 'ایمیل' : 'Email address' }}
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" dir="ltr" required>
            </label>
            <label>{{ $fa ? 'رمز عبور' : 'Password' }}
                <input type="password" name="password" autocomplete="{{ $register ? 'new-password' : 'current-password' }}" dir="ltr" required>
            </label>
            @if($register)
                <label>{{ $fa ? 'تکرار رمز عبور' : 'Confirm password' }}
                    <input type="password" name="password_confirmation" autocomplete="new-password" dir="ltr" required>
                </label>
            @else
                <label style="display:flex;align-items:center;grid-template-columns:auto 1fr">
                    <input type="checkbox" name="remember" value="1" style="width:auto">
                    {{ $fa ? 'مرا به خاطر بسپار' : 'Remember me' }}
                </label>
            @endif
            <button type="submit">{{ $register ? ($fa ? 'ساخت حساب' : 'Create account') : ($fa ? 'ورود به حساب' : 'Sign in') }}</button>
        </form>

        <div class="account-links">
            @if($register)
                <span>{{ $fa ? 'قبلاً حساب ساخته‌اید؟' : 'Already have an account?' }} <a href="{{ route('login') }}">{{ $fa ? 'وارد شوید' : 'Sign in' }}</a></span>
            @else
                <span>{{ $fa ? 'حساب ندارید؟' : 'New to RZA?' }} <a href="{{ route('register') }}">{{ $fa ? 'ثبت‌نام کنید' : 'Create an account' }}</a></span>
            @endif
            <a href="{{ route('home') }}">{{ $fa ? 'بازگشت به سایت' : 'Back to website' }}</a>
        </div>
        <p class="account-note">{{ $fa ? 'حساب کاربری مشتری از پنل مدیریت جداست. اطلاعات ورود پنل مدیریت در این صفحه پذیرفته نمی‌شود.' : 'Customer accounts are separate from the admin panel. Administrator credentials cannot be used here.' }}</p>
    </main>
</div>
@endsection
