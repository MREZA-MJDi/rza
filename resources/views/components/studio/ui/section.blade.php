@props(['id'])
<section id="{{ $id }}" {{ $attributes->class('space-y-7 scroll-mt-28') }} aria-labelledby="{{ $id }}-title">
    {{ $slot }}
</section>
