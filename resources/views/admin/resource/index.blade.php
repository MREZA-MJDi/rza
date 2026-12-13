@extends('admin.layout')
@section('title', $cfg['label'])
@section('content')
<div class="flex items-center justify-between gap-3">
    <h1 class="text-2xl font-black">{{ $cfg['icon'] }} {{ $cfg['label'] }}</h1>
    <a href="{{ route('admin.resource.create', $cfg['key']) }}" class="btn-lime text-sm">+ جدید</a>
</div>
<div class="overflow-x-auto bg-white/5 border border-white/15 rounded-xl">
    <table class="w-full text-sm text-start">
        <thead class="text-xs text-gray-400 border-b border-white/10"><tr>
            @foreach($cfg['columns'] as $label)<th class="p-3 text-start">{{ $label }}</th>@endforeach<th class="p-3"></th>
        </tr></thead>
        <tbody>
        @forelse($rows as $row)
            <tr class="border-b border-white/5">
                @foreach($cfg['columns'] as $col => $label)
                    @php($v = $row->{$col})
                    <td class="p-3">{{ is_bool($v) ? ($v ? '✓' : '—') : (is_numeric($v) && $col === 'price' ? number_format($v) : ($v ?? '—')) }}</td>
                @endforeach
                <td class="p-3 whitespace-nowrap text-end">
                    @foreach($cfg['actions'] ?? [] as $a)<a class="text-amberTech font-bold me-3" href="{{ route($a['route'], $row->id) }}">{{ $a['label'] }}</a>@endforeach
                    <a class="text-limeNeon font-bold" href="{{ route('admin.resource.edit', [$cfg['key'], $row->id]) }}">ویرایش</a>
                    <form class="inline" method="POST" action="{{ route('admin.resource.destroy', [$cfg['key'], $row->id]) }}" onsubmit="return confirm('حذف شود؟')">@csrf @method('DELETE')<button class="text-orangeBlast font-bold ms-3">حذف</button></form>
                </td>
            </tr>
        @empty
            <tr><td class="p-6 text-gray-400" colspan="{{ count($cfg['columns']) + 1 }}">موردی نیست.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $rows->links() }}
@endsection
