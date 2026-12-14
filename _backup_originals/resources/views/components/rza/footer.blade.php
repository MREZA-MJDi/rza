@props(['settings' => []])

@php
    $socials = [
        'social_instagram' => ['label' => 'Instagram', 'icon' => '◎'],
        'social_telegram' => ['label' => 'Telegram', 'icon' => '➤'],
        'social_linkedin' => ['label' => 'LinkedIn', 'icon' => 'in'],
        'social_youtube' => ['label' => 'YouTube', 'icon' => '▶'],
        'social_github' => ['label' => 'GitHub', 'icon' => '⌘'],
    ];
@endphp

<footer class="rza-footer">
    <a class="rza-footer-brand" href="{{ route('home') }}">
        <span class="rza-footer-mark">RZA</span>
        <span><strong>RZA DIGITAL STUDIO</strong><small>{{ $settings['footer_tagline'] ?? 'Design · Develop · Grow' }}</small></span>
    </a>
    <div class="rza-footer-social" aria-label="Social links">
        @foreach($socials as $key => $social)
            @if(!empty($settings[$key]))
                <a href="{{ $settings[$key] }}" aria-label="{{ $social['label'] }}" target="_blank" rel="noopener noreferrer">{{ $social['icon'] }}</a>
            @endif
        @endforeach
    </div>
    <small class="rza-copyright">{{ $settings['copyright'] ?? ('© ' . date('Y') . ' RZA Digital Studio. All rights reserved.') }}</small>
</footer>
