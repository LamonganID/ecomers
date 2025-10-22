<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\CartItems;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.customers-app')]
#[Title('Product Details')]
class CartManager extends Component
{
    public $cartItems;

    public function mount()
    {
        $user = auth()->user();
        $cart = $user->carts()->first();
        $this->cartItems = $cart ? $cart->cartItems()->with(['product', 'variant'])->get() : collect();
    }

    public function incrementQuantity($itemId)
    {
        $item = CartItems::find($itemId);
        if ($item && $item->quantity < $item->product->total_stock) {
            $item->increment('quantity');
            $this->refreshCartItems();
        }
    }

    public function decrementQuantity($itemId)
    {
        $item = CartItems::find($itemId);
        if ($item && $item->quantity > 1) {
            $item->decrement('quantity');
            $this->refreshCartItems();
        }
    }

    public function removeItem($itemId)
    {
        CartItems::find($itemId)->delete();
        $this->refreshCartItems();
        session()->flash('message', 'Item removed from cart.');
        $this->dispatch('cartUpdated', ['count' => $this->getCartCount()]);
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

    private function refreshCartItems()
    {
        $user = auth()->user();
        $cart = $user->carts()->first();
        $this->cartItems = $cart ? $cart->cartItems()->with(['product', 'variant'])->get() : collect();
    }

    public function render()
    {
        return view('livewire.customer.cart-manager');
    }
}
