<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

/**
 * زرین‌پال API v4. قبل از رفتن به محیط واقعی، آدرس‌ها و فیلدها را با مستندات فعلی زرین‌پال
 * و در حالت sandbox تست کن. مبلغ در سیستم ما تومان است و به ریال تبدیل می‌شود.
 */
class ZarinpalGateway implements Gateway
{
    private function base(): string
    {
        return config('studio.zarinpal.sandbox')
            ? 'https://sandbox.zarinpal.com/pg/v4/payment'
            : 'https://payment.zarinpal.com/pg/v4/payment';
    }

    private function startPay(): string
    {
        return config('studio.zarinpal.sandbox')
            ? 'https://sandbox.zarinpal.com/pg/StartPay/'
            : 'https://payment.zarinpal.com/pg/StartPay/';
    }

    public function start(Order $order): string
    {
        $res = Http::acceptJson()->timeout(15)->post($this->base() . '/request.json', [
            'merchant_id' => config('studio.zarinpal.merchant_id'),
            'amount' => $order->total * 10,
            'callback_url' => route('pay.callback', $order),
            'description' => 'سفارش ' . $order->code,
            'metadata' => ['mobile' => $order->phone] + ($order->email ? ['email' => $order->email] : []),
        ])->json();

        $authority = data_get($res, 'data.authority');
        if (data_get($res, 'data.code') !== 100 || ! $authority) {
            throw new \RuntimeException('خطا در اتصال به درگاه پرداخت.');
        }
        $order->update(['gateway' => 'zarinpal', 'authority' => $authority]);

        return $this->startPay() . $authority;
    }

    public function verify(Order $order, Request $request): bool
    {
        if ($request->query('Status') !== 'OK' || $request->query('Authority') !== $order->authority) {
            return false;
        }
        $res = Http::acceptJson()->timeout(15)->post($this->base() . '/verify.json', [
            'merchant_id' => config('studio.zarinpal.merchant_id'),
            'amount' => $order->total * 10,
            'authority' => $order->authority,
        ])->json();

        if (in_array(data_get($res, 'data.code'), [100, 101], true)) {
            $order->markPaid((string) data_get($res, 'data.ref_id'));

            return true;
        }

        return false;
    }
}
