<?php

namespace App\Livewire;

use App\Models\Carts;
use App\Models\CartItems;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartDrawer extends Component
{
    public $cartItems;
    public $subtotal = 0;

    public function mount()
    {
        $this->cartItems = collect();
        $this->loadCart();
    }

    public function loadCart()
    {
        $user = Auth::user();
        if ($user) {
            $cart = $user->carts()->first();
            if ($cart) {
                $this->cartItems = $cart->cartItems()->with('product')->get();
                $this->calculateSubtotal();
            } else {
                $this->cartItems = collect();
            }
        } else {
            $this->cartItems = collect();
        }
    }

    public function calculateSubtotal()
    {
        if ($this->cartItems) {
            $this->subtotal = $this->cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });
        } else {
            $this->subtotal = 0;
        }
    }

    public function updateQuantity($itemId, $quantity)
    {
        if ($quantity < 1) {
            $this->removeItem($itemId);
            return;
        }

        $item = CartItems::find($itemId);
        if ($item) {
            $item->update(['quantity' => $quantity]);
            $this->loadCart();
            $this->emit('cartUpdated', ['count' => $this->cartItems->sum('quantity')]);
        }
    }

    public function removeItem($itemId)
    {
        $item = CartItems::find($itemId);
        if ($item) {
            $item->delete();
            $this->loadCart();
            $this->emit('cartUpdated', ['count' => $this->cartItems->sum('quantity')]);
        }
    }

    public function clearCart()
    {
        $user = Auth::user(); 
        if ($user) {
            $cart = $user->carts()->first();
            if ($cart) {
                $cart->cartItems()->delete();
                $this->loadCart();
                $this->emit('cartUpdated', ['count' => 0]);
            }
        }
    }

    public function render()
    {
        return view('livewire.cart-drawer');
    }
}
