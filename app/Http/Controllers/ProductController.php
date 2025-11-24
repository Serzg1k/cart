<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        // Fetch products for listing
        $products = Product::query()->paginate(12);

        return view('products.index', compact('products'));
    }
}
