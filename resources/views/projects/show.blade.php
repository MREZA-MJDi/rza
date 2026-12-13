@extends('layouts.app')
@section('title', $project->title . ' | ' . config('studio.name'))
@section('description', $project->summary)
@section('content')
<article class="max-w-3xl mx-auto space-y-6">
    <a href="{{ route('projects.index') }}" class="text-limeNeon text-sm font-bold">→ همه‌ی پروژه‌ها</a>
    <h1 class="text-3xl sm:text-5xl font-black leading-tight">{{ $project->title }}</h1>
    @if($project->cover)<img src="{{ asset('storage/'.$project->cover) }}" alt="{{ $project->title }}" class="w-full rounded-2xl border-2 border-white/15">@endif
    <div class="flex flex-wrap gap-2">@foreach($project->techList() as $t)<span class="badge">{{ $t }}</span>@endforeach</div>
    <div class="md-body">{!! \Illuminate\Support\Str::markdown((string) $project->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
    @if($project->demo_url)<a href="{{ $project->demo_url }}" rel="noopener" target="_blank" class="btn-lime">مشاهده‌ی پروژه ←</a>@endif
</article>
@endsection
