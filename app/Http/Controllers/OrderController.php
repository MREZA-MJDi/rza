<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Notifier;
use App\Services\Payment\Gateway;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function show(Order $order)
    {
        $order->load('items.product');
        if ($order->isPaid()) {
            // باز شدن دوره‌های پولیِ مرتبط با محصول‌های خریداری‌شده
            $ids = $order->items->pluck('product_id')->filter()->all();
            session(['unlocked_products' => array_values(array_unique([...session('unlocked_products', []), ...$ids]))]);
        }

        return view('shop.order', compact('order'));
    }

    /** شماره‌ی پیگیری کارت‌به‌کارت */
    public function receipt(Request $request, Order $order)
    {
        abort_unless($order->status === 'pending', 403);
        $data = $request->validate(['payment_ref' => 'required|string|max:100']);
        $order->update($data);
        Notifier::admin("💳 رسید پرداخت {$order->code}: {$data['payment_ref']}");

        return back()->with('ok', 'رسید ثبت شد. بعد از بررسی، سفارشت تأیید می‌شود.');
    }

    public function pay(Order $order, Gateway $gateway)
    {
        abort_unless($order->status === 'pending', 403);
        try {
            return redirect()->away($gateway->start($order));
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['pay' => 'اتصال به درگاه برقرار نشد.']);
        }
    }

    public function callback(Request $request, Order $order, Gateway $gateway)
    {
        if ($order->status === 'pending' && $gateway->verify($order, $request)) {
            Notifier::admin("✅ پرداخت موفق {$order->code}");
        }

        return redirect()->route('orders.show', $order);
    }
}
