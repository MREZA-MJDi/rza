<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');
        $products = Product::active()
            ->when(isset(Product::TYPES[$type]), fn ($q) => $q->where('type', $type))
            ->paginate(12)->withQueryString();

        return view('shop.index', compact('products', 'type'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        return view('shop.show', compact('product'));
    }
}
