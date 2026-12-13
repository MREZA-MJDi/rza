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
            return $request->expectsJson()
                ? response()->json(['message' => 'درخواست پذیرفته نشد.'], 422)
                : back();
        }

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'contact' => 'required|string|max:150',
            'service' => 'nullable|string|max:100',
            'budget' => 'nullable|string|max:100',
            'message' => 'required|string|min:10|max:3000',
        ]);

        $serviceRequest = ServiceRequest::create($data);
        Notifier::admin("📩 درخواست پروژه #{$serviceRequest->id}\n{$serviceRequest->name} - {$serviceRequest->contact}\n{$serviceRequest->service}\n" . mb_substr($serviceRequest->message, 0, 300));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'درخواستت ثبت شد. به‌زودی پیام می‌دهیم.',
                'request_id' => $serviceRequest->id,
            ], 201);
        }

        return redirect()->to(url()->previous() . '#request')->with('ok', 'درخواستت ثبت شد. به‌زودی پیام می‌دهیم.');
    }
}
