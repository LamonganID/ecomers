<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //
    public function index() {
        $products = Products::with('gambars')->get();
        $categories = \App\Models\Category::all();

    return view('welcome', compact('products', 'categories'));
    }
}
