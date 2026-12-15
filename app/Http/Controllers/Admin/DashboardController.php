<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceRequest;
use App\Models\StudioLead;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                'درآمد (تومان)' => number_format(Order::whereIn('status', ['paid', 'delivered'])->sum('total')),
                'سفارش در انتظار' => Order::where('status', 'pending')->count(),
                'سفارش پرداخت‌شده' => Order::whereIn('status', ['paid', 'delivered'])->count(),
                'درخواست پروژه جدید' => ServiceRequest::where('status', 'new')->count(),
                'درخواست جدید RZA' => StudioLead::where('status', 'new')->count(),
                'محصول فعال' => Product::where('is_active', true)->count(),
            ],
            'orders' => Order::latest()->take(6)->get(),
            'requests' => ServiceRequest::latest()->take(6)->get(),
            'studioLeads' => StudioLead::latest()->take(6)->get(),
        ]);
    }
}
