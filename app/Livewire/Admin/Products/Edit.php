<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use App\Models\Products;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use App\Models\Products_images;

#[Title('Edit Product')]
class Edit extends Component
{
    public $product;
    public $name = '';
    public $slug = '';
    public $description = '';
    public $price = 0;
    public $category_id = null;
    // public $stock = 0;
    public $images = [];
    public $existingImages = [];
    public $varians = [];
    use WithFileUploads;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|integer|exists:categories,id',
        // 'stock' => 'required|integer|min:0',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
    ];

    public function mount(Products $product)
    {
        $this->product = $product;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->category_id = $product->category_id;
        // $this->stock = $product->stock;
        $this->existingImages = $product->images->toArray();
        $this->varians = $product->varians->map(function ($varian) {
            return [
                'size' => $varian->size,
                'color' => $varian->color,
                'stock' => $varian->stock,
            ];
        })->toArray();
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function addVariant()
    {
        $this->varians[] = ['size' => '', 'color' => '', 'stock' => 0];
    }

    public function removeVariant($index)
    {
        unset($this->varians[$index]);
        $this->varians = array_values($this->varians);
    }

    public function update()
    {
        $this->validate();

        $this->product->update([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id,
            // 'stock' => $this->stock,
        ]);

        // Handle new images
        if (!empty($this->images)) {
            $hasPrimary = $this->product->images()->where('is_primary', true)->exists();

            foreach ($this->images as $index => $image) {
                $path = $image->store('products', 'public');
                Products_images::create([
                    'product_id' => $this->product->id,
                    'image_path' => $path,
                    // Jika belum ada primary, jadikan gambar pertama sebagai primary
                    'is_primary' => !$hasPrimary && $index === 0,
                ]);
            }
        }        

        // Update variants
        if (!empty($this->varians)) {
            // Delete existing variants first
            \App\Models\Varian::where('product_id', $this->product->id)->delete();

            foreach ($this->varians as $varian) {
                if (!empty($varian['size']) || !empty($varian['color'])) {
                    \App\Models\Varian::create([
                        'product_id' => $this->product->id,
                        'size' => $varian['size'],
                        'color' => $varian['color'],
                        'stock' => $varian['stock'] ?? 0,
                    ]);
                }
            }
        }

        session()->flash('message', 'Product updated successfully.');

        return redirect()->route('admin.products.index');
    }

    // public function removeImage($imageId)
    // {
    //     $image = Products_images::find($imageId);
    //     if ($image && $image->product_id === $this->product->id) {
    //         // Optionally delete file from storage
    //         // Storage::disk('public')->delete($image->image_path);
    //         $image->delete();
    //         $this->existingImages = $this->product->fresh()->images->toArray();
    //     }
    // }
    public function removeImage($imageId)
    {
        $image = Products_images::find($imageId);
        if ($image && $image->product_id === $this->product->id) {
            $wasPrimary = $image->is_primary;
            $image->delete();

            // Refresh daftar gambar
            $this->existingImages = $this->product->fresh()->images->toArray();

            // Jika gambar utama dihapus, set gambar lain sebagai primary
            if ($wasPrimary && !empty($this->existingImages)) {
                $firstImage = $this->product->images()->first();
                if ($firstImage) {
                    $firstImage->update(['is_primary' => true]);
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.admin.products.edit', [
            'categories' => \App\Models\Category::all(),
        ]);
    }
}
