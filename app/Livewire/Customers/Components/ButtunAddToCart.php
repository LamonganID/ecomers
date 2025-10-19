<?php

namespace App\Livewire\Customers\Components;

use App\Models\Carts;
use App\Models\CartItems;
use App\Models\Products;
use App\Models\Varian;
use Livewire\Component;

class ButtunAddToCart extends Component
{
    public $product;
    public $selectedSize = '';
    public $selectedColor = '';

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

        // Find the variant based on selected size and color
        $variant = null;
        if ($this->selectedSize || $this->selectedColor) {
            $variant = Varian::where('product_id', $this->product->id)
                ->when($this->selectedSize, fn($q) => $q->where('size', $this->selectedSize))
                ->when($this->selectedColor, fn($q) => $q->where('color', $this->selectedColor))
                ->first();
        }

        if ($variant) {
            // Check variant stock
            $existingItem = $cart->cartItems()->where('varians_id', $variant->id)->first();
            if ($existingItem) {
                if ($existingItem->quantity < $variant->stock) {
                    $existingItem->increment('quantity');
                } else {
                    session()->flash('error', 'Not enough stock available for this variant.');
                    return;
                }
            } else {
                if ($variant->stock > 0) {
                    CartItems::create([
                        'cart_id' => $cart->id,
                        'product_id' => $this->product->id,
                        'varians_id' => $variant->id,
                        'quantity' => 1,
                    ]);
                } else {
                    session()->flash('error', 'Variant out of stock.');
                    return;
                }
            }
        } else {
            // No variant selected, use product stock
            $existingItem = $cart->cartItems()->where('product_id', $this->product->id)->whereNull('varians_id')->first();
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
        }

        $this->dispatch('cartUpdated', ['count' => $this->getCartCount()]);
        session()->flash('message', 'Product added to cart.');
    }

    public function buyNow()
    {
        $this->addToCart();
        return redirect()->route('checkout');
    }

    public function updatedSelectedSize()
    {
        // Reset color if size changes
        $this->selectedColor = '';
    }

    public function updatedSelectedColor()
    {
        // Reset size if color changes
        $this->selectedSize = '';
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
