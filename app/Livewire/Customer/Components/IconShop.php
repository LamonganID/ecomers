<?php

namespace App\Livewire\Customer\Components;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

/**
 * @method void emit(string $event, mixed ...$params)
 */
class IconShop extends Component
{
    public $count = 0;

    protected $listeners = [
        'cartUpdated' => 'handleCartUpdated',
    ];

    public function mount()
    {
        $this->updateCartCount();
    }

    public function updateCartCount()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $cart = $user->carts()->first();
            $this->count = $cart ? $cart->cartItems()->sum('quantity') : 0;
        } else {
            $this->count = 0;
        }
    }

    public function handleCartUpdated($data)
    {
        $this->count = $data['count'];
    }

    public function render()
    {
        return view('livewire.customer.components.icon-shop');
    }
}
