<div class="rza-modal rza-video-modal" data-video-modal aria-hidden="true" data-msg-none="{{ __('rza.video.none') }}" data-msg-idle="{{ __('rza.video.idle') }}" data-msg-title="{{ __('rza.video.title') }}" data-msg-frame="{{ __('rza.video.frame_title') }}">
    <button class="rza-modal-backdrop" type="button" data-close-video aria-label="{{ __('rza.video.close') }}"></button>
    <div class="rza-modal-card rza-video-card" role="dialog" aria-modal="true" aria-labelledby="video-modal-title">
        <button class="rza-modal-close" type="button" data-close-video aria-label="{{ __('rza.modal.close') }}">×</button>
        <span class="rza-modal-kicker">{{ __('rza.video.kicker') }}</span>
        <h2 id="video-modal-title">{{ __('rza.video.title') }}</h2>
        <div class="rza-video-frame" data-video-frame><span>▷</span><p>{{ __('rza.video.hint') }}</p></div>
    </div>
</div>
