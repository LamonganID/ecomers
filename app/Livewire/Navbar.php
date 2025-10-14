<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Navbar extends Component
{
    public $cartCount = 0;

    protected $listeners = ['cartUpdated' => 'updateCartCount'];

    public function mount()
    {
        $this->updateCartCount();
    }

    public function updateCartCount()
    {
        $user = Auth::user();
        if ($user) {
            $cart = $user->carts()->first();
            $this->cartCount = $cart ? $cart->cartItems()->sum('quantity') : 0;
        } else {
            $this->cartCount = 0;
        }
    }

    public function render()
    {
        return view('livewire.navbar');
    }
}
