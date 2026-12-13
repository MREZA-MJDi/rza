<section class="room" id="post" aria-labelledby="t-post">
 <span class="k">{{ __('Letters & telegrams') }}</span>
 <h1 id="t-post">{{ __('The Post Office') }}</h1>
 <p class="lead">{{ __("Tell us about your project. Seal the envelope and we'll write back.") }}</p>
 <div class="g two" style="grid-template-columns:1.6fr 1fr;align-items:start">
  <form class="env" id="fm">
   <div class="stamp">RZA<br>1 <br>POST</div><div class="pm" id="pm">DELIVERED<br>RZA POST</div>
   <label>{{ __('Your name') }}<input name="name" required maxlength="80"></label>
   <label>{{ __('Email or Telegram') }}<input name="contact" required maxlength="120"></label>
   <label>{{ __('About') }}<select name="topic"><option>{{ __('Web & Software') }}</option><option>{{ __('Reels & Video') }}</option><option>{{ __('Brand & Growth') }}</option><option>{{ __('Something else') }}</option></select></label>
   <label>{{ __('Your letter') }}<textarea name="msg" rows="5" required minlength="10" maxlength="2000"></textarea></label>
   <p style="margin:16px 0 0"><button class="btn" type="submit">{{ __('Seal & send') }}</button> <span id="ok" role="status" style="margin-left:10px;font-style:italic"></span></p>
  </form>
  <aside class="hrs"><div class="pn"><h2>{{ __('Open every day') }}</h2><p class="p">{{ __('Replies within 24 hours.') }}</p></div><div class="pn"><h2>{{ __('Other routes') }}</h2><p class="p"><a href="#">Telegram</a> &middot; <a href="#">Instagram</a> &middot; <a href="#">GitHub</a></p></div><a class="btn o" href="{{ route('rza.portfolio', app()->getLocale()) }}">{{ __('Visit the Library →') }}</a></aside>
 </div>
</section>