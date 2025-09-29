<?php

namespace App\Livewire\Admin\Products;

use App\Models\Products;
use Livewire\Component;

class Create extends Component
{
    public $name = '';
    public $description = '';
    public $price = '';
    public $category_id = '';
    public $stock = '';
    public $path_gambar = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'category_id' => 'nullable|integer|exists:categories,id',
        'stock' => 'required|integer|min:0',
        'path_gambar' => 'nullable|string',
    ];

    public function save()
    {
        $this->validate();

        Products::create([
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'category_id' => $this->category_id ?: null,
            'stock' => $this->stock,
            'path_gambar' => $this->path_gambar,
            'kodeproducts' => 'PRD-' . time(),
            'date' => now()->format('Y-m-d'),
        ]);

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
