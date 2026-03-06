<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Display the bookstore homepage with featured products.
     */
    public function index()
    {
        $products = Product::query()
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->take(12)
            ->get();

        return view('home', compact('products'));
    }
}

