<?php

namespace App\Http\Controllers;

use App\Models\Carts;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $cart = $user->carts()->first();

        if (!$cart) {
            $cart = Carts::create(['user_id' => $user->id]);
        }

        $cartItems = $cart->cartItems()->with(['product', 'variant'])->get();

        return view('customers.page.cart', compact('cartItems'));
    }
}
