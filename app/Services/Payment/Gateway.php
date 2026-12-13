<?php

namespace App\Services\Payment;

use App\Models\Order;
use Illuminate\Http\Request;

interface Gateway
{
    /** شروع پرداخت. آدرسی برمی‌گرداند که کاربر باید به آن برود. */
    public function start(Order $order): string;

    /** تأیید پرداخت بعد از برگشت از درگاه. */
    public function verify(Order $order, Request $request): bool;
}
