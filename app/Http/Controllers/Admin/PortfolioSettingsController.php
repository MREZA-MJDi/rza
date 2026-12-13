<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** صفحه‌ی «کنترل صفحه‌ی نمونه‌کار» که از config/portfolio.php ساخته می‌شود. */
class PortfolioSettingsController extends Controller
{
    public function edit()
    {
        return view('admin.portfolio.settings', ['groups' => config('portfolio.groups'), 'values' => Setting::map()]);
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (Setting::schema() as $f) {
            $rules[$f['key']] = match ($f['type']) {
                'checkbox' => 'nullable|boolean',
                'number' => ['required', 'integer', 'min:' . ($f['min'] ?? 0), 'max:' . ($f['max'] ?? 1000)],
                'select' => ['required', Rule::in(array_keys($f['options']))],
                'url' => 'nullable|url|max:300',
                'textarea' => 'nullable|string|max:3000',
                default => 'nullable|string|max:300',
            };
        }
        $request->validate($rules);

        $data = [];
        foreach (Setting::schema() as $f) {
            $v = $request->input($f['key']);
            $data[$f['key']] = $f['type'] === 'checkbox' ? ($request->boolean($f['key']) ? '1' : '0') : (string) ($v ?? '');
        }
        Setting::put($data);

        return back()->with('ok', 'تنظیمات صفحه‌ی نمونه‌کار ذخیره شد.');
    }
}
