<?php

namespace App\Livewire\Admin\Page\Varians;

use App\Models\Varian;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
#[Title('Varians')]
class Index extends Component
{

    use WithPagination;

    public function addvarian(){
        return redirect()->route('admin.page.varians.create');
    }
    public function editvarian($id){
        return redirect()->route('admin.page.varians.edit', ['id' => $id]);
    }
    public function delete($id){
        $varian = Varian::find($id);
        if ($varian) {
            $varian->delete();
            session()->flash('message', 'Variant deleted successfully.');
        }
    }
    public function render()
    {
        $varians = Varian::paginate(10);
        return view('livewire.admin.page.varians.index', compact('varians'));
    }
}
