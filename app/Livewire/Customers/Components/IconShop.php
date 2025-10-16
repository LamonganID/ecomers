<?php

namespace App\Livewire\Customers\Components;

use Livewire\Component;

class IconShop extends Component
{
    public $cartCount;

    protected $listeners = ['cartUpdated' => 'updateCartCount'];

    public function mount()
    {
        $this->cartCount = $this->getCartCount();
    }

    public function updateCartCount($data)
    {
        $this->cartCount = $data['count'];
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
        return view('livewire.customers.components.icon-shop');
    }
}
