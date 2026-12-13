@props(['faqs'])

<section id="faq" class="space-y-5 mt-8 scroll-mt-28">
    <div class="space-y-2"><span class="section-kicker text-orangeBlast text-xs font-bold" data-i18n="faq_kicker">GOOD QUESTIONS / CLEAR ANSWERS</span><h2 class="text-3xl sm:text-4xl font-black" data-i18n="faq_title">قبل از شروع همکاری، این‌ها را بدان.</h2></div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        @foreach ($faqs as $faq)
            <details class="bg-white/5 border border-white/10 rounded-xl p-5">
                <summary class="font-black cursor-pointer">{{ $faq->question }}</summary>
                <p class="text-sm text-gray-300 leading-7 mt-3">{{ $faq->answer }}</p>
            </details>
        @endforeach
    </div>
</section>
