<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use App\Models\Products;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Livewire\Attributes\On;
use App\Models\Products_images;

#[Title('Edit Product')]
class Edit extends Component
{
    public $product;
    public $name = '';
    public $slug = '';
    public $description = '';
    public $category_id = null;
    // public $stock = 0;
    public $images = [];
    public $existingImages = [];
    public $varians = [];
    use WithFileUploads;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'category_id' => 'required|integer|exists:categories,id',
        // 'stock' => 'required|integer|min:0',
        'images.*.file' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        'varians.*.price' => 'required|numeric|min:0',
    ];

    public function mount(Products $product)
    {
        $this->product = $product;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->description = $product->description;
        $this->category_id = $product->category_id;
        // $this->stock = $product->stock;
        $this->existingImages = $product->images->toArray();
        $this->varians = $product->varians->map(function ($varian) {
            return [
                'size' => $varian->size,
                'color' => $varian->color,
                'stock' => $varian->stock,
                'price' => $varian->price,
            ];
        })->toArray();
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function addVariant()
    {
        $this->varians[] = ['size' => '', 'color' => '', 'stock' => 0, 'price' => 0];
    }

    public function removeVariant($index)
    {
        unset($this->varians[$index]);
        $this->varians = array_values($this->varians);
    }

    public function addImage()
    {
        $this->images[] = ['file' => null, 'alt' => '', 'is_primary' => false];
    }

    public function removeNewImage($index)
    {
        unset($this->images[$index]);
        $this->images = array_values($this->images);
    }

    #[On('setPrimary')]
    public function setPrimary($imageId)
    {
        // Set all images to not primary
        Products_images::where('product_id', $this->product->id)->update(['is_primary' => false]);

        // Set the selected image to primary
        $image = Products_images::find($imageId);
        if ($image && $image->product_id === $this->product->id) {
            $image->update(['is_primary' => true]);
        }

        // Refresh existing images
        $this->existingImages = $this->product->fresh()->images->toArray();
    }

    public function update()
    {
        $this->validate();

        $this->product->update([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'category_id' => $this->category_id,
            // 'stock' => $this->stock,
        ]);

        // Handle new images
        if (!empty($this->images)) {
            foreach ($this->images as $index => $imageData) {
                if (isset($imageData['file'])) {
                    $path = $imageData['file']->store('products', 'public');
                    Products_images::create([
                        'product_id' => $this->product->id,
                        'image_path' => $path,
                        'is_primary' => $imageData['is_primary'] ?? false,
                        'alt' => $imageData['alt'] ?? null,
                    ]);
                }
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
                        'price' => $varian['price'] ?? 0,
                    ]);
                }
            }
        }

        session()->flash('message', 'Product updated successfully.');

        return redirect()->route('admin.products.index');
    }

    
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
