@props(['kicker', 'title', 'desc' => null, 'color' => 'text-limeNeon', 'tag' => 'h2'])
{{-- سربرگ استاندارد همه‌ی سکشن‌ها: کیکر، عنوان، توضیح --}}
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
    <div class="space-y-2">
        <span class="section-kicker {{ $color }} text-[11px] font-bold">{{ $kicker }}</span>
        <{{ $tag }} class="text-3xl sm:text-5xl font-black leading-tight">{{ $title }}</{{ $tag }}>
    </div>
    @if($desc)<p class="text-sm text-gray-300 max-w-xl leading-7">{{ $desc }}</p>@endif
    {{ $slot }}
</div>
