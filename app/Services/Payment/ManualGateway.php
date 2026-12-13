<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;

/** کارت‌به‌کارت: مشتری به صفحه‌ی سفارش می‌رود، شماره‌ی پیگیری را ثبت می‌کند و ادمین تأیید می‌کند. */
class ManualGateway implements Gateway
{
    public function start(Order $order): string
    {
        return route('orders.show', $order);
    }

    public function verify(Order $order, Request $request): bool
    {
        return false; // تأیید فقط دستی و از پنل ادمین انجام می‌شود
    }
}
