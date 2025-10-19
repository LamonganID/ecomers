<?php

namespace App\Livewire\Customer\Page\Product;

use Livewire\Component;
use App\Models\Products;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app.customer')]
#[Title('Shop')]
class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $products = Products::paginate(12);
        return view('livewire.customer.page.product.index' , compact('products'));
    }
}
