@extends('admin.layout')
@section('title', 'درخواست #' . $r->id)
@section('content')
<a href="{{ route('admin.requests.index') }}" class="text-limeNeon text-sm font-bold">→ درخواست‌ها</a>
<h1 class="text-2xl font-black">درخواست #{{ $r->id }} — {{ $r->name }}</h1>
<div class="bg-white/5 border border-white/15 rounded-xl p-5 space-y-2 text-sm max-w-3xl">
    <div>تماس: <b dir="auto">{{ $r->contact }}</b></div>
    <div>خدمت: {{ $r->service ?? '—' }} • بودجه: {{ $r->budget ?? '—' }}</div>
    <p class="whitespace-pre-line leading-7 pt-2">{{ $r->message }}</p>
</div>
<form method="POST" action="{{ route('admin.requests.update', $r) }}" class="max-w-3xl space-y-3 bg-white/5 border border-white/15 rounded-xl p-5">
    @csrf
    <label class="block text-xs font-bold text-gray-300">وضعیت
        <select name="status" class="fld mt-1">@foreach(\App\Models\ServiceRequest::STATUSES as $k => $label)<option value="{{ $k }}" @selected($r->status === $k)>{{ $label }}</option>@endforeach</select>
    </label>
    <label class="block text-xs font-bold text-gray-300">یادداشت داخلی<textarea name="admin_note" rows="4" class="fld mt-1">{{ $r->admin_note }}</textarea></label>
    <button class="btn-lime">ذخیره</button>
</form>
@endsection
