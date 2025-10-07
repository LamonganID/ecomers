<?php

namespace App\Livewire\Admin\Page\Categories;

use Livewire\Component;
use App\Models\Category;
use Livewire\WithPagination;

use Livewire\Attributes\Title;
use function Livewire\Volt\usesPagination;
#[Title('Categories Management')]
class Index extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';

    public $search = '';
    public $sortBy = 'created_at';
    public $sortDirection = 'desc';
    public $confirmingDelete = false;
    public $categoryToDelete;

    public function addCategory()
    {
        return $this->redirect(route('categories.create'));
    }

    public function editCategory($categoryId)
    {
        return $this->redirect(route('categories.edit', $categoryId));
    }

    public function confirmDelete($categoryId)
    {
        $this->confirmingDelete = true;
        $this->categoryToDelete = $categoryId;
    }

    public function deleteCategory()
    {
        $category = Category::find($this->categoryToDelete);
        if ($category) {
            $category->delete();
            session()->flash('message', 'Category deleted successfully.');
        } else {
            session()->flash('error', 'Category not found.');
        }
        $this->confirmingDelete = false;
        $this->reload();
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

    public function reload()
    {
        $this->resetPage();
    }
    public function render()
    {
        $categories = Category::when($this->search, function($query) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('slug', 'like', '%' . $this->search . '%');
        })->orderBy($this->sortBy, $this->sortDirection)->paginate(10);
        return view('livewire.admin.page.categories.index', compact('categories'));
    }
}
