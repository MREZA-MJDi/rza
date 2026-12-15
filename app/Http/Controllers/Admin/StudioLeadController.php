<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudioLead;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StudioLeadController extends Controller
{
    public const STATUSES = [
        'new' => 'جدید',
        'reviewing' => 'در حال بررسی',
        'quoted' => 'پیشنهاد ارسال شد',
        'won' => 'تبدیل به پروژه',
        'closed' => 'بسته شد',
    ];

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $query = StudioLead::query()->latest('id');

        if (is_string($status) && array_key_exists($status, self::STATUSES)) {
            $query->where('status', $status);
        }

        return view('admin.studio-leads.index', [
            'rows' => $query->paginate(20)->withQueryString(),
            'status' => $status,
            'statuses' => self::STATUSES,
            'newCount' => StudioLead::query()->where('status', 'new')->count(),
        ]);
    }

    public function show(StudioLead $studioLead): View
    {
        return view('admin.studio-leads.show', [
            'lead' => $studioLead,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, StudioLead $studioLead): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'admin_note' => ['nullable', 'string', 'max:5000'],
        ]);

        $studioLead->update($data);

        return back()->with('ok', 'وضعیت و یادداشت داخلی درخواست ذخیره شد.');
    }
}
