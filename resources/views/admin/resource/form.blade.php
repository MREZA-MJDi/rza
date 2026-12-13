@extends('admin.layout')
@section('title', $row->exists ? 'ویرایش' : 'جدید')
@section('content')
<h1 class="text-2xl font-black">{{ $cfg['icon'] }} {{ $row->exists ? 'ویرایش' : 'افزودن' }} — {{ $cfg['label'] }}</h1>
<form method="POST" enctype="multipart/form-data" class="max-w-3xl space-y-4 bg-white/5 border border-white/15 rounded-2xl p-5 sm:p-7"
      action="{{ $row->exists ? route('admin.resource.update', [$cfg['key'], $row->id]) : route('admin.resource.store', $cfg['key']) }}">
    @csrf
    @foreach($fields as $f)
        @php($name = $f['name'])
        @php($val = old($name, $row->exists ? $row->{$name} : ($f['default'] ?? null)))
        <div>
            @if($f['type'] === 'checkbox')
                <input type="hidden" name="{{ $name }}" value="0">
                <label class="flex items-center gap-2 text-sm font-bold"><input type="checkbox" name="{{ $name }}" value="1" @checked($val)> {{ $f['label'] }}</label>
            @else
                <label class="block text-xs font-bold text-gray-300" for="f-{{ $name }}">{{ $f['label'] }}</label>
                @if($f['type'] === 'textarea')
                    <textarea id="f-{{ $name }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}" class="fld mt-1">{{ $val }}</textarea>
                @elseif($f['type'] === 'select')
                    <select id="f-{{ $name }}" name="{{ $name }}" class="fld mt-1">
                        @if(isset($f['empty']))<option value="">{{ $f['empty'] }}</option>@endif
                        @foreach($f['options'] as $k => $label)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $label }}</option>@endforeach
                    </select>
                @elseif($f['type'] === 'image')
                    @if($val)<img src="{{ asset('storage/'.$val) }}" alt="" class="h-24 rounded-lg mt-2">@endif
                    <input id="f-{{ $name }}" type="file" name="{{ $name }}" accept="image/*" class="fld mt-1">
                @elseif($f['type'] === 'file')
                    @if($val)<p class="text-xs text-limeNeon mt-1">فایل فعلی: {{ basename($val) }}</p>@endif
                    <input id="f-{{ $name }}" type="file" name="{{ $name }}" class="fld mt-1">
                @else
                    <input id="f-{{ $name }}" type="{{ in_array($f['type'], ['number', 'url']) ? $f['type'] : 'text' }}" name="{{ $name }}" value="{{ $val }}" @if($f['type'] === 'url') dir="ltr" @endif class="fld mt-1">
                @endif
                @if(isset($f['help']))<p class="text-[11px] text-gray-400 mt-1">{{ $f['help'] }}</p>@endif
            @endif
        </div>
    @endforeach
    <div class="flex gap-3 pt-2">
        <button class="btn-lime">ذخیره</button>
        <a href="{{ route('admin.resource.index', $cfg['key']) }}" class="px-5 py-2.5 border-2 border-white/30 font-bold">انصراف</a>
    </div>
</form>
@endsection
