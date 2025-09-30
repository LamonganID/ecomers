<?php

namespace App\Livewire\Admin\Page\Order;

use App\Models\Orders;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;

#[Title('Management Order')]
class ManagementOrders extends Component
{
    use WithPagination;

    public $showModal = false;
    public $search = '';
    public $statusFilter = '';
    public $selectedOrder = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updateStatus($orderId, $status)
    {
        $order = Orders::find($orderId);
        if ($order) {
            $order->update(['status' => $status]);
            session()->flash('message', 'Order status updated successfully.');
            if ($this->selectedOrder && $this->selectedOrder->id == $orderId) {
                $this->selectedOrder->refresh();
            }
        }
    }

    public function showDetails($id)
    {
        $this->selectedOrder = Orders::with(['user', 'orderItems.product', 'payment'])->find($id);
        $this->showModal = true;
    }

    public function closeDetails()
    {
        $this->showModal = false;
        $this->selectedOrder = null;
    }

    public function getStatusColor($status)
    {
        return match ($status) {
            'pending' => 'warning',
            'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }

    public function render()
    {
        $query = Orders::with(['user']);

        if ($this->search) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%');
            })->orWhere('id', 'like', '%' . $this->search . '%');
        }

        if ($this->statusFilter) {
            $query->where('status', $this->statusFilter);
        }

        $orders = $query->latest()->paginate(10);

        return view('livewire.admin.page.order.management-orders', [
            'orders' => $orders
        ]);
    }
}
