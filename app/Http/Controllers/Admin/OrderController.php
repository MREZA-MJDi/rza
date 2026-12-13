<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $orders = Order::withCount('items')
            ->when(isset(Order::STATUSES[$status]), fn ($q) => $q->where('status', $status))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders', 'status'));
    }

    public function show(Order $order)
    {
        $order->load('items.product');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        $action = $request->validate(['action' => 'required|in:paid,delivered,canceled'])['action'];
        match ($action) {
            'paid' => $order->markPaid(),
            'delivered' => $order->update(['status' => 'delivered']),
            'canceled' => $order->isPaid() ? null : $order->update(['status' => 'canceled']),
        };

        return back()->with('ok', 'وضعیت سفارش به‌روز شد.');
    }

    /** ثبت کد گیفت‌کارت یا توضیح تحویل دستی برای یک آیتم */
    public function note(Request $request, Order $order, OrderItem $item)
    {
        abort_unless($item->order_id === $order->id, 404);
        $item->update($request->validate(['delivery_note' => 'nullable|string|max:2000']));

        return back()->with('ok', 'یادداشت تحویل ذخیره شد.');
    }
}
