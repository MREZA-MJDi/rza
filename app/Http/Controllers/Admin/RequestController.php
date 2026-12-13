<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $rows = ServiceRequest::when(isset(ServiceRequest::STATUSES[$status]), fn ($q) => $q->where('status', $status))
            ->latest()->paginate(20)->withQueryString();

        return view('admin.requests.index', compact('rows', 'status'));
    }

    public function show(ServiceRequest $serviceRequest)
    {
        return view('admin.requests.show', ['r' => $serviceRequest]);
    }

    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        $serviceRequest->update($request->validate([
            'status' => ['required', Rule::in(array_keys(ServiceRequest::STATUSES))],
            'admin_note' => 'nullable|string|max:3000',
        ]));

        return back()->with('ok', 'ذخیره شد.');
    }
}
