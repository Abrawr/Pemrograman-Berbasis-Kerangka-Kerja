<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function showAll(): View
    {
        return view('product.display', [
            'products' => Product::sampleCatalog(),
        ]);
    }
}
