<?php

namespace App\Livewire\Customer\Components;

use Livewire\Component;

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
        $cart = session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += ($item['quantity'] ?? 0);
        }
        $this->count = $total;
    }

    public function handleCartUpdated($total)
    {
        $this->count = (int) $total;
    }

    public function render()
    {
        return view('livewire.customer.components.icon-shop');
    }
}
