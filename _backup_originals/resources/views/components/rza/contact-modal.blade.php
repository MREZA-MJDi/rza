<div class="rza-modal" data-contact-modal aria-hidden="true">
    <button class="rza-modal-backdrop" type="button" data-close-contact aria-label="Close contact form"></button>
    <div class="rza-modal-card" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
        <button class="rza-modal-close" type="button" data-close-contact aria-label="Close">×</button>
        <span class="rza-modal-kicker">Start a new case file</span>
        <h2 id="contact-modal-title">Tell us what you're building.</h2>
        <p>Your request will be sent securely to the RZA team.</p>
        <form data-contact-form method="post" action="{{ route('request.store') }}">
            @csrf
            <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="sr-only">
            <label>Your name<input name="name" type="text" placeholder="Name" maxlength="100" required></label>
            <label>Email or contact handle<input name="contact" type="text" placeholder="Email / Telegram / Phone" maxlength="150" required></label>
            <label>What do you need?
                <select name="service">
                    <option value="Web development">Web development</option>
                    <option value="UI / UX design">UI / UX design</option>
                    <option value="Video & content">Video & content</option>
                    <option value="SEO & digital growth">SEO & digital growth</option>
                    <option value="Training & consultation">Training & consultation</option>
                </select>
            </label>
            <label>Project brief<textarea name="message" rows="3" minlength="10" maxlength="3000" placeholder="At least a few lines about your project..." required></textarea></label>
            <button class="rza-submit-button" type="submit">Send request <span>↗</span></button>
        </form>
        <div class="rza-form-feedback" data-form-feedback role="status" aria-live="polite"></div>
    </div>
</div>
