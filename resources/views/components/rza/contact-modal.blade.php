<div class="rza-modal" data-contact-modal aria-hidden="true">
    <button class="rza-modal-backdrop" type="button" data-close-contact aria-label="{{ __('rza.modal.close_form') }}"></button>
    <div class="rza-modal-card" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
        <button class="rza-modal-close" type="button" data-close-contact aria-label="{{ __('rza.modal.close') }}">×</button>
        <span class="rza-modal-kicker">{{ __('rza.modal.kicker') }}</span>
        <h2 id="contact-modal-title">{{ __('rza.modal.title') }}</h2>
        <p>{{ __('rza.modal.text') }}</p>
        <form data-contact-form data-msg-sending="{{ __('rza.modal.sending') }}" data-msg-sent="{{ __('rza.modal.sent') }}" data-msg-failed="{{ __('rza.modal.failed') }}" data-msg-network="{{ __('rza.modal.network') }}" method="post" action="{{ route('request.store') }}">
            @csrf
            <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="sr-only">
            <label>{{ __('rza.modal.name') }}<input name="name" type="text" placeholder="{{ __('rza.modal.name_ph') }}" maxlength="100" required></label>
            <label>{{ __('rza.modal.contact') }}<input name="contact" type="text" placeholder="{{ __('rza.modal.contact_ph') }}" maxlength="150" required></label>
            <label>{{ __('rza.modal.need') }}
                <select name="service">
                    <option value="Web development">{{ __('rza.modal.svc_web') }}</option>
                    <option value="UI / UX design">{{ __('rza.modal.svc_ui') }}</option>
                    <option value="Video & content">{{ __('rza.modal.svc_video') }}</option>
                    <option value="SEO & digital growth">{{ __('rza.modal.svc_seo') }}</option>
                    <option value="Training & consultation">{{ __('rza.modal.svc_training') }}</option>
                </select>
            </label>
            <label>{{ __('rza.modal.brief') }}<textarea name="message" rows="3" minlength="10" maxlength="3000" placeholder="{{ __('rza.modal.brief_ph') }}" required></textarea></label>
            <button class="rza-submit-button" type="submit">{{ __('rza.modal.send') }} <span>↗</span></button>
        </form>
        <div class="rza-form-feedback" data-form-feedback role="status" aria-live="polite"></div>
    </div>
</div>
