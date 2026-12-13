@extends('admin.layout')
@section('title', 'کنترل صفحه‌ی نمونه‌کار')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-black">🎛 کنترل صفحه‌ی نمونه‌کار</h1>
    <a href="{{ route('portfolio.index') }}" target="_blank" class="btn-lime text-sm">مشاهده‌ی صفحه ↗</a>
</div>
<p class="text-sm text-gray-300 max-w-3xl leading-7">
    متن‌ها، تعداد و ترتیب پروژه‌ها، نمایش یا مخفی‌بودن بخش‌ها، منو و فوتر از همین‌جا کنترل می‌شود.
    خود پروژه‌ها، دسته‌ها، تکنولوژی‌ها و مراحل فرایند در منوی کناری مدیریت می‌شوند.
</p>
<form method="POST" action="{{ route('admin.portfolio.update') }}" class="max-w-4xl space-y-6">
    @csrf
    @foreach($groups as $group)
        <fieldset class="bg-white/5 border border-white/15 rounded-2xl p-5 sm:p-6 space-y-4">
            <legend class="px-2 font-black text-limeNeon">{{ $group['label'] }}</legend>
            @foreach($group['fields'] as $f)
                @php
                    $k = $f['key'];
                    $v = old($k, $values[$k] ?? '');
                @endphp
                <div>
                    @if($f['type'] === 'checkbox')
                        <input type="hidden" name="{{ $k }}" value="0">
                        <label class="flex items-center gap-2 text-sm font-bold"><input type="checkbox" name="{{ $k }}" value="1" @checked((string) $v === '1')> {{ $f['label'] }}</label>
                    @else
                        <label for="s-{{ $k }}" class="block text-xs font-bold text-gray-300">{{ $f['label'] }}</label>
                        @if($f['type'] === 'textarea')
                            <textarea id="s-{{ $k }}" name="{{ $k }}" rows="{{ max(2, substr_count((string) $v, "\n") + 2) }}" class="fld mt-1" dir="auto">{{ $v }}</textarea>
                        @elseif($f['type'] === 'select')
                            <select id="s-{{ $k }}" name="{{ $k }}" class="fld mt-1">@foreach($f['options'] as $ok => $ol)<option value="{{ $ok }}" @selected((string) $v === (string) $ok)>{{ $ol }}</option>@endforeach</select>
                        @elseif($f['type'] === 'number')
                            <input id="s-{{ $k }}" type="number" name="{{ $k }}" value="{{ $v }}" min="{{ $f['min'] ?? 0 }}" max="{{ $f['max'] ?? 1000 }}" class="fld mt-1" style="max-width:140px">
                        @else
                            <input id="s-{{ $k }}" type="{{ $f['type'] === 'url' ? 'url' : 'text' }}" name="{{ $k }}" value="{{ $v }}" class="fld mt-1" dir="auto">
                        @endif
                        @if(isset($f['help']))<p class="text-[11px] text-gray-400 mt-1">{{ $f['help'] }}</p>@endif
                    @endif
                </div>
            @endforeach
        </fieldset>
    @endforeach
    <div class="sticky bottom-3"><button class="btn-lime">ذخیره‌ی تنظیمات</button></div>
</form>
@endsection
