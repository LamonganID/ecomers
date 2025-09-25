<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get featured products (limit to 8 for homepage)
        $featuredProducts = Products::with('category')
            ->where('stock', '>', 0)
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        $categories = Category::all();

        return view('welcome', compact('featuredProducts', 'categories'));
    }
}
