<?php

namespace App\Livewire\Admin\Page;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Products;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductsPage extends Component
{
    use WithPagination;

    public $product_id;
    public $category_id;
    public $name;
    public $description;
    public $kodeproducts;
    public $price;
    public $stock;

    public function mount()
    {
        $this->resetInputFields();
    }

    public function resetInputFields()
    {
        $this->product_id ='';
        $this->name = '';
        $this->description = '';
        $this->kodeproducts = '';
        $this->price = '';
        $this->category_id = '';
        $this->stock = '';
    }

    public function store()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'kodeproducts' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|integer|exists:categories,id',
            'stock' => 'nullable|integer|min:0',
        ]);

        Products::create([
            'name' => $this->name,
            'description' => $this->description,
            'kodeproducts' => $this->kodeproducts,
            'price' => $this->price,
            'category_id' => $this->category_id,
            'stock' => $this->stock ?: 0,
        ]);

        session()->flash('message', 'Product Created Successfully.');

        $this->resetInputFields();
        $this->dispatch('productStore');
    }

    public function edit($id)
    {
        $product = Products::findOrFail($id);
        $this->product_id = $id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->kodeproducts = $product->kodeproducts;
        $this->price = $product->price;
        $this->category_id = $product->category_id;
        $this->stock = $product->stock;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'kodeproducts' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|integer|exists:categories,id',
            'stock' => 'nullable|integer|min:0',
        ]);

        if ($this->product_id) {
            $product = Products::find($this->product_id);
            $product->update([
                'name' => $this->name,
                'description' => $this->description,
                'kodeproducts' => $this->kodeproducts,
                'price' => $this->price,
                'category_id' => $this->category_id,
                'stock' => $this->stock ?: 0,
            ]);

            session()->flash('message', 'Product Updated Successfully.');
            $this->resetInputFields();
            $this->dispatch('productUpdate');
        }
    }

    public function delete($id)
    {
        if ($id) {
            Products::where('id', $id)->delete();
            session()->flash('message', 'Product Deleted Successfully.');
            $this->dispatch('productDelete');
        }
    }

    public function render()
    {
        return view('livewire.admin.page.products', [
            'products' => Products::with('category')->latest()->paginate(10),
            'categories' => Category::all(),
            'product_id' => $this->product_id,
        ]);
    }
}
