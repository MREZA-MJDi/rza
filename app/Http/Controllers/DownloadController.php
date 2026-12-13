<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DownloadController extends Controller
{
    public function __invoke(string $token)
    {
        $item = OrderItem::with(['order', 'product'])->where('download_token', $token)->firstOrFail();
        abort_unless($item->canDownload() && Storage::disk('local')->exists($item->product->file_path), 403, 'این لینک معتبر نیست یا سقف دانلود تمام شده است.');

        $item->increment('downloads');
        $ext = pathinfo($item->product->file_path, PATHINFO_EXTENSION);

        return Storage::disk('local')->download($item->product->file_path, Str::limit(preg_replace('/[^\p{L}\p{N}]+/u', '-', $item->title), 60, '') . ($ext ? ".{$ext}" : ''));
    }
}
