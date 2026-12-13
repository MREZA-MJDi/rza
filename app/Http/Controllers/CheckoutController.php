<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\Cart;
use App\Services\Notifier;
use App\Services\Payment\Gateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function store(Request $request, Cart $cart, Gateway $gateway)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'regex:/^09\d{9}$/'],
            'email' => 'nullable|email|max:150',
            'note' => 'nullable|string|max:1000',
        ], ['phone.regex' => 'شماره موبایل باید مثل 09123456789 باشد.']);

        $products = $cart->products()->filter->inStock();
        if ($products->isEmpty()) {
            return redirect()->route('shop.index')->withErrors(['cart' => 'سبد خرید خالی است.']);
        }

        $order = DB::transaction(function () use ($data, $products) {
            $order = Order::create($data + [
                'total' => $products->sum('price'),
                'gateway' => config('studio.payment_driver'),
            ]);
            foreach ($products as $p) {
                $order->items()->create(['product_id' => $p->id, 'title' => $p->title, 'price' => $p->price]);
            }

            return $order;
        });
        $cart->clear();

        Notifier::admin("🛒 سفارش جدید {$order->code}\n{$order->name} - {$order->phone}\nمبلغ: " . number_format($order->total) . ' تومان');

        try {
            return redirect()->away($gateway->start($order));
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('orders.show', $order)->withErrors(['pay' => 'اتصال به درگاه برقرار نشد. از همین صفحه دوباره تلاش کن.']);
        }
    }
}
