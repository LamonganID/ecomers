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
    public $newStatus = '';

    public $sortBy = 'created_at';
    public $sortDirection = 'desc';

    public $confirmingDelete = false;
    public $orderToDelete;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->statusFilter = '';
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
        $this->newStatus = $this->selectedOrder->status;
        $this->showModal = true;
    }


    public function closeDetails()
    {
        $this->showModal = false;
        $this->selectedOrder = null;
    }

    public function confirmDelete($orderId)
    {
        $this->orderToDelete = $orderId;
        $this->confirmingDelete = true;
    }

    public function deleteOrder($orderId = null)
    {
        if ($orderId) {
            $this->orderToDelete = $orderId;
        }
        $order = Orders::find($this->orderToDelete);
        if ($order) {
            $order->delete();
            session()->flash('message', 'Order deleted successfully.');
            if ($this->selectedOrder && $this->selectedOrder->id == $this->orderToDelete) {
                $this->closeDetails();
            }
        }
        $this->confirmingDelete = false;
        $this->orderToDelete = null;
    }

    public function updatedNewStatus($value)
    {
        if ($this->selectedOrder) {
            $this->updateStatus($this->selectedOrder->id, $value);
            $this->selectedOrder->status = $value;
            $this->selectedOrder->refresh();
        }
    }

    public function getStatusColor($status)
    {
        return match ($status) {
            'pending' => 'warning',
            'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger',
            'completed' => 'success',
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

        $orders = $query->orderBy($this->sortBy, $this->sortDirection)->paginate(10);

        return view('livewire.admin.page.order.management-orders', [
            'orders' => $orders
        ]);
    }
}
