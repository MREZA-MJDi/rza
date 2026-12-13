<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/** سبد خرید مبتنی بر سشن. محصولات دیجیتال‌اند، پس هر محصول فقط یک‌بار در سبد می‌آید. */
class Cart
{
    private const KEY = 'cart.ids';

    public function ids(): array
    {
        return array_values(array_unique(session(self::KEY, [])));
    }

    public function add(Product $p): void
    {
        session([self::KEY => array_values(array_unique([...$this->ids(), $p->id]))]);
    }

    public function remove(Product $p): void
    {
        session([self::KEY => array_values(array_diff($this->ids(), [$p->id]))]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    public function products(): Collection
    {
        return Product::active()->whereIn('id', $this->ids())->get();
    }

    public function total(): int
    {
        return (int) $this->products()->sum('price');
    }

    public function count(): int
    {
        return count($this->ids());
    }
}
