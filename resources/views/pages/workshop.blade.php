{{-- WORKSHOP (services). Blueprint style. Copy lives in lang/*/house.php under house.workshop. --}}
@extends('layouts.house')
@section('room', 'workshop')
@section('title', __('house.rooms.workshop.name'))
@section('description', __('house.workshop.lead'))
@section('content')
    <x-room-head :kicker="__('house.workshop.kicker')" :title="__('house.rooms.workshop.name')" :lead="__('house.workshop.lead')"/>

    <div class="grid">
        @foreach(__('house.workshop.figs') as $i => $fig)
            <article class="fig" data-f="FIG. {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}">
                <x-icon :name="$fig['icon']" class="fig-ic"/>
                <h2 class="h2">{{ $fig['title'] }}</h2>
                <p class="muted">{{ $fig['text'] }}</p>
                <ul>
                    @foreach($fig['items'] as $item)<li>{{ $item }}</li>@endforeach
                </ul>
            </article>
        @endforeach
    </div>

    <div class="dim">{{ __('house.workshop.process') }}</div>
    <ol class="steps">
        @foreach(__('house.workshop.steps') as $i => $step)
            <li><b>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</b> {{ $step }}</li>
        @endforeach
    </ol>

    <div class="btn-row" style="margin-top:var(--s-6)">
        <a class="btn" href="{{ route('post') }}">{{ __('house.workshop.cta') }}</a>
        <a class="btn btn--ghost" href="{{ route('portfolio.index') }}">{{ __('house.workshop.cta2') }}</a>
    </div>

    <dl class="titleblock" aria-hidden="true">
        <div><dt>DWG</dt><dd>RZA-02</dd></div>
        <div><dt>SCALE</dt><dd>1:1</dd></div>
        <div><dt>SHEET</dt><dd>02 / 07</dd></div>
    </dl>
@endsection
