@extends('admin.layout')
@section('title', 'داشبورد')
@section('content')
<h1 class="text-2xl font-black">داشبورد</h1>
<div class="grid grid-cols-2 lg:grid-cols-5 gap-3">
    @foreach($stats as $label => $value)
        <div class="bg-white/5 border border-white/15 rounded-xl p-4"><div class="text-xs text-gray-400">{{ $label }}</div><div class="text-2xl font-black text-limeNeon mt-1">{{ $value }}</div></div>
    @endforeach
</div>
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <section class="space-y-2">
        <h2 class="font-black">آخرین سفارش‌ها</h2>
        @forelse($orders as $o)
            <a href="{{ route('admin.orders.show', $o->id) }}" class="flex justify-between gap-3 bg-white/5 border border-white/10 rounded-lg p-3 hover:border-limeNeon text-sm">
                <span><b>{{ $o->code }}</b> • {{ $o->name }}</span>
                <span class="text-gray-300">{{ number_format($o->total) }} • {{ \App\Models\Order::STATUSES[$o->status] }}</span>
            </a>
        @empty <p class="text-sm text-gray-400">سفارشی نیست.</p> @endforelse
    </section>
    <section class="space-y-2">
        <h2 class="font-black">آخرین درخواست‌های پروژه</h2>
        @forelse($requests as $r)
            <a href="{{ route('admin.requests.show', $r) }}" class="flex justify-between gap-3 bg-white/5 border border-white/10 rounded-lg p-3 hover:border-limeNeon text-sm">
                <span><b>{{ $r->name }}</b> • {{ $r->service }}</span>
                <span class="text-gray-300">{{ \App\Models\ServiceRequest::STATUSES[$r->status] }}</span>
            </a>
        @empty <p class="text-sm text-gray-400">درخواستی نیست.</p> @endforelse
    </section>
</div>
@endsection
