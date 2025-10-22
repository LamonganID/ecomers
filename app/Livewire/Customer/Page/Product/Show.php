<?php

namespace App\Livewire\Customer\Page\Product;

use Livewire\Component;
use App\Models\Products;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.customers-app')]
#[Title('Product Details')]
/**
 * @method void emit(string $event, mixed ...$params)
 */
class Show extends Component
{
    public $productId;
    public $product;
    public $relatedProducts;
    public $selectedVariantId = null;
    public $loading = false;

    public function mount($id)
    {
        $this->productId = $id;
        $this->product = Products::with(['category', 'varians'])->findOrFail($id);
        $this->relatedProducts = Products::where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->take(4)
            ->get();

        // Set default selected variant to the first one if available
        if ($this->product->varians->count() > 0) {
            $this->selectedVariantId = $this->product->varians->first()->id;
        }
    }

    public function selectVariant($variantId)
    {
        $this->selectedVariantId = $variantId;
    }

    public function addToCart()
    {
        $this->loading = true;

        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $cart = $user->carts()->firstOrCreate();

        // Check if item already exists in cart
        $existingItem = $cart->cartItems()
            ->where('product_id', $this->product->id)
            ->where('varians_id', $this->selectedVariantId)
            ->first();

        if ($existingItem) {
            $existingItem->increment('quantity');
        } else {
            $cart->cartItems()->create([
                'product_id' => $this->product->id,
                'varians_id' => $this->selectedVariantId,
                'quantity' => 1
            ]);
        }

        // Calculate total items in cart for real-time update
        $totalItems = $user->carts()->first()->cartItems()->sum('quantity');

        // Dispatch event for real-time cart badge update
        $this->dispatch('cartUpdated', ['count' => $totalItems]);

        // Add success notification
        session()->flash('message', 'Produk berhasil ditambahkan ke keranjang!');

        $this->loading = false;
    }


    public function render()
    {
        return view('livewire.customer.page.product.show');
    }
}
