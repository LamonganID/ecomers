<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Products;
use App\Models\Category;

class ProductsFilter extends Component
{
    use WithPagination;

    public $search = '';
    public $category_id = '';
    public $sort = 'name';
    public $min_price = '';
    public $max_price = '';
    public $perPage = 12;

    protected $queryString = [
        'search' => ['except' => ''],
        'category_id' => ['except' => ''],
        'sort' => ['except' => 'name'],
        'min_price' => ['except' => ''],
        'max_price' => ['except' => ''],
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
        $this->search = '';
        $this->category_id = '';
        $this->sort = 'name';
        $this->min_price = '';
        $this->max_price = '';
        $this->resetPage();
    }

    public function render()
    {
        $categories = Category::all();

        $query = Products::query()->with('category');

        // Apply search filter
        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('description', 'like', "%{$this->search}%");
            });
        }

        // Apply category filter
        if ($this->category_id) {
            $query->where('category_id', $this->category_id);
        }

        // Apply price filters
        if ($this->min_price) {
            $query->where('price', '>=', $this->min_price);
        }

        if ($this->max_price) {
            $query->where('price', '<=', $this->max_price);
        }

        // Apply sorting
        switch ($this->sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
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

        $products = $query->paginate($this->perPage);

        return view('livewire.products-filter', compact('products', 'categories'));
    }
}
