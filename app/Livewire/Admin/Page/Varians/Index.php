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

    public $search = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';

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

    public function resetFilters()
    {
        $this->search = '';
        $this->resetPage();
    }

    public function render()
    {
        $varians = Varian::when($this->search, function ($query) {
            $query->where('size', 'like', '%' . $this->search . '%')
                  ->orWhere('color', 'like', '%' . $this->search . '%');
        })
        ->orderBy($this->sortBy, $this->sortDirection)
        ->paginate(10);
        return view('livewire.admin.page.varians.index', compact('varians'));
    }
}
