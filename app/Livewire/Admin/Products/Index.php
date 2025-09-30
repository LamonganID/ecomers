<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use App\Models\Products;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Products Management')]
class Index extends Component
{

    use WithPagination;
    protected $paginationTheme = 'tailwind';
    // protected $title = 'Products Management';
    public $showModal = false;
    public $editingProduct = [];
    public $editingId = null;
    public $search = '';
    public $categoryFilter = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';

    protected $listeners = ['refreshProducts' => '$refresh'];

    protected $rules = [
        'editingProduct.name' => 'required|string|max:255',
        'editingProduct.description' => 'nullable|string',
        'editingProduct.price' => 'required|numeric|min:0',
        'editingProduct.category_id' => 'nullable|integer|exists:categories,id',
    ];

    public function mount()
    {
        // nothing stateful here - keep component stateless between requests
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function showCreateModal()
    {
        $this->editingProduct = [
            'name' => '',
            'description' => '',
            'price' => 0,
            'category_id' => null,
        ];
        $this->editingId = null;
        $this->showModal = true;
    }

    public function addProduct()
    {
        $this->validate();

        $product = Products::create([
            'name' => $this->editingProduct['name'],
            'description' => $this->editingProduct['description'] ?? null,
            'price' => $this->editingProduct['price'],
            'category_id' => $this->editingProduct['category_id'] ?? null,
            'kodeproducts' => 'PRD-' . time(),
            'date' => now()->format('Y-m-d'),
        ]);

        session()->flash('message', 'Product added successfully.');
        $this->showModal = false;
        $this->resetPage();
    }

    public function editProduct($productId)
    {
        $product = Products::findOrFail($productId);
        $this->editingId = $product->id;
        $this->editingProduct = $product->only(['name', 'description', 'price', 'category_id']);
        $this->showModal = true;
    }

    public function updateProduct()
    {
        $this->validate();

        if ($this->editingId) {
            $product = Products::findOrFail($this->editingId);
            $product->update([
                'name' => $this->editingProduct['name'],
                'description' => $this->editingProduct['description'] ?? null,
                'price' => $this->editingProduct['price'],
                'category_id' => $this->editingProduct['category_id'] ?? null,
            ]);

            session()->flash('message', 'Product updated successfully.');
            $this->showModal = false;
            $this->editingId = null;
            $this->resetPage();
        }
    }

    public function deleteProduct($productId)
    {
        Products::destroy($productId);
        session()->flash('message', 'Product deleted successfully.');
        $this->resetPage();
    }

    public function sort($column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function render()
    {
        $products = Products::with(['category', 'varians'])
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('kodeproducts', 'like', '%' . $this->search . '%');
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category_id', $this->categoryFilter);
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(10);

        return view('livewire.admin.products.index', [
            'products' => $products,
            'categories' => \App\Models\Category::all(),
            // 'title' => $this->title,
        ]);
    }
}
