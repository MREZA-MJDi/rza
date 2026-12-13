@extends('admin.layout')
@section('title', 'گالری ' . $project->title)
@section('content')
<a href="{{ route('admin.resource.index', 'projects') }}" class="text-limeNeon text-sm font-bold">→ پروژه‌ها</a>
<h1 class="text-2xl font-black">گالری تصاویر — {{ $project->title }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.projects.gallery.store', $project->id) }}" class="max-w-2xl bg-white/5 border border-white/15 rounded-2xl p-5 space-y-3">
    @csrf
    <label class="block text-xs font-bold text-gray-300" for="g-images">افزودن تصویر (چند فایل، هر کدام تا ۴ مگابایت)</label>
    <input id="g-images" type="file" name="images[]" accept="image/*" multiple required class="fld">
    <button class="btn-lime text-sm">آپلود</button>
</form>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @forelse($project->images as $img)
        <figure class="bg-white/5 border border-white/15 rounded-xl p-2 space-y-2">
            <img src="{{ $img->url() }}" alt="" class="w-full aspect-[16/10] object-cover rounded-lg">
            <form method="POST" action="{{ route('admin.gallery.destroy', $img->id) }}" onsubmit="return confirm('این تصویر حذف شود؟')">@csrf @method('DELETE')<button class="text-xs text-orangeBlast font-bold">حذف</button></form>
        </figure>
    @empty
        <p class="text-sm text-gray-400 col-span-full">هنوز تصویری نیست. بدون گالری، صفحه از رنگ‌های پیش‌فرض استفاده می‌کند.</p>
    @endforelse
</div>
@endsection
