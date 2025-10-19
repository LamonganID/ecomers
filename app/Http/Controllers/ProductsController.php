<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    /**
     * Display a listing of the shop products.
     */
    public function index(Request $request)
    {
        $products = Products::paginate(12);

        return view('customers.page.product.index', compact('products'));
    }

    /**
     * Display the specified product.
     */
    public function show(Products $product)
    {
        $product->load('category', 'varians');

        // Get related products (same category, excluding current product)
        $relatedProducts = Products::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('customers.page.product.show', compact('product', 'relatedProducts'));
    }

    /**
     * Search products via AJAX
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        $products = Products::where(function($q) use ($query) {
            $q->where('name', 'like', "%{$query}%")
              ->orWhere('description', 'like', "%{$query}%");
        })
        ->limit(10)
        ->get();

        return response()->json($products);
    }
}
