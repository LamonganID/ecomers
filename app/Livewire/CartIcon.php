<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class CartIcon extends Component
{
    public $count = 0;

    protected $listeners = ['cartUpdated' => 'updateCount'];

    public function mount()
    {
        $this->loadCount();
    }

    public function loadCount()
    {
        $user = Auth::user();
        if ($user) {
            $cart = $user->carts()->first();
            $this->count = $cart ? $cart->cartItems()->sum('quantity') : 0;
        }
    }

    public function updateCount($event)
    {
        $this->count = $event['count'];
    }

    public function render()
    {
        return view('livewire.cart-icon');
    }
}
