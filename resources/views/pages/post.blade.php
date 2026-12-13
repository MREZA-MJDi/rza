{{--
  POST OFFICE (contact). The form posts to ServiceRequestController@store (route request.store).
  The controller redirects back to {previous url}#request, so keep id="request" on the form.
--}}
@extends('layouts.house')
@section('room', 'post')
@section('title', __('house.rooms.post.name'))
@section('description', __('house.post.lead'))
@section('content')
    <x-room-head :kicker="__('house.post.kicker')" :title="__('house.rooms.post.name')" :lead="__('house.post.lead')"/>

    <div class="post-grid">
        <form class="env" id="request" method="POST" action="{{ route('request.store') }}">
            @csrf
            <div class="stamp" aria-hidden="true">RZA<br>1<br>POST</div>
            <div class="pm {{ session('ok') ? 'on' : '' }}" aria-hidden="true">{{ __('house.post.delivered') }}<br>RZA POST</div>

            <input class="hp" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

            <x-field name="name" :label="__('house.post.name')" required maxlength="100" autocomplete="name"/>
            <x-field name="contact" :label="__('house.post.contact')" required maxlength="150" dir="auto"/>
            <div class="field-grid">
                <x-field as="select" name="service" :label="__('house.post.topic')" :options="__('house.post.topics')"/>
                <x-field name="budget" :label="__('house.post.budget')" maxlength="100" dir="auto" :placeholder="__('house.post.budget_hint')"/>
            </div>
            <x-field as="textarea" name="message" :label="__('house.post.message')" rows="6" required minlength="10" maxlength="3000" dir="auto"/>

            <p class="env-actions">
                <button class="btn" type="submit"><x-icon name="send" class="flip-rtl"/> {{ __('house.post.send') }}</button>
            </p>
        </form>

        <aside class="post-side">
            <div class="panel">
                <h2 class="h2">{{ __('house.post.hours_title') }}</h2>
                <p class="muted">{{ __('house.post.hours_text') }}</p>
            </div>
            <div class="panel">
                <h2 class="h2">{{ __('house.post.routes') }}</h2>
                <div class="chips">
                    @if(config('studio.telegram_url'))<a class="chip" href="{{ config('studio.telegram_url') }}" target="_blank" rel="noopener">Telegram</a>@endif
                    @if(config('studio.instagram_url'))<a class="chip" href="{{ config('studio.instagram_url') }}" target="_blank" rel="noopener">Instagram</a>@endif
                </div>
            </div>
            <a class="btn btn--ghost" href="{{ route('portfolio.index') }}">{{ __('house.post.library') }} <x-icon name="arrow-right" class="flip-rtl"/></a>
        </aside>
    </div>
@endsection
