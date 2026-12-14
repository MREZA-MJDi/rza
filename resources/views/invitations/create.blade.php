@extends('layouts.house')
@section('room', 'studio')
@section('title', app()->isLocale('fa') ? 'ساخت دعوت‌نامه' : 'Create an invitation')
@section('content')
@php($fa = app()->isLocale('fa'))
<style>
.inv-maker{max-width:1080px;margin:34px auto 70px}.inv-maker h1{font-size:clamp(2rem,4vw,3.4rem);margin:.35rem 0}.inv-maker .intro{color:var(--muted,#887d70);max-width:650px;line-height:1.9}.inv-grid{display:grid;grid-template-columns:minmax(0,1.15fr) minmax(280px,.85fr);gap:26px;margin-top:28px}.inv-form{border:1px solid var(--line, #d8d0c4);padding:24px;background:var(--paper,#fff)}.inv-form label{display:block;font-size:.88rem;margin:14px 0 6px}.inv-form input,.inv-form select,.inv-form textarea{width:100%;padding:12px;border:1px solid #cfc6b8;background:transparent;color:inherit;border-radius:4px}.inv-form textarea{min-height:110px}.inv-form .two{display:grid;grid-template-columns:1fr 1fr;gap:14px}.inv-preview{padding:30px;min-height:440px;display:flex;align-items:center;justify-content:center;text-align:center;background:#171c2a;color:#f5e8d0;border:1px solid #a68a62}.inv-preview.ivory{background:#eee3cf;color:#34251d}.inv-preview.rose{background:#4b2938;color:#f7e3e5}.inv-preview .inner{border:1px solid currentColor;padding:30px 20px;width:100%}.inv-preview small{letter-spacing:.18em;text-transform:uppercase}.inv-preview h2{font-size:2rem;margin:22px 0}.inv-preview p{line-height:1.8}.inv-submit{margin-top:20px;padding:13px 22px;background:#a77a48;color:white;border:0;cursor:pointer}@media(max-width:760px){.inv-grid{grid-template-columns:1fr}.inv-form .two{grid-template-columns:1fr}.inv-maker{margin:20px auto 45px}}
</style>
<section class="inv-maker" dir="{{ $fa ? 'rtl' : 'ltr' }}">
    <p class="eyebrow">{{ $fa ? 'INVITATION STUDIO' : 'INVITATION STUDIO' }}</p>
    <h1>{{ $fa ? 'دعوت‌نامه‌ات را بساز.' : 'Make it an invitation.' }}</h1>
    <p class="intro">{{ $fa ? 'جزئیات دورهمی را وارد کن، طرح را انتخاب کن و لینک اختصاصی را با مهمان‌ها به اشتراک بگذار.' : 'Add your event details, choose a visual style, and share a private link with your guests.' }}</p>
    @if($errors->any())<div role="alert" class="alert">{{ $errors->first() }}</div>@endif
    <div class="inv-grid">
        <form class="inv-form" method="POST" action="{{ route('invitations.store') }}">@csrf
            <label>{{ $fa ? 'نوع مراسم' : 'Event type' }}</label>
            <select name="event_type" required><option value="birthday">{{ $fa ? 'تولد' : 'Birthday' }}</option><option value="wedding">{{ $fa ? 'عروسی' : 'Wedding' }}</option><option value="party">{{ $fa ? 'مهمانی' : 'Party' }}</option><option value="gathering">{{ $fa ? 'دورهمی' : 'Get-together' }}</option><option value="other">{{ $fa ? 'مناسبت دیگر' : 'Other' }}</option></select>
            <label>{{ $fa ? 'عنوان دعوت‌نامه' : 'Invitation title' }}</label><input name="title" maxlength="160" required value="{{ old('title') }}" placeholder="{{ $fa ? 'مثلاً یک شب به‌یادماندنی' : 'A night to remember' }}">
            <label>{{ $fa ? 'نام میزبان' : 'Host name' }}</label><input name="host_name" maxlength="120" required value="{{ old('host_name') }}">
            <label>{{ $fa ? 'زمان برگزاری' : 'Date and time' }}</label><input type="datetime-local" name="event_at" required value="{{ old('event_at') }}">
            <label>{{ $fa ? 'محل برگزاری' : 'Venue' }}</label><input name="venue" maxlength="180" value="{{ old('venue') }}">
            <label>{{ $fa ? 'لینک نقشه (اختیاری)' : 'Map link (optional)' }}</label><input type="url" name="map_url" value="{{ old('map_url') }}" placeholder="https://maps.google.com/...">
            <label>{{ $fa ? 'پیام میزبان' : 'A note from the host' }}</label><textarea name="message" maxlength="2000">{{ old('message') }}</textarea>
            <div class="two"><div><label>{{ $fa ? 'تم دعوت‌نامه' : 'Design theme' }}</label><select name="theme" id="inv-theme"><option value="midnight">{{ $fa ? 'شبانه' : 'Midnight' }}</option><option value="ivory">{{ $fa ? 'کاغذی' : 'Ivory' }}</option><option value="rose">{{ $fa ? 'رز' : 'Rose' }}</option></select></div><div><label>{{ $fa ? 'مهلت پاسخ (اختیاری)' : 'RSVP deadline (optional)' }}</label><input type="datetime-local" name="rsvp_deadline" value="{{ old('rsvp_deadline') }}"></div></div>
            <button class="inv-submit" type="submit">{{ $fa ? 'انتشار و ساخت لینک' : 'Publish & create link' }}</button>
        </form>
        <aside class="inv-preview" id="inv-preview"><div class="inner"><small>{{ $fa ? 'شما دعوتید' : 'YOU ARE INVITED' }}</small><h2 id="pv-title">{{ $fa ? 'یک شب به‌یادماندنی' : 'A night to remember' }}</h2><p id="pv-host">{{ $fa ? 'با عشق، میزبان شما' : 'With love, your host' }}</p><p id="pv-date">{{ $fa ? 'زمان برگزاری شما اینجا نمایش داده می‌شود' : 'Your event date appears here' }}</p></div></aside>
    </div>
</section>
<script>
(()=>{const title=document.querySelector('[name=title]'),host=document.querySelector('[name=host_name]'),date=document.querySelector('[name=event_at]'),theme=document.querySelector('#inv-theme');const set=(id,v,fallback)=>document.getElementById(id).textContent=v||fallback;title.addEventListener('input',()=>set('pv-title',title.value,'{{ $fa ? 'یک شب به‌یادماندنی' : 'A night to remember' }}'));host.addEventListener('input',()=>set('pv-host',host.value,'{{ $fa ? 'با عشق، میزبان شما' : 'With love, your host' }}'));date.addEventListener('input',()=>set('pv-date',date.value,''));theme.addEventListener('change',()=>document.getElementById('inv-preview').className='inv-preview '+theme.value)})();
</script>
@endsection
