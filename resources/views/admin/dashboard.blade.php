@extends('admin.layout')

@section('title', 'داشبورد')

@section('content')
<div class="flex flex-wrap justify-between items-end gap-3">
    <div>
        <p class="text-xs text-gray-400 mb-1">RZA / OPERATIONS</p>
        <h1 class="text-2xl font-black">داشبورد مدیریت</h1>
    </div>
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="text-sm text-red-300">مشاهده سایت ↗</a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6 gap-3">
    @foreach ($stats as $label => $value)
        <div class="bg-white/5 border border-white/10 p-4">
            <div class="text-xs text-gray-400">{{ $label }}</div>
            <div class="text-2xl font-black text-red-300 mt-2">{{ $value }}</div>
        </div>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <section class="space-y-3">
        <div class="flex items-center justify-between gap-3">
            <h2 class="font-black">درخواست‌های جدید RZA</h2>
            <a href="{{ route('admin.studio-leads.index') }}" class="text-xs text-red-300">همه درخواست‌ها ↗</a>
        </div>
        @forelse ($studioLeads as $lead)
            <a href="{{ route('admin.studio-leads.show', $lead) }}" class="block bg-white/5 border border-white/10 hover:border-red-400 p-3 text-sm">
                <div class="flex justify-between gap-2"><b>{{ $lead->brand }}</b><span class="text-xs text-gray-400">#{{ $lead->id }}</span></div>
                <div class="text-xs text-gray-400 mt-1">{{ $lead->service?->label() ?? '—' }} · {{ $lead->created_at?->format('Y-m-d H:i') }}</div>
            </a>
        @empty
            <p class="text-sm text-gray-400 bg-white/5 p-4">درخواست جدیدی ثبت نشده است.</p>
        @endforelse
    </section>

    <section class="space-y-3">
        <h2 class="font-black">آخرین سفارش‌ها</h2>
        @forelse ($orders as $order)
            <a href="{{ route('admin.orders.show', $order->id) }}" class="flex justify-between gap-3 bg-white/5 border border-white/10 p-3 hover:border-red-400 text-sm">
                <span><b>{{ $order->code }}</b> · {{ $order->name }}</span>
                <span class="text-gray-300">{{ number_format($order->total) }}</span>
            </a>
        @empty
            <p class="text-sm text-gray-400 bg-white/5 p-4">سفارشی وجود ندارد.</p>
        @endforelse
    </section>

    <section class="space-y-3">
        <h2 class="font-black">درخواست‌های قدیمی پروژه</h2>
        @forelse ($requests as $request)
            <a href="{{ route('admin.requests.show', $request) }}" class="flex justify-between gap-3 bg-white/5 border border-white/10 p-3 hover:border-red-400 text-sm">
                <span><b>{{ $request->name }}</b> · {{ $request->service }}</span>
                <span class="text-gray-300">{{ \App\Models\ServiceRequest::STATUSES[$request->status] }}</span>
            </a>
        @empty
            <p class="text-sm text-gray-400 bg-white/5 p-4">درخواستی وجود ندارد.</p>
        @endforelse
    </section>
</div>
@endsection
