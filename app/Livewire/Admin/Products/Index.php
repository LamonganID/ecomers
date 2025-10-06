<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use App\Models\Products;
use App\Flux\ProductStore;
use App\Flux\ProductDispatcher;
use App\Flux\ProductActions;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Products Management')]
class Index extends Component
{

    use WithPagination;
    // protected $paginationTheme = 'tailwind';
    public $search = '';
    public $categoryFilter = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $confirmingDelete = false;
    public $productToDelete;

    public $confirmingDeleteVarian = false;
    public $varianToDelete;

    public $showVariantsModal = false;
    public $selectedProduct;

    public function addProduct()
    {
        return $this->redirect(route('admin.products.create'));
    }

    public function editProduct($productId)
    {
        return $this->redirect(route('admin.products.edit', $productId));
    }

    public function confirmDelete($productId)
    {
        $this->productToDelete = $productId;
        $this->confirmingDelete = true;
    }

    public function confirmDeleteVarian($varianId)
    {
        $this->varianToDelete = $varianId;
        $this->confirmingDeleteVarian = true;
    }

    public function deleteProduct($productId = null)
    {
        if ($productId) {
            $this->productToDelete = $productId;
        }
        $dispatcher = ProductDispatcher::getInstance();
        $dispatcher->dispatch(ProductActions::deleteProduct($this->productToDelete));
        $this->confirmingDelete = false;
        $this->productToDelete = null;
    }

    public function deleteVarian($varianId = null)
    {
        if ($varianId) {
            $this->varianToDelete = $varianId;
        }
        \App\Models\Varian::find($this->varianToDelete)?->delete();
        $this->confirmingDeleteVarian = false;
        $this->varianToDelete = null;
    }

    public function showVariants($productId)
    {
        $this->selectedProduct = \App\Models\Products::with('varians')->find($productId);
        $this->showVariantsModal = true;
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
        $products = Products::with(['category', 'varians', 'images'])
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
        ]);
    }
}
