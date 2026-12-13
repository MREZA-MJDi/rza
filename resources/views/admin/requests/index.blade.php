@extends('admin.layout')
@section('title', 'درخواست پروژه')
@section('content')
<h1 class="text-2xl font-black">📩 درخواست‌های پروژه</h1>
<div class="flex flex-wrap gap-2 text-sm font-bold">
    <a href="{{ route('admin.requests.index') }}" class="px-3 py-1.5 rounded-lg {{ $status ? 'bg-white/10' : 'bg-limeNeon text-void' }}">همه</a>
    @foreach(\App\Models\ServiceRequest::STATUSES as $k => $label)
        <a href="{{ route('admin.requests.index', ['status' => $k]) }}" class="px-3 py-1.5 rounded-lg {{ $status === $k ? 'bg-limeNeon text-void' : 'bg-white/10' }}">{{ $label }}</a>
    @endforeach
</div>
<div class="space-y-2">
    @forelse($rows as $r)
        <a href="{{ route('admin.requests.show', $r) }}" class="block bg-white/5 border border-white/10 rounded-xl p-4 hover:border-limeNeon">
            <div class="flex justify-between gap-3 text-sm"><b>{{ $r->name }} • {{ $r->service }}</b><span class="text-gray-300">{{ \App\Models\ServiceRequest::STATUSES[$r->status] }}</span></div>
            <p class="text-xs text-gray-400 mt-1">{{ \Illuminate\Support\Str::limit($r->message, 140) }}</p>
        </a>
    @empty<p class="text-gray-400 text-sm">درخواستی نیست.</p>@endforelse
</div>
{{ $rows->links() }}
@endsection
