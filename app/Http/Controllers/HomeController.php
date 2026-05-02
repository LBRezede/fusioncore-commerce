<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $latestProducts = Product::where('is_active', true)
            ->with('media')
            ->latest()
            ->take(8)
            ->get();
            
        // For now, we'll simulate featured products by taking random ones.
        // In a real scenario, we would have an 'is_featured' column.
        $featuredProducts = Product::where('is_active', true)
            ->with('media')
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('home', compact('latestProducts', 'featuredProducts'));
    }
}
