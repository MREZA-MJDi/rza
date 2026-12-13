<section id="request" class="space-y-7 scroll-mt-28">
    <x-section-head kicker="START A PROJECT / BRIEF" title="پروژه‌ات را بگو؛ جواب می‌دهیم." desc="هر چه شفاف‌تر بنویسی، برآورد قیمت و زمان دقیق‌تر می‌شود." color="text-orangeBlast"/>
    <form method="POST" action="{{ route('request.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white/5 border border-white/15 rounded-2xl p-5 sm:p-7">
        @csrf
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
        <label class="text-xs font-bold text-gray-300">نام<input name="name" value="{{ old('name') }}" required maxlength="100" class="fld mt-1"></label>
        <label class="text-xs font-bold text-gray-300">راه ارتباطی (موبایل یا تلگرام)<input name="contact" value="{{ old('contact') }}" required maxlength="150" class="fld mt-1"></label>
        <label class="text-xs font-bold text-gray-300">نوع خدمت
            <select name="service" class="fld mt-1">
                @foreach(config('studio.service_options') as $o)<option @selected(old('service') === $o)>{{ $o }}</option>@endforeach
            </select>
        </label>
        <label class="text-xs font-bold text-gray-300">بودجه‌ی تقریبی (اختیاری)<input name="budget" value="{{ old('budget') }}" maxlength="100" class="fld mt-1" placeholder="مثلاً ۲۰ تا ۳۰ میلیون تومان"></label>
        <label class="md:col-span-2 text-xs font-bold text-gray-300">توضیح پروژه<textarea name="message" rows="5" required minlength="10" maxlength="3000" class="fld mt-1">{{ old('message') }}</textarea></label>
        <div class="md:col-span-2"><button class="btn-lime" type="submit">ارسال درخواست ←</button></div>
    </form>
</section>
