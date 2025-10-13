<?php

namespace App\Livewire;

use App\Models\Carts;
use App\Models\CartItems;
use App\Models\Products;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class AddToCart extends Component
{
    public $product;

    public function mount(Products $product)
    {
        $this->product = $product;
    }

    public function addToCart()
    {
        $user = Auth::user();
        if (!$user) {
            session()->flash('message', 'Please login to add to cart.');
            return;
        }

        if ($this->product->total_stock <= 0) {
            session()->flash('message', 'Product out of stock.');
            return;
        }

        $cart = $user->carts()->first();
        if (!$cart) {
            $cart = Carts::create(['user_id' => $user->id]);
        }

        $existingItem = $cart->cartItems()->where('product_id', $this->product->id)->first();

        if ($existingItem) {
            $existingItem->increment('quantity');
        } else {
            CartItems::create([
                'cart_id' => $cart->id,
                'product_id' => $this->product->id,
                'quantity' => 1,
                'varians_id' => null, // No variant for now
            ]);
        }

        $this->dispatch('cartUpdated', ['count' => $this->getCartCount()]);
        $this->dispatch('message', 'Added to cart!');
    }

    public function getCartCount()
    {
        $user = Auth::user();
        if ($user) {
            $cart = $user->carts()->first();
            return $cart ? $cart->cartItems()->sum('quantity') : 0;
        }
        return 0;
    }

    public function render()
    {
        return view('livewire.add-to-cart');
    }
}
