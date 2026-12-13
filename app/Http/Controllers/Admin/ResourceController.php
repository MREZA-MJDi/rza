<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** CRUD عمومی که از config/admin.php تغذیه می‌شود. */
class ResourceController extends Controller
{
    private function cfg(string $key): array
    {
        $all = config('admin.resources');
        abort_unless(isset($all[$key]), 404);

        return $all[$key] + ['key' => $key];
    }

    /** فیلدهای select که گزینه‌هایشان از دیتابیس می‌آید را پر می‌کند. */
    private function fields(array $cfg): array
    {
        return array_map(function ($f) {
            if (isset($f['options_from'])) {
                [$model, $col] = $f['options_from'];
                $f['options'] = $model::orderBy($col)->pluck($col, 'id')->all();
            }

            return $f;
        }, $cfg['fields']);
    }

    public function index(string $resource)
    {
        $cfg = $this->cfg($resource);
        $rows = $cfg['model']::latest('id')->paginate(20);

        return view('admin.resource.index', compact('cfg', 'rows'));
    }

    public function create(string $resource)
    {
        $cfg = $this->cfg($resource);

        return view('admin.resource.form', ['cfg' => $cfg, 'fields' => $this->fields($cfg), 'row' => new $cfg['model']]);
    }

    public function store(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        $row = new $cfg['model']();
        $this->save($request, $cfg, $row);

        return redirect()->route('admin.resource.index', $resource)->with('ok', 'ذخیره شد.');
    }

    public function edit(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);

        return view('admin.resource.form', ['cfg' => $cfg, 'fields' => $this->fields($cfg), 'row' => $cfg['model']::findOrFail($id)]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $this->save($request, $cfg, $cfg['model']::findOrFail($id));

        return redirect()->route('admin.resource.index', $resource)->with('ok', 'ذخیره شد.');
    }

    public function destroy(string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $row = $cfg['model']::findOrFail($id);
        foreach ($cfg['fields'] as $f) {
            $this->deleteFile($f, $row->{$f['name']} ?? null);
        }
        $row->delete();

        return back()->with('ok', 'حذف شد.');
    }

    private function save(Request $request, array $cfg, $row): void
    {
        $rules = [];
        foreach ($cfg['fields'] as $f) {
            $rules[$f['name']] = $f['rules'] ?? 'nullable';
        }
        $request->validate($rules);

        $data = [];
        foreach ($this->fields($cfg) as $f) {
            $n = $f['name'];
            switch ($f['type']) {
                case 'checkbox':
                    $data[$n] = $request->boolean($n);
                    break;
                case 'image':
                case 'file':
                    if ($request->hasFile($n)) {
                        $this->deleteFile($f, $row->{$n} ?? null);
                        $data[$n] = $f['type'] === 'image'
                            ? $request->file($n)->store('uploads', 'public')
                            : $request->file($n)->store('products', 'local');
                    }
                    break;
                default:
                    $v = $request->input($n);
                    // مقدار خالی: ستون‌های عددیِ غیر‌nullable صفر می‌شوند، بقیه null
                    $empty = $v === '' || $v === null;
                    $data[$n] = $empty ? ((! ($f['null'] ?? false) && $f['type'] === 'number') ? 0 : null) : $v;
            }
        }
        $row->fill($data)->save();
    }

    private function deleteFile(array $f, ?string $path): void
    {
        if (! $path) {
            return;
        }
        if ($f['type'] === 'image') {
            Storage::disk('public')->delete($path);
        } elseif ($f['type'] === 'file') {
            Storage::disk('local')->delete($path);
        }
    }
}
