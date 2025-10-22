<?php

namespace App\Livewire\Customer\Page\Product;

use Livewire\Component;
use App\Models\Products;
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

        // Determine variant to add (selectedVariantId if set, otherwise null)
        $variantId = $this->selectedVariantId;

        // Build cart item payload
        $item = [
            'product_id' => $this->product->id,
            'variant_id' => $variantId,
            'name' => $this->product->name,
            'price' => $this->product->price,
            'image' => $variantId ? optional($this->product->varians->find($variantId))->image : $this->product->path_gambar,
            'quantity' => 1,
        ];

        // Use session to store cart as an array of items
        $cart = session()->get('cart', []);

        // If same product+variant exists, increment quantity
        $foundIndex = null;
        foreach ($cart as $index => $cartItem) {
            if ($cartItem['product_id'] == $item['product_id'] && ($cartItem['variant_id'] ?? null) == ($item['variant_id'] ?? null)) {
                $foundIndex = $index;
                break;
            }
        }

        if ($foundIndex !== null) {
            $cart[$foundIndex]['quantity'] += 1;
        } else {
            $cart[] = $item;
        }

        session()->put('cart', $cart);

        // Calculate total quantity for badge
        $totalQty = 0;
        foreach ($cart as $cartItem) {
            $totalQty += ($cartItem['quantity'] ?? 0);
        }

        // Dispatch an event so other Livewire components (badge) can update in real-time
        $this->dispatch('cartUpdated', $totalQty);

        $this->loading = false;
    }


    public function render()
    {
        return view('livewire.customer.page.product.show');
    }
}
