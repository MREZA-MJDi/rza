@extends('admin.layout')

@section('title', 'درخواست‌های استودیو')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-xs text-gray-400 mb-1">RZA / CLIENT INQUIRIES</p>
        <h1 class="text-2xl font-black">درخواست‌های همکاری</h1>
        <p class="text-sm text-gray-400 mt-2">درخواست‌های ثبت‌شده از فرم سایت در این صندوق ذخیره می‌شوند.</p>
    </div>
    <div class="bg-white/5 border border-white/10 px-4 py-3 rounded-xl">
        <span class="text-xs text-gray-400">درخواست جدید</span>
        <strong class="block text-2xl text-limeNeon">{{ $newCount }}</strong>
    </div>
</div>

<div class="flex flex-wrap gap-2 text-sm font-bold">
    <a href="{{ route('admin.studio-leads.index') }}" class="px-3 py-2 rounded-lg {{ !$status ? 'bg-limeNeon text-void' : 'bg-white/10' }}">همه</a>
    @foreach ($statuses as $key => $label)
        <a href="{{ route('admin.studio-leads.index', ['status' => $key]) }}" class="px-3 py-2 rounded-lg {{ $status === $key ? 'bg-limeNeon text-void' : 'bg-white/10' }}">{{ $label }}</a>
    @endforeach
</div>

<div class="space-y-2">
    @forelse ($rows as $lead)
        <a href="{{ route('admin.studio-leads.show', $lead) }}" class="block bg-white/5 border border-white/10 hover:border-limeNeon rounded-xl p-4 transition">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <strong>{{ $lead->brand }}</strong>
                    <span class="text-xs text-gray-400 ms-2">#{{ $lead->id }}</span>
                </div>
                <span class="text-xs px-2 py-1 rounded bg-white/10">{{ $statuses[$lead->status] ?? $lead->status }}</span>
            </div>
            <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-400 mt-2">
                <span dir="auto">{{ $lead->contact }}</span>
                <span>{{ $lead->service?->label() ?? '—' }}</span>
                <span>{{ $lead->scope?->label() ?? '—' }}</span>
                <span>{{ $lead->created_at?->format('Y-m-d H:i') }}</span>
            </div>
            @if ($lead->brief)
                <p class="text-sm text-gray-300 mt-3 leading-7">{{ \Illuminate\Support\Str::limit($lead->brief, 180) }}</p>
            @endif
        </a>
    @empty
        <div class="border border-dashed border-white/20 rounded-xl p-10 text-center text-gray-400">
            هنوز درخواستی ثبت نشده است. ارسال فرم سایت پس از ثبت موفق، اینجا نمایش داده می‌شود.
        </div>
    @endforelse
</div>

{{ $rows->links() }}
@endsection
