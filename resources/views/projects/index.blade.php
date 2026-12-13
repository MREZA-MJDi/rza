@extends('layouts.app')
@section('title', 'پروژه‌ها | ' . config('studio.name'))
@section('content')
<section class="space-y-7">
    <x-section-head kicker="PROJECTS / ALL" title="پروژه‌ها" desc="مجموعه‌ی کارهایی که ساخته‌ایم." color="text-orangeBlast"/>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($projects as $p)
            <a href="{{ route('projects.show', $p) }}" class="work-card rounded-2xl p-6 block">
                <span class="font-mono text-limeNeon text-xs">{{ strtoupper($p->status) }}</span>
                <h2 class="font-black text-xl mt-3">{{ $p->title }}</h2>
                <p class="text-sm text-gray-300 leading-7 mt-2">{{ $p->summary }}</p>
            </a>
        @endforeach
    </div>
    {{ $projects->links() }}
</section>
@endsection
