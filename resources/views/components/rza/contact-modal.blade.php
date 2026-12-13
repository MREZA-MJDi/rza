<div class="rza-modal" data-contact-modal aria-hidden="true">
    <button class="rza-modal-backdrop" type="button" data-close-contact aria-label="Close contact form"></button>
    <div class="rza-modal-card" role="dialog" aria-modal="true" aria-labelledby="contact-modal-title">
        <button class="rza-modal-close" type="button" data-close-contact aria-label="Close">×</button>
        <span class="rza-modal-kicker">Start a new case file</span>
        <h2 id="contact-modal-title">Tell us what you're building.</h2>
        <p>This frontend form is ready for your Laravel endpoint.</p>
        <form data-contact-form>
            <label>Your name<input name="name" type="text" placeholder="Name" required></label>
            <label>Email or contact handle<input name="contact" type="text" placeholder="Email / Telegram / Phone" required></label>
            <label>What do you need?<select name="service"><option>Web development</option><option>UI / UX design</option><option>Video & content</option><option>SEO & digital growth</option><option>Training & consultation</option></select></label>
            <label>Project brief<textarea name="brief" rows="3" placeholder="A few lines about your project..."></textarea></label>
            <button class="rza-submit-button" type="submit">Prepare request <span>↗</span></button>
        </form>
        <div class="rza-form-feedback" data-form-feedback role="status"></div>
    </div>
</div>
