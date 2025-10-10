<?php

namespace App\Livewire\Admin\Products;

use App\Models\Varian;
use Livewire\Component;
use App\Models\Products;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use App\Products\ProductActions;
use App\Products\ProductDispatcher;

#[Title('Products Management')]
class Index extends Component
{

    use WithPagination;
    // protected $paginationTheme = 'tailwind';
    public $search = '';
    public $categoryFilter = '';
    public $sortBy = 'created_at';
    public $stockFilter = '';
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

    public function getRowNumberAttribute()
    {
        return ($this->products->currentPage() - 1) * $this->products->perPage() + $this->loop->iteration;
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
        Varian::find($this->varianToDelete)?->delete();
        $this->confirmingDeleteVarian = false;
        $this->varianToDelete = null;
        // Refresh the selected product's variants after deletion
        if ($this->selectedProduct) {
            $this->selectedProduct->load('varians');
            // Close the variants modal if no variants left
            if ($this->selectedProduct->varians->count() == 0) {
                $this->showVariantsModal = false;
                $this->selectedProduct = null;
            }
        }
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

    public function getStockFilterOptions()
    {
        return [
            '' => 'All',
            'in_stock' => 'In Stock',
            'low_stock'=>'Low Stock',
            'out_of_stock' => 'Out of Stock',
        ];
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->categoryFilter = '';
        $this->stockFilter = '';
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
            ->when($this->stockFilter === 'in_stock', function ($query) {
                $query->whereRaw('(products.stock + COALESCE((SELECT SUM(stock) FROM varians WHERE varians.product_id = products.id), 0)) > 10');
            })
            ->when($this->stockFilter === 'low_stock', function ($query) {
                $query->whereRaw('(products.stock + COALESCE((SELECT SUM(stock) FROM varians WHERE varians.product_id = products.id), 0)) BETWEEN 1 AND 10');
            })
            ->when($this->stockFilter === 'out_of_stock', function ($query) {
                $query->whereRaw('(products.stock + COALESCE((SELECT SUM(stock) FROM varians WHERE varians.product_id = products.id), 0)) <= 0');
            })
            ->when($this->sortBy === 'price', function ($query) {
                $query->orderByRaw('(SELECT MIN(price) FROM varians WHERE varians.product_id = products.id) ' . $this->sortDirection);
            }, function ($query) {
                $query->orderBy($this->sortBy, $this->sortDirection);
            })
            ->paginate(10);

        return view('livewire.admin.products.index', [
            'products' => $products,
            'categories' => \App\Models\Category::all(),
        ]);
    }
}
