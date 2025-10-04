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
    public $varians = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'required|integer|exists:categories,id',
        'stock' => 'required|integer|min:0',
        'images.*.file' => 'required|mimetypes:image/jpeg,image/png,image/webp|max:2048',
    ];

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

    public function addImage()
    {
        $this->images[] = ['file' => null, 'alt' => '', 'is_primary' => false];
    }

    public function removeImage($index)
    {
        unset($this->images[$index]);
        $this->images = array_values($this->images);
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
            foreach ($this->images as $index => $imageData) {
                if (isset($imageData['file'])) {
                    $path = $imageData['file']->store('products', 'public');
                    Products_images::create([
                        'product_id' => $product->id,
                        'image_path' => $path,
                        'is_primary' => $imageData['is_primary'] ?? ($index === 0),
                        'alt' => $imageData['alt'] ?? null,
                    ]);
                }
            }
        }



        // Save variants
        if (!empty($this->varians)) {
            foreach ($this->varians as $varian) {
                if (!empty($varian['size']) || !empty($varian['color'])) {
                    \App\Models\Varian::create([
                        'product_id' => $product->id,
                        'size' => $varian['size'],
                        'color' => $varian['color'],
                        'stock' => $varian['stock'] ?? 0,
                    ]);
                }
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
