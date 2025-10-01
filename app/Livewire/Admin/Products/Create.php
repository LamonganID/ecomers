<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use App\Models\Products;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use App\Models\Products_images;
#[Title('Create Product')]
class Create extends Component
{
    use WithFileUploads;
    public $name = '';
    public $slug = '';
    public $description = '';
    public $price = 0;
    public $category_id = null;
    public $stock = 0;
    public $images = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|integer|exists:categories,id',
        'stock' => 'required|integer|min:0',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
    ];

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function save()
    {
        $this->validate();

        $product = Products::create([
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id,
            'stock' => $this->stock,
            'kodeproducts' => 'KD-' . time(),
        ]);

        // Save uploaded images
        if (!empty($this->images)) {
            foreach ($this->images as $image) {
                $path = $image->store('products', 'public');
                Products_images::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        session()->flash('message', 'Product created successfully.');

        return redirect()->route('admin.products.index');
    }

    public function render()
    {
        return view('livewire.admin.products.create', [
            'categories' => \App\Models\Category::all(),
        ]);
    }
}
