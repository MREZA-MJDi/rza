@extends('layouts.house')
@section('room', 'studio')
@section('title', $invitation->title)
@section('content')
@php($fa = app()->isLocale('fa'))
<style>.public-invite{max-width:720px;margin:50px auto;padding:24px}.invite-paper{padding:clamp(28px,6vw,65px);text-align:center;border:1px solid #b99a70;background:#171c2a;color:#f5e8d0}.invite-paper.ivory{background:#eee3cf;color:#34251d}.invite-paper.rose{background:#4b2938;color:#f7e3e5}.invite-paper h1{font-size:clamp(2rem,5vw,3.6rem);margin:24px 0}.invite-paper p{line-height:1.9}.invite-rsvp{margin-top:25px;padding:24px;border:1px solid var(--line,#ddd)}.invite-rsvp label{display:block;margin:12px 0 5px}.invite-rsvp input,.invite-rsvp select,.invite-rsvp textarea{width:100%;padding:11px;border:1px solid #cfc6b8;background:transparent;color:inherit}.invite-rsvp button{margin-top:16px;padding:12px 20px;background:#a77a48;color:white;border:0}</style>
<section class="public-invite" dir="{{ $fa ? 'rtl' : 'ltr' }}">
    <article class="invite-paper {{ $invitation->theme }}">
        <small>{{ $fa ? 'شما با افتخار دعوتید' : 'YOU ARE INVITED' }}</small>
        <h1>{{ $invitation->title }}</h1>
        <p>{{ $fa ? 'میزبان' : 'Hosted by' }} {{ $invitation->host_name }}</p>
        <p>{{ $invitation->event_at->format('Y-m-d · H:i') }}</p>
        @if($invitation->venue)<p>{{ $invitation->venue }}</p>@endif
        @if($invitation->map_url)<p><a href="{{ $invitation->map_url }}" target="_blank" rel="noopener noreferrer">{{ $fa ? 'مشاهده مسیر روی نقشه' : 'Open map directions' }}</a></p>@endif
        @if($invitation->message)<p>{{ $invitation->message }}</p>@endif
    </article>
    <div class="invite-rsvp">
        @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
        <h2>{{ $fa ? 'در مراسم همراه ما هستی؟' : 'Will you join us?' }}</h2>
        @if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
        <form method="POST" action="{{ route('invitations.respond',$invitation->slug) }}">@csrf
            <label>{{ $fa ? 'نام شما' : 'Your name' }}</label><input name="guest_name" maxlength="120" required>
            <label>{{ $fa ? 'شماره تماس (اختیاری)' : 'Phone (optional)' }}</label><input name="phone" maxlength="30">
            <label>{{ $fa ? 'پاسخ شما' : 'Your response' }}</label><select name="response" required><option value="yes">{{ $fa ? 'حتماً می‌آیم' : 'Gladly attending' }}</option><option value="maybe">{{ $fa ? 'هنوز مطمئن نیستم' : 'Not sure yet' }}</option><option value="no">{{ $fa ? 'متأسفانه نمی‌رسم' : 'Cannot attend' }}</option></select>
            <label>{{ $fa ? 'تعداد نفرات' : 'Number of guests' }}</label><input type="number" name="guest_count" min="1" max="20" value="1" required>
            <label>{{ $fa ? 'پیام (اختیاری)' : 'Note (optional)' }}</label><textarea name="note" maxlength="500"></textarea>
            <button type="submit">{{ $fa ? 'ثبت پاسخ' : 'Send response' }}</button>
        </form>
    </div>
</section>
@endsection
