@extends('admin.layout')
@section('title', 'سفارش ' . $order->code)
@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-limeNeon text-sm font-bold">→ سفارش‌ها</a>
<h1 class="text-2xl font-black">سفارش <span class="font-mono">{{ $order->code }}</span></h1>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 text-sm">
    <div class="bg-white/5 border border-white/15 rounded-xl p-4 space-y-1">
        <div><b>{{ $order->name }}</b></div><div dir="ltr" class="text-start">{{ $order->phone }}</div><div dir="ltr" class="text-start">{{ $order->email }}</div>
        @if($order->note)<div class="text-gray-300 pt-2">{{ $order->note }}</div>@endif
    </div>
    <div class="bg-white/5 border border-white/15 rounded-xl p-4 space-y-1">
        <div>وضعیت: <b class="text-limeNeon">{{ \App\Models\Order::STATUSES[$order->status] }}</b></div>
        <div>مبلغ: <b>{{ number_format($order->total) }} تومان</b></div>
        <div>درگاه: {{ $order->gateway }}</div>
        <div>رسید/پیگیری: <b>{{ $order->payment_ref ?? '—' }}</b></div>
        @if($order->paid_at)<div>پرداخت: {{ $order->paid_at->format('Y-m-d H:i') }}</div>@endif
    </div>
    <form method="POST" action="{{ route('admin.orders.update', $order->id) }}" class="bg-white/5 border border-white/15 rounded-xl p-4 flex flex-wrap gap-2 content-start">
        @csrf
        @if($order->status === 'pending')<button name="action" value="paid" class="btn-lime text-xs" onclick="return confirm('پرداخت این سفارش تأیید شود؟')">تأیید پرداخت</button>@endif
        @if($order->status === 'paid')<button name="action" value="delivered" class="btn-lime text-xs">علامت‌گذاری «تحویل شد»</button>@endif
        @if(! $order->isPaid() && $order->status !== 'canceled')<button name="action" value="canceled" class="px-4 py-2 border-2 border-orangeBlast text-orangeBlast font-bold text-xs">لغو</button>@endif
    </form>
</div>
<section class="space-y-3">
    <h2 class="font-black">آیتم‌ها</h2>
    @foreach($order->items as $item)
        <div class="bg-white/5 border border-white/15 rounded-xl p-4 space-y-2">
            <div class="flex justify-between gap-3"><b>{{ $item->title }}</b><span>{{ number_format($item->price) }} تومان • دانلود: {{ $item->downloads }}</span></div>
            <form method="POST" action="{{ route('admin.orders.note', [$order->id, $item->id]) }}" class="flex flex-col sm:flex-row gap-2">
                @csrf
                <textarea name="delivery_note" rows="2" class="fld flex-1" placeholder="کد گیفت‌کارت یا توضیح تحویل (برای مشتری در صفحه‌ی سفارش نمایش داده می‌شود)">{{ $item->delivery_note }}</textarea>
                <button class="btn-lime text-xs self-start">ذخیره</button>
            </form>
        </div>
    @endforeach
</section>
@endsection
