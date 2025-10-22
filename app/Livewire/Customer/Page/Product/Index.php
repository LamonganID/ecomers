<?php

namespace App\Livewire\Customer\Page\Product;

use Livewire\Component;
use App\Models\Products;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.customers-app')]
#[Title('Shop')]
class Index extends Component
{
    use WithPagination;

    public $search = '';

    // public function mount()
    // {
    //     $this->search = request()->query('search', '');
    // }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Products::query();

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        $products = $query->paginate(12);
        return view('livewire.customer.page.product.index' , compact('products'));
    }
}
