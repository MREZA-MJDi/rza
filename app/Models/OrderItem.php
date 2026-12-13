<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class OrderItem extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::creating(fn (OrderItem $i) => $i->download_token ??= Str::random(48));
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function canDownload(): bool
    {
        return $this->order->isPaid()
            && $this->product?->delivery === 'file'
            && $this->product?->file_path
            && $this->downloads < 5;
    }
}
