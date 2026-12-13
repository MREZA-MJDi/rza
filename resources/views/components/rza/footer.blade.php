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
        <span><strong>{{ app()->getLocale() === 'fa' ? __('rza.brand') : 'RZA DIGITAL STUDIO' }}</strong><small>{{ $settings['footer_tagline'] ?? __('rza.footer.tagline') }}</small></span>
    </a>
    <div class="rza-footer-social" aria-label="{{ __('rza.footer.social') }}">
        @foreach($socials as $key => $social)
            @if(!empty($settings[$key]))
                <a href="{{ $settings[$key] }}" aria-label="{{ $social['label'] }}" target="_blank" rel="noopener noreferrer">{{ $social['icon'] }}</a>
            @endif
        @endforeach
    </div>
    <small class="rza-copyright">{{ $settings['copyright'] ?? __('rza.footer.copyright', ['year' => app()->getLocale() === 'fa' ? strtr(date('Y'), ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']) : date('Y')]) }}</small>
</footer>
