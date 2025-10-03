<?php

namespace App\Livewire\Admin\Page\Varians;

use Livewire\Component;
use Livewire\Attributes\Title;

#[Title('Edit Varians')]
class Edit extends Component
{
    public function render()
    {
        return view('livewire.admin.page.varians.edit');
    }
}
