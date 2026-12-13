{{-- Order receipt + payment + secure downloads. Data from OrderController@show: $order (with items.product). --}}
@extends('layouts.house')
@section('room', 'apothecary')
@section('title', __('house.apothecary.order') . ' ' . $order->code)
@section('content')
    <x-room-head :kicker="__('house.apothecary.order')" :title="$order->code"/>

    <div class="order-meta">
        <span class="badge {{ $order->isPaid() ? 'badge--ac' : '' }}">{{ __("house.apothecary.status.{$order->status}") }}</span>
        <span>{{ __('house.apothecary.amount') }}: <b class="price">{{ number_format($order->total) }}<small>{{ __('house.common.currency') }}</small></b></span>
    </div>
    <p class="muted small">{{ __('house.apothecary.keep_page') }}</p>

    <div class="paper" style="margin-top:var(--s-5)">
        <ul class="ledger">
            @foreach($order->items as $item)
                <li class="ledger-item">
                    <span dir="auto">{{ $item->title }}</span>
                    <span class="dots" aria-hidden="true"></span>
                    <span class="price">{{ number_format($item->price) }}<small>{{ __('house.common.currency') }}</small></span>

                    @if($order->isPaid())
                        <div class="ledger-extra">
                            @if($item->canDownload())
                                <a class="btn btn--sm" href="{{ route('download', $item->download_token) }}"><x-icon name="download"/> {{ __('house.apothecary.download', ['n' => 5 - $item->downloads]) }}</a>
                            @endif
                            @if($item->delivery_note)
                                <pre class="note-box" dir="auto">{{ $item->delivery_note }}</pre>
                            @elseif($item->product?->delivery === 'manual')
                                <p class="muted small">{{ __('house.apothecary.manual_pending') }}</p>
                            @endif
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>

    @if($order->status === 'pending')
        @if($order->gateway === 'zarinpal')
            <form method="POST" action="{{ route('orders.pay', $order) }}" style="margin-top:var(--s-5)">
                @csrf
                <button class="btn" type="submit">{{ __('house.apothecary.pay_online') }}</button>
            </form>
        @else
            <div class="paper" style="margin-top:var(--s-5)">
                <h2 class="h2">{{ __('house.apothecary.card_title') }}</h2>
                <p>{{ __('house.apothecary.card_text', ['amount' => number_format($order->total) . ' ' . __('house.common.currency')]) }}</p>
                <p class="card-no" dir="ltr">{{ config('studio.card_number') }}</p>
                <p class="muted" dir="auto">{{ config('studio.card_holder') }}</p>

                <form class="receipt" method="POST" action="{{ route('orders.receipt', $order) }}">
                    @csrf
                    <x-field name="payment_ref" :value="$order->payment_ref" :label="__('house.apothecary.receipt')" required maxlength="100" dir="auto"/>
                    <button class="btn" type="submit">{{ __('house.apothecary.send_receipt') }}</button>
                </form>
                @if($order->payment_ref)<p class="muted small">{{ __('house.apothecary.receipt_saved') }}</p>@endif
            </div>
        @endif
    @endif
@endsection
