@php($img = ['tool' => 'spark', 'giftcard' => 'luma', 'projectpack' => 'bronto', 'source' => 'chomp'][$p->type] ?? 'chomp')
<article class="torn-card rounded-2xl p-4 flex flex-col">
    <a href="{{ route('shop.show', $p) }}" class="block bg-void/5 rounded-xl border-2 border-void/15 h-40 flex items-center justify-center overflow-hidden">
        <img src="{{ $p->cover ? asset('storage/'.$p->cover) : asset('img/'.$img.'.png') }}" alt="{{ $p->title }}" class="h-full w-full object-contain p-2" loading="lazy">
    </a>
    <span class="font-mono text-[10px] text-void/60 mt-3">{{ strtoupper($p->type) }}</span>
    <h3 class="font-black text-lg leading-snug mt-1"><a href="{{ route('shop.show', $p) }}">{{ $p->title }}</a></h3>
    @if($p->subtitle)<p class="text-xs text-void/70 mt-1">{{ $p->subtitle }}</p>@endif
    <div class="mt-auto pt-4 flex items-center justify-between gap-2">
        <div class="font-black">
            {{ number_format($p->price) }} <span class="text-[11px] font-bold">تومان</span>
            @if($p->old_price)<div class="text-[11px] text-void/50 line-through font-medium">{{ number_format($p->old_price) }}</div>@endif
        </div>
        @if($p->inStock())
            <form method="POST" action="{{ route('cart.add', $p) }}">@csrf<button class="btn-brutal bg-limeNeon text-void font-black text-xs px-3 py-2 rounded-lg hover:bg-orangeBlast">افزودن</button></form>
        @else<span class="text-xs font-bold text-terracotta">ناموجود</span>@endif
    </div>
</article>
