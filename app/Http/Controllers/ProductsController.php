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
        $categories = Category::all();

        // Get query parameters for filtering
        $categoryId = $request->get('category');
        $search = $request->get('search');
        $sort = $request->get('sort', 'name');
        $minPrice = $request->get('min_price');
        $maxPrice = $request->get('max_price');

        // Build query
        $query = Products::query()->with('category');

        // Apply filters
        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($minPrice) {
            $query->whereHas('varians', function($q) use ($minPrice) {
                $q->where('price', '>=', $minPrice);
            });
        }

        if ($maxPrice) {
            $query->whereHas('varians', function($q) use ($maxPrice) {
                $q->where('price', '<=', $maxPrice);
            });
        }

        // Apply sorting
        switch ($sort) {
            case 'price_low':
                $query->orderByRaw('(SELECT MIN(price) FROM varians WHERE varians.product_id = products.id) ASC');
                break;
            case 'price_high':
                $query->orderByRaw('(SELECT MAX(price) FROM varians WHERE varians.product_id = products.id) DESC');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12);

        return view('customers.page.product.index', compact('products', 'categories', 'categoryId', 'search', 'sort'));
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
