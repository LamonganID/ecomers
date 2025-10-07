<?php

namespace App\Livewire\Admin\Components;

use Livewire\Component;

class DeleteModal extends Component
{
    public $model;
    public $itemType;
    public $deleteAction;

    public function mount($model = 'confirmingDelete', $itemType = 'item', $deleteAction = 'deleteItem')
    {
        $this->model = $model;
        $this->itemType = $itemType;
        $this->deleteAction = $deleteAction;
    }

    public function render()
    {
        return view('livewire.admin.components.delete-modal');
    }
}
