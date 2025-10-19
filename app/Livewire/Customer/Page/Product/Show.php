<?php

namespace App\Livewire\Customer\Page\Product;

use Livewire\Component;
use App\Models\Products;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.app.customer')]
#[Title('Product Details')]
class Show extends Component
{
    public $productId;
    public $product;
    public $relatedProducts;

    public function mount($id)
    {
        $this->productId = $id;
        $this->product = Products::with(['category', 'varians'])->findOrFail($id);
        $this->relatedProducts = Products::where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->take(4)
            ->get();
    }

    public function render()
    {
        return view('livewire.customer.page.product.show');
    }
}
