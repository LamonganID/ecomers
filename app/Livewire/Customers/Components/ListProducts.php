<?php

namespace App\Livewire\Customers\Components;

use App\Models\Products;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class ListProducts extends Component
{
    use WithPagination;

    public $categoryId;
    public $search;
    public $sort = 'name';
    public $minPrice;
    public $maxPrice;

    protected $queryString = [
        'categoryId' => ['except' => ''],
        'search' => ['except' => ''],
        'sort' => ['except' => 'name'],
        'minPrice' => ['except' => ''],
        'maxPrice' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryId()
    {
        $this->resetPage();
    }

    public function updatingSort()
    {
        $this->resetPage();
    }

    public function clearFilters()
    {
        $this->categoryId = null;
        $this->search = null;
        $this->sort = 'name';
        $this->minPrice = null;
        $this->maxPrice = null;
        $this->resetPage();
    }

    public function render()
    {
        $categories = Category::all();

        // Build query
        $query = Products::query()->with('category');

        // Apply filters
        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('description', 'like', "%{$this->search}%");
            });
        }

        if ($this->minPrice) {
            $query->whereHas('varians', function($q) {
                $q->where('price', '>=', $this->minPrice);
            });
        }

        if ($this->maxPrice) {
            $query->whereHas('varians', function($q) {
                $q->where('price', '<=', $this->maxPrice);
            });
        }

        // Apply sorting
        switch ($this->sort) {
            case 'price_low':
                $query->orderByRaw('(SELECT MIN(price) FROM varians WHERE varians.product_id = products.id) ASC');
                break;
            case 'price_high':
                $query->orderByRaw('(SELECT MAX(price) FROM varians WHERE varians.product_id = products.id) DESC');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        $products = $query->paginate(12);

        return view('livewire.customers.components.list-products', compact('products', 'categories'));
    }
}
