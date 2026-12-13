<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;

class CartController extends Controller
{
    public function show(Cart $cart)
    {
        return view('shop.cart', ['products' => $cart->products(), 'total' => $cart->total()]);
    }

    public function add(Product $product, Cart $cart)
    {
        abort_unless($product->is_active && $product->inStock(), 404);
        $cart->add($product);

        return redirect()->route('cart.show')->with('ok', 'به سبد خرید اضافه شد.');
    }

    public function remove(Product $product, Cart $cart)
    {
        $cart->remove($product);

        return back();
    }
}
