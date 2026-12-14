@extends('layouts.house')
@section('room', 'studio')
@section('title', app()->isLocale('fa') ? 'دعوت‌نامه‌های من' : 'My invitations')
@section('content')
@php($fa = app()->isLocale('fa'))
<section style="max-width:1080px;margin:35px auto 70px" dir="{{ $fa ? 'rtl' : 'ltr' }}">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap"><div><p class="eyebrow">INVITATION STUDIO</p><h1>{{ $fa ? 'دعوت‌نامه‌های من' : 'My invitations' }}</h1></div><a class="btn" href="{{ route('invitations.create') }}">{{ $fa ? 'ساخت دعوت‌نامه جدید' : 'Create invitation' }}</a></div>
    <div class="shelf" style="margin-top:24px">
    @forelse($invitations as $invitation)
        <article class="card" style="padding:20px;border:1px solid var(--line,#ddd);background:var(--paper,#fff)">
            <small>{{ strtoupper($invitation->event_type) }} · {{ $invitation->event_at->format('Y-m-d H:i') }}</small>
            <h2>{{ $invitation->title }}</h2><p>{{ $invitation->host_name }} · {{ $invitation->responses_count }} {{ $fa ? 'پاسخ' : 'responses' }}</p>
            <a href="{{ route('invitations.show',$invitation->slug) }}">{{ $fa ? 'مشاهده لینک دعوت' : 'Open invitation' }}</a>
            <button type="button" onclick="navigator.clipboard.writeText('{{ route('invitations.show',$invitation->slug) }}')">{{ $fa ? 'کپی لینک' : 'Copy link' }}</button>
            @if($invitation->responses->isNotEmpty())
                <details style="margin-top:14px"><summary>{{ $fa ? 'مشاهده پاسخ مهمان‌ها' : 'View guest replies' }}</summary>
                    <ul style="margin-top:10px;padding-inline-start:20px">
                    @foreach($invitation->responses as $reply)
                        <li>{{ $reply->guest_name }} — {{ ['yes' => ($fa ? 'می‌آیم' : 'Attending'), 'no' => ($fa ? 'نمی‌آیم' : 'Declined'), 'maybe' => ($fa ? 'شاید' : 'Maybe')][$reply->response] }} · {{ $reply->guest_count }} {{ $fa ? 'نفر' : 'guests' }} @if($reply->note) — {{ $reply->note }} @endif</li>
                    @endforeach
                    </ul>
                </details>
            @endif
        </article>
    @empty
        <p>{{ $fa ? 'هنوز دعوت‌نامه‌ای نساخته‌ای.' : 'You have not created an invitation yet.' }}</p>
    @endforelse
    </div>
    {{ $invitations->links() }}
</section>
@endsection
