@extends('admin.layout')
@section('title', 'سفارش‌ها')
@section('content')
<h1 class="text-2xl font-black">🧾 سفارش‌ها</h1>
<div class="flex flex-wrap gap-2 text-sm font-bold">
    <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg {{ $status ? 'bg-white/10' : 'bg-limeNeon text-void' }}">همه</a>
    @foreach(\App\Models\Order::STATUSES as $k => $label)
        <a href="{{ route('admin.orders.index', ['status' => $k]) }}" class="px-3 py-1.5 rounded-lg {{ $status === $k ? 'bg-limeNeon text-void' : 'bg-white/10' }}">{{ $label }}</a>
    @endforeach
</div>
<div class="overflow-x-auto bg-white/5 border border-white/15 rounded-xl">
    <table class="w-full text-sm">
        <thead class="text-xs text-gray-400 border-b border-white/10"><tr><th class="p-3 text-start">کد</th><th class="p-3 text-start">خریدار</th><th class="p-3 text-start">مبلغ</th><th class="p-3 text-start">وضعیت</th><th class="p-3 text-start">رسید</th><th class="p-3"></th></tr></thead>
        <tbody>
        @forelse($orders as $o)
            <tr class="border-b border-white/5">
                <td class="p-3 font-mono">{{ $o->code }}</td>
                <td class="p-3">{{ $o->name }} <span class="text-gray-400" dir="ltr">{{ $o->phone }}</span></td>
                <td class="p-3">{{ number_format($o->total) }}</td>
                <td class="p-3">{{ \App\Models\Order::STATUSES[$o->status] }}</td>
                <td class="p-3 text-xs">{{ $o->payment_ref ?? '—' }}</td>
                <td class="p-3 text-end"><a class="text-limeNeon font-bold" href="{{ route('admin.orders.show', $o->id) }}">مشاهده</a></td>
            </tr>
        @empty<tr><td colspan="6" class="p-6 text-gray-400">سفارشی نیست.</td></tr>@endforelse
        </tbody>
    </table>
</div>
{{ $orders->links() }}
@endsection
