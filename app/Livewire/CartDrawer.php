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
                $this->cartItems = $cart->cartItems()->with(['product', 'variant'])->get();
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
                $price = $item->variant ? $item->variant->price : $item->product->price;
                return $price * $item->quantity;
            });
        } else {
            $this->subtotal = 0;
        }
    }

    public function incrementQuantity($itemId)
    {
        $item = CartItems::find($itemId);
        if ($item) {
            $newQuantity = $item->quantity + 1;
            // Check stock availability
            $availableStock = $item->variant ? $item->variant->stock : $item->product->total_stock;
            if ($newQuantity > $availableStock) {
                $this->dispatch('message', 'Not enough stock available.');
                return;
            }

            $item->update(['quantity' => $newQuantity]);
            $this->loadCart();
            $this->dispatch('cartUpdated', ['count' => $this->cartItems->sum('quantity')]);
        }
    }

    public function decrementQuantity($itemId)
    {
        $item = CartItems::find($itemId);
        if ($item) {
            $newQuantity = $item->quantity - 1;
            if ($newQuantity < 1) {
                $this->removeItem($itemId);
                return;
            }

            $item->update(['quantity' => $newQuantity]);
            $this->loadCart();
            $this->dispatch('cartUpdated', ['count' => $this->cartItems->sum('quantity')]);
        }
    }

    public function removeItem($itemId)
    {
        $item = CartItems::find($itemId);
        if ($item) {
            $item->delete();
            $this->loadCart();
            $this->dispatch('cartUpdated', ['count' => $this->cartItems->sum('quantity')]);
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
                $this->dispatch('cartUpdated', ['count' => 0]);
            }
        }
    }

    public function render()
    {
        return view('livewire.cart-drawer');
    }
}
