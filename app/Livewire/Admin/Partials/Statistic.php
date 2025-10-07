<?php

namespace App\Livewire\Admin\Partials;

use App\Models\Category;
use App\Models\Orders;
use App\Models\Products;
use App\Models\User;
use Livewire\Component;

class Statistic extends Component
{
    public $totalProducts;
    public $totalOrders;
    public $totalUsers;
    public $totalCategories;
    public $totalRevenue;

    public function mount()
    {
        $this->loadStatistics();
    }

    public function loadStatistics()
    {
        $this->totalProducts = Products::count();
        $this->totalOrders = Orders::count();
        $this->totalUsers = User::count();
        $this->totalCategories = Category::count();
        $this->totalRevenue = Orders::where('status', 'completed')->sum('total_amount');
    }

    public function render()
    {
        return view('livewire.admin.partials.statistic');
    }
}
