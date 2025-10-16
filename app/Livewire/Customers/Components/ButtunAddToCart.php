<?php

namespace App\Livewire\Customers\Components;

use App\Models\Carts;
use App\Models\CartItems;
use App\Models\Products;
use Livewire\Component;

class ButtunAddToCart extends Component
{
    public $product;

    public function mount($product)
    {
        $this->product = $product;
    }

    public function addToCart()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $cart = $user->carts()->first();

        if (!$cart) {
            $cart = Carts::create(['user_id' => $user->id]);
        }

        $existingItem = $cart->cartItems()->where('product_id', $this->product->id)->first();

        if ($existingItem) {
            if ($existingItem->quantity < $this->product->total_stock) {
                $existingItem->increment('quantity');
            } else {
                session()->flash('error', 'Not enough stock available.');
                return;
            }
        } else {
            if ($this->product->total_stock > 0) {
                CartItems::create([
                    'cart_id' => $cart->id,
                    'product_id' => $this->product->id,
                    'quantity' => 1,
                ]);
            } else {
                session()->flash('error', 'Product out of stock.');
                return;
            }
        }

        $this->dispatch('cartUpdated', ['count' => $this->getCartCount()]);
        session()->flash('message', 'Product added to cart.');
    }

    public function buyNow()
    {
        $this->addToCart();
        return redirect()->route('checkout');
    }

    public function getCartCount()
    {
        $user = auth()->user();
        if ($user) {
            $cart = $user->carts()->first();
            return $cart ? $cart->cartItems()->sum('quantity') : 0;
        }
        return 0;
    }

    public function render()
    {
        return view('livewire.customers.components.buttun-add-to-cart');
    }
}
