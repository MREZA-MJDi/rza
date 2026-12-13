<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use App\Services\Notifier;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function store(Request $request)
    {
        // فیلد website مخفی است و فقط ربات‌ها پرش می‌کنند
        if ($request->filled('website')) {
            return back();
        }
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'contact' => 'required|string|max:150',
            'service' => 'nullable|string|max:100',
            'budget' => 'nullable|string|max:100',
            'message' => 'required|string|min:10|max:3000',
        ]);
        $r = ServiceRequest::create($data);
        Notifier::admin("📩 درخواست پروژه #{$r->id}\n{$r->name} - {$r->contact}\n{$r->service}\n" . mb_substr($r->message, 0, 300));

        return redirect()->to(url()->previous() . '#request')->with('ok', 'درخواستت ثبت شد. به‌زودی پیام می‌دهیم.');
    }
}
