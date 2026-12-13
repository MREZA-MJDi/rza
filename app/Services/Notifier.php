<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/** اعلان تلگرامی برای ادمین. اگر توکن تنظیم نباشد یا خطا بدهد، بی‌صدا رد می‌شود. */
class Notifier
{
    public static function admin(string $text): void
    {
        $token = config('studio.telegram_bot_token');
        $chat = config('studio.telegram_chat_id');
        if (! $token || ! $chat) {
            return;
        }
        try {
            Http::timeout(5)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chat,
                'text' => $text,
            ]);
        } catch (\Throwable $e) {
            Log::warning('Telegram notify failed: ' . $e->getMessage());
        }
    }
}
