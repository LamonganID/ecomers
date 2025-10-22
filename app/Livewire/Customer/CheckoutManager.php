<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.customers-app')]
#[Title('Checkout')]
class CheckoutManager extends Component
{
    public $cartItems;
    public $addresses;
    public $selectedAddressId;
    
    public function mount()
    {
        $user = Auth::user();
        $cart = $user->carts()->first();
        $this->cartItems = $cart ? $cart->cartItems()->with(['product', 'variant'])->get() : collect();
        $this->addresses = $user->addresses;
        $this->selectedAddressId = $this->addresses->first()?->id;
    }

    public function render()
    {
        return view('livewire.customer.checkout-manager');
    }
}