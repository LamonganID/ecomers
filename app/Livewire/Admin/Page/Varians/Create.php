<?php

namespace App\Livewire\Admin\Page\Varians;

use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Create Varians')]
class Create extends Component
{
    public function render()
    {
        return view('livewire.admin.page.varians.create');
    }
}
