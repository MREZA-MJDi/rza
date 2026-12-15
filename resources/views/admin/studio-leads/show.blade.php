@extends('admin.layout')

@section('title', 'درخواست #' . $lead->id)

@section('content')
<a href="{{ route('admin.studio-leads.index') }}" class="text-limeNeon text-sm font-bold">→ بازگشت به درخواست‌ها</a>

<div class="flex flex-wrap justify-between items-start gap-4 mt-4">
    <div>
        <p class="text-xs text-gray-400">RZA / INQUIRY #{{ $lead->id }}</p>
        <h1 class="text-2xl font-black mt-1">{{ $lead->brand }}</h1>
        <p class="text-xs text-gray-400 mt-2">{{ $lead->created_at?->format('Y-m-d H:i') }}</p>
    </div>
    <span class="px-3 py-2 rounded-lg bg-white/10 text-sm">{{ $statuses[$lead->status] ?? $lead->status }}</span>
</div>

<div class="grid grid-cols-1 xl:grid-cols-[1.2fr_.8fr] gap-5">
    <section class="bg-white/5 border border-white/10 rounded-xl p-5 space-y-4">
        <div>
            <span class="text-xs text-gray-400">راه ارتباطی</span>
            <p class="mt-1 text-lg" dir="auto">{{ $lead->contact }}</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div><span class="text-xs text-gray-400">خدمت</span><p class="mt-1">{{ $lead->service?->label() ?? '—' }}</p></div>
            <div><span class="text-xs text-gray-400">مقیاس</span><p class="mt-1">{{ $lead->scope?->label() ?? '—' }}</p></div>
        </div>
        <div>
            <span class="text-xs text-gray-400">شرح مسئله</span>
            <p class="whitespace-pre-line leading-8 mt-2">{{ $lead->brief ?: 'توضیحی ثبت نشده است.' }}</p>
        </div>
    </section>

    <form method="POST" action="{{ route('admin.studio-leads.update', $lead) }}" class="bg-white/5 border border-white/10 rounded-xl p-5 space-y-4">
        @csrf
        <h2 class="font-black">پیگیری داخلی</h2>
        <label class="block text-xs text-gray-300">
            وضعیت درخواست
            <select name="status" class="fld mt-2">
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected($lead->status === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label class="block text-xs text-gray-300">
            یادداشت داخلی
            <textarea name="admin_note" rows="8" maxlength="5000" class="fld mt-2" placeholder="نتیجه تماس، سؤال‌های تکمیلی یا محدوده پیشنهادی...">{{ old('admin_note', $lead->admin_note) }}</textarea>
        </label>
        <button class="btn-lime" type="submit">ذخیره پیگیری</button>
    </form>
</div>
@endsection
