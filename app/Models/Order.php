<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = ['pending' => 'در انتظار پرداخت', 'paid' => 'پرداخت‌شده', 'delivered' => 'تحویل داده شد', 'canceled' => 'لغو شد'];

    protected $guarded = [];
    protected $casts = ['paid_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (Order $o) {
            $o->public_id ??= (string) Str::ulid();
            do {
                $code = 'RZ-' . strtoupper(Str::random(6));
            } while (static::where('code', $code)->exists());
            $o->code ??= $code;
        });
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function isPaid(): bool
    {
        return in_array($this->status, ['paid', 'delivered'], true);
    }

    /** پرداخت قطعی: وضعیت، کم‌کردن موجودی و باز شدن دوره‌های مرتبط. فقط یک‌بار اجرا می‌شود. */
    public function markPaid(?string $ref = null): void
    {
        if ($this->isPaid()) {
            return;
        }
        $this->update(['status' => 'paid', 'paid_at' => now(), 'payment_ref' => $ref ?? $this->payment_ref]);
        foreach ($this->items()->with('product')->get() as $item) {
            $p = $item->product;
            if ($p && $p->stock !== null) {
                $p->decrement('stock', min($item->qty, $p->stock));
            }
        }
    }
}
